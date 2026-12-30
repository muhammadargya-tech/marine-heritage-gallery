@extends('layouts.public')

@section('title', $collection->title())

@section('content')
    <section class="relative overflow-hidden pt-[100px] sm:pt-[112px] text-white" style="background: linear-gradient(135deg, #0b2236 0%, #102d45 60%, #163a57 100%);">
        <svg aria-hidden="true" class="pointer-events-none absolute inset-0 h-full w-full opacity-[0.10]">
            <defs>
                <pattern id="maritimePatternDetail" width="160" height="160" patternUnits="userSpaceOnUse">
                    <g fill="none" stroke="#9ed4f3" stroke-width="1">
                        <circle cx="120" cy="42" r="26" opacity=".55"/>
                        <circle cx="120" cy="42" r="15" opacity=".45"/>
                        <path d="M120 8v68M86 42h68" opacity=".35"/>
                        <path d="M0 126c20-10 40-10 60 0s40 10 60 0 40-10 60 0" opacity=".55"/>
                        <path d="M0 144c20-10 40-10 60 0s40 10 60 0 40-10 60 0" opacity=".35"/>
                    </g>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#maritimePatternDetail)"/>
        </svg>
        <div class="relative max-w-6xl mx-auto px-5 sm:px-8 pb-8 sm:pb-10">
            <nav aria-label="Breadcrumb" class="text-xs text-white/70">
                <a href="{{ url('/') }}" class="hover:text-white transition">{{ __('messages.nav.beranda') }}</a>
                <span class="mx-2 text-white/40" aria-hidden="true">/</span>
                <a href="{{ route('koleksi.index') }}" class="hover:text-white transition">{{ __('messages.nav.koleksi') }}</a>
                <span class="mx-2 text-white/40" aria-hidden="true">/</span>
                <span class="text-white/95">{{ $collection->title() }}</span>
            </nav>
        </div>
        @include('partials.wave-divider', ['tone' => 'to-light', 'to' => '#f6f9fc'])
    </section>

    <section class="bg-gradient-to-b from-[#f6f9fc] via-white to-white pt-12 sm:pt-16 pb-0 flex-1 flex flex-col">
        <div class="mx-auto grid max-w-6xl items-center gap-10 px-5 sm:px-8 pb-16 sm:pb-20 lg:grid-cols-2 lg:gap-16 w-full">
            <div class="overflow-hidden rounded-xl bg-slate-100 shadow-[0_12px_36px_-18px_rgba(16,45,69,0.35)]">
                <img src="{{ $collection->image_url }}" alt="{{ $collection->title() }}" class="h-auto w-full object-cover">
            </div>
            <div>
                <p class="mb-4 text-xs font-semibold uppercase tracking-[0.2em] text-[#1f6f92]">{{ $collection->categoryLabel() }}</p>
                <h1 class="font-serif text-4xl leading-tight tracking-[-0.02em] text-navy-900 sm:text-5xl">{{ $collection->title() }}</h1>
                <p class="mt-6 text-base leading-8 text-slate-600">{{ $collection->description() }}</p>
                <div class="mt-8 flex flex-wrap items-center gap-5 text-sm font-medium">
                    <a href="{{ route('reservasi.kunjungan') }}" class="inline-flex items-center gap-2 rounded-full bg-navy-950 px-6 py-3 text-white hover:bg-navy-800 transition">
                        {{ __('messages.reservasi.visit.title') }}
                        <span aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('koleksi.index') }}" class="border-b border-navy-800/30 pb-1 text-navy-800 hover:text-navy-700">{{ __('messages.koleksi.all') }}</a>
                </div>
            </div>
        </div>
        @include('partials.wave-divider', ['tone' => 'to-dark', 'to' => '#102d45', 'class' => 'mt-auto relative -mb-px'])
    </section>
@endsection
