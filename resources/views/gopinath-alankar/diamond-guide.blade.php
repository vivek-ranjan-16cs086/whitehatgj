@extends('gopinath-alankar.layout')

@section('title')Diamond Jewellery &amp; Education Guide | Gopinath Alankar - The 4Cs &amp; Certified Purity@endsection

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
                    <li
                        class="inline-flex items-center after:content-['/'] after:mx-2 after:font-light after:text-stone-300">
                        <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond']) }}"
                            class="transition-colors duration-300 hover:text-[#7A141A]">
                            Diamond Jewellery
                        </a>
                    </li>
                    <li class="inline-flex items-center">
                        <span class="font-medium text-stone-900">
                            Diamond Education Guide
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
                    Diamond Mastery &bull; Pure &bull; Proven &bull; Precious
                </span>

                <h1
                    class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-display font-medium text-white tracking-tight leading-tight">
                    The Connoisseur’s Guide to <span class="italic text-amber-300 font-serif">Certified Diamonds</span>
                </h1>

                <p
                    class="max-w-3xl mx-auto mt-4 text-sm sm:text-base md:text-lg text-stone-200/90 font-sans leading-relaxed">
                    Every diamond tells an eternal story of love, brilliance, and trust. Explore the science behind the 4Cs,
                    discover our world-class gemological laboratory certifications, and choose your perfect diamond with
                    complete clarity and confidence.
                </p>

                <div class="flex items-center justify-center gap-3 mt-6">
                    <span class="h-px w-12 bg-gradient-to-r from-transparent to-[#C5A459]"></span>
                    <i class="flex fi fi-rr-gem text-xs text-[#C5A459]"></i>
                    <span class="text-[#C5A459] text-xs tracking-widest uppercase font-serif font-semibold">100% Natural
                        &bull; IGI &amp; SGL Certified &bull; 100% Buyback Value</span>
                    <i class="flex fi fi-rr-gem text-xs text-[#C5A459]"></i>
                    <span class="h-px w-12 bg-gradient-to-l from-transparent to-[#C5A459]"></span>
                </div>
            </div>
        </section>

        
        <section class="relative z-10 -mt-8 sm:-mt-10 max-w-6xl px-4 mx-auto sm:px-6">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 sm:gap-5">

                
                <div
                    class="p-6 bg-white rounded-2xl shadow-xl shadow-stone-900/5 border border-[#E8E2D9] hover:border-[#C5A459] transition-all group flex flex-col justify-between">
                    <div>
                        <div
                            class="w-12 h-12 rounded-xl bg-amber-50 border border-[#C5A459]/40 flex items-center justify-center text-[#7A141A] mb-4 group-hover:scale-105 transition-transform shadow-2xs">
                            <i class="flex fi fi-rr-gem text-xl"></i>
                        </div>
                        <span
                            class="text-[11px] font-serif uppercase tracking-widest text-[#C5A459] font-bold block mb-1">Authenticity
                            Guaranteed</span>
                        <h3
                            class="text-base sm:text-lg font-serif font-bold text-stone-900 group-hover:text-[#7A141A] transition-colors">
                            100% Naturally Mined
                        </h3>
                        <p class="text-xs sm:text-sm text-stone-600 mt-2 leading-relaxed">
                            Every diamond is verified by Diamond Sure and IDT machines to confirm authentic natural origin
                            with zero synthetic or lab-grown CVD mixing.
                        </p>
                    </div>
                </div>

                
                <div
                    class="p-6 bg-white rounded-2xl shadow-xl shadow-stone-900/5 border border-[#E8E2D9] hover:border-[#C5A459] transition-all group flex flex-col justify-between">
                    <div>
                        <div
                            class="w-12 h-12 rounded-xl bg-amber-50 border border-[#C5A459]/40 flex items-center justify-center text-[#7A141A] mb-4 group-hover:scale-105 transition-transform shadow-2xs">
                            <i class="flex fi fi-rr-diploma text-xl"></i>
                        </div>
                        <span
                            class="text-[11px] font-serif uppercase tracking-widest text-[#C5A459] font-bold block mb-1">Global
                            Standards</span>
                        <h3
                            class="text-base sm:text-lg font-serif font-bold text-stone-900 group-hover:text-[#7A141A] transition-colors">
                            IGI &amp; SGL Certified
                        </h3>
                        <p class="text-xs sm:text-sm text-stone-600 mt-2 leading-relaxed">
                            Accompanied by internationally recognized certificates documenting the 4Cs and laser
                            inscriptions confirming your stone’s individual pedigree.
                        </p>
                    </div>
                </div>

                
                <div
                    class="p-6 bg-white rounded-2xl shadow-xl shadow-stone-900/5 border border-[#E8E2D9] hover:border-[#C5A459] transition-all group flex flex-col justify-between">
                    <div>
                        <div
                            class="w-12 h-12 rounded-xl bg-amber-50 border border-[#C5A459]/40 flex items-center justify-center text-[#7A141A] mb-4 group-hover:scale-105 transition-transform shadow-2xs">
                            <i class="flex fi fi-rr-refresh text-xl"></i>
                        </div>
                        <span
                            class="text-[11px] font-serif uppercase tracking-widest text-[#C5A459] font-bold block mb-1">Financial
                            Security</span>
                        <h3
                            class="text-base sm:text-lg font-serif font-bold text-stone-900 group-hover:text-[#7A141A] transition-colors">
                            100% Exchange Value
                        </h3>
                        <p class="text-xs sm:text-sm text-stone-600 mt-2 leading-relaxed">
                            Enjoy transparent upgrade and buyback policies anchored to prevailing live diamond market
                            values. Your sparkle always retains its worth.
                        </p>
                    </div>
                </div>

                
                <div
                    class="p-6 bg-white rounded-2xl shadow-xl shadow-stone-900/5 border border-[#E8E2D9] hover:border-[#C5A459] transition-all group flex flex-col justify-between">
                    <div>
                        <div
                            class="w-12 h-12 rounded-xl bg-amber-50 border border-[#C5A459]/40 flex items-center justify-center text-[#7A141A] mb-4 group-hover:scale-105 transition-transform shadow-2xs">
                            <i class="flex fi fi-rr-sparkles text-xl"></i>
                        </div>
                        <span
                            class="text-[11px] font-serif uppercase tracking-widest text-[#C5A459] font-bold block mb-1">Artisan
                            Mastery</span>
                        <h3
                            class="text-base sm:text-lg font-serif font-bold text-stone-900 group-hover:text-[#7A141A] transition-colors">
                            Luxury Within Reach
                        </h3>
                        <p class="text-xs sm:text-sm text-stone-600 mt-2 leading-relaxed">
                            From dainty daily-wear solitaires to royal bespoke bridal sets, our fine jewellery delivers
                            exceptional diamond brilliance at honest, direct prices.
                        </p>
                    </div>
                </div>

            </div>
        </section>

        
        <section class="max-w-6xl px-4 py-16 sm:py-24 mx-auto sm:px-6">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-serif uppercase tracking-widest text-[#C5A459] font-bold">
                    Diamond Education
                </span>
                <h2 class="text-3xl sm:text-4xl font-display font-medium text-stone-900 mt-1">
                    Mastering the 4Cs of Diamond
                </h2>
                <div class="w-16 h-0.5 bg-[#C5A459] mx-auto mt-3 mb-4"></div>
                <p class="text-sm sm:text-base text-stone-600 leading-relaxed">
                    Every diamond’s rarity and beauty is universally measured by the four fundamental pillars established by
                    international gemology: <strong class="text-stone-900 font-semibold">Cut, Color, Clarity, and Carat
                        Weight</strong>.
                </p>
            </div>

            
            <div class="bg-white rounded-3xl border border-[#E8E2D9] shadow-sm p-6 sm:p-10 mb-12">

                
                <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-3 pb-8 mb-8 border-b border-stone-100"
                    role="tablist">
                    <button type="button" data-c="cut"
                        class="c-tab-btn active px-5 py-3 rounded-xl font-serif text-xs sm:text-sm font-semibold tracking-wider transition-all border flex items-center gap-2 cursor-pointer bg-[#7A141A] text-white border-[#7A141A] shadow-xs">
                        <i class="flex fi fi-rr-diamond text-xs"></i>
                        <span>1. Cut (Brilliance)</span>
                    </button>
                    <button type="button" data-c="color"
                        class="c-tab-btn px-5 py-3 rounded-xl font-serif text-xs sm:text-sm font-semibold tracking-wider transition-all border flex items-center gap-2 cursor-pointer bg-[#FAF7F2] text-stone-700 border-stone-200 hover:border-[#C5A459] hover:text-[#7A141A]">
                        <i class="flex fi fi-rr-palette text-xs"></i>
                        <span>2. Color (Purity)</span>
                    </button>
                    <button type="button" data-c="clarity"
                        class="c-tab-btn px-5 py-3 rounded-xl font-serif text-xs sm:text-sm font-semibold tracking-wider transition-all border flex items-center gap-2 cursor-pointer bg-[#FAF7F2] text-stone-700 border-stone-200 hover:border-[#C5A459] hover:text-[#7A141A]">
                        <i class="flex fi fi-rr-eye text-xs"></i>
                        <span>3. Clarity (Perfection)</span>
                    </button>
                    <button type="button" data-c="carat"
                        class="c-tab-btn px-5 py-3 rounded-xl font-serif text-xs sm:text-sm font-semibold tracking-wider transition-all border flex items-center gap-2 cursor-pointer bg-[#FAF7F2] text-stone-700 border-stone-200 hover:border-[#C5A459] hover:text-[#7A141A]">
                        <i class="flex fi fi-rr-scale text-xs"></i>
                        <span>4. Carat (Weight)</span>
                    </button>
                </div>

                
                <div id="c-panel-cut" class="c-panel">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-7 space-y-4">
                            <span
                                class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-[#7A141A] border border-[#C5A459]/40">
                                The Master of Sparkle
                            </span>
                            <h3 class="text-2xl sm:text-3xl font-serif font-bold text-stone-900">
                                Cut: Unleashing Maximum Fire &amp; Brilliance
                            </h3>
                            <p class="text-sm sm:text-base text-stone-600 leading-relaxed">
                                Cut refers not simply to a diamond's silhouette, but to the precision of its angles,
                                symmetry, and polish. Of all the 4Cs, <strong class="text-stone-900">cut is the only
                                    parameter dictated by human artistry</strong> rather than nature.
                            </p>
                            <p class="text-sm sm:text-base text-stone-600 leading-relaxed">
                                When cut to ideal mathematical proportions, light enters through the crown, bounces across
                                internal pavilion facets, and exits through the table in a dazzling cascade of white light
                                (brilliance) and rainbow flashes (fire).
                            </p>
                            <div
                                class="p-4 rounded-xl bg-[#FAF7F2] border border-[#E8E2D9] text-xs sm:text-sm text-stone-700">
                                <strong class="text-[#7A141A] font-serif block mb-1">What to look for:</strong>
                                We hand-select diamonds with Excellent to Very Good cut grades with optimal light return,
                                ensuring your ring flashes brightly even in subtle ambient lighting.
                            </div>
                        </div>
                        <div class="lg:col-span-5">
                            <div
                                class="rounded-2xl overflow-hidden border border-[#E8E2D9] shadow-md bg-stone-50 aspect-square flex items-center justify-center p-6">
                                <img loading="lazy" src="{{ asset('assets/gopinath-alankar/diamond-guide.webp') }}"
                                    alt="4Cs Diamond Cut Illustration" class="max-h-full object-contain">
                            </div>
                        </div>
                    </div>
                </div>

                
                <div id="c-panel-color" class="c-panel hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-7 space-y-4">
                            <span
                                class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-[#7A141A] border border-[#C5A459]/40">
                                Purity of Tone
                            </span>
                            <h3 class="text-2xl sm:text-3xl font-serif font-bold text-stone-900">
                                Color: The Spectrum of Radiant Whiteness
                            </h3>
                            <p class="text-sm sm:text-base text-stone-600 leading-relaxed">
                                In white diamonds, perfection is the absence of color. The universally accepted GIA scale
                                grades diamonds alphabetically from <strong class="text-stone-900">D (completely colorless
                                    icy white)</strong> down to <strong class="text-stone-900">Z (noticeable yellow or
                                    brown tint)</strong>.
                            </p>

                            
                            <div class="space-y-2 pt-2">
                                <div class="grid grid-cols-4 gap-2 text-center text-xs font-serif font-semibold">
                                    <div class="p-2.5 rounded-lg bg-stone-100 border border-stone-200">
                                        <div class="text-[#7A141A] font-bold">D – F</div>
                                        <div class="text-[10px] text-stone-500 font-sans mt-0.5">Colorless</div>
                                    </div>
                                    <div class="p-2.5 rounded-lg bg-amber-50 border border-[#C5A459] shadow-xs">
                                        <div class="text-[#7A141A] font-bold">G – H</div>
                                        <div class="text-[10px] text-stone-700 font-sans mt-0.5">Near Colorless ★</div>
                                    </div>
                                    <div class="p-2.5 rounded-lg bg-stone-100 border border-stone-200">
                                        <div class="text-stone-700">I – J</div>
                                        <div class="text-[10px] text-stone-500 font-sans mt-0.5">Faint Tint</div>
                                    </div>
                                    <div class="p-2.5 rounded-lg bg-stone-100 border border-stone-200">
                                        <div class="text-stone-700">K – Z</div>
                                        <div class="text-[10px] text-stone-500 font-sans mt-0.5">Light Tint</div>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="p-4 rounded-xl bg-[#FAF7F2] border border-[#E8E2D9] text-xs sm:text-sm text-stone-700">
                                <strong class="text-[#7A141A] font-serif block mb-1">What to look for:</strong>
                                Consider comparing stones in <strong class="text-stone-900">G–H or
                                    higher grades</strong>, ensuring immaculate icy whiteness against both yellow and white
                                gold mountings.
                            </div>
                        </div>
                        <div class="lg:col-span-5">
                            <div
                                class="rounded-2xl overflow-hidden border border-[#E8E2D9] shadow-md bg-stone-50 aspect-square flex items-center justify-center p-6">
                                <img loading="lazy" src="{{ asset('assets/gopinath-alankar/diamond-cl.webp') }}"
                                    alt="Diamond Color & Clarity Spectrum" class="max-h-full object-contain">
                            </div>
                        </div>
                    </div>
                </div>

                
                <div id="c-panel-clarity" class="c-panel hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-7 space-y-4">
                            <span
                                class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-[#7A141A] border border-[#C5A459]/40">
                                Inner Perfection
                            </span>
                            <h3 class="text-2xl sm:text-3xl font-serif font-bold text-stone-900">
                                Clarity: Nature’s Unique Fingerprint
                            </h3>
                            <p class="text-sm sm:text-base text-stone-600 leading-relaxed">
                                Formed deep within the Earth under immense heat and pressure over billions of years, almost
                                all diamonds bear microscopic internal characteristics called inclusions or surface
                                blemishes.
                            </p>

                            
                            <div
                                class="grid grid-cols-3 sm:grid-cols-5 gap-2 text-center text-xs font-serif font-semibold pt-1">
                                <div class="p-2 rounded-lg bg-stone-100 border border-stone-200">
                                    <div class="font-bold text-stone-900">FL / IF</div>
                                    <div class="text-[9px] text-stone-500 font-sans">Flawless</div>
                                </div>
                                <div class="p-2 rounded-lg bg-amber-50 border border-[#C5A459]/40">
                                    <div class="font-bold text-[#7A141A]">VVS1-2</div>
                                    <div class="text-[9px] text-stone-600 font-sans">Very Very Slight</div>
                                </div>
                                <div class="p-2 rounded-lg bg-amber-50 border border-[#C5A459] shadow-xs">
                                    <div class="font-bold text-[#7A141A]">VS1-2 ★</div>
                                    <div class="text-[9px] text-stone-700 font-sans">Very Slight</div>
                                </div>
                                <div class="p-2 rounded-lg bg-stone-100 border border-stone-200">
                                    <div class="font-bold text-stone-900">SI1-2</div>
                                    <div class="text-[9px] text-stone-500 font-sans">Slight Inclusion</div>
                                </div>
                                <div class="p-2 rounded-lg bg-stone-100 border border-stone-200">
                                    <div class="font-bold text-stone-500">I1-3</div>
                                    <div class="text-[9px] text-stone-400 font-sans">Included</div>
                                </div>
                            </div>

                            <div
                                class="p-4 rounded-xl bg-[#FAF7F2] border border-[#E8E2D9] text-xs sm:text-sm text-stone-700">
                                <strong class="text-[#7A141A] font-serif block mb-1">What to look for:</strong>
                                We specialize in <strong class="text-stone-900">100% "Eye-Clean" VS to VVS
                                    diamonds</strong>, ensuring that zero inclusions are visible to the naked eye without a
                                10x gemological microscope.
                            </div>
                        </div>
                        <div class="lg:col-span-5">
                            <div
                                class="rounded-2xl overflow-hidden border border-[#E8E2D9] shadow-md bg-stone-50 aspect-square flex items-center justify-center p-6">
                                <img loading="lazy" src="{{ asset('assets/gopinath-alankar/diamond-cl.webp') }}"
                                    alt="Diamond Clarity Scale" class="max-h-full object-contain">
                            </div>
                        </div>
                    </div>
                </div>

                
                <div id="c-panel-carat" class="c-panel hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-7 space-y-4">
                            <span
                                class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-[#7A141A] border border-[#C5A459]/40">
                                Weight &amp; Magnitude
                            </span>
                            <h3 class="text-2xl sm:text-3xl font-serif font-bold text-stone-900">
                                Carat: Precision Weight and Optimal Proportions
                            </h3>
                            <p class="text-sm sm:text-base text-stone-600 leading-relaxed">
                                Carat is the metric unit used to measure a diamond's physical weight (1 carat = 200
                                milligrams or 100 points). Because large diamonds are exponentially rarer in nature, value
                                scales non-linearly with carat weight.
                            </p>
                            <p class="text-sm sm:text-base text-stone-600 leading-relaxed">
                                However, carat weight alone does not dictate how large a diamond appears. A masterfully cut
                                0.90-carat solitaire with ideal depth and spread will often look larger and emit
                                significantly greater fire than a poorly cut 1.00-carat stone.
                            </p>
                            <div
                                class="p-4 rounded-xl bg-[#FAF7F2] border border-[#E8E2D9] text-xs sm:text-sm text-stone-700">
                                <strong class="text-[#7A141A] font-serif block mb-1">What to look for:</strong>
                                We calculate the perfect harmony between carat weight and face-up diameter so that every
                                cent you invest maximizes visual grandeur and scintillant sparkle.
                            </div>
                        </div>
                        <div class="lg:col-span-5">
                            <div
                                class="rounded-2xl overflow-hidden border border-[#E8E2D9] shadow-md bg-stone-50 aspect-square flex items-center justify-center p-6">
                                <img loading="lazy" src="{{ asset('assets/gopinath-alankar/diamond-guide.webp') }}"
                                    alt="Diamond Carat Size Guide" class="max-h-full object-contain">
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            
            <div class="bg-white rounded-3xl border border-[#E8E2D9] shadow-sm overflow-hidden">
                <div class="p-6 sm:p-8 border-b border-stone-200">
                    <h3 class="text-xl sm:text-2xl font-serif font-bold text-stone-900">
                        At a Glance: The 4Cs Diamond Standards
                    </h3>
                    <p class="text-xs sm:text-sm text-stone-500 mt-1">
                        How Gopinath Alankar curates superior diamond quality for valued customers.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-xs sm:text-sm">
                        <thead
                            class="bg-[#FAF7F2] border-b border-stone-200 font-serif uppercase tracking-wider text-stone-700">
                            <tr>
                                <th class="px-6 py-4 font-bold">Parameter</th>
                                <th class="px-6 py-4 font-bold">What It Defines</th>
                                <th class="px-6 py-4 font-bold">Industry Average</th>
                                <th class="px-6 py-4 font-bold text-[#7A141A]">Jewellery Guide</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 text-stone-600 font-sans">
                            <tr class="hover:bg-amber-50/30 transition-colors">
                                <td class="px-6 py-4 font-serif font-bold text-stone-900 whitespace-nowrap">Cut</td>
                                <td class="px-6 py-4">Symmetry, fire, scintillation, and light return</td>
                                <td class="px-6 py-4">Good to Fair</td>
                                <td class="px-6 py-4 font-semibold text-[#7A141A] whitespace-nowrap">Excellent to Ideal
                                </td>
                            </tr>
                            <tr class="hover:bg-amber-50/30 transition-colors">
                                <td class="px-6 py-4 font-serif font-bold text-stone-900 whitespace-nowrap">Color</td>
                                <td class="px-6 py-4">Absence of yellow or brownish body tint</td>
                                <td class="px-6 py-4">I – J or lower</td>
                                <td class="px-6 py-4 font-semibold text-[#7A141A] whitespace-nowrap">D – H (Colorless &amp;
                                    Near Colorless)</td>
                            </tr>
                            <tr class="hover:bg-amber-50/30 transition-colors">
                                <td class="px-6 py-4 font-serif font-bold text-stone-900 whitespace-nowrap">Clarity</td>
                                <td class="px-6 py-4">Freedom from internal blemishes and inclusions</td>
                                <td class="px-6 py-4">SI2 – I1</td>
                                <td class="px-6 py-4 font-semibold text-[#7A141A] whitespace-nowrap">Eye-Clean VS to VVS
                                </td>
                            </tr>
                            <tr class="hover:bg-amber-50/30 transition-colors">
                                <td class="px-6 py-4 font-serif font-bold text-stone-900 whitespace-nowrap">Carat</td>
                                <td class="px-6 py-4">Weight balanced with ideal crown proportions</td>
                                <td class="px-6 py-4">Variable depth</td>
                                <td class="px-6 py-4 font-semibold text-[#7A141A] whitespace-nowrap">Optimal spread with
                                    verified carat weight</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </section>

        
        <section class="max-w-6xl px-4 pb-20 mx-auto sm:px-6">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="text-xs font-serif uppercase tracking-widest text-[#C5A459] font-bold">
                    Silhouettes &amp; Cuts
                </span>
                <h2 class="text-2xl sm:text-3xl font-display font-medium text-stone-900 mt-1">
                    Explore Popular Diamond Shapes
                </h2>
                <div class="w-16 h-0.5 bg-[#C5A459] mx-auto mt-2 mb-3"></div>
                <p class="text-xs sm:text-sm text-stone-600">
                    From timeless brilliant rounds to royal emerald step cuts, each shape radiates a distinctive aura.
                </p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">

                
                <div
                    class="p-4 sm:p-5 bg-white rounded-2xl border border-[#E8E2D9] hover:border-[#C5A459] shadow-2xs hover:shadow-md transition-all text-center group">
                    <div
                        class="w-12 h-12 mx-auto rounded-full bg-amber-50 border border-[#C5A459]/30 flex items-center justify-center text-[#7A141A] mb-3 group-hover:scale-110 transition-transform">
                        <i class="flex fi fi-rr-circle text-lg"></i>
                    </div>
                    <h4 class="font-serif font-bold text-stone-900 text-sm group-hover:text-[#7A141A] transition-colors">
                        Round Brilliant</h4>
                    <p class="text-[11px] text-stone-500 mt-1 leading-snug">58 facets for maximum light reflection &amp;
                        sparkle.</p>
                </div>

                
                <div
                    class="p-4 sm:p-5 bg-white rounded-2xl border border-[#E8E2D9] hover:border-[#C5A459] shadow-2xs hover:shadow-md transition-all text-center group">
                    <div
                        class="w-12 h-12 mx-auto rounded-full bg-amber-50 border border-[#C5A459]/30 flex items-center justify-center text-[#7A141A] mb-3 group-hover:scale-110 transition-transform">
                        <i class="flex fi fi-rr-square text-lg"></i>
                    </div>
                    <h4 class="font-serif font-bold text-stone-900 text-sm group-hover:text-[#7A141A] transition-colors">
                        Princess</h4>
                    <p class="text-[11px] text-stone-500 mt-1 leading-snug">Sharp geometric square with intense
                        contemporary fire.</p>
                </div>

                
                <div
                    class="p-4 sm:p-5 bg-white rounded-2xl border border-[#E8E2D9] hover:border-[#C5A459] shadow-2xs hover:shadow-md transition-all text-center group">
                    <div
                        class="w-12 h-12 mx-auto rounded-full bg-amber-50 border border-[#C5A459]/30 flex items-center justify-center text-[#7A141A] mb-3 group-hover:scale-110 transition-transform">
                        <i class="flex fi fi-rr-rectangle-vertical text-lg"></i>
                    </div>
                    <h4 class="font-serif font-bold text-stone-900 text-sm group-hover:text-[#7A141A] transition-colors">
                        Emerald</h4>
                    <p class="text-[11px] text-stone-500 mt-1 leading-snug">Sophisticated hall-of-mirrors step cut effect.
                    </p>
                </div>

                
                <div
                    class="p-4 sm:p-5 bg-white rounded-2xl border border-[#E8E2D9] hover:border-[#C5A459] shadow-2xs hover:shadow-md transition-all text-center group">
                    <div
                        class="w-12 h-12 mx-auto rounded-full bg-amber-50 border border-[#C5A459]/30 flex items-center justify-center text-[#7A141A] mb-3 group-hover:scale-110 transition-transform">
                        <i class="flex fi fi-rr-oval text-lg"></i>
                    </div>
                    <h4 class="font-serif font-bold text-stone-900 text-sm group-hover:text-[#7A141A] transition-colors">
                        Oval</h4>
                    <p class="text-[11px] text-stone-500 mt-1 leading-snug">Elongates the finger with round-brilliant fire.
                    </p>
                </div>

                
                <div
                    class="p-4 sm:p-5 bg-white rounded-2xl border border-[#E8E2D9] hover:border-[#C5A459] shadow-2xs hover:shadow-md transition-all text-center group">
                    <div
                        class="w-12 h-12 mx-auto rounded-full bg-amber-50 border border-[#C5A459]/30 flex items-center justify-center text-[#7A141A] mb-3 group-hover:scale-110 transition-transform">
                        <i class="flex fi fi-rr-water text-lg"></i>
                    </div>
                    <h4 class="font-serif font-bold text-stone-900 text-sm group-hover:text-[#7A141A] transition-colors">
                        Pear Teardrop</h4>
                    <p class="text-[11px] text-stone-500 mt-1 leading-snug">Graceful teardrop shape favored for regal
                        pendants.</p>
                </div>

                
                <div
                    class="p-4 sm:p-5 bg-white rounded-2xl border border-[#E8E2D9] hover:border-[#C5A459] shadow-2xs hover:shadow-md transition-all text-center group">
                    <div
                        class="w-12 h-12 mx-auto rounded-full bg-amber-50 border border-[#C5A459]/30 flex items-center justify-center text-[#7A141A] mb-3 group-hover:scale-110 transition-transform">
                        <i class="flex fi fi-rr-shield text-lg"></i>
                    </div>
                    <h4 class="font-serif font-bold text-stone-900 text-sm group-hover:text-[#7A141A] transition-colors">
                        Cushion</h4>
                    <p class="text-[11px] text-stone-500 mt-1 leading-snug">Pillow-soft rounded corners with vintage
                        romantic charm.</p>
                </div>

            </div>
        </section>

        
        <section class="max-w-6xl px-4 pb-20 mx-auto sm:px-6">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-serif uppercase tracking-widest text-[#C5A459] font-bold">
                    Signature Creations
                </span>
                <h2 class="text-3xl sm:text-4xl font-display font-medium text-stone-900 mt-1">
                    Explore Our Diamond Collections
                </h2>
                <div class="w-16 h-0.5 bg-[#C5A459] mx-auto mt-3 mb-4"></div>
                <p class="text-sm sm:text-base text-stone-600">
                    From everyday solitaires to majestic wedding sets, discover fine certified diamond jewellery crafted in
                    hallmarked 18KT gold.
                </p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">

                
                <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-rings']) }}"
                    class="group p-4 bg-white rounded-2xl border border-[#E8E2D9] hover:border-[#C5A459] shadow-xs hover:shadow-lg transition-all flex flex-col justify-between overflow-hidden">
                    <div
                        class="overflow-hidden rounded-xl aspect-square bg-[#FAF7F2] p-4 flex items-center justify-center">
                        <img loading="lazy" src="{{ asset('assets/gopinath-alankar/d-ring-catg.webp') }}"
                            alt="Diamond Rings Collection"
                            class="max-h-full object-contain group-hover:scale-108 transition-transform duration-500">
                    </div>
                    <div class="pt-4 text-center">
                        <h4
                            class="font-serif font-bold text-stone-900 text-sm sm:text-base group-hover:text-[#7A141A] transition-colors">
                            Diamond Rings
                        </h4>
                        <span
                            class="text-xs text-[#C5A459] font-serif font-semibold mt-1 inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                            <span>Explore Collection</span>
                            <span>&rarr;</span>
                        </span>
                    </div>
                </a>

                
                <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-necklace']) }}"
                    class="group p-4 bg-white rounded-2xl border border-[#E8E2D9] hover:border-[#C5A459] shadow-xs hover:shadow-lg transition-all flex flex-col justify-between overflow-hidden">
                    <div
                        class="overflow-hidden rounded-xl aspect-square bg-[#FAF7F2] p-4 flex items-center justify-center">
                        <img loading="lazy" src="{{ asset('assets/gopinath-alankar/d-necklace-catg.webp') }}"
                            alt="Diamond Necklaces Collection"
                            class="max-h-full object-contain group-hover:scale-108 transition-transform duration-500">
                    </div>
                    <div class="pt-4 text-center">
                        <h4
                            class="font-serif font-bold text-stone-900 text-sm sm:text-base group-hover:text-[#7A141A] transition-colors">
                            Diamond Necklaces
                        </h4>
                        <span
                            class="text-xs text-[#C5A459] font-serif font-semibold mt-1 inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                            <span>Explore Collection</span>
                            <span>&rarr;</span>
                        </span>
                    </div>
                </a>

                
                <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-earrings']) }}"
                    class="group p-4 bg-white rounded-2xl border border-[#E8E2D9] hover:border-[#C5A459] shadow-xs hover:shadow-lg transition-all flex flex-col justify-between overflow-hidden">
                    <div
                        class="overflow-hidden rounded-xl aspect-square bg-[#FAF7F2] p-4 flex items-center justify-center">
                        <img loading="lazy" src="{{ asset('assets/gopinath-alankar/d-earing-catg.webp') }}"
                            alt="Diamond Earrings Collection"
                            class="max-h-full object-contain group-hover:scale-108 transition-transform duration-500">
                    </div>
                    <div class="pt-4 text-center">
                        <h4
                            class="font-serif font-bold text-stone-900 text-sm sm:text-base group-hover:text-[#7A141A] transition-colors">
                            Diamond Earrings
                        </h4>
                        <span
                            class="text-xs text-[#C5A459] font-serif font-semibold mt-1 inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                            <span>Explore Collection</span>
                            <span>&rarr;</span>
                        </span>
                    </div>
                </a>

                
                <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-bangles']) }}"
                    class="group p-4 bg-white rounded-2xl border border-[#E8E2D9] hover:border-[#C5A459] shadow-xs hover:shadow-lg transition-all flex flex-col justify-between overflow-hidden">
                    <div
                        class="overflow-hidden rounded-xl aspect-square bg-[#FAF7F2] p-4 flex items-center justify-center">
                        <img loading="lazy" src="{{ asset('assets/gopinath-alankar/d-bangle-catg.webp') }}"
                            alt="Diamond Bangles Collection"
                            class="max-h-full object-contain group-hover:scale-108 transition-transform duration-500">
                    </div>
                    <div class="pt-4 text-center">
                        <h4
                            class="font-serif font-bold text-stone-900 text-sm sm:text-base group-hover:text-[#7A141A] transition-colors">
                            Diamond Bangles
                        </h4>
                        <span
                            class="text-xs text-[#C5A459] font-serif font-semibold mt-1 inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                            <span>Explore Collection</span>
                            <span>&rarr;</span>
                        </span>
                    </div>
                </a>

                
                <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-bracelet']) }}"
                    class="group p-4 bg-white rounded-2xl border border-[#E8E2D9] hover:border-[#C5A459] shadow-xs hover:shadow-lg transition-all flex flex-col justify-between overflow-hidden">
                    <div
                        class="overflow-hidden rounded-xl aspect-square bg-[#FAF7F2] p-4 flex items-center justify-center">
                        <img loading="lazy" src="{{ asset('assets/gopinath-alankar/d-bracelet-catg.webp') }}"
                            alt="Diamond Bracelets Collection"
                            class="max-h-full object-contain group-hover:scale-108 transition-transform duration-500">
                    </div>
                    <div class="pt-4 text-center">
                        <h4
                            class="font-serif font-bold text-stone-900 text-sm sm:text-base group-hover:text-[#7A141A] transition-colors">
                            Diamond Bracelets
                        </h4>
                        <span
                            class="text-xs text-[#C5A459] font-serif font-semibold mt-1 inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                            <span>Explore Collection</span>
                            <span>&rarr;</span>
                        </span>
                    </div>
                </a>

                
                <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-pendent']) }}"
                    class="group p-4 bg-white rounded-2xl border border-[#E8E2D9] hover:border-[#C5A459] shadow-xs hover:shadow-lg transition-all flex flex-col justify-between overflow-hidden">
                    <div
                        class="overflow-hidden rounded-xl aspect-square bg-[#FAF7F2] p-4 flex items-center justify-center">
                        <img loading="lazy" src="{{ asset('assets/gopinath-alankar/d-pendent-catg.webp') }}"
                            alt="Diamond Pendants Collection"
                            class="max-h-full object-contain group-hover:scale-108 transition-transform duration-500">
                    </div>
                    <div class="pt-4 text-center">
                        <h4
                            class="font-serif font-bold text-stone-900 text-sm sm:text-base group-hover:text-[#7A141A] transition-colors">
                            Diamond Pendants
                        </h4>
                        <span
                            class="text-xs text-[#C5A459] font-serif font-semibold mt-1 inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                            <span>Explore Collection</span>
                            <span>&rarr;</span>
                        </span>
                    </div>
                </a>

                
                <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-mangalsutra']) }}"
                    class="group p-4 bg-white rounded-2xl border border-[#E8E2D9] hover:border-[#C5A459] shadow-xs hover:shadow-lg transition-all flex flex-col justify-between overflow-hidden">
                    <div
                        class="overflow-hidden rounded-xl aspect-square bg-[#FAF7F2] p-4 flex items-center justify-center">
                        <img loading="lazy"
                            src="{{ asset('assets/gopinath-alankar/d-mangalsutra-catg.webp') }}"
                            alt="Diamond Mangalsutra Collection"
                            class="max-h-full object-contain group-hover:scale-108 transition-transform duration-500">
                    </div>
                    <div class="pt-4 text-center">
                        <h4
                            class="font-serif font-bold text-stone-900 text-sm sm:text-base group-hover:text-[#7A141A] transition-colors">
                            Diamond Mangalsutra
                        </h4>
                        <span
                            class="text-xs text-[#C5A459] font-serif font-semibold mt-1 inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                            <span>Explore Collection</span>
                            <span>&rarr;</span>
                        </span>
                    </div>
                </a>

                
                <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-nosepin']) }}"
                    class="group p-4 bg-white rounded-2xl border border-[#E8E2D9] hover:border-[#C5A459] shadow-xs hover:shadow-lg transition-all flex flex-col justify-between overflow-hidden">
                    <div
                        class="overflow-hidden rounded-xl aspect-square bg-[#FAF7F2] p-4 flex items-center justify-center">
                        <img loading="lazy" src="{{ asset('assets/gopinath-alankar/d-nosepin-catg.webp') }}"
                            alt="Diamond Nose Pins Collection"
                            class="max-h-full object-contain group-hover:scale-108 transition-transform duration-500">
                    </div>
                    <div class="pt-4 text-center">
                        <h4
                            class="font-serif font-bold text-stone-900 text-sm sm:text-base group-hover:text-[#7A141A] transition-colors">
                            Diamond Nose Pins
                        </h4>
                        <span
                            class="text-xs text-[#C5A459] font-serif font-semibold mt-1 inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                            <span>Explore Collection</span>
                            <span>&rarr;</span>
                        </span>
                    </div>
                </a>

            </div>
        </section>

        
        <section class="max-w-6xl px-4 pb-20 mx-auto sm:px-6">
            <div class="text-center max-w-xl mx-auto mb-10">
                <span class="text-xs font-serif uppercase tracking-widest text-[#C5A459] font-bold">
                    Buying with Confidence
                </span>
                <h3 class="text-2xl sm:text-3xl font-serif font-bold text-stone-900 mt-1">
                    Our Diamond Promises to You
                </h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="p-6 bg-white rounded-2xl border border-[#E8E2D9] shadow-xs flex flex-col justify-between">
                    <div>
                        <div
                            class="w-10 h-10 rounded-xl bg-amber-50 text-[#7A141A] flex items-center justify-center mb-3 border border-[#C5A459]/30">
                            <i class="flex fi fi-rr-badge-check text-base"></i>
                        </div>
                        <h4 class="font-serif font-bold text-stone-900 text-sm">Verified Authenticity</h4>
                        <p class="text-xs text-stone-500 mt-1.5 leading-relaxed">
                            Each diamond undergoes rigorous IDT and Diamond Sure testing for 100% natural diamond origin.
                        </p>
                    </div>
                </div>

                <div class="p-6 bg-white rounded-2xl border border-[#E8E2D9] shadow-xs flex flex-col justify-between">
                    <div>
                        <div
                            class="w-10 h-10 rounded-xl bg-amber-50 text-[#7A141A] flex items-center justify-center mb-3 border border-[#C5A459]/30">
                            <i class="flex fi fi-rr-diploma text-base"></i>
                        </div>
                        <h4 class="font-serif font-bold text-stone-900 text-sm">Certified Quality</h4>
                        <p class="text-xs text-stone-500 mt-1.5 leading-relaxed">
                            Backed by globally respected IGI and SGL certificates for unbiased international grading.
                        </p>
                    </div>
                </div>

                <div class="p-6 bg-white rounded-2xl border border-[#E8E2D9] shadow-xs flex flex-col justify-between">
                    <div>
                        <div
                            class="w-10 h-10 rounded-xl bg-amber-50 text-[#7A141A] flex items-center justify-center mb-3 border border-[#C5A459]/30">
                            <i class="flex fi fi-rr-money-bill-wave text-base"></i>
                        </div>
                        <h4 class="font-serif font-bold text-stone-900 text-sm">Transparent Value</h4>
                        <p class="text-xs text-stone-500 mt-1.5 leading-relaxed">
                            Guaranteed 100% buyback and exchange valuation based on prevailing live diamond tariffs.
                        </p>
                    </div>
                </div>

                <div class="p-6 bg-white rounded-2xl border border-[#E8E2D9] shadow-xs flex flex-col justify-between">
                    <div>
                        <div
                            class="w-10 h-10 rounded-xl bg-amber-50 text-[#7A141A] flex items-center justify-center mb-3 border border-[#C5A459]/30">
                            <i class="flex fi fi-rr-shield-check text-base"></i>
                        </div>
                        <h4 class="font-serif font-bold text-stone-900 text-sm">Lifetime Free Care</h4>
                        <p class="text-xs text-stone-500 mt-1.5 leading-relaxed">
                            Complimentary ultrasonic cleaning, prong inspections, and re-polishing across all 12 showrooms.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        
        <section class="max-w-6xl px-4 pb-20 sm:pb-24 mx-auto sm:px-6">
            <div class="p-8 sm:p-12 rounded-3xl navbar-ruby-bg text-white shadow-xl relative overflow-hidden">
                <div
                    class="absolute inset-0 pointer-events-none opacity-10 bg-[radial-gradient(#C5A459_1px,transparent_1px)] [background-size:16px_16px]">
                </div>
                <div
                    class="absolute -top-24 -right-24 w-96 h-96 bg-[#C5A459]/10 rounded-full blur-3xl pointer-events-none">
                </div>

                <div
                    class="flex flex-col lg:flex-row items-center justify-between gap-8 relative z-10 text-center lg:text-left">
                    <div class="max-w-2xl">
                        <span
                            class="inline-flex items-center gap-2 px-3 py-1 mb-3 text-xs font-semibold tracking-widest uppercase rounded-full text-amber-200/90 bg-amber-950/50 border border-amber-400/30 font-serif">
                            Atelier Privé &bull; Bespoke Diamonds
                        </span>
                        <h3 class="text-2xl sm:text-3xl md:text-4xl font-display font-medium text-white tracking-tight">
                            Design Your Dream Solitaire with Our Master Karigars
                        </h3>
                        <p class="text-xs sm:text-sm text-stone-200/90 mt-3 font-sans leading-relaxed">
                            From custom engagement rings to heirloom bridal neckpieces, collaborate directly with our
                            certified gemologists to craft a one-of-a-kind masterpiece in hallmarked 18KT gold.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center justify-center gap-3 shrink-0">
                        <a href="{{ route('custom-design') }}"
                            class="px-6 py-3.5 rounded-xl bg-gradient-to-r from-[#C5A459] to-[#B08D3E] text-white text-xs font-semibold uppercase tracking-wider hover:opacity-95 shadow-md hover:shadow-lg transition-all flex items-center gap-2">
                            <i class="flex fi fi-rr-gem text-xs"></i>
                            <span>Customize Jewellery</span>
                        </a>

                        <a href="{{ route('gopinath-alankar.contact') }}"
                            target="_blank"
                            class="px-5 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold uppercase tracking-wider border border-white/20 transition-all flex items-center gap-2">
                            <i class="flex fi fi-brands-whatsapp text-sm text-emerald-400"></i>
                            <span>WhatsApp Specialist</span>
                        </a>

                        <a href="{{ route('gopinath-alankar.store-locator') }}"
                            class="px-5 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold uppercase tracking-wider border border-white/20 transition-all">
                            <span>Find Showroom</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </div>
        </main>
@endsection
