<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('messages.admin.panel')) - {{ __('messages.meta.title') }}</title>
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
                            navy: { 950: '#0b2236', 900: '#102d45', 800: '#163a57', 700: '#1d4d72' }
                        }
                    }
                }
            }
        </script>
    @endif
    <style>
        html{scroll-behavior:smooth;scrollbar-gutter:stable}
        body{font-family:'IBM Plex Sans',ui-sans-serif,system-ui,sans-serif}
        .font-serif{font-family:'Newsreader',ui-serif,Georgia,serif}
        :where(a, button, input, select, textarea):focus-visible{outline:2px solid #1f6f92;outline-offset:2px}
        :root{--sidebar-w:240px}
        body.sidebar-collapsed{--sidebar-w:68px}
        .admin-sidebar{width:var(--sidebar-w);transition:width 300ms cubic-bezier(.4,0,.2,1),transform 250ms cubic-bezier(.4,0,.2,1)}
        .admin-main{margin-left:var(--sidebar-w);transition:margin-left 300ms cubic-bezier(.4,0,.2,1)}
        .sidebar-label{white-space:nowrap;transition:opacity 160ms ease,max-width 240ms ease;max-width:200px;overflow:hidden}
        body.sidebar-collapsed .sidebar-label{opacity:0;max-width:0;pointer-events:none}
        body.sidebar-collapsed .nav-item{justify-content:center;padding-left:0;padding-right:0;position:relative}
        body.sidebar-collapsed .nav-badge{position:absolute;top:3px;right:6px;min-width:14px;height:14px;padding:0 3px;font-size:11px}
        body.sidebar-collapsed .sidebar-section-title{opacity:0;height:0;padding:0;overflow:hidden;margin:0}
        #settingsChevron{transition:transform 200ms ease}
        #settingsChevron.is-open{transform:rotate(90deg)}
        @media (max-width:767px){
            .admin-sidebar{width:272px;transform:translateX(-100%)}
            body.sidebar-mobile-open .admin-sidebar{transform:translateX(0)}
            .admin-main{margin-left:0}
            body.sidebar-mobile-open{overflow:hidden}
        }
        @media (prefers-reduced-motion:reduce){
            .admin-sidebar,.admin-main,.sidebar-label,#settingsChevron{transition:none!important}
        }
    </style>
</head>
<body class="min-h-screen bg-[#f6f9fc] text-slate-800 antialiased">

    <!-- BACKDROP MOBILE -->
    <div id="sidebarBackdrop" class="hidden fixed inset-0 bg-black/50 z-40 md:hidden"></div>

    <!-- SIDEBAR -->
    <aside id="adminSidebar" class="admin-sidebar fixed inset-y-0 left-0 z-50 bg-navy-950 text-white flex flex-col overflow-hidden shadow-xl" aria-label="Admin sidebar">
        <div class="h-16 flex items-center gap-3 px-4 border-b border-white/10 shrink-0">
            <img src="{{ asset('images/watermarked_img_13837284486874836778.webp') }}" alt="Logo Marine Heritage Gallery" class="h-9 w-9 rounded-full object-cover shrink-0">
            <div class="sidebar-label leading-tight">
                <div class="font-serif text-[15px] font-semibold tracking-wide truncate">Marine Heritage</div>
                <div class="text-[11px] tracking-[0.2em] uppercase text-[#9ed4f3]">{{ __('messages.admin.panel') }}</div>
            </div>
            <button type="button" id="sidebarMobileClose" aria-label="{{ __('messages.admin.nav.close_menu') }}" class="ml-auto md:hidden h-8 w-8 grid place-items-center rounded-lg text-white/80 hover:bg-white/10">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto overflow-x-hidden py-4 px-3 space-y-1">
            @php
                $activeItem = 'bg-[#9ed4f3] text-[#102d45] font-semibold';
                $idleItem = 'text-white/80 hover:bg-white/10 hover:text-white';
            @endphp

            <a href="{{ route('admin.dashboard') }}" class="nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('admin.dashboard') ? $activeItem : $idleItem }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span class="sidebar-label flex-1">{{ __('messages.admin.nav.dashboard') }}</span>
            </a>

            <a href="{{ route('admin.koleksi.index') }}" class="nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('admin.koleksi.*') ? $activeItem : $idleItem }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <span class="sidebar-label flex-1">{{ __('messages.admin.nav.koleksi') }}</span>
            </a>

            <a href="{{ route('admin.reservasi.index') }}" class="nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('admin.reservasi.*') ? $activeItem : $idleItem }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span class="sidebar-label flex-1">{{ __('messages.admin.nav.reservasi') }}</span>
                <span data-pending-count class="nav-badge hidden min-w-[18px] h-[18px] px-1 rounded-full bg-red-500 text-white text-[11px] font-bold items-center justify-center">0</span>
            </a>

            <a href="{{ route('admin.notifikasi.index') }}" class="nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('admin.notifikasi.*') ? $activeItem : $idleItem }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                <span class="sidebar-label flex-1">{{ __('messages.admin.nav.notifikasi') }}</span>
                <span data-notif-unread class="nav-badge hidden min-w-[18px] h-[18px] px-1 rounded-full bg-red-500 text-white text-[11px] font-bold items-center justify-center">0</span>
            </a>

            <div class="pt-4 pb-1 px-3 sidebar-section-title text-[11px] tracking-[0.2em] uppercase text-white/55">{{ __('messages.admin.nav.settings_group') }}</div>

            <button type="button" id="settingsToggle" aria-expanded="false" aria-controls="settingsSubmenu" class="nav-item w-full flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('admin.users.*', 'admin.pengaturan.*') ? 'bg-white/10 text-white' : $idleItem }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span class="sidebar-label flex-1 text-left">{{ __('messages.admin.nav.pengaturan') }}</span>
                <svg id="settingsChevron" class="w-4 h-4 shrink-0 sidebar-label" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </button>

            <div id="settingsSubmenu" class="hidden pl-9 pr-2 space-y-1">
                @if(auth()->user()->isSuperAdmin())
                    <a href="{{ route('admin.users.index') }}" class="nav-item block rounded-lg px-3 py-2 text-xs transition {{ request()->routeIs('admin.users.*') ? 'bg-[#9ed4f3] text-[#102d45] font-semibold' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">{{ __('messages.admin.nav.users') }}</a>
                @endif
                <a href="{{ route('admin.pengaturan.index') }}" class="nav-item block rounded-lg px-3 py-2 text-xs transition {{ request()->routeIs('admin.pengaturan.*') ? 'bg-[#9ed4f3] text-[#102d45] font-semibold' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">{{ __('messages.admin.nav.pengaturan_notif') }}</a>
            </div>
        </nav>

        <div class="border-t border-white/10 p-3 shrink-0 space-y-1">
            <button type="button" id="sidebarCollapseBtn" class="nav-item w-full hidden md:flex items-center gap-3 rounded-lg px-3 py-2.5 text-xs text-white/70 hover:bg-white/10 hover:text-white transition">
                <svg id="sidebarCollapseIcon" class="w-5 h-5 shrink-0 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                <span class="sidebar-label flex-1 text-left">{{ __('messages.admin.nav.collapse') }}</span>
            </button>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="nav-item w-full flex items-center gap-3 rounded-lg px-3 py-2.5 text-xs text-white/70 hover:bg-white/10 hover:text-white transition">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span class="sidebar-label flex-1 text-left">{{ __('messages.admin.logout') }}</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN AREA -->
    <div class="admin-main min-h-screen flex flex-col">
        <header class="sticky top-0 z-30 h-16 bg-white/95 backdrop-blur border-b border-slate-200 flex items-center justify-between gap-3 px-5 sm:px-8">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" id="sidebarMobileOpen" aria-label="{{ __('messages.admin.nav.open_menu') }}" class="md:hidden h-9 w-9 grid place-items-center rounded-lg border border-slate-200 text-navy-900 hover:bg-slate-50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="min-w-0">
                    <p class="text-[11px] uppercase tracking-[0.2em] text-[#1f6f92] font-semibold">{{ __('messages.admin.panel') }}</p>
                    <p class="font-serif text-lg sm:text-xl text-navy-900 truncate">@yield('title', __('messages.admin.panel'))</p>
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <div class="relative" id="notifBellWrapper">
                    <button type="button" id="notifBellBtn" aria-label="{{ __('messages.admin.notifikasi.bell') }}" aria-expanded="false" aria-controls="notifDropdown" class="relative h-9 w-9 rounded-full border border-slate-200 grid place-items-center text-navy-900 hover:bg-slate-50 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        <span id="notifUnreadDot" class="hidden absolute -top-0.5 -right-0.5 min-w-[16px] h-[16px] px-0.5 rounded-full bg-red-500 text-white text-[11px] font-bold grid place-items-center">0</span>
                    </button>
                    <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-80 max-w-[calc(100vw-2rem)] rounded-xl bg-white text-slate-800 shadow-2xl border border-slate-200 overflow-hidden z-50">
                        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                            <span class="font-semibold text-sm">{{ __('messages.admin.notifikasi.bell') }}</span>
                            <a href="{{ route('admin.notifikasi.index') }}" class="text-[11px] font-medium text-[#1f6f92] hover:underline">{{ __('messages.admin.notifikasi.view_all') }}</a>
                        </div>
                        <div id="notifDropdownList" class="max-h-80 overflow-y-auto divide-y divide-slate-100">
                            <p class="px-4 py-6 text-center text-xs text-slate-500">{{ __('messages.admin.notifikasi.no_unread') }}</p>
                        </div>
                        <div class="px-4 py-2 border-t border-slate-100 bg-slate-50">
                            <form method="POST" action="{{ route('admin.notifikasi.read_all') }}">
                                @csrf
                                <button type="submit" class="text-[11px] font-medium text-[#1f6f92] hover:underline">{{ __('messages.admin.notifikasi.mark_all') }}</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="relative" id="userMenuWrapper">
                    <button type="button" id="userMenuBtn" aria-expanded="false" aria-controls="userMenuDropdown" class="flex items-center gap-2 rounded-full border border-slate-200 pl-2 pr-3 py-1.5 hover:bg-slate-50 transition">
                        <span class="h-6 w-6 rounded-full bg-navy-900 text-white text-[11px] font-semibold grid place-items-center">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="hidden sm:inline text-xs font-medium text-navy-900 max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div id="userMenuDropdown" class="hidden absolute right-0 mt-2 w-52 rounded-xl bg-white shadow-2xl border border-slate-200 py-2 z-50 text-sm">
                        <p class="px-4 py-2 text-[11px] text-slate-500 border-b border-slate-100">{{ auth()->user()->email }}</p>
                        <p class="px-4 pt-2 pb-1 text-[11px] uppercase tracking-wider text-slate-500">{{ __('messages.admin.nav.bahasa') }}</p>
                        <div class="px-4 py-1 flex items-center gap-1">
                            <a href="{{ route('locale.switch', 'id') }}" class="px-2.5 py-1 rounded-full text-xs font-medium {{ app()->getLocale() === 'id' ? 'bg-navy-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}">ID</a>
                            <a href="{{ route('locale.switch', 'en') }}" class="px-2.5 py-1 rounded-full text-xs font-medium {{ app()->getLocale() === 'en' ? 'bg-navy-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}">EN</a>
                        </div>
                        <div class="border-t border-slate-100 mt-2 pt-1">
                            <a href="{{ url('/') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-slate-50">{{ __('messages.admin.nav.lihat_situs') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 py-8 sm:py-10">
            <div class="max-w-6xl mx-auto px-5 sm:px-8">
                @if (session('success'))
                    <div role="status" aria-live="polite" class="mb-6 rounded-xl border border-[#9ed4f3] bg-[#f3fbfd] px-5 py-4 text-sm text-navy-900">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div role="alert" class="mb-6 rounded-xl border border-amber-300 bg-amber-50 px-5 py-4 text-sm text-amber-900">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-5">
                        <p class="font-semibold text-red-800">{{ __('messages.admin.koleksi.error_title') }}</p>
                        <ul class="mt-2 list-disc list-inside text-sm text-red-700 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>

    <script>
    (function () {
        const body = document.body;
        const collapseBtn = document.getElementById('sidebarCollapseBtn');
        const collapseIcon = document.getElementById('sidebarCollapseIcon');
        const mobileOpen = document.getElementById('sidebarMobileOpen');
        const mobileClose = document.getElementById('sidebarMobileClose');
        const backdrop = document.getElementById('sidebarBackdrop');
        const settingsToggle = document.getElementById('settingsToggle');
        const settingsSubmenu = document.getElementById('settingsSubmenu');
        const settingsChevron = document.getElementById('settingsChevron');

        // Restore states
        if (localStorage.getItem('mhg_sidebar_collapsed') === '1') {
            body.classList.add('sidebar-collapsed');
            if (collapseIcon) collapseIcon.style.transform = 'rotate(180deg)';
        }
        if (localStorage.getItem('mhg_sidebar_settings_open') === '1') {
            settingsSubmenu?.classList.remove('hidden');
            settingsChevron?.classList.add('is-open');
            settingsToggle?.setAttribute('aria-expanded', 'true');
        }

        collapseBtn?.addEventListener('click', () => {
            const collapsed = body.classList.toggle('sidebar-collapsed');
            localStorage.setItem('mhg_sidebar_collapsed', collapsed ? '1' : '0');
            if (collapseIcon) collapseIcon.style.transform = collapsed ? 'rotate(180deg)' : 'rotate(0deg)';
        });

        function openMobile() {
            body.classList.add('sidebar-mobile-open');
            backdrop?.classList.remove('hidden');
        }
        function closeMobile() {
            body.classList.remove('sidebar-mobile-open');
            backdrop?.classList.add('hidden');
        }
        mobileOpen?.addEventListener('click', openMobile);
        mobileClose?.addEventListener('click', closeMobile);
        backdrop?.addEventListener('click', closeMobile);
        document.querySelectorAll('#adminSidebar a').forEach(a => a.addEventListener('click', closeMobile));
        document.addEventListener('keydown', e => {
            if (e.key !== 'Escape') return;
            closeMobile();
            dropdown?.classList.add('hidden');
            btn?.setAttribute('aria-expanded', 'false');
            userDropdown?.classList.add('hidden');
            userBtn?.setAttribute('aria-expanded', 'false');
        });

        settingsToggle?.addEventListener('click', () => {
            if (body.classList.contains('sidebar-collapsed')) {
                body.classList.remove('sidebar-collapsed');
                localStorage.setItem('mhg_sidebar_collapsed', '0');
                if (collapseIcon) collapseIcon.style.transform = 'rotate(0deg)';
            }
            const open = settingsSubmenu.classList.toggle('hidden') === false;
            localStorage.setItem('mhg_sidebar_settings_open', open ? '1' : '0');
            settingsChevron?.classList.toggle('is-open', open);
            settingsToggle.setAttribute('aria-expanded', String(open));
        });

        const btn = document.getElementById('notifBellBtn');
        const dropdown = document.getElementById('notifDropdown');
        const list = document.getElementById('notifDropdownList');
        const dot = document.getElementById('notifUnreadDot');
        const userBtn = document.getElementById('userMenuBtn');
        const userDropdown = document.getElementById('userMenuDropdown');
        const endpoint = @json(route('admin.notifikasi.latest'));
        const markReadTemplate = @json(route('admin.notifikasi.read', ['notification' => '__ID__']));
        const emptyText = @json(__('messages.admin.notifikasi.no_unread'));
        const escapeHtml = (s) => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

        btn?.addEventListener('click', () => {
            const open = dropdown.classList.toggle('hidden') === false;
            btn.setAttribute('aria-expanded', String(open));
            if (open) refresh();
        });
        userBtn?.addEventListener('click', () => {
            const open = userDropdown.classList.toggle('hidden') === false;
            userBtn.setAttribute('aria-expanded', String(open));
        });
        document.addEventListener('click', (e) => {
            if (!document.getElementById('notifBellWrapper').contains(e.target)) {
                dropdown?.classList.add('hidden');
                btn?.setAttribute('aria-expanded', 'false');
            }
            if (!document.getElementById('userMenuWrapper').contains(e.target)) {
                userDropdown?.classList.add('hidden');
                userBtn?.setAttribute('aria-expanded', 'false');
            }
        });

        function render(data) {
            const unread = Number(data.unread || 0);
            const pending = Number(data.pending || 0);
            const label = n => n > 9 ? '9+' : String(n);

            if (dot) {
                dot.textContent = label(unread);
                dot.classList.toggle('hidden', unread === 0);
            }
            document.querySelectorAll('[data-notif-unread]').forEach(el => {
                el.textContent = label(unread);
                el.classList.toggle('hidden', unread === 0);
                el.classList.toggle('flex', unread > 0);
            });
            document.querySelectorAll('[data-pending-count]').forEach(el => {
                el.textContent = label(pending);
                el.classList.toggle('hidden', pending === 0);
                el.classList.toggle('flex', pending > 0);
            });

            if (!list) return;
            const items = data.notifications || [];
            if (!items.length) {
                list.innerHTML = '<p class="px-4 py-6 text-center text-xs text-slate-500">' + escapeHtml(emptyText) + '</p>';
                return;
            }
            list.innerHTML = items.map(n => {
                const action = markReadTemplate.replace('__ID__', encodeURIComponent(n.id));
                const cls = n.read_at ? 'text-slate-500 hover:bg-slate-50' : 'bg-[#f3fbfd] text-navy-900 hover:bg-[#e8f6fc]';
                const unreadIndicator = n.read_at ? '' : '<span class="inline-block w-1.5 h-1.5 rounded-full bg-[#1f6f92] mr-1"></span>';
                return '<form method="POST" action="' + escapeHtml(action) + '">' +
                    '<input type="hidden" name="_token" value="' + escapeHtml(document.querySelector('meta[name="csrf-token"]')?.content || '') + '">' +
                    '<button type="submit" class="w-full text-left px-4 py-3 transition ' + cls + '">' +
                    '<div class="text-xs font-semibold">' + unreadIndicator + escapeHtml(n.title) + '</div>' +
                    '<div class="text-[11px] mt-1 leading-relaxed opacity-80">' + escapeHtml(n.message) + '</div>' +
                    '<div class="text-[11px] mt-1 opacity-70">' + escapeHtml(n.created_at) + '</div>' +
                    '</button></form>';
            }).join('');
        }

        async function refresh() {
            if (document.hidden) return;
            try {
                const res = await fetch(endpoint, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
                if (res.ok) render(await res.json());
            } catch (e) {}
        }

        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) refresh();
        });
        refresh();
        setInterval(refresh, 20000);
    })();
    </script>
</body>
</html>
