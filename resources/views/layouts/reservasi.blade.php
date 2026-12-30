<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('messages.form.title_default')) — {{ __('messages.meta.title') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&family=Newsreader:opsz,wght@6..72,400;6..72,500;6..72,600;6..72,700&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['IBM Plex Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                            serif: ['Newsreader', 'ui-serif', 'Georgia', 'serif'],
                        },
                        colors: {
                            navy: {
                                950: '#0b2236',
                                900: '#102d45',
                                800: '#163a57',
                                700: '#1d4d72',
                                100: '#eaf2f8',
                            }
                        }
                    }
                }
            }
        </script>
        <style>html{scroll-behavior:smooth}body{font-family:'IBM Plex Sans',ui-sans-serif,system-ui,sans-serif}</style>
    @endif
    <style>
        html { scrollbar-gutter: stable; }
        .font-serif { font-family: 'Newsreader', ui-serif, Georgia, serif; }
        h1, h2, h3 { text-wrap: balance; }
        p { text-wrap: pretty; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased flex min-h-screen flex-col">

@include('partials.navbar')
@if (session('error'))
    @include('partials.flash-messages')
@endif

<main id="pageTransitionContent" class="flex-1 flex flex-col">
    <section class="relative overflow-hidden pt-[100px] sm:pt-[112px] text-white" style="background: linear-gradient(135deg, #0b2236 0%, #102d45 60%, #163a57 100%);">
        <svg aria-hidden="true" class="pointer-events-none absolute inset-0 h-full w-full opacity-[0.10]">
            <defs>
                <pattern id="maritimePatternReservasiForm" width="160" height="160" patternUnits="userSpaceOnUse">
                    <g fill="none" stroke="#9ed4f3" stroke-width="1">
                        <circle cx="120" cy="42" r="26" opacity=".55"/>
                        <circle cx="120" cy="42" r="15" opacity=".45"/>
                        <path d="M120 8v68M86 42h68" opacity=".35"/>
                        <path d="M0 126c20-10 40-10 60 0s40 10 60 0 40-10 60 0" opacity=".55"/>
                        <path d="M0 144c20-10 40-10 60 0s40 10 60 0 40-10 60 0" opacity=".35"/>
                    </g>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#maritimePatternReservasiForm)"/>
        </svg>
        <div aria-hidden="true" class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full opacity-25" style="background: radial-gradient(circle, rgba(158,212,243,.45) 0%, transparent 70%);"></div>

        <div class="relative max-w-7xl mx-auto px-5 sm:px-8 pb-10 sm:pb-12">
            <nav aria-label="Breadcrumb" class="text-xs text-white/60">
                <a href="{{ url('/') }}" class="hover:text-white transition">{{ __('messages.nav.beranda') }}</a>
                <span class="mx-2 text-white/35" aria-hidden="true">/</span>
                <a href="{{ route('reservasi.index') }}" class="hover:text-white transition">{{ __('messages.nav.reservasi') }}</a>
                <span class="mx-2 text-white/35" aria-hidden="true">/</span>
                <span class="text-white/90">@yield('heading')</span>
            </nav>
            <h1 class="mt-2 font-serif text-3xl sm:text-4xl leading-tight tracking-[-0.02em] text-white">@yield('heading')</h1>
            <p class="mt-3 max-w-2xl text-white/75 text-sm sm:text-base leading-7">@yield('subheading')</p>
        </div>

        @include('partials.wave-divider', ['tone' => 'to-light', 'to' => '#ffffff'])
    </section>

    <div class="pt-10 pb-12 sm:pb-16 flex-1">
        <div class="max-w-5xl mx-auto px-5 sm:px-8">
            <a href="{{ route('reservasi.index') }}" class="inline-flex items-center gap-2 mb-6 text-sm font-medium text-[#2f6f9f] hover:text-[#102d45] transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                {{ __('messages.form.back') }}
            </a>
            @if (session('success'))
                <div class="mb-8 rounded-xl border border-[#9ed4f3] bg-[#f3fbfd] p-6" role="status" aria-live="polite">
                    <div class="flex items-start gap-3">
                        <svg class="w-6 h-6 shrink-0 text-emerald-600 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-navy-900 text-base">{{ __('messages.form.success_title') }}</p>
                            @if(session('reservation_code'))
                                <div class="mt-3 flex flex-wrap items-center gap-2">
                                    <p class="text-sm font-mono font-semibold text-[#1f6f92] bg-white px-3 py-2 rounded border border-[#9ed4f3]/60 inline-block">
                                        {{ __('messages.form.code_label') }}: <span id="reservationCodeValue">{{ session('reservation_code') }}</span>
                                    </p>
                                    <button
                                        type="button"
                                        id="copyReservationCodeBtn"
                                        data-code="{{ session('reservation_code') }}"
                                        data-label-default="{{ __('messages.form.copy_code') }}"
                                        data-label-copied="{{ __('messages.form.code_copied') }}"
                                        data-label-failed="{{ __('messages.form.copy_failed') }}"
                                        class="inline-flex items-center gap-1.5 rounded-md border border-[#9ed4f3] bg-white px-3 py-2 text-xs font-semibold text-[#1f6f92] hover:bg-[#e8f6fc] transition"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="9" y="9" width="11" height="11" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M5 15H4a1 1 0 01-1-1V4a1 1 0 011-1h10a1 1 0 011 1v1"/></svg>
                                        <span>{{ __('messages.form.copy_code') }}</span>
                                    </button>
                                </div>
                            @endif
                            @if(session('reservation_summary'))
                                @php
                                    $summary = session('reservation_summary');
                                @endphp
                                <dl class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3 rounded-lg bg-white/80 border border-[#d7edf5] px-4 py-3 text-xs">
                                    <div>
                                        <dt class="text-slate-600">{{ __('messages.form.summary_date') }}</dt>
                                        <dd class="mt-0.5 font-semibold text-navy-900">{{ $summary['date'] ?? '-' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-slate-600">{{ __('messages.form.summary_time') }}</dt>
                                        <dd class="mt-0.5 font-semibold text-navy-900">{{ $summary['time'] ?? '-' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-slate-600">{{ $summary['quantity_label'] ?? '' }}</dt>
                                        <dd class="mt-0.5 font-semibold text-navy-900">{{ $summary['quantity'] ?? '-' }}</dd>
                                    </div>
                                </dl>
                            @endif
                            <p class="mt-3 text-sm text-slate-600 leading-relaxed">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
                <script>
                    (function () {
                        const btn = document.getElementById('copyReservationCodeBtn');
                        if (!btn) return;
                        const labelEl = btn.querySelector('span');
                        btn.addEventListener('click', async () => {
                            const code = btn.dataset.code || '';
                            try {
                                await navigator.clipboard.writeText(code);
                                if (labelEl) labelEl.textContent = btn.dataset.labelCopied;
                                setTimeout(() => {
                                    if (labelEl) labelEl.textContent = btn.dataset.labelDefault;
                                }, 2500);
                            } catch (e) {
                                window.prompt(btn.dataset.labelFailed, code);
                            }
                        });
                    })();
                </script>
            @endif
            @yield('content')
        </div>
    </div>

    @include('partials.wave-divider', ['tone' => 'to-dark', 'to' => '#102d45', 'class' => 'mt-auto relative -mb-px'])
</main>

@include('partials.page-transition')

@include('partials.footer')

</body>
</html>
