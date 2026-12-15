@extends('layouts.admin')
@section('page-title', 'Add enrollment')
@section('content')
<section class="panel record-editor">
    <form method="post" action="{{ route('admin.enrolments.store') }}" class="form-stack" enctype="multipart/form-data">
        @csrf
        <label>Registered customer mobile number<input name="phone" type="tel" required value="{{ old('phone', $record?->phone) }}"></label>
        <label>Savings plan<select name="scheme_id" @required($module === 'enrolments')>
            <option value="">{{ $module === 'enrolments' ? 'Select an active plan' : 'General enquiry' }}</option>
            @foreach($options as $plan)
                <option value="{{ $plan->id }}" @selected(old('scheme_id', $record?->scheme_id) == $plan->id)>{{ $plan->name }} {{ $plan->monthly_amount ? '· ₹'.$plan->monthly_amount : '' }}</option>
            @endforeach
        </select></label>
        <label>Monthly amount (required for flexible plans)<input type="number" name="monthly_amount" min="1" step=".01" value="{{ old('monthly_amount', $record?->monthly_amount) }}"></label>
        <button class="button">Add enrollment</button>
    </form>
    <form method="get" action="{{ $listUrl }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection
