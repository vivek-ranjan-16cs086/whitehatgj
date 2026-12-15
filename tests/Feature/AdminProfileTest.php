<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_only_edit_their_own_profile_and_change_password(): void
    {
        $user = User::factory()->create(['role' => 'staff', 'is_active' => true]);
        $other = User::factory()->create();
        $this->actingAs($user, 'admin')->get('/admin/profile')->assertOk()->assertSee('Profile details');
        $data = ['id' => $other->id, 'role' => 'admin', 'name' => 'New Name', 'phone' => '9900000008', 'email' => 'new@example.org'];
        $this->put('/admin/profile', $data)->assertSessionHasErrors('current_password');
        $this->put('/admin/profile', $data + ['current_password' => 'password'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'New Name', 'role' => 'staff']);
        $this->assertSame($other->name, $other->fresh()->name);
        $credentials = ['password' => 'changed-password', 'password_confirmation' => 'changed-password'];
        $this->put('/admin/profile/password', $credentials + ['current_password' => 'wrong'])->assertSessionHasErrors('current_password');
        $this->put('/admin/profile/password', $credentials + ['current_password' => 'password'])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('changed-password', $user->fresh()->password));
    }

    public function test_photo_is_private_replaceable_and_removable(): void
    {
        Storage::fake('local');
        $user = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->actingAs($user, 'admin')->post('/admin/profile/photo', ['photo' => UploadedFile::fake()->create('bad.txt')])->assertSessionHasErrors('photo');
        foreach ([40, 60] as $size) {
            $this->post('/admin/profile/photo', ['photo' => UploadedFile::fake()->image('photo.png', 100, $size)])->assertSessionHasNoErrors();
            $this->get('/admin/profile/photo')->assertOk()->assertHeader('Content-Type', 'image/jpeg');
            $this->assertSame($size, getimagesizefromstring(Storage::disk('local')->get($user->adminPhotoPath()))[0]);
        }
        $this->get('/admin/profile')->assertSee('Replace photo');
        $this->actingAs(User::factory()->create(['role' => 'staff', 'is_active' => true]), 'admin')->get('/admin/profile/photo')->assertNotFound();
        $this->actingAs($user, 'admin')->delete('/admin/profile/photo')->assertRedirect('/admin/profile');
        $this->get('/admin/profile/photo')->assertNotFound();
    }

    public function test_customers_cannot_access_admin_settings(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'customer', 'is_active' => true]), 'admin');
        $this->get('/admin/profile')->assertForbidden();
        $this->put('/admin/profile')->assertForbidden();
        $this->put('/admin/profile/password')->assertForbidden();
        $this->post('/admin/profile/photo')->assertForbidden();
        $this->delete('/admin/profile/photo')->assertForbidden();
    }
}
