@extends('layouts.store')
@section('title', 'Receipt '.$payment->receipt_number.' | Gopinath Alankar')

@push('head')
<style>
    .receipt { max-width: 700px; margin: auto; padding: clamp(20px, 5vw, 40px); }
    .receipt dl { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .receipt dd { font-weight: 600; overflow-wrap: anywhere; }
    .receipt .print { margin-top: 20px; }
    @media print {
        #app > :not(.shop-home), .receipt .print { display: none !important; }
        .inner-storefront .inner-page { padding: 0; background: white; }
        .receipt { border: 0; box-shadow: none; }
    }
</style>
@endpush

@section('content')
    <article class="panel receipt"><h1>Gopinath Jewellery</h1><p>Payment receipt</p><hr><dl><dt>Receipt number</dt><dd>{{ $payment->receipt_number }}</dd><dt>Customer</dt><dd>{{ $payment->installment->customerScheme->user->name }}</dd><dt>Mobile</dt><dd>{{ $payment->installment->customerScheme->user->phone }}</dd><dt>Plan</dt><dd>{{ $payment->installment->customerScheme->scheme->name }}</dd><dt>Installment</dt><dd>{{ $payment->installment->installment_number }}</dd><dt>Amount paid</dt><dd>₹{{ number_format((float)$payment->amount,2) }}</dd><dt>Payment mode</dt><dd>{{ ucfirst($payment->mode) }}</dd><dt>Payment date</dt><dd>{{ $payment->paid_at?->format('d M Y, h:i A') }}</dd><dt>Transaction ID</dt><dd>{{ $payment->transaction_id ?: '—' }}</dd></dl><hr><p>Thank you for choosing Gopinath Jewellery. Use your browser's print dialog to save this receipt as PDF.</p><button class="print" onclick="window.print()">Print / Save as PDF</button></article>
@endsection
