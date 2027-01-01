<?php

namespace Tests\Feature;

use App\Http\Controllers\AdminListController;
use App\Models\CustomerScheme;
use App\Models\Scheme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminListsTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_module_has_a_named_route_group_with_the_expected_methods(): void
    {
        $routes = app('router')->getRoutes();
        foreach (array_keys(AdminListController::MODULES) as $module) {
            $prefix = $routes->getByName("admin.$module.index")->uri();
            foreach (['index'=>'GET', 'ajax-list'=>'GET', 'add'=>'GET', 'edit'=>'GET', 'store'=>'POST',
                'update'=>$module === 'exchanges' ? 'PATCH' : 'PUT'] as $suffix => $method) {
                $route = $routes->getByName("admin.$module.$suffix");
                $this->assertStringStartsWith($prefix, $route->uri());
                $this->assertSame($method, $route->methods()[0]);
            }
        }
    }

    public function test_previous_admin_record_urls_still_work(): void
    {
        $this->actingAs(User::factory()->create(['role'=>'staff','is_active'=>true]), 'admin');
        $customer = User::factory()->create(['role'=>'customer']);
        $this->getJson('/admin/records/customers/ajax-list')->assertOk()->assertJsonCount(1, 'data');
        $this->get("/admin/records/customers/{$customer->id}/edit")->assertOk()->assertSee($customer->name);
        $this->get('/admin/records/customers/create')->assertOk();
    }

    public function test_every_list_has_an_ajax_endpoint_and_creation_page(): void
    {
        $this->actingAs(User::factory()->create(['role'=>'staff','is_active'=>true]), 'admin');
        foreach (AdminListController::MODULES as $module => $config) {
            $route = route("admin.$module.index");
            $page = $this->get($route)->assertOk()->assertSee(route("admin.$module.ajax-list"));
            $this->get($page->viewData('createUrl'))->assertOk()->assertSee('Back to list');
            $this->getJson(route("admin.$module.ajax-list").'?draw=2&length=10&search[value]=test&order[0][column]=1')
                ->assertOk()->assertJsonPath('draw', 2)->assertJsonStructure(['recordsTotal','recordsFiltered','data']);
        }
    }

    public function test_server_pagination_is_scoped_and_does_not_return_staff_credentials(): void
    {
        $admin = User::factory()->create(['role'=>'admin','is_active'=>true]);
        $this->actingAs($admin, 'admin');
        User::factory()->count(12)->create(['role'=>'customer']);
        $url = route("admin.customers.ajax-list");
        $this->getJson($url.'?start=10&length=10')->assertOk()->assertJsonCount(2,'data')
            ->assertJsonPath('recordsTotal',12)->assertJsonPath('data.0.0',11)->assertDontSee($admin->email);
        $this->getJson($url.'?length=1501')->assertUnprocessable();
        $this->getJson($url.'?order[0][column]=99')->assertUnprocessable();
        $this->get(route("admin.customers.edit", $admin->id))->assertNotFound();
        $this->actingAs(User::where('role','customer')->first(), 'admin')->getJson($url)->assertForbidden();
    }

    public function test_customer_subscriber_and_enquiry_forms_save_and_reopen(): void
    {
        $this->actingAs(User::factory()->create(['role'=>'staff','is_active'=>true]), 'admin');
        $contact = ['name'=>'Sample', 'phone'=>'9999999999', 'email'=>'sample@example.org'];
        foreach ([
            'customers' => $contact + ['password'=>'sample-password','password_confirmation'=>'sample-password','is_active'=>1,'role'=>'admin'],
            'subscribers' => ['email'=>'sample@example.org','is_active'=>1],
            'exchanges' => $contact + ['metal'=>'gold'],
            'enquiries' => $contact + ['status'=>'new','message'=>'Test'],
        ] as $module => $data) {
            $this->post(route("admin.$module.store"), $data)->assertSessionHasNoErrors()->assertRedirect();
            $row = $this->getJson(route("admin.$module.ajax-list"))->assertOk()->assertJsonCount(1,'data')->json('data.0');
            $url = end($row)[0][1];
            $form = $this->get($url)->assertOk();
            if ($module === 'exchanges') {
                $this->patch(route('admin.exchanges.update',$form->viewData('exchange')),['status'=>'contacted'])->assertRedirect();
            } else {
                $record = $form->viewData('record');
                if ($module === 'customers') $this->assertSame('customer', $record->role);
                $this->put(route("admin.$module.update", $record), $data)->assertSessionHasNoErrors()->assertRedirect();
            }
        }
    }

    public function test_content_edits_return_to_the_correct_listing(): void
    {
        $this->actingAs(User::factory()->create(['role'=>'staff','is_active'=>true]), 'admin');
        foreach ([
            'categories'=>['name'=>'Rings','slug'=>'rings'],
            'banners'=>['title'=>'Welcome'],
            'promises'=>['title'=>'Quality'],
            'stories'=>['customer_name'=>'Buyer','quote'=>'Thank you','rating'=>5],
        ] as $module=>$fields) {
            $id = \Illuminate\Support\Facades\DB::table(AdminListController::MODULES[$module][1])->insertGetId($fields);
            $this->get(route("admin.$module.edit", $id))->assertOk();
            $this->put(route("admin.$module.update", $id),$fields + ['sort_order'=>1,'is_active'=>1])
                ->assertSessionHasNoErrors()->assertRedirect(route("admin.$module.index"));
        }
    }

    public function test_enrollment_installment_and_payment_pages_keep_the_workflow(): void
    {
        $this->actingAs(User::factory()->create(['role'=>'staff','is_active'=>true]), 'admin');
        $customer = User::factory()->create(['role'=>'customer','phone'=>'9900000000','is_active'=>true]);
        $this->post(route('admin.enrolments.store'), ['phone'=>$customer->phone,'scheme_id'=>1])->assertSessionHasErrors('phone');
        $customer->forceFill(['phone_verified_at' => now(), 'kyc_status' => 'verified'])->save();
        $plan = Scheme::create(['name'=>'Plan','slug'=>'plan','duration_months'=>2,'monthly_amount'=>100,'due_day'=>5,'is_active'=>true]);
        $this->post(route("admin.enrolments.store"), ['phone'=>$customer->phone,'scheme_id'=>$plan->id])
            ->assertRedirect(route('admin.enrolments.index'));
        $enrollment = CustomerScheme::firstOrFail();
        $this->get(route("admin.enrolments.edit", $enrollment->id))->assertOk();
        $first = $enrollment->installments()->firstOrFail();
        $this->post(route('admin.payments.store'), ['installment'=>$first->id,'amount'=>100,'paid_at'=>today()->toDateString()])->assertRedirect();
        $this->post(route("admin.installments.store"), ['enrollment'=>$enrollment->id,'start_date'=>today()->toDateString(),'monthly_amount'=>100])
            ->assertRedirect();
        $installment = $enrollment->installments()->where('status', '!=', 'paid')->firstOrFail();
        $this->get(route("admin.installments.edit", $installment->id))->assertOk();
        $this->getJson(route("admin.installments.ajax-list"))->assertJsonCount(2,'data');
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Record cash payment');
        $this->get(route('admin.payments.index'))->assertOk()->assertSee('Record cash payment');
        $this->get(route('admin.payments.add', ['installment' => $installment->id]))
            ->assertOk()->assertSee('cash-search')->assertSee($customer->phone)->assertSee('#'.$installment->id);
        $this->post(route('admin.payments.store'), ['installment'=>$installment->id,'amount'=>50,'paid_at'=>today()->toDateString()])
            ->assertSessionHasErrors('amount');
        $this->assertDatabaseCount('payments', 1);
        $this->post(route("admin.payments.store"), ['installment'=>$installment->id,'amount'=>100,'paid_at'=>today()->toDateString()])
            ->assertRedirect(route('admin.payments.index'));
        $this->get(route('admin.payments.index'))->assertOk()->assertSee('View / print cash receipt');
        $this->post(route('admin.payments.store'), ['installment'=>$installment->id,'amount'=>100,'paid_at'=>today()->toDateString()])
            ->assertSessionHasErrors('installment');
        $this->assertDatabaseCount('payments', 2);
        $this->getJson(route("admin.payments.ajax-list"))->assertOk()->assertJsonCount(2,'data')->assertSee('Receipt');
        $payment = $installment->payments()->firstOrFail();
        $this->get(route('admin.payments.receipt', $payment))->assertOk()->assertSee($payment->receipt_number)->assertSee('Cash');
        $this->assertSame('paid', $installment->refresh()->status);
        $this->assertEquals(auth('admin')->id(), $payment->recorded_by);
        $this->get(route("admin.payments.edit", $payment))->assertOk();
        $this->put(route("admin.payments.update", $payment), ['amount'=>1,'remarks'=>'Checked'])->assertRedirect();
        $this->assertDatabaseHas('payments',['id'=>$payment->id,'amount'=>100,'remarks'=>'Checked']);
        $this->getJson(route("admin.installments.ajax-list").'?mode=cash')->assertJsonCount(2,'data');
    }
}
