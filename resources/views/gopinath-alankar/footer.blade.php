<footer class="site-footer bg-[#FAF8F5] text-stone-700 py-14 px-4 md:px-10 font-sans text-sm relative" style="background:#FAF8F5!important;color:#44403c!important;">
    <!-- Top Brand & Trust Ribbon -->
    <div class="max-w-7xl mx-auto pb-10 mb-10 flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="flex flex-col md:flex-row items-center gap-3 md:gap-4 text-center md:text-left">
            <a href="{{ route('home') }}" class="inline-block">
                <img src="{{ asset('assets/gopinath-alankar/brand-monogram.png') }}" alt="Gopinath Alankar"
                    class="w-16 md:w-20 h-auto mx-auto md:mx-0">
            </a>
            <div class="md:pl-4 text-center md:text-left">
                <h3
                    class="font-serif text-xs sm:text-sm md:text-base font-medium md:font-bold text-stone-600 md:text-stone-900 tracking-wider md:tracking-wide">
                    Gopinath Alankar</h3>
            </div>
        </div>

        <p class="text-sm text-stone-600">Gold, diamond and silver jewellery</p>
    </div>

    <!-- Main Navigation Columns -->
    <div class="grid grid-cols-1 gap-10 pb-10 mx-auto text-center max-w-7xl md:grid-cols-2 lg:grid-cols-5 md:text-left">

        <!-- Column 1: Quick Links -->
        <div>
            <h4 class="font-serif uppercase text-[#7A141A] text-xs tracking-widest font-bold mb-4 pb-2">
                Quick Links</h4>
            <ul class="space-y-2.5 text-stone-600 text-xs">
                <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'jewellery']) }}" class="hover:text-[#7A141A] transition-colors">All
                        Jewellery</a></li>
                <li><a href="{{ route('custom-design') }}"
                        class="hover:text-[#7A141A] transition-colors">Customized Jewellery</a></li>
                <li><a href="{{ route('schemes.index') }}" class="hover:text-[#7A141A] transition-colors">Gold
                        Purchase Plan</a></li>
                <li><a href="{{ route('gopinath-alankar.5-star-promises') }}" class="hover:text-[#7A141A] transition-colors">5-Star
                        Promises</a></li>
                <li><a href="{{ route('gopinath-alankar.jewellery-care') }}" class="hover:text-[#7A141A] transition-colors">Jewellery Care
                        Guide</a></li>
                <li><a href="{{ route('gopinath-alankar.information', ['page' => 'franchise']) }}" class="hover:text-[#7A141A] transition-colors">Franchise
                        Inquiry</a></li>
                <li><a href="{{ route('gopinath-alankar.information', ['page' => 'star-influencer-of-odisha-2026']) }}"
                        class="hover:text-[#7A141A] transition-colors">Star Influencer 2026</a></li>
            </ul>
        </div>

        <!-- Column 2: Company -->
        <div>
            <h4 class="font-serif uppercase text-[#7A141A] text-xs tracking-widest font-bold mb-4 pb-2">
                Company</h4>
            <ul class="space-y-2.5 text-stone-600 text-xs">
                <li><a href="{{ route('gopinath-alankar.about') }}" class="hover:text-[#7A141A] transition-colors">About Us</a></li>
                <li><a href="{{ route('gopinath-alankar.information', ['page' => 'md-message']) }}" class="hover:text-[#7A141A] transition-colors">MD’s Vision</a>
                </li>
                <li><a href="{{ route('gopinath-alankar.information', ['page' => 'awards-and-achievments']) }}"
                        class="hover:text-[#7A141A] transition-colors">Awards & Limelight</a></li>
                <li><a href="{{ route('gopinath-alankar.privacy-policy') }}" class="hover:text-[#7A141A] transition-colors">Privacy
                        Policy</a></li>
                <li><a href="{{ route('gopinath-alankar.terms-and-conditions') }}" class="hover:text-[#7A141A] transition-colors">Terms &
                        Conditions</a></li>
                <li><a href="{{ route('gopinath-alankar.information', ['page' => 'careers']) }}" class="hover:text-[#7A141A] transition-colors">Careers at
                        Gopinath Alankar</a></li>
                <li><a href="{{ route('gopinath-alankar.contact') }}" class="hover:text-[#7A141A] transition-colors">Contact Us</a></li>
            </ul>
        </div>

        <!-- Column 3: Help & Info -->
        <div>
            <h4 class="font-serif uppercase text-[#7A141A] text-xs tracking-widest font-bold mb-4 pb-2">
                Help & Info</h4>
            <ul class="space-y-2.5 text-stone-600 text-xs">
                <li><a href="{{ route('gopinath-alankar.faq') }}" class="hover:text-[#7A141A] transition-colors">Frequently Asked
                        Questions</a></li>
                <li><a href="{{ route('gopinath-alankar.information', ['page' => 'customer-feedback']) }}" class="hover:text-[#7A141A] transition-colors">Customer
                        Feedback</a></li>
                <li><a href="{{ route('gopinath-alankar.diamond-guide') }}" class="hover:text-[#7A141A] transition-colors">Diamond
                        Education Guide</a></li>
                <li><a href="{{ route('gopinath-alankar.information', ['page' => 'jewellery-trends']) }}"
                        class="hover:text-[#7A141A] transition-colors">Jewellery Trends Blog</a></li>
                <li><a href="{{ route('gopinath-alankar.information', ['page' => 'one-minute-one-customer']) }}" class="hover:text-[#7A141A] transition-colors">One Minute One
                        Customer</a></li>
            </ul>
        </div>

        <!-- Column 4: Explore Collections -->
        <div>
            <h4 class="font-serif uppercase text-[#7A141A] text-xs tracking-widest font-bold mb-4 pb-2">
                Explore</h4>
            <ul class="space-y-2.5 text-stone-600 text-xs">
                <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'earrings']) }}" class="hover:text-[#7A141A] transition-colors">Earrings
                        Collection</a></li>
                <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'rings']) }}" class="hover:text-[#7A141A] transition-colors">Rings &
                        Solitaires</a></li>
                <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'necklace']) }}" class="hover:text-[#7A141A] transition-colors">Bridal
                        Necklaces</a></li>
                <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'bangles']) }}"
                        class="hover:text-[#7A141A] transition-colors">Traditional Bangles</a></li>
                <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'mangalsutra']) }}"
                        class="hover:text-[#7A141A] transition-colors">Mangalsutras</a></li>
                <li><a href="{{ route('gopinath-alankar.catalogue', ['selection' => 'chains']) }}" class="hover:text-[#7A141A] transition-colors">Gold &
                        Silver Chains</a></li>
            </ul>
        </div>

        <!-- Column 5: Contact & Showrooms -->
        <div class="lg:col-span-1">
            <h4 class="font-serif uppercase text-[#7A141A] text-xs tracking-widest font-bold mb-4 pb-2">
                Get In Touch</h4>
            <a href="{{ route('gopinath-alankar.contact') }}" class="text-sm font-semibold text-[#7A141A]">Contact us</a>
        </div>
    </div>

    <!-- App Download & Store Locator Strip -->
    <div
        class="max-w-7xl mx-auto my-6 p-6 sm:p-8 rounded-2xl bg-white border border-stone-200/90 shadow-sm flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="flex flex-col sm:flex-row items-center gap-4 text-center sm:text-left">
            <div
                class="w-12 h-12 rounded-full bg-red-50 border border-red-100 flex items-center justify-center text-[#7A141A] shrink-0">
                <i class="flex fi fi-rr-smartphone text-xl"></i>
            </div>
            <div>
                <h5 class="font-serif text-stone-900 text-base font-bold">Manage your jewellery savings</h5>
                <p class="text-xs text-stone-500">Sign in to view your savings plans and instalments.</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('account.dashboard') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-stone-200 text-xs font-semibold">Open your account</a>
            <a href="{{ route('gopinath-alankar.store-locator') }}"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#7A141A] via-[#900000] to-[#7A141A] text-white font-bold text-xs shadow-md hover:opacity-95 transition-all">
                <i class="flex fi fi-rr-shop"></i>
                <span>Find a Showroom</span>
            </a>
        </div>
    </div>

    <!-- Bottom Copyright & Social Row -->
    <div
        class="flex flex-col items-center justify-between gap-6 pt-8 mx-auto max-w-7xl lg:flex-row text-xs text-stone-500">
        <div class="flex flex-wrap items-center justify-center gap-4 text-center">
            <span>© {{ date('Y') }} Gopinath Alankar. All Rights Reserved.</span>
            <span class="text-stone-300">•</span>
            <a href="{{ route('gopinath-alankar.privacy-policy') }}" class="hover:text-[#7A141A] underline transition-colors">Privacy
                Policy</a>
            <span class="text-stone-300">•</span>
            <a href="{{ route('gopinath-alankar.terms-and-conditions') }}"
                class="hover:text-[#7A141A] underline transition-colors">Terms of Service</a>
        </div>
    </div>

    <div class="pt-6 mt-6 text-center border-t border-stone-200 text-sm text-stone-600">
        Designed and developed by <a href="https://www.bnspire.in/" target="_blank" rel="noopener noreferrer" class="text-[#A57F3E]">BNspire Technologies</a>
    </div>

    
    <div class="h-[62px] lg:hidden" aria-hidden="true"></div>
</footer>
        <!-- Sleek Luxury Floating WhatsApp Action Button (Desktop Only; Mobile uses persistent bottom bar) -->
<div class="hidden lg:block fixed bottom-6 right-6 z-30 group" id="floating-whatsapp-wrapper">
    <a href="https://wa.me/{{ preg_replace('/\D/', '', $settings['store_whatsapp'] ?? $storeSettings['store_whatsapp'] ?? '') }}?text={{ rawurlencode('Hello Gopinath Alankar, I would like to know more about your jewellery and savings plans.') }}" target="_blank"
        rel="noopener noreferrer" aria-label="Contact our jewellery team"
        class="flex items-center justify-center w-12 h-12 sm:w-14 sm:h-14 bg-emerald-500 hover:bg-emerald-600 text-white rounded-full shadow-[0_8px_25px_rgba(16,185,129,0.35)] hover:shadow-[0_12px_30px_rgba(16,185,129,0.45)] hover:scale-105 active:scale-95 transition-all duration-300">

        <!-- WhatsApp Icon -->
        <i class="flex fi fi-brands-whatsapp text-2xl sm:text-3xl leading-none"></i>

        <!-- Ping Indicator -->
        <span class="absolute top-0 right-0 -mt-1 -mr-1 flex h-3 w-3">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-300 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-400"></span>
        </span>
    </a>

    <!-- Desktop Hover Tooltip -->
    <div
        class="hidden sm:block absolute right-full top-1/2 -translate-y-1/2 mr-3 px-3 py-1.5 bg-[#181818] text-white text-xs rounded-xl shadow-lg whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity duration-300 border border-stone-800">
        <span>Chat with Us</span>
        <div class="absolute left-full top-1/2 -translate-y-1/2 border-4 border-transparent border-l-[#181818]"></div>
    </div>
</div>
        <button id="scrollToTopBtn"
    class="fixed hidden z-30 p-3 text-[#C5A459] transition-all duration-300 rounded-full shadow-xl bottom-[74px] left-4 sm:bottom-6 sm:left-6 bg-[#181818]/85 hover:bg-[#181818] border border-[#C5A459]/40 hover:border-[#C5A459] hover:scale-105 active:scale-95 backdrop-blur-md"
    aria-label="Scroll to top"
    onclick="window.scrollTo({ top: 0, behavior: 'smooth' })">

    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"
        class="w-4 h-4">
        <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
    </svg>
</button>


        <!-- Persistent Luxury Mobile Bottom Navigation Bar (Visible on mobile/tablet below lg) -->
<nav
    class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-[#E8E2D9] shadow-[0_-4px_20px_rgba(0,0,0,0.06)] h-[62px] px-2 flex items-center justify-around">
    <!-- Home -->
    <a href="{{ route('home') }}"
        class="flex flex-col items-center justify-center flex-1 py-1 text-center transition-colors text-[#7A141A] font-bold">
        <i class="flex fi fi-rr-home text-lg leading-none"></i>
        <span class="text-[10px] font-medium tracking-wide mt-1 font-sans">Home</span>
    </a>

    <!-- Categories (Triggers Drawer) -->
    <button type="button" onclick="toggleMobileDrawer(true)"
        class="flex flex-col items-center justify-center flex-1 py-1 text-center transition-colors text-stone-600 hover:text-[#7A141A]">
        <i class="flex fi fi-rr-apps text-lg leading-none"></i>
        <span class="text-[10px] font-medium tracking-wide mt-1 font-sans">Categories</span>
    </button>

    <!-- Daily Gold Rate -->
    <a href="{{ route('gopinath-alankar.gold-rate') }}"
        class="flex flex-col items-center justify-center flex-1 py-1 text-center transition-colors relative text-stone-600 hover:text-[#7A141A]">
        <div class="relative">
            <i class="flex fi fi-rr-coins text-lg leading-none text-amber-600"></i>
            <span class="absolute -top-1 -right-2 flex h-2 w-2">
                <span
                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500"></span>
            </span>
        </div>
        <span class="text-[10px] font-medium tracking-wide mt-1 font-sans">Gold Rate</span>
    </a>

    <!-- Stores -->
    <a href="{{ route('gopinath-alankar.store-locator') }}"
        class="flex flex-col items-center justify-center flex-1 py-1 text-center transition-colors text-stone-600 hover:text-[#7A141A]">
        <i class="flex fi fi-rr-shop text-lg leading-none"></i>
        <span class="text-[10px] font-medium tracking-wide mt-1 font-sans">Stores</span>
    </a>

    <!-- Contact shortcut -->
        <a href="{{ route('gopinath-alankar.contact') }}"
        target="_blank" rel="noopener noreferrer"
        class="flex flex-col items-center justify-center flex-1 py-1 text-center text-emerald-600 hover:text-emerald-700 transition-colors">
        <i class="flex fi fi-rr-comment text-lg leading-none text-emerald-600"></i>
        <span class="text-[10px] font-medium tracking-wide mt-1 font-sans">Chat</span>
    </a>
</nav>
        <dialog id="offer_modal" aria-labelledby="offer-modal-title"
        class="modal backdrop:blur bg-white/80 offer-modal modal-center">
        <div
            class="modal-box relative w-full max-w-2xl p-0 mx-4 overflow-y-auto bg-transparent shadow-none md:rounded-2xl md:bg-white md:shadow-xl">
            <div class="relative flex flex-col md:flex-row">
                <form method="dialog" class="flex justify-end md:absolute md:z-10 md:right-2 md:top-2 md:bg-transparent">
                    <button aria-label="Close offer"
                        class="p-2 mx-2 text-stone-700 bg-transparent border-0 rounded-full focus:outline-none">✕</button>
                </form>

                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
                    class="flex items-center justify-center w-full px-4 pb-4 md:p-0 md:w-1/2 md:bg-stone-100">
                    <img src="{{ asset('assets/gopinath-alankar/brand-gift.webp') }}" alt="Gold-ribbon jewellery gift box"
                        class="block w-full h-auto rounded-2xl md:rounded-none object-contain">
                </a>
                <div class="hidden md:flex flex-col justify-center w-full p-6 md:w-1/2 sm:p-10">

                    <h2 id="offer-modal-title" class="mt-3 text-3xl font-semibold text-stone-900 font-serif">Your
                        Favourite Designs Await!</h2>
                    <p class="mt-3 text-sm leading-relaxed text-stone-600">Subscribe for enticing deals, latest
                        arrivals, and more.</p>
                    <form id="offer-subscribe-form" action="{{ route('newsletter.subscribe') }}" method="POST"
                        class="mt-6">
                        @csrf                         <label for="offer-newsletter-email" class="block mb-2 text-sm font-medium text-stone-800">Email
                            address</label>
                        <input id="offer-newsletter-email" name="email" type="email" required
                            maxlength="190" autocomplete="email" placeholder="Enter your email address"
                            aria-describedby="offer-newsletter-message"
                            class="w-full px-4 py-3 text-sm border rounded-full border-stone-300 focus:outline-none focus:border-[#7A141A]">
                        <button type="submit"
                            class="w-full px-6 py-3 mt-3 text-sm font-semibold text-white rounded-full bg-[#7A141A] hover:bg-[#900000]">Subscribe</button>
                        <p id="offer-newsletter-message" class="mt-3 text-sm text-stone-700" role="status"
                            aria-live="polite"></p>
                    </form>
                </div>
            </div>
        </div>
    </dialog>

            
        
        
        
    </div>
