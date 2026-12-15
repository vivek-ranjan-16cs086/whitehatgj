@extends('account.workspace')
@section('title', 'My profile')
@section('dashboard')
@php
    $status = $customer->kyc_status;
@endphp
<header class="account-heading">
    <div><small>Account details</small><h1>My profile</h1></div>
    <span class="badge {{ $customer->canEnrol() ? 'good' : '' }}">
        {{ match ($status) {
            'verified' => '✓ KYC verified', 'pending' => 'KYC under review',
            'rejected' => 'Resubmission needed', default => 'Verification incomplete',
        } }}
    </span>
</header>
<section class="plan ga-details profile-panel">
    <ol class="progress" aria-label="Verification progress">
        @foreach(['Basic details', 'Aadhaar', 'Review'] as $i => $label)
            <li @class(['done' => $stage >= $i]) @if($stage === $i) aria-current="step" @endif>{{ $i + 1 }}. {{ $label }}</li>
        @endforeach
    </ol>
    @if(!$customer->phone_verified_at)
        <h2>Verify your mobile number</h2>
        <p>Your session started before mobile verification. Sign out and use your mobile number to continue.</p>
        <form method="post" action="{{ route('logout') }}">@csrf<button class="action" type="submit">Sign out</button></form>
    @elseif($stage === 0)
        <h2>Basic details</h2>
        <p>Mobile verified · {{ $customer->phone }}<br>Use the name and date of birth on your Aadhaar.</p>
        @if($status === 'verified')<p>Changing your identity details requires a new review.</p>@endif
        <form method="post" action="{{ route('verification.details') }}">
            @csrf
            <label>Full name<input name="name" required maxlength="150" autocomplete="name" value="{{ old('name', $customer->name === 'Customer' ? '' : $customer->name) }}"></label>
            <label>Date of birth<input name="date_of_birth" type="date" required value="{{ old('date_of_birth', $customer->date_of_birth?->toDateString()) }}"></label>
            <label>Email (optional)<input type="email" name="email" value="{{ old('email', $customer->email) }}"></label>
            <label>Address<textarea name="address" required rows="3">{{ old('address', $customer->address) }}</textarea></label>
            <button class="action" type="submit">Save & continue →</button>
        </form>
    @elseif($stage === 1)
        <h2>Upload masked Aadhaar</h2>
        @if($status === 'rejected')<p class="alert">Please resubmit. {{ $customer->kyc_reason }}</p>@endif
        <p>Upload both sides separately. Hide the first eight digits and cover any QR codes on both images. Use JPG or PNG, up to 4 MB per side.</p>
        <form method="post" action="{{ route('verification.submit') }}" enctype="multipart/form-data" id="aadhaar-upload">
            @csrf
            @foreach(['front' => 'Front side', 'back' => 'Back side'] as $side => $label)
                <div class="card-upload">
                    <label>Aadhaar · {{ $label }}<input type="file" name="aadhaar_{{ $side }}" accept="image/jpeg,image/png" required></label>
                    <img hidden alt="{{ $label }} preview">
                </div>
            @endforeach
            <label>Last four digits<input name="last_four" inputmode="numeric" pattern="[0-9]{4}" maxlength="4" required autocomplete="off"></label>
            <label class="consent"><input type="checkbox" name="consent" value="1" required> I have masked both images and consent to admin review for scheme eligibility. Both images will be removed after review.</label>
            <button class="action" type="submit">Submit for review →</button>
        </form>
        <script src="{{ asset('assets/js/aadhaar-preview.js') }}" defer></script>
        <p><a href="{{ route('verification.show', ['edit' => 1]) }}">Edit basic details</a></p>
    @elseif($status === 'pending')
        <h2>Documents received</h2>
        <p>Submitted {{ $customer->kyc_submitted_at?->format('j M Y') }}. An administrator will review both images before you can enrol.</p>
    @else
        <h2>You're verified</h2>
        <p>Approved {{ $customer->kyc_reviewed_at?->format('j M Y') }}. You can now choose a savings plan.</p>
    @endif
    @if($stage === 2)
        <dl class="review-summary">
            <div><dt>Customer</dt><dd>{{ $customer->name }}</dd></div>
            <div><dt>Mobile</dt><dd>{{ $customer->phone }}</dd></div>
            <div><dt>Date of birth</dt><dd>{{ $customer->date_of_birth?->format('j M Y') }}</dd></div>
            <div><dt>Email</dt><dd>{{ $customer->email ?: 'Not provided' }}</dd></div>
            <div><dt>Address</dt><dd>{{ $customer->address }}</dd></div>
            <div><dt>KYC status</dt><dd>{{ $status === 'pending' ? 'Under review' : '✓ Verified' }}</dd></div>
        </dl>
        <a class="action" href="{{ route('account.dashboard') }}">Go to dashboard →</a>
        <p>@if($status === 'pending')<a href="{{ route('verification.show') }}">Refresh status</a>
            @else<a href="{{ route('verification.show', ['edit' => 1]) }}">Edit details</a>@endif</p>
    @endif
</section>
@endsection
