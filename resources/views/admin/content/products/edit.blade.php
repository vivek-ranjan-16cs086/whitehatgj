@extends('layouts.admin')
@section('page-title', 'Edit catalogue design')
@section('content')
<section class="panel record-editor">
    <form method="post" action="{{ route('admin.products.update',$product) }}" enctype="multipart/form-data" class="form-grid">@csrf @method('PUT')
        <label>Name<input name="name" value="{{ $product->name }}" required></label>
        <label>SKU<input name="sku" value="{{ $product->sku }}"></label>
        <label>Category<select name="category_id"><option value="">Uncategorised</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected($product->category_id===$category->id)>{{ $category->parent?->name.' / ' }}{{ $category->name }}</option>@endforeach</select></label>
        <label>Metal<input name="metal" value="{{ $product->metal }}"></label>
        <label>Purity<input name="purity" value="{{ $product->purity }}"></label>
        <label>Price<input name="price" type="number" min="0" step="0.01" value="{{ $product->price }}"></label>
        <label>Description<textarea name="short_description">{{ $product->short_description }}</textarea></label>
        <label>Collection slug<input name="collection_slug" value="{{ $product->collection_slug }}"></label>
        <label>Occasion<input name="occasion" value="{{ $product->occasion }}"></label>
        <label>Weight (g)<input name="weight_grams" type="number" min="0" step="0.01" value="{{ $product->weight_grams }}"></label>
        <label class="full-field">Product URL<input type="url" readonly value="{{ $product->catalogueUrl() }}"></label>
        <label>Replace image<input name="image" type="file" accept="image/*"></label>
        <label>Order<input name="sort_order" type="number" min="0" value="{{ $product->sort_order }}"></label>
        <label class="check-label"><input type="checkbox" name="is_featured" @checked($product->is_featured)> Featured</label>
        <label class="check-label"><input type="checkbox" name="is_active" @checked($product->is_active)> Published</label><div class="full-field"><button class="mini-button">Save product</button></div>
    </form>
    <form method="get" action="{{ route("admin.products.index") }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection
