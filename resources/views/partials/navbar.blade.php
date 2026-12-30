<style>
    .nav-link { position: relative; }
    .nav-link.active { color:#9ed4f3; }
    .nav-link.active::after { content:''; position:absolute; left:0; bottom:-7px; width:100%; height:2px; background:#9ed4f3; border-radius:2px; }
    #siteHeader.is-scrolled { background:rgba(16,45,69,.97); box-shadow:0 8px 24px rgba(5,24,40,.18); border-color:rgba(255,255,255,.08); }
    #siteHeader.is-scrolled .nav-link { color:rgba(255,255,255,.82); }
    #siteHeader.is-scrolled .nav-link:hover { color:#fff; }
    #siteHeader.is-scrolled .nav-link.active, #siteHeader.is-scrolled .nav-link.active:hover { color:#9ed4f3; }
    #siteHeader.is-scrolled .search-action { color:rgba(255,255,255,.82); }
    #siteHeader.is-scrolled .login-button { border-color:rgba(255,255,255,.7); }
    :where(a, button):focus-visible { outline:2px solid #9ed4f3; outline-offset:3px; }
</style>

@php
    $isBeranda = request()->routeIs('beranda');
    $isTentang = request()->routeIs('tentang.*');
    $isKoleksi = request()->routeIs('koleksi.*');
    $isReservasi = request()->routeIs('reservasi.*');
@endphp

<header id="siteHeader" class="fixed top-0 inset-x-0 z-50 {{ $isBeranda ? 'bg-transparent' : 'bg-[#102d45] is-scrolled' }} border-b border-white/10 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-5 sm:px-8">
        <div class="flex items-center justify-between h-[76px]">
            <a href="{{ $isBeranda ? '#beranda' : url('/') }}" @if ($isBeranda) data-section="beranda" @endif class="flex items-center gap-3 group">
                <img src="{{ asset('images/watermarked_img_13837284486874836778.webp') }}" alt="Logo Marine Heritage Gallery" class="h-11 w-11 shrink-0 rounded-full object-cover">
                <div class="leading-tight whitespace-nowrap">
                    <div class="font-serif text-[15px] sm:text-[17px] font-semibold text-white tracking-wide">Marine Heritage</div>
                    <div class="text-[11px] tracking-[0.22em] sm:tracking-[0.28em] uppercase text-white/75">Gallery</div>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-3 lg:gap-8 text-sm lg:text-[15px] text-white/80">
                <a href="{{ $isBeranda ? '#beranda' : url('/') }}" @if ($isBeranda) data-section="beranda" @endif class="nav-link {{ $isBeranda ? 'active' : '' }} hover:text-white transition-colors" @if ($isBeranda) aria-current="page" @endif>{{ __('messages.nav.beranda') }}</a>
                <a href="{{ route('tentang.index') }}" class="nav-link {{ $isTentang ? 'active' : '' }} hover:text-white transition-colors" @if ($isTentang) aria-current="page" @endif>{{ __('messages.nav.tentang_kami') }}</a>
                <a href="{{ route('koleksi.index') }}" class="nav-link {{ $isKoleksi ? 'active' : '' }} hover:text-white transition-colors" @if ($isKoleksi) aria-current="page" @endif>{{ __('messages.nav.koleksi') }}</a>
                <a href="{{ route('reservasi.index') }}" class="nav-link {{ $isReservasi ? 'active' : '' }} hover:text-white transition-colors" @if ($isReservasi) aria-current="page" @endif>{{ __('messages.nav.reservasi') }}</a>
                <a href="{{ $isBeranda ? '#kontak' : url('/#kontak') }}" @if ($isBeranda) data-section="kontak" @endif class="nav-link hover:text-white transition-colors">{{ __('messages.nav.kontak') }}</a>
            </nav>

            <div class="flex items-center gap-2 lg:gap-3">
                <div class="hidden md:inline-flex items-center gap-0.5 rounded-full border border-white/35 backdrop-blur-sm bg-white/10 p-0.5 text-xs font-medium">
                    <a href="{{ route('locale.switch', 'id') }}" @if (app()->getLocale() === 'id') aria-current="true" @endif class="px-2 py-1 rounded-full transition {{ app()->getLocale() === 'id' ? 'bg-white text-[#123b5d]' : 'text-white/80 hover:text-white' }}">ID</a>
                    <a href="{{ route('locale.switch', 'en') }}" @if (app()->getLocale() === 'en') aria-current="true" @endif class="px-2 py-1 rounded-full transition {{ app()->getLocale() === 'en' ? 'bg-white text-[#123b5d]' : 'text-white/80 hover:text-white' }}">EN</a>
                </div>
                <button type="button" id="searchModalBtn" aria-label="{{ __('messages.nav.search') }}" aria-expanded="false" aria-controls="searchModal" class="search-action hidden md:inline-flex w-10 h-10 items-center justify-center rounded-full text-white/90 hover:text-white hover:bg-white/10 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5" stroke-linecap="round"/>
                    </svg>
                </button>
                <a href="{{ route('admin.login') }}" class="login-button hidden md:inline-flex items-center justify-center rounded-md border border-white/80 px-3.5 lg:px-5 py-2 text-sm font-medium text-white hover:bg-white hover:text-[#123b5d] transition">{{ __('messages.nav.login') }}</a>
                <button type="button" id="mobileMenuBtn" aria-label="{{ __('messages.nav.menu') }}" aria-expanded="false" aria-controls="mobileMenu" class="md:hidden w-11 h-11 inline-flex items-center justify-center rounded-full text-white/80 hover:bg-white/10 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
    <!-- Mobile menu -->
    <div id="mobileMenu" class="md:hidden hidden border-t border-white/10 bg-[#123b5d]">
        <form method="GET" action="{{ route('koleksi.index') }}" class="px-5 pt-4">
            <label for="mobileSearchInput" class="sr-only">{{ __('messages.nav.search') }}</label>
            <div class="relative flex items-center">
                <input
                    id="mobileSearchInput"
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="{{ __('messages.nav.search_placeholder') }}"
                    class="w-full rounded-lg border border-white/25 bg-white/10 py-2.5 pl-4 pr-11 text-sm text-white placeholder:text-white/65 focus:border-[#9ed4f3] focus:outline-none"
                >
                <button type="submit" aria-label="{{ __('messages.nav.search_submit') }}" class="absolute right-1.5 inline-flex h-9 w-9 items-center justify-center rounded-md text-white/85 hover:bg-white/10 hover:text-white transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>
        </form>
        <div class="px-5 pt-4 flex items-center gap-3 text-xs text-white/75">
            <span class="tracking-[0.16em] uppercase">{{ __('messages.nav.language') }}</span>
            <div class="inline-flex items-center gap-0.5 rounded-full border border-white/35 p-0.5 font-medium">
                <a href="{{ route('locale.switch', 'id') }}" @if (app()->getLocale() === 'id') aria-current="true" @endif class="min-h-11 min-w-11 inline-flex items-center justify-center px-2.5 py-1 rounded-full transition {{ app()->getLocale() === 'id' ? 'bg-white text-[#123b5d]' : 'text-white/80 hover:text-white' }}">ID</a>
                <a href="{{ route('locale.switch', 'en') }}" @if (app()->getLocale() === 'en') aria-current="true" @endif class="min-h-11 min-w-11 inline-flex items-center justify-center px-2.5 py-1 rounded-full transition {{ app()->getLocale() === 'en' ? 'bg-white text-[#123b5d]' : 'text-white/80 hover:text-white' }}">EN</a>
            </div>
        </div>
        <nav class="px-5 py-4 flex flex-col gap-3 text-[15px] text-white/85">
            <a href="{{ $isBeranda ? '#beranda' : url('/') }}" class="py-2 {{ $isBeranda ? 'text-[#9ed4f3] font-medium' : 'hover:text-white' }}" @if ($isBeranda) aria-current="page" @endif>{{ __('messages.nav.beranda') }}</a>
            <a href="{{ route('tentang.index') }}" class="py-2 {{ $isTentang ? 'text-[#9ed4f3] font-medium' : 'hover:text-white' }}" @if ($isTentang) aria-current="page" @endif>{{ __('messages.nav.tentang_kami') }}</a>
            <a href="{{ route('koleksi.index') }}" class="py-2 {{ $isKoleksi ? 'text-[#9ed4f3] font-medium' : 'hover:text-white' }}" @if ($isKoleksi) aria-current="page" @endif>{{ __('messages.nav.koleksi') }}</a>
            <a href="{{ route('reservasi.index') }}" class="py-2 {{ $isReservasi ? 'text-[#9ed4f3] font-medium' : 'hover:text-white' }}" @if ($isReservasi) aria-current="page" @endif>{{ __('messages.nav.reservasi') }}</a>
            <a href="{{ $isBeranda ? '#kontak' : url('/#kontak') }}" class="py-2 hover:text-white">{{ __('messages.nav.kontak') }}</a>
        </nav>
        <div class="px-5 pb-5 pt-3 border-t border-white/10">
            <a href="{{ route('admin.login') }}" class="flex w-full items-center justify-center rounded-md border border-white/60 px-4 py-2.5 text-sm font-medium text-white hover:bg-white hover:text-[#123b5d] transition">{{ __('messages.nav.login') }}</a>
        </div>
    </div>
</header>

<!-- Search modal (desktop) -->
<div id="searchModal" role="dialog" aria-modal="true" aria-labelledby="searchModalTitle" class="fixed inset-0 z-[70] hidden items-start justify-center px-5 pt-24 sm:pt-32">
    <div id="searchModalBackdrop" class="absolute inset-0 bg-[#071827]/70 backdrop-blur-xs"></div>
    <div class="relative w-full max-w-xl rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-2xl">
        <div class="flex items-center justify-between gap-3 mb-4">
            <h2 id="searchModalTitle" class="font-serif text-xl text-navy-900">{{ __('messages.nav.search') }}</h2>
            <button type="button" id="searchModalClose" aria-label="{{ __('messages.footer.close') }}" class="inline-flex h-9 w-9 items-center justify-center rounded-full text-slate-500 hover:bg-slate-100 hover:text-navy-900 transition">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <form method="GET" action="{{ route('koleksi.index') }}" class="flex flex-col sm:flex-row gap-3">
            <label for="searchModalInput" class="sr-only">{{ __('messages.nav.search_placeholder') }}</label>
            <input
                id="searchModalInput"
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="{{ __('messages.nav.search_placeholder') }}"
                class="flex-1 rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-500 focus:border-[#1f6f92] focus:ring-2 focus:ring-[#1f6f92]/20 outline-none"
            >
            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-navy-950 px-6 py-3 text-sm font-semibold text-white hover:bg-navy-800 transition">
                {{ __('messages.nav.search') }}
            </button>
        </form>
    </div>
</div>

<script>
    (function () {
        // Navbar tetap fokus pada halaman aktif; scroll hanya mengubah background di Beranda.
        const siteHeader = document.getElementById('siteHeader');
        const isHomePage = window.location.pathname === '/';
        function updateHeader() {
            if (siteHeader && isHomePage) siteHeader.classList.toggle('is-scrolled', window.scrollY > 40);
        }
        updateHeader();
        window.addEventListener('scroll', updateHeader, { passive: true });

        // Mobile menu with clean focus trap (no duplicate listeners)
        const btn = document.getElementById('mobileMenuBtn');
        const menu = document.getElementById('mobileMenu');
        if (btn && menu) {
            const focusableSelector = 'a[href], button:not([disabled]), input:not([disabled])';
            function handleTrapFocus(e) {
                if (e.key !== 'Tab') return;
                const focusables = [btn, ...Array.from(menu.querySelectorAll(focusableSelector))];
                const first = focusables[0];
                const last = focusables[focusables.length - 1];
                if (e.shiftKey && document.activeElement === first) {
                    last.focus();
                    e.preventDefault();
                } else if (!e.shiftKey && document.activeElement === last) {
                    first.focus();
                    e.preventDefault();
                }
            }
            const setMenuState = (isOpen) => {
                menu.classList.toggle('hidden', !isOpen);
                btn.setAttribute('aria-expanded', String(isOpen));
                if (isOpen) {
                    document.addEventListener('keydown', handleTrapFocus);
                    const first = menu.querySelector(focusableSelector);
                    if (first) first.focus();
                } else {
                    document.removeEventListener('keydown', handleTrapFocus);
                }
            };
            btn.addEventListener('click', () => setMenuState(menu.classList.contains('hidden')));
            menu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => setMenuState(false)));
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !menu.classList.contains('hidden')) {
                    setMenuState(false);
                    btn.focus();
                }
            });
        }

        // Desktop search modal
        const searchBtn = document.getElementById('searchModalBtn');
        const searchModal = document.getElementById('searchModal');
        const searchBackdrop = document.getElementById('searchModalBackdrop');
        const searchClose = document.getElementById('searchModalClose');
        const searchInput = document.getElementById('searchModalInput');

        function setSearchState(isOpen) {
            if (!searchModal || !searchBtn) return;
            searchModal.classList.toggle('hidden', !isOpen);
            searchModal.classList.toggle('flex', isOpen);
            searchBtn.setAttribute('aria-expanded', String(isOpen));
            document.body.style.overflow = isOpen ? 'hidden' : '';
            if (isOpen) {
                setTimeout(() => searchInput && searchInput.focus(), 20);
            } else if (document.activeElement && searchModal.contains(document.activeElement)) {
                searchBtn.focus();
            }
        }
        searchBtn?.addEventListener('click', () => setSearchState(true));
        searchClose?.addEventListener('click', () => setSearchState(false));
        searchBackdrop?.addEventListener('click', () => setSearchState(false));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && searchModal && !searchModal.classList.contains('hidden')) {
                setSearchState(false);
            }
        });
    })();
</script>
