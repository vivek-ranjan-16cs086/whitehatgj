@extends('account.workspace')
@section('title', 'Savings dashboard')
@section('dashboard')
@php
    $customer = auth('web')->user();
    $setup = config('mobile.enabled') && !$customer->canEnrol();
    $step = match ($customer->kyc_status) {
        'details' => 1, 'upload', 'rejected' => 2, default => 3,
    };
@endphp
<header class="account-heading">
    <div><small>My savings dashboard</small><h1>{{ $customer->name === 'Customer' ? 'Welcome to your account' : 'Welcome, '.Str::before($customer->name, ' ') }}</h1></div>
    @if(config('mobile.enabled'))
        <a class="badge {{ $customer->canEnrol() ? 'good' : '' }}" href="{{ route('verification.show') }}">
            {{ match($customer->kyc_status) { 'verified' => '✓ KYC verified', 'pending' => 'KYC under review', 'rejected' => 'Resubmit KYC', default => 'Complete verification' } }}
        </a>
    @endif
</header>
@if($selection)
    @include('account.selected-plan')
@endif
@if($setup)
    <section class="setup-card">
        <div class="setup-intro">
            <div>
                <small>Account setup · Step {{ $step + 1 }} of 4</small>
                <h2>{{ match($customer->kyc_status) {
                    'pending' => 'Your documents are under review',
                    'rejected' => 'Update your documents',
                    'upload' => 'Upload your masked Aadhaar',
                    default => 'Complete your basic details',
                } }}</h2>
                <p>{{ match($customer->kyc_status) {
                    'pending' => 'You can explore plans now. Enrolment opens after admin approval.',
                    'rejected' => $customer->kyc_reason,
                    'upload' => 'Add clear front and back images for the admin team to review.',
                    default => 'Your mobile is verified. Add your details to start saving for jewellery.',
                } }}</p>
            </div>
            <a class="action" href="{{ route('verification.show') }}">{{ $customer->kyc_status === 'pending' ? 'View review status' : 'Continue setup' }} →</a>
        </div>
        <ol>
            @foreach(['Mobile', 'Basic details', 'Aadhaar', 'Approval'] as $index => $label)
                <li class="{{ $index < $step ? 'finished' : '' }}" @if($index === $step) aria-current="step" @endif>
                    <span>{{ $index < $step ? '✓' : $index + 1 }}</span>{{ $label }}
                </li>
            @endforeach
        </ol>
    </section>
@endif
<section class="overview" aria-label="Savings overview">
    <div>
        <small>Total contributions</small>
        <strong>₹{{ number_format($totalPaid, 2) }}</strong>
        <a href="{{ route('account.payments') }}">Payment history ↗</a>
    </div>
    <div>
        <small>Active plans</small>
        <strong>{{ $active->count() }}</strong>
        <span>{{ $schemes->where('status','pending')->count() }} pending · {{ $schemes->where('status','completed')->count() }} completed</span>
    </div>
    <div>
        <small>Next instalment</small>
        @if($next && !$next->isPayable())
            <strong>₹{{ number_format($next->amount, 2) }}</strong>
            <span>Upcoming · {{ $next->due_date->format('j M Y') }}</span>
        @elseif($next)
            <strong>₹{{ number_format($next->amount, 2) }}</strong>
            <a href="{{ route('account.payment-options', [$next->customer_scheme_id, 'installment' => $next->id]) }}">Due {{ $next->due_date->format('j M Y') }} · Pay →</a>
        @else
            <strong>—</strong><span>No payment due</span>
        @endif
    </div>
</section>
@if($schemes->isNotEmpty())
<div class="account-heading"><h2>My savings plans</h2><a class="action" href="{{ route('schemes.index') }}">Explore plans ↗</a></div>
@foreach($schemes as $plan)
    @php
        $calendar = $plan->installments->sortBy('installment_number');
        $remaining = $calendar->where('status', '!=', 'paid');
        $upcoming = $remaining->sortBy('due_date')->first();
    @endphp
    <article class="plan">
        <div class="account-heading">
            <div><small>{{ $plan->scheme->duration_months }} month plan</small><h3>{{ $plan->scheme->name }}</h3></div>
            <span class="badge {{ $plan->status === 'pending' ? '' : 'good' }}">{{ ucfirst($plan->status) }}</span>
        </div>
        <div class="plan-facts">
            <div>Monthly contribution<b>₹{{ number_format($plan->monthly_amount, 2) }}</b></div>
            <div>Start date<b>{{ $plan->start_date?->format('j M Y') ?? 'Awaiting activation' }}</b></div>
            <div>Maturity date<b>{{ $plan->maturity_date?->format('j M Y') ?? 'To be confirmed' }}</b></div>
        </div>
        @if($plan->scheme->company_benefit)<p>{{ $plan->scheme->company_benefit }}</p>@endif
        @if($plan->status === 'pending')
            @include('account.plan-methods')
            <p>Pay the first installment now. KYC verification and payment are both required before the store activates this plan.</p>
            <a class="action" href="{{ route('account.payment-options', $plan) }}">Pay first installment →</a>
        @endif
        @if($calendar->isNotEmpty())
            @include('account.instalment-records')
            @if($plan->status === 'active' && $upcoming?->isPayable())
                @include('account.plan-methods', ['payable' => $upcoming])
                <div class="account-heading">
                    <b>Next due {{ $upcoming->due_date->format('j M Y') }}</b>
                    <a class="action" href="{{ route('account.payment-options', [$plan, 'installment' => $upcoming->id]) }}">Pay now · ₹{{ number_format($upcoming->amount,2) }} →</a>
                </div>
            @elseif($plan->status === 'completed')
                <p>Plan completed. Contact the store to redeem your benefit.</p>
            @endif
        @endif
    </article>
@endforeach
@endif
@if($available->isNotEmpty())
    <div class="account-heading"><h2>{{ !$selection && $schemes->isEmpty() ? 'Choose your first plan' : 'Other available plans' }}</h2><a href="{{ route('schemes.index') }}">All plans ↗</a></div>
    <section class="available">
        @foreach($available as $scheme)
            <article class="plan">
                <div class="plan-art"><small>{{ $scheme->duration_months }} months</small><img src="{{ asset('assets/gopinath-alankar/'.(['ring','necklace','earring'][$loop->index]).'.webp') }}" alt=""></div>
                <h3>{{ $scheme->name }}</h3>
                <p>{{ $scheme->monthly_amount ? '₹'.number_format($scheme->monthly_amount,2).' per month' : 'Choose your monthly amount' }}</p>
                <a href="{{ route('schemes.show', $scheme) }}">View plan & payment options →</a>
            </article>
        @endforeach
    </section>
@elseif(!$selection && $schemes->isEmpty())
    <article class="plan"><h2>My savings plans</h2><p>No savings plans are available right now.</p><a href="{{ route('stores.index') }}">Contact a showroom →</a></article>
@endif
@endsection
