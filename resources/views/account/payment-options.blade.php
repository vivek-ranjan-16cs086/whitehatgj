@extends('account.workspace')
@section('title', 'Payment options')
@section('dashboard')
<a href="{{ route('account.dashboard') }}">← Back to dashboard</a>
<div class="account-heading">
    <div><small>{{ $enrolment->scheme->name }}</small><h1>Payment options</h1></div>
    <span class="badge">{{ ucfirst($enrolment->status) }}</span>
</div>
<section class="overview">
    <div><small>{{ $installment ? 'Amount to pay' : 'Monthly contribution' }}</small>
        <strong>₹{{ number_format($installment?->amount ?? $enrolment->monthly_amount, 2) }}</strong>
    </div>
    <div><small>Instalment</small><strong>{{ $installment?->installment_number ?? '—' }}</strong></div>
    <div><small>Due date</small><strong>{{ $installment?->due_date->format('j M Y') ?? '—' }}</strong></div>
</section>
@if(!$installment)
    <p class="notice">{{ $enrolment->status === 'pending' ? 'Your request is with the store. Payments open after the store activates your plan and confirms the schedule.' : 'No payment is due right now. Upcoming instalments open on their due date.' }}</p>
@endif
<section class="available">
    <article class="plan">
        <small>Online checkout</small><h3>Pay online</h3>
        <div class="payment-types"><span>UPI</span><span>Debit / credit card</span><span>Net banking</span></div>
        @if(!$online)
            <p>Online checkout is currently unavailable. Contact the store for help.</p>
        @elseif($installment)
            <p>Select your preferred method at Razorpay checkout.</p>
            <form method="post" action="{{ route('installments.pay', $installment) }}">
                @csrf
                <button class="action" type="submit">Continue to checkout →</button>
            </form>
        @endif
    </article>
    <article class="plan">
        <small>At a showroom</small><h3>Pay in store</h3>
        @if($installment)
            <p>Open your instalment slip and show it at the counter.</p>
            @include('account.store-slip', ['item' => $installment, 'schemeName' => $enrolment->scheme->name])
        @else
            <p>After activation, bring your registered mobile number and plan name to the showroom.</p>
            <a class="action" href="{{ route('stores.index') }}">Find a showroom ↗</a>
        @endif
    </article>
</section>
@endsection
