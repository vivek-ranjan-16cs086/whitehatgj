<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_session_does_not_render_admin_navigation_on_staff_login(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $this->actingAs($customer, 'web')->get(route('admin.login'))
            ->assertOk()->assertSee('Staff sign-in')
            ->assertDontSee('id="admin-navigation"', false);
        $this->assertGuest('admin');
        $this->assertAuthenticatedAs($customer, 'web');
    }

    public function test_staff_can_sign_in_and_open_all_management_pages(): void
    {
        User::factory()->create(['role' => 'staff', 'phone' => '9900000001', 'is_active' => true]);
        Product::factory()->create();

        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.login'))->assertOk()
            ->assertSee('Staff sign-in')
            ->assertDontSee('id="header2-desktop-search-input"', false)
            ->assertDontSee('<footer', false);
        $this->post(route('admin.login.submit'), ['phone' => '9900000001', 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));

        foreach (['dashboard', 'content', 'customers', 'schemes', 'installments', 'payments', 'enquiries', 'exchanges', 'offers'] as $page) {
            $name = in_array($page, ['dashboard', 'content'], true) ? "admin.$page" : "admin.$page.index";
            $response = $this->get(route($name))->assertOk()
                ->assertSee('aria-label="Admin navigation"', false)
                ->assertDontSee('id="header2-desktop-search-input"', false)
                ->assertDontSee('<footer', false);
            $this->assertTrue($response->headers->hasCacheControlDirective('no-store'));
        }

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Recent activities');
        $this->getJson(route('admin.dashboard.ajax-list'))->assertOk()
            ->assertJsonPath('data.0.activity', 'Admin signed in')->assertJsonPath('data.0.ip_address', '127.0.0.1');
        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
        foreach (['dashboard', 'profile.edit', 'customers'] as $page) {
            $this->get(route($page === 'customers' ? 'admin.customers.index' : "admin.$page"))->assertRedirect(route('admin.login'))
                ->assertDontSee('aria-label="Admin navigation"', false);
        }
    }

    public function test_staff_can_open_separate_catalogue_and_exchange_forms(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'staff', 'is_active' => true]), 'admin');
        $product = Product::factory()->create();
        $location = \App\Models\StoreLocation::create(['name' => 'Main', 'address' => 'Market Road']);
        $exchange = \App\Models\ExchangeEnquiry::create(['name' => 'Test', 'phone' => '9900000001', 'metal' => 'gold']);
        $this->get(route('admin.content'))->assertOk()->assertDontSee('name="sku"', false);
        foreach (['categories', 'products', 'locations', 'stories', 'promises', 'banners'] as $section) {
            $this->get(route("admin.$section.add"))->assertOk()
                ->assertViewIs("admin.content.$section.create")->assertSee('Back to list');
        }
        $this->get(route('admin.content.settings.edit'))->assertOk();
        $this->get(route('admin.products.edit', $product))->assertOk()->assertSee($product->name);
        $this->get(route('admin.locations.edit', $location))->assertOk()->assertSee('Market Road');
        $this->get(route('admin.exchanges.edit', $exchange))->assertOk()->assertSee($exchange->phone);
    }

    public function test_offer_and_plan_forms_are_separate_from_the_lists(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'staff', 'is_active' => true]), 'admin');
        foreach (['offers' => 'title', 'schemes' => 'name'] as $section => $field) {
            $this->get(route("admin.$section.index"))->assertOk()->assertSee('+ Add New')
                ->assertDontSee('<dialog', false)->assertDontSee('name="'.$field.'"', false);
            $this->get(route("admin.$section.add"))->assertOk()->assertViewIs("admin.$section.create");
            $data = [$field => 'First', 'duration_months' => 10, 'due_day' => 5];
            $this->post(route("admin.$section.store"), $data)->assertRedirect(route("admin.$section.index"));
            $id = \Illuminate\Support\Facades\DB::table($section)->where($field, 'First')->value('id');
            $this->get(route("admin.$section.edit", $id))->assertOk()->assertViewIs("admin.$section.edit")->assertSee('First');
            $data[$field] = 'Updated';
            $this->put(route("admin.$section.update", $id), $data)->assertRedirect(route("admin.$section.index"));
            $this->assertDatabaseHas($section, ['id' => $id, $field => 'Updated']);
            $this->get(route("admin.$section.index"))->assertDontSee('Updated')->assertSee('table_data');
            $this->getJson(route("admin.$section.ajax-list"))->assertOk()
                ->assertJsonPath('data.0.1', 'Updated')->assertSee('Edit');
        }
    }

    public function test_activity_pages_filters_and_permissions(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'staff', 'is_active' => true]), 'admin');
        $url = route('admin.dashboard.ajax-list');
        $event = ['action' => 'admin.signed_in', 'details' => json_encode(['city' => 'Delhi', 'user_agent' => 'Sample browser']), 'created_at' => '2026-12-10 10:00:00'];
        \App\Models\AuditLog::insert([$event]);
        \App\Models\AuditLog::insert(array_fill(0, 105, ['action' => 'scheme.created', 'created_at' => '2026-12-11 10:00:00']));
        $this->getJson($url.'?draw=5&start=100&length=10')->assertOk()
            ->assertJsonPath('draw', 5)->assertJsonPath('recordsTotal', 106)
            ->assertJsonCount(6, 'data')->assertJsonPath('data.5.id', 106)->assertJsonPath('data.5.city', 'Delhi');
        $this->getJson($url.'?search[value]=browser&date=2026-12-10')->assertOk()
            ->assertJsonPath('recordsFiltered', 1)->assertJsonPath('recordsTotal', 106);
        $this->getJson($url.'?search[value]=browser&date=2026-12-11')->assertJsonCount(0, 'data');
        $this->getJson($url.'?order[0][column]=5&order[0][dir]=asc')->assertJsonPath('data.0.activity', 'Admin signed in');
        $this->getJson($url.'?length=1501')->assertUnprocessable();
        $this->actingAs(User::factory()->create(['role' => 'customer']), 'admin')->getJson($url)->assertForbidden();
    }

    public function test_customer_credentials_do_not_grant_workspace_access(): void
    {
        $customer = User::factory()->create(['role' => 'customer', 'phone' => '9900000002', 'is_active' => true]);

        $this->from(route('admin.login'))->post(route('admin.login.submit'), [
            'phone' => $customer->phone,
            'password' => 'password',
        ])->assertRedirect(route('admin.login'))->assertSessionHasErrors('phone');
        $this->assertGuest();

        $this->actingAs($customer, 'admin')->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('admin.installments.index'))->assertForbidden();
    }
}
