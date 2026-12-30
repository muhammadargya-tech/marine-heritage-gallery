@extends('layouts.public')

@section('title', __('messages.tentang.page_title'))

@section('content')
    <section class="relative overflow-hidden pt-[100px] sm:pt-[112px] text-white" style="background: linear-gradient(135deg, #0b2236 0%, #102d45 60%, #163a57 100%);">
        <svg aria-hidden="true" class="pointer-events-none absolute inset-0 h-full w-full opacity-[0.10]">
            <defs>
                <pattern id="maritimePatternTentang" x="0" y="0" width="180" height="180" patternUnits="userSpaceOnUse">
                    <g fill="none" stroke="currentColor" stroke-width="1">
                        <circle cx="120" cy="42" r="26" opacity=".55"/>
                        <circle cx="120" cy="42" r="15" opacity=".45"/>
                        <path d="M120 8v68M86 42h68" opacity=".35"/>
                        <path d="M0 126c20-10 40-10 60 0s40 10 60 0 40-10 60 0" opacity=".55"/>
                        <path d="M0 144c20-10 40-10 60 0s40 10 60 0 40-10 60 0" opacity=".35"/>
                    </g>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#maritimePatternTentang)"/>
        </svg>
        <div aria-hidden="true" class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full opacity-25" style="background: radial-gradient(circle, rgba(158,212,243,.45) 0%, transparent 70%);"></div>

        <div class="relative max-w-7xl mx-auto px-5 sm:px-8 pb-10 sm:pb-12">
            <nav aria-label="Breadcrumb" class="text-xs text-white/60">
                <a href="{{ url('/') }}" class="hover:text-white transition">{{ __('messages.nav.beranda') }}</a>
                <span class="mx-2 text-white/35" aria-hidden="true">/</span>
                <span class="text-white/90">{{ __('messages.nav.tentang_kami') }}</span>
            </nav>
            <h1 class="mt-2 font-serif text-3xl sm:text-4xl leading-tight tracking-[-0.02em] text-white">{{ __('messages.tentang.page_title') }}</h1>
            <p class="mt-3 max-w-2xl text-white/75 text-sm sm:text-base leading-7">{{ __('messages.tentang.page_subtitle') }}</p>
        </div>

        @include('partials.wave-divider', ['tone' => 'to-light', 'to' => '#ffffff'])
    </section>

    <!-- Profil Museum -->
    <section class="bg-white py-10 sm:py-14">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="relative overflow-hidden rounded-[28px] bg-[#eef7fc] border border-[#d8ebf5] px-6 py-8 sm:px-10 sm:py-12">
                <svg aria-hidden="true" class="pointer-events-none absolute -top-6 -left-6 w-36 h-36 text-[#1f6f92] opacity-[0.10]" viewBox="0 0 120 120" fill="none" stroke="currentColor">
                    <circle cx="60" cy="60" r="52" stroke-width="1.5"/>
                    <circle cx="60" cy="60" r="38" stroke-width="1"/>
                    <circle cx="60" cy="60" r="6" stroke-width="1.5"/>
                    <path d="M60 8v16M60 96v16M8 60h16M96 60h16" stroke-width="1.5"/>
                    <path d="M26 26l11 11M83 83l11 11M94 26l-11 11M37 83l-11 11" stroke-width="1"/>
                    <path d="M60 28l7 25-7 7-7-7 7-25zM60 92l7-25-7-7-7 7 7 25z" stroke-width="1.2"/>
                </svg>
                <svg aria-hidden="true" class="pointer-events-none absolute -bottom-2 right-6 sm:right-10 w-44 sm:w-56 text-[#1f6f92] opacity-[0.14]" viewBox="0 0 260 120" fill="none" stroke="currentColor">
                    <path d="M130 18v52M130 18l28 34h-28M130 18L102 52h28" stroke-width="1.2"/>
                    <path d="M88 74h84l-10 18H98l-10-18z" stroke-width="1.2"/>
                    <path d="M0 104c22-10 44-10 66 0s44 10 66 0 44-10 66 0 44 10 62 0" stroke-width="1.2"/>
                    <path d="M0 114c22-10 44-10 66 0s44 10 66 0 44-10 66 0 44 10 62 0" stroke-width="1" opacity=".6"/>
                </svg>

                <div class="relative grid lg:grid-cols-2 gap-8 lg:gap-12 items-center">
                    <div>
                        <div class="flex items-center gap-2.5 text-[#1f6f92]">
                            <span class="h-px w-6 bg-[#1f6f92]" aria-hidden="true"></span>
                            <p class="text-[11px] font-semibold uppercase tracking-[0.2em]">{{ __('messages.tentang.profile_title') }}</p>
                        </div>
                        <h2 class="left-accent mt-4 font-serif text-3xl sm:text-[40px] leading-[1.12] tracking-[-0.02em] text-navy-900">
                            {{ __('messages.tentang.profile_heading') }}
                        </h2>
                        <p class="mt-5 text-[15px] leading-7 text-slate-600 max-w-[520px]">
                            {{ __('messages.tentang.profile_text') }}
                        </p>
                        <a href="{{ route('koleksi.index') }}" class="mt-7 inline-flex items-center gap-2 rounded-full bg-navy-950 px-6 py-3 text-xs font-semibold text-white hover:bg-navy-800 transition group">
                            {{ __('messages.tentang.profile_cta') }}
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                        </a>
                    </div>

                    <div class="relative mx-auto w-full max-w-[520px] lg:max-w-none">
                        <div aria-hidden="true" class="absolute -top-3 -right-3 h-[78%] w-[78%] rounded-2xl bg-[#b9ddef]"></div>
                        <div aria-hidden="true" class="absolute -bottom-3 -left-3 h-[78%] w-[78%] rounded-2xl bg-[#b9ddef]"></div>
                        <img src="{{ asset('images/tentang-kami.png') }}" alt="Marine Heritage Gallery" class="relative w-full aspect-[4/3] object-cover rounded-2xl border border-white/70 shadow-[0_18px_40px_-18px_rgba(16,45,69,0.45)]">
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Visi & Misi -->
    <section class="relative overflow-hidden pt-16 sm:pt-20 pb-0" style="background: linear-gradient(180deg, #f7fbfe 0%, #edf5fa 100%);">
        <!-- Watermark kompas samar -->
        <div aria-hidden="true" class="pointer-events-none absolute inset-0">
            <svg class="absolute -right-16 -top-10 w-[360px] sm:w-[460px] h-auto text-[#1f6f92] opacity-[0.06]" viewBox="0 0 200 200" fill="none" stroke="currentColor">
                <circle cx="100" cy="100" r="86" stroke-width="1"/>
                <circle cx="100" cy="100" r="62" stroke-width="0.8"/>
                <circle cx="100" cy="100" r="8" stroke-width="1"/>
                <path d="M100 14v18M100 168v18M14 100h18M168 100h18" stroke-width="1"/>
                <path d="M39 39l13 13M148 148l13 13M161 39l-13 13M52 148l-13 13" stroke-width="0.8"/>
                <path d="M100 46l10 42-10 12-10-12 10-42zM100 154l10-42-10-12-10 12 10 42zM46 100l42-10 12 10-12 10-42-10zM154 100l-42-10-12 10 12 10 42-10z" stroke-width="0.9"/>
            </svg>
        </div>

        <div class="relative max-w-7xl mx-auto px-5 sm:px-8 pb-16 sm:pb-20">
            <div class="max-w-2xl mb-10 sm:mb-12">
                <div class="flex items-center gap-2.5 text-[#1f6f92]">
                    <span class="h-px w-6 bg-[#1f6f92]" aria-hidden="true"></span>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em]">{{ __('messages.tentang.vision_mission_label') }}</p>
                </div>
                <h2 class="left-accent mt-3 font-serif text-3xl sm:text-4xl text-navy-900 leading-tight tracking-[-0.02em]">{{ __('messages.tentang.vision_mission_title') }}</h2>
            </div>

            <div class="rounded-[24px] overflow-hidden border border-[#d7e7f1] shadow-[0_18px_45px_-18px_rgba(16,45,69,0.28)] bg-white">
                <div class="grid lg:grid-cols-2">
                    <!-- Visi -->
                    <div class="relative bg-white p-8 sm:p-10 lg:p-12 flex flex-col">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#1f6f92]">{{ __('messages.tentang.vision_title') }}</p>
                            <span class="mt-3 block h-px w-10 bg-[#7fb6d6]" aria-hidden="true"></span>
                        </div>

                        <ul class="mt-8 sm:mt-10 space-y-0 divide-y divide-[#e3edf3]">
                            @foreach(__('messages.tentang.vision_items') as $item)
                                <li class="flex items-start gap-5 py-5 first:pt-0 last:pb-0">
                                    <span class="font-serif text-lg leading-7 text-[#2f6f92] shrink-0 w-7">0{{ $loop->iteration }}</span>
                                    <span class="text-[15px] sm:text-base leading-7 text-slate-700">{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Misi -->
                    <div class="relative bg-[#fbfdff] p-8 sm:p-10 lg:p-12 flex flex-col border-t lg:border-t-0 lg:border-l border-[#dbe8f1]">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#1f6f92]">{{ __('messages.tentang.mission_title') }}</p>
                            <span class="mt-3 block h-px w-10 bg-[#7fb6d6]" aria-hidden="true"></span>
                        </div>

                        <ul class="mt-8 sm:mt-10 space-y-0 divide-y divide-[#e3edf3]">
                            @foreach(__('messages.tentang.mission_items') as $item)
                                <li class="flex items-start gap-5 py-5 first:pt-0 last:pb-0">
                                    <span class="font-serif text-lg leading-7 text-[#2f6f92] shrink-0 w-7">0{{ $loop->iteration }}</span>
                                    <span class="text-[15px] sm:text-base leading-7 text-slate-700">{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Wave divider ke footer -->
        @include('partials.wave-divider', ['tone' => 'to-dark', 'to' => '#102d45'])
    </section>

@endsection
