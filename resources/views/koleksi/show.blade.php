@extends('layouts.public')

@section('title', $collection->title())

@section('content')
    <section class="bg-gradient-to-b from-[#eaf2f8] via-[#f6f9fc] to-white py-24 sm:py-32">
        <div class="mx-auto grid max-w-6xl items-center gap-10 px-5 sm:px-8 lg:grid-cols-2 lg:gap-16">
            <div class="overflow-hidden rounded-xl bg-slate-100 shadow-[0_12px_36px_-18px_rgba(16,45,69,0.35)]">
                <img src="{{ $collection->image_url }}" alt="{{ $collection->title() }}" class="h-auto w-full object-cover">
            </div>
            <div>
                <p class="mb-4 text-xs font-semibold uppercase tracking-[0.2em] text-[#1f6f92]">{{ $collection->categoryLabel() }}</p>
                <h1 class="font-serif text-4xl leading-tight tracking-[-0.02em] text-navy-900 sm:text-5xl">{{ $collection->title() }}</h1>
                <p class="mt-6 text-base leading-8 text-slate-600">{{ $collection->description() }}</p>
                <div class="mt-8 flex flex-wrap gap-5 text-sm font-medium text-navy-800">
                    <a href="{{ url('/#koleksi') }}" class="border-b border-navy-800/30 pb-1 hover:text-navy-700">{{ __('messages.nav.beranda') }} — {{ __('messages.nav.koleksi') }}</a>
                    <a href="{{ route('koleksi.index') }}" class="border-b border-navy-800/30 pb-1 hover:text-navy-700">{{ __('messages.koleksi.all') }}</a>
                </div>
            </div>
        </div>
    </section>
@endsection
