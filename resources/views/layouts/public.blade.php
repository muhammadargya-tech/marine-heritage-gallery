<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') — {{ __('messages.meta.title') }}@else{{ __('messages.meta.title') }}@endif</title>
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
        html { scrollbar-gutter: stable; }
        .font-serif { font-family: 'Newsreader', ui-serif, Georgia, serif; }
        .card-lift { transition:transform .3s ease, box-shadow .3s ease, border-color .3s ease; }
        .card-lift:hover { transform:translateY(-5px); box-shadow:0 18px 38px -18px rgba(16,45,69,.35); }
        .texture-section { position:relative; isolation:isolate; overflow:hidden; }
        .texture-section::before { content:''; position:absolute; inset:0; z-index:-1; opacity:.045; background-image:radial-gradient(circle at 20% 20%, #2f8fb3 1px, transparent 1px), radial-gradient(circle at 80% 70%, #2f8fb3 1px, transparent 1px); background-size:28px 28px, 34px 34px; pointer-events:none; }
        section h2::after { content:''; display:block; width:48px; height:3px; margin:18px auto 0; border-radius:99px; background:linear-gradient(90deg,#2f8fb3,#9ed4f3); }
        section h2.left-accent::after { margin:18px 0 0; }
        section h2.amp-accent::after { display:none; }
        [id^="koleksi-"]:target { outline:2px solid #2f8fb3; outline-offset:4px; }
        h1, h2, h3 { text-wrap: balance; }
        p { text-wrap: pretty; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased flex min-h-screen flex-col">

@include('partials.navbar')
@include('partials.flash-messages')

<main id="pageTransitionContent" class="flex-1">
    @yield('content')
</main>

@include('partials.page-transition')

@include('partials.footer')

</body>
</html>
