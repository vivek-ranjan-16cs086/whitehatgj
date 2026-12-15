@extends('account.workspace')
@section('title', 'Secure checkout')
@section('dashboard')
<div class="account-heading"><h1>Review your payment</h1></div>
<article class="plan">
    <small>{{ $payment->installment->customerScheme->scheme->name }} · Instalment {{ $payment->installment->installment_number }}</small>
    <h2>₹{{ number_format((float)$payment->amount,2) }}</h2>
    <p>Choose your payment method in Razorpay. Your receipt appears after the payment is confirmed.</p>
    <button id="pay-button" class="action" type="button">Continue to Razorpay ↗</button>
    <p id="checkout-status" role="status"></p>
    <a href="{{ route('account.payment-options', [$payment->installment->customer_scheme_id, 'installment' => $payment->installment->id]) }}">Back to payment options</a>
</article>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
const pay = document.querySelector('#pay-button');
const message = document.querySelector('#checkout-status');
const options = {
    key: @json($key),
    amount: @json($order['amount']),
    currency: @json($order['currency']),
    name: 'Gopinath Alankar',
    description: @json('Scheme installment '.$payment->installment->installment_number),
    order_id: @json($order['id']),
    prefill: {
        name: @json(auth()->user()->name),
        email: @json(auth()->user()->email ?? ''),
        contact: @json(auth()->user()->phone)
    },
    theme: {color: '#681a35'},
    modal: {ondismiss() { pay.disabled = false; }},
    async handler(response) {
        pay.disabled = true;
        message.textContent = 'Confirming your payment…';
        try {
            const result = await fetch(@json(route('payments.confirm',$payment)), {
                method: 'POST',
                headers: {'Content-Type':'application/json', 'Accept':'application/json', 'X-CSRF-TOKEN': @json(csrf_token())},
                body: JSON.stringify(response)
            });
            if (result.ok) {
                window.location.assign(@json(route('receipts.show',$payment)));
                return;
            }
        } catch (error) {
            // A failed connection can leave the payment outcome unknown.
        }
        message.textContent = 'We could not confirm this payment. Contact the store before retrying.';
    }
};
pay.addEventListener('click', () => {
    try {
        pay.disabled = true;
        new Razorpay(options).open();
    } catch (error) {
        pay.disabled = false;
        message.textContent = 'Checkout could not open. Refresh this page or contact the store.';
    }
});
</script>
@endsection
