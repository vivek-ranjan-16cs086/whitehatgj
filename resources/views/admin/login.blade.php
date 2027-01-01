@extends('layouts.admin')
@section('page-title', 'Staff sign-in')

@section('content')
<section class="panel admin-login-panel" aria-labelledby="staff-login">
    <aside class="admin-login-visual">
        <img src="{{ asset('assets/gopinath-alankar/brand-monogram.png') }}" width="58" height="58" alt="">
        <span class="admin-login-kicker">GOPINATH ALANKAR</span>
        <h2>Everything your store needs, in one place.</h2>
        <p>Manage customers, jewellery plans, payments and KYC reviews from your secure workspace.</p>
        <div class="admin-login-pulse"><i></i><span>Secure staff workspace</span></div>
    </aside>
    <div class="admin-login-form">
        <div class="admin-login-brand"><span>Welcome back</span></div>
        <h1 id="staff-login">Staff sign-in</h1>
        <p class="admin-login-subtitle">Enter your credentials to continue to the admin dashboard.</p>
        @if($errors->any())<p class="admin-notice admin-error" role="alert">{{ $errors->first() }}</p>@endif
        <form method="post" action="{{ route('admin.login.submit') }}" class="form-stack">
            @csrf
            <label>Mobile number<input name="phone" type="tel" autocomplete="username" value="{{ old('phone') }}" required autofocus placeholder="Enter mobile number"></label>
            <label>Password<input name="password" type="password" autocomplete="current-password" required placeholder="Enter password"></label>
            <button class="button button-dark" type="submit">Sign in to dashboard <span aria-hidden="true">→</span></button>
        </form>
        <small class="admin-login-note">Authorised staff only · Your session is protected</small>
    </div>
</section>
@endsection
