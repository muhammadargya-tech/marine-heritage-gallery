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
        .font-serif { font-family: 'Newsreader', ui-serif, Georgia, serif; }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased flex min-h-screen flex-col">

@include('partials.navbar')

<main id="pageTransitionContent" class="flex-1 mt-[76px]">
    <div class="relative overflow-hidden bg-navy-900 text-white py-14 sm:py-16">
        <img src="{{ asset(request()->routeIs('reservasi.ruang') ? 'images/watermarked_img_3477835410553399527.webp' : 'images/images (2).png') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-35">
        <div class="absolute inset-0 bg-gradient-to-r from-[#0b2236]/95 via-[#102d45]/80 to-[#102d45]/55"></div>
        <div class="relative max-w-5xl mx-auto px-5 sm:px-8">
            <p class="text-[#9ed4f3] tracking-[0.24em] uppercase text-[11px] font-semibold mb-4">{{ __('messages.reservasi.eyebrow') }}</p>
            <h1 class="font-serif text-3xl sm:text-4xl leading-tight">@yield('heading')</h1>
            <p class="mt-4 text-white/75 max-w-2xl leading-7">@yield('subheading')</p>
        </div>
    </div>

    <div class="py-10">
        <div class="max-w-5xl mx-auto px-5 sm:px-8">
            <a href="{{ url('/#reservasi') }}" class="inline-flex items-center gap-2 mb-6 text-sm font-medium text-[#2f6f9f] hover:text-[#102d45] transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                {{ __('messages.form.back') }}
            </a>
            @if (session('success'))
                <div class="mb-8 rounded-xl border border-[#9ed4f3] bg-[#f3fbfd] p-6">
                    <div class="flex items-start gap-3">
                        <svg class="w-6 h-6 shrink-0 text-emerald-600 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div class="flex-1">
                            <p class="font-semibold text-navy-900 text-base">{{ __('messages.form.success_title') }}</p>
                            @if(session('reservation_code'))
                                <p class="mt-3 text-sm font-mono font-semibold text-[#1f6f92] bg-white px-3 py-2 rounded border border-[#9ed4f3]/50 inline-block">
                                    {{ __('messages.form.code_label') }}: {{ session('reservation_code') }}
                                </p>
                            @endif
                            <p class="mt-3 text-sm text-slate-600 leading-relaxed">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</main>

@include('partials.page-transition')

<footer class="bg-navy-950 text-white/60 text-sm">
    <div class="max-w-5xl mx-auto px-5 sm:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-3">
        <span>© {{ date('Y') }} {{ __('messages.meta.title') }}</span>
        <a href="{{ url('/') }}" class="hover:text-white transition">{{ __('messages.form.home') }}</a>
    </div>
</footer>

</body>
</html>
