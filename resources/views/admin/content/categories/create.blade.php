@extends('layouts.admin')
@section('page-title', 'Create category')
@section('content')
<section class="panel record-editor">
    <form method="post" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" class="form-stack">@csrf
        <label>Category name<input name="name" required></label>
        <label>Parent category<select name="parent_id"><option value="">Top level</option>@foreach($categories->whereNull('parent_id') as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></label>
        <label>Tile image<input type="file" name="image" accept="image/*"></label>
        <label>Display order<input type="number" name="sort_order" min="0" value="0"></label>
        <label class="check-label"><input type="checkbox" name="is_active" checked> Show in navigation and category sections</label><button class="button button-dark">Add category</button>
    </form>
    <form method="get" action="{{ route("admin.categories.index") }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection
