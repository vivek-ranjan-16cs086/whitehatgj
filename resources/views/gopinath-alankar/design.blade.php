@extends('gopinath-alankar.layout')
@section('title', $product->name.' | Gopinath Alankar')
@push('head')
<link rel="canonical" href="{{ $product->catalogueUrl() }}">
@endpush

@section('content')
<main class="catalogue-page">
    <div class="catalogue-shell">
        <nav class="catalogue-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span>
            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => $product->catalogueSelection()]) }}">{{ $product->category?->name ?? 'All Jewellery' }}</a>
            <span aria-hidden="true">/</span><span aria-current="page">{{ $product->name }}</span>
        </nav>
        <div class="catalogue-detail">
            <div class="catalogue-detail-photo">
                @if($product->imageUrl())
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" fetchpriority="high">
                @endif
            </div>
            <section>
                @if($product->is_demo)<span class="catalogue-demo">Sample design · illustrative photo and pricing</span>@endif
                <h1>{{ $product->name }}</h1>
                @if($product->sku)<p class="catalogue-sku">Design code {{ $product->sku }}</p>@endif
                <p class="catalogue-detail-price">{{ $product->price === null ? 'Enquire for price' : '₹'.number_format((float) $product->price, 2) }}</p>
                @if($product->short_description)<p>{{ $product->short_description }}</p>@endif
                <dl class="catalogue-specs">
                    @foreach(['Metal' => $product->metal ? Str::headline($product->metal) : null, 'Purity' => $product->purity, 'Weight' => $product->weight_grams ? $product->weight_grams.' g' : null, 'Occasion' => $product->occasion, 'Collection' => $product->collection_slug ? Str::headline($product->collection_slug) : null] as $label => $value)
                        @if($value)
                            <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
                        @endif
                    @endforeach
                </dl>
                <a class="catalogue-button" href="{{ route('gopinath-alankar.contact', ['design' => $product->sku ?: $product->slug]) }}">Enquire about this design</a>
                <div class="catalogue-share">
                    <label for="design-link">Share this design</label>
                    <input id="design-link" type="url" value="{{ $product->catalogueUrl() }}" readonly>
                    <button type="button" data-copy-design>Copy link</button>
                    <span id="copy-design-status" role="status"></span>
                </div>
            </section>
        </div>
        @if($related->isNotEmpty())
            <section class="catalogue-related">
                <h2>Similar Designs</h2>
                <div class="catalogue-grid">@each('gopinath-alankar.product-card', $related, 'product')</div>
            </section>
        @endif
    </div>
</main>
@endsection
