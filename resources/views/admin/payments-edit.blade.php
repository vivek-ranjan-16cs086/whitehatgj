@extends('layouts.admin')
@section('page-title', 'Edit payment')
@section('content')
<section class="panel record-editor">
    <form method="post" action="{{ route('admin.payments.update', $record->id) }}" class="form-stack" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <p>{{ $record->receipt_number }} · ₹{{ $record->amount }} · {{ ucfirst($record->status) }}</p>
        <label>Staff remarks<textarea rows="3" name="remarks">{{ old('remarks', $record?->remarks) }}</textarea></label>
        <button class="button">Save changes</button>
    </form>
    <form method="get" action="{{ $listUrl }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection
