@extends('layouts.app')

@section('title', $title ?? 'System Notice')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 flex items-center justify-center min-h-[68dvh]">
    <div class="w-full bg-white rounded-2xl border border-[#DFEAE2] shadow-botanical p-8 sm:p-14 text-center">
        <div class="font-mono text-7xl sm:text-8xl font-semibold text-[#EEF4F0] select-none tracking-tight leading-none mb-3">
            @yield('code', 'Error')
        </div>

        <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-semibold uppercase tracking-wider mb-4 border @yield('badge_style', 'bg-[#EEF4F0] text-[#1B6B50] border-[#DFEAE2]')">
            @yield('badge', 'System Notice')
        </div>

        <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#0E2A1F] tracking-tight leading-[1.15] mb-4">
            @yield('headline', 'Something went wrong')
        </h1>

        <p class="text-[#5C6F66] text-sm sm:text-base max-w-lg mx-auto leading-relaxed mb-8">
            @yield('message', 'We could not complete your request at this time.')
        </p>

        <div class="flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#0E2A1F] hover:bg-[#1B6B50] text-white rounded-full text-xs sm:text-sm font-semibold transition cursor-pointer">
                <span>Back to Homepage</span>
            </a>

            <a href="{{ route('ingredients.index') }}"
               class="inline-flex items-center px-4 py-2.5 bg-white hover:bg-[#EEF4F0] text-[#0E2A1F] border border-[#DFEAE2] rounded-full text-xs sm:text-sm font-medium transition">
                Ingredient Matrix
            </a>

            <a href="{{ route('tools.index') }}"
               class="inline-flex items-center px-4 py-2.5 bg-[#EEF4F0] hover:bg-[#DFEAE2] text-[#0E2A1F] rounded-full text-xs sm:text-sm font-medium transition">
                Health Calculators
            </a>
        </div>

        <div class="mt-10 pt-6 border-t border-[#EEF4F0] text-xs text-[#5C6F66]">
            <span>Vitalis Journal Clinical Publishing Platform &bull; Integrity &amp; Privacy Protected</span>
        </div>
    </div>
</div>
@endsection
