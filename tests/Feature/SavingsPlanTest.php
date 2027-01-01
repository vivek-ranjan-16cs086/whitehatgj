<?php

namespace Tests\Feature;

use App\Models\Scheme;
use App\Models\User;
use Database\Seeders\SchemeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SavingsPlanTest extends TestCase
{
    use RefreshDatabase;

    public function test_monthly_records_and_payment_availability_follow_the_due_date(): void
    {
        $this->seed(SchemeSeeder::class);
        $customer = User::factory()->create(['phone_verified_at' => now(), 'kyc_status' => 'verified']);
        $plan = $customer->customerSchemes()->create([
            'scheme_id' => Scheme::firstOrFail()->id, 'monthly_amount' => 100, 'status' => 'active',
        ]);
        foreach ([-2, -1, 0, 1] as $index => $offset) {
            $items[] = $plan->installments()->create([
                'installment_number' => $index + 1, 'amount' => 100,
                'due_date' => today()->addDays($offset), 'status' => $index === 0 ? 'paid' : 'upcoming',
            ]);
        }
        $this->actingAs($customer, 'web');
        $options = fn ($item) => route('account.payment-options', [$plan, 'installment' => $item->id]);
        foreach (['account.dashboard', 'account.payments'] as $page) {
            $this->get(route($page))->assertOk()->assertSee('1 of 4 installments paid')
                ->assertSee('₹300.00')->assertSee('is-paid')->assertSee('✓')
                ->assertSee('is-missed')->assertSee('×')->assertSee('Missed')
                ->assertSee('Due today')->assertSee('is-upcoming')->assertSee('Upcoming')
                ->assertSee($options($items[1]))->assertSee($options($items[2]))
                ->assertDontSee($options($items[0]))->assertDontSee($options($items[3]));
        }
        $this->get($options($items[3]))->assertNotFound();
        $this->postJson(route('installments.pay', $items[3]))->assertUnprocessable();
        $this->assertDatabaseCount('payments', 0);
        $this->travel(1)->day();
        $this->get($options($items[3]))->assertOk();
    }

    public function test_scheme_selection_follows_the_customer_through_otp_and_approval(): void
    {
        $this->seed(SchemeSeeder::class);
        $plan = Scheme::where('duration_months', 11)->firstOrFail();
        $fixed = Scheme::where('duration_months', 12)->firstOrFail();
        $fixed->update(['monthly_amount' => 3500]);
        $phone = ['phone' => '9876543210'];
        $choice = ['scheme_id' => $plan->id, 'monthly_amount' => '1250.50'];
        $this->get(route('schemes.show', $plan))->assertOk()->assertSee('data-scheme-selection');
        $this->postJson('/account/otp/send', $phone)->assertOk();
        $this->postJson('/account/otp/verify', $phone + $choice + ['otp' => '111111'])->assertUnprocessable();
        $this->assertDatabaseCount('scheme_selections', 0);
        $this->postJson('/account/otp/verify', $phone + $choice + ['otp' => '444444'])->assertOk();
        $customer = User::sole();
        $this->get(route('account.dashboard'))->assertOk()->assertSee('Your selected scheme')
            ->assertSee('1,250.50')->assertSee('13,755.50')->assertSee('Online payment')
            ->assertSee('In-store payment')->assertDontSee('Request enrolment →');
        $this->assertDatabaseCount('customer_schemes', 0);
        $this->post('/logout');
        $this->travel(61)->seconds();
        $this->postJson('/account/otp/send', $phone)->assertOk();
        $this->postJson('/account/otp/verify', $phone + ['otp' => '444444'])->assertOk();
        $this->get(route('account.dashboard'))->assertSee('Your selected scheme')->assertSee('1,250.50');
        $this->post(route('account.select'), ['scheme_id' => $fixed->id, 'monthly_amount' => 1])->assertRedirect();
        $this->assertDatabaseCount('scheme_selections', 1);
        $this->get(route('account.dashboard'))->assertSee('3,500.00');
        $this->delete(route('account.selection.clear'))->assertRedirect();
        $this->assertDatabaseCount('scheme_selections', 0);
        $this->post(route('account.select'), $choice)->assertRedirect();
        $customer->forceFill(['kyc_status' => 'verified'])->save();
        $this->actingAs($customer, 'web')->get(route('account.dashboard'))->assertSee('Request enrolment →');
        $this->post(route('schemes.enrol', $plan), $choice)->assertRedirect();
        $this->assertDatabaseCount('scheme_selections', 0);
        $this->assertDatabaseCount('customer_schemes', 1);
        $this->get(route('account.dashboard'))->assertSee('In-store payment')->assertDontSee('Your selected scheme');
    }

    public function test_customer_can_open_account_sections_and_start_simulated_checkout(): void
    {
        $this->seed(SchemeSeeder::class);
        $user = User::factory()->create(['phone_verified_at' => now(), 'kyc_status' => 'verified']);
        $this->actingAs($user, 'web')->get(route('account.dashboard'))->assertOk()
            ->assertSee('KYC verified')->assertSee('Choose your first plan');
        $this->get(route('account.profile'))->assertOk()->assertSee('Go to dashboard')
            ->assertSee('class="portal-menu"', false)->assertSee('My profile')
            ->assertDontSee('class="ga-panel"', false);
        foreach (['payments', 'notifications', 'enquiries'] as $page) {
            $this->get(route('account.'.$page))->assertOk()->assertSee('Overview');
        }
        $plan = $user->customerSchemes()->create([
            'scheme_id' => Scheme::firstOrFail()->id, 'monthly_amount' => 100, 'status' => 'active',
        ]);
        $item = $plan->installments()->create([
            'installment_number' => 1, 'amount' => 100, 'due_date' => today(), 'status' => 'due',
        ]);
        config(['services.razorpay.key' => 'test', 'services.razorpay.secret' => 'test']);
        \Illuminate\Support\Facades\Http::fake([
            'https://api.razorpay.com/v1/orders' => \Illuminate\Support\Facades\Http::response([
                'id' => 'order_fake', 'amount' => 10000, 'currency' => 'INR',
            ]),
        ]);
        $this->post(route('installments.pay', $item))->assertOk()->assertSee('Continue to Razorpay');
        $this->assertSame('pending', $item->payments()->sole()->status);
        $this->get(route('account.payments'))->assertOk()->assertSee('order_fake');
    }

    public function test_final_cash_installment_completes_a_mature_plan_and_preserves_receipts(): void
    {
        $this->seed(SchemeSeeder::class);
        $plan = Scheme::where('duration_months', 11)->firstOrFail();
        $plan->update(['duration_months' => 2, 'monthly_amount' => 2500, 'due_day' => 5]);
        $customer = User::factory()->create(['phone_verified_at' => now(), 'kyc_status' => 'verified']);
        $staff = User::factory()->create(['role' => 'staff']);
        $this->travelTo(now()->setDate(2026, 12, 5)->startOfDay());

        $this->actingAs($customer)->post(route('schemes.enrol', $plan))->assertRedirect();
        $enrollment = $customer->customerSchemes()->sole();
        $options = route('account.payment-options', $enrollment);
        config(['services.razorpay.key' => 'test', 'services.razorpay.secret' => 'test']);
        $this->get(route('account.dashboard'))->assertOk()->assertSee($options);
        $this->get($options)->assertOk()->assertSee('Pay in store')->assertSee('Continue to checkout')
            ->assertSee('Show payment slip');
        $this->actingAs(User::factory()->create(), 'web')->get($options)->assertNotFound();
        $first = $enrollment->installments()->where('installment_number', 1)->firstOrFail();
        $this->actingAs($staff, 'admin')->post(route('admin.installments.cash', $first), [
            'amount' => 2500, 'paid_at' => '2026-12-05',
        ])->assertRedirect();
        $this->actingAs($staff, 'admin')->post(route('admin.enrolments.activate', $enrollment), [
            'start_date' => '2026-10-06',
            'monthly_amount' => 1,
        ])->assertRedirect();
        $enrollment->refresh();
        $this->assertSame('2500.00', $enrollment->monthly_amount);
        $this->assertSame('2026-12-05', $enrollment->maturity_date->toDateString());
        $installments = $enrollment->installments()->orderBy('installment_number')->get();
        $this->assertSame(['paid', 'due'], $installments->pluck('status')->all());

        $this->actingAs($customer, 'web')->get(route('account.dashboard'))->assertOk()->assertSee('Next due');
        config(['services.razorpay.key' => null, 'services.razorpay.secret' => null]);
        $this->get(route('account.payments'))->assertOk()->assertSee('Pay now')
            ->assertSee($options.'?installment='.$installments->last()->id);
        $this->get($options)->assertOk()->assertSee('Online checkout is currently unavailable')
            ->assertSee('Show payment slip')->assertSee('Unpaid')->assertSee('Net banking')
            ->assertDontSee(route('installments.pay', $installments->first()));
        $this->assertDatabaseCount('payments', 1);
        config(['services.razorpay.key' => 'test', 'services.razorpay.secret' => 'test']);
        $this->get($options)->assertOk()->assertSee(route('installments.pay', $installments->last()));
        $this->get($options.'?installment='.$installments->last()->id)->assertOk()
            ->assertSee(route('installments.pay', $installments->last()));
        $this->get($options.'?installment=999999')->assertNotFound();
        $this->actingAs($staff, 'admin');

        foreach ($installments->skip(1) as $installment) {
            $this->post(route('admin.installments.cash', $installment), [
                'amount' => 2500,
                'paid_at' => '2026-12-05',
            ])->assertRedirect();
            $this->assertSame('completed', $enrollment->refresh()->status);
        }

        $receipt = $installments->last()->payments()->sole();
        $this->actingAs($customer, 'web')->get(route('account.dashboard'))->assertOk()
            ->assertSee('2 of 2 installments paid')->assertSee('View receipt');
        $this->get(route('receipts.show', $receipt))->assertOk();
        $this->get(route('account.payments'))->assertOk()->assertDontSee('Pay now');
        $this->get($options)->assertOk()->assertDontSee('Show payment slip');
    }

    public function test_guest_join_link_opens_the_selected_plan_before_otp(): void
    {
        $this->seed(SchemeSeeder::class);
        $plan = Scheme::where('duration_months', 11)->firstOrFail();

        $this->get(route('schemes.index'))->assertOk()->assertSee('11 months')->assertSee('12 months');
        $this->get(route('schemes.show', $plan))->assertOk()->assertSee('Estimate your contributions');
        $this->get(route('schemes.join', $plan))->assertRedirect(route('schemes.show', $plan).'#enrol-heading');
        $this->post(route('schemes.enrol', $plan))->assertRedirect(route('home').'#account');
    }

    public function test_enrolment_respects_the_fixed_amount_and_is_repeatable(): void
    {
        $this->seed(SchemeSeeder::class);
        $plan = Scheme::where('duration_months', 12)->firstOrFail();
        $plan->update(['monthly_amount' => 2500]);
        $user = User::factory()->create(['phone_verified_at' => now(), 'kyc_status' => 'verified']);

        $this->actingAs($user)->get(route('schemes.join', $plan))
            ->assertRedirect(route('schemes.show', $plan).'#enrol-heading');
        foreach ([100, 200] as $amount) {
            $this->post(route('schemes.enrol', $plan), ['monthly_amount' => $amount])
                ->assertRedirect(route('account.dashboard'));
        }
        $this->assertDatabaseCount('customer_schemes', 1);
        $this->assertDatabaseHas('customer_schemes', [
            'user_id' => $user->id,
            'scheme_id' => $plan->id,
            'monthly_amount' => 2500,
            'status' => 'pending',
        ]);
        $this->get(route('schemes.show', $plan))->assertOk()->assertSee('awaiting store review');
    }
}
