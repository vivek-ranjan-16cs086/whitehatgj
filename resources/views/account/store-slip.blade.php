<details class="store-slip">
    <summary>Pay in store · Show payment slip</summary>
    <div>
        <span class="badge">Unpaid · Not a receipt</span>
        <h3>₹{{ number_format($item->amount, 2) }}</h3>
        <b>{{ $schemeName }}</b>
        <p>Instalment {{ $item->installment_number }} · Due {{ $item->due_date->format('j M Y') }}</p>
        <p>{{ auth('web')->user()->name }} · Mobile ending {{ substr(auth('web')->user()->phone ?? '', -4) }}</p>
        <small>Instalment reference #{{ $item->id }}</small>
        <p>Show this to the cashier. Check your payment history for the receipt once the store records your payment.</p>
        <a href="{{ route('stores.index') }}">Find a showroom ↗</a>
    </div>
</details>
