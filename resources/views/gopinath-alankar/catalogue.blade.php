@extends('gopinath-alankar.layout')
@section('title', $title.' | Gopinath Alankar')

@section('content')
<main class="catalogue-page">
    @php($listingUrl = route('gopinath-alankar.catalogue', ['selection' => $selection]))
    <div class="catalogue-shell">
        <nav class="catalogue-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span>
            @if($selection !== 'jewellery')
                <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'jewellery']) }}">All Jewellery</a><span aria-hidden="true">/</span>
            @endif
            <span aria-current="page">{{ $title }}</span>
        </nav>
        <div class="catalogue-listing-heading">
            <div class="catalogue-listing-title">
                <h1>{{ $title }}</h1>
                <p>{{ $products->total() }} {{ Str::plural('design', $products->total()) }}</p>
            </div>
        <div class="catalogue-toolbar">
            <label>Sort by
                <select name="sort" form="catalogue-filters">
                    @foreach(['featured' => 'Featured', 'newest' => 'Newest', 'price-low' => 'Price: low to high', 'price-high' => 'Price: high to low', 'name' => 'Name A–Z'] as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['sort'] ?? 'featured') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <button class="catalogue-sort-button" type="submit" form="catalogue-filters">Sort</button>
        </div>
        </div>
        <div class="catalogue-layout">
            <details class="catalogue-filters" open>
                <summary>Filter Jewellery</summary>
                <form action="{{ $listingUrl }}" method="get" id="catalogue-filters">
                    <label>Search designs<input type="search" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100" placeholder="Name, design code or metal"></label>
                    @if($categories->isNotEmpty())
                        <label>Category
                            <select name="category">
                                <option value="">All categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endif
                    @foreach(['metal' => 'Metal', 'purity' => 'Purity', 'occasion' => 'Occasion', 'collection_slug' => 'Collection'] as $field => $label)
                        @if($facets[$field]->isNotEmpty())
                            <label>{{ $label }}
                                <select name="{{ $field }}">
                                    <option value="">Any</option>
                                    @foreach($facets[$field] as $value)
                                        <option value="{{ $value }}" @selected(($filters[$field] ?? '') === $value)>{{ Illuminate\Support\Str::headline($value) }}</option>
                                    @endforeach
                                </select>
                            </label>
                        @endif
                    @endforeach
                    <fieldset>
                        <legend>Price range (₹)</legend>
                        <div class="catalogue-price-range">
                            <label>Min<input type="number" name="min_price" min="0" step="any" value="{{ $filters['min_price'] ?? '' }}"></label>
                            <label>Max<input type="number" name="max_price" min="0" step="any" value="{{ $filters['max_price'] ?? '' }}"></label>
                        </div>
                    </fieldset>
                    @if($errors->any())
                        <p role="alert" class="catalogue-filter-error">{{ $errors->first() }}</p>
                    @endif
                    <button class="catalogue-button" type="submit">Apply filters</button>
                    <a href="{{ $listingUrl }}">Clear filters</a>
                </form>
            </details>
            <section aria-label="Jewellery results">
                <div class="catalogue-grid">
                    @each('gopinath-alankar.product-card', $products, 'product')
                </div>
                @if($products->isEmpty())
                    <div class="catalogue-empty">
                        <h2>No matching designs</h2>
                        <p>Try a different search or clear your filters.</p>
                        <a href="{{ $listingUrl }}">Clear filters</a>
                    </div>
                @endif
                @if($products->hasPages())
                    <nav class="catalogue-pagination" aria-label="Catalogue pagination">
                        <p>{{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ number_format($products->total()) }} designs</p>
                        <div class="catalogue-pagination-controls">
                            @if($products->previousPageUrl())
                                <a href="{{ $products->previousPageUrl() }}" rel="prev" aria-label="Previous page">‹</a>
                            @else
                                <span class="catalogue-pagination-disabled" aria-hidden="true">‹</span>
                            @endif
                            <span class="catalogue-page-count">Page {{ $products->currentPage() }} of {{ $products->lastPage() }}</span>
                            @if($products->nextPageUrl())
                                <a href="{{ $products->nextPageUrl() }}" rel="next" aria-label="Next page">›</a>
                            @else
                                <span class="catalogue-pagination-disabled" aria-hidden="true">›</span>
                            @endif
                        </div>
                    </nav>
                @endif
            </section>
        </div>
    </div>
</main>
@endsection
