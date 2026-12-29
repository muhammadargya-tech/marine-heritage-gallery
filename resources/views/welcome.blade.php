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
        .font-serif { font-family: 'Newsreader', ui-serif, Georgia, serif; }
        .hero-slide { transition: opacity 700ms ease; }
        .hero-slide.is-active { opacity: 1; pointer-events: auto; }
        .hero-slide:not(.is-active) { opacity: 0; pointer-events: none; }
        .texture-section { position:relative; isolation:isolate; overflow:hidden; }
        .texture-section::before { content:''; position:absolute; inset:0; z-index:-1; opacity:.045; background-image:radial-gradient(circle at 20% 20%, #2f8fb3 1px, transparent 1px), radial-gradient(circle at 80% 70%, #2f8fb3 1px, transparent 1px); background-size:28px 28px, 34px 34px; pointer-events:none; }
        section h2::after { content:''; display:block; width:48px; height:3px; margin:18px auto 0; border-radius:99px; background:linear-gradient(90deg,#2f8fb3,#9ed4f3); }
        .reveal { opacity:1; transform:none; }
        html.js-enabled .reveal { opacity:0; transform:translateY(18px); transition:opacity .7s ease, transform .7s ease; }
        html.js-enabled .reveal.is-visible { opacity:1; transform:none; }
        @media (prefers-reduced-motion: reduce) {
            html.js-enabled .reveal { opacity:1; transform:none; transition:none; }
        }
        .hero-grain { position:absolute; inset:0; pointer-events:none; opacity:.04; background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 180 180' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.35'/%3E%3C/svg%3E"); mix-blend-mode:soft-light; }
        @media (max-width: 640px) { .hero-grain { opacity:.02; } }
        :where(a, button):focus-visible { outline:2px solid #9ed4f3; outline-offset:3px; }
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
                <div class="absolute inset-0 bg-gradient-to-r from-[#071827]/90 via-[#0b2236]/68 to-[#0b2236]/28"></div>
            </div>
            <div class="hero-slide absolute inset-0">
                <img src="{{ asset('images/watermarked_img_3477835410553399527.webp') }}" alt="{{ __('messages.hero.alt_slide_2') }}" class="w-full h-full object-cover brightness-[.72] saturate-[1.05]">
                <div class="absolute inset-0 bg-gradient-to-r from-[#071827]/90 via-[#0b2236]/68 to-[#0b2236]/28"></div>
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
                    <a href="https://g.co/arts/YkBkZiz1gKJnZRXB9" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-3 bg-white text-navy-900 px-7 py-3.5 rounded-md font-medium hover:bg-slate-100 transition group">
                        {{ __('messages.hero.virtual_tour') }}
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                    </a>
                    <a href="#reservasi" class="inline-flex items-center gap-3 border border-white/60 text-white px-7 py-3.5 rounded-md font-medium hover:bg-white/10 transition group">
                        {{ __('messages.hero.reservation') }}
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                    </a>
                </div>

            </div>
        </div>

        <!-- Hero bottom controls, tetap menyatu dengan konten utama -->
        <div class="relative z-10 mt-8 pb-8 sm:pb-10">
            <div class="max-w-7xl mx-auto px-5 sm:px-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="text-white">
                    <div class="flex items-baseline gap-4 sm:gap-5">
                        <span id="heroIndex" class="font-serif text-3xl sm:text-4xl font-light tracking-tight"><span class="text-white">01</span><span class="text-white/45 text-2xl sm:text-3xl">/02</span></span>
                        <span id="heroLabel" class="text-white/75 text-sm sm:text-[15px] tracking-[0.04em]">{{ __('messages.hero.slide_1') }}</span>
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
                    <a href="{{ route('koleksi.show', $item) }}" aria-label="{{ $item->title() }}" class="card-lift flex flex-col bg-white rounded-xl overflow-hidden shadow-[0_8px_30px_-12px_rgba(16,45,69,0.2)] border border-slate-100 hover:border-[#9ed4f3] group">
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

    <!-- RESERVASI -->
    <section id="reservasi" class="reveal py-[88px] sm:py-[104px] bg-white">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="max-w-3xl mx-auto text-center">
                <p class="text-[#1f6f92] tracking-[0.24em] uppercase text-[11px] font-semibold mb-5">{{ __('messages.reservasi.eyebrow') }}</p>
                <h2 class="font-serif text-[36px] sm:text-[46px] text-navy-900 leading-[1.15] tracking-[-0.02em]">{{ __('messages.reservasi.title_1') }}<br><em class="font-normal text-[#2f6f9f]">{{ __('messages.reservasi.title_2') }}</em></h2>
                <p class="mt-6 text-slate-600 text-[16px] leading-[1.85]">{{ __('messages.reservasi.subtitle') }}</p>
            </div>
            <div class="mt-12 grid md:grid-cols-2 gap-6 max-w-4xl mx-auto">
                <a href="{{ route('reservasi.kunjungan') }}" class="card-lift group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white text-left shadow-[0_12px_35px_-22px_rgba(16,45,69,.35)] hover:border-[#70bdd4]">
                    <div class="aspect-[4/3] overflow-hidden">
                        <img src="{{ asset('images/images (2).png') }}" alt="{{ __('messages.reservasi.visit.title') }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                    </div>
                    <div class="flex flex-1 flex-col p-7">
                        <h3 class="font-serif text-2xl text-navy-900">{{ __('messages.reservasi.visit.title') }}</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-600">{{ __('messages.reservasi.visit.description') }}</p>
                        <span class="mt-auto pt-5 border-t border-slate-100 inline-flex items-center gap-2 text-sm font-medium text-navy-900">
                            {{ __('messages.reservasi.visit.cta') }}
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                        </span>
                    </div>
                </a>
                <a href="{{ route('reservasi.ruang') }}" class="card-lift group flex flex-col overflow-hidden rounded-xl border border-[#9ed4f3] bg-[#f3fbfd] text-left shadow-[0_12px_35px_-22px_rgba(47,143,179,.5)] hover:border-[#2f8fb3]">
                    <div class="aspect-[4/3] overflow-hidden">
                        <img src="{{ asset('images/watermarked_img_3477835410553399527.webp') }}" alt="{{ __('messages.reservasi.room.title') }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                    </div>
                    <div class="flex flex-1 flex-col p-7">
                        <h3 class="font-serif text-2xl text-navy-900">{{ __('messages.reservasi.room.title') }}</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-600">{{ __('messages.reservasi.room.description') }}</p>
                        <span class="mt-auto pt-5 border-t border-[#d7edf5] inline-flex items-center gap-2 text-sm font-medium text-navy-900">
                            {{ __('messages.reservasi.room.cta') }}
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                        </span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- PAMERAN UNGGULAN -->
    <section id="pameran" class="texture-section reveal py-[88px] sm:py-[104px] bg-white">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-12">
                <div>
                    <p class="text-navy-700/80 tracking-[0.2em] uppercase text-xs font-semibold mb-4">{{ __('messages.pameran.eyebrow') }}</p>
                    <h2 class="font-serif text-[36px] sm:text-[46px] text-navy-900 leading-[1.15] tracking-[-0.02em]">{{ __('messages.pameran.title') }}</h2>
                </div>
                <p class="text-slate-600 max-w-md leading-7 md:text-right">{{ __('messages.pameran.subtitle') }}</p>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <!-- Pameran 1 -->
                <a href="#" class="group relative block rounded-2xl overflow-hidden min-h-[400px] sm:min-h-[450px] shadow-[0_12px_40px_-15px_rgba(16,45,69,0.35)]">
                    <img src="https://images.unsplash.com/photo-1590487988256-9ed24133863e?auto=format&fit=crop&w=1200&q=80" alt="{{ __('messages.pameran.items.traces.alt') }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0b2236]/90 via-[#0b2236]/35 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-8 sm:p-10">
                        <p class="text-white/70 text-xs tracking-[0.2em] uppercase font-semibold mb-3">{{ __('messages.pameran.badge') }}</p>
                        <h3 class="font-serif text-3xl sm:text-4xl text-white leading-tight">{{ __('messages.pameran.items.traces.title') }}</h3>
                        <p class="mt-3 text-white/80 leading-7 max-w-md">{{ __('messages.pameran.items.traces.description') }}</p>
                        <span class="inline-flex items-center gap-2 mt-6 text-white font-medium">
                            {{ __('messages.pameran.more') }}
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                        </span>
                    </div>
                </a>

                <!-- Pameran 2 -->
                <a href="#" class="group relative block rounded-2xl overflow-hidden min-h-[400px] sm:min-h-[450px] shadow-[0_12px_40px_-15px_rgba(16,45,69,0.35)]">
                    <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=1200&q=80" alt="{{ __('messages.pameran.items.navigation.alt') }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0b2236]/90 via-[#0b2236]/35 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-8 sm:p-10">
                        <p class="text-white/70 text-xs tracking-[0.2em] uppercase font-semibold mb-3">{{ __('messages.pameran.badge') }}</p>
                        <h3 class="font-serif text-3xl sm:text-4xl text-white leading-tight">{{ __('messages.pameran.items.navigation.title') }}</h3>
                        <p class="mt-3 text-white/80 leading-7 max-w-md">{{ __('messages.pameran.items.navigation.description') }}</p>
                        <span class="inline-flex items-center gap-2 mt-6 text-white font-medium">
                            {{ __('messages.pameran.more') }}
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                        </span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    </main>

    <!-- FOOTER -->
    @include('partials.footer')

    @include('partials.page-transition')

    <!-- Video Modal -->
    <div id="videoModal" class="fixed inset-0 z-[60] hidden items-center justify-center p-5">
        <div id="videoModalBackdrop" class="absolute inset-0 bg-[#0b2236]/80"></div>
        <div class="relative w-full max-w-4xl aspect-video bg-black rounded-xl overflow-hidden shadow-2xl">
            <button id="closeVideoModal" aria-label="{{ __('messages.footer.close') }}" class="absolute top-3 right-3 z-10 w-10 h-10 rounded-full bg-black/50 text-white hover:bg-black/70 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
            <iframe id="videoFrame" class="w-full h-full" src="" title="{{ __('messages.footer.video_title') }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
    </div>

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
                if (indexEl) indexEl.innerHTML = '<span class="text-white">' + String(i + 1).padStart(2, '0') + '</span><span class="text-white/45 text-2xl sm:text-3xl">/' + String(slides.length).padStart(2, '0') + '</span>';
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

            // Video modal
            const playBtn = document.getElementById('playVideoBtn');
            const modal = document.getElementById('videoModal');
            const backdrop = document.getElementById('videoModalBackdrop');
            const closeBtn = document.getElementById('closeVideoModal');
            const frame = document.getElementById('videoFrame');
            // Ganti dengan URL video YouTube museum Anda, contoh: https://www.youtube.com/embed/VIDEO_ID?autoplay=1&rel=0
            const videoUrl = 'https://www.youtube.com/embed/ZjC8m6D0W6A?autoplay=1&rel=0&modestbranding=1';

            function openModal() {
                if (!modal) return;
                frame.src = videoUrl;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }
            function closeModal() {
                if (!modal) return;
                frame.src = '';
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.style.overflow = '';
            }
            playBtn && playBtn.addEventListener('click', openModal);
            backdrop && backdrop.addEventListener('click', closeModal);
            closeBtn && closeBtn.addEventListener('click', closeModal);
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeModal();
            });

            // Animasi masuk section saat mulai terlihat
            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });
            document.querySelectorAll('.reveal').forEach(section => revealObserver.observe(section));
        })();
    </script>
</body>
</html>
