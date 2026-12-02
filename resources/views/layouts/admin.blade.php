<!DOCTYPE html>
<html lang="en" class="h-full bg-[#F7F9F7]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Editorial Console') — {{ config('app.name', 'Vitalis Journal') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg?v=5') }}">
    <link rel="icon" type="image/png" sizes="128x128" href="{{ asset('favicon.png?v=5') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico?v=5') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Newsreader:ital,opsz,wght@0,6..72,500;0,6..72,600;1,6..72,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="h-full font-sans antialiased text-[#2D3B36] bg-[#F7F9F7] selection:bg-[#0E2A1F] selection:text-white overflow-hidden">

    <div class="h-full flex overflow-hidden">
        {{-- Fixed Left Clinical Editorial Console Sidebar --}}
        <aside class="w-72 sm:w-76 h-full bg-white text-[#2D3B36] flex flex-col justify-between shrink-0 border-r border-[#DFEAE2] z-30 select-none">
            <div class="flex flex-col flex-1 min-h-0">
                <div class="h-16 px-6 flex items-center border-b border-[#DFEAE2] shrink-0">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-[#0E2A1F] text-white flex items-center justify-center">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 21c-4.5-1.5-7.5-5.5-7.5-10.5C4.5 6 8.5 3 12 3c3.5 0 7.5 3 7.5 7.5 0 5-3 9-7.5 10.5z"/>
                                <path d="M8.5 12.5h2.2l1.3-3 1.6 5 1.2-2h2.2"/>
                            </svg>
                        </span>
                        <div>
                            <span class="font-serif text-base font-semibold text-[#0E2A1F] leading-none block">Vitalis Console</span>
                            <span class="text-[11px] text-[#5C6F66] font-medium block mt-0.5">Editorial &amp; Lab Commerce</span>
                        </div>
                    </a>
                </div>

                <nav class="flex-1 overflow-y-auto p-5 space-y-6">
                    <div>
                        <div class="px-3 mb-2 text-[11px] font-mono font-semibold text-[#5C6F66] uppercase tracking-wider">
                            Overview
                        </div>
                        <a href="{{ route('admin.dashboard') }}"
                           class="flex items-center px-3.5 py-2.5 text-sm rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#0E2A1F] text-white font-semibold' : 'text-[#2D3B36] hover:bg-[#EEF4F0] font-medium' }}">
                            Dashboard Overview
                        </a>
                    </div>

                    <div>
                        <div class="px-3 mb-2 text-[11px] font-mono font-semibold text-[#5C6F66] uppercase tracking-wider">
                            Clinical Publishing
                        </div>
                        <div class="space-y-1">
                            <a href="{{ route('admin.posts.index') }}"
                               class="flex items-center justify-between px-3.5 py-2.5 text-sm rounded-xl transition {{ request()->routeIs('admin.posts.*') && !request('type') ? 'bg-[#0E2A1F] text-white font-semibold' : 'text-[#2D3B36] hover:bg-[#EEF4F0] font-medium' }}">
                                <span>All Clinical Articles</span>
                            </a>
                            <div class="pl-3.5 pt-1 pb-1 space-y-1 border-l-2 border-[#DFEAE2] ml-4 my-1">
                                <a href="{{ route('admin.posts.index', ['type' => 'news']) }}"
                                   class="block px-3 py-1.5 text-xs rounded-lg transition {{ request('type') === 'news' ? 'bg-[#EEF4F0] text-[#0E2A1F] font-semibold' : 'text-[#5C6F66] hover:text-[#0E2A1F] hover:bg-[#F7F9F7]' }}">
                                    Health News
                                </a>
                                <a href="{{ route('admin.posts.index', ['type' => 'review']) }}"
                                   class="block px-3 py-1.5 text-xs rounded-lg transition {{ request('type') === 'review' ? 'bg-[#EEF4F0] text-[#0E2A1F] font-semibold' : 'text-[#5C6F66] hover:text-[#0E2A1F] hover:bg-[#F7F9F7]' }}">
                                    Lab Product Reviews
                                </a>
                                <a href="{{ route('admin.posts.index', ['type' => 'guide']) }}"
                                   class="block px-3 py-1.5 text-xs rounded-lg transition {{ in_array(request('type'), ['guide', 'tutorial'], true) ? 'bg-[#EEF4F0] text-[#0E2A1F] font-semibold' : 'text-[#5C6F66] hover:text-[#0E2A1F] hover:bg-[#F7F9F7]' }}">
                                    Protocols &amp; Guides
                                </a>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="px-3 mb-2 text-[11px] font-mono font-semibold text-[#5C6F66] uppercase tracking-wider">
                            Evidence &amp; Commerce
                        </div>
                        <div class="space-y-1">
                            <a href="{{ route('admin.ingredients.index') }}"
                               class="flex items-center px-3.5 py-2.5 text-sm rounded-xl transition {{ request()->routeIs('admin.ingredients.*') ? 'bg-[#0E2A1F] text-white font-semibold' : 'text-[#2D3B36] hover:bg-[#EEF4F0] font-medium' }}">
                                Ingredient Evidence Matrix
                            </a>
                            <a href="{{ route('admin.deals.index') }}"
                               class="flex items-center px-3.5 py-2.5 text-sm rounded-xl transition {{ request()->routeIs('admin.deals.*') ? 'bg-[#0E2A1F] text-white font-semibold' : 'text-[#2D3B36] hover:bg-[#EEF4F0] font-medium' }}">
                                Lab-Verified Deals
                            </a>
                            <a href="{{ route('admin.categories.index') }}"
                               class="flex items-center px-3.5 py-2.5 text-sm rounded-xl transition {{ request()->routeIs('admin.categories.*') ? 'bg-[#0E2A1F] text-white font-semibold' : 'text-[#2D3B36] hover:bg-[#EEF4F0] font-medium' }}">
                                Topic Categories
                            </a>
                        </div>
                    </div>
                </nav>
            </div>

            <div class="p-5 border-t border-[#DFEAE2] bg-[#F7F9F7] shrink-0">
                <div class="px-1 mb-3">
                    <p class="text-sm font-semibold text-[#0E2A1F] truncate">{{ auth()->user()->name ?? 'Vitalis Editor' }}</p>
                    <p class="text-xs text-[#5C6F66] truncate mt-0.5">{{ auth()->user()->email ?? 'editorial@vitalisjournal.org' }}</p>
                </div>

                <div class="grid grid-cols-2 gap-2 text-xs font-medium">
                    <a href="{{ route('home') }}" target="_blank"
                       class="flex items-center justify-center py-2 px-3 rounded-xl bg-white hover:bg-[#EEF4F0] text-[#0E2A1F] border border-[#DFEAE2] transition text-center">
                        View Live Site
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center justify-center py-2 px-3 rounded-xl bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 transition text-center cursor-pointer font-medium">
                            Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Main Scrollable Content Area --}}
        <div class="flex-1 flex flex-col h-full min-w-0 overflow-hidden bg-[#F7F9F7]">
            <header class="h-16 bg-white border-b border-[#DFEAE2] px-6 sm:px-8 flex items-center justify-between shrink-0 z-20">
                <h1 class="font-serif text-xl font-semibold text-[#0E2A1F]">
                    @yield('header_title', View::getSection('title', 'Editorial Console'))
                </h1>
                <div class="flex items-center gap-3">
                    @yield('header_actions')
                </div>
            </header>

            <main class="flex-1 overflow-y-auto">
                <div class="max-w-7xl w-full mx-auto p-6 sm:p-8">
                    @if(session('success'))
                        <div class="mb-6 bg-[#EEF4F0] border border-[#1B6B50]/30 text-[#0E2A1F] px-4 py-3 rounded-xl text-sm font-medium">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm font-medium">
                            {{ session('error') }}
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
