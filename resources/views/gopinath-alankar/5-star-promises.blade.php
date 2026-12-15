@extends('gopinath-alankar.layout')

@section('title')The 5-Star Promises of Trust | Gopinath Alankar - Pure, Proven &amp; Precious@endsection

@section('content')
<main class="bg-white">
                <div class="min-h-screen bg-white text-stone-800 font-sans">

        
        <div class="px-4 py-3 sm:py-4 mx-auto lg:px-10 border-b border-[#E8E2D9]/70 bg-white/70 backdrop-blur-xs">
            <nav class="flex text-xs font-sans text-stone-500 max-w-7xl mx-auto" aria-label="Breadcrumb">
                <ol class="inline-flex flex-wrap items-center gap-y-1">
                    <li
                        class="inline-flex items-center after:content-['/'] after:mx-2 after:font-light after:text-stone-300">
                        <a href="{{ route('home') }}" class="transition-colors duration-300 hover:text-[#7A141A]">
                            Home
                        </a>
                    </li>
                    <li class="inline-flex items-center">
                        <span class="font-medium text-stone-900">
                            The 5-Star Promises
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        
        <section class="relative py-16 sm:py-20 lg:py-24 overflow-hidden navbar-ruby-bg text-stone-100">
            <div
                class="absolute inset-0 pointer-events-none opacity-10 bg-[radial-gradient(#C5A459_1px,transparent_1px)] [background-size:16px_16px]">
            </div>
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-[#C5A459]/10 rounded-full blur-3xl pointer-events-none">
            </div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none">
            </div>

            <div class="relative max-w-4xl px-4 mx-auto text-center sm:px-6 lg:px-8">
                <span
                    class="inline-flex items-center gap-2 px-3.5 py-1.5 mb-4 text-xs font-semibold tracking-widest uppercase rounded-full text-amber-200/90 bg-amber-950/50 border border-amber-400/30 font-serif shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                    The Jewellery Guide &bull; Established 2000
                </span>

                <h1
                    class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-display font-medium text-white tracking-tight leading-tight">
                    The 5-Star Promises of <br class="hidden sm:inline">
                    <span class="italic text-amber-300 font-serif">Uncompromising Trust</span>
                </h1>

                <p
                    class="max-w-3xl mx-auto mt-4 text-sm sm:text-base md:text-lg text-stone-200/90 font-sans leading-relaxed">
                    For twenty-five glorious years, Gopinath Alankar has stood on five unbreakable commitments. Every
                    hallmark ornament we craft carries this sacred pledge of authentic purity, lifetime care, and absolute
                    consumer happiness.
                </p>

                <div class="flex items-center justify-center gap-3 mt-6">
                    <span class="h-px w-12 bg-gradient-to-r from-transparent to-[#C5A459]"></span>
                    <i class="flex fi fi-rr-star text-xs text-[#C5A459]"></i>
                    <span class="text-[#C5A459] text-xs tracking-widest uppercase font-serif font-semibold">Insurance &bull;
                        Repair &bull; Hallmark &bull; Exchange &bull; Happiness</span>
                    <i class="flex fi fi-rr-star text-xs text-[#C5A459]"></i>
                    <span class="h-px w-12 bg-gradient-to-l from-transparent to-[#C5A459]"></span>
                </div>
            </div>
        </section>

        
        <section aria-label="Our five promises"
            class="relative z-10 -mt-8 sm:-mt-10 max-w-7xl px-4 pb-16 sm:pb-24 mx-auto sm:px-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 sm:gap-5">
                                    <article id="promise-1"
                        class="scroll-mt-24 flex flex-col items-center text-center p-6 sm:px-5 sm:py-8 rounded-3xl bg-white border border-[#E8E2D9] shadow-xl">
                        <img src="{{ asset('assets/gopinath-alankar/free-insurance.webp') }}" alt=""
                            class="w-24 h-24 sm:w-28 sm:h-28 object-contain rounded-full" loading="lazy">

                        <h2 class="mt-2 font-serif text-lg font-bold text-stone-900 leading-snug">Free Insurance on Gold &amp; Diamond Jewellery.
                        </h2>
                        <p class="mt-2 text-sm text-stone-500 leading-relaxed">Always, Your Peace of Mind</p>
                    </article>
                                    <article id="promise-2"
                        class="scroll-mt-24 flex flex-col items-center text-center p-6 sm:px-5 sm:py-8 rounded-3xl bg-white border border-[#E8E2D9] shadow-xl">
                        <img src="{{ asset('assets/gopinath-alankar/free-service.webp') }}" alt=""
                            class="w-24 h-24 sm:w-28 sm:h-28 object-contain rounded-full" loading="lazy">

                        <h2 class="mt-2 font-serif text-lg font-bold text-stone-900 leading-snug">Lifetime Free Jewellery Repair Service.
                        </h2>
                        <p class="mt-2 text-sm text-stone-500 leading-relaxed">Care, That Lasts Forever</p>
                    </article>
                                    <article id="promise-3"
                        class="scroll-mt-24 flex flex-col items-center text-center p-6 sm:px-5 sm:py-8 rounded-3xl bg-white border border-[#E8E2D9] shadow-xl">
                        <img src="{{ asset('assets/gopinath-alankar/hallmark.webp') }}" alt=""
                            class="w-24 h-24 sm:w-28 sm:h-28 object-contain rounded-full" loading="lazy">

                        <h2 class="mt-2 font-serif text-lg font-bold text-stone-900 leading-snug">Exclusive Hallmark Jewellery.
                        </h2>
                        <p class="mt-2 text-sm text-stone-500 leading-relaxed">At the Best Price</p>
                    </article>
                                    <article id="promise-4"
                        class="scroll-mt-24 flex flex-col items-center text-center p-6 sm:px-5 sm:py-8 rounded-3xl bg-white border border-[#E8E2D9] shadow-xl">
                        <img src="{{ asset('assets/gopinath-alankar/old-gold-exchange.webp') }}" alt=""
                            class="w-24 h-24 sm:w-28 sm:h-28 object-contain rounded-full" loading="lazy">

                        <h2 class="mt-2 font-serif text-lg font-bold text-stone-900 leading-snug">100% Value on Old Gold Exchange.
                        </h2>
                        <p class="mt-2 text-sm text-stone-500 leading-relaxed">Complete Value, Complete Trust</p>
                    </article>
                                    <article id="promise-5"
                        class="scroll-mt-24 flex flex-col items-center text-center p-6 sm:px-5 sm:py-8 rounded-3xl bg-white border border-[#E8E2D9] shadow-xl">
                        <img src="{{ asset('assets/gopinath-alankar/assured-happiness.webp') }}" alt=""
                            class="w-24 h-24 sm:w-28 sm:h-28 object-contain rounded-full" loading="lazy">

                        <h2 class="mt-2 font-serif text-lg font-bold text-stone-900 leading-snug">Assured Happiness with Every Purchase.
                        </h2>
                        <p class="mt-2 text-sm text-stone-500 leading-relaxed">Creating More Golden Smiles</p>
                    </article>
                            </div>
        </section>
        
        <section class="max-w-6xl px-4 pb-20 mx-auto sm:px-6">
            <div class="p-8 sm:p-12 rounded-3xl bg-white border border-[#E8E2D9] shadow-sm">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                    <div class="p-4 border-r border-stone-100 last:border-none">
                        <div class="text-3xl sm:text-4xl font-bold font-display text-[#7A141A]">25+</div>
                        <div class="text-xs sm:text-sm font-serif font-semibold text-stone-800 mt-1">Years of Trust</div>
                        <div class="text-[11px] text-stone-400 font-sans">Since 2000</div>
                    </div>
                    <div class="p-4 md:border-r border-stone-100">
                        <div class="text-3xl sm:text-4xl font-bold font-display text-[#7A141A]">1 Cr+</div>
                        <div class="text-xs sm:text-sm font-serif font-semibold text-stone-800 mt-1">Golden Smiles</div>
                        <div class="text-[11px] text-stone-400 font-sans">Cherished Customers</div>
                    </div>
                    <div class="p-4 border-r border-stone-100">
                        <div class="text-3xl sm:text-4xl font-bold font-display text-[#7A141A]">12</div>
                        <div class="text-xs sm:text-sm font-serif font-semibold text-stone-800 mt-1">Grand Showrooms</div>
                        <div class="text-[11px] text-stone-400 font-sans">Odisha &amp; Kolkata</div>
                    </div>
                    <div class="p-4">
                        <div class="text-3xl sm:text-4xl font-bold font-display text-[#7A141A]">100%</div>
                        <div class="text-xs sm:text-sm font-serif font-semibold text-stone-800 mt-1">Hallmark Certified
                        </div>
                        <div class="text-[11px] text-stone-400 font-sans">HUID &amp; IGI Assurance</div>
                    </div>
                </div>
            </div>
        </section>

        
        <section class="max-w-6xl px-4 pb-20 sm:pb-24 mx-auto sm:px-6">
            <div class="p-8 sm:p-12 rounded-3xl navbar-ruby-bg text-white shadow-xl relative overflow-hidden">
                <div
                    class="absolute inset-0 pointer-events-none opacity-10 bg-[radial-gradient(#C5A459_1px,transparent_1px)] [background-size:16px_16px]">
                </div>
                <div class="absolute -top-24 -right-24 w-96 h-96 bg-[#C5A459]/10 rounded-full blur-3xl pointer-events-none">
                </div>

                <div class="relative z-10 max-w-3xl mx-auto text-center">
                    <div>
                        <span
                            class="inline-flex items-center gap-2 px-3 py-1 mb-3 text-xs font-semibold tracking-widest uppercase rounded-full text-amber-200/90 bg-amber-950/50 border border-amber-400/30 font-serif">
                            Experience The Difference
                        </span>
                        <h3
                            class="text-2xl sm:text-3xl md:text-4xl font-display font-medium text-white tracking-tight leading-tight">
                            Experience the 5-Star Promise at Your Nearest Showroom
                        </h3>
                        <p class="text-xs sm:text-sm text-stone-200/90 mt-3 font-sans leading-relaxed">
                            Step into any of our 12 grand destinations across Odisha and Kolkata to test your gold on live
                            Carat Analysers, explore certified bridal masterpieces, and enjoy lifetime free maintenance.
                        </p>
                    </div>

                    <div class="mt-7 flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-3">
                        <a href="{{ route('gopinath-alankar.store-locator') }}"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-gradient-to-r from-[#C5A459] to-[#B08D3E] text-white text-xs font-semibold uppercase tracking-wider hover:opacity-95 shadow-md hover:shadow-lg transition-all">
                            <i class="flex fi fi-rr-marker text-xs"></i>
                            <span>Find Nearest Showroom</span>
                        </a>

                        <a href="{{ route('gopinath-alankar.contact') }}"
                            target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-white/10 hover:bg-white/20 text-white text-xs font-semibold uppercase tracking-wider border border-white/30 transition-all">
                            <i class="flex fi fi-brands-whatsapp text-sm text-emerald-400"></i>
                            <span>WhatsApp Concierge</span>
                        </a>

                    </div>
                </div>
            </div>
        </section>

    </div>
        </main>
@endsection
