@extends('layouts.admin')
@section('page-title', 'Edit customer story')
@section('content')
<section class="panel record-editor">
    <form method="post" action="{{ route('admin.stories.update', $record->id) }}" class="form-stack" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <label>Customer name<input name="customer_name" required value="{{ old('customer_name', $record?->customer_name) }}"></label>
        <label>Quote<textarea rows="3" name="quote">{{ old('quote', $record?->quote) }}</textarea></label>
        <label>Rating<input name="rating" type="number" required min="1" max="5" value="{{ old('rating', $record?->rating) }}"></label>
        <label>Location<input name="location"  value="{{ old('location', $record?->location) }}"></label>
        <label>Display order<input name="sort_order" type="number" min="0" required value="{{ old('sort_order', $record?->sort_order) }}"></label>
        <label class="check-label"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $record?->is_active ?? true))> Active</label>
        <button class="button">Save changes</button>
    </form>
    <form method="get" action="{{ $listUrl }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection
