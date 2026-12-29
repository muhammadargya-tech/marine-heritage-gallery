<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('messages.admin.login.title') }} — {{ __('messages.meta.title') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&family=Newsreader:opsz,wght@6..72,400;6..72,500;6..72,600;6..72,700&display=swap" rel="stylesheet">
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
    <style>body{font-family:'IBM Plex Sans',ui-sans-serif,system-ui,sans-serif}.font-serif{font-family:'Newsreader',ui-serif,Georgia,serif}</style>
</head>
<body class="min-h-screen bg-navy-950 flex flex-col justify-center items-center px-5 py-12 text-slate-800">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <img src="{{ asset('images/watermarked_img_13837284486874836778.webp') }}" alt="Logo Marine Heritage Gallery" class="h-16 w-16 rounded-full object-cover mx-auto">
            <h1 class="font-serif text-3xl text-white mt-4">{{ __('messages.admin.login.title') }}</h1>
            <p class="mt-2 text-white/70 text-sm">{{ __('messages.admin.login.subheading') }}</p>
        </div>

        <div class="bg-white rounded-xl shadow-2xl p-7 sm:p-8">
            <div class="flex justify-end mb-4">
                <div class="inline-flex items-center gap-0.5 rounded-full border border-slate-200 p-0.5 text-xs font-medium">
                    <a href="{{ route('locale.switch', 'id') }}" class="px-2 py-1 rounded-full transition {{ app()->getLocale() === 'id' ? 'bg-navy-900 text-white' : 'text-slate-600 hover:text-navy-900' }}">ID</a>
                    <a href="{{ route('locale.switch', 'en') }}" class="px-2 py-1 rounded-full transition {{ app()->getLocale() === 'en' ? 'bg-navy-900 text-white' : 'text-slate-600 hover:text-navy-900' }}">EN</a>
                </div>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.admin.login.email') }}</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.admin.login.password') }}</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none">
                </div>
                <button type="submit" class="w-full rounded-full bg-navy-950 py-3.5 text-sm font-semibold text-white hover:bg-navy-800 transition">
                    {{ __('messages.admin.login.submit') }}
                </button>
            </form>
        </div>

        <p class="mt-6 text-center">
            <a href="{{ url('/') }}" class="text-sm text-white/70 hover:text-white transition">{{ __('messages.admin.login.back') }}</a>
        </p>
    </div>
</body>
</html>
