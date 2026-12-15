<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Controller;
use App\Http\Resources\ApiResponse;
use App\Models\User;
use App\Services\MobileOtp;
use App\Services\CustomerVerification;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class CustomerAuthController extends Controller
{
    private const FIELDS = ['id', 'name', 'phone', 'email', 'address', 'date_of_birth', 'kyc_status', 'kyc_reason'];

    public function sendOtp(Request $request, MobileOtp $otp)
    {
        $otp->send($request);
        return ApiResponse::success(['expires_in' => 300, 'resend_after' => 60], 'Verification code requested.');
    }

    public function verifyOtp(Request $request, MobileOtp $otp)
    {
        return self::issue($otp->verify($request));
    }

    public function details(Request $request, CustomerVerification $verification)
    {
        $user = $verification->details($this->customer($request), $request);
        return ApiResponse::success(['user' => $user->only(self::FIELDS)], 'Basic details saved.')
            ->header('Cache-Control', 'no-store');
    }

    public function submitKyc(Request $request, CustomerVerification $verification)
    {
        $user = $verification->submit($this->customer($request), $request);
        return ApiResponse::success(['kyc_status' => $user->kyc_status], 'Submitted for admin review.', 202);
    }

    private static function signingKey(): string
    {
        return hash_hkdf('sha256', app('encrypter')->getKey(), 32, 'customer-api-jwt-v1');
    }

    public function register(Request $request, AccountController $accounts)
    {
        return self::issue($accounts->createCustomer($request), 201);
    }

    private static function issue(User $user, int $status = 200)
    {
        $expiry = now()->addDay();
        $token = JWT::encode([
            'iss' => config('app.url'),
            'aud' => 'customer-api',
            'sub' => (string) $user->id,
            'jti' => bin2hex(random_bytes(24)),
            'iat' => now()->timestamp,
            'exp' => $expiry->timestamp,
        ], self::signingKey(), 'HS256');
        Cache::put('customer:'.hash('sha256', $token), [
            'id' => $user->id,
            'version' => hash('sha256', $user->password),
            'mobile' => config('mobile.enabled'),
        ], $expiry);

        return ApiResponse::success([
            'user' => $user->only(self::FIELDS),
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_at' => $expiry->toISOString(),
        ], $status === 201 ? 'Registered successfully.' : 'Signed in successfully.', $status)
            ->header('Cache-Control', 'no-store');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string'],
        ]);
        $user = User::where('phone', $data['phone'])->where('role', 'customer')->where('is_active', true)->first();
        abort_unless($user && Hash::check($data['password'], $user->password), 401, 'Invalid credentials.');

        return self::issue($user);
    }

    private function customer(Request $request): User
    {
        $token = $request->bearerToken();
        abort_unless($token, 401, 'Unauthenticated.');
        try {
            $claims = JWT::decode($token, new Key(self::signingKey(), 'HS256'));
        } catch (\UnexpectedValueException | \DomainException $exception) {
            abort(401, 'Unauthenticated.');
        }
        abort_unless(($claims->iss ?? null) === config('app.url')
            && ($claims->aud ?? null) === 'customer-api'
            && ($claims->exp ?? 0) > now()->timestamp, 401, 'Unauthenticated.');

        $key = 'customer:'.hash('sha256', $token);
        $session = Cache::get($key);
        abort_unless($session && ($session['mobile'] ?? false) === config('mobile.enabled')
            && ($claims->sub ?? null) === (string) $session['id'], 401, 'Unauthenticated.');
        $user = User::find($session['id']);
        abort_unless($user && $user->is_active && $user->role === 'customer'
            && hash_equals($session['version'], hash('sha256', $user->password)), 401, 'Unauthenticated.');

        return $user;
    }

    public function me(Request $request)
    {
        return ApiResponse::success(['user' => $this->customer($request)->only(self::FIELDS)])
            ->header('Cache-Control', 'no-store');
    }

    public function logout(Request $request)
    {
        $this->customer($request);
        Cache::forget('customer:'.hash('sha256', $request->bearerToken()));

        return ApiResponse::success([], 'Signed out successfully.');
    }
}
