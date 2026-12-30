<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('messages.meta.title') }}</title>
    <meta name="description" content="{{ __('messages.meta.description') }}">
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
        :root { --mhg-navy: #102d45; --mhg-blue: #2f6f9f; --mhg-ink: #18344a; --mhg-muted: #667785; }
        html { scrollbar-gutter: stable; }
        .font-serif { font-family: 'Newsreader', ui-serif, Georgia, serif; }
        .hero-slide { transition: opacity 700ms ease; }
        .hero-slide.is-active { opacity: 1; pointer-events: auto; }
        .hero-slide:not(.is-active) { opacity: 0; pointer-events: none; }
        .texture-section { position:relative; isolation:isolate; overflow:hidden; }
        .texture-section::before { content:''; position:absolute; inset:0; z-index:-1; opacity:.045; background-image:radial-gradient(circle at 20% 20%, #2f8fb3 1px, transparent 1px), radial-gradient(circle at 80% 70%, #2f8fb3 1px, transparent 1px); background-size:28px 28px, 34px 34px; pointer-events:none; }
        section h2::after { content:''; display:block; width:48px; height:3px; margin:18px auto 0; border-radius:99px; background:linear-gradient(90deg,#2f8fb3,#9ed4f3); }
        section h2.left-accent::after { margin:18px 0 0; }
        .reveal { opacity:1; transform:none; }
        html.js-enabled .reveal { opacity:1; transform:translateY(14px); transition:opacity .55s ease, transform .55s ease; }
        html.js-enabled .reveal.is-visible { opacity:1; transform:none; }
        @media print {
            html.js-enabled .reveal { opacity:1 !important; transform:none !important; }
        }
        @media (prefers-reduced-motion: reduce) {
            html.js-enabled .reveal { opacity:1; transform:none; transition:none; }
        }
        .hero-grain { position:absolute; inset:0; pointer-events:none; opacity:.04; background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 180 180' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.35'/%3E%3C/svg%3E"); mix-blend-mode:soft-light; }
        @media (max-width: 640px) { .hero-grain { opacity:.02; } }
        :where(a, button):focus-visible { outline:2px solid #9ed4f3; outline-offset:3px; }
        h1, h2, h3 { text-wrap: balance; }
        p { text-wrap: pretty; }
        .card-lift { transition:transform .3s ease, box-shadow .3s ease, border-color .3s ease; }
        .card-lift:hover { transform:translateY(-5px); box-shadow:0 18px 38px -18px rgba(16,45,69,.35); }
    </style>
    <script>document.documentElement.classList.add('js-enabled');</script>
</head>
<body class="bg-white text-slate-800 antialiased">

    <!-- NAVBAR -->
    @include('partials.navbar')
    @include('partials.flash-messages')

    <main id="pageTransitionContent">

    <!-- HERO -->
    <section id="beranda" class="relative min-h-[640px] h-[74svh] pt-[76px] overflow-hidden bg-navy-950 flex flex-col">
        <div class="absolute inset-0" id="heroSlides">
            <div class="hero-grain"></div>
            <div class="hero-slide is-active absolute inset-0">
                <img src="{{ asset('images/logo1.webp') }}" alt="{{ __('messages.hero.alt_slide_1') }}" class="w-full h-full object-cover brightness-[.72] saturate-[1.05]">
                <div class="absolute inset-0" style="background: linear-gradient(90deg, rgba(7,24,39,0.92) 0%, rgba(11,34,54,0.68) 52%, rgba(11,34,54,0.28) 100%);"></div>
            </div>
            <div class="hero-slide absolute inset-0">
                <img src="{{ asset('images/watermarked_img_3477835410553399527.webp') }}" alt="{{ __('messages.hero.alt_slide_2') }}" class="w-full h-full object-cover brightness-[.72] saturate-[1.05]">
                <div class="absolute inset-0" style="background: linear-gradient(90deg, rgba(7,24,39,0.92) 0%, rgba(11,34,54,0.68) 52%, rgba(11,34,54,0.28) 100%);"></div>
            </div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-8 flex-1 w-full flex items-end pb-8 sm:pb-10">
            <div class="w-full">
                <p class="text-white/70 tracking-[0.25em] uppercase text-xs mb-5 font-medium">{{ __('messages.hero.eyebrow') }}</p>
                <h1 class="font-serif text-white text-[44px] sm:text-[58px] lg:text-[68px] leading-[1.06] tracking-[-0.02em] font-semibold">
                    {{ __('messages.hero.title') }}
                    <span class="block mt-1">{{ __('messages.hero.title_second') }}</span>
                </h1>
                <p class="mt-4 text-white/80 text-[16px] sm:text-[18px] leading-7 max-w-[510px]">
                    {{ __('messages.hero.subtitle') }}
                </p>
                <div class="mt-5 flex flex-wrap items-center gap-4">
                    <a href="{{ route('reservasi.index') }}" class="inline-flex items-center gap-3 bg-white text-navy-900 px-7 py-3.5 rounded-md font-medium hover:bg-slate-100 transition group">
                        {{ __('messages.hero.reservation') }}
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                    </a>
                    <a href="https://g.co/arts/YkBkZiz1gKJnZRXB9" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-3 border border-white/60 text-white px-7 py-3.5 rounded-md font-medium hover:bg-white/10 transition group">
                        {{ __('messages.hero.virtual_tour') }}
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                    </a>
                </div>

            </div>
        </div>

        <!-- Hero bottom controls, tetap menyatu dengan konten utama -->
        <div class="relative z-10 mt-8 pb-8 sm:pb-10">
            <div class="max-w-7xl mx-auto px-5 sm:px-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="text-white">
                    <div class="flex items-baseline gap-4 sm:gap-5" aria-live="polite" aria-atomic="true">
                        <span id="heroIndex" class="font-serif text-3xl sm:text-4xl font-light tracking-tight"><span class="text-white">01</span><span class="text-white/65 text-2xl sm:text-3xl">/02</span></span>
                        <span id="heroLabel" class="text-white/80 text-sm sm:text-[15px] tracking-[0.04em]">{{ __('messages.hero.slide_1') }}</span>
                    </div>
                    <div class="mt-2 flex flex-wrap items-center gap-x-3 text-xs sm:text-sm text-white/70">
                        <span>{{ __('messages.hero.address') }}</span>
                        <span class="text-white/40">·</span>
                        <span>{{ __('messages.hero.hours') }}</span>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <button id="heroPrev" aria-label="{{ __('messages.hero.previous') }}" class="w-11 h-11 sm:w-12 sm:h-12 rounded-full border border-white/40 text-white inline-flex items-center justify-center hover:bg-white/10 transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-5-5 5 5 5"/></svg>
                    </button>
                    <button id="heroNext" aria-label="{{ __('messages.hero.next') }}" class="w-11 h-11 sm:w-12 sm:h-12 rounded-full border border-white/40 text-white inline-flex items-center justify-center hover:bg-white/10 transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- KOLEKSI -->
    <section id="koleksi" class="texture-section reveal py-[88px] sm:py-[104px] bg-[#f6f9fc]">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="text-center max-w-3xl mx-auto">
                <p class="text-navy-700/80 tracking-[0.2em] uppercase text-xs font-semibold mb-4">{{ __('messages.koleksi.eyebrow') }}</p>
                <h2 class="font-serif text-[36px] sm:text-[46px] text-navy-900 leading-[1.15] tracking-[-0.02em]">{{ __('messages.koleksi.title') }}</h2>
                <p class="mt-5 text-slate-600 text-lg leading-relaxed">{{ __('messages.koleksi.subtitle') }}</p>
            </div>

            <div class="mt-10 grid md:grid-cols-3 gap-6">
                @forelse ($featured as $item)
                    <a href="{{ route('koleksi.show', $item) }}" class="card-lift flex flex-col bg-white rounded-xl overflow-hidden shadow-[0_8px_30px_-12px_rgba(16,45,69,0.2)] border border-slate-100 hover:border-[#9ed4f3] group">
                        <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                            <img src="{{ $item->image_url }}" alt="{{ $item->title() }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="p-5 lg:p-7 flex-1 flex flex-col">
                            <p class="text-[#1f6f92] text-xs tracking-[0.18em] uppercase font-semibold mb-3">{{ $item->categoryLabel() }}</p>
                            <h3 class="font-sans text-[22px] font-semibold text-navy-900 leading-snug">{{ $item->title() }}</h3>
                            <p class="mt-3 text-slate-600 text-[15px] leading-7">{{ $item->description() }}</p>
                            <span class="mt-auto pt-5 border-t border-slate-100 inline-flex items-center gap-2 text-navy-800 font-medium group/link">
                                {{ __('messages.koleksi.more') }}
                                <svg class="w-4 h-4 group-hover/link:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                            </span>
                        </div>
                    </a>
                @empty
                    <p class="col-span-full text-center text-slate-500">{{ __('messages.koleksi.empty') }}</p>
                @endforelse
            </div>

            <div class="mt-12 text-center">
                <a href="{{ route('koleksi.index') }}" class="inline-flex items-center gap-3 text-navy-800 font-medium hover:text-navy-700 transition group border-b border-navy-800/30 pb-1">
                    {{ __('messages.koleksi.all') }}
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- TATA TERTIB KUNJUNGAN -->
    <section id="tata-tertib" class="texture-section reveal pt-[88px] sm:pt-[104px] pb-0 bg-white border-t border-[#dbe8f1]">
        <div class="max-w-5xl mx-auto px-5 sm:px-8 pb-20 sm:pb-24">
            <div class="text-center max-w-2xl mx-auto mb-12 sm:mb-14">
                <p class="text-[#1f6f92] tracking-[0.24em] uppercase text-[11px] font-semibold mb-4">{{ __('messages.tata_tertib.eyebrow') }}</p>
                <h2 class="font-serif text-[36px] sm:text-[46px] text-navy-900 leading-[1.15] tracking-[-0.02em]">{{ __('messages.tata_tertib.title') }}</h2>
                <p class="mt-5 text-slate-600 text-base sm:text-[17px] leading-7">{{ __('messages.tata_tertib.subtitle') }}</p>
            </div>

            <ol class="grid md:grid-cols-2 gap-x-12 border-b border-slate-200">
                @foreach (__('messages.tata_tertib.items') as $item)
                    <li class="flex items-start gap-5 border-t border-slate-200 py-6 sm:py-7">
                        <span aria-hidden="true" class="text-sm font-medium tabular-nums text-[#1f6f92] leading-6 shrink-0 w-7">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <div>
                            <h3 class="text-[15px] sm:text-base font-semibold text-navy-900 leading-6">{{ $item['title'] }}</h3>
                            <p class="mt-1.5 text-sm leading-6 text-slate-600">{{ $item['description'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>

            <p class="mt-8 text-sm text-slate-600 text-center">
                {{ __('messages.tata_tertib.note') }}
                <a href="{{ route('reservasi.kunjungan') }}" class="font-medium text-[#1f6f92] underline decoration-[#9ed4f3] underline-offset-4 hover:text-navy-900 transition">{{ __('messages.tata_tertib.note_link') }}</a>.
            </p>
        </div>

        @include('partials.wave-divider', ['tone' => 'to-dark', 'to' => '#102d45'])
    </section>

    </main>

    <!-- FOOTER -->
    @include('partials.footer')

    @include('partials.page-transition')

    <script>
        (function () {
            // Hero carousel
            const slides = Array.from(document.querySelectorAll('.hero-slide'));
            const labels = ['{{ __('messages.hero.slide_1') }}', '{{ __('messages.hero.slide_2') }}'];
            const indexEl = document.getElementById('heroIndex');
            const labelEl = document.getElementById('heroLabel');
            const prev = document.getElementById('heroPrev');
            const next = document.getElementById('heroNext');
            let current = 0;

            function render(i) {
                slides.forEach((s, idx) => s.classList.toggle('is-active', idx === i));
                if (indexEl) indexEl.innerHTML = '<span class="text-white">' + String(i + 1).padStart(2, '0') + '</span><span class="text-white/65 text-2xl sm:text-3xl">/' + String(slides.length).padStart(2, '0') + '</span>';
                if (labelEl) labelEl.textContent = labels[i] || '';
            }
            function go(step) {
                current = (current + step + slides.length) % slides.length;
                render(current);
            }
            if (slides.length) {
                render(0);
                prev && prev.addEventListener('click', () => go(-1));
                next && next.addEventListener('click', () => go(1));
            }

            // Animasi masuk section saat mulai terlihat (fallback segera jika hash jump)
            const revealSections = document.querySelectorAll('.reveal');
            const revealNow = (el) => el.classList.add('is-visible');
            if (window.location.hash) {
                revealSections.forEach(revealNow);
            }
            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        revealNow(entry.target);
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.05 });
            revealSections.forEach(section => revealObserver.observe(section));
            setTimeout(() => revealSections.forEach(revealNow), 900);
        })();
    </script>
</body>
</html>
