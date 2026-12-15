@extends('gopinath-alankar.layout')

@section('title', ($settings['brand_name'] ?? 'Gopinath Jewellery').' | Jewellery to treasure')

@push('head')
    <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/platform.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/storefront.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/storefront-extras.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/gopinath.css') }}">
@endpush

@section('content')
<div class="shop-home">
    @php
        $editorialCategories = [
            ['name' => 'Rings', 'image' => 'rings', 'query' => 'ring'],
            ['name' => 'Earrings', 'image' => 'earrings', 'query' => 'earring'],
            ['name' => 'Bangles', 'image' => 'bangles', 'query' => 'bangle'],
            ['name' => 'Necklaces', 'image' => 'necklaces', 'query' => 'necklace'],
        ];
    @endphp
    <main>
        <section class="shop-hero" aria-label="Featured collections">@forelse($banners as $index=>$banner)<article class="hero-slide {{ $index===0?'is-active':'' }}" style="--hero-image:url('{{ asset('storage/'.$banner->image_path) }}')"><div class="hero-copy"><p class="shop-eyebrow">{{ $banner->eyebrow }}</p><h1>{{ $banner->title }}</h1><p>{{ $banner->subtitle }}</p>@if($banner->button_label)<a class="shop-button" href="{{ $banner->button_url ?: route('catalogue') }}">{{ $banner->button_label }} <span>↗</span></a>@endif</div><div class="hero-count">{{ str_pad($index+1,2,'0',STR_PAD_LEFT) }} <i></i> {{ str_pad($banners->count(),2,'0',STR_PAD_LEFT) }}</div></article>@empty<article class="hero-slide hero-fallback is-active"><div class="hero-copy"><p class="shop-eyebrow">{{ $settings['tagline'] ?? 'A LEGACY OF BEAUTY · SINCE 1988' }}</p><h1>Jewellery for<br>your <em>golden moments.</em></h1><p>Discover designs to celebrate who you are and everything you cherish.</p><a class="shop-button" href="{{ route('catalogue') }}">Explore jewellery <span>↗</span></a></div></article>@endforelse @if($banners->count()>1)<div class="hero-controls"><button type="button" data-hero-prev aria-label="Previous banner">←</button><button type="button" data-hero-next aria-label="Next banner">→</button></div>@endif</section>

        <section class="shop-section featured-section"><div class="shop-section-head"><div><p class="shop-eyebrow">HANDPICKED FOR YOU</p><h2>Designs to <em>fall for</em></h2></div><a class="shop-text-link" href="{{ route('catalogue') }}">View all jewellery <span>↗</span></a></div><div class="product-grid">@forelse($featuredProducts as $product)<a class="product-card" href="{{ route('products.show',$product) }}"><div class="product-image">@if($product->image_path)<img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">@endif @if($product->is_featured)<span class="product-tag">FEATURED</span>@endif</div><div class="product-info"><small>{{ $product->category?->name ?? $product->metal }}</small><h3>{{ $product->name }}</h3>@if($product->price)<b>₹{{ number_format((float)$product->price,0) }}</b>@else<b class="price-enquire">Enquire for price</b>@endif</div></a>@empty
        @foreach($editorialCategories as $category)
            <a class="product-card" href="{{ route('catalogue', ['q' => $category['query']]) }}">
                <div class="product-image"><img src="{{ asset('assets/gopinath-'.$category['image'].'.webp') }}" alt="" loading="lazy"></div>
                <div class="product-info"><small>Style inspiration</small><h3>{{ $category['name'] }}</h3></div>
            </a>
        @endforeach
        @endforelse</div></section>

        <section class="shop-category-section"><div class="shop-section"><div class="shop-section-head"><div><p class="shop-eyebrow">A LITTLE SOMETHING FOR EVERYONE</p><h2>Shop by <em>category</em></h2></div><a class="shop-text-link" href="{{ route('catalogue') }}">Explore all <span>↗</span></a></div><div class="category-tiles">@forelse($categories->take(8) as $category)<a href="{{ route('catalogue',['category'=>$category->slug]) }}" class="category-tile">@if($category->image_path)<img src="{{ asset('storage/'.$category->image_path) }}" alt="" loading="lazy">@else<div class="category-placeholder">{{ mb_substr($category->name,0,1) }}</div>@endif<span>{{ $category->name }}</span><i>↗</i></a>@empty
        @foreach($editorialCategories as $category)
            <a class="category-tile" href="{{ route('catalogue', ['q' => $category['query']]) }}">
                <img src="{{ asset('assets/gopinath-'.$category['image'].'.webp') }}" alt="" loading="lazy">
                <span>{{ $category['name'] }}</span><i aria-hidden="true">↗</i>
            </a>
        @endforeach
        @endforelse</div></div></section>

        <section class="shop-section curated-collections" aria-labelledby="curated-heading">
            <img src="{{ asset('assets/gopinath-collections.webp') }}" alt="" loading="lazy" width="1536" height="1024">
            <div>
                <p class="shop-eyebrow">Curated collections</p>
                <h2 id="curated-heading">Jewellery for <em>every occasion.</em></h2>
                <p>Discover pieces for weddings, celebrations, and every day.</p>
                <a class="shop-button" href="{{ route('catalogue') }}">Explore collections <span aria-hidden="true">↗</span></a>
            </div>
        </section>

        <section class="savings-feature"><div class="savings-photo"></div><div class="savings-copy"><p class="shop-eyebrow">A LITTLE GOLD FOR EVERY TOMORROW</p><h2>Make your dream<br>worth <em>saving for.</em></h2><p>Build your jewellery savings one month at a time. Explore a plan, ask us your questions, and let our team help you find the right fit.</p><div class="saving-plans">@foreach($schemes->take(2) as $scheme)<a href="{{ route('schemes.show',$scheme) }}"><span>{{ $scheme->duration_months }} MONTHS</span><b>{{ $scheme->name }}</b><i>Explore plan ↗</i></a>@endforeach</div><a class="shop-text-link" href="{{ route('schemes.index') }}">See all savings plans <span>↗</span></a></div></section>

        <section class="app-promo"><div class="app-promo-inner"><div class="phone-art"><div class="phone-screen"><span>G</span><i>✦</i><b>My gold<br>journey</b><small>Every month, a little closer.</small><div class="phone-progress"><u></u></div></div></div><div><p class="shop-eyebrow">YOUR GOLD JOURNEY, MADE SIMPLE</p><h2>{{ $settings['app_promo_title'] ?? 'Manage your savings, wherever you are.' }}</h2><p>{{ $settings['app_promo_text'] ?? 'View your jewellery savings plan and keep track of instalments from your account.' }}</p>@if(!empty($settings['app_promo_url']))<a class="shop-button" href="{{ $settings['app_promo_url'] }}" target="_blank" rel="noreferrer">Explore the app <span>↗</span></a>@else<a class="shop-button" href="{{ route('account.dashboard') }}">Open your account <span>↗</span></a>@endif</div></div></section>


        <section class="showroom-section"><div class="showroom-copy"><p class="shop-eyebrow">A WARM WELCOME AWAITS</p><h2>Come see the<br>beauty <em>up close.</em></h2><p>Discover your favourite designs in person, meet our jewellery specialists, or talk to us about a custom piece.</p>@if(!empty($settings['store_address']))<p class="store-detail">⌖ &nbsp; {{ $settings['store_address'] }}</p>@endif @if(!empty($settings['store_hours']))<p class="store-detail">◷ &nbsp; {{ $settings['store_hours'] }}</p>@endif<div class="showroom-actions"><a class="shop-button" href="{{ route('stores.index') }}">Find a showroom <span>↗</span></a>@if(!empty($settings['store_address']))<a class="shop-button" href="https://maps.google.com/?q={{ urlencode($settings['store_address']) }}" target="_blank" rel="noreferrer">Get directions <span>↗</span></a>@endif @if(!empty($settings['store_phone']))<a href="tel:{{ $settings['store_phone'] }}" class="shop-text-link">Call {{ $settings['store_phone'] }}</a>@endif</div></div><div class="showroom-photo" role="img" aria-label="Jewellery showroom concept illustration"></div></section>

        <section class="promise-section shop-section"><div class="shop-section-head"><div><p class="shop-eyebrow">THE GOPINATH PROMISE</p><h2>Made with <em>care</em></h2></div></div><div class="promise-grid">@forelse($promises as $promise)<article class="promise-card"><span>{{ $promise->icon ?: '✧' }}</span><h3>{{ $promise->title }}</h3><p>{{ $promise->description }}</p></article>
        @empty
            <article class="promise-card"><span aria-hidden="true">✧</span><h3>Advice in person</h3><p>Talk through designs, metals, and sizing with our team.</p></article>
            <article class="promise-card"><span aria-hidden="true">✦</span><h3>Custom jewellery</h3><p>Bring your ideas and tell us what you would like to create.</p></article>
            <article class="promise-card"><span aria-hidden="true">◇</span><h3>Old gold exchange</h3><p>Ask us about evaluating jewellery you already own.</p></article>
        @endforelse
        </div></section>

        <section class="stories-section shop-section"><div class="shop-section-head"><div><p class="shop-eyebrow">KIND WORDS, GOLDEN MEMORIES</p><h2>Stories that <em>stay with us</em></h2></div></div><div class="stories-grid">@forelse($stories as $story)<article class="story-card"><div class="story-stars">{{ str_repeat('★',$story->rating) }}{{ str_repeat('☆',5-$story->rating) }}</div><blockquote>“{{ $story->quote }}”</blockquote><b>{{ $story->customer_name }}</b><small>{{ $story->location }}</small></article>
        @empty
            <div class="shop-empty"><p>Have a story about a piece you found with us?</p><a href="{{ route('contact') }}">Share your story ↗</a></div>
        @endforelse
        </div></section>

        <section class="newsletter newsletter-signup"><div><p class="shop-eyebrow">A NOTE FROM GOPINATH</p><h2>Join our <em>inner circle.</em></h2><p>Get new designs, festive offers and store updates in your inbox.</p></div><form method="post" action="{{ route('newsletter.subscribe') }}" class="newsletter-form">@csrf<label class="sr-only" for="newsletter-email">Email address</label><input id="newsletter-email" name="email" type="email" required placeholder="Enter your email address"><button class="shop-button">Subscribe <span>→</span></button></form></section>
    </main>
</div>
@endsection

@push('scripts')
    <script>
    const slides = [...document.querySelectorAll('.hero-slide')];
    let currentSlide = 0;
    function showHeroSlide(direction) {
        slides[currentSlide].classList.remove('is-active');
        currentSlide = (currentSlide + direction + slides.length) % slides.length;
        slides[currentSlide].classList.add('is-active');
    }
    document.querySelector('[data-hero-prev]')?.addEventListener('click', () => showHeroSlide(-1));
    document.querySelector('[data-hero-next]')?.addEventListener('click', () => showHeroSlide(1));
    </script>
@endpush
