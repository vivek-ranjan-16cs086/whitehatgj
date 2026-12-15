@extends('layouts.admin')
@section('page-title', 'Edit installment')
@section('content')
<section class="panel record-editor">
    <form method="post" action="{{ route('admin.installments.update', $record->id) }}" class="form-stack" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <p>{{ $record->customerScheme->user->name }} · {{ $record->customerScheme->scheme->name }} · Installment {{ $record->installment_number }} · ₹{{ $record->amount }}</p>
        <label>Due date<input name="due_date" type="date" required value="{{ old('due_date', $record->due_date->toDateString()) }}"></label>
        <button class="button">Save changes</button>
    </form>
    <form method="get" action="{{ $listUrl }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection
