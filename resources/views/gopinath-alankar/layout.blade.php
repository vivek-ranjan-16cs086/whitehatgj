<!doctype html>
<html lang="en" data-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Gopinath Alankar | Gold, Diamond &amp; Silver Jewellery')</title>
@stack('head')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://cdn.jsdelivr.net">
<link rel="preconnect" href="https://lh3.googleusercontent.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
            href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=DM+Mono:wght@400;500&family=DM+Sans:ital,opsz,wght@0,9..40,300..700;1,9..40,300..700&family=Marcellus&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&display=swap"
            rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@flaticon/flaticon-uicons@3.3.1/css/all/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
<link rel="stylesheet" href="{{ asset('assets/gopinath-alankar/theme.css') }}">
<link rel="stylesheet" href="{{ asset('assets/gopinath-alankar/personal-brand.css') }}">
<link rel="stylesheet" href="{{ asset('assets/gopinath-alankar/catalogue.css') }}">
<link rel="stylesheet" href="{{ asset('assets/gopinath-alankar/scheme.css') }}">
@include('layouts.customer-typography')
<link rel="icon" type="image/png" href="{{ asset('assets/gopinath-alankar/brand-monogram.png') }}">
<style>
        .customer-story iframe {
            width: 100%;
            height: 100%;
        }
    </style>
<style>
        .hero-swiper {
            width: 100%;
            height: auto;
            aspect-ratio: var(--hero-desktop-ratio, auto);
            transition: height 0.3s ease;
        }

        .hero-swiper .swiper-wrapper {
            align-items: stretch;
        }

        .hero-swiper .swiper-slide {
            height: auto;
            display: flex;
        }

        .hero-swiper .swiper-slide a {
            display: block;
            width: 100%;
            height: 100%;
        }

        .hero-swiper .swiper-slide picture,
        .hero-swiper .hero-media {
            display: block;
            width: 100%;
            height: 100%;
        }

        .hero-swiper .swiper-slide img,
        .hero-swiper .swiper-slide video {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        @media (max-width: 767px) {
            .hero-swiper { aspect-ratio: var(--hero-mobile-ratio, auto); }
            .hero-swiper .hero-desktop-media { display: none; }
        }
        @media (min-width: 768px) {
            .hero-swiper .hero-mobile-media { display: none; }
        }
    </style>
<style>
        @keyframes luxuryMarquee {
            0% {
                transform: translateX(0%);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        .marquee-inner {
            animation: luxuryMarquee 38s linear infinite;
        }

        .marquee-inner:hover {
            animation-play-state: paused;
        }

        .marquee-reverse {
            animation-direction: reverse;
        }
    </style>
    <script src="{{ asset('assets/gopinath-alankar/swiper.js') }}" defer></script>
    <script src="{{ asset('assets/gopinath-alankar/home.js') }}" defer></script>
</head>
<body class="personal-storefront customer-typography">
    @include('gopinath-alankar.header')
    @if ($errors->any() || session('error'))
        <p class="bg-amber-50 px-4 py-2 text-center text-sm text-stone-900" role="alert">{{ $errors->first() ?: session('error') }}</p>
    @endif
    @if (session('success'))
        <p class="bg-amber-50 px-4 py-2 text-center text-sm text-stone-900" role="status">{{ session('success') }}</p>
    @endif
    @hasSection('page-content')
        @yield('page-content')
    @else
    @hasSection('page-content')
        @yield('page-content')
    @else
        @yield('content')
    @endif
    @endif
    @include('gopinath-alankar.footer')
    @if(config('mobile.enabled') && auth('web')->guest())
        @include('account.mobile')
    @endif
    @stack('scripts')
</body>
</html>
