<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('page-title', 'Dashboard') | Gopinath Alankar Admin</title>
    <link rel="icon" href="{{ asset('assets/gopinath-alankar/brand-monogram.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}?v=20270101-icons4">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="admin-body">
    @auth('admin')
        <script>
            // Hide the saved document until Laravel checks the session again.
            window.addEventListener('pagehide', event => {
                if (event.persisted) document.body.hidden = true;
            });
            window.addEventListener('pageshow', event => {
                if (event.persisted) window.location.reload();
            });
        </script>
        @php
            $adminUser = auth('admin')->user();
            $hasPhoto = Storage::disk('local')->exists($adminUser->adminPhotoPath());
            $pendingKyc = $adminUser->role === 'admin'
                ? \App\Models\User::where('role', 'customer')->where('kyc_status', 'pending')->oldest('kyc_submitted_at')->get()
                : collect();
        @endphp
        <a class="admin-skip" href="#admin-main">Skip to content</a>
        <div class="admin-shell">
            <aside id="sidebar" class="admin-sidebar">
                <div class="staff-card">
                    @include('admin.avatar')
                    <div>{{ $adminUser->name }}<small>Online</small></div>
                </div>
                @php
                    $modules = \App\Http\Controllers\AdminListController::MODULES;
                    $routeParts = explode('.', request()->route()->getName());
                    $currentModule = $module ?? request()->route('section') ?? ($routeParts[1] === 'content' ? ($routeParts[2] ?? null) : $routeParts[1]);
                    $dropdowns = [
                        'catalogue' => ['products', 'categories'],
                        'homepage' => ['banners', 'promises', 'stories'],
                        'store' => ['locations', 'subscribers', 'settings'],
                    ];
                    $icons = [
                        'admin.kyc' => 'M12 3 4 6v6c0 5 8 9 8 9s8-4 8-9V6z M8 12l3 3 5-6',
                        'admin.dashboard' => 'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
                        'catalogue' => 'M4 5h16v16H4z M8 7V5a4 4 0 0 1 8 0v2 M8 12h8',
                        'homepage' => 'M3 4h18v16H3z M3 9h18 M10 9v11',
                        'store' => 'M3 10l2-7h14l2 7H3z M5 10v11h14V10 M9 21v-7h6v7',
                        'admin.offers' => 'M3 3h10l9 9-10 10-9-9z M8 8h1',
                        'admin.customers' => 'M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0 M4 21a8 7 0 0 1 16 0z',
                        'admin.schemes' => 'M2 9l10-6 10 6z M5 12v6 M12 12v6 M19 12v6 M2 21h20',
                        'admin.enrolments' => 'M3 4h18v16H3z M7 9h10 M7 14h6',
                        'admin.installments' => 'M3 5h18v16H3z M7 3v4 M17 3v4 M3 10h18 M8 15l3 3 5-5',
                        'admin.payments' => 'M2 5h20v14H2z M2 10h20 M6 15h4',
                        'admin.enquiries' => 'M3 4h18v13H9l-6 5z M7 9h10 M7 13h6',
                        'admin.exchanges' => 'M3 7h18l-5-5 M21 17H3l5 5',
                    ];
                @endphp
                <nav id="admin-navigation" aria-label="Admin navigation">
                    @foreach([
                        'General' => ['admin.dashboard' => 'Dashboard', 'catalogue' => 'Catalogue', 'homepage' => 'Homepage', 'store' => 'Store', 'admin.offers' => 'Offers'],
                        'Operations' => ['admin.customers' => 'Customers',
                            'admin.schemes' => 'Savings plans', 'admin.enrolments' => 'Enrollments', 'admin.installments' => 'Installments', 'admin.payments' => 'Payments', 'admin.enquiries' => 'Enquiries', 'admin.exchanges' => 'Gold & silver exchanges'],
                    ] as $group => $links)
                        <div class="admin-nav-group">
                            <p>{{ $group }}</p>
                            @foreach($links as $route => $label)
                                @if(isset($dropdowns[$route]))
                                    <details class="sidebar-dropdown" name="admin-modules" @if(in_array($currentModule, $dropdowns[$route], true)) open @endif>
                                        <summary>
                                            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="{{ $icons[$route] }}"/></svg>
                                            {{ $label }}
                                        </summary>
                                        @foreach($dropdowns[$route] as $section)
                                            <a href="{{ $section === 'settings' ? route('admin.content.settings.edit') : route("admin.$section.index") }}"
                                               @if($section === $currentModule) aria-current="page" @endif>
                                                {{ $modules[$section][0] ?? 'Store settings' }}
                                            </a>
                                        @endforeach
                                    </details>
                                @else
                                    <a href="{{ route($route === 'admin.dashboard' ? $route : $route.'.index') }}" @if(request()->routeIs($route, $route.'.*') || $route === 'admin.'.$currentModule) aria-current="page" @endif>
                                        <svg aria-hidden="true" viewBox="0 0 24 24"><path d="{{ $icons[$route] }}"/></svg>
                                        {{ $label }}
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    @endforeach
                </nav>
            </aside>
            <div class="admin-workspace">
                <header class="admin-topbar">
                    <button class="admin-menu-button" aria-label="Toggle navigation" aria-expanded="true" aria-controls="sidebar">&#9776;</button>
                    <a href="{{ route('home') }}" title="View storefront"><img src="{{ asset('assets/gopinath-alankar/brand-monogram.png') }}" width="34" alt="">Gopinath Alankar</a>
                    @if($adminUser->role === 'admin' && config('mobile.enabled'))
                        <button class="admin-kyc-button" type="button" onclick="openKycRequests()" aria-label="Open KYC requests">
                            <span aria-hidden="true">&#128274;</span>
                            @if($pendingKyc->isNotEmpty())<b>{{ $pendingKyc->count() }}</b>@endif
                        </button>
                    @endif
                    <details class="account">
                        <summary>@include('admin.avatar')<span>{{ $adminUser->name }}</span> &#9662;</summary>
                        <div>
                            <a href="{{ route('admin.profile.edit') }}">Edit profile</a>
                            <a href="{{ route('admin.profile.edit') }}#photo">Profile photo</a>
                            <a href="{{ route('admin.profile.edit') }}#password">Change password</a>
                            <a href="{{ route('home') }}">View storefront</a>
                            <form method="post" action="{{ route('admin.logout') }}">@csrf<button>Sign out</button></form>
                        </div>
                    </details>
                </header>
                <main id="admin-main" class="admin-main">
                    @if(session('success'))
                        <div class="login-message" role="status">{{ session('success') }}<button aria-label="Dismiss" onclick="this.parentElement.remove()">&times;</button></div>
                    @endif
                    @if($errors->any())<div class="admin-notice admin-error" role="alert">{{ $errors->first() }}</div>@endif
                    <div class="admin-heading">
                        <h1>@yield('page-title', 'Dashboard')</h1>
                        <nav class="admin-trail" aria-label="Breadcrumb">
                            <form method="get" action="{{ route('admin.dashboard') }}"><button>Dashboard</button></form>
                            @unless(request()->routeIs('admin.dashboard'))
                                <span>{{ $modules[$currentModule][0] ?? trim($__env->yieldContent('page-title')) }}</span>
                                <span aria-current="page">{{ request()->routeIs('*.add', '*.create') ? 'Add New' : (request()->routeIs('*.edit') ? 'Edit' : 'List') }}</span>
                            @endunless
                        </nav>
                    </div>
                    @yield('content')
                </main>
            </div>
        </div>
        @if($adminUser->role === 'admin' && config('mobile.enabled'))
            @include('admin.kyc-popup', ['customers' => $pendingKyc])
        @endif
        <script>
            function openKycRequests() {
                const cards = [...document.querySelectorAll('#kyc-popup .admin-kyc-request')];
                if (typeof Swal === 'undefined') return;
                if (!cards.length) {
                    Swal.fire({ icon: 'info', title: 'KYC requests', text: 'No customer documents are waiting for review.', confirmButtonColor: '#2859a6' });
                    return;
                }
                const wrapper = document.createElement('div');
                wrapper.className = 'admin-kyc-swal-list';
                cards.forEach(card => {
                    const copy = card.cloneNode(true);
                    copy.hidden = false;
                    wrapper.append(copy);
                });
                Swal.fire({
                    title: 'KYC verification requests',
                    html: wrapper,
                    width: 960,
                    showConfirmButton: false,
                    showCloseButton: true,
                    focusConfirm: false,
                    customClass: { popup: 'admin-kyc-swal', htmlContainer: 'admin-kyc-swal-content' },
                    didOpen: popup => popup.querySelectorAll('form').forEach(form => form.addEventListener('submit', () => Swal.showLoading(), { once: true }))
                });
            }
            window.openKycCustomer = function (customerId) {
                const card = document.querySelector(`#kyc-popup [data-kyc-customer="${CSS.escape(String(customerId))}"]`);
                if (!card || typeof Swal === 'undefined') {
                    Swal?.fire({ icon: 'info', title: 'KYC documents unavailable', text: 'This customer has no document currently waiting for review.', confirmButtonColor: '#2859a6' });
                    return;
                }
                const copy = card.cloneNode(true);
                copy.hidden = false;
                Swal.fire({ title: 'KYC verification', html: copy, width: 900, showConfirmButton: false, showCloseButton: true, focusConfirm: false, customClass: { popup: 'admin-kyc-swal', htmlContainer: 'admin-kyc-swal-content' }, didOpen: popup => popup.querySelectorAll('form').forEach(form => form.addEventListener('submit', () => Swal.showLoading(), { once: true })) });
            };
            const menu = document.querySelector('.admin-menu-button');
            const mobile = matchMedia('(max-width: 800px)');
            function showSidebar(open) {
                document.querySelector('.admin-shell').classList.toggle('collapsed', !open);
                menu.setAttribute('aria-expanded', String(open));
            }
            showSidebar(!mobile.matches);
            mobile.addEventListener('change', () => showSidebar(!mobile.matches));
            menu.onclick = () => showSidebar(menu.getAttribute('aria-expanded') !== 'true');
            document.addEventListener('keydown', event => {
                if (event.key === 'Escape') {
                    document.querySelector('.account').open = false;
                    if (mobile.matches) showSidebar(false);
                }
            });
        </script>
    @else
        <main class="admin-login">@yield('content')</main>
    @endauth
</body>
</html>
