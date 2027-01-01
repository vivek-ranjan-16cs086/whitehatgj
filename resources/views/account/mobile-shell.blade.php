<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="no-referrer">
    <title>@yield('title') | Gopinath Alankar</title>
    <link rel="stylesheet" href="{{ asset('assets/css/access.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/mobile-account.css') }}?v=2">
    <link rel="stylesheet" href="{{ asset('assets/css/otp.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/gopinath.css') }}?v=20270101-footer4">
    @stack('account-styles')
</head>
<body>
<header class="mobile-header">
    <a href="{{ route('home') }}"><img src="{{ asset('assets/gopinath-alankar/brand-monogram.png') }}" alt="">GOPINATH ALANKAR</a>
    @auth('web')
        <details class="customer-menu">
            <summary aria-label="Account menu">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 7 0 0 1 16 0"/></svg>
                <svg viewBox="0 0 16 16" aria-hidden="true"><path d="m4 6 4 4 4-4"/></svg>
            </summary>
            <div class="customer-options">
                <strong>{{ auth('web')->user()->name }}</strong>
                <a href="{{ route('account.profile') }}">My profile</a>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 4H4v16h6 M10 12h11m-5-5 5 5-5 5"/></svg>
                        Log out
                    </button>
                </form>
            </div>
        </details>
        <script>
            (() => {
                const menu = document.querySelector('.customer-menu');
                const dismiss = event => {
                    if (!menu.contains(event.target)) menu.open = false;
                };
                document.addEventListener('click', dismiss);
                document.addEventListener('focusin', dismiss);
                document.addEventListener('keydown', event => {
                    if (menu.open && event.key === 'Escape') {
                        menu.open = false;
                        menu.querySelector('summary').focus();
                    }
                });
            })();
        </script>
    @else
        <a href="{{ route('home') }}">Back to store</a>
    @endauth
</header>
@hasSection('workspace')
    @yield('workspace')
@else
<main class="ga-access">
    <section class="ga-panel">
        <aside><span>GOPINATH ALANKAR</span><strong>Jewellery for<br><i>every milestone.</i></strong></aside>
        <div class="ga-details">
            @if($errors->any())<p class="alert" role="alert">{{ $errors->first() }}</p>@endif
            @yield('panel')
        </div>
    </section>
</main>
@endif
@include('gopinath-alankar.footer')
</body>
</html>
