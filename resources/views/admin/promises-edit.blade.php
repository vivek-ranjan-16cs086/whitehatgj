@extends('layouts.admin')
@section('page-title', 'Edit trust promise')
@section('content')
<section class="panel record-editor">
    <form method="post" action="{{ route('admin.promises.update', $record->id) }}" class="form-stack" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <label>Icon<input name="icon"  value="{{ old('icon', $record?->icon) }}"></label>
        <label>Title<input name="title" required value="{{ old('title', $record?->title) }}"></label>
        <label>Description<textarea rows="3" name="description">{{ old('description', $record?->description) }}</textarea></label>
        <label>Display order<input name="sort_order" type="number" min="0" required value="{{ old('sort_order', $record?->sort_order) }}"></label>
        <label class="check-label"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $record?->is_active ?? true))> Active</label>
        <button class="button">Save changes</button>
    </form>
    <form method="get" action="{{ $listUrl }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection
