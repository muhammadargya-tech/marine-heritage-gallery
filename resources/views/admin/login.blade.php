<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('messages.admin.login.title') }} — {{ __('messages.meta.title') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;0,6..72,600;0,6..72,700;1,6..72,400&display=swap" rel="stylesheet">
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
        body { font-family: 'IBM Plex Sans', ui-sans-serif, system-ui, sans-serif; }
        .font-serif { font-family: 'Newsreader', ui-serif, Georgia, serif; }
        h1, h2, h3 { text-wrap: balance; }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-[#fafbfc] text-slate-800 antialiased">
    <main class="flex-1 grid lg:grid-cols-12">
        <!-- Panel kiri (desktop) -->
        <section class="relative hidden lg:flex lg:col-span-6 flex-col justify-between overflow-hidden bg-[#071c30] p-10 xl:p-12 text-white">
            <img
                src="{{ asset('images/panel-kiri.png') }}"
                alt="Marine Heritage Gallery"
                class="absolute inset-0 h-full w-full object-cover object-[62%_center]"
            >
            <div aria-hidden="true" class="absolute inset-0" style="background: linear-gradient(180deg, rgba(7,28,48,0.82) 0%, rgba(7,28,48,0.22) 45%, rgba(7,28,48,0.92) 100%);"></div>
            <div aria-hidden="true" class="absolute inset-0 bg-[#0b2236]/20"></div>

            <!-- Brand kiri atas -->
            <div class="relative z-10 flex items-center gap-4">
                <img
                    src="{{ asset('images/watermarked_img_13837284486874836778.webp') }}"
                    alt="Logo Marine Heritage Gallery"
                    class="h-12 w-12 shrink-0 rounded-full object-cover ring-1 ring-white/25 bg-[#0b2236]"
                >
                <span aria-hidden="true" class="h-11 w-px bg-white/40"></span>
                <p class="font-serif text-[13px] tracking-[0.2em] uppercase leading-[1.35] text-white/95">
                    Marine<br>Heritage<br>Gallery
                </p>
            </div>

            <!-- Teks kiri bawah -->
            <div class="relative z-10 max-w-md">
                <h2 class="font-serif text-4xl xl:text-[42px] font-medium leading-[1.12] tracking-[-0.015em] text-white">
                    Marine Heritage Gallery
                </h2>
                <p class="mt-3 font-serif italic text-lg text-white/85">
                    {{ __('messages.admin.login.tagline') }}
                </p>
                <span aria-hidden="true" class="mt-5 block h-px w-14 bg-white/70"></span>
            </div>
        </section>

        <!-- Panel kanan (form) -->
        <section class="relative lg:col-span-6 flex flex-col justify-between bg-[#fafbfc] px-6 py-8 sm:px-10">
            <!-- Toggle bahasa kanan atas -->
            <div class="flex justify-end">
                <div class="inline-flex items-center gap-0.5 rounded-full border border-slate-200 bg-white p-0.5 text-xs font-medium shadow-sm">
                    <a
                        href="{{ route('locale.switch', 'id') }}"
                        @if (app()->getLocale() === 'id') aria-current="true" @endif
                        class="px-3 py-1 rounded-full transition {{ app()->getLocale() === 'id' ? 'bg-navy-950 text-white' : 'text-slate-600 hover:text-navy-950' }}"
                    >ID</a>
                    <a
                        href="{{ route('locale.switch', 'en') }}"
                        @if (app()->getLocale() === 'en') aria-current="true" @endif
                        class="px-3 py-1 rounded-full transition {{ app()->getLocale() === 'en' ? 'bg-navy-950 text-white' : 'text-slate-600 hover:text-navy-950' }}"
                    >EN</a>
                </div>
            </div>

            <!-- Form terpusat -->
            <div class="my-auto py-8 w-full max-w-[380px] mx-auto">
                <div class="text-center">
                    <img
                        src="{{ asset('images/watermarked_img_13837284486874836778.webp') }}"
                        alt="Logo Marine Heritage Gallery"
                        class="mx-auto h-16 w-16 rounded-full object-cover bg-navy-950 ring-2 ring-navy-950/15 shadow-sm"
                    >
                    <h1 class="mt-6 font-serif text-3xl sm:text-[34px] font-semibold tracking-[-0.015em] text-navy-950">
                        {{ __('messages.admin.login.title') }}
                    </h1>
                    <p class="mt-2.5 text-sm text-slate-600">
                        {{ __('messages.admin.login.subheading') }}
                    </p>
                    <span aria-hidden="true" class="mt-5 mx-auto block h-[2px] w-10 rounded-full bg-navy-950"></span>
                </div>

                @if ($errors->any())
                    <div role="alert" class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}" class="mt-7 space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-medium text-slate-700 mb-1.5">{{ __('messages.admin.login.email') }}</label>
                        <div class="relative">
                            <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-navy-900/70">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m3 7 9 6 9-6"/>
                                </svg>
                            </span>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="{{ __('messages.admin.login.email_placeholder') }}"
                                class="w-full rounded-lg border border-slate-300 bg-white pl-12 pr-4 py-3 text-sm text-slate-900 placeholder:text-slate-500 focus:border-navy-700 focus:ring-2 focus:ring-navy-700/15 outline-none transition"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-medium text-slate-700 mb-1.5">{{ __('messages.admin.login.password') }}</label>
                        <div class="relative">
                            <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-navy-900/70">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                    <rect x="4" y="11" width="16" height="9" rx="2"/>
                                    <path stroke-linecap="round" d="M8 11V8a4 4 0 0 1 8 0v3"/>
                                </svg>
                            </span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="{{ __('messages.admin.login.password_placeholder') }}"
                                class="w-full rounded-lg border border-slate-300 bg-white pl-12 pr-12 py-3 text-sm text-slate-900 placeholder:text-slate-500 focus:border-navy-700 focus:ring-2 focus:ring-navy-700/15 outline-none transition"
                            >
                            <button
                                type="button"
                                id="togglePassword"
                                aria-label="{{ __('messages.admin.login.show_password') }}"
                                aria-pressed="false"
                                data-label-show="{{ __('messages.admin.login.show_password') }}"
                                data-label-hide="{{ __('messages.admin.login.hide_password') }}"
                                class="absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-500 hover:text-navy-950 focus-visible:outline focus-visible:outline-2 focus-visible:outline-navy-700 rounded-r-lg transition"
                            >
                                <svg id="iconEyeOff" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.58 10.58a2 2 0 1 0 2.83 2.83"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.88 5.09A9.77 9.77 0 0 1 12 4.86c4.8 0 8.5 4.2 9.5 7.14a11.3 11.3 0 0 1-2.55 3.92M6.1 6.1A11.4 11.4 0 0 0 2.5 12c1 2.94 4.7 7.14 9.5 7.14 1.6 0 3.09-.44 4.4-1.2"/>
                                </svg>
                                <svg id="iconEyeOn" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12C3.5 9.06 7.2 4.86 12 4.86s8.5 4.2 9.5 7.14c-1 2.94-4.7 7.14-9.5 7.14S3.5 14.94 2.5 12Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="mt-2 w-full rounded-lg bg-navy-950 py-3.5 text-sm font-semibold text-white hover:bg-navy-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy-950 transition"
                    >
                        {{ __('messages.admin.login.submit') }}
                    </button>
                </form>

                <p class="mt-7 text-center">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-navy-900/80 hover:text-navy-950 transition">
                        {{ __('messages.admin.login.back') }}
                    </a>
                </p>
            </div>

            <div aria-hidden="true" class="h-4"></div>
        </section>
    </main>

    <!-- Footer bar -->
    <footer class="bg-navy-950 text-white/75 text-xs">
        <div class="max-w-7xl mx-auto px-5 py-4 flex flex-col sm:flex-row items-center justify-center gap-2 sm:gap-4 text-center">
            <span>&copy; {{ date('Y') }} {{ __('messages.footer.copyright') }}</span>
            <span aria-hidden="true" class="hidden sm:inline text-white/30">|</span>
            <span>{{ __('messages.admin.login.ministry') }}</span>
        </div>
    </footer>

    <script>
        (function () {
            const toggleBtn = document.getElementById('togglePassword');
            const input = document.getElementById('password');
            const eyeOff = document.getElementById('iconEyeOff');
            const eyeOn = document.getElementById('iconEyeOn');
            if (!toggleBtn || !input) return;

            toggleBtn.addEventListener('click', function () {
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                toggleBtn.setAttribute('aria-pressed', String(isHidden));
                toggleBtn.setAttribute('aria-label', isHidden ? toggleBtn.dataset.labelHide : toggleBtn.dataset.labelShow);
                if (eyeOff && eyeOn) {
                    eyeOff.classList.toggle('hidden', isHidden);
                    eyeOn.classList.toggle('hidden', !isHidden);
                }
            });
        })();
    </script>
</body>
</html>
