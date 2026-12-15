@extends('gopinath-alankar.layout')

@section('content')
<main class="bg-white">
            
    <!-- Hero Slider -->
    <!-- Hero Slider -->
<div class="p-4">
    <div class="swiper hero-swiper relative overflow-hidden rounded-xl h-auto" style="--hero-desktop-ratio: 1920 / 687; --hero-mobile-ratio: 720 / 961; ">
        <!-- Additional required wrapper -->
        <div class="swiper-wrapper">
            <!-- Slides -->
            <div class="swiper-slide">
                <a class="brand-hero-link" href="{{ route('gopinath-alankar.catalogue', ['selection' => 'jewellery']) }}">
                    <picture class="hero-media">
                        <source media="(max-width: 767px)" srcset="{{ asset('assets/gopinath-alankar/brand-bridal-mobile.webp') }}">
                        <img src="{{ asset('assets/gopinath-alankar/brand-bridal.webp') }}" alt="" fetchpriority="high">
                    </picture>
                    <div class="brand-hero-copy">
                        <p>Bridal Jewellery</p>
                        <h1>Gold for your wedding day</h1>
                        <span class="brand-hero-cta">Explore jewellery</span>
                    </div>
                </a>
            </div>
            <div class="swiper-slide">
                <a class="brand-hero-link" href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold']) }}">
                    <picture class="hero-media">
                        <source media="(max-width: 767px)" srcset="{{ asset('assets/gopinath-alankar/brand-heritage-mobile.webp') }}">
                        <img src="{{ asset('assets/gopinath-alankar/brand-heritage.webp') }}" alt="" loading="lazy">
                    </picture>
                    <div class="brand-hero-copy">
                        <p>Gold Jewellery</p>
                        <h2>Traditional gold designs</h2>
                        <span class="brand-hero-cta">Explore gold</span>
                    </div>
                </a>
            </div>
            
        </div>

        <!-- Custom Navigation Buttons -->
        <button
            aria-label="Previous slide"
            class="absolute z-10 flex items-center justify-center text-white transition-all duration-300 -translate-y-1/2 bg-transparent border-0 cursor-pointer hero-swiper-button-prev left-4 top-1/2 group lg:border lg:rounded-full lg:shadow-md lg:bg-white/10 lg:w-12 lg:h-12 lg:hover:bg-red-700 lg:hover:text-white lg:hover:shadow-lg lg:backdrop-blur-sm lg:border-red-100/50">
            <i
                class="fi fi-rr-angle-left text-lg flex items-center justify-center transition-transform duration-300 group-hover:-translate-x-0.5"></i>
        </button>
        <button
            aria-label="Next slide"
            class="absolute z-10 flex items-center justify-center text-white transition-all duration-300 -translate-y-1/2 bg-transparent border-0 cursor-pointer hero-swiper-button-next right-4 top-1/2 group lg:border lg:rounded-full lg:shadow-md lg:bg-white/10 lg:w-12 lg:h-12 lg:hover:bg-red-700 lg:hover:text-white lg:hover:shadow-lg lg:backdrop-blur-sm lg:border-red-100/50">
            <i
                class="fi fi-rr-angle-right text-lg flex items-center justify-center transition-transform duration-300 group-hover:translate-x-0.5"></i>
        </button>

    </div>

    <!-- Dots container -->
    <div class="hero-swiper-pagination"></div>
</div>



    @if($schemes->isNotEmpty())
        <div class="px-4 lg:px-10">
            @include('store.plan-comparison', ['homepage' => true])
        </div>
    @endif

    <!-- New Arrivals -->
    <div class="px-4 mx-auto mt-4 mb-16 lg:px-10">
     <div
         class="brand-arrivals grid items-stretch w-full grid-cols-1 gap-0 overflow-hidden shadow-md lg:grid-cols-2 rounded-2xl border">
         <!-- Left Grid: Image -->
         <div class="relative flex flex-col">
             <div class="relative w-full h-full overflow-hidden">
                 <img src="{{ asset('assets/gopinath-alankar/brand-arrivals.webp') }}" alt="" loading="lazy"
                     class="brand-arrivals-photo w-full h-full object-cover" />
                 <h2 class="brand-arrivals-title">New Arrivals</h2>
             </div>
         </div>

         <!-- Right Grid: Multi-column Slider -->
         <div class="brand-arrivals-products flex flex-col justify-between px-0 py-6">


             @if($newArrivals->isNotEmpty())
                 <div class="w-full overflow-hidden swiper new-arrival-swiper">
                     <div class="swiper-wrapper">
                         @foreach($newArrivals as $product)
                             <div class="swiper-slide">
                                 @include('gopinath-alankar.product-card', ['product' => $product])
                             </div>
                         @endforeach
                     </div>
                 </div>
             @else
                 <p class="px-6 py-4 text-sm text-stone-600">Browse our jewellery catalogue for new designs.</p>
             @endif

             <!-- Custom Slider Controls -->
             <div class="flex items-center justify-between px-4 mt-6">
                 <div class="flex gap-2">
                     <button
                         aria-label="Previous slide"
                         class="flex items-center justify-center text-gray-700 transition-all duration-300 cursor-pointer w-7 h-7 lg:w-10 lg:h-10 lg:border lg:rounded-full lg:shadow-sm new-arrival-swiper-button-prev lg:bg-gray-50 lg:hover:bg-red-700 lg:hover:text-white lg:border-gray-200/50">
                         <i class="mt-1 fi fi-rr-angle-left"></i>
                     </button>
                     <button
                         aria-label="Next slide"
                         class="flex items-center justify-center text-gray-700 transition-all duration-300 cursor-pointer w-7 h-7 lg:w-10 lg:h-10 lg:border lg:rounded-full lg:shadow-sm new-arrival-swiper-button-next lg:bg-gray-50 lg:hover:bg-red-700 lg:hover:text-white lg:border-gray-200/50">
                         <i class="mt-1 fi fi-rr-angle-right"></i>
                     </button>
                 </div>

                 <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'jewellery']) }}"
                     class="brand-view-all text-sm font-semibold underline cursor-pointer lg:px-4 lg:py-2 lg:text-center lg:no-underline lg:rounded-full lg:w-34">
                     View All
                 </a>
             </div>
         </div>
     </div>
 </div>

  
    <!-- Collage Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 lg:grid-rows-2 gap-4 px-4 mx-auto my-6 lg:my-10 lg:px-10 lg:min-h-[600px] w-full">
    <div class="overflow-hidden lg:row-span-2 rounded-2xl group shadow-xs hover:shadow-md transition-all">
        <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold']) }}" class="brand-category block w-full h-full">
            <img src="{{ asset('assets/gopinath-alankar/brand-gold.webp') }}" alt=""
                loading="lazy"
                class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.02]">
            <span>Gold Jewellery</span>
        </a>
    </div>
    <div class="overflow-hidden rounded-2xl group shadow-xs hover:shadow-md transition-all">
        <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond']) }}" class="brand-category block w-full h-full">
            <img src="{{ asset('assets/gopinath-alankar/brand-diamond.webp') }}" alt=""
                loading="lazy"
                class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.02]">
            <span>Diamond Jewellery</span>
        </a>
    </div>
    <div class="overflow-hidden lg:col-start-2 lg:row-start-2 rounded-2xl group shadow-xs hover:shadow-md transition-all">
        <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'silver']) }}" class="brand-category block w-full h-full">
            <img src="{{ asset('assets/gopinath-alankar/brand-silver.webp') }}" alt=""
                loading="lazy"
                class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.02]">
            <span>Silver Jewellery</span>
        </a>
    </div>
</div>

    <!-- Category Cards -->
    <div class="px-4 mx-auto my-10 lg:px-10">
    <!-- Section Header -->
    <div class="text-center mb-6">
        <span class="text-xs uppercase tracking-[0.25em] text-[#C5A459] font-bold font-serif">Curated Catalogue</span>
        <h2 class="font-display text-2xl sm:text-3xl lg:text-4xl text-stone-900 mt-1">Shop by Category</h2>
        <div class="w-16 h-0.5 bg-gradient-to-r from-transparent via-[#C5A459] to-transparent mx-auto mt-2"></div>
    </div>

    <!-- Categories Grid (Cards with text over image inside the card, rounded-2xl) -->
    <div class="grid grid-cols-4 sm:grid-cols-4 md:grid-cols-8 gap-2.5 sm:gap-4">
        <!-- Bangles -->
        <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'bangles']) }}"
            class="relative aspect-square overflow-hidden rounded-2xl group border border-stone-200/80 shadow-2xs hover:border-[#C5A459] hover:shadow-md transition-all duration-300 hover:-translate-y-1 block">
            <img src="{{ asset('assets/gopinath-alankar/bangle.webp') }}"
                alt="Bangles"
                loading="lazy"
                class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent flex items-end justify-center pb-2 sm:pb-3 px-1">
                <span class="text-[11px] sm:text-xs md:text-sm font-serif font-medium text-white group-hover:text-amber-200 text-center tracking-wide drop-shadow-sm truncate w-full">Bangles</span>
            </div>
        </a>

        <!-- Bracelets -->
        <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'bracelets']) }}"
            class="relative aspect-square overflow-hidden rounded-2xl group border border-stone-200/80 shadow-2xs hover:border-[#C5A459] hover:shadow-md transition-all duration-300 hover:-translate-y-1 block">
            <img src="{{ asset('assets/gopinath-alankar/bracelet.jpg') }}"
                alt="Bracelets"
                loading="lazy"
                class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent flex items-end justify-center pb-2 sm:pb-3 px-1">
                <span class="text-[11px] sm:text-xs md:text-sm font-serif font-medium text-white group-hover:text-amber-200 text-center tracking-wide drop-shadow-sm truncate w-full">Bracelets</span>
            </div>
        </a>

        <!-- Chains -->
        <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'chains']) }}"
            class="relative aspect-square overflow-hidden rounded-2xl group border border-stone-200/80 shadow-2xs hover:border-[#C5A459] hover:shadow-md transition-all duration-300 hover:-translate-y-1 block">
            <img src="{{ asset('assets/gopinath-alankar/chain.webp') }}"
                alt="Chains"
                loading="lazy"
                class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent flex items-end justify-center pb-2 sm:pb-3 px-1">
                <span class="text-[11px] sm:text-xs md:text-sm font-serif font-medium text-white group-hover:text-amber-200 text-center tracking-wide drop-shadow-sm truncate w-full">Chains</span>
            </div>
        </a>

        <!-- Earrings -->
        <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'earrings']) }}"
            class="relative aspect-square overflow-hidden rounded-2xl group border border-stone-200/80 shadow-2xs hover:border-[#C5A459] hover:shadow-md transition-all duration-300 hover:-translate-y-1 block">
            <img src="{{ asset('assets/gopinath-alankar/earring.webp') }}"
                alt="Earrings"
                loading="lazy"
                class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent flex items-end justify-center pb-2 sm:pb-3 px-1">
                <span class="text-[11px] sm:text-xs md:text-sm font-serif font-medium text-white group-hover:text-amber-200 text-center tracking-wide drop-shadow-sm truncate w-full">Earrings</span>
            </div>
        </a>

        <!-- Mangalsutras -->
        <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'mangalsutra']) }}"
            class="relative aspect-square overflow-hidden rounded-2xl group border border-stone-200/80 shadow-2xs hover:border-[#C5A459] hover:shadow-md transition-all duration-300 hover:-translate-y-1 block">
            <img src="{{ asset('assets/gopinath-alankar/mangalsutra.webp') }}"
                alt="Mangalsutras"
                loading="lazy"
                class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent flex items-end justify-center pb-2 sm:pb-3 px-1">
                <span class="text-[11px] sm:text-xs md:text-sm font-serif font-medium text-white group-hover:text-amber-200 text-center tracking-wide drop-shadow-sm truncate w-full">Mangalsutras</span>
            </div>
        </a>

        <!-- Necklaces -->
        <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'necklace']) }}"
            class="relative aspect-square overflow-hidden rounded-2xl group border border-stone-200/80 shadow-2xs hover:border-[#C5A459] hover:shadow-md transition-all duration-300 hover:-translate-y-1 block">
            <img src="{{ asset('assets/gopinath-alankar/necklace.webp') }}"
                alt="Necklaces"
                loading="lazy"
                class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent flex items-end justify-center pb-2 sm:pb-3 px-1">
                <span class="text-[11px] sm:text-xs md:text-sm font-serif font-medium text-white group-hover:text-amber-200 text-center tracking-wide drop-shadow-sm truncate w-full">Necklaces</span>
            </div>
        </a>

        <!-- Rings -->
        <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'rings']) }}"
            class="relative aspect-square overflow-hidden rounded-2xl group border border-stone-200/80 shadow-2xs hover:border-[#C5A459] hover:shadow-md transition-all duration-300 hover:-translate-y-1 block">
            <img src="{{ asset('assets/gopinath-alankar/ring.webp') }}"
                alt="Rings"
                loading="lazy"
                class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent flex items-end justify-center pb-2 sm:pb-3 px-1">
                <span class="text-[11px] sm:text-xs md:text-sm font-serif font-medium text-white group-hover:text-amber-200 text-center tracking-wide drop-shadow-sm truncate w-full">Rings</span>
            </div>
        </a>

        <!-- View All Categories -->
        <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'jewellery']) }}"
            aria-label="View all 30+ categories"
            class="relative aspect-square overflow-hidden rounded-2xl group border border-[#C5A459]/50 shadow-2xs hover:border-[#C5A459] hover:shadow-md transition-all duration-300 hover:-translate-y-1 flex items-center justify-center glossy-red-bg text-white">
            <span class="font-bold text-lg sm:text-2xl md:text-3xl font-sans text-amber-300 group-hover:scale-110 transition-transform">30+</span>
        </a>
    </div>
</div>

    <!-- Collections Section -->
    <div class="px-4 py-10 mx-auto lg:px-10">
    <!-- Section Header -->
    <div class="mx-auto text-center max-w-2xl mb-8">
        <span class="text-xs uppercase tracking-[0.25em] text-[#C5A459] font-bold font-serif">Curated Collections</span>
        <h2 class="text-3xl sm:text-4xl font-display font-medium text-stone-900 mt-1">Jewels of Distinction</h2>
        <div class="w-16 h-0.5 bg-gradient-to-r from-transparent via-[#C5A459] to-transparent mx-auto mt-3"></div>
    </div>

    <!-- Collections Grid without duplicate text overlay (images contain brand artwork) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mt-6">
        <div
            class="overflow-hidden rounded-2xl group shadow-xs hover:shadow-md transition-all border border-stone-200/60">
            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'arka-collection']) }}" class="block w-full h-full">
                <img src="{{ asset('assets/gopinath-alankar/arka.webp') }}" alt="Arka Collection" loading="lazy"
                    class="w-full h-full object-fit transition-transform duration-500 ease-in-out group-hover:scale-105">
            </a>
        </div>
        <div
            class="overflow-hidden rounded-2xl group shadow-xs hover:shadow-md transition-all border border-stone-200/60">
            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'ameyaa-collection']) }}" class="block w-full h-full">
                <img src="{{ asset('assets/gopinath-alankar/ameyaa.webp') }}" alt="Ameyaa Collection" loading="lazy"
                    class="w-full h-full object-fit transition-transform duration-500 ease-in-out group-hover:scale-105">
            </a>
        </div>
        <div
            class="overflow-hidden rounded-2xl group shadow-xs hover:shadow-md transition-all border border-stone-200/60">
            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'shagun-collection']) }}" class="block w-full h-full">
                <img src="{{ asset('assets/gopinath-alankar/shagun.webp') }}" alt="Shagun Collection" loading="lazy"
                    class="w-full h-full object-fit transition-transform duration-500 ease-in-out group-hover:scale-105">
            </a>
        </div>
        <div
            class="overflow-hidden rounded-2xl group shadow-xs hover:shadow-md transition-all border border-stone-200/60">
            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'zivah-collection']) }}" class="block w-full h-full">
                <img src="{{ asset('assets/gopinath-alankar/zivah.webp') }}" alt="Zivah Collection" loading="lazy"
                    class="w-full h-full object-fit transition-transform duration-500 ease-in-out group-hover:scale-105">
            </a>
        </div>
    </div>

    <!-- View All Collections CTA -->
    <div class="flex items-center justify-center mt-10">
        <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'jewellery']) }}"
            class="inline-flex items-center gap-2 px-8 py-3.5 text-xs font-semibold uppercase tracking-widest text-white rounded-full glossy-red-bg border border-[#C5A459]/40 shadow-md hover:scale-[1.02] active:scale-[0.98] transition-all font-serif">
            <span>Explore All Collections</span>
            <i class="flex fi fi-rr-arrow-small-right text-amber-300"></i>
        </a>
    </div>
</div>

    <!-- Offer Slider -->
    


    <!-- App Download Section -->
    <div class="px-4 mx-auto my-12 lg:px-10">
    <div
        class="rounded-2xl overflow-hidden sm:shadow-2xl relative border border-transparent sm:border-[#C5A459]/40 text-stone-900 sm:text-white">
        <div class="hidden sm:block absolute inset-0 glossy-red-bg pointer-events-none"></div>
        <!-- Subtle Golden Star Dust Pattern -->
        <div
            class="hidden sm:block absolute inset-0 opacity-15 bg-[radial-gradient(#C5A459_1px,transparent_1px)] [background-size:20px_20px] pointer-events-none">
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center px-6 py-12 md:p-16 relative z-10">
            <!-- Left: Text and Store Badges -->
            <div class="text-center lg:text-left space-y-6 flex flex-col items-center lg:items-start">
                <span
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#FAF7F2] sm:bg-white/15 text-[#7A141A] sm:text-amber-200 tracking-wider uppercase border border-[#C5A459]/40 sm:border-white/20 font-serif">
                    <i class="flex fi fi-rr-smartphone text-[#7A141A] sm:text-amber-300"></i> Your Gopinath Alankar Account
                </span>

                <h2 class="text-3xl sm:text-4xl md:text-5xl font-display text-stone-900 sm:text-white leading-tight">
                    Manage Your Gold Savings <span class="text-[#7A141A] sm:text-amber-300 italic font-serif">Anytime,
                        Anywhere</span>
                </h2>

                <p class="text-stone-600 sm:text-stone-100 text-sm sm:text-base max-w-lg leading-relaxed font-sans">
                    Sign in to view your jewellery savings plans and keep track of instalments.
                </p>

                <a href="{{ route('account.dashboard') }}" class="brand-hero-cta">Open your account</a>
            </div>

            <!-- Right: App Screen Showcase -->
            <div class="flex justify-center relative">
                <div class="absolute w-72 h-72 bg-[#C5A459]/10 rounded-full blur-3xl -z-10 animate-pulse"></div>
                <img src="{{ asset('assets/gopinath-alankar/brand-account.webp') }}" alt="Illustration of a mobile gold savings dashboard" loading="lazy"
                    class="w-full max-w-xs sm:max-w-sm md:max-w-md h-auto object-contain sm:drop-shadow-[0_20px_50px_rgba(0,0,0,0.5)] transform hover:scale-[1.02] transition-transform duration-500">
            </div>
        </div>
    </div>
</div>

    <!-- Store Section -->
    <div class="px-4 mx-auto my-8 sm:my-12 lg:px-10">
    <div
        class="relative min-h-[380px] sm:min-h-[440px] lg:min-h-[500px] overflow-hidden rounded-2xl shadow-xl border border-stone-200/80 group flex items-center justify-center lg:justify-end">
        <!-- Showroom Background Image (Interior clearly visible) -->
        <img src="{{ asset('assets/gopinath-alankar/brand-showroom.webp') }}" alt="Illustrative jewellery showroom with brass display cases"
            loading="lazy" class="absolute inset-0 object-cover object-center w-full h-full" />

        <!-- Ambient Depth Gradient Scrim -->
        <div
            class="absolute inset-0 bg-black/40 sm:bg-black/30 lg:bg-gradient-to-r lg:from-transparent lg:via-black/20 lg:to-black/55 pointer-events-none">
        </div>

        <!-- Floating Semi-Transparent Frosted Glass Card on Right Side -->
        <div
            class="relative z-10 m-4 sm:m-6 lg:m-12 max-w-lg w-full bg-white/65 sm:bg-white/60 backdrop-blur-xl p-6 sm:p-8 lg:p-10 rounded-2xl border border-white/60 shadow-[0_8px_32px_rgba(0,0,0,0.18)] text-stone-900">
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-display font-medium text-stone-900 leading-tight">
                Visit Our <span class="text-[#7A141A]">Showrooms</span>
            </h2>

            <p class="mt-2 text-xs sm:text-sm text-stone-700 leading-relaxed font-sans font-medium">
                Explore jewellery in person and speak with our team about designs, sizing, or a custom piece.
            </p>

            <!-- Showroom Highlights -->
            <div
                class="mt-4 pt-3 border-t border-stone-300/60 grid grid-cols-2 gap-2 text-xs text-stone-800 font-medium">
                <div class="flex items-center gap-1.5">
                    <i class="flex fi fi-rr-check text-emerald-700 text-xs"></i>
                    <span>Bridal jewellery</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <i class="flex fi fi-rr-check text-emerald-700 text-xs"></i>
                    <span>Design consultations</span>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <a href="{{ route('gopinath-alankar.store-locator') }}"
                    class="inline-flex items-center gap-2 px-6 py-3 text-xs font-semibold uppercase tracking-wider text-white glossy-red-bg border border-[#C5A459]/40 rounded-full shadow-md hover:scale-[1.02] active:scale-[0.98] transition-all font-serif">
                    <span>Locate Nearby Store</span>
                    <i class="flex fi fi-rr-arrow-small-right text-amber-300"></i>
                </a>
                <a href="{{ route('gopinath-alankar.contact') }}"
                    class="inline-flex items-center gap-2 px-4 py-3 text-xs font-semibold text-stone-800 bg-white/80 hover:bg-white backdrop-blur-md border border-white/60 rounded-full transition-all shadow-2xs">
                    <i class="flex fi fi-rr-phone-call text-xs"></i>
                    <span>Contact showroom</span>
                </a>
            </div>
        </div>
    </div>
</div>

    <!-- 5 Stars Promises Section -->
    <div class="w-full bg-[#FAF7F2] border-y border-[#C5A459]/25 py-8 px-4 lg:px-10 my-8 sm:my-12">
    <div class="max-w-7xl mx-auto">
        <!-- Section Header -->
        <div class="text-center mb-6 sm:mb-8">
            <span class="text-xs uppercase tracking-[0.25em] text-[#C5A459] font-bold font-serif">Gopinath Alankar</span>
            <h2 class="font-display text-2xl sm:text-3xl text-stone-900 mt-1">Jewellery Services</h2>
            <div class="w-16 h-0.5 bg-gradient-to-r from-transparent via-[#C5A459] to-transparent mx-auto mt-2"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5 sm:gap-4 lg:gap-5">

            <div class="flex items-center gap-3.5 p-4 rounded-2xl bg-white border border-stone-200/80 shadow-2xs">
                <img src="{{ asset('assets/gopinath-alankar/free-insurance.webp') }}" alt="" class="w-12 h-12 object-contain shrink-0" loading="lazy">
                <div class="min-w-0">
                    <h3 class="font-serif text-xs sm:text-sm font-semibold text-stone-900 leading-snug">Jewellery enquiries</h3>
                    <p class="text-[11px] text-stone-500 mt-1 leading-tight">Ask our team about a design</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 p-4 rounded-2xl bg-white border border-stone-200/80 shadow-2xs">
                <img src="{{ asset('assets/gopinath-alankar/free-service.webp') }}" alt="" class="w-12 h-12 object-contain shrink-0" loading="lazy">
                <div class="min-w-0">
                    <h3 class="font-serif text-xs sm:text-sm font-semibold text-stone-900 leading-snug">Jewellery care</h3>
                    <p class="text-[11px] text-stone-500 mt-1 leading-tight">Learn how to care for your pieces</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 p-4 rounded-2xl bg-white border border-stone-200/80 shadow-2xs">
                <img src="{{ asset('assets/gopinath-alankar/hallmark.webp') }}" alt="" class="w-12 h-12 object-contain shrink-0" loading="lazy">
                <div class="min-w-0">
                    <h3 class="font-serif text-xs sm:text-sm font-semibold text-stone-900 leading-snug">Gold and diamond guidance</h3>
                    <p class="text-[11px] text-stone-500 mt-1 leading-tight">Explore metals and stones</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 p-4 rounded-2xl bg-white border border-stone-200/80 shadow-2xs">
                <img src="{{ asset('assets/gopinath-alankar/old-gold-exchange.webp') }}" alt="" class="w-12 h-12 object-contain shrink-0" loading="lazy">
                <div class="min-w-0">
                    <h3 class="font-serif text-xs sm:text-sm font-semibold text-stone-900 leading-snug">Old gold exchange</h3>
                    <p class="text-[11px] text-stone-500 mt-1 leading-tight">Ask about an evaluation</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 p-4 rounded-2xl bg-white border border-stone-200/80 shadow-2xs">
                <img src="{{ asset('assets/gopinath-alankar/assured-happiness.webp') }}" alt="" class="w-12 h-12 object-contain shrink-0" loading="lazy">
                <div class="min-w-0">
                    <h3 class="font-serif text-xs sm:text-sm font-semibold text-stone-900 leading-snug">Custom jewellery</h3>
                    <p class="text-[11px] text-stone-500 mt-1 leading-tight">Tell us what you would like to make</p>
                </div>
            </div>

        </div>
    </div>
</div>

    <!-- Verified Customer Reviews Marquee -->
    <!-- Customer Stories Section (Clean, transparent background, no dividers, modern UI) -->
<div class="py-8 my-8 overflow-hidden">
    <div class="text-center mb-8 max-w-2xl mx-auto px-4">
        <span class="text-xs uppercase tracking-[0.25em] text-[#C5A459] font-bold font-serif">Customer Stories</span>
        <h2 class="font-display text-2xl sm:text-3xl lg:text-4xl text-stone-900 mt-1">Voices of Trust & Happiness</h2>
        <p class="text-sm text-stone-600">Have a story about a piece you found with us?</p>
        <a class="mt-3 inline-block font-semibold text-[#7A141A]" href="{{ route('gopinath-alankar.contact') }}">Share your story</a>
    </div>
</div>

    <!-- Newsletter Subscription -->
    <div id="newsletter" class="px-4 mx-auto my-8 lg:my-12 lg:px-10">
    <div class="flex items-center justify-center px-6 sm:px-12 py-10 glossy-red-bg border border-[#C5A459]/30 rounded-2xl shadow-xl relative overflow-hidden">
        <!-- Background shimmer sweep -->
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-amber-500/10 via-transparent to-transparent pointer-events-none"></div>

        <div class="flex flex-col items-center justify-between w-full max-w-5xl gap-8 md:flex-row relative z-10">
            <!-- Left Branding Copy -->
            <div class="flex flex-col items-center flex-1 gap-4 text-center sm:flex-row md:gap-6 sm:text-left">
                <img src="{{ asset('assets/gopinath-alankar/brand-gift.webp') }}" alt=""
                    loading="lazy"
                    class="w-[80px] md:w-[100px] h-auto object-contain shrink-0">
                <div>
                    <h3 class="text-2xl font-semibold text-white">Join Gopinath Alankar Insider</h3>
                    <p class="mt-1 text-sm text-white opacity-90">To discover enticing deals, latest arrivals, & more</p>
                </div>
            </div>

            <!-- Right Form Field -->
            <div class="flex-1 w-full max-w-md md:w-auto">
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="relative flex items-center">
                    @csrf                     <label for="newsletter-email" class="sr-only">Email address</label>
                    <input id="newsletter-email" name="email" type="email" value="" placeholder="Enter your email address" required maxlength="190" aria-describedby="newsletter-message"                         class="w-full rounded-full border border-white/30 bg-white/10 backdrop-blur-md py-3.5 pl-6 pr-36 text-sm text-white placeholder-stone-200 outline-none focus:border-[#C5A459] focus:bg-white/20 transition-all font-sans" />
                    <button type="submit"
                        class="absolute px-6 text-xs font-bold transition-all rounded-full shadow-md cursor-pointer top-1.5 bottom-1.5 right-1.5 text-stone-900 bg-gradient-to-r from-[#C5A459] via-[#DFCA92] to-[#C5A459] hover:opacity-95 active:scale-95 tracking-wider uppercase font-sans">
                        Subscribe
                    </button>
                </form>
                <div id="newsletter-message" class="mt-2 text-sm text-white" role="status" aria-live="polite">
                                    </div>
            </div>
        </div>
    </div>
</div>

    <!-- Category Section -->
    
    <!-- New Arrivals Section -->
    
    <!-- Collections Section -->
    

    <!--Diamond Section-->
    

    <!--Gift and Celebration Section-->
    

    <!--Gold Savings Section-->
    

    


    <!-- Our 5 Stars Promises Section -->
    

    <!-- Collection Section -->


    


    



    <!-- Awards Section -->

    


    <!-- Blog Posts -->
    



    <!-- Review Section -->
    

        </main>
@endsection
