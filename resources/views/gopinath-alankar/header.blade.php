<!-- Loader -->
    
    
     <div id="app">
        <header class="w-full font-sans bg-white sticky top-0 z-40" data-search-api="{{ route('api.v1.products') }}">
    <style>
        @media (min-width: 1440px) {
            .storefront-header-row {
                display: grid;
                grid-template-columns: 1fr minmax(0, 42rem) 1fr;
            }
            .storefront-header-row > :first-child {
                display: contents;
            }
            .storefront-header-row > :last-child {
                justify-self: end;
            }
            #header2-desktop-search-wrapper { width: 100%; }
        }
    </style>
    <!-- Desktop Header Layout (Visible on lg and above) -->
    <div class="hidden lg:block">
        <div class="storefront-header-row flex flex-wrap items-center justify-between gap-4 px-4 py-3 mx-auto lg:px-10">

            <div class="flex flex-1 items-center gap-4 min-w-[300px]">
                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}" class="brand-header-lockup">
                        <img src="{{ asset('assets/gopinath-alankar/brand-monogram.png') }}" width="42" height="42" alt="">
                        <span class="brand-header-name">Gopinath<br>Alankar</span>
                    </a>
                </div>

                <div class="relative flex-1 max-w-2xl mx-auto" id="header2-desktop-search-wrapper">
                    <input id="header2-desktop-search-input" data-catalogue="{{ route('gopinath-alankar.catalogue', ['selection' => 'jewellery']) }}" type="text" aria-label="Search for jewellery designs"
                        placeholder="Search for Rings, Earrings, Bangles, Necklaces..."
                        class="w-full rounded-full border border-[#E8E2D9] bg-[#FAF7F2]/60 py-2.5 pl-5 pr-14 text-sm text-gray-800 placeholder-stone-400 outline-none focus:border-[#7A141A] focus:bg-white focus:ring-2 focus:ring-[#7A141A]/15 transition-all" />
                    <button type="button" aria-label="Search"
                        class="absolute top-0 bottom-0 right-0 flex items-center justify-center px-6 text-white transition-opacity bg-gradient-to-r from-[#7A141A] via-[#900000] to-[#7A141A] rounded-r-full hover:opacity-95 shadow-xs">
                        <i class="flex text-base fi fi-rr-search"></i>
                    </button>
                    <div id="header2-desktop-search-dropdown"
                        class="absolute hidden w-full mt-2 overflow-hidden bg-white border border-[#E8E2D9] shadow-xl rounded-2xl z-[999]">
                        <div id="header2-desktop-search-loading" class="hidden p-4 text-sm text-stone-500 font-sans">
                            <i class="flex fi fi-rr-spinner animate-spin mr-2"></i> Searching jewellery designs...
                        </div>
                        <div id="header2-desktop-search-no-results" class="hidden p-4 text-sm text-stone-500 font-sans">
                            No designs found matching your search.
                        </div>
                        <div id="header2-desktop-search-results" class="overflow-y-auto max-h-80"></div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-4 sm:gap-6">

                <div class="items-center hidden gap-3 md:flex font-sans">
                    <a href="{{ route('schemes.index') }}"
                        class="relative flex items-center gap-2 border border-amber-300/80 rounded-full bg-amber-50/50 px-4 py-2 text-xs font-semibold text-amber-950 shadow-xs hover:bg-amber-100 hover:border-amber-400 transition-all">
                        <span
                            class="absolute -top-2 -right-1 bg-gradient-to-r from-amber-500 to-[#C5A459] text-[8px] text-white px-2 py-0.5 rounded-full uppercase tracking-wider font-bold shadow-xs">Scheme</span>
                        <i class="flex text-sm text-amber-700 fi fi-rr-box"></i> Gold Purchase Plan
                    </a>

                    <a href="{{ route('gopinath-alankar.store-locator') }}"
                        class="flex items-center gap-1.5 border border-stone-200 rounded-full px-4 py-2 text-xs font-semibold text-stone-700 hover:bg-stone-100/70 hover:border-stone-300 transition-all">
                        <i class="flex text-sm text-stone-600 fi fi-rr-shop"></i> Stores
                    </a>

                    
                    @include('gopinath-alankar.account-link')
                </div>

                

            </div>
        </div>

        <!-- Modern Navigation Bar (Clean Font & Pill View on Hover) -->
        <nav
            class="relative justify-center hidden px-4 lg:px-8 mx-auto z-100 lg:flex items-center gap-1.5 py-1.5 bg-white w-full border-b border-stone-200/60 font-sans">

            <!-- All Jewellery -->
            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'jewellery']) }}"
                class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border border-transparent hover:border-red-100 hover:bg-red-50 text-sm font-medium text-stone-700 hover:text-[#7A141A] transition-all duration-200 group">
                <i
                    class="flex fi fi-rr-sparkles text-[#C5A459] text-xs transition-transform duration-200 group-hover:scale-110"></i>
                <span>All Jewellery</span>
            </a>

            <!-- Gold with Megamenu -->
            <div class="nav-item group">
                <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold']) }}"
                    class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border border-transparent group-hover:border-red-100 group-hover:bg-red-50 text-sm font-medium text-stone-700 group-hover:text-[#7A141A] transition-all duration-200">
                    <i
                        class="flex fi fi-rr-coins text-[#C5A459] text-xs transition-transform duration-200 group-hover:scale-110"></i>
                    <span>Gold</span>
                    <svg class="w-3.5 h-3.5 ml-0.5 text-stone-400 group-hover:text-[#7A141A] transition-transform duration-200 group-hover:rotate-180"
                        fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg>
                </a>
                <!-- Gold Megamenu -->
                <div class="absolute left-0 flex justify-center w-full pointer-events-none top-full megamenu">
                    <div
                        class="w-full max-w-6xl p-8 bg-white/98 backdrop-blur-xl border border-stone-200/80 shadow-2xl rounded-b-3xl pointer-events-auto">
                        <div class="grid grid-cols-4 gap-8">

                            

                                                            <div>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-earrings']) }}"
                                        class="block pb-2 mb-2 text-sm font-semibold text-stone-900 border-b border-stone-200 hover:text-[#7A141A] transition-colors">Earrings
                                    </a>
                                    <ul class="space-y-1.5">

                                        
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-earrings/chandbali-earrings']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Chandbali</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-earrings/hangings']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Hanging</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-earrings/hoops-earrings']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Hoops And Bali</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-earrings/Jhumkas']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Jhumki</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-earrings/kaan']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Karna Ful</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-earrings/studs']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Studs</a>
                                            </li>
                                        
                                    </ul>
                                </div>
                                                            <div>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-bangles']) }}"
                                        class="block pb-2 mb-2 text-sm font-semibold text-stone-900 border-b border-stone-200 hover:text-[#7A141A] transition-colors">Bangles
                                    </a>
                                    <ul class="space-y-1.5">

                                        
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-bangles/bala-bangles']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Bala</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-bangles/chur-bangles']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Chur</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-bangles/hollow-bangles']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Hollow</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-bangles/kangan']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Kangan</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-bangles/sankha']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Sankha</a>
                                            </li>
                                        
                                    </ul>
                                </div>
                                                            <div>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-necklace']) }}"
                                        class="block pb-2 mb-2 text-sm font-semibold text-stone-900 border-b border-stone-200 hover:text-[#7A141A] transition-colors">Necklace
                                    </a>
                                    <ul class="space-y-1.5">

                                        
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-necklace/choker']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Choker</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-necklace/long']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Long</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-necklace/semi-long']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Semi Long</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-necklace/short']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Short</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-necklace/tie-set']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Tie Set</a>
                                            </li>
                                        
                                    </ul>
                                </div>
                                                            <div>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-rings']) }}"
                                        class="block pb-2 mb-2 text-sm font-semibold text-stone-900 border-b border-stone-200 hover:text-[#7A141A] transition-colors">Rings
                                    </a>
                                    <ul class="space-y-1.5">

                                        
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-rings/casual-wear']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Casual Wear</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-rings/daily-wear']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Daily Wear</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-rings/men-gold-rings']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">For Men</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-rings/office-wear']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Office Wear</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-rings/party-wear']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Party Wear</a>
                                            </li>
                                        
                                    </ul>
                                </div>
                                                            <div>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-mangalsutra']) }}"
                                        class="block pb-2 mb-2 text-sm font-semibold text-stone-900 border-b border-stone-200 hover:text-[#7A141A] transition-colors">Mangalsutra
                                    </a>
                                    <ul class="space-y-1.5">

                                        
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-mangalsutra/dailywear']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Daily Wear</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-mangalsutra/long-mangalsutra']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Long</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-mangalsutra/semilong']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Semi Long</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-mangalsutra/short-mangalsutra']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Short</a>
                                            </li>
                                        
                                    </ul>
                                </div>
                                                            <div>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/chain']) }}"
                                        class="block pb-2 mb-2 text-sm font-semibold text-stone-900 border-b border-stone-200 hover:text-[#7A141A] transition-colors">Chain
                                    </a>
                                    <ul class="space-y-1.5">

                                        
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/chain/men-gold']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Chains For Men</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/chain/fancy']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Fancy Chain</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/chain/pendents']) }}"
                                                    class="text-xs text-stone-600 capitalize transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Pendent</a>
                                            </li>
                                        
                                    </ul>
                                </div>
                                                            <div>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/bracelet']) }}"
                                        class="block pb-2 mb-2 text-sm font-semibold text-stone-900 border-b border-stone-200 hover:text-[#7A141A] transition-colors">Bracelet
                                    </a>
                                    <ul class="space-y-1.5">

                                        
                                        
                                    </ul>
                                </div>
                                                            <div>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-coins']) }}"
                                        class="block pb-2 mb-2 text-sm font-semibold text-stone-900 border-b border-stone-200 hover:text-[#7A141A] transition-colors">Coins
                                    </a>
                                    <ul class="space-y-1.5">

                                        
                                        
                                    </ul>
                                </div>
                                                    </div>
                        <div class="pt-5 mt-6 border-t border-stone-100">
                            <div class="flex items-center justify-between">
                                <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold']) }}"
                                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#7A141A] hover:text-[#900000] transition-colors">
                                    <span>Explore All Gold Jewellery</span>
                                    <span>→</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Diamond with Megamenu -->
            <div class="nav-item group">
                <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond']) }}"
                    class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border border-transparent group-hover:border-red-100 group-hover:bg-red-50 text-sm font-medium text-stone-700 group-hover:text-[#7A141A] transition-all duration-200">
                    <i
                        class="flex fi fi-rr-gem text-[#C5A459] text-xs transition-transform duration-200 group-hover:scale-110"></i>
                    <span>Diamond</span>
                    <svg class="w-3.5 h-3.5 ml-0.5 text-stone-400 group-hover:text-[#7A141A] transition-transform duration-200 group-hover:rotate-180"
                        fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg>
                </a>
                <!-- Diamond Megamenu -->
                <div class="absolute left-0 flex justify-center w-screen top-full megamenu">
                    <div
                        class="w-full max-w-6xl p-8 bg-white/98 backdrop-blur-xl border border-stone-200/80 shadow-2xl rounded-b-3xl">
                        <div class="grid grid-cols-4 gap-8">



                            
                                                            <div>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-rings']) }}"
                                        class="block pb-2 mb-2 text-sm font-semibold text-stone-900 border-b border-stone-200 hover:text-[#7A141A] transition-colors">Rings
                                    </a>
                                    <ul class="space-y-1.5">
                                        
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-rings/men']) }}"
                                                    class="text-xs text-stone-600 transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">For Men</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-rings/officewear']) }}"
                                                    class="text-xs text-stone-600 transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Office Wear</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-rings/partywear']) }}"
                                                    class="text-xs text-stone-600 transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Party Wear</a>
                                            </li>
                                                                            </ul>
                                </div>
                                                            <div>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-bangles']) }}"
                                        class="block pb-2 mb-2 text-sm font-semibold text-stone-900 border-b border-stone-200 hover:text-[#7A141A] transition-colors">Bangles
                                    </a>
                                    <ul class="space-y-1.5">
                                        
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-bangles/office-wear-bangles']) }}"
                                                    class="text-xs text-stone-600 transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Office Wear</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-bangles/party-wear-bangles']) }}"
                                                    class="text-xs text-stone-600 transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Party Wear</a>
                                            </li>
                                                                            </ul>
                                </div>
                                                            <div>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-earrings']) }}"
                                        class="block pb-2 mb-2 text-sm font-semibold text-stone-900 border-b border-stone-200 hover:text-[#7A141A] transition-colors">Earrings
                                    </a>
                                    <ul class="space-y-1.5">
                                        
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-earrings/hanging-earrings']) }}"
                                                    class="text-xs text-stone-600 transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Hanging</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-earrings/stud-earrings']) }}"
                                                    class="text-xs text-stone-600 transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">STUDS</a>
                                            </li>
                                                                            </ul>
                                </div>
                                                            <div>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-necklace']) }}"
                                        class="block pb-2 mb-2 text-sm font-semibold text-stone-900 border-b border-stone-200 hover:text-[#7A141A] transition-colors">Necklace
                                    </a>
                                    <ul class="space-y-1.5">
                                        
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-necklace/party-wear-necklace']) }}"
                                                    class="text-xs text-stone-600 transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Party Wear</a>
                                            </li>
                                                                            </ul>
                                </div>
                                                            <div>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-bracelet']) }}"
                                        class="block pb-2 mb-2 text-sm font-semibold text-stone-900 border-b border-stone-200 hover:text-[#7A141A] transition-colors">Bracelet
                                    </a>
                                    <ul class="space-y-1.5">
                                        
                                                                            </ul>
                                </div>
                                                            <div>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-mangalsutra']) }}"
                                        class="block pb-2 mb-2 text-sm font-semibold text-stone-900 border-b border-stone-200 hover:text-[#7A141A] transition-colors">Mangalsutra
                                    </a>
                                    <ul class="space-y-1.5">
                                        
                                                                            </ul>
                                </div>
                                                            <div>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-pendant']) }}"
                                        class="block pb-2 mb-2 text-sm font-semibold text-stone-900 border-b border-stone-200 hover:text-[#7A141A] transition-colors">Diamond Pendant
                                    </a>
                                    <ul class="space-y-1.5">
                                        
                                                                            </ul>
                                </div>
                                                            <div>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-nosepin']) }}"
                                        class="block pb-2 mb-2 text-sm font-semibold text-stone-900 border-b border-stone-200 hover:text-[#7A141A] transition-colors">Nosepin
                                    </a>
                                    <ul class="space-y-1.5">
                                        
                                                                            </ul>
                                </div>
                                                    </div>
                        <div class="pt-5 mt-6 border-t border-stone-100">
                            <div class="flex items-center space-x-6">
                                <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond']) }}"
                                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#7A141A] hover:text-[#900000] transition-colors">
                                    <span>All Diamonds</span> <span>→</span>
                                </a>
                                <a href="{{ route('gopinath-alankar.diamond-guide') }}"
                                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-600 hover:text-[#7A141A] transition-colors">
                                    <span>Diamond Guide</span> <span>→</span>
                                </a>
                                <a href="{{ route('custom-design') }}"
                                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-600 hover:text-[#7A141A] transition-colors">
                                    <span>Custom Design</span> <span>→</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Silver with Megamenu -->
            <div class="nav-item group">
                <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'silver']) }}"
                    class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border border-transparent group-hover:border-red-100 group-hover:bg-red-50 text-sm font-medium text-stone-700 group-hover:text-[#7A141A] transition-all duration-200">
                    <i
                        class="flex fi fi-rr-spiral text-stone-400 group-hover:text-[#C5A459] text-xs transition-transform duration-200 group-hover:scale-110"></i>
                    <span>Silver</span>
                    <svg class="w-3.5 h-3.5 ml-0.5 text-stone-400 group-hover:text-[#7A141A] transition-transform duration-200 group-hover:rotate-180"
                        fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg>
                </a>
                <!-- Silver Megamenu -->
                <div class="absolute left-0 flex justify-center w-screen top-full megamenu">
                    <div
                        class="w-full max-w-6xl p-8 bg-white/98 backdrop-blur-xl border border-stone-200/80 shadow-2xl rounded-b-3xl">
                        <div class="grid grid-cols-4 gap-8">


                                                                                        <div>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'silver/men-silver']) }}"
                                        class="block pb-2 mb-2 text-sm font-semibold text-stone-900 border-b border-stone-200 hover:text-[#7A141A] transition-colors">For Men
                                    </a>
                                    <ul class="space-y-1.5">
                                        
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'silver/men-silver/kada']) }}"
                                                    class="text-xs text-stone-600 transition-colors hover:text-[#7A141A] block py-0.5 hover:translate-x-1 transition-transform">Kada</a>
                                            </li>
                                                                            </ul>
                                </div>
                                                            <div>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'silver/silver-coins']) }}"
                                        class="block pb-2 mb-2 text-sm font-semibold text-stone-900 border-b border-stone-200 hover:text-[#7A141A] transition-colors">Coins
                                    </a>
                                    <ul class="space-y-1.5">
                                        
                                                                            </ul>
                                </div>
                                                            <div>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'silver/kids-silver']) }}"
                                        class="block pb-2 mb-2 text-sm font-semibold text-stone-900 border-b border-stone-200 hover:text-[#7A141A] transition-colors">For Kids
                                    </a>
                                    <ul class="space-y-1.5">
                                        
                                                                            </ul>
                                </div>
                                                            <div>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'silver/silver-gifts']) }}"
                                        class="block pb-2 mb-2 text-sm font-semibold text-stone-900 border-b border-stone-200 hover:text-[#7A141A] transition-colors">Gifts
                                    </a>
                                    <ul class="space-y-1.5">
                                        
                                                                            </ul>
                                </div>
                                                            <div>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'silver/payal']) }}"
                                        class="block pb-2 mb-2 text-sm font-semibold text-stone-900 border-b border-stone-200 hover:text-[#7A141A] transition-colors">Payal
                                    </a>
                                    <ul class="space-y-1.5">
                                        
                                                                            </ul>
                                </div>
                                                            <div>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'silver/toe-rings']) }}"
                                        class="block pb-2 mb-2 text-sm font-semibold text-stone-900 border-b border-stone-200 hover:text-[#7A141A] transition-colors">Toe-Rings
                                    </a>
                                    <ul class="space-y-1.5">
                                        
                                                                            </ul>
                                </div>
                                                            <div>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'silver/silver-utensils']) }}"
                                        class="block pb-2 mb-2 text-sm font-semibold text-stone-900 border-b border-stone-200 hover:text-[#7A141A] transition-colors">Utensils
                                    </a>
                                    <ul class="space-y-1.5">
                                        
                                                                            </ul>
                                </div>
                                                            <div>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'silver/silver-rakhi']) }}"
                                        class="block pb-2 mb-2 text-sm font-semibold text-stone-900 border-b border-stone-200 hover:text-[#7A141A] transition-colors">Rakhi
                                    </a>
                                    <ul class="space-y-1.5">
                                        
                                                                            </ul>
                                </div>
                            
                        </div>
                        <div class="pt-5 mt-6 border-t border-stone-100">
                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'silver']) }}"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#7A141A] hover:text-[#900000] transition-colors">
                                <span>Explore All Silver Jewellery</span>
                                <span>→</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Our Collection with Dropdown -->
                            <div class="nav-item group relative">
                    <a href="#"
                        class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border border-transparent group-hover:border-red-100 group-hover:bg-red-50 text-sm font-medium text-stone-700 group-hover:text-[#7A141A] transition-all duration-200">
                        <i
                            class="flex fi fi-rr-crown text-[#C5A459] text-xs transition-transform duration-200 group-hover:scale-110"></i>
                        <span>Collections</span>
                        <svg class="w-3.5 h-3.5 ml-0.5 text-stone-400 group-hover:text-[#7A141A] transition-transform duration-200 group-hover:rotate-180"
                            fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </a>
                    <!-- Collections Dropdown -->
                    <div
                        class="absolute left-0 bg-white/98 backdrop-blur-xl border border-stone-200/80 shadow-2xl megamenu top-full w-64 rounded-b-2xl">
                        <div class="p-5">
                            <ul class="space-y-1.5">
                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'ameyaa-collection']) }}"
                                            class="block py-1.5 px-3 rounded-lg text-stone-700 hover:bg-red-50/60 hover:text-[#7A141A] transition-colors text-xs font-medium">Ameyaa</a>
                                    </li>
                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'arka-collection']) }}"
                                            class="block py-1.5 px-3 rounded-lg text-stone-700 hover:bg-red-50/60 hover:text-[#7A141A] transition-colors text-xs font-medium">Arka</a>
                                    </li>
                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'shagun-collection']) }}"
                                            class="block py-1.5 px-3 rounded-lg text-stone-700 hover:bg-red-50/60 hover:text-[#7A141A] transition-colors text-xs font-medium">Shagun</a>
                                    </li>
                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'tihar-collection']) }}"
                                            class="block py-1.5 px-3 rounded-lg text-stone-700 hover:bg-red-50/60 hover:text-[#7A141A] transition-colors text-xs font-medium">Tihar</a>
                                    </li>
                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'zivah-collection']) }}"
                                            class="block py-1.5 px-3 rounded-lg text-stone-700 hover:bg-red-50/60 hover:text-[#7A141A] transition-colors text-xs font-medium">Zivah</a>
                                    </li>
                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'arghya-collection']) }}"
                                            class="block py-1.5 px-3 rounded-lg text-stone-700 hover:bg-red-50/60 hover:text-[#7A141A] transition-colors text-xs font-medium">Arghya</a>
                                    </li>
                                                            </ul>
                        </div>
                    </div>
                </div>
            
            <!-- Gifts with Megamenu -->
            <div class="nav-item group relative">
                <a href="#"
                    class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border border-transparent group-hover:border-red-100 group-hover:bg-red-50 text-sm font-medium text-stone-700 group-hover:text-[#7A141A] transition-all duration-200">
                    <i
                        class="flex fi fi-rr-gift text-[#C5A459] text-xs transition-transform duration-200 group-hover:scale-110"></i>
                    <span>Gifts</span>
                    <svg class="w-3.5 h-3.5 ml-0.5 text-stone-400 group-hover:text-[#7A141A] transition-transform duration-200 group-hover:rotate-180"
                        fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg>
                </a>
                <!-- Gifts Dropdown -->
                <div
                    class="absolute left-0 bg-white/98 backdrop-blur-xl border border-stone-200/80 shadow-2xl megamenu top-full w-64 rounded-b-2xl">
                    <div class="p-5">
                                                <ul class="space-y-1.5">
                                                            <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gifts/corporate-gifts']) }}"
                                        class="block py-1.5 px-3 rounded-lg text-stone-700 hover:bg-red-50/60 hover:text-[#7A141A] transition-colors text-xs font-medium">Corporate Gifts</a>
                                </li>
                                                            <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gifts/fathers-day-gifts']) }}"
                                        class="block py-1.5 px-3 rounded-lg text-stone-700 hover:bg-red-50/60 hover:text-[#7A141A] transition-colors text-xs font-medium">Father&#039;s Day Gift</a>
                                </li>
                                                            <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gifts/raksha-bandhan-gifts']) }}"
                                        class="block py-1.5 px-3 rounded-lg text-stone-700 hover:bg-red-50/60 hover:text-[#7A141A] transition-colors text-xs font-medium">Raksha Bandhan Gifts</a>
                                </li>
                                                            <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gifts/valentines-day-gifts']) }}"
                                        class="block py-1.5 px-3 rounded-lg text-stone-700 hover:bg-red-50/60 hover:text-[#7A141A] transition-colors text-xs font-medium">Valentine&#039;s Day Gifts</a>
                                </li>
                                                    </ul>
                    </div>
                </div>
            </div>

            <!-- Custom Jewellery -->
            <a href="{{ route('custom-design') }}"
                class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border border-transparent hover:border-red-100 hover:bg-red-50 text-sm font-medium text-stone-700 hover:text-[#7A141A] transition-all duration-200 group">
                <i
                    class="flex fi fi-rr-magic-wand text-[#C5A459] text-xs transition-transform duration-200 group-hover:scale-110"></i>
                <span>Custom Jewellery</span>
            </a>
        </nav>


    </div>

    <!-- Mobile Header Layout (Visible on lg and below) -->
    <div class="lg:hidden block bg-white">


        <!-- Row 1: Top Bar (Menu Button, Logo, Action Icons) -->
        <div class="flex items-center justify-between px-4 py-2 bg-white">
            <!-- Left side: Menu and Logo side-by-side -->
            <div class="flex items-center gap-3">
                <button onclick="toggleMobileDrawer(true)"
                    class="flex items-center justify-center w-10 h-10 rounded-full text-gray-700 hover:bg-gray-100 active:scale-95 transition-all"
                    aria-label="Open Menu">
                    <i class="flex fi fi-rr-menu-burger text-lg"></i>
                </button>
                <a href="{{ route('home') }}" class="block">
                    <img src="{{ asset('assets/gopinath-alankar/brand-monogram.png') }}" alt="Gopinath Alankar"
                        class="object-contain w-14 h-auto">
                </a>
            </div>

            <!-- Right side: Wishlist, Profile, Stores -->
            <div class="flex items-center gap-1">
                

                <button type="button" onclick="toggleMobileSearch(true)"
                    class="flex items-center justify-center w-9 h-9 text-stone-700 hover:text-[#C5A459] active:scale-95 transition-all"
                    aria-label="Search products">
                    <i class="flex fi fi-rr-search text-lg flex"></i>
                </button>
                @include('gopinath-alankar.account-link', ['compactAccountLink' => true])
            </div>
        </div>

        <!-- Mobile Search Modal (Overlay) -->
        <div id="mobileSearchModal"
            class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-md transition-opacity duration-300 opacity-0">
            <div
                class="bg-white rounded-b-3xl shadow-xl transform -translate-y-full transition-transform duration-300">
                <div class="p-5">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-bold text-gray-800">Search Products</h3>
                        <button type="button" onclick="toggleMobileSearch(false)" aria-label="Close search"
                            class="flex items-center justify-center w-8 h-8 rounded-full bg-gray-100 text-gray-500 hover:bg-gray-200 active:scale-95 transition-all">
                            <i class="flex fi fi-rr-cross text-[10px]"></i>
                        </button>
                    </div>

                    <form action="{{ route('gopinath-alankar.catalogue', ['selection' => 'jewellery']) }}" method="GET" class="relative flex items-center mb-6"
                        id="header2-mobile-search-wrapper">
                        <input type="text" id="mobileSearchInput" name="q" aria-label="Search for jewellery products"
                            placeholder="Search for Rings, Earrings, Bangles..."
                            class="w-full rounded-full border border-[#E8E2D9] bg-[#FAF7F2]/60 py-3 pl-5 pr-14 text-sm text-gray-800 placeholder-stone-400 outline-none focus:border-[#7A141A] focus:bg-white focus:ring-2 focus:ring-[#7A141A]/15 transition-all" />
                        <button type="submit" aria-label="Submit search query"
                            class="absolute top-0 bottom-0 right-0 flex items-center justify-center px-5 text-white transition-opacity bg-gradient-to-r from-[#7A141A] via-[#900000] to-[#7A141A] rounded-r-full hover:opacity-95">
                            <i class="flex fi fi-rr-search"></i>
                        </button>
                        <div id="header2-mobile-search-dropdown"
                            class="absolute hidden w-full top-full mt-1 overflow-hidden bg-white border border-[#E8E2D9] shadow-xl rounded-2xl z-[100]">
                            <div id="header2-mobile-search-loading"
                                class="hidden p-3 text-sm text-stone-500 font-sans">
                                <i class="flex fi fi-rr-spinner animate-spin mr-1"></i> Searching...
                            </div>
                            <div id="header2-mobile-search-no-results"
                                class="hidden p-3 text-sm text-stone-500 font-sans">
                                No results found
                            </div>
                            <div id="header2-mobile-search-results" class="overflow-y-auto max-h-80"></div>
                        </div>
                    </form>

                    <div class="mb-4">
                        <span class="text-xs font-bold text-stone-400 uppercase tracking-wider block mb-2">Trending
                            Searches</span>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'jewellery', 'q' => 'Gold Ring']) }}"
                                class="text-xs font-medium text-stone-800 bg-[#FAF7F2] border border-[#E8E2D9] px-3 py-1.5 rounded-full hover:bg-amber-50 hover:border-[#C5A459] transition-colors">Gold
                                Rings</a>
                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'jewellery', 'q' => 'Diamond Earrings']) }}"
                                class="text-xs font-medium text-stone-800 bg-[#FAF7F2] border border-[#E8E2D9] px-3 py-1.5 rounded-full hover:bg-amber-50 hover:border-[#C5A459] transition-colors">Diamond
                                Earrings</a>
                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'jewellery', 'q' => 'Bangles']) }}"
                                class="text-xs font-medium text-stone-800 bg-[#FAF7F2] border border-[#E8E2D9] px-3 py-1.5 rounded-full hover:bg-amber-50 hover:border-[#C5A459] transition-colors">Bangles</a>
                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'jewellery', 'q' => 'Solitaires']) }}"
                                class="text-xs font-medium text-stone-800 bg-[#FAF7F2] border border-[#E8E2D9] px-3 py-1.5 rounded-full hover:bg-amber-50 hover:border-[#C5A459] transition-colors">Solitaires</a>
                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'jewellery', 'q' => 'Mangalsutra']) }}"
                                class="text-xs font-medium text-stone-800 bg-[#FAF7F2] border border-[#E8E2D9] px-3 py-1.5 rounded-full hover:bg-amber-50 hover:border-[#C5A459] transition-colors">Mangalsutras</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Sidebar Navigation Drawer -->
        <div id="mobileDrawer"
            class="fixed inset-0 z-[99999] hidden bg-black/60 backdrop-blur-xs transition-opacity duration-300 opacity-0">
            <!-- Drawer backdrop clicking closes it -->
            <div class="absolute inset-0" onclick="toggleMobileDrawer(false)"></div>

            <!-- Drawer Content Container -->
            <div
                class="relative flex flex-col w-[85vw] max-w-[320px] h-full bg-white shadow-2xl transform -translate-x-full transition-transform duration-300 z-[1000]">
                <!-- Drawer Header -->
                <div class="flex items-center justify-between p-4 border-b border-gray-100">
                    <a href="{{ route('home') }}">
                        <img src="{{ asset('assets/gopinath-alankar/brand-monogram.png') }}" alt="Gopinath Alankar"
                            class="object-contain w-14 h-auto">
                    </a>
                    <button onclick="toggleMobileDrawer(false)"
                        class="flex items-center justify-center w-8 h-8 rounded-full bg-gray-100 text-gray-500 hover:bg-gray-200 active:scale-95 transition-all">
                        <i class="flex fi fi-rr-cross text-[10px]"></i>
                    </button>
                </div>

                <!-- Drawer Body (Scrollable) -->
                <div class="flex-1 overflow-y-auto py-4">
                    <!-- Quick Actions / Promoted Items -->
                    <div class="grid grid-cols-2 gap-2 px-4 mb-4">
                        <a href="{{ route('schemes.index') }}"
                            class="relative flex items-center justify-center gap-2 border border-amber-200/80 rounded-xl bg-amber-50/50 py-3 text-xs font-bold text-amber-950 hover:bg-amber-100 transition-colors shadow-xs">
                            <span
                                class="absolute -top-2 -right-1 bg-gradient-to-r from-amber-500 to-[#C5A459] text-[8px] text-white px-1.5 py-0.5 rounded-full uppercase font-bold tracking-wider">Scheme</span>
                            <i class="flex fi fi-rr-box text-sm text-amber-700"></i> Gold Purchase Plan
                        </a>
                        <a href="{{ route('gopinath-alankar.store-locator') }}"
                            class="flex items-center justify-center gap-2 border border-stone-200 rounded-xl bg-stone-50/50 py-3 text-xs font-bold text-stone-800 hover:bg-stone-100 transition-colors shadow-xs">
                            <i class="flex fi fi-rr-shop text-sm text-stone-600"></i> Stores
                        </a>
                    </div>

                    <!-- Navigation List with Accordion Dropdowns -->
                    <div class="border-t border-gray-100">

                        <!-- All Jewellery -->
                        <div class="border-b border-gray-100">
                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'jewellery']) }}"
                                class="flex items-center justify-between w-full py-3.5 px-5 text-sm font-semibold text-gray-800 hover:bg-gray-50 transition-colors">
                                <span class="flex items-center gap-2"><i
                                        class="flex fi fi-rr-sparkles text-[#C5A459]"></i>
                                    ALL JEWELLERY</span>
                            </a>
                        </div>

                        <!-- Gold Mobile Dropdown -->
                        <div class="border-b border-gray-100">
                            <button onclick="toggleDrawerSubmenu('submenu-gold', this)"
                                class="flex items-center justify-between w-full py-3.5 px-5 text-sm font-semibold text-gray-800 hover:bg-gray-50 transition-colors">
                                <span class="flex items-center gap-2"><i
                                        class="flex fi fi-rr-diamond text-[#C5A459]"></i> <a
                                        href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold']) }}"
                                        onclick="event.stopPropagation();">GOLD</a></span>
                                <i
                                    class="fi fi-rr-angle-small-down text-gray-400 transition-transform duration-200"></i>
                            </button>
                            <div id="submenu-gold" class="hidden bg-amber-50/30 pl-8 pr-4 py-2">
                                <div class="space-y-3">
                                                                                                                <div>
                                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-earrings']) }}"
                                                class="font-semibold text-xs text-gray-800 hover:text-[#7A141A] block mb-1 capitalize">Earrings</a>
                                            <ul class="pl-3 space-y-1 text-[11px]">
                                                                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-earrings/chandbali-earrings']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Chandbali</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-earrings/hangings']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Hanging</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-earrings/hoops-earrings']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Hoops And Bali</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-earrings/Jhumkas']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Jhumki</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-earrings/kaan']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Karna ful</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-earrings/studs']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Studs</a>
                                                    </li>
                                                                                            </ul>
                                        </div>
                                                                            <div>
                                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-bangles']) }}"
                                                class="font-semibold text-xs text-gray-800 hover:text-[#7A141A] block mb-1 capitalize">Bangles</a>
                                            <ul class="pl-3 space-y-1 text-[11px]">
                                                                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-bangles/bala-bangles']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Bala</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-bangles/chur-bangles']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Chur</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-bangles/hollow-bangles']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Hollow</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-bangles/kangan']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Kangan</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-bangles/sankha']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Sankha</a>
                                                    </li>
                                                                                            </ul>
                                        </div>
                                                                            <div>
                                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-necklace']) }}"
                                                class="font-semibold text-xs text-gray-800 hover:text-[#7A141A] block mb-1 capitalize">Necklace</a>
                                            <ul class="pl-3 space-y-1 text-[11px]">
                                                                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-necklace/choker']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Choker</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-necklace/long']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Long</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-necklace/semi-long']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Semi Long</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-necklace/short']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Short</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-necklace/tie-set']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Tie Set</a>
                                                    </li>
                                                                                            </ul>
                                        </div>
                                                                            <div>
                                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-rings']) }}"
                                                class="font-semibold text-xs text-gray-800 hover:text-[#7A141A] block mb-1 capitalize">Rings</a>
                                            <ul class="pl-3 space-y-1 text-[11px]">
                                                                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-rings/casual-wear']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Casual Wear</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-rings/daily-wear']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Daily Wear</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-rings/men-gold-rings']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">For Men</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-rings/office-wear']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Office Wear</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-rings/party-wear']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Party Wear</a>
                                                    </li>
                                                                                            </ul>
                                        </div>
                                                                            <div>
                                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-mangalsutra']) }}"
                                                class="font-semibold text-xs text-gray-800 hover:text-[#7A141A] block mb-1 capitalize">Mangalsutra</a>
                                            <ul class="pl-3 space-y-1 text-[11px]">
                                                                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-mangalsutra/dailywear']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">DAILY WEAR</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-mangalsutra/long-mangalsutra']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Long</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-mangalsutra/semilong']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Semi Long</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-mangalsutra/short-mangalsutra']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Short</a>
                                                    </li>
                                                                                            </ul>
                                        </div>
                                                                            <div>
                                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/chain']) }}"
                                                class="font-semibold text-xs text-gray-800 hover:text-[#7A141A] block mb-1 capitalize">Chain</a>
                                            <ul class="pl-3 space-y-1 text-[11px]">
                                                                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/chain/men-gold']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Chains For Men</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/chain/fancy']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Fancy Chain</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/chain/pendents']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Pendent</a>
                                                    </li>
                                                                                            </ul>
                                        </div>
                                                                            <div>
                                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/bracelet']) }}"
                                                class="font-semibold text-xs text-gray-800 hover:text-[#7A141A] block mb-1 capitalize">Bracelet</a>
                                            <ul class="pl-3 space-y-1 text-[11px]">
                                                                                                                                            </ul>
                                        </div>
                                                                            <div>
                                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-coins']) }}"
                                                class="font-semibold text-xs text-gray-800 hover:text-[#7A141A] block mb-1 capitalize">Coins</a>
                                            <ul class="pl-3 space-y-1 text-[11px]">
                                                                                                                                            </ul>
                                        </div>
                                                                    </div>
                            </div>
                        </div>

                        <!-- Diamond Mobile Dropdown -->
                        <div class="border-b border-gray-100">
                            <button onclick="toggleDrawerSubmenu('submenu-diamond', this)"
                                class="flex items-center justify-between w-full py-3.5 px-5 text-sm font-semibold text-gray-800 hover:bg-gray-50 transition-colors">
                                <span class="flex items-center gap-2"><i class="flex fi fi-rr-gem text-[#C5A459]"></i>
                                    <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond']) }}"
                                        onclick="event.stopPropagation();">DIAMOND</a></span>
                                <i
                                    class="fi fi-rr-angle-small-down text-gray-400 transition-transform duration-200"></i>
                            </button>
                            <div id="submenu-diamond" class="hidden bg-amber-50/30 pl-8 pr-4 py-2">
                                <div class="space-y-3">
                                                                                                                <div>
                                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-rings']) }}"
                                                class="font-semibold text-xs text-gray-800 hover:text-[#7A141A] block mb-1 capitalize">Rings</a>
                                            <ul class="pl-3 space-y-1 text-[11px]">
                                                                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-rings/men']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">For Men</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-rings/officewear']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Office Wear</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-rings/partywear']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Party Wear</a>
                                                    </li>
                                                                                            </ul>
                                        </div>
                                                                            <div>
                                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-bangles']) }}"
                                                class="font-semibold text-xs text-gray-800 hover:text-[#7A141A] block mb-1 capitalize">Bangles</a>
                                            <ul class="pl-3 space-y-1 text-[11px]">
                                                                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-bangles/office-wear-bangles']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Office Wear</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-bangles/party-wear-bangles']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Party Wear</a>
                                                    </li>
                                                                                            </ul>
                                        </div>
                                                                            <div>
                                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-earrings']) }}"
                                                class="font-semibold text-xs text-gray-800 hover:text-[#7A141A] block mb-1 capitalize">Earrings</a>
                                            <ul class="pl-3 space-y-1 text-[11px]">
                                                                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-earrings/hanging-earrings']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Hanging</a>
                                                    </li>
                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-earrings/stud-earrings']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">STUDS</a>
                                                    </li>
                                                                                            </ul>
                                        </div>
                                                                            <div>
                                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-necklace']) }}"
                                                class="font-semibold text-xs text-gray-800 hover:text-[#7A141A] block mb-1 capitalize">Necklace</a>
                                            <ul class="pl-3 space-y-1 text-[11px]">
                                                                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-necklace/party-wear-necklace']) }}"
                                                            class="text-gray-500 hover:text-[#7A141A] block py-0.5 capitalize">Party Wear</a>
                                                    </li>
                                                                                            </ul>
                                        </div>
                                                                            <div>
                                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-bracelet']) }}"
                                                class="font-semibold text-xs text-gray-800 hover:text-[#7A141A] block mb-1 capitalize">Bracelet</a>
                                            <ul class="pl-3 space-y-1 text-[11px]">
                                                                                                                                            </ul>
                                        </div>
                                                                            <div>
                                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-mangalsutra']) }}"
                                                class="font-semibold text-xs text-gray-800 hover:text-[#7A141A] block mb-1 capitalize">Mangalsutra</a>
                                            <ul class="pl-3 space-y-1 text-[11px]">
                                                                                                                                            </ul>
                                        </div>
                                                                            <div>
                                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-pendant']) }}"
                                                class="font-semibold text-xs text-gray-800 hover:text-[#7A141A] block mb-1 capitalize">Diamond Pendant</a>
                                            <ul class="pl-3 space-y-1 text-[11px]">
                                                                                                                                            </ul>
                                        </div>
                                                                            <div>
                                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'diamond/diamond-nosepin']) }}"
                                                class="font-semibold text-xs text-gray-800 hover:text-[#7A141A] block mb-1 capitalize">Nosepin</a>
                                            <ul class="pl-3 space-y-1 text-[11px]">
                                                                                                                                            </ul>
                                        </div>
                                                                    </div>
                            </div>
                        </div>

                        <!-- Silver Mobile Dropdown -->
                        <div class="border-b border-gray-100">
                            <button onclick="toggleDrawerSubmenu('submenu-silver', this)"
                                class="flex items-center justify-between w-full py-3.5 px-5 text-sm font-semibold text-gray-800 hover:bg-gray-50 transition-colors">
                                <span class="flex items-center gap-2"><i
                                        class="flex fi fi-rr-spiral text-[#C5A459]"></i> <a
                                        href="{{ route('gopinath-alankar.catalogue', ['selection' => 'silver']) }}"
                                        onclick="event.stopPropagation();">SILVER</a></span>
                                <i
                                    class="fi fi-rr-angle-small-down text-gray-400 transition-transform duration-200"></i>
                            </button>
                            <div id="submenu-silver" class="hidden bg-amber-50/30 pl-8 pr-4 py-2">
                                <div class="space-y-3">
                                                                                                                <div>
                                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'silver/men-silver']) }}"
                                                class="font-semibold text-xs text-gray-800 hover:text-red-600 block mb-1 capitalize">For Men</a>
                                            <ul class="pl-3 space-y-1 text-[11px]">
                                                                                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'silver/men-silver/kada']) }}"
                                                            class="text-gray-500 hover:text-red-500 block py-0.5 capitalize">Kada</a>
                                                    </li>
                                                                                            </ul>
                                        </div>
                                                                            <div>
                                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'silver/silver-coins']) }}"
                                                class="font-semibold text-xs text-gray-800 hover:text-red-600 block mb-1 capitalize">Coins</a>
                                            <ul class="pl-3 space-y-1 text-[11px]">
                                                                                                                                            </ul>
                                        </div>
                                                                            <div>
                                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'silver/kids-silver']) }}"
                                                class="font-semibold text-xs text-gray-800 hover:text-red-600 block mb-1 capitalize">For Kids</a>
                                            <ul class="pl-3 space-y-1 text-[11px]">
                                                                                                                                            </ul>
                                        </div>
                                                                            <div>
                                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'silver/silver-gifts']) }}"
                                                class="font-semibold text-xs text-gray-800 hover:text-red-600 block mb-1 capitalize">Gifts</a>
                                            <ul class="pl-3 space-y-1 text-[11px]">
                                                                                                                                            </ul>
                                        </div>
                                                                            <div>
                                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'silver/payal']) }}"
                                                class="font-semibold text-xs text-gray-800 hover:text-red-600 block mb-1 capitalize">Payal</a>
                                            <ul class="pl-3 space-y-1 text-[11px]">
                                                                                                                                            </ul>
                                        </div>
                                                                            <div>
                                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'silver/toe-rings']) }}"
                                                class="font-semibold text-xs text-gray-800 hover:text-red-600 block mb-1 capitalize">Toe-Rings</a>
                                            <ul class="pl-3 space-y-1 text-[11px]">
                                                                                                                                            </ul>
                                        </div>
                                                                            <div>
                                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'silver/silver-utensils']) }}"
                                                class="font-semibold text-xs text-gray-800 hover:text-red-600 block mb-1 capitalize">Utensils</a>
                                            <ul class="pl-3 space-y-1 text-[11px]">
                                                                                                                                            </ul>
                                        </div>
                                                                            <div>
                                            <a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'silver/silver-rakhi']) }}"
                                                class="font-semibold text-xs text-gray-800 hover:text-red-600 block mb-1 capitalize">Rakhi</a>
                                            <ul class="pl-3 space-y-1 text-[11px]">
                                                                                                                                            </ul>
                                        </div>
                                                                    </div>
                            </div>
                        </div>

                        <!-- Collections Dropdown -->
                                                    <div class="border-b border-gray-100">
                                <button onclick="toggleDrawerSubmenu('submenu-collections', this)"
                                    class="flex items-center justify-between w-full py-3.5 px-5 text-sm font-semibold text-gray-800 hover:bg-gray-50 transition-colors">
                                    <span class="flex items-center gap-2"><i
                                            class="flex fi fi-rr-crown text-[#C5A459]"></i>
                                        COLLECTIONS</span>
                                    <i
                                        class="fi fi-rr-angle-small-down text-gray-400 transition-transform duration-200"></i>
                                </button>
                                <div id="submenu-collections" class="hidden bg-amber-50/30 pl-8 pr-4 py-2">
                                    <ul class="space-y-1.5 text-xs">
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'ameyaa-collection']) }}"
                                                    class="text-gray-600 hover:text-[#7A141A] block py-1 capitalize">Ameyaa</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'arka-collection']) }}"
                                                    class="text-gray-600 hover:text-[#7A141A] block py-1 capitalize">Arka</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'shagun-collection']) }}"
                                                    class="text-gray-600 hover:text-[#7A141A] block py-1 capitalize">Shagun</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'tihar-collection']) }}"
                                                    class="text-gray-600 hover:text-[#7A141A] block py-1 capitalize">Tihar</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'zivah-collection']) }}"
                                                    class="text-gray-600 hover:text-[#7A141A] block py-1 capitalize">Zivah</a>
                                            </li>
                                                                                    <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'arghya-collection']) }}"
                                                    class="text-gray-600 hover:text-[#7A141A] block py-1 capitalize">Arghya</a>
                                            </li>
                                                                            </ul>
                                </div>
                            </div>
                        
                        <!-- Gifts Dropdown -->
                        <div class="border-b border-gray-100">
                            <button onclick="toggleDrawerSubmenu('submenu-gifts', this)"
                                class="flex items-center justify-between w-full py-3.5 px-5 text-sm font-semibold text-gray-800 hover:bg-gray-50 transition-colors">
                                <span class="flex items-center gap-2"><i
                                        class="flex fi fi-rr-gift text-[#C5A459]"></i> <a
                                        href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gifts']) }}"
                                        onclick="event.stopPropagation();">GIFTS</a></span>
                                <i
                                    class="fi fi-rr-angle-small-down text-gray-400 transition-transform duration-200"></i>
                            </button>
                            <div id="submenu-gifts" class="hidden bg-amber-50/30 pl-8 pr-4 py-2">
                                <ul class="space-y-1.5 text-xs">
                                                                                                                <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gifts/corporate-gifts']) }}"
                                                class="text-gray-600 hover:text-[#7A141A] block py-1 capitalize">Corporate Gifts</a>
                                        </li>
                                                                            <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gifts/fathers-day-gifts']) }}"
                                                class="text-gray-600 hover:text-[#7A141A] block py-1 capitalize">Father&#039;s Day Gift</a>
                                        </li>
                                                                            <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gifts/raksha-bandhan-gifts']) }}"
                                                class="text-gray-600 hover:text-[#7A141A] block py-1 capitalize">Raksha Bandhan Gifts</a>
                                        </li>
                                                                            <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'gifts/valentines-day-gifts']) }}"
                                                class="text-gray-600 hover:text-[#7A141A] block py-1 capitalize">Valentine&#039;s Day Gifts</a>
                                        </li>
                                                                    </ul>
                            </div>
                        </div>

                        <!-- Custom Jewellery -->
                        <div class="border-b border-gray-100">
                            <a href="{{ route('custom-design') }}"
                                class="flex items-center justify-between w-full py-3.5 px-5 text-sm font-semibold text-gray-800 hover:bg-gray-50 transition-colors">
                                <span class="flex items-center gap-2"><i
                                        class="flex fi fi-rr-magic-wand text-[#C5A459]"></i>
                                    CUSTOM JEWELLERY</span>
                            </a>
                        </div>

                        <!-- Gold Purchase Plan -->
                        <div class="border-b border-gray-100">
                            <a href="{{ route('schemes.index') }}"
                                class="flex items-center justify-between w-full py-3.5 px-5 text-sm font-semibold text-gray-800 hover:bg-gray-50 transition-colors">
                                <span class="flex items-center gap-2"><i
                                        class="flex fi fi-rr-notebook text-[#C5A459]"></i>
                                    GOLD PURCHASE PLAN</span>
                            </a>
                        </div>

                        <!-- Store Locator -->
                        <div class="border-b border-gray-100">
                            <a href="{{ route('gopinath-alankar.store-locator') }}"
                                class="flex items-center justify-between w-full py-3.5 px-5 text-sm font-semibold text-gray-800 hover:bg-gray-50 transition-colors">
                                <span class="flex items-center gap-2"><i
                                        class="flex fi fi-rr-marker text-[#C5A459]"></i>
                                    STORE LOCATOR</span>
                            </a>
                        </div>


                    </div>


                </div>

                <!-- Drawer Footer -->
                <div class="p-4 border-t border-gray-100 bg-gray-50">
                    <div class="flex items-center justify-around text-center mb-4 text-xs font-medium text-gray-600">
                        <a href="{{ route('gopinath-alankar.contact') }}"
                            class="hover:text-red-600 flex flex-col items-center gap-1">
                            <i class="flex fi fi-rr-phone-call text-base"></i>
                            <span>Call Support</span>
                        </a>
                        <a href="{{ route('gopinath-alankar.contact') }}"
                            class="hover:text-green-600 flex flex-col items-center gap-1" target="_blank"
                            rel="noopener noreferrer">
                            <i class="flex fi fi-rr-comments text-base text-green-500"></i>
                            <span>Contact</span>
                        </a>
                        <a href="{{ route('gopinath-alankar.store-locator') }}"
                            class="hover:text-red-600 flex flex-col items-center gap-1">
                            <i class="flex fi fi-rr-marker text-base"></i>
                            <span>Find Store</span>
                        </a>
                    </div>
                    <div class="text-[10px] text-center text-gray-400">
                        &copy; {{ date('Y') }} Gopinath Alankar. All rights reserved.
                    </div>
                </div>
            </div>
        </div>
</header>
