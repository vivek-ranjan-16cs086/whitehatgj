<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminProfileController extends Controller
{
    private function staff(Request $request): User
    {
        $user = $request->user();
        abort_unless($user->is_active && in_array($user->role, ['admin', 'staff'], true), 403);

        return $user;
    }

    public function edit(Request $request)
    {
        $user = $this->staff($request);
        $hasPhoto = Storage::disk('local')->exists($user->adminPhotoPath());

        return view('admin.profile', compact('user', 'hasPhoto'));
    }

    public function update(Request $request)
    {
        $user = $this->staff($request);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'regex:/^\+?[0-9]{7,19}$/', Rule::unique('users')->ignore($user)],
            'email' => ['required', 'email', 'max:190', Rule::unique('users')->ignore($user)],
            'address' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($user->phone !== $data['phone'] || $user->email !== $data['email']) {
            $request->validate(['current_password' => ['required', 'string', 'current_password']]);
        }
        if ($user->email !== $data['email']) {
            $user->email_verified_at = null;
        }
        $user->fill($data);
        if ($user->isDirty()) {
            $credentialsChanged = $user->isDirty(['phone', 'email']);
            $user->save();
            AuditLog::record($request, $credentialsChanged ? 'admin.credentials.updated' : 'admin.profile.updated', $user);
        }

        return to_route('admin.profile.edit')->with('success', 'Profile updated.');
    }

    public function photo(Request $request)
    {
        $path = $this->staff($request)->adminPhotoPath();
        $disk = Storage::disk('local');
        abort_unless($disk->exists($path), 404);

        return $disk->response($path, null, ['Content-Type' => 'image/jpeg', 'Cache-Control' => 'private, no-store']);
    }

    public function upload(Request $request)
    {
        $user = $this->staff($request);
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=4096,max_height=4096'],
        ]);
        $source = @imagecreatefromstring($request->file('photo')->get());
        if (!$source) {
            throw ValidationException::withMessages(['photo' => 'Choose a readable JPEG, PNG or WebP image.']);
        }

        $width = imagesx($source);
        $height = imagesy($source);
        $side = min($width, $height);
        $size = min(512, $side);
        $avatar = imagecreatetruecolor($size, $size);
        imagefill($avatar, 0, 0, imagecolorallocate($avatar, 255, 255, 255));
        imagecopyresampled($avatar, $source, 0, 0, intdiv($width - $side, 2), intdiv($height - $side, 2), $size, $size, $side, $side);
        ob_start();
        imagejpeg($avatar, null, 90);
        $jpeg = ob_get_clean();
        if (!$jpeg || !Storage::disk('local')->put($user->adminPhotoPath(), $jpeg)) {
            return back()->withErrors(['photo' => 'Unable to save your photo. Please try again.']);
        }

        AuditLog::record($request, 'admin.photo.updated', $user);
        return to_route('admin.profile.edit')->with('success', 'Profile photo updated.');
    }

    public function remove(Request $request)
    {
        $user = $this->staff($request);
        $disk = Storage::disk('local');
        if (!$disk->exists($user->adminPhotoPath()) || !$disk->delete($user->adminPhotoPath())) {
            return back()->withErrors(['photo' => 'Unable to remove your photo.']);
        }

        AuditLog::record($request, 'admin.photo.removed', $user);
        return to_route('admin.profile.edit')->with('success', 'Profile photo removed.');
    }

    public function password(Request $request)
    {
        $user = $this->staff($request);
        $data = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ]);

        $user->password = $data['password'];
        $user->setRememberToken(Str::random(60));
        $user->save();
        AuditLog::record($request, 'admin.password.changed', $user);
        if (config('session.driver') === 'database') {
            DB::connection(config('session.connection'))->table(config('session.table'))
                ->where('user_id', $user->id)->where('id', '!=', $request->session()->getId())->delete();
        }
        $request->session()->regenerate(true);

        return to_route('admin.profile.edit')->with('success', 'Password changed.');
    }
}
