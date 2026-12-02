<!DOCTYPE html>
<html lang="en">
<head>
    @php
        $gaId = config('services.google_analytics.id');
    @endphp
    @if(!empty($gaId))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ e($gaId) }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', @js($gaId));
        </script>
    @endif

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Vitalis Journal — Evidence-Based Health News, Longevity Protocols, Clinical Ingredient Matrix & Lab-Verified Wellness Picks.')">
    <title>@yield('title', 'Evidence-Based Health, Longevity & Lab-Verified Wellness') — {{ config('app.name', 'Vitalis Journal') }}</title>
    @hasSection('canonical')
        <link rel="canonical" href="@yield('canonical')">
    @else
        <link rel="canonical" href="{{ url()->current() }}">
    @endif

    <meta property="og:site_name" content="{{ config('app.name', 'Vitalis Journal') }}">
    <meta property="og:title" content="@yield('title', 'Vitalis Journal')">
    <meta property="og:description" content="@yield('meta_description', 'Evidence-Based Health, Longevity & Lab-Verified Wellness.')">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg?v=5') }}">
    <link rel="icon" type="image/png" sizes="128x128" href="{{ asset('favicon.png?v=5') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico?v=5') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png?v=5') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Newsreader:ital,opsz,wght@0,6..72,500;0,6..72,600;1,6..72,400;1,6..72,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
    @stack('schema')
</head>
<body class="font-sans antialiased bg-[#F9F8F5] text-[#24302C] selection:bg-[#C85A32] selection:text-white flex flex-col min-h-screen">

    {{-- Smooth Top Multi-Tone Reading Progress Bar --}}
    <div class="fixed top-0 left-0 right-0 h-[3px] z-[60] pointer-events-none bg-transparent">
        <div id="readingProgressBar" class="h-full w-0 bg-gradient-to-r from-[#C85A32] via-[#D97706] to-[#1B6B50] transition-[width] duration-100 ease-out"></div>
    </div>

    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:bg-[#0E2A1F] focus:text-white focus:rounded-full focus:text-xs focus:font-semibold">
        Skip to main content
    </a>

    @include('layouts.partials.header')

    <main id="main-content" class="flex-1">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <div class="bg-[#EEF4F0] border border-[#1B6B50]/30 text-[#0E2A1F] px-4 py-3 rounded-xl text-sm font-medium flex items-center justify-between" role="status">
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm font-medium" role="alert">
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Floating Back-to-Top & Routine Shortcut Pill --}}
    <button type="button"
            id="vitalisBackToTop"
            onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
            aria-label="Scroll back to top"
            class="fixed bottom-6 right-6 z-40 opacity-0 translate-y-4 pointer-events-none transition-all duration-300 w-11 h-11 rounded-full bg-[#C85A32] hover:bg-[#0E2A1F] text-white shadow-botanical-lg flex items-center justify-center cursor-pointer">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m18 15-6-6-6 6"/>
        </svg>
    </button>

    @include('layouts.partials.footer')

    @stack('scripts')
</body>
</html>
