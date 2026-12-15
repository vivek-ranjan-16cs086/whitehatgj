@extends('layouts.admin')
@section('page-title', 'Staff sign-in')

@section('content')
<section class="panel admin-login-panel" aria-labelledby="staff-login">
    <div class="admin-login-brand">
        <img src="{{ asset('assets/gopinath-alankar/brand-monogram.png') }}" width="42" height="42" alt="">
        <span>Gopinath Alankar</span>
    </div>
    <h1 id="staff-login">Staff sign-in</h1>
    @if($errors->any())<p class="admin-notice admin-error" role="alert">{{ $errors->first() }}</p>@endif
    <form method="post" action="{{ route('admin.login.submit') }}" class="form-stack">
        @csrf
        <label>Mobile number<input name="phone" type="tel" autocomplete="username" value="{{ old('phone') }}" required autofocus></label>
        <label>Password<input name="password" type="password" autocomplete="current-password" required></label>
        <button class="button button-dark" type="submit">Sign in</button>
    </form>
</section>
@endsection
