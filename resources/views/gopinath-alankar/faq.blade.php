@extends('gopinath-alankar.layout')

@section('title')Frequently Asked Questions | Gopinath Alankar@endsection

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
                            Frequently Asked Questions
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
                    Help &amp; Transparency • Since 2000
                </span>

                <h1
                    class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-display font-medium text-white tracking-tight leading-tight">
                    Frequently Asked <span class="italic text-amber-300 font-serif">Questions</span>
                </h1>

                <p
                    class="max-w-2xl mx-auto mt-4 text-sm sm:text-base md:text-lg text-stone-200/90 font-sans leading-relaxed">
                    Have questions regarding our BIS hallmarked gold, diamond certifications, 5-Star Promises, or savings
                    schemes? We have compiled detailed answers to guide your journey.
                </p>

                <div class="flex items-center justify-center gap-3 mt-6">
                    <span class="h-px w-12 bg-gradient-to-r from-transparent to-[#C5A459]"></span>
                    <i class="flex fi fi-rr-gem text-xs text-[#C5A459]"></i>
                    <span class="text-[#C5A459] text-xs tracking-widest uppercase font-serif font-semibold">Purity &bull;
                        Trust &bull; Assured Happiness</span>
                    <i class="flex fi fi-rr-gem text-xs text-[#C5A459]"></i>
                    <span class="h-px w-12 bg-gradient-to-l from-transparent to-[#C5A459]"></span>
                </div>
            </div>
        </section>

        
        <section class="relative z-10 -mt-8 sm:-mt-10 max-w-5xl px-4 pb-20 mx-auto sm:px-6">

            
            <div class="p-5 sm:p-7 bg-white rounded-3xl shadow-xl shadow-stone-900/5 border border-[#E8E2D9] mb-8">

                
                <div class="relative mb-6">
                    <i
                        class="fi fi-rr-search absolute left-4 top-1/2 -translate-y-1/2 text-stone-400 text-base pointer-events-none"></i>
                    <input type="text" id="faq-search"
                        placeholder="Search questions by keyword (e.g., purity, buyback, savings, 5-star, exchange)..."
                        class="w-full pl-11 pr-10 py-3.5 bg-[#FAF7F2]/80 border border-stone-200 rounded-2xl focus:outline-none focus:border-[#C5A459] focus:bg-white transition-all text-sm sm:text-base text-stone-800 placeholder-stone-400 shadow-2xs font-sans">
                    <button type="button" id="faq-search-clear"
                        class="hidden absolute right-3.5 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-700 p-1">
                        <i class="flex fi fi-rr-cross-small text-base"></i>
                    </button>
                </div>

                
                <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-2.5" role="tablist"
                    aria-label="FAQ Categories">
                    <button type="button" data-tab="all"
                        class="faq-tab-btn active px-4 sm:px-5 py-2.5 rounded-xl font-serif text-xs sm:text-sm font-semibold tracking-wide transition-all border flex items-center gap-2 cursor-pointer bg-[#7A141A] text-white border-[#7A141A] shadow-sm">
                        <i class="flex fi fi-rr-apps text-xs"></i>
                        <span>All Questions</span>
                        <span
                            class="faq-count px-1.5 py-0.2 rounded-full text-[10px] bg-white/20 text-white font-sans">19</span>
                    </button>

                    <button type="button" data-tab="general"
                        class="faq-tab-btn px-4 sm:px-5 py-2.5 rounded-xl font-serif text-xs sm:text-sm font-semibold tracking-wide transition-all border flex items-center gap-2 cursor-pointer bg-[#FAF7F2] text-stone-700 border-stone-200 hover:border-[#C5A459] hover:text-[#7A141A]">
                        <i class="flex fi fi-rr-shield-check text-xs"></i>
                        <span>General &amp; Trust</span>
                        <span
                            class="faq-count px-1.5 py-0.2 rounded-full text-[10px] bg-stone-200/60 text-stone-600 font-sans">4</span>
                    </button>

                    <button type="button" data-tab="gold"
                        class="faq-tab-btn px-4 sm:px-5 py-2.5 rounded-xl font-serif text-xs sm:text-sm font-semibold tracking-wide transition-all border flex items-center gap-2 cursor-pointer bg-[#FAF7F2] text-stone-700 border-stone-200 hover:border-[#C5A459] hover:text-[#7A141A]">
                        <i class="flex fi fi-rr-coins text-xs"></i>
                        <span>Gold &amp; Rates</span>
                        <span
                            class="faq-count px-1.5 py-0.2 rounded-full text-[10px] bg-stone-200/60 text-stone-600 font-sans">5</span>
                    </button>

                    <button type="button" data-tab="diamond"
                        class="faq-tab-btn px-4 sm:px-5 py-2.5 rounded-xl font-serif text-xs sm:text-sm font-semibold tracking-wide transition-all border flex items-center gap-2 cursor-pointer bg-[#FAF7F2] text-stone-700 border-stone-200 hover:border-[#C5A459] hover:text-[#7A141A]">
                        <i class="flex fi fi-rr-gem text-xs"></i>
                        <span>Diamond Purity</span>
                        <span
                            class="faq-count px-1.5 py-0.2 rounded-full text-[10px] bg-stone-200/60 text-stone-600 font-sans">5</span>
                    </button>

                    <button type="button" data-tab="silver"
                        class="faq-tab-btn px-4 sm:px-5 py-2.5 rounded-xl font-serif text-xs sm:text-sm font-semibold tracking-wide transition-all border flex items-center gap-2 cursor-pointer bg-[#FAF7F2] text-stone-700 border-stone-200 hover:border-[#C5A459] hover:text-[#7A141A]">
                        <i class="flex fi fi-rr-sparkles text-xs"></i>
                        <span>Silver &amp; Gifting</span>
                        <span
                            class="faq-count px-1.5 py-0.2 rounded-full text-[10px] bg-stone-200/60 text-stone-600 font-sans">5</span>
                    </button>
                </div>

                
                <div id="search-result-info"
                    class="hidden mt-4 pt-3 border-t border-stone-100 text-xs text-stone-500 text-center flex items-center justify-center gap-2 font-sans">
                    <span>Showing matching results for <strong id="search-query-text"
                            class="text-stone-900 font-semibold"></strong> (<span id="search-match-count">0</span>
                        found)</span>
                </div>
            </div>

            
            <div id="faq-container" class="space-y-4">

                
                <div class="faq-group space-y-4" data-group="general">
                    <div class="faq-group-header flex items-center gap-3 pb-2 pt-2 border-b border-[#E8E2D9]">
                        <i class="flex fi fi-rr-shield-check text-[#7A141A] text-sm"></i>
                        <h2 class="font-serif font-bold text-stone-900 text-base sm:text-lg uppercase tracking-wider">
                            General &amp; Trust
                        </h2>
                    </div>

                    <details
    class="faq-accordion-item group bg-white rounded-2xl border border-[#E8E2D9] shadow-xs hover:border-[#C5A459]/60 transition-all overflow-hidden"
     open      data-category="general" >
    <summary class="flex items-center justify-between gap-4 p-5 sm:p-6 cursor-pointer list-none select-none">
        <div class="flex items-start gap-3 sm:gap-4 flex-1">
            <span
                class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-amber-50 text-[#7A141A] font-serif font-bold text-xs flex items-center justify-center shrink-0 border border-[#C5A459]/30 mt-0.5 shadow-2xs">
                Q
            </span>
            <span
                class="text-base sm:text-lg font-serif font-bold text-stone-900 group-open:text-[#7A141A] transition-colors leading-snug">
                What makes Gopinath Alankar different from other jewellery brands?
            </span>
        </div>
        <div
            class="w-8 h-8 rounded-full bg-[#FAF7F2] border border-[#E8E2D9] flex items-center justify-center shrink-0 text-stone-500 group-open:bg-amber-50 group-open:text-[#7A141A] group-open:border-[#C5A459]/40 group-open:rotate-180 transition-all duration-300">
            <i class="flex fi fi-rr-angle-down text-xs"></i>
        </div>
    </summary>
    <div
        class="px-5 pb-6 sm:px-6 sm:pb-6 pt-0 text-sm sm:text-base text-stone-600 font-sans leading-relaxed border-t border-stone-100">
        <div class="pt-4 pl-10 sm:pl-12">
            <p class="mb-3">
                            Gopinath Alankar stands apart with its 25-year legacy of uncompromising integrity, regional
                            Odisha roots, and our exclusive <strong class="text-stone-900 font-semibold">5-Star
                                Promise</strong>:
                        </p>
                        <ol class="pl-5 space-y-2 list-decimal text-stone-600 mb-3">
                            <li><strong>Free Insurance on Gold &amp; Diamond Jewellery.</strong> Always, Your Peace of Mind
                            </li>
                            <li><strong>Lifetime Free Jewellery Repair Service.</strong> Care, That Lasts Forever</li>
                            <li><strong>Exclusive Hallmark Jewellery.</strong> At the Best Price</li>
                            <li><strong>100% Value on Old Gold Exchange.</strong> Complete Value, Complete Trust</li>
                            <li><strong>Assured Happiness with Every Purchase.</strong> Creating More Golden Smiles</li>
                        </ol>
        </div>
    </div>
</details>

                    <details
    class="faq-accordion-item group bg-white rounded-2xl border border-[#E8E2D9] shadow-xs hover:border-[#C5A459]/60 transition-all overflow-hidden"
         data-category="general" >
    <summary class="flex items-center justify-between gap-4 p-5 sm:p-6 cursor-pointer list-none select-none">
        <div class="flex items-start gap-3 sm:gap-4 flex-1">
            <span
                class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-amber-50 text-[#7A141A] font-serif font-bold text-xs flex items-center justify-center shrink-0 border border-[#C5A459]/30 mt-0.5 shadow-2xs">
                Q
            </span>
            <span
                class="text-base sm:text-lg font-serif font-bold text-stone-900 group-open:text-[#7A141A] transition-colors leading-snug">
                What is the 5-Star Promise?
            </span>
        </div>
        <div
            class="w-8 h-8 rounded-full bg-[#FAF7F2] border border-[#E8E2D9] flex items-center justify-center shrink-0 text-stone-500 group-open:bg-amber-50 group-open:text-[#7A141A] group-open:border-[#C5A459]/40 group-open:rotate-180 transition-all duration-300">
            <i class="flex fi fi-rr-angle-down text-xs"></i>
        </div>
    </summary>
    <div
        class="px-5 pb-6 sm:px-6 sm:pb-6 pt-0 text-sm sm:text-base text-stone-600 font-sans leading-relaxed border-t border-stone-100">
        <div class="pt-4 pl-10 sm:pl-12">
            <p class="mb-3">
                            Our 5-Star Promise is the core commitment we uphold for every customer who walks through our
                            doors:
                        </p>
                        <ol class="pl-5 space-y-2 list-decimal text-stone-600 mb-3">
                            <li><strong>Free Insurance on Gold &amp; Diamond Jewellery.</strong> Always, Your Peace of Mind
                            </li>
                            <li><strong>Lifetime Free Jewellery Repair Service.</strong> Care, That Lasts Forever</li>
                            <li><strong>Exclusive Hallmark Jewellery.</strong> At the Best Price</li>
                            <li><strong>100% Value on Old Gold Exchange.</strong> Complete Value, Complete Trust</li>
                            <li><strong>Assured Happiness with Every Purchase.</strong> Creating More Golden Smiles</li>
                        </ol>
        </div>
    </div>
</details>

                    <details
    class="faq-accordion-item group bg-white rounded-2xl border border-[#E8E2D9] shadow-xs hover:border-[#C5A459]/60 transition-all overflow-hidden"
         data-category="general" >
    <summary class="flex items-center justify-between gap-4 p-5 sm:p-6 cursor-pointer list-none select-none">
        <div class="flex items-start gap-3 sm:gap-4 flex-1">
            <span
                class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-amber-50 text-[#7A141A] font-serif font-bold text-xs flex items-center justify-center shrink-0 border border-[#C5A459]/30 mt-0.5 shadow-2xs">
                Q
            </span>
            <span
                class="text-base sm:text-lg font-serif font-bold text-stone-900 group-open:text-[#7A141A] transition-colors leading-snug">
                Where are Gopinath Alankar&#039; showrooms located?
            </span>
        </div>
        <div
            class="w-8 h-8 rounded-full bg-[#FAF7F2] border border-[#E8E2D9] flex items-center justify-center shrink-0 text-stone-500 group-open:bg-amber-50 group-open:text-[#7A141A] group-open:border-[#C5A459]/40 group-open:rotate-180 transition-all duration-300">
            <i class="flex fi fi-rr-angle-down text-xs"></i>
        </div>
    </summary>
    <div
        class="px-5 pb-6 sm:px-6 sm:pb-6 pt-0 text-sm sm:text-base text-stone-600 font-sans leading-relaxed border-t border-stone-100">
        <div class="pt-4 pl-10 sm:pl-12">
            <p class="mb-3">
                            We operate 12 grand flagship showrooms across Odisha and Kolkata, including Bhubaneswar,
                            Cuttack, Balangir, Bhawanipatna, Bargarh, Sambalpur, Rourkela, Berhampur, Puri, and Kolkata.
                        </p>
                        <p>
                            Use our <a href="{{ route('gopinath-alankar.store-locator') }}"
                                class="text-[#7A141A] font-semibold underline hover:text-[#630F14]">Store Locator</a> to
                            view complete showroom addresses, contact phone numbers, and instant driving directions.
                        </p>
        </div>
    </div>
</details>

                    <details
    class="faq-accordion-item group bg-white rounded-2xl border border-[#E8E2D9] shadow-xs hover:border-[#C5A459]/60 transition-all overflow-hidden"
         data-category="general" >
    <summary class="flex items-center justify-between gap-4 p-5 sm:p-6 cursor-pointer list-none select-none">
        <div class="flex items-start gap-3 sm:gap-4 flex-1">
            <span
                class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-amber-50 text-[#7A141A] font-serif font-bold text-xs flex items-center justify-center shrink-0 border border-[#C5A459]/30 mt-0.5 shadow-2xs">
                Q
            </span>
            <span
                class="text-base sm:text-lg font-serif font-bold text-stone-900 group-open:text-[#7A141A] transition-colors leading-snug">
                Do you provide online shopping and booking?
            </span>
        </div>
        <div
            class="w-8 h-8 rounded-full bg-[#FAF7F2] border border-[#E8E2D9] flex items-center justify-center shrink-0 text-stone-500 group-open:bg-amber-50 group-open:text-[#7A141A] group-open:border-[#C5A459]/40 group-open:rotate-180 transition-all duration-300">
            <i class="flex fi fi-rr-angle-down text-xs"></i>
        </div>
    </summary>
    <div
        class="px-5 pb-6 sm:px-6 sm:pb-6 pt-0 text-sm sm:text-base text-stone-600 font-sans leading-relaxed border-t border-stone-100">
        <div class="pt-4 pl-10 sm:pl-12">
            <p class="mb-3">
                            Yes! We offer personal WhatsApp video shopping and direct concierge reservations for all
                            collections.
                        </p>
                        <p>
                            Additionally, for systematic gold booking and flexible installment payments, you can download
                            our official <strong class="text-stone-900 font-semibold">Swarna Samriddhi App</strong>,
                            available on the <a
                                href="{{ route('gopinath-alankar.contact') }}"
                                target="_blank" class="text-[#7A141A] font-semibold underline hover:text-[#630F14]">Google
                                Play Store</a>.
                        </p>
        </div>
    </div>
</details>
                </div>

                
                <div class="faq-group space-y-4 pt-4" data-group="gold">
                    <div class="faq-group-header flex items-center gap-3 pb-2 pt-2 border-b border-[#E8E2D9]">
                        <i class="flex fi fi-rr-coins text-[#7A141A] text-sm"></i>
                        <h2 class="font-serif font-bold text-stone-900 text-base sm:text-lg uppercase tracking-wider">
                            Gold Purity &amp; Rates
                        </h2>
                    </div>

                    <details
    class="faq-accordion-item group bg-white rounded-2xl border border-[#E8E2D9] shadow-xs hover:border-[#C5A459]/60 transition-all overflow-hidden"
         data-category="gold" >
    <summary class="flex items-center justify-between gap-4 p-5 sm:p-6 cursor-pointer list-none select-none">
        <div class="flex items-start gap-3 sm:gap-4 flex-1">
            <span
                class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-amber-50 text-[#7A141A] font-serif font-bold text-xs flex items-center justify-center shrink-0 border border-[#C5A459]/30 mt-0.5 shadow-2xs">
                Q
            </span>
            <span
                class="text-base sm:text-lg font-serif font-bold text-stone-900 group-open:text-[#7A141A] transition-colors leading-snug">
                What is the purity of gold jewellery you provide?
            </span>
        </div>
        <div
            class="w-8 h-8 rounded-full bg-[#FAF7F2] border border-[#E8E2D9] flex items-center justify-center shrink-0 text-stone-500 group-open:bg-amber-50 group-open:text-[#7A141A] group-open:border-[#C5A459]/40 group-open:rotate-180 transition-all duration-300">
            <i class="flex fi fi-rr-angle-down text-xs"></i>
        </div>
    </summary>
    <div
        class="px-5 pb-6 sm:px-6 sm:pb-6 pt-0 text-sm sm:text-base text-stone-600 font-sans leading-relaxed border-t border-stone-100">
        <div class="pt-4 pl-10 sm:pl-12">
            <p class="mb-2">
                            Every piece of gold jewellery at Gopinath Alankar is <strong
                                class="text-stone-900 font-semibold">100% BIS Hallmarked</strong> (22KT 916 and 24KT 995).
                        </p>
                        <p>
                            All showrooms feature advanced in-house <strong class="text-stone-900">German Carat
                                Analysers</strong>, allowing you to test and verify the purity of your gold transparently
                            before your eyes free of charge.
                        </p>
        </div>
    </div>
</details>

                    <details
    class="faq-accordion-item group bg-white rounded-2xl border border-[#E8E2D9] shadow-xs hover:border-[#C5A459]/60 transition-all overflow-hidden"
         data-category="gold" >
    <summary class="flex items-center justify-between gap-4 p-5 sm:p-6 cursor-pointer list-none select-none">
        <div class="flex items-start gap-3 sm:gap-4 flex-1">
            <span
                class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-amber-50 text-[#7A141A] font-serif font-bold text-xs flex items-center justify-center shrink-0 border border-[#C5A459]/30 mt-0.5 shadow-2xs">
                Q
            </span>
            <span
                class="text-base sm:text-lg font-serif font-bold text-stone-900 group-open:text-[#7A141A] transition-colors leading-snug">
                Can I invest in gold through Gopinath Alankar?
            </span>
        </div>
        <div
            class="w-8 h-8 rounded-full bg-[#FAF7F2] border border-[#E8E2D9] flex items-center justify-center shrink-0 text-stone-500 group-open:bg-amber-50 group-open:text-[#7A141A] group-open:border-[#C5A459]/40 group-open:rotate-180 transition-all duration-300">
            <i class="flex fi fi-rr-angle-down text-xs"></i>
        </div>
    </summary>
    <div
        class="px-5 pb-6 sm:px-6 sm:pb-6 pt-0 text-sm sm:text-base text-stone-600 font-sans leading-relaxed border-t border-stone-100">
        <div class="pt-4 pl-10 sm:pl-12">
            <p class="mb-2">
                            Yes! Our flagship <strong class="text-stone-900 font-semibold">Swarna Samriddhi Gold Purchase
                                Scheme</strong> allows you to invest small monthly amounts (starting from ₹1,000) over 11
                            months, with any applicable plan benefits contributing towards your jewellery purchase on
                            maturity.
                        </p>
                        <p>
                            Explore our <a href="{{ route('schemes.index') }}"
                                class="text-[#7A141A] font-semibold underline hover:text-[#630F14]">Swarna Samriddhi
                                Page</a> to register or calculate returns.
                        </p>
        </div>
    </div>
</details>

                    <details
    class="faq-accordion-item group bg-white rounded-2xl border border-[#E8E2D9] shadow-xs hover:border-[#C5A459]/60 transition-all overflow-hidden"
         data-category="gold" >
    <summary class="flex items-center justify-between gap-4 p-5 sm:p-6 cursor-pointer list-none select-none">
        <div class="flex items-start gap-3 sm:gap-4 flex-1">
            <span
                class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-amber-50 text-[#7A141A] font-serif font-bold text-xs flex items-center justify-center shrink-0 border border-[#C5A459]/30 mt-0.5 shadow-2xs">
                Q
            </span>
            <span
                class="text-base sm:text-lg font-serif font-bold text-stone-900 group-open:text-[#7A141A] transition-colors leading-snug">
                Do you provide buyback and exchange on gold jewellery?
            </span>
        </div>
        <div
            class="w-8 h-8 rounded-full bg-[#FAF7F2] border border-[#E8E2D9] flex items-center justify-center shrink-0 text-stone-500 group-open:bg-amber-50 group-open:text-[#7A141A] group-open:border-[#C5A459]/40 group-open:rotate-180 transition-all duration-300">
            <i class="flex fi fi-rr-angle-down text-xs"></i>
        </div>
    </summary>
    <div
        class="px-5 pb-6 sm:px-6 sm:pb-6 pt-0 text-sm sm:text-base text-stone-600 font-sans leading-relaxed border-t border-stone-100">
        <div class="pt-4 pl-10 sm:pl-12">
            <p class="mb-2">
                            Yes, we provide guaranteed buyback and <strong class="text-stone-900 font-semibold">100%
                                exchange value</strong> on hallmarked gold jewellery based on the live prevailing gold
                            market rate on the date of transaction.
                        </p>
                        <p>
                            Even if you bring old gold jewellery purchased elsewhere, we test its exact karatage on our
                            Carat Analyser and offer maximum transparent exchange value.
                        </p>
        </div>
    </div>
</details>

                    <details
    class="faq-accordion-item group bg-white rounded-2xl border border-[#E8E2D9] shadow-xs hover:border-[#C5A459]/60 transition-all overflow-hidden"
         data-category="gold" >
    <summary class="flex items-center justify-between gap-4 p-5 sm:p-6 cursor-pointer list-none select-none">
        <div class="flex items-start gap-3 sm:gap-4 flex-1">
            <span
                class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-amber-50 text-[#7A141A] font-serif font-bold text-xs flex items-center justify-center shrink-0 border border-[#C5A459]/30 mt-0.5 shadow-2xs">
                Q
            </span>
            <span
                class="text-base sm:text-lg font-serif font-bold text-stone-900 group-open:text-[#7A141A] transition-colors leading-snug">
                Can I get lightweight jewellery for daily office and casual wear?
            </span>
        </div>
        <div
            class="w-8 h-8 rounded-full bg-[#FAF7F2] border border-[#E8E2D9] flex items-center justify-center shrink-0 text-stone-500 group-open:bg-amber-50 group-open:text-[#7A141A] group-open:border-[#C5A459]/40 group-open:rotate-180 transition-all duration-300">
            <i class="flex fi fi-rr-angle-down text-xs"></i>
        </div>
    </summary>
    <div
        class="px-5 pb-6 sm:px-6 sm:pb-6 pt-0 text-sm sm:text-base text-stone-600 font-sans leading-relaxed border-t border-stone-100">
        <div class="pt-4 pl-10 sm:pl-12">
            <p>
                            Absolutely! Alongside our regal bridal and antique temple masterpieces, we curate an extensive
                            collection of lightweight 18KT and 22KT gold chains, mangalsutras, daily-wear bangles, stud
                            earrings, and sleek pendants engineered for everyday comfort, elegance, and durability.
                        </p>
        </div>
    </div>
</details>

                    <details
    class="faq-accordion-item group bg-white rounded-2xl border border-[#E8E2D9] shadow-xs hover:border-[#C5A459]/60 transition-all overflow-hidden"
         data-category="gold" >
    <summary class="flex items-center justify-between gap-4 p-5 sm:p-6 cursor-pointer list-none select-none">
        <div class="flex items-start gap-3 sm:gap-4 flex-1">
            <span
                class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-amber-50 text-[#7A141A] font-serif font-bold text-xs flex items-center justify-center shrink-0 border border-[#C5A459]/30 mt-0.5 shadow-2xs">
                Q
            </span>
            <span
                class="text-base sm:text-lg font-serif font-bold text-stone-900 group-open:text-[#7A141A] transition-colors leading-snug">
                Do you offer festive campaigns and discounts on making charges?
            </span>
        </div>
        <div
            class="w-8 h-8 rounded-full bg-[#FAF7F2] border border-[#E8E2D9] flex items-center justify-center shrink-0 text-stone-500 group-open:bg-amber-50 group-open:text-[#7A141A] group-open:border-[#C5A459]/40 group-open:rotate-180 transition-all duration-300">
            <i class="flex fi fi-rr-angle-down text-xs"></i>
        </div>
    </summary>
    <div
        class="px-5 pb-6 sm:px-6 sm:pb-6 pt-0 text-sm sm:text-base text-stone-600 font-sans leading-relaxed border-t border-stone-100">
        <div class="pt-4 pl-10 sm:pl-12">
            <p>
                            Yes. During major cultural celebrations (such as Akshaya Tritiya, Dhanteras, Durga Puja, Raja
                            Parba, and our anniversary milestones like Bharasa@25), Gopinath Alankar offers attractive
                            flat discounts on making charges, gold coin gifts, and lucky draw rewards.
                        </p>
        </div>
    </div>
</details>
                </div>

                
                <div class="faq-group space-y-4 pt-4" data-group="diamond">
                    <div class="faq-group-header flex items-center gap-3 pb-2 pt-2 border-b border-[#E8E2D9]">
                        <i class="flex fi fi-rr-gem text-[#7A141A] text-sm"></i>
                        <h2 class="font-serif font-bold text-stone-900 text-base sm:text-lg uppercase tracking-wider">
                            Diamond Purity &amp; Certifications
                        </h2>
                    </div>

                    <details
    class="faq-accordion-item group bg-white rounded-2xl border border-[#E8E2D9] shadow-xs hover:border-[#C5A459]/60 transition-all overflow-hidden"
         data-category="diamond" >
    <summary class="flex items-center justify-between gap-4 p-5 sm:p-6 cursor-pointer list-none select-none">
        <div class="flex items-start gap-3 sm:gap-4 flex-1">
            <span
                class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-amber-50 text-[#7A141A] font-serif font-bold text-xs flex items-center justify-center shrink-0 border border-[#C5A459]/30 mt-0.5 shadow-2xs">
                Q
            </span>
            <span
                class="text-base sm:text-lg font-serif font-bold text-stone-900 group-open:text-[#7A141A] transition-colors leading-snug">
                How do I know the diamond I am buying is genuine natural diamond?
            </span>
        </div>
        <div
            class="w-8 h-8 rounded-full bg-[#FAF7F2] border border-[#E8E2D9] flex items-center justify-center shrink-0 text-stone-500 group-open:bg-amber-50 group-open:text-[#7A141A] group-open:border-[#C5A459]/40 group-open:rotate-180 transition-all duration-300">
            <i class="flex fi fi-rr-angle-down text-xs"></i>
        </div>
    </summary>
    <div
        class="px-5 pb-6 sm:px-6 sm:pb-6 pt-0 text-sm sm:text-base text-stone-600 font-sans leading-relaxed border-t border-stone-100">
        <div class="pt-4 pl-10 sm:pl-12">
            <p class="mb-2">
                            Every single diamond mounted in jewellery designs is 100% natural and certified by prestigious
                            international gemological laboratories such as <strong class="text-stone-900 font-semibold">IGI
                                (International Gemological Institute)</strong> and <strong
                                class="text-stone-900 font-semibold">SGL (Solitaire Gemological Laboratories)</strong>.
                        </p>
                        <p>
                            Each certificate documents the precise 4Cs (Cut, Colour, Clarity, Carat) and individual laser
                            inscription verifying its provenance.
                        </p>
        </div>
    </div>
</details>

                    <details
    class="faq-accordion-item group bg-white rounded-2xl border border-[#E8E2D9] shadow-xs hover:border-[#C5A459]/60 transition-all overflow-hidden"
         data-category="diamond" >
    <summary class="flex items-center justify-between gap-4 p-5 sm:p-6 cursor-pointer list-none select-none">
        <div class="flex items-start gap-3 sm:gap-4 flex-1">
            <span
                class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-amber-50 text-[#7A141A] font-serif font-bold text-xs flex items-center justify-center shrink-0 border border-[#C5A459]/30 mt-0.5 shadow-2xs">
                Q
            </span>
            <span
                class="text-base sm:text-lg font-serif font-bold text-stone-900 group-open:text-[#7A141A] transition-colors leading-snug">
                Does Gopinath Alankar have advanced tools to check diamond authenticity?
            </span>
        </div>
        <div
            class="w-8 h-8 rounded-full bg-[#FAF7F2] border border-[#E8E2D9] flex items-center justify-center shrink-0 text-stone-500 group-open:bg-amber-50 group-open:text-[#7A141A] group-open:border-[#C5A459]/40 group-open:rotate-180 transition-all duration-300">
            <i class="flex fi fi-rr-angle-down text-xs"></i>
        </div>
    </summary>
    <div
        class="px-5 pb-6 sm:px-6 sm:pb-6 pt-0 text-sm sm:text-base text-stone-600 font-sans leading-relaxed border-t border-stone-100">
        <div class="pt-4 pl-10 sm:pl-12">
            <p>
                            Yes! Gopinath Alankar is among the very few regional jewelers equipped with an advanced
                            <strong class="text-stone-900 font-semibold">Diamond Purity Detection Machine</strong> — an
                            exclusive gemological testing that scientifically distinguishes natural diamonds from
                            synthetic CVD or HPHT lab-grown alternatives in seconds.
                        </p>
        </div>
    </div>
</details>

                    <details
    class="faq-accordion-item group bg-white rounded-2xl border border-[#E8E2D9] shadow-xs hover:border-[#C5A459]/60 transition-all overflow-hidden"
         data-category="diamond" >
    <summary class="flex items-center justify-between gap-4 p-5 sm:p-6 cursor-pointer list-none select-none">
        <div class="flex items-start gap-3 sm:gap-4 flex-1">
            <span
                class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-amber-50 text-[#7A141A] font-serif font-bold text-xs flex items-center justify-center shrink-0 border border-[#C5A459]/30 mt-0.5 shadow-2xs">
                Q
            </span>
            <span
                class="text-base sm:text-lg font-serif font-bold text-stone-900 group-open:text-[#7A141A] transition-colors leading-snug">
                What diamond quality grades do you provide?
            </span>
        </div>
        <div
            class="w-8 h-8 rounded-full bg-[#FAF7F2] border border-[#E8E2D9] flex items-center justify-center shrink-0 text-stone-500 group-open:bg-amber-50 group-open:text-[#7A141A] group-open:border-[#C5A459]/40 group-open:rotate-180 transition-all duration-300">
            <i class="flex fi fi-rr-angle-down text-xs"></i>
        </div>
    </summary>
    <div
        class="px-5 pb-6 sm:px-6 sm:pb-6 pt-0 text-sm sm:text-base text-stone-600 font-sans leading-relaxed border-t border-stone-100">
        <div class="pt-4 pl-10 sm:pl-12">
            <p>
                            We provide a curated spectrum of diamond clarities (VVS, VS, SI) and colour grades (D through H)
                            set in 18KT hallmarked yellow, white, and rose gold. Our certified gemologists walk you through
                            every facet under a high-magnification loupe so you make your selection with complete clarity.
                        </p>
        </div>
    </div>
</details>

                    <details
    class="faq-accordion-item group bg-white rounded-2xl border border-[#E8E2D9] shadow-xs hover:border-[#C5A459]/60 transition-all overflow-hidden"
         data-category="diamond" >
    <summary class="flex items-center justify-between gap-4 p-5 sm:p-6 cursor-pointer list-none select-none">
        <div class="flex items-start gap-3 sm:gap-4 flex-1">
            <span
                class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-amber-50 text-[#7A141A] font-serif font-bold text-xs flex items-center justify-center shrink-0 border border-[#C5A459]/30 mt-0.5 shadow-2xs">
                Q
            </span>
            <span
                class="text-base sm:text-lg font-serif font-bold text-stone-900 group-open:text-[#7A141A] transition-colors leading-snug">
                Can I upgrade or exchange my diamond jewellery in the future?
            </span>
        </div>
        <div
            class="w-8 h-8 rounded-full bg-[#FAF7F2] border border-[#E8E2D9] flex items-center justify-center shrink-0 text-stone-500 group-open:bg-amber-50 group-open:text-[#7A141A] group-open:border-[#C5A459]/40 group-open:rotate-180 transition-all duration-300">
            <i class="flex fi fi-rr-angle-down text-xs"></i>
        </div>
    </summary>
    <div
        class="px-5 pb-6 sm:px-6 sm:pb-6 pt-0 text-sm sm:text-base text-stone-600 font-sans leading-relaxed border-t border-stone-100">
        <div class="pt-4 pl-10 sm:pl-12">
            <p>
                            Yes! We offer a lifetime diamond upgrade and exchange policy. When upgrading to a higher-value
                            solitaire or diamond creation, you receive maximum valuation based on prevailing diamond market
                            tariffs and certification.
                        </p>
        </div>
    </div>
</details>

                    <details
    class="faq-accordion-item group bg-white rounded-2xl border border-[#E8E2D9] shadow-xs hover:border-[#C5A459]/60 transition-all overflow-hidden"
         data-category="diamond" >
    <summary class="flex items-center justify-between gap-4 p-5 sm:p-6 cursor-pointer list-none select-none">
        <div class="flex items-start gap-3 sm:gap-4 flex-1">
            <span
                class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-amber-50 text-[#7A141A] font-serif font-bold text-xs flex items-center justify-center shrink-0 border border-[#C5A459]/30 mt-0.5 shadow-2xs">
                Q
            </span>
            <span
                class="text-base sm:text-lg font-serif font-bold text-stone-900 group-open:text-[#7A141A] transition-colors leading-snug">
                Do you create bespoke custom diamond rings and bridal sets?
            </span>
        </div>
        <div
            class="w-8 h-8 rounded-full bg-[#FAF7F2] border border-[#E8E2D9] flex items-center justify-center shrink-0 text-stone-500 group-open:bg-amber-50 group-open:text-[#7A141A] group-open:border-[#C5A459]/40 group-open:rotate-180 transition-all duration-300">
            <i class="flex fi fi-rr-angle-down text-xs"></i>
        </div>
    </summary>
    <div
        class="px-5 pb-6 sm:px-6 sm:pb-6 pt-0 text-sm sm:text-base text-stone-600 font-sans leading-relaxed border-t border-stone-100">
        <div class="pt-4 pl-10 sm:pl-12">
            <p class="mb-2">
                            Yes! Through our <strong class="text-stone-900 font-semibold">Atelier Privé</strong> custom
                            jewellery service, you can design your dream solitaire ring, necklace, or cocktail bracelet. We
                            render 3D CAD models and cast the piece exclusively for you.
                        </p>
                        <p>
                            Learn more on our <a href="{{ route('custom-design') }}"
                                class="text-[#7A141A] font-semibold underline hover:text-[#630F14]">Customized Jewellery
                                Page</a>.
                        </p>
        </div>
    </div>
</details>
                </div>

                
                <div class="faq-group space-y-4 pt-4" data-group="silver">
                    <div class="faq-group-header flex items-center gap-3 pb-2 pt-2 border-b border-[#E8E2D9]">
                        <i class="flex fi fi-rr-sparkles text-[#7A141A] text-sm"></i>
                        <h2 class="font-serif font-bold text-stone-900 text-base sm:text-lg uppercase tracking-wider">
                            Silver &amp; Auspicious Gifting
                        </h2>
                    </div>

                    <details
    class="faq-accordion-item group bg-white rounded-2xl border border-[#E8E2D9] shadow-xs hover:border-[#C5A459]/60 transition-all overflow-hidden"
         data-category="silver" >
    <summary class="flex items-center justify-between gap-4 p-5 sm:p-6 cursor-pointer list-none select-none">
        <div class="flex items-start gap-3 sm:gap-4 flex-1">
            <span
                class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-amber-50 text-[#7A141A] font-serif font-bold text-xs flex items-center justify-center shrink-0 border border-[#C5A459]/30 mt-0.5 shadow-2xs">
                Q
            </span>
            <span
                class="text-base sm:text-lg font-serif font-bold text-stone-900 group-open:text-[#7A141A] transition-colors leading-snug">
                Do you sell pure silver articles and utensils?
            </span>
        </div>
        <div
            class="w-8 h-8 rounded-full bg-[#FAF7F2] border border-[#E8E2D9] flex items-center justify-center shrink-0 text-stone-500 group-open:bg-amber-50 group-open:text-[#7A141A] group-open:border-[#C5A459]/40 group-open:rotate-180 transition-all duration-300">
            <i class="flex fi fi-rr-angle-down text-xs"></i>
        </div>
    </summary>
    <div
        class="px-5 pb-6 sm:px-6 sm:pb-6 pt-0 text-sm sm:text-base text-stone-600 font-sans leading-relaxed border-t border-stone-100">
        <div class="pt-4 pl-10 sm:pl-12">
            <p>
                            Yes, we offer certified <strong class="text-stone-900 font-semibold">92.5 Sterling
                                Silver</strong> jewellery alongside pure silver pooja thalis, kalash, diyas, idols, and
                            royal dining sets crafted with superior tarnish-resistant finish.
                        </p>
        </div>
    </div>
</details>

                    <details
    class="faq-accordion-item group bg-white rounded-2xl border border-[#E8E2D9] shadow-xs hover:border-[#C5A459]/60 transition-all overflow-hidden"
         data-category="silver" >
    <summary class="flex items-center justify-between gap-4 p-5 sm:p-6 cursor-pointer list-none select-none">
        <div class="flex items-start gap-3 sm:gap-4 flex-1">
            <span
                class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-amber-50 text-[#7A141A] font-serif font-bold text-xs flex items-center justify-center shrink-0 border border-[#C5A459]/30 mt-0.5 shadow-2xs">
                Q
            </span>
            <span
                class="text-base sm:text-lg font-serif font-bold text-stone-900 group-open:text-[#7A141A] transition-colors leading-snug">
                Are silver articles suitable for wedding gifts and corporate events?
            </span>
        </div>
        <div
            class="w-8 h-8 rounded-full bg-[#FAF7F2] border border-[#E8E2D9] flex items-center justify-center shrink-0 text-stone-500 group-open:bg-amber-50 group-open:text-[#7A141A] group-open:border-[#C5A459]/40 group-open:rotate-180 transition-all duration-300">
            <i class="flex fi fi-rr-angle-down text-xs"></i>
        </div>
    </summary>
    <div
        class="px-5 pb-6 sm:px-6 sm:pb-6 pt-0 text-sm sm:text-base text-stone-600 font-sans leading-relaxed border-t border-stone-100">
        <div class="pt-4 pl-10 sm:pl-12">
            <p>
                            Silver is traditionally regarded as an auspicious symbol of wealth and prosperity. We curate
                            luxurious silver gift packs, shagun coins, and customized corporate silver bars that make
                            memorable keepsakes for weddings, housewarmings, and festive occasions.
                        </p>
        </div>
    </div>
</details>

                    <details
    class="faq-accordion-item group bg-white rounded-2xl border border-[#E8E2D9] shadow-xs hover:border-[#C5A459]/60 transition-all overflow-hidden"
         data-category="silver" >
    <summary class="flex items-center justify-between gap-4 p-5 sm:p-6 cursor-pointer list-none select-none">
        <div class="flex items-start gap-3 sm:gap-4 flex-1">
            <span
                class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-amber-50 text-[#7A141A] font-serif font-bold text-xs flex items-center justify-center shrink-0 border border-[#C5A459]/30 mt-0.5 shadow-2xs">
                Q
            </span>
            <span
                class="text-base sm:text-lg font-serif font-bold text-stone-900 group-open:text-[#7A141A] transition-colors leading-snug">
                Do you offer certified silver coins and bullion bars?
            </span>
        </div>
        <div
            class="w-8 h-8 rounded-full bg-[#FAF7F2] border border-[#E8E2D9] flex items-center justify-center shrink-0 text-stone-500 group-open:bg-amber-50 group-open:text-[#7A141A] group-open:border-[#C5A459]/40 group-open:rotate-180 transition-all duration-300">
            <i class="flex fi fi-rr-angle-down text-xs"></i>
        </div>
    </summary>
    <div
        class="px-5 pb-6 sm:px-6 sm:pb-6 pt-0 text-sm sm:text-base text-stone-600 font-sans leading-relaxed border-t border-stone-100">
        <div class="pt-4 pl-10 sm:pl-12">
            <p>
                            Yes, we maintain an inventory of 999 fine silver coins and investment bars ranging from 10 grams
                            to 1 kilogram, stamped with hallmark purity and presented in tamper-evident certification
                            packaging.
                        </p>
        </div>
    </div>
</details>

                    <details
    class="faq-accordion-item group bg-white rounded-2xl border border-[#E8E2D9] shadow-xs hover:border-[#C5A459]/60 transition-all overflow-hidden"
         data-category="silver" >
    <summary class="flex items-center justify-between gap-4 p-5 sm:p-6 cursor-pointer list-none select-none">
        <div class="flex items-start gap-3 sm:gap-4 flex-1">
            <span
                class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-amber-50 text-[#7A141A] font-serif font-bold text-xs flex items-center justify-center shrink-0 border border-[#C5A459]/30 mt-0.5 shadow-2xs">
                Q
            </span>
            <span
                class="text-base sm:text-lg font-serif font-bold text-stone-900 group-open:text-[#7A141A] transition-colors leading-snug">
                Can I find modern trendy silver jewellery for casual wear?
            </span>
        </div>
        <div
            class="w-8 h-8 rounded-full bg-[#FAF7F2] border border-[#E8E2D9] flex items-center justify-center shrink-0 text-stone-500 group-open:bg-amber-50 group-open:text-[#7A141A] group-open:border-[#C5A459]/40 group-open:rotate-180 transition-all duration-300">
            <i class="flex fi fi-rr-angle-down text-xs"></i>
        </div>
    </summary>
    <div
        class="px-5 pb-6 sm:px-6 sm:pb-6 pt-0 text-sm sm:text-base text-stone-600 font-sans leading-relaxed border-t border-stone-100">
        <div class="pt-4 pl-10 sm:pl-12">
            <p>
                            Yes! Our trendy silver line includes oxidised tribal jewellery, rhodium-plated sterling silver
                            rings, tennis bracelets, and dainty pendant chains crafted for women and men of all ages.
                        </p>
        </div>
    </div>
</details>

                    <details
    class="faq-accordion-item group bg-white rounded-2xl border border-[#E8E2D9] shadow-xs hover:border-[#C5A459]/60 transition-all overflow-hidden"
         data-category="silver" >
    <summary class="flex items-center justify-between gap-4 p-5 sm:p-6 cursor-pointer list-none select-none">
        <div class="flex items-start gap-3 sm:gap-4 flex-1">
            <span
                class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-amber-50 text-[#7A141A] font-serif font-bold text-xs flex items-center justify-center shrink-0 border border-[#C5A459]/30 mt-0.5 shadow-2xs">
                Q
            </span>
            <span
                class="text-base sm:text-lg font-serif font-bold text-stone-900 group-open:text-[#7A141A] transition-colors leading-snug">
                Do silver purchases also include after-care service?
            </span>
        </div>
        <div
            class="w-8 h-8 rounded-full bg-[#FAF7F2] border border-[#E8E2D9] flex items-center justify-center shrink-0 text-stone-500 group-open:bg-amber-50 group-open:text-[#7A141A] group-open:border-[#C5A459]/40 group-open:rotate-180 transition-all duration-300">
            <i class="flex fi fi-rr-angle-down text-xs"></i>
        </div>
    </summary>
    <div
        class="px-5 pb-6 sm:px-6 sm:pb-6 pt-0 text-sm sm:text-base text-stone-600 font-sans leading-relaxed border-t border-stone-100">
        <div class="pt-4 pl-10 sm:pl-12">
            <p>
                            Our 5-Star Promise includes lifetime free jewellery repair service. Please contact your nearest
                            showroom for details about care for silver purchases.
                        </p>
        </div>
    </div>
</details>
                </div>

            </div>

            
            <div id="no-faq-results" class="hidden p-10 text-center bg-white rounded-3xl border border-[#E8E2D9] my-6">
                <div
                    class="w-14 h-14 mx-auto rounded-2xl bg-amber-50 text-[#7A141A] flex items-center justify-center text-2xl mb-4 border border-[#C5A459]/30">
                    <i class="flex fi fi-rr-search-alt"></i>
                </div>
                <h3 class="text-xl font-serif font-bold text-stone-900">No Matching Questions Found</h3>
                <p class="text-xs sm:text-sm text-stone-600 mt-1 max-w-md mx-auto">
                    We could not find any FAQ matching your search. Feel free to rephrase or reach out directly to our
                    concierge team.
                </p>
                <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                    <button type="button" id="reset-search-btn"
                        class="px-5 py-2.5 rounded-xl bg-[#FAF7F2] text-stone-700 hover:text-[#7A141A] text-xs font-semibold uppercase tracking-wider border border-stone-200 transition-all">
                        Clear Search
                    </button>
                    <a href="{{ route('gopinath-alankar.contact') }}"
                        target="_blank"
                        class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold uppercase tracking-wider shadow-sm transition-all inline-flex items-center gap-1.5">
                        <i class="flex fi fi-brands-whatsapp text-xs"></i>
                        <span>Ask on WhatsApp</span>
                    </a>
                </div>
            </div>

            
            <div
                class="mt-14 p-8 sm:p-10 rounded-3xl bg-white border border-[#C5A459]/40 shadow-xl shadow-stone-900/5 relative overflow-hidden">
                <div
                    class="absolute -right-10 -bottom-10 w-48 h-48 bg-amber-500/5 rounded-full blur-2xl pointer-events-none">
                </div>

                <div
                    class="flex flex-col md:flex-row items-center justify-between gap-6 relative z-10 text-center md:text-left">
                    <div>
                        <span class="text-xs font-serif uppercase tracking-widest text-[#C5A459] font-bold block mb-1">
                            Personalized Assistance
                        </span>
                        <h3 class="text-2xl sm:text-3xl font-serif font-bold text-stone-900">
                            Still Have Questions?
                        </h3>
                        <p class="text-xs sm:text-sm text-stone-600 mt-1.5 max-w-xl leading-relaxed">
                            Our knowledgeable jewellery consultants and customer support teams are delighted to assist you
                            with custom orders, live rates, or showroom bookings.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center justify-center gap-3 shrink-0">
                        <a href="{{ route('gopinath-alankar.contact') }}"
                            target="_blank"
                            class="px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold uppercase tracking-wider shadow-md hover:shadow-lg transition-all flex items-center gap-2">
                            <i class="flex fi fi-brands-whatsapp text-sm"></i>
                            <span>WhatsApp Concierge</span>
                        </a>

                        <a href="{{ route('gopinath-alankar.contact') }}"
                            class="px-5 py-3 rounded-xl bg-gradient-to-r from-[#7A141A] to-[#630F14] text-white text-xs font-semibold uppercase tracking-wider shadow-md hover:shadow-lg transition-all flex items-center gap-2">
                            <i class="flex fi fi-rr-phone-call text-xs"></i>
                            <span>Call Support</span>
                        </a>

                        <a href="{{ route('gopinath-alankar.contact') }}"
                            class="px-5 py-3 rounded-xl bg-[#FAF7F2] text-stone-800 hover:text-[#7A141A] text-xs font-semibold uppercase tracking-wider border border-stone-200 hover:border-[#C5A459] transition-all">
                            <span>Contact Us</span>
                        </a>
                    </div>
                </div>
            </div>

        </section>

    </div>
        </main>
@endsection
