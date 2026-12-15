<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\StorefrontSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalogue_and_suggestions_share_public_products(): void
    {
        $visible = Product::factory()->create(['name' => 'Lotus Ring']);
        $hidden = Product::factory()->create(['name' => 'Lotus Hidden', 'is_active' => false]);
        $this->get('/api/v1/products?q=lotus&selection=gold')->assertOk()
            ->assertJsonPath('data.meta.total', 1)->assertJsonPath('data.items.0.slug', $visible->slug);
        $this->get('/api/v1/products?q=lotus&suggestions=1')->assertOk()
            ->assertJsonCount(1, 'data')->assertJsonPath('data.0.url', $visible->catalogueUrl());
        $this->get('/api/v1/products/'.$visible->slug)->assertOk()->assertJsonCount(0, 'data.related');
        $this->get('/api/v1/products/'.$hidden->slug)->assertNotFound();
        $this->get('/api/v1/products?selection=invalid')->assertUnprocessable()->assertJsonValidationErrors('selection', 'data.errors');
    }

    public function test_home_and_public_feeds_limit_settings(): void
    {
        StorefrontSetting::create(['setting_key' => 'private_key', 'setting_value' => 'private-value']);
        Product::factory()->create(['is_active' => false]);
        $this->get('/api/v1/home')->assertOk()->assertJsonCount(0, 'data.new_arrivals')
            ->assertJsonMissingPath('data.settings.private_key');
        foreach (['stores', 'categories', 'offers', 'schemes', 'gold-rate'] as $path) {
            $this->get('/api/v1/'.$path)->assertOk()->assertJsonStructure(['message', 'status', 'data'])
                ->assertJsonPath('status', true)->assertJsonPath('message', 'Fetched successfully.');
        }
    }

    public function test_error_responses_have_the_same_fields(): void
    {
        $this->get('/api/v1/missing')->assertNotFound()->assertExactJson([
            'message' => 'Resource not found.', 'status' => false, 'data' => [],
        ]);
        $this->postJson('/api/v1/home')->assertStatus(405)->assertJsonPath('status', false);
        $this->postJson('/api/v1/auth/otp/send')->assertUnprocessable()
            ->assertJsonPath('status', false)->assertJsonValidationErrors('phone', 'data.errors');
        for ($i = 0; $i < 6; $i++) {
            $this->postJson('/api/v1/enquiries')->assertUnprocessable();
        }
        $this->postJson('/api/v1/enquiries')->assertStatus(429)->assertHeader('Retry-After')
            ->assertJsonPath('status', false)->assertJsonPath('data', []);
    }

    public function test_public_submissions_return_json(): void
    {
        $this->post('/api/v1/enquiries')->assertUnprocessable()->assertJsonValidationErrors('phone', 'data.errors');
        $contact = ['name' => 'Test', 'phone' => '1234567890'];
        $this->postJson('/api/v1/enquiries', $contact)->assertCreated()->assertJsonPath('data', [])->assertJsonPath('status', true);
        $this->postJson('/api/v1/exchange', $contact + ['metal' => 'gold'])->assertCreated();
        $this->postJson('/api/v1/newsletter/subscribe', ['email' => 'test@example.com'])->assertOk();
    }
}
