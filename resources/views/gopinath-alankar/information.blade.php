@extends('gopinath-alankar.layout')
@section('title', $title.' | Gopinath Alankar')

@section('content')
<main class="bg-[#FAF8F5] px-4 py-14 md:px-10">
    <div class="mx-auto max-w-4xl rounded-2xl border border-stone-200 bg-white p-6 md:p-10">
        <h1 class="font-serif text-4xl font-semibold text-[#7A141A]">{{ $title }}</h1>
        @isset($settings)
            @if($settings->get('gold_rate_22k') !== null && $settings->get('gold_rate_22k') !== '')
                <p class="mt-4 text-lg font-semibold">22K gold · ₹{{ number_format((float) $settings['gold_rate_22k'], 2) }} per gram</p>
                @if($settings->get('gold_rate_updated_at'))
                    <p class="mt-2 text-sm text-stone-600">Updated {{ $settings['gold_rate_updated_at'] }}</p>
                @endif
            @else
                <p class="mt-4 text-stone-700">The current rate is available from your showroom.</p>
            @endif
        @endisset
        <a class="mt-6 inline-block font-semibold text-[#7A141A]" href="{{ route('gopinath-alankar.contact') }}">Contact Gopinath Alankar</a>
    </div>
</main>
@endsection
