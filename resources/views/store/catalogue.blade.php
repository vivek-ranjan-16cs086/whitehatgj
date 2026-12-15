@extends('layouts.store')
@section('title', 'Jewellery collection | Gopinath')
@section('content')
<div class="page-heading"><p class="eyebrow">THE COLLECTION</p><h1>Find something <em>to treasure.</em></h1><p class="muted">Explore our gold, diamond and silver designs.</p></div>
<form method="get" action="{{ route('catalogue') }}" class="panel form-grid" style="margin:24px 0">
    <label>Search designs<input name="q" value="{{ request('q') }}" placeholder="Name, design code or metal"></label>
    <label>Category<select name="category"><option value="">All categories</option>@foreach($categories as $category)<option value="{{ $category->slug }}" @selected(request('category')===$category->slug)>{{ $category->name }}</option>@endforeach</select></label>
    <label>Minimum price<input name="min_price" type="number" min="0" value="{{ request('min_price') }}"></label>
    <label>Maximum price<input name="max_price" type="number" min="0" value="{{ request('max_price') }}"></label>
    <div class="full-field"><button class="button button-dark">Search collection</button></div>
</form>
<div class="product-grid">@forelse($products as $product)<a class="product-card" href="{{ route('products.show',$product) }}"><div class="product-image">@if($product->image_path)<img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">@endif</div><div class="product-info"><small>{{ $product->category?->name ?? $product->metal }}</small><h3>{{ $product->name }}</h3><b>{{ $product->price ? '₹'.number_format((float)$product->price,0) : 'Enquire for price' }}</b></div></a>@empty<p>No designs match your search yet. Please try another category or contact our team.</p>@endforelse</div>
<div style="margin-top:24px">{{ $products->links() }}</div>
@endsection
