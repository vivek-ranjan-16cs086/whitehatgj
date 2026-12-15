@extends('gopinath-alankar.layout')
@section('title', $scheme->name.' | Gopinath Alankar')

@section('content')
<main class="scheme-page">
    <div class="scheme-shell">
        <nav class="scheme-breadcrumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><a href="{{ route('schemes.index') }}">Gold Purchase Plans</a></nav>
        <header class="scheme-detail-heading">
            <p class="scheme-kicker">{{ $scheme->duration_months }} monthly contributions</p>
            <h1>{{ $scheme->name }}</h1>
            @if($scheme->summary)<p>{{ $scheme->summary }}</p>@endif
        </header>

        <div class="scheme-detail-grid">
            <div>
                <section class="scheme-panel" aria-labelledby="estimate-heading">
                    <h2 id="estimate-heading">Estimate your contributions</h2>
                    <dl class="scheme-facts">
                        <div><dt>Plan duration</dt><dd>{{ $scheme->duration_months }} months</dd></div>
                        <div><dt>Monthly due date</dt><dd>Day {{ $scheme->due_day }}</dd></div>
                    </dl>
                    <div class="scheme-estimate">
                        <label for="monthly-estimate">Monthly contribution (₹)</label>
                        <input id="monthly-estimate" type="number" min="1" max="10000000" step="0.01" inputmode="decimal"
                            data-duration="{{ $scheme->duration_months }}" value="{{ $scheme->monthly_amount ?? old('monthly_amount', $selectedAmount ?? null) }}"
                            placeholder="Enter an amount" @readonly($scheme->monthly_amount !== null)
                            @if((config('mobile.enabled') || auth()->check()) && $scheme->monthly_amount === null && !$enrolment) name="monthly_amount" form="scheme-enrol" required @endif>
                        <div class="scheme-total"><span>Total you would contribute</span>
                            <output for="monthly-estimate" id="scheme-total" aria-live="polite">{{ $scheme->monthly_amount === null ? '—' : '₹'.number_format((float) $scheme->monthly_amount * $scheme->duration_months, 2) }}</output>
                        </div>
                        <p>The estimate covers your contributions. The store confirms any applicable benefit and redemption terms.</p>
                    </div>
                </section>
                <section class="scheme-panel scheme-terms" aria-labelledby="terms-heading">
                    <h2 id="terms-heading">Benefits and terms</h2>
                    <h3>Plan benefit</h3>
                    <p>{{ $scheme->company_benefit ?: 'Ask the store to confirm whether a benefit applies.' }}</p>
                    <h3>Plan terms</h3>
                    <p>{{ $scheme->terms ?: 'Ask the store to confirm payment dates, missed instalments, cancellation and redemption.' }}</p>
                </section>
            </div>

            <div>
                <section class="scheme-panel scheme-action" aria-labelledby="enrol-heading">
                    <h2 id="enrol-heading">{{ $enrolment ? 'Your plan' : 'Select this plan' }}</h2>
                    <h3>Payment options</h3>
                    <p>Pay at a showroom after activation. @if(config('services.razorpay.key') && config('services.razorpay.secret'))Online checkout also supports UPI, cards and net banking where available.@else Online checkout is currently unavailable.@endif</p>
                    @if($enrolment)
                        <p>Your enrolment is {{ $enrolment->status === 'active' ? 'active' : 'awaiting store review' }}.</p>
                        <a class="scheme-button" href="{{ route('account.payment-options', $enrolment) }}">View payment options</a>
                        <a href="{{ route('account.dashboard') }}">View your account</a>
                    @elseif(config('mobile.enabled'))
                        <p>Choose your monthly contribution and review payment options on your dashboard. Selecting a plan does not start payments.</p>
                        <form id="scheme-enrol" method="post" action="{{ route('account.select') }}"
                            @guest('web') data-scheme-selection data-plan-name="{{ $scheme->name }}" @endguest>
                            @csrf
                            <input type="hidden" name="scheme_id" value="{{ $scheme->id }}">
                            <button class="scheme-button scheme-button-gold" type="submit" @guest('web') aria-haspopup="dialog" @endguest>
                                {{ auth()->check() ? 'Select plan & view dashboard' : 'Select plan & continue with mobile' }}
                            </button>
                        </form>
                    @elseif(auth()->check())
                        <p>The store reviews your request before activating your plan.</p>
                        <form method="post" action="{{ route('schemes.enrol', $scheme) }}" id="scheme-enrol">
                            @csrf
                            <button class="scheme-button" type="submit">Send enrolment request</button>
                        </form>
                    @else
                        <p>Access your account to request enrolment and track your instalments after activation.</p>
                        <a class="scheme-button" href="{{ route('schemes.join', $scheme) }}">Sign in to enrol</a>
                        <a href="{{ route('register') }}">Create an account</a>
                    @endif
                </section>
                <section class="scheme-panel scheme-action" aria-labelledby="enquiry-heading">
                    <h2 id="enquiry-heading">Ask about this plan</h2>
                    <form method="post" action="{{ route('enquiries.submit') }}" class="scheme-form">
                        @csrf
                        <input type="hidden" name="scheme_id" value="{{ $scheme->id }}">
                        <label>Your name<input name="name" autocomplete="name" value="{{ old('name', auth()->user()?->name) }}" required></label>
                        <label>Mobile number<input type="tel" name="phone" autocomplete="tel" value="{{ old('phone', auth()->user()?->phone) }}" required></label>
                        <label>Email (optional)<input type="email" name="email" autocomplete="email" value="{{ old('email', auth()->user()?->email) }}"></label>
                        <label>Question<textarea name="message" rows="3">{{ old('message') }}</textarea></label>
                        <button class="scheme-button" type="submit">Send enquiry</button>
                    </form>
                </section>
            </div>
        </div>
    </div>
</main>
@push('scripts')
    <script src="{{ asset('assets/gopinath-alankar/scheme.js') }}" defer></script>
@endpush
@endsection
