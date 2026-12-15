@extends('layouts.admin')
@section('page-title', 'Edit customer')
@section('content')
<section class="panel record-editor">
    <form method="post" action="{{ route('admin.customers.update', $record->id) }}" class="form-stack" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <label>Name<input name="name" required value="{{ old('name', $record?->name) }}"></label>
        <label>Mobile number<input name="phone" type="tel" required value="{{ old('phone', $record?->phone) }}"></label>
        <label>Email<input name="email" type="email" required value="{{ old('email', $record?->email) }}"></label>
        <label>Address<textarea rows="3" name="address">{{ old('address', $record?->address) }}</textarea></label>
        <label>Date of birth<input name="date_of_birth" type="date" value="{{ old('date_of_birth', $record?->date_of_birth?->toDateString()) }}"></label>
        <label>Anniversary<input name="anniversary_date" type="date" value="{{ old('anniversary_date', $record?->anniversary_date?->toDateString()) }}"></label>
        <label class="check-label"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $record?->is_active ?? true))> Active</label>
        <button class="button">Save changes</button>
    </form>
    <form method="get" action="{{ $listUrl }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection
