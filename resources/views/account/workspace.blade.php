@extends('account.mobile-shell')
@push('account-styles')
    <link rel="stylesheet" href="{{ asset('assets/css/customer-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/customer-portal.css') }}">
@endpush
@section('workspace')
@php
    $member = auth('web')->user();
    $links = [
        'dashboard' => ['Overview', 'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z'],
        'payments' => ['Payments', 'M3 5h18v14H3z M3 10h18 M6 15h4'],
        'notifications' => ['Notifications', 'M5 17h14l-2-4V9a5 5 0 0 0-10 0v4z M10 20q2 3 4 0 M12 2v2'],
        'enquiries' => ['Enquiries', 'M3 4h18v13H9l-6 4z M7 9h10 M7 13h6'],
        'profile' => ['My profile', 'M8 8a4 4 0 1 0 8 0 4 4 0 0 0-8 0 M4 21a8 7 0 0 1 16 0'],
    ];
@endphp
<div class="portal">
    <aside class="portal-menu">
        <div class="member">
            <span>{{ mb_strtoupper(mb_substr($member->name, 0, 1)) }}</span>
            <div><b>{{ $member->name }}</b><small>••••• {{ substr($member->phone ?? '', -5) }}</small></div>
        </div>
        <nav aria-label="Account">
            @foreach($links as $key => [$label, $icon])
                <a href="{{ route('account.'.$key) }}" @if(request()->routeIs('account.'.$key) || ($key === 'payments' && request()->routeIs('account.payment-options')) || ($key === 'profile' && request()->routeIs('verification.*'))) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $icon }}"/></svg>{{ $label }}
                </a>
            @endforeach
        </nav>
        <a class="store-link" href="{{ route('stores.index') }}">Find a showroom ↗</a>
    </aside>
    <main class="savings">
        @if(session('success'))<p class="notice" role="status">{{ session('success') }}</p>@endif
        @if(session('error') || $errors->any())<p class="notice" role="alert">{{ session('error') ?: $errors->first() }}</p>@endif
        @yield('dashboard')
    </main>
</div>
@endsection
