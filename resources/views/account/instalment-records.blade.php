@php
    $records = $plan->installments->sortBy('installment_number');
    $settled = $records->where('status', 'paid');
    $outstanding = $records->where('status', '!=', 'paid');
    $missedCount = $outstanding->filter(fn ($entry) => $entry->paymentState() === 'missed')->count();
    $markers = [
        'paid' => ['✓', 'Paid'],
        'missed' => ['×', 'Missed'],
        'due' => ['!', 'Due today'],
        'upcoming' => ['○', 'Upcoming'],
    ];
@endphp
<section class="instalment-records" aria-label="Instalment records for {{ $plan->scheme->name }}">
    <div class="record-totals">
        <div>Paid · {{ $settled->count() }}<strong>₹{{ number_format($settled->sum('amount'), 2) }}</strong></div>
        <div>Remaining · {{ $outstanding->count() }}<strong>₹{{ number_format($outstanding->sum('amount'), 2) }}</strong></div>
        @if($missedCount)
            <span class="missed-count">{{ $missedCount }} missed</span>
        @endif
    </div>
    <label for="progress-{{ $plan->id }}">{{ $settled->count() }} of {{ $records->count() }} installments paid</label>
    <progress id="progress-{{ $plan->id }}" value="{{ $settled->count() }}" max="{{ $records->count() }}"></progress>
    <ol class="instalment-grid">
        @foreach($records as $entry)
            @php
                $state = $entry->paymentState();
                [$symbol, $label] = $markers[$state];
                $receipt = $entry->payments->firstWhere('status', 'paid');
            @endphp
            <li class="instalment-tile is-{{ $state }}">
                <div class="instalment-state"><span aria-hidden="true">{{ $symbol }}</span>{{ $label }}</div>
                <b>Month {{ $entry->installment_number }}</b>
                <time datetime="{{ $entry->due_date->toDateString() }}">Due {{ $entry->due_date->format('j M Y') }}</time>
                <strong>₹{{ number_format($entry->amount, 2) }}</strong>
                @if($state === 'paid' && $receipt)
                    <a href="{{ route('receipts.show', $receipt) }}">View receipt</a>
                @elseif($plan->status === 'active' && $entry->isPayable())
                    <a href="{{ route('account.payment-options', [$plan, 'installment' => $entry->id]) }}">Pay now →</a>
                @endif
            </li>
        @endforeach
    </ol>
</section>
