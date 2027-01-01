<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CustomerVerification 
{
    public function details(User $user, Request $request): User
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'email' => ['nullable', 'email', 'max:190', Rule::unique('users')->ignore($user)],
            'date_of_birth' => 'required|date_format:Y-m-d|before:today',
            'address' => 'required|string|max:2000',
            'phone' => 'prohibited',
        ]);
        return DB::transaction(function () use ($user, $data) {
            $user = User::lockForUpdate()->findOrFail($user->id);
            abort_unless($user->phone_verified_at && $user->role === 'customer' && $user->is_active, 403);
            abort_if($user->kyc_status === 'pending', 409, 'Wait for the review to finish.');
            $user->fill($data);
            if ($user->isDirty('email')) $user->email_verified_at = null;
            if ($user->kyc_status !== 'verified' || $user->isDirty(['name', 'date_of_birth', 'address'])) {
                $user->kyc_status = 'upload';
            }
            $user->save();
            return $user;
        });
    }

    public function submit(User $user, Request $request): User
    {
        $imageRules = ['required', 'image', 'mimes:jpg,jpeg,png', 'max:4096', 'dimensions:max_width=5000,max_height=5000'];
        $data = $request->validate([
            'aadhaar_front' => $imageRules,
            'aadhaar_back' => $imageRules,
            'last_four' => ['required', 'string', 'digits:4'],
            'consent' => 'accepted',
        ]);
        if (hash_file('sha256', $data['aadhaar_front']->getRealPath()) === hash_file('sha256', $data['aadhaar_back']->getRealPath())) {
            throw ValidationException::withMessages(['aadhaar_back' => 'Choose a different photo for the back of your Aadhaar.']);
        }
        return DB::transaction(function () use ($user, $data) {
            $user = User::lockForUpdate()->findOrFail($user->id);
            abort_unless($user->role === 'customer' && $user->is_active && $user->phone_verified_at
                && in_array($user->kyc_status, ['upload', 'rejected'], true), 409, 'Complete your basic details first.');
            abort_unless(filled($user->name) && $user->date_of_birth, 409, 'Complete your basic details first.');
            $paths = [];
            $disk = Storage::disk('local');
            try {
                $images = [];
                foreach (['front', 'back'] as $side) {
                    $image = $data['aadhaar_'.$side];
                    $paths[] = $path = 'kyc/'.Str::uuid().'.enc';
                    abort_unless($disk->put($path, Crypt::encryptString($image->get())), 500);
                    $images[$side] = ['path' => $path, 'mime' => $image->getMimeType()];
                }
                // Keep the original front image keys for pending single-image reviews.
                $user->kyc_document = $images['front'] + ['back' => $images['back'], 'last_four' => $data['last_four']];
                $user->kyc_status = 'pending';
                $user->kyc_reason = null;
                $user->kyc_reviewed_at = $user->kyc_reviewer_id = null;
                $user->kyc_submitted_at = now();
                $user->save();
            } catch (\Throwable $e) {
                $disk->delete($paths);
                throw $e;
            }
            return $user;
        });
    }
}
