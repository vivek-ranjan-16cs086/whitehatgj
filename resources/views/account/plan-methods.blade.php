<section class="plan-methods" aria-label="Payment options">
    <h3>Payment options</h3>
    <div class="method-grid">
        <div>
            <b>Online payment</b>
            <div class="payment-types"><span>UPI</span><span>Debit / credit card</span><span>Net banking</span></div>
            @if(!$online)
                <p>Online checkout is currently unavailable.</p>
                <button type="button" class="action" disabled>Pay online</button>
            @elseif(isset($payable))
                <p>Choose UPI, card or net banking at checkout.</p>
                <form method="post" action="{{ route('installments.pay', $payable) }}">
                    @csrf
                    <button class="action" type="submit">Pay ₹{{ number_format($payable->amount, 2) }} online →</button>
                </form>
            @else
                <p>Payment methods are available at checkout after activation.</p>
                <button type="button" class="action" disabled>Pay after activation</button>
            @endif
        </div>
        <div>
            <b>In-store payment</b>
            @if(isset($payable))
                <p>Pay your instalment at a showroom using your registered mobile number.</p>
                @include('account.store-slip', ['item' => $payable, 'schemeName' => $plan->scheme->name])
            @else
                <p>Use your registered mobile number at a showroom once your plan is active.</p>
                <a href="{{ route('stores.index') }}">Find a showroom ↗</a>
            @endif
        </div>
    </div>
</section>
