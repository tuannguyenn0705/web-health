@extends('layouts.app')

@section('title', 'Interactive Health & Biomarker Calculators Hub')
@section('meta_description', 'Free evidence-based calculators for longevity protein & TDEE, circadian 90-minute sleep cycles & caffeine cutoffs, sweat electrolytes, and waist-to-height cardiometabolic ratios.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">

    <div class="max-w-3xl mb-10">
        <h1 class="font-serif text-3xl sm:text-4xl lg:text-[2.7rem] font-semibold text-[#0C2B2E] tracking-tight leading-[1.12]">
            Interactive Health &amp; Biomarker Calculators
        </h1>
        <p class="text-[#5B7472] text-sm sm:text-base mt-3 leading-relaxed">
            Four client-side physiological calculators grounded in published human clinical equations. Toggle seamlessly between Imperial (`lbs / in`) and Metric (`kg / cm`) units—zero page reloads and zero server storage of your personal metrics.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-14">
        @foreach($tools as $item)
            <article class="bg-white rounded-3xl border border-[#DCE8E6] p-7 sm:p-8 shadow-botanical hover:border-[#0A6E63]/60 transition flex flex-col justify-between group">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-[#EDF7F4] text-[#0A6E63] font-mono text-xs font-semibold mb-4">
                        {{ $item['badge'] }}
                    </span>
                    <h2 class="font-serif text-2xl font-semibold text-[#0C2B2E] group-hover:text-[#0A6E63] transition-colors">
                        <a href="{{ route('tools.show', $item['slug']) }}">{{ $item['title'] }}</a>
                    </h2>
                    <p class="text-sm text-[#5B7472] mt-2.5 leading-relaxed">
                        {{ $item['summary'] }}
                    </p>
                </div>

                <div class="mt-6 pt-4 border-t border-[#EDF7F4] flex items-center justify-between">
                    <span class="text-xs text-[#5B7472]">Instant browser calculation &bull; Imperial / Metric</span>
                    <a href="{{ route('tools.show', $item['slug']) }}"
                       class="px-4 py-2 rounded-full bg-[#0C2B2E] group-hover:bg-[#0A6E63] text-white text-xs font-semibold transition">
                        Open Calculator &rarr;
                    </a>
                </div>
            </article>
        @endforeach
    </div>

    {{-- Routine Builder Companion Banner --}}
    <div class="bg-[#0C2B2E] text-white rounded-3xl p-8 sm:p-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="max-w-2xl">
            <h2 class="font-serif text-2xl sm:text-3xl font-semibold">Combine Your Numbers Into a Daily Schedule</h2>
            <p class="text-sm text-[#DCE8E6]/80 mt-2 leading-relaxed">
                Once you know your protein, hydration, and sleep cycle targets, generate a personalized Morning-to-Evening wellness timeline with automatic supplement overlap and medication interaction checks.
            </p>
        </div>
        <a href="{{ route('routine.index') }}"
           class="px-6 py-3 rounded-full bg-white text-[#0C2B2E] hover:bg-[#EDF7F4] text-xs sm:text-sm font-semibold transition shrink-0 text-center">
            Launch Daily Routine Builder &rarr;
        </a>
    </div>
</div>
@endsection
