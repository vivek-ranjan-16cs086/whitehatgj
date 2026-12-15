@extends('layouts.admin')
@section('page-title', 'Record cash payment')
@section('content')
<section class="panel record-editor">
    <h2>Cash collection</h2>
    @if($options->isEmpty())
        <p>No unpaid installments on active plans.</p>
    @else
        <p>Choose the customer's installment and confirm the full amount received in cash.</p>
        <form method="post" action="{{ route('admin.payments.store') }}" class="form-stack" id="cash-collection">
            @csrf
            <label>Find customer or installment
                <input id="cash-search" type="search" placeholder="Customer name, mobile or slip reference #123" autocomplete="off">
            </label>
            <label>Unpaid installment
                <select name="installment" required>
                    <option value="">Choose an installment</option>
                    @foreach($options as $item)
                        <option value="{{ $item->id }}" data-amount="{{ $item->amount }}"
                            @selected(old('installment', request('installment')) == $item->id)>#{{ $item->id }} · {{ $item->customerScheme->user->name }} · {{ $item->customerScheme->user->phone }} · {{ $item->customerScheme->scheme->name }} · Month {{ $item->installment_number }} · Due {{ $item->due_date->format('d M Y') }} · ₹{{ $item->amount }}</option>
                    @endforeach
                </select>
            </label>
            <output id="cash-summary" aria-live="polite"></output>
            <label>Amount received (₹)<input name="amount" type="number" min="0.01" step="0.01" required value="{{ old('amount', $options->firstWhere('id', request('installment'))?->amount) }}"></label>
            <label>Payment date<input name="paid_at" type="date" max="{{ today()->toDateString() }}" required value="{{ old('paid_at', today()->toDateString()) }}"></label>
            <label>Remarks (optional)<textarea rows="3" name="remarks">{{ old('remarks') }}</textarea></label>
            <button type="submit" class="button">Record cash payment</button>
        </form>
        <script>
            (() => {
                const form = document.querySelector('#cash-collection');
                const select = form.elements.installment;
                const amount = form.elements.amount;
                const summary = document.querySelector('#cash-summary');
                const options = Array.from(select.options).slice(1);
                function update() {
                    const selected = select.selectedOptions[0];
                    amount.value = selected?.dataset.amount || '';
                    summary.textContent = select.value ? selected.textContent : '';
                }
                document.querySelector('#cash-search').addEventListener('input', event => {
                    const query = event.target.value.trim().toLowerCase();
                    const matches = options.filter(option => query.startsWith('#')
                        ? option.value === query.slice(1)
                        : option.textContent.toLowerCase().includes(query));
                    select.replaceChildren(select.options[0], ...matches);
                    select.value = matches.length === 1 ? matches[0].value : '';
                    update();
                    if (!matches.length) summary.textContent = 'No matching unpaid installments.';
                });
                select.addEventListener('change', update);
                if (select.value) summary.textContent = select.selectedOptions[0].textContent;
                form.addEventListener('submit', event => {
                    const selected = select.selectedOptions[0];
                    if (Number(amount.value) !== Number(selected.dataset.amount)) {
                        event.preventDefault();
                        summary.textContent = 'The full installment amount is ₹' + selected.dataset.amount + '.';
                        amount.focus();
                        return;
                    }
                    if (!confirm('Confirm cash received for ' + selected.textContent + ' on ' + form.elements.paid_at.value + '?')) {
                        event.preventDefault();
                    }
                });
            })();
        </script>
    @endif
    <p><a class="mini-button" href="{{ $listUrl }}">Back to list</a></p>
</section>
@endsection
