<?php

namespace App\Http\Controllers;

use App\Models\SchemeSelection;
use App\Services\CustomerVerification;
use App\Services\MobileOtp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MobileAccountController extends Controller
{
    public function send(Request $request, MobileOtp $otp)
    {
        $otp->send($request);
        return response()->json(['resend_after' => 60]);
    }

    public function verify(Request $request, MobileOtp $otp)
    {
        $selection = $request->has('scheme_id') ? SchemeSelection::fromRequest($request) : null;
        $user = $otp->verify($request);
        $selection?->rememberFor($user);
        Auth::guard('web')->login($user);
        $request->session()->regenerate();
        $request->session()->forget('url.intended');
        return $request->expectsJson()
            ? response()->json(['redirect' => route('account.dashboard')])
            : to_route('account.dashboard');
    }

    public function show(Request $request)
    {
        $customer = $request->user()->refresh();
        $stage = match (true) {
            $customer->kyc_status === 'pending' => 2,
            $customer->kyc_status === 'details' || $request->boolean('edit') => 0,
            $customer->canEnrol() => 2,
            default => 1,
        };
        return view('account.verification', compact('customer', 'stage'));
    }

    public function details(Request $request, CustomerVerification $verification)
    {
        $verification->details($request->user(), $request);
        return to_route('verification.show');
    }

    public function submit(Request $request, CustomerVerification $verification)
    {
        $verification->submit($request->user(), $request);
        return to_route('verification.show');
    }
}
