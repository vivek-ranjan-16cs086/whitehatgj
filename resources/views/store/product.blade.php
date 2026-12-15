@extends('layouts.store')
@section('title', $product->name.' | Gopinath')
@section('content')
<p><a href="{{ route('catalogue') }}">← All jewellery</a></p>
<section class="panel form-grid" style="margin-top:20px">
    <div class="product-image">@if($product->image_path)<img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">@endif</div>
    <div><p class="eyebrow">{{ $product->category?->name ?? $product->metal }}</p><h1>{{ $product->name }}</h1>@if($product->sku)<p class="muted">Design code: {{ $product->sku }}</p>@endif
        @if($product->price)<h2>₹{{ number_format((float)$product->price,0) }}</h2>@else<h2>Price on enquiry</h2>@endif
        @if($product->metal || $product->purity)<p>{{ $product->metal }}@if($product->metal && $product->purity) · @endif{{ $product->purity }}</p>@endif
        @if($product->short_description)<p>{{ $product->short_description }}</p>@endif
        <a class="button button-dark" href="{{ route('contact') }}">Ask about this design</a>
    </div>
</section>
@endsection
