@extends('layouts.public')

@section('title', __('messages.koleksi.page_title'))

@section('content')
    <section class="relative overflow-hidden pt-[100px] pb-7 sm:pt-[112px] sm:pb-9 text-white border-b border-[#9ed4f3]/20" style="background: linear-gradient(135deg, #0b2236 0%, #102d45 60%, #163a57 100%); box-shadow: 0 1px 0 0 rgba(158,212,243,.12);">
        <svg aria-hidden="true" class="pointer-events-none absolute inset-0 h-full w-full opacity-[0.10]">
            <defs>
                <pattern id="maritimePattern" width="160" height="160" patternUnits="userSpaceOnUse">
                    <g fill="none" stroke="#9ed4f3" stroke-width="1">
                        <circle cx="120" cy="42" r="26" opacity=".55"/>
                        <circle cx="120" cy="42" r="15" opacity=".45"/>
                        <path d="M120 8v68M86 42h68" opacity=".35"/>
                        <path d="M0 126c20-10 40-10 60 0s40 10 60 0 40-10 60 0" opacity=".55"/>
                        <path d="M0 144c20-10 40-10 60 0s40 10 60 0 40-10 60 0" opacity=".35"/>
                    </g>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#maritimePattern)"/>
        </svg>
        <div aria-hidden="true" class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full opacity-25" style="background: radial-gradient(circle, rgba(158,212,243,.45) 0%, transparent 70%);"></div>

        <div class="relative max-w-7xl mx-auto px-5 sm:px-8">
            <nav aria-label="Breadcrumb" class="text-xs text-white/60">
                <a href="{{ url('/') }}" class="hover:text-white transition">{{ __('messages.nav.beranda') }}</a>
                <span class="mx-2 text-white/35" aria-hidden="true">/</span>
                <span class="text-white/90">{{ __('messages.nav.koleksi') }}</span>
            </nav>
            <h1 class="mt-2 font-serif text-3xl sm:text-4xl leading-tight tracking-[-0.02em]">{{ __('messages.koleksi.page_title') }}</h1>
            <nav aria-label="{{ __('messages.koleksi.filter_label') }}" class="mt-5 flex flex-wrap gap-2">
                <a href="{{ route('koleksi.index') }}" class="rounded-full border border-white/25 bg-white/10 px-4 py-1.5 text-sm text-white/90 transition hover:bg-white/20 {{ $category === 'all' ? '!border-[#9ed4f3] !bg-[#9ed4f3] !text-[#0b2236] font-medium' : '' }}">{{ __('messages.koleksi.filter_all') }}</a>
                @foreach ($categories as $itemCategory)
                    <a href="{{ route('koleksi.index', ['kategori' => $itemCategory]) }}" class="rounded-full border border-white/25 bg-white/10 px-4 py-1.5 text-sm text-white/90 transition hover:bg-white/20 {{ $category === $itemCategory ? '!border-[#9ed4f3] !bg-[#9ed4f3] !text-[#0b2236] font-medium' : '' }}">{{ __('messages.koleksi.categories.' . $itemCategory) }}</a>
                @endforeach
            </nav>
        </div>
    </section>

    <section class="bg-[#f6f9fc] py-8 sm:py-10 flex-1">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <p class="mb-5 text-xs uppercase tracking-[0.16em] text-slate-500">
                {{ $collections->count() }} {{ __('messages.koleksi.page_title') }}
            </p>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($collections as $collection)
                    <a href="{{ route('koleksi.show', $collection) }}" aria-label="{{ $collection->title() }}" class="group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-[0_10px_28px_-20px_rgba(16,45,69,.38)] transition duration-300 hover:-translate-y-1 hover:border-[#9ed4f3] hover:shadow-[0_18px_35px_-22px_rgba(16,45,69,.42)]">
                        <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                            <img src="{{ $collection->image_url }}" alt="{{ $collection->title() }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        </div>
                        <div class="flex flex-1 flex-col p-5 sm:p-6">
                            <p class="text-[#1f6f92] text-xs font-semibold uppercase tracking-[0.16em]">{{ $collection->categoryLabel() }}</p>
                            <h2 class="mt-3 font-sans text-xl font-semibold leading-snug text-navy-900">{{ $collection->title() }}</h2>
                            <p class="mt-3 text-sm leading-6 text-slate-600">{{ $collection->description() }}</p>
                            <span class="mt-auto pt-5 inline-flex items-center gap-2 text-sm font-medium text-navy-900">{{ __('messages.koleksi.more') }} <span aria-hidden="true" class="transition-transform group-hover:translate-x-1">→</span></span>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full rounded-xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                        <h2 class="font-serif text-2xl text-navy-900">{{ __('messages.koleksi.empty') }}</h2>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
