@extends('gopinath-alankar.layout')
@section('title', 'Jewellery Trends | Gopinath Alankar')

@section('content')
<main class="bg-[#FAF8F5] px-4 py-14 md:px-10">
    <div class="mx-auto max-w-4xl">
        <h1 class="font-serif text-4xl font-semibold text-[#7A141A]">Jewellery Trends</h1>
        <div class="mt-6 grid gap-4 sm:grid-cols-2">
            <a class="rounded-2xl border border-stone-200 bg-white p-6 font-semibold text-[#7A141A]" href="{{ route('gopinath-alankar.diamond-guide') }}">Guide to certified diamonds</a>
            <a class="rounded-2xl border border-stone-200 bg-white p-6 font-semibold text-[#7A141A]" href="{{ route('gopinath-alankar.jewellery-care') }}">Jewellery care guide</a>
        </div>
    </div>
</main>
@endsection
