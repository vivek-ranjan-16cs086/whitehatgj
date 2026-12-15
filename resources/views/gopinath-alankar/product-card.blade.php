<article class="catalogue-card">
    <a href="{{ $product->catalogueUrl() }}">
        <div class="catalogue-card-media">
            @if($product->imageUrl())
                <img src="{{ $product->imageUrl() }}" alt="" loading="lazy">
            @endif
        </div>
        <h2>{{ $product->name }}</h2>
        @if($product->sku)<p>{{ $product->sku }}</p>@endif
        @if($product->price !== null)<p class="catalogue-card-price">₹{{ number_format((float) $product->price, 0) }}</p>@endif
        @if($product->is_demo)<span class="catalogue-demo">Sample design</span>@endif
    </a>
</article>
