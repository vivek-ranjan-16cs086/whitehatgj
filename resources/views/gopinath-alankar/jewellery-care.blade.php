@extends('gopinath-alankar.layout')

@section('title')Jewellery Care Guide | Gopinath Alankar@endsection

@section('content')
<main class="bg-white">
                <main class="bg-white text-stone-800">
        <div class="border-b border-[#E8E2D9] bg-white/70">
            <nav aria-label="Breadcrumb" class="mx-auto max-w-7xl px-5 py-4 text-xs text-stone-500 sm:px-8">
                <a href="{{ route('home') }}" class="hover:text-[#7A141A]">Home</a>
                <span aria-hidden="true" class="mx-2 text-stone-300">/</span>
                <span aria-current="page" class="text-stone-800">Jewellery Care</span>
            </nav>
        </div>

        <section class="overflow-hidden bg-[#64151B] text-white">
            <div class="mx-auto grid max-w-7xl items-center lg:grid-cols-2">
                <div class="px-5 py-16 sm:px-8 sm:py-20 lg:py-24 lg:pr-16">
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#E4C788]">The Gopinath Alankar care guide</p>
                    <h1 class="mt-5 max-w-xl font-serif text-4xl leading-tight sm:text-5xl lg:text-6xl">A little care for a <span class="italic text-[#E4C788]">lifetime of shine.</span></h1>
                    <p class="mt-6 max-w-lg text-base leading-7 text-stone-100/85 sm:text-lg">Your jewellery holds memories worth keeping. Simple everyday habits can help preserve its beauty for years to come.</p>
                    <a href="#care-essentials" class="mt-8 inline-flex items-center gap-3 border-b border-[#E4C788] pb-2 text-sm font-semibold text-[#F1DCA9] transition-colors hover:text-white">Explore the care guide <span aria-hidden="true">&darr;</span></a>
                </div>
                <div class="h-64 sm:h-80 lg:h-full lg:min-h-[480px]">
                    <img src="{{ asset('assets/gopinath-alankar/jewellery-care-1.jpg') }}" alt="Jewellery stored with care" class="h-full w-full object-cover">
                </div>
            </div>
        </section>

        <section id="care-essentials" class="mx-auto max-w-7xl px-5 py-16 sm:px-8 sm:py-24">
            <div class="grid gap-6 md:grid-cols-[1fr_1.25fr] md:gap-16">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#9D793D]">Care, made simple</p>
                    <h2 class="mt-4 max-w-md font-serif text-3xl leading-tight text-[#391E1C] sm:text-4xl">Beautiful today. Treasured tomorrow.</h2>
                </div>
                <p class="max-w-2xl text-base leading-8 text-stone-600">Whether it is an heirloom or a new favourite, every piece deserves a little attention. Different metals and gemstones have different needs, but careful handling, gentle cleaning and thoughtful storage are a good place to start.</p>
            </div>

            <div class="mt-12 grid gap-px overflow-hidden rounded-xl border border-[#E8E0D5] bg-[#E8E0D5] sm:grid-cols-3">
                <div class="bg-white p-7 sm:p-8"><span class="font-serif text-3xl text-[#B4945A]">01</span><h3 class="mt-5 font-serif text-xl text-[#391E1C]">Wear thoughtfully</h3><p class="mt-3 text-sm leading-7 text-stone-600">Put jewellery on after makeup and perfume, and remove it before swimming or strenuous activity.</p></div>
                <div class="bg-white p-7 sm:p-8"><span class="font-serif text-3xl text-[#B4945A]">02</span><h3 class="mt-5 font-serif text-xl text-[#391E1C]">Clean gently</h3><p class="mt-3 text-sm leading-7 text-stone-600">After wearing, wipe each piece with a soft, lint-free cloth to remove oils and dust.</p></div>
                <div class="bg-white p-7 sm:p-8"><span class="font-serif text-3xl text-[#B4945A]">03</span><h3 class="mt-5 font-serif text-xl text-[#391E1C]">Store separately</h3><p class="mt-3 text-sm leading-7 text-stone-600">Keep pieces in individual pouches or a lined box to help prevent scratches.</p></div>
            </div>
        </section>

        <section class="bg-white py-16 sm:py-24">
            <div class="mx-auto grid max-w-7xl items-center gap-10 px-5 sm:px-8 lg:grid-cols-2 lg:gap-20">
                <div class="overflow-hidden rounded-xl bg-[#F1EAE0]"><img loading="lazy" src="{{ asset('assets/gopinath-alankar/jewellery-care-2.webp') }}" alt="Jewellery being cared for" class="h-72 w-full object-cover sm:h-[430px]"></div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#9D793D]">Everyday protection</p>
                    <h2 class="mt-4 font-serif text-3xl text-[#391E1C] sm:text-4xl">A few things to avoid</h2>
                    <p class="mt-4 leading-7 text-stone-600">A little caution goes a long way in protecting the pieces you love.</p>
                    <ul class="mt-7 divide-y divide-[#EDE6DD] border-y border-[#EDE6DD]">
                        <li class="py-4"><strong class="text-[#64151B]">Harsh chemicals</strong><span class="block text-sm leading-6 text-stone-600">Remove jewellery before using bleach, detergents or cleaning products.</span></li>
                        <li class="py-4"><strong class="text-[#64151B]">Water and activity</strong><span class="block text-sm leading-6 text-stone-600">Take pieces off before showering, swimming, gardening, exercising or lifting heavy objects.</span></li>
                        <li class="py-4"><strong class="text-[#64151B]">Prolonged sunlight</strong><span class="block text-sm leading-6 text-stone-600">Keep gemstones away from long exposure to direct sunlight; some stones can fade.</span></li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="px-5 py-16 sm:px-8 sm:py-24">
            <div class="mx-auto max-w-7xl rounded-xl bg-[#EEE5D9] px-7 py-12 text-center sm:px-12 sm:py-16">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#9D793D]">We're here to help</p>
                <h2 class="mt-4 font-serif text-3xl text-[#391E1C] sm:text-4xl">Let us care for your jewellery, too.</h2>
                <p class="mx-auto mt-4 max-w-2xl leading-7 text-stone-600">Bring your precious stone jewellery in for an annual check of its settings and prongs. Our team can also help you with care advice for your pieces.</p>
                <a href="{{ route('gopinath-alankar.store-locator') }}" class="mt-8 inline-flex items-center justify-center rounded-full bg-[#64151B] px-7 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-[#831E25]">Find a store <span aria-hidden="true" class="ml-3">&rarr;</span></a>
            </div>
        </section>
    </main>
@endsection
