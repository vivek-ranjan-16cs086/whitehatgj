@extends('layouts.admin')
@section('page-title', 'Edit hero slide')
@section('content')
<section class="panel record-editor">
    <form method="post" action="{{ route('admin.banners.update', $record->id) }}" class="form-stack" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <label>Small heading<input name="eyebrow"  value="{{ old('eyebrow', $record?->eyebrow) }}"></label>
        <label>Title<input name="title" required value="{{ old('title', $record?->title) }}"></label>
        <label>Subtitle<textarea rows="3" name="subtitle">{{ old('subtitle', $record?->subtitle) }}</textarea></label>
        <label>Button label<input name="button_label"  value="{{ old('button_label', $record?->button_label) }}"></label>
        <label>Button URL<input name="button_url"  value="{{ old('button_url', $record?->button_url) }}"></label>
        <label>Replace image (optional)<input type="file" name="image" accept="image/*"></label>
        <label>Display order<input name="sort_order" type="number" min="0" required value="{{ old('sort_order', $record?->sort_order) }}"></label>
        <label class="check-label"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $record?->is_active ?? true))> Active</label>
        <button class="button">Save changes</button>
    </form>
    <form method="get" action="{{ $listUrl }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection
