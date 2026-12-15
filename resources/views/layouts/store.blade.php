@extends('gopinath-alankar.layout')

@push('head')
    <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/platform.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/storefront.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/inner-storefront.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/storefront-extras.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/gopinath.css') }}">
    <style>.location-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}.location-card h2{font:25px var(--serif)}.location-card p{font-size:11px;line-height:1.8;color:#71695f}.location-actions{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-top:18px}.location-actions>a:not(.button){font-size:10px;color:#80643a}.inner-storefront .admin-section{scroll-margin-top:20px}@media(max-width:640px){.location-grid{grid-template-columns:1fr}}</style>
@endpush

@section('page-content')
    <div class="shop-home inner-storefront">
        <main class="inner-page">
            <div class="inner-container">@yield('content')</div>
        </main>
    </div>
@endsection
