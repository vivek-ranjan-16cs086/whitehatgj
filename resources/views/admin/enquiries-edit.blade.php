@extends('layouts.admin')
@section('page-title', 'Edit enquiry')
@section('content')
<section class="panel record-editor">
    <form method="post" action="{{ route('admin.enquiries.update', $record->id) }}" class="form-stack" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <label>Name<input name="name" required value="{{ old('name', $record?->name) }}"></label>
        <label>Mobile number<input name="phone" type="tel" required value="{{ old('phone', $record?->phone) }}"></label>
        <label>Email<input name="email" type="email" value="{{ old('email', $record?->email) }}"></label>
        <label>Savings plan<select name="scheme_id" @required($module === 'enrolments')>
            <option value="">{{ $module === 'enrolments' ? 'Select an active plan' : 'General enquiry' }}</option>
            @foreach($options as $plan)
                <option value="{{ $plan->id }}" @selected(old('scheme_id', $record?->scheme_id) == $plan->id)>{{ $plan->name }} {{ $plan->monthly_amount ? '· ₹'.$plan->monthly_amount : '' }}</option>
            @endforeach
        </select></label>
        <label>Message<textarea rows="3" name="message">{{ old('message', $record?->message) }}</textarea></label>
        <label>Status<select name="status">@foreach(['new','contacted','closed'] as $status)<option value="{{ $status }}" @selected(old('status', $record?->status) === $status)>{{ ucfirst($status) }}</option>@endforeach</select></label>
        <button class="button">Save changes</button>
    </form>
    <form method="get" action="{{ $listUrl }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection
