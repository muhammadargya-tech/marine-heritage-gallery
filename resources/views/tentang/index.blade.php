@extends('layouts.public')

@section('title', __('messages.tentang.page_title'))

@section('content')
    <section class="relative overflow-hidden pt-[100px] pb-7 sm:pt-[112px] sm:pb-9 text-white border-b border-[#9ed4f3]/20" style="background: linear-gradient(135deg, #0b2236 0%, #102d45 60%, #163a57 100%); box-shadow: 0 1px 0 0 rgba(158,212,243,.12);">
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
        
        <div class="relative max-w-7xl mx-auto px-5 sm:px-8">
            <nav aria-label="Breadcrumb" class="text-sm text-white/60">
                <a href="{{ url('/') }}" class="hover:text-white transition">{{ __('messages.nav.beranda') }}</a>
                <span class="mx-2 text-white/35" aria-hidden="true">/</span>
                <span class="text-white/90">{{ __('messages.nav.tentang_kami') }}</span>
            </nav>
            <div class="mt-8 max-w-3xl">
                <p class="text-[#9ed4f3] text-xs font-semibold uppercase tracking-[0.18em]">{{ __('messages.nav.tentang_kami') }}</p>
                <h1 class="mt-3 font-serif text-4xl sm:text-5xl leading-tight tracking-[-0.02em]">{{ __('messages.tentang.page_title') }}</h1>
                <p class="mt-4 max-w-2xl text-white/75 text-base sm:text-lg leading-7">{{ __('messages.tentang.page_subtitle') }}</p>
            </div>
        </div>
    </section>

    <!-- Profil Museum -->
    <section class="bg-white py-16 sm:py-20">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">
                <div>
                    <h2 class="font-serif text-3xl sm:text-4xl text-navy-900 leading-tight tracking-[-0.02em]">{{ __('messages.tentang.profile_title') }}</h2>
                    <p class="mt-6 text-slate-600 text-base leading-relaxed">{{ __('messages.tentang.profile_text') }}</p>
                </div>
                <div class="relative">
                    <img src="{{ asset('images/logo1.webp') }}" alt="Marine Heritage Gallery" class="w-full aspect-[4/3] object-cover rounded-xl shadow-[0_12px_40px_-15px_rgba(16,45,69,0.35)]">
                </div>
            </div>
        </div>
    </section>

    <!-- Latar Belakang & Misi Museum -->
    <section class="bg-[#f6f9fc] py-16 sm:py-20">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="max-w-4xl mx-auto">
                <h2 class="font-serif text-3xl sm:text-4xl text-navy-900 leading-tight tracking-[-0.02em] text-center mb-12">{{ __('messages.tentang.background_title') }}</h2>
                <div class="prose prose-lg max-w-none">
                    <p class="text-slate-600 text-base leading-relaxed mb-6">{{ __('messages.tentang.background_p1') }}</p>
                    <p class="text-slate-600 text-base leading-relaxed mb-6">{{ __('messages.tentang.background_p2') }}</p>
                    <p class="text-slate-600 text-base leading-relaxed mb-6">{{ __('messages.tentang.background_p3') }}</p>
                    <p class="text-slate-600 text-base leading-relaxed mb-6">{{ __('messages.tentang.background_p4') }}</p>
                    <p class="text-slate-600 text-base leading-relaxed">{{ __('messages.tentang.background_p5') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Visi & Misi -->
    <section class="bg-white py-16 sm:py-20">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="grid lg:grid-cols-2 gap-10 lg:gap-16">
                <div class="bg-gradient-to-br from-navy-950 to-navy-800 rounded-2xl p-8 sm:p-10 text-white shadow-[0_12px_40px_-15px_rgba(16,45,69,0.4)]">
                    <div class="w-14 h-14 rounded-full bg-white/10 flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-[#9ed4f3]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-serif text-2xl sm:text-3xl mb-4">{{ __('messages.tentang.vision_title') }}</h3>
                    <p class="text-white/85 text-base leading-relaxed">{{ __('messages.tentang.vision_text') }}</p>
                </div>

                <div class="bg-gradient-to-br from-[#eaf6fb] to-white rounded-2xl p-8 sm:p-10 border border-[#9ed4f3]/30 shadow-[0_8px_30px_-12px_rgba(16,45,69,0.2)]">
                    <div class="w-14 h-14 rounded-full bg-navy-950 flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-serif text-2xl sm:text-3xl text-navy-900 mb-6">Misi</h3>
                    <ul class="space-y-3">
                        @foreach(__('messages.tentang.mission_items') as $item)
                            <li class="flex items-start gap-3 text-slate-700 text-base leading-relaxed">
                                <svg class="w-5 h-5 text-[#1f6f92] shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Jelajahi Galeri -->
    <section class="bg-[#f6f9fc] py-16 sm:py-20">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <h2 class="font-serif text-3xl sm:text-4xl text-navy-900 leading-tight tracking-[-0.02em]">{{ __('messages.tentang.features_title') }}</h2>
                <p class="mt-4 text-slate-600 text-base leading-relaxed">{{ __('messages.tentang.features_subtitle') }}</p>
            </div>

            <div class="grid md:grid-cols-3 gap-6 lg:gap-8">
                <div class="bg-white rounded-xl p-7 shadow-[0_8px_30px_-12px_rgba(16,45,69,0.2)] border border-slate-100 hover:border-[#9ed4f3] transition group">
                    <div class="w-12 h-12 rounded-full bg-[#eaf2f8] flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-[#1f6f92]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/>
                        </svg>
                    </div>
                    <h3 class="font-serif text-xl text-navy-900 mb-3">{{ __('messages.tentang.feature_collection_title') }}</h3>
                    <p class="text-sm text-slate-600 leading-6 mb-5">{{ __('messages.tentang.feature_collection_description') }}</p>
                    <a href="{{ route('koleksi.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-navy-900 group-hover:gap-3 transition-all">
                        {{ __('messages.tentang.feature_collection_cta') }}
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                    </a>
                </div>

                <div class="bg-white rounded-xl p-7 shadow-[0_8px_30px_-12px_rgba(16,45,69,0.2)] border border-slate-100 hover:border-[#9ed4f3] transition group">
                    <div class="w-12 h-12 rounded-full bg-[#eaf2f8] flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-[#1f6f92]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-serif text-xl text-navy-900 mb-3">{{ __('messages.tentang.feature_tour_title') }}</h3>
                    <p class="text-sm text-slate-600 leading-6 mb-5">{{ __('messages.tentang.feature_tour_description') }}</p>
                    <a href="https://g.co/arts/YkBkZiz1gKJnZRXB9" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-sm font-medium text-navy-900 group-hover:gap-3 transition-all">
                        {{ __('messages.tentang.feature_tour_cta') }}
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                    </a>
                </div>

                <div class="bg-white rounded-xl p-7 shadow-[0_8px_30px_-12px_rgba(16,45,69,0.2)] border border-slate-100 hover:border-[#9ed4f3] transition group">
                    <div class="w-12 h-12 rounded-full bg-[#eaf2f8] flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-[#1f6f92]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                        </svg>
                    </div>
                    <h3 class="font-serif text-xl text-navy-900 mb-3">{{ __('messages.tentang.feature_visit_title') }}</h3>
                    <p class="text-sm text-slate-600 leading-6 mb-5">{{ __('messages.tentang.feature_visit_description') }}</p>
                    <a href="{{ url('/#reservasi') }}" class="inline-flex items-center gap-2 text-sm font-medium text-navy-900 group-hover:gap-3 transition-all">
                        {{ __('messages.tentang.feature_visit_cta') }}
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
