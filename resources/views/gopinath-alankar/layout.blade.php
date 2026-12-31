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
    html[data-theme="dark"] { color-scheme: dark; --ink:#f6f0e8; --muted:#c5b9aa; --cream:#191614; --paper:#211d1a; --line:#493f37; }
    html[data-theme="dark"] body, html[data-theme="dark"] .bg-white { background:var(--cream)!important; color:var(--ink)!important; }
    html[data-theme="dark"] header, html[data-theme="dark"] nav, html[data-theme="dark"] .bg-gray-50 { background:var(--paper)!important; color:#fff!important; }
    html[data-theme="dark"] header a, html[data-theme="dark"] header button, html[data-theme="dark"] header span, html[data-theme="dark"] header small, html[data-theme="dark"] header i, html[data-theme="dark"] nav a, html[data-theme="dark"] nav button { color:#fff!important; }
    html[data-theme="dark"] header input::placeholder { color:#d8d0c8!important; }
    html[data-theme="dark"] input, html[data-theme="dark"] textarea, html[data-theme="dark"] select { background:#2a2521!important;color:var(--ink)!important;border-color:var(--line)!important; }
    .site-preferences { position:relative; z-index:50; display:flex; justify-content:flex-end; gap:6px; align-items:center; min-height:42px; padding:5px 16px; border-bottom:1px solid #d8cbb9; background:#fffdfa; }
    .site-preferences select,.site-preferences button { border:0; background:transparent; color:#3d342b; font:12px Arial,sans-serif; cursor:pointer; padding:4px 7px; }
    html[data-theme="dark"] .site-preferences { background:rgba(35,30,27,.95);border-color:#655548; } html[data-theme="dark"] .site-preferences select,html[data-theme="dark"] .site-preferences button { color:#f6f0e8; }
    .goog-te-banner-frame.skiptranslate { display:none!important; } body { top:0!important; } .goog-logo-link,.goog-te-gadget span { display:none!important; } .goog-te-gadget { font-size:0!important; }
</style>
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
    <div class="site-preferences" aria-label="Site preferences">
        <label for="site-language" class="sr-only">Language</label>
        <select id="site-language" aria-label="Language">
            <option value="en">English</option><option value="hi">हिन्दी</option><option value="or">ଓଡ଼ିଆ</option>
        </select>
        <button type="button" id="theme-toggle" aria-label="Switch to dark theme">☾</button>
        <div id="google_translate_element" hidden></div>
    </div>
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
    <div class="border-t border-stone-200 bg-[#FAF8F5] py-4 text-center text-xs text-stone-500">
        Designed and developed by
        <a href="https://www.bnspire.in/" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#7A141A] hover:underline">Bnspire</a> Technologies
    </div>
    @if(config('mobile.enabled') && auth('web')->guest())
        @include('account.mobile')
    @endif
    @stack('scripts')
    <script>
        (function () {
            const root = document.documentElement, savedTheme = localStorage.getItem('site-theme') || 'light';
            const themeButton = document.getElementById('theme-toggle');
            const language = document.getElementById('site-language');
            root.dataset.theme = savedTheme;
            themeButton.textContent = savedTheme === 'dark' ? '☀' : '☾';
            themeButton.setAttribute('aria-label', savedTheme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme');
            themeButton.onclick = () => { const next = root.dataset.theme === 'dark' ? 'light' : 'dark'; root.dataset.theme = next; localStorage.setItem('site-theme', next); themeButton.textContent = next === 'dark' ? '☀' : '☾'; themeButton.setAttribute('aria-label', next === 'dark' ? 'Switch to light theme' : 'Switch to dark theme'); };
            language.onchange = () => { const select = document.querySelector('.goog-te-combo'); if (select) { select.value = language.value; select.dispatchEvent(new Event('change')); } localStorage.setItem('site-language', language.value); };
            const savedLanguage = localStorage.getItem('site-language'); if (savedLanguage) language.value = savedLanguage;
            window.googleTranslateElementInit = function () { new google.translate.TranslateElement({pageLanguage:'en', includedLanguages:'en,hi,or', autoDisplay:false}, 'google_translate_element'); };
        })();
    </script>
    <script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" defer></script>
</body>
</html>
