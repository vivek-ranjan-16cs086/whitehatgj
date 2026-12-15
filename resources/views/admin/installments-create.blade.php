@extends('layouts.admin')
@section('page-title', 'Generate installments')
@section('content')
<section class="panel record-editor">
    <form method="post" action="{{ route('admin.installments.store') }}" class="form-stack" enctype="multipart/form-data">
        @csrf
        <p>Activate a pending enrollment to generate its full installment schedule.</p>
        <label>Pending enrollment<select name="enrollment" required onchange="this.form.elements.monthly_amount.value=this.selectedOptions[0].dataset.amount">
            <option value="">Select enrollment</option>
            @foreach($options as $item)
                <option value="{{ $item->id }}" data-amount="{{ $item->monthly_amount }}" @selected(old('enrollment') == $item->id)>{{ $item->user->name }} · {{ $item->user->phone }} · {{ $item->scheme->name }}</option>
            @endforeach
        </select></label>
        @if($options->isEmpty())<p>Create a pending enrollment first.</p>@endif
        <label>Start date<input name="start_date" type="date" required value="{{ old('start_date', today()->toDateString()) }}"></label>
        <label>Monthly amount<input type="number" name="monthly_amount" min="1" step=".01" required value="{{ old('monthly_amount', $record?->monthly_amount) }}"></label>
        <button class="button">Generate installments</button>
    </form>
    <form method="get" action="{{ $listUrl }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection
