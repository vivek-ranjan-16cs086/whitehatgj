@extends('account.workspace')
@section('title', 'Payments')
@section('dashboard')
<div class="account-heading"><h1>Payments</h1></div>
@foreach($plans as $plan)
    <article class="plan">
        <div class="account-heading">
            <div><small>Instalment records</small><h3>{{ $plan->scheme->name }}</h3></div>
            <span class="badge good">{{ ucfirst($plan->status) }}</span>
        </div>
        @include('account.instalment-records')
    </article>
@endforeach
<div class="account-heading"><h2>Payment history</h2></div>
@forelse($payments as $payment)
<article class="plan"><div><h3>{{ $payment->installment->customerScheme->scheme->name }} · Installment {{ $payment->installment->installment_number }}</h3><p>{{ $payment->paid_at?->format('d M Y, h:i A') ?? 'Payment initiated' }} · {{ ucfirst($payment->mode) }} · ₹{{ number_format((float)$payment->amount,2) }}</p><p>Transaction: {{ $payment->transaction_id ?? $payment->gateway_order_id ?? '—' }} · {{ ucfirst($payment->status) }}</p></div>@if($payment->status==='paid')<a class="action" href="{{ route('receipts.show',$payment) }}">Receipt</a>@endif</article>
@empty<div class="plan">No payments recorded yet.</div>
@endforelse
@if($payments->hasPages())
    <nav aria-label="Page navigation">
        @if($payments->previousPageUrl())<a href="{{ $payments->previousPageUrl() }}">← Previous</a>@endif
        @if($payments->nextPageUrl())<a href="{{ $payments->nextPageUrl() }}">Next →</a>@endif
    </nav>
@endif
@endsection
