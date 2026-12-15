<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_swagger_covers_api_routes(): void
    {
        $this->get('/api/documentation')->assertOk()->assertSee('SwaggerUIBundle');
        $spec = json_decode(file_get_contents(public_path('openapi.json')), true, flags: JSON_THROW_ON_ERROR);
        foreach (app('router')->getRoutes() as $route) {
            if (str_starts_with($route->uri(), 'api/v1/')) {
                $path = str_replace(['api/v1/', '{product}', '{scheme}'], ['/', '{slug}', '{slug}'], $route->uri());
                $this->assertArrayHasKey(strtolower($route->methods()[0]), $spec['paths'][$path]);
            }
        }
    }

    private const PHONE = ['phone' => '9876543210'];
    private const DETAILS = ['name' => 'Test Customer', 'date_of_birth' => '1990-12-01', 'address' => 'Mumbai'];

    public function test_forms_and_session(): void
    {
        $this->get('/login')->assertNotFound();
        $this->get('/register')->assertNotFound();
        $this->get('/')->assertOk()->assertSee('data-account-open', false)
            ->assertSee('<dialog id="customer-access"', false)->assertSee('Send OTP');
        $this->get('/account')->assertRedirect(route('home').'#account');
        $this->postJson('/account/otp/send', self::PHONE)->assertOk()->assertJsonPath('resend_after', 60);
        $this->assertDatabaseCount('users', 0);
        $this->postJson('/account/otp/verify', self::PHONE + ['otp' => '111111'])->assertUnprocessable()->assertJsonValidationErrors('otp');
        $this->postJson('/account/otp/verify', self::PHONE + ['otp' => '444444'])->assertOk()->assertJsonPath('redirect', route('account.dashboard'));
        $this->get(route('account.dashboard'))->assertOk()->assertSee('Complete verification');
        $this->get('/')->assertOk()->assertDontSee('<dialog id="customer-access"', false);
        $this->get(route('verification.show'))->assertOk()->assertSee('Basic details');
        $this->post(route('verification.details'), self::DETAILS)->assertRedirect();
        $this->get(route('verification.show'))->assertOk()->assertSee('Upload masked Aadhaar')
            ->assertDontSee('card_name')->assertDontSee('card_dob')
            ->assertSee('aadhaar_front')->assertSee('aadhaar_back');
        $this->post('/logout');
        $this->postJson('/account/otp/verify', self::PHONE + ['otp' => '444444'])->assertUnprocessable()->assertJsonValidationErrors('otp');
        $this->travel(61)->seconds();
        $this->postJson('/account/otp/send', self::PHONE);
        $this->postJson('/account/otp/verify', self::PHONE + ['otp' => '444444'])->assertOk()->assertJsonPath('redirect', route('account.dashboard'));
        $this->assertDatabaseCount('users', 1);
    }

    public function test_login_boundaries(): void
    {
        foreach (['admin','staff','customer'] as $i => $role) {
            $phone = ['phone' => '991234567'.$i];
            User::factory()->create($phone + ['role' => $role, 'is_active' => $role !== 'customer']);
            $this->postJson('/account/otp/send', $phone)->assertUnprocessable()->assertJsonValidationErrors('phone');
            $this->postJson('/api/v1/auth/otp/send', $phone)->assertUnprocessable();
        }
        $this->postJson('/api/v1/auth/login', self::PHONE)->assertNotFound();
        $this->post('/admin/login', self::PHONE + ['password' => '444444'])->assertSessionHasErrors('phone');
        $this->assertGuest('admin');
    }

    public function test_limit_and_expiry(): void
    {
        $send = '/api/v1/auth/otp/send';
        $verify = '/api/v1/auth/otp/verify';
        $this->postJson($send, self::PHONE)->assertOk();
        $this->postJson($send, self::PHONE)->assertStatus(429);
        for ($i = 0; $i < 5; $i++) {
            $this->postJson($verify, self::PHONE + ['otp' => '111111'])->assertUnprocessable();
        }
        $this->postJson($verify, self::PHONE + ['otp' => '444444'])->assertUnprocessable();
        $this->travel(61)->seconds();
        $this->postJson($send, self::PHONE)->assertOk();
        $this->travel(301)->seconds();
        $this->postJson($verify, self::PHONE + ['otp' => '444444'])->assertUnprocessable();
        $this->assertDatabaseCount('users', 0);
    }

    private function token(): string
    {
        $this->postJson('/api/v1/auth/otp/send', self::PHONE)->assertOk()->assertJsonMissingPath('data.otp');
        return $this->postJson('/api/v1/auth/otp/verify', self::PHONE + ['otp' => '444444', 'role' => 'admin'])
            ->assertOk()->assertJsonMissingPath('data.user.password')->json('data.access_token');
    }

    public function test_token_lifecycle(): void
    {
        $token = $this->token();
        $this->assertCount(3, explode('.', $token));
        $this->withToken('invalid.'.$token)->getJson('/api/v1/auth/me')->assertUnauthorized();
        $this->withToken($token)->getJson('/api/v1/auth/me')->assertOk()->assertJsonPath('data.user.kyc_status', 'details');
        $this->postJson('/api/v1/auth/logout')->assertOk()->assertJsonPath('data', []);
        $this->getJson('/api/v1/auth/me')->assertUnauthorized();
        $this->travel(61)->seconds();
        $this->postJson('/api/v1/auth/otp/send', self::PHONE)->assertOk();
        $this->travelBack();
        $next = $this->postJson('/api/v1/auth/otp/verify', self::PHONE + ['otp' => '444444'])
            ->assertOk()->json('data.access_token');
        $this->withToken($next)->getJson('/api/v1/auth/me')->assertOk();
        $this->travel(25)->hours();
        $this->getJson('/api/v1/auth/me')->assertUnauthorized();
    }

    public function test_kyc_and_admin_review(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        $this->withToken($this->token());
        $customer = User::sole();
        $plan = \App\Models\Scheme::create(['name'=>'Plan','slug'=>'plan','duration_months'=>2,'monthly_amount'=>100,'due_day'=>5,'is_active'=>true]);
        $this->actingAs($customer, 'web')->post(route('schemes.enrol', $plan))->assertForbidden();
        $this->putJson('/api/v1/account/details', self::DETAILS + self::PHONE)->assertUnprocessable();
        $this->putJson('/api/v1/account/details', self::DETAILS)->assertOk()->assertJsonPath('data.user.kyc_status', 'upload');
        $staff = User::factory()->create(['role' => 'staff']);
        $admin = User::factory()->create(['role' => 'admin']);
        $image = \Illuminate\Http\UploadedFile::fake()->image('front.jpg');
        foreach (['aadhaar_front' => 'aadhaar_back', 'aadhaar_back' => 'aadhaar_front'] as $given => $missing) {
            $this->postJson('/api/v1/account/kyc', [$given => $image])->assertUnprocessable()
                ->assertJsonValidationErrors($missing, 'data.errors');
        }
        $this->postJson('/api/v1/account/kyc', [
            'aadhaar_front' => $image, 'aadhaar_back' => $image,
            'last_four' => '1234', 'consent' => '1',
        ])->assertUnprocessable()->assertJsonValidationErrors('aadhaar_back', 'data.errors');
        foreach (['rejected', 'verified'] as $decision) {
            $this->post('/api/v1/account/kyc', [
                'aadhaar_front' => \Illuminate\Http\UploadedFile::fake()->image('front.jpg'),
                'aadhaar_back' => \Illuminate\Http\UploadedFile::fake()->image('back.png'),
                'last_four' => '1234', 'consent' => '1',
            ], ['Accept' => 'application/json'])->assertStatus(202);
            $path = $customer->refresh()->kyc_document['path'];
            $this->assertSame('pending', $customer->kyc_status);
            $this->actingAs($customer, 'web')->post(route('schemes.enrol', $plan))->assertForbidden();
            $back = $customer->kyc_document['back']['path'];
            $this->assertNotSame($path, $back);
            $this->actingAs($staff, 'admin')->get(route('admin.kyc.document', $customer))->assertForbidden();
            $this->post(route('admin.kyc.decide', $customer), [
                'decision' => 'verified', 'submission' => hash('sha256', $path),
            ])->assertForbidden();
            $this->assertSame('pending', $customer->refresh()->kyc_status);
            $this->get(route('admin.kyc.document', [$customer, 'back']))->assertForbidden();
            $this->actingAs($admin, 'admin')->get(route('admin.kyc.index'))->assertOk()->assertSee('1234')
                ->assertSee('Front side')->assertSee('Back side');
            $this->get(route('admin.kyc.document', [$customer, 'back']))->assertOk()->assertHeader('Content-Type', 'image/png');
            $this->get(route('admin.kyc.document', $customer))->assertOk()->assertHeader('Content-Type', 'image/jpeg');
            $this->post(route('admin.kyc.decide', $customer), [
                'decision' => $decision, 'reason' => 'Unclear photo', 'submission' => hash('sha256', $path),
            ])->assertRedirect();
            \Illuminate\Support\Facades\Storage::disk('local')->assertMissing($path);
            \Illuminate\Support\Facades\Storage::disk('local')->assertMissing($back);
            $this->getJson('/api/v1/auth/me')->assertJsonPath('data.user.kyc_status', $decision);
            $this->assertEquals($admin->id, $customer->refresh()->kyc_reviewer_id);
            $this->assertNotNull($customer->kyc_reviewed_at);
            if ($decision === 'rejected') {
                $this->actingAs($customer, 'web')->post(route('schemes.enrol', $plan))->assertForbidden();
            }
        }
        $this->actingAs($customer->refresh(), 'web')->post(route('schemes.enrol', $plan))->assertRedirect();
        $this->assertDatabaseHas('customer_schemes', ['user_id' => $customer->id]);
    }
}
