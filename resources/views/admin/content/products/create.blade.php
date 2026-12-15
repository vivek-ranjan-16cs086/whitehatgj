@extends('layouts.admin')
@section('page-title', 'Create catalogue design')
@section('content')
<section class="panel record-editor">
    <form method="post" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="form-grid">@csrf
        <label>Product name<input name="name" required></label>
        <label>SKU / design code<input name="sku"></label>
        <label>Category<select name="category_id"><option value="">Select</option>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->parent?->name.' / ' }}{{ $category->name }}</option>@endforeach</select></label>
        <label>Metal<input name="metal" placeholder="Gold, diamond, silver"></label>
        <label>Purity<input name="purity" placeholder="22K, 18K, 925"></label>
        <label>Collection slug<input name="collection_slug" placeholder="e.g. arka-collection"></label>
        <label>Occasion<input name="occasion"></label>
        <label>Weight (g)<input name="weight_grams" type="number" min="0" step="0.01"></label>
        <label>Price (optional)<input name="price" type="number" min="0" step="0.01"></label>
        <label class="full-field">Description<textarea name="short_description" rows="2"></textarea></label>
        <label>Product image<input name="image" type="file" accept="image/*" required></label>
        <label>Display order<input name="sort_order" type="number" min="0" value="0"></label>
        <label class="check-label"><input type="checkbox" name="is_featured"> Feature on home</label>
        <label class="check-label"><input type="checkbox" name="is_active" checked> Visible in catalogue</label><div class="full-field"><button class="button button-dark">Add product</button></div>
    </form>
    <form method="get" action="{{ route("admin.products.index") }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection
