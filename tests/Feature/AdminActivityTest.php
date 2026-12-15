<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminActivityTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_history_survives_deletion_and_is_searchable(): void
    {
        Storage::fake('public');
        $staff = User::factory()->create(['name'=>'Sample Staff','role'=>'staff','is_active'=>true]);
        $this->actingAs($staff, 'admin')->withHeader('User-Agent', 'Test browser');
        $this->post(route('admin.products.store'), [])->assertSessionHasErrors('name');
        $this->assertDatabaseCount('audit_logs', 0);
        $this->post(route('admin.products.store'), [
            'name'=>'Gold ring', 'image'=>UploadedFile::fake()->image('ring.png'), 'is_active'=>1,
        ])->assertSessionHasNoErrors();
        $product = Product::sole();
        $this->put(route('admin.products.update', $product), [
            'name'=>'Rose gold ring', 'is_active'=>1,
        ])->assertSessionHasNoErrors();
        $this->delete(route('admin.products.destroy', $product))->assertRedirect();
        $this->assertModelMissing($product);
        $events = AuditLog::orderBy('id')->get();
        $this->assertSame(['storefront.product.created','storefront.product.updated','storefront.product.deleted'],
            $events->pluck('action')->all());
        foreach ($events as $event) {
            $this->assertSame($staff->id, $event->user_id);
            $this->assertSame($product->id, $event->subject_id);
            $this->assertSame(Product::class, $event->subject_type);
            $this->assertSame('Test browser', $event->details['user_agent']);
            $this->assertSame('127.0.0.1', $event->ip_address);
        }
        $this->assertSame('Gold ring', $events[0]->details['subject_label']);
        $this->assertContains('name', $events[1]->details['changed_fields']);
        $url = route('admin.dashboard.ajax-list');
        $this->getJson($url.'?search[value]=Rose')->assertJsonPath('recordsFiltered', 2)
            ->assertJsonPath('data.0.actor','Sample Staff')
            ->assertJsonPath('data.0.activity', "Storefront product deleted #{$product->id} · Rose gold ring");
        $this->getJson($url.'?search[value]=Sample')->assertJsonPath('recordsFiltered',3);
    }

    public function test_credential_changes_are_logged_without_values_or_secrets(): void
    {
        $staff = User::factory()->create(['role'=>'admin','is_active'=>true]);
        $this->actingAs($staff, 'admin');
        $data = ['password'=>'test-new-password','password_confirmation'=>'test-new-password'];
        $this->put('/admin/profile/password', $data + ['current_password'=>'invalid'])->assertSessionHasErrors();
        $this->assertDatabaseCount('audit_logs', 0);
        $this->put('/admin/profile', [
            'name'=>$staff->name, 'phone'=>'9900011111', 'email'=>'updated@example.org', 'current_password'=>'password',
        ])->assertSessionHasNoErrors();
        $this->put('/admin/profile/password', $data + ['current_password'=>'password'])->assertSessionHasNoErrors();
        $this->post(route('admin.logout'))->assertRedirect();
        $events = AuditLog::orderBy('id')->get();
        $this->assertSame(['admin.credentials.updated','admin.password.changed','admin.signed_out'],
            $events->pluck('action')->all());
        $this->assertSame($staff->id, $events->last()->user_id);
        foreach (['9900011111','updated@example.org','test-new-password',$staff->fresh()->password,'remember_token','current_password'] as $secret) {
            $this->assertStringNotContainsString($secret, $events->toJson());
        }
    }
}
