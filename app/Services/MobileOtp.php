<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MobileOtp
{
    private function phone(Request $request): string
    {
        $data = $request->validate(['phone' => ['required', 'string', 'regex:/^(?:\+?91)?[6-9]\d{9}$/D']]);
        return substr($data['phone'], -10);
    }

    private function lookup(string $phone): ?User
    {
        $users = User::whereIn('phone', [$phone, '+91'.$phone, '91'.$phone])->get();
        if ($users->count() > 1 || ($users->isNotEmpty() && (!$users->first()->is_active || $users->first()->role !== 'customer'))) {
            throw ValidationException::withMessages(['phone' => 'This number cannot be used here. Contact the store.']);
        }
        return $users->first();
    }

    public function send(Request $request): string
    {
        $phone = $this->phone($request);
        $this->lookup($phone);
        $url = config('mobile.endpoint');
        // Tests must never depend on CI or developer-machine SMS settings.
        // Local keeps the existing fallback, while production always uses SMS.
        $demo = app()->environment('testing') || (app()->environment('local') && !$url);
        if (!$demo && (!str_starts_with((string) $url, 'https://') || !config('mobile.token'))) {
            throw ValidationException::withMessages(['phone' => 'SMS delivery is not configured. Please contact the store.']);
        }
        $key = 'otp:'.hash('sha256', $phone);
        abort_unless(Cache::add($key.':cooldown', true, 60), 429, 'Please wait one minute before requesting a new code.');
        $code = $demo ? '444444' : (string) random_int(100000, 999999);
        try {
            $sent = $demo || Http::withoutRedirecting()->timeout(8)->withToken(config('mobile.token'))
                ->post($url, ['phone' => '+91'.$phone, 'otp' => $code])->successful();
        } catch (ConnectionException) {
            $sent = false;
        }
        if (!$sent) {
            throw ValidationException::withMessages(['phone' => 'SMS could not be sent. Try again in a minute.']);
        }
        Cache::lock($key.':lock', 10)->block(3, function () use ($key, $code, $demo) {
            Cache::put($key, [
                'digest' => hash_hmac('sha256', $code, config('app.key')),
                'attempts' => 5,
                'demo' => $demo,
                'expires' => now()->timestamp + 300,
            ], 300);
        });
        return $phone;
    }

    public function verify(Request $request): User
    {
        $phone = $this->phone($request);
        $code = $request->validate(['otp' => ['required', 'string', 'digits:6']])['otp'];
        $key = 'otp:'.hash('sha256', $phone);
        return Cache::lock($key.':lock', 10)->block(3, function () use ($key, $phone, $code) {
            $challenge = Cache::pull($key);
            $ttl = ($challenge['expires'] ?? 0) - now()->timestamp;
            if ($ttl <= 0 || ($challenge['demo'] && !app()->environment('local', 'testing'))
                || !hash_equals($challenge['digest'], hash_hmac('sha256', $code, config('app.key')))) {
                if ($ttl > 0 && --$challenge['attempts'] > 0) {
                    Cache::put($key, $challenge, $ttl);
                }
                throw ValidationException::withMessages(['otp' => 'Incorrect or expired code. Request a new code if needed.']);
            }
            $user = $this->lookup($phone) ?? new User([
                'phone' => $phone, 'name' => 'Customer', 'password' => Str::random(48),
            ]);
            $user->phone_verified_at = now();
            $user->save();
            return $user->refresh();
        });
    }
}
