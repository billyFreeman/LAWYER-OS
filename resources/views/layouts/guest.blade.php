<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'LexMorocco') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    <!-- Scripts & Styles -->
    @if(file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    @endif

    <style>
        /* Robust Fallbacks for Critical Layout */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #F8FAFC;
        }
        
        /* Ensure icons show up even if symbols font takes time */
        .material-symbols-outlined {
            font-display: block;
            min-width: 24px;
            min-height: 24px;
        }

        .font-manrope { font-family: 'Manrope', sans-serif; }
        .font-inter { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="antialiased relative">
    <!-- Language Switcher -->
    @php
        $currentPath = request()->path();
        $currentLocale = App::getLocale();
        $pathWithoutLocale = preg_replace('#^(en|fr|ar)/#', '', $currentPath);
    @endphp
    <div class="fixed top-6 {{ $currentLocale == 'ar' ? 'left-6' : 'right-6' }} z-[100] flex items-center gap-3 bg-white/80 backdrop-blur-md px-4 py-2.5 rounded-full shadow-sm border border-slate-200">
        <a href="{{ url('en/' . $pathWithoutLocale) }}" class="text-[11px] font-bold tracking-wider transition-colors {{ $currentLocale == 'en' ? 'text-[#031635]' : 'text-slate-400 hover:text-slate-600' }}">EN</a>
        <div class="w-[1px] h-3 bg-slate-200 self-center"></div>
        <a href="{{ url('fr/' . $pathWithoutLocale) }}" class="text-[11px] font-bold tracking-wider transition-colors {{ $currentLocale == 'fr' ? 'text-[#031635]' : 'text-slate-400 hover:text-slate-600' }}">FR</a>
        <div class="w-[1px] h-3 bg-slate-200 self-center"></div>
        <a href="{{ url('ar/' . $pathWithoutLocale) }}" class="text-[11px] font-bold tracking-wider transition-colors {{ $currentLocale == 'ar' ? 'text-[#031635]' : 'text-slate-400 hover:text-slate-600' }}">عربي</a>
    </div>

    {{ $slot ?? '' }}
    @yield('content')
</body>
</html>
