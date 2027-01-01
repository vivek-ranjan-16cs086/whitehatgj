@php
    $chosen = $selection->scheme;
    $amount = $chosen->monthly_amount ?? $selection->monthly_amount;
@endphp
<article class="plan chosen-plan">
    <div class="account-heading">
        <div><small>Your selected scheme</small><h2>{{ $chosen->name }}</h2></div>
        <a href="{{ route('schemes.show', $chosen) }}">Review plan details ↗</a>
    </div>
    <div class="plan-facts">
        <div>Monthly contribution<b>₹{{ number_format($amount, 2) }}</b></div>
        <div>Duration<b>{{ $chosen->duration_months }} months</b></div>
        <div>Total contributions<b>₹{{ number_format($amount * $chosen->duration_months, 2) }}</b></div>
    </div>
    @include('account.plan-methods')
    <p>Request the plan and pay the first installment immediately. KYC approval is required later for store activation.</p>
    <p>OTP verification is enough to request the plan and pay the first installment. KYC is reviewed before store activation.</p>
    <div class="selection-actions">
        @if(false)
            <a class="action" href="{{ route('verification.show') }}">{{ $customer->kyc_status === 'pending' ? 'Check review status' : 'Continue verification' }} →</a>
        @else
            <form method="post" action="{{ route('schemes.enrol', $chosen) }}">
                @csrf
                <input type="hidden" name="monthly_amount" value="{{ $amount }}">
                <button class="action" type="submit">{{ $customer->kyc_status === 'verified' ? 'Request enrolment →' : 'Request enrolment and pay' }}</button>
            </form>
        @endif
        <a href="{{ route('schemes.index') }}">Change scheme</a>
        <form method="post" action="{{ route('account.selection.clear') }}">
            @csrf
            @method('DELETE')
            <button type="submit">Remove selection</button>
        </form>
    </div>
</article>
