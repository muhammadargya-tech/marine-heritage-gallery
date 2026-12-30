@extends('layouts.public')

@section('title', __('messages.reservasi.eyebrow'))

@section('content')
    <section class="relative overflow-hidden pt-[100px] sm:pt-[112px] text-white" style="background: linear-gradient(135deg, #0b2236 0%, #102d45 60%, #163a57 100%);">
        <svg aria-hidden="true" class="pointer-events-none absolute inset-0 h-full w-full opacity-[0.10]">
            <defs>
                <pattern id="maritimePatternReservasi" width="160" height="160" patternUnits="userSpaceOnUse">
                    <g fill="none" stroke="#9ed4f3" stroke-width="1">
                        <circle cx="120" cy="42" r="26" opacity=".55"/>
                        <circle cx="120" cy="42" r="15" opacity=".45"/>
                        <path d="M120 8v68M86 42h68" opacity=".35"/>
                        <path d="M0 126c20-10 40-10 60 0s40 10 60 0 40-10 60 0" opacity=".55"/>
                        <path d="M0 144c20-10 40-10 60 0s40 10 60 0 40-10 60 0" opacity=".35"/>
                    </g>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#maritimePatternReservasi)"/>
        </svg>
        <div aria-hidden="true" class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full opacity-25" style="background: radial-gradient(circle, rgba(158,212,243,.45) 0%, transparent 70%);"></div>

        <div class="relative max-w-7xl mx-auto px-5 sm:px-8 pb-10 sm:pb-12">
            <nav aria-label="Breadcrumb" class="text-xs text-white/60">
                <a href="{{ url('/') }}" class="hover:text-white transition">{{ __('messages.nav.beranda') }}</a>
                <span class="mx-2 text-white/35" aria-hidden="true">/</span>
                <span class="text-white/90">{{ __('messages.nav.reservasi') }}</span>
            </nav>
            <h1 class="mt-2 font-serif text-3xl sm:text-4xl leading-tight tracking-[-0.02em] text-white">{{ __('messages.reservasi.eyebrow') }}</h1>
            <p class="mt-3 max-w-2xl text-white/75 text-sm sm:text-base leading-7">{{ __('messages.reservasi.subtitle') }}</p>
        </div>

        @include('partials.wave-divider', ['tone' => 'to-light', 'to' => '#f6f9fc'])
    </section>

    <section class="bg-[#f6f9fc] pt-10 sm:pt-14 pb-14 sm:pb-16">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 w-full">
            <div class="grid md:grid-cols-3 gap-6 max-w-7xl mx-auto">
                <a href="{{ route('reservasi.kunjungan') }}" class="card-lift group flex flex-col overflow-hidden rounded-xl border border-[#9ed4f3] bg-[#f3fbfd] text-left shadow-[0_12px_35px_-22px_rgba(47,143,179,.5)] hover:border-[#2f8fb3]">
                    <div class="aspect-[4/3] overflow-hidden">
                        <img src="{{ asset('images/foto-reservasi-kunjunga.png') }}" alt="{{ __('messages.reservasi.visit.title') }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                    </div>
                    <div class="flex flex-1 flex-col p-7">
                        <h2 class="font-serif text-2xl text-navy-900 amp-accent">{{ __('messages.reservasi.visit.title') }}</h2>
                        <p class="mt-3 text-sm leading-6 text-slate-600">{{ __('messages.reservasi.visit.description') }}</p>
                        <span class="mt-auto pt-5 border-t border-[#d7edf5] inline-flex items-center gap-2 text-sm font-medium text-navy-900">
                            {{ __('messages.reservasi.visit.cta') }}
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                        </span>
                    </div>
                </a>
                <a href="{{ route('reservasi.ruang') }}" class="card-lift group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white text-left shadow-[0_12px_35px_-22px_rgba(16,45,69,.35)] hover:border-[#70bdd4]">
                    <div class="aspect-[4/3] overflow-hidden">
                        <img src="{{ asset('images/ruang-rapat.png') }}" alt="{{ __('messages.reservasi.room.title') }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                    </div>
                    <div class="flex flex-1 flex-col p-7">
                        <h2 class="font-serif text-2xl text-navy-900 amp-accent">{{ __('messages.reservasi.room.title') }}</h2>
                        <p class="mt-3 text-sm leading-6 text-slate-600">{{ __('messages.reservasi.room.description') }}</p>
                        <span class="mt-auto pt-5 border-t border-slate-100 inline-flex items-center gap-2 text-sm font-medium text-navy-900">
                            {{ __('messages.reservasi.room.cta') }}
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                        </span>
                    </div>
                </a>
                <a href="https://g.co/arts/YkBkZiz1gKJnZRXB9" target="_blank" rel="noopener noreferrer" class="card-lift group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white text-left shadow-[0_12px_35px_-22px_rgba(16,45,69,.35)] hover:border-[#70bdd4]">
                    <div class="aspect-[4/3] overflow-hidden">
                        <img src="{{ asset('images/logo1.webp') }}" alt="{{ __('messages.reservasi.virtual.title') }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                    </div>
                    <div class="flex flex-1 flex-col p-7">
                        <h2 class="font-serif text-2xl text-navy-900 amp-accent">{{ __('messages.reservasi.virtual.title') }}</h2>
                        <p class="mt-3 text-sm leading-6 text-slate-600">{{ __('messages.reservasi.virtual.description') }}</p>
                        <span class="mt-auto pt-5 border-t border-slate-100 inline-flex items-center gap-2 text-sm font-medium text-navy-900">
                            {{ __('messages.reservasi.virtual.cta') }}
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                        </span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <section class="bg-white border-t border-[#dbe8f1] pt-16 sm:pt-20 pb-0 flex-1 flex flex-col">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 w-full pb-16 sm:pb-20 space-y-16 sm:space-y-20">
            <!-- Alur Reservasi -->
            <div>
                <div class="max-w-2xl mb-10">
                    <p class="text-[#1f6f92] tracking-[0.24em] uppercase text-[11px] font-semibold mb-3">{{ __('messages.reservasi.flow.eyebrow') }}</p>
                    <h2 class="left-accent font-serif text-3xl sm:text-4xl text-navy-900 leading-tight tracking-[-0.02em]">{{ __('messages.reservasi.flow.title') }}</h2>
                </div>
                <ol class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-10">
                    @foreach (__('messages.reservasi.flow.steps') as $step)
                        <li class="border-t border-slate-200 pt-5">
                            <span aria-hidden="true" class="text-xs font-semibold tabular-nums tracking-[0.14em] text-[#1f6f92]">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3 class="mt-3 text-base font-semibold text-navy-900 leading-snug">{{ $step['title'] }}</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">{{ $step['description'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>

            <!-- Ketentuan & Jam Layanan -->
            <div class="border-t border-slate-200 pt-14 sm:pt-16">
                <div class="max-w-2xl mb-10">
                    <p class="text-[#1f6f92] tracking-[0.24em] uppercase text-[11px] font-semibold mb-3">{{ __('messages.reservasi.info.eyebrow') }}</p>
                    <h2 class="left-accent font-serif text-3xl sm:text-4xl text-navy-900 leading-tight tracking-[-0.02em]">{{ __('messages.reservasi.info.title') }}</h2>
                </div>

                <div class="grid md:grid-cols-2 gap-x-12 gap-y-10">
                    <div>
                        <h3 class="font-serif text-xl text-navy-900 pb-3 border-b border-slate-200">{{ __('messages.reservasi.info.visit_title') }}</h3>
                        <dl class="divide-y divide-slate-100">
                            @foreach (__('messages.reservasi.info.visit_items') as $row)
                                <div class="py-3.5 flex flex-col sm:flex-row sm:justify-between gap-1 text-sm">
                                    <dt class="text-slate-500">{{ $row['label'] }}</dt>
                                    <dd class="font-medium text-navy-900 sm:text-right">{{ $row['value'] }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                    <div>
                        <h3 class="font-serif text-xl text-navy-900 pb-3 border-b border-slate-200">{{ __('messages.reservasi.info.room_title') }}</h3>
                        <dl class="divide-y divide-slate-100">
                            @foreach (__('messages.reservasi.info.room_items') as $row)
                                <div class="py-3.5 flex flex-col sm:flex-row sm:justify-between gap-1 text-sm">
                                    <dt class="text-slate-500">{{ $row['label'] }}</dt>
                                    <dd class="font-medium text-navy-900 sm:text-right">{{ $row['value'] }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                </div>

                <div class="mt-10 pt-6 border-t border-slate-200 flex flex-col md:flex-row md:items-center md:justify-between gap-4 text-sm text-slate-600">
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                        <span class="font-medium text-navy-900">{{ __('messages.reservasi.info.contact_label') }}:</span>
                        <span>{{ __('messages.hero.address') }}</span>
                        <span aria-hidden="true" class="text-slate-300">·</span>
                        <a href="mailto:info@marineheritage.id" class="hover:text-[#1f6f92] transition">info@marineheritage.id</a>
                        <span aria-hidden="true" class="text-slate-300">·</span>
                        <a href="tel:+622112345678" class="hover:text-[#1f6f92] transition">+62 21 1234 5678</a>
                    </div>
                    <a href="{{ url('/#tata-tertib') }}" class="inline-flex items-center gap-1.5 font-medium text-[#1f6f92] underline decoration-[#9ed4f3] underline-offset-4 hover:text-navy-900 transition shrink-0">
                        {{ __('messages.reservasi.info.guidelines_link') }}
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </div>

        @include('partials.wave-divider', ['tone' => 'to-dark', 'to' => '#102d45', 'class' => 'mt-auto relative -mb-px'])
    </section>
@endsection
