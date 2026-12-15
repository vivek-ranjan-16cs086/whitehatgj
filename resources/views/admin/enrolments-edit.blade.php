@extends('layouts.admin')
@section('page-title', 'Edit enrollment')
@section('content')
<section class="panel record-editor">
    <form method="post" action="{{ route('admin.enrolments.update', $record->id) }}" class="form-stack" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <p>{{ $record->user->name }} · {{ $record->scheme->name }} · {{ ucfirst($record->status) }}</p>
        <label>Admin notes<textarea rows="3" name="admin_notes">{{ old('admin_notes', $record?->admin_notes) }}</textarea></label>
        @if($record->status === 'pending')
            <label>Start date<input name="start_date" type="date" required value="{{ old('start_date', today()->toDateString()) }}"></label>
            <label>Monthly amount<input type="number" name="monthly_amount" min="1" step=".01" required value="{{ old('monthly_amount', $record?->monthly_amount) }}"></label>
            <button class="button" name="activate" value="1">Activate and generate installments</button>
        @endif
        <button class="button">Save notes</button>
    </form>
    <form method="get" action="{{ $listUrl }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection
