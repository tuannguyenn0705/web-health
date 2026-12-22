@extends('layouts.app')

@section('title', 'Trusted Health Information, Reviewed by Doctors')
@section('meta_description', 'Halewell Health: doctor-reviewed health news, practical wellness guides, free health calculators and independently lab-tested products — explained in plain language.')

@php
    $heroPost = $featuredPosts->first(fn ($post) => $post->type !== 'review') ?? $featuredPosts->first();
    $leadStory = $featuredPosts->first(fn ($post) => ! $post->is($heroPost)) ?? $heroPost;
    $sideStories = $featuredPosts->reject(fn ($post) => $post->is($heroPost) || $post->is($leadStory))->take(4);
    $quickTopics = $categories->take(6);
@endphp

@section('content')

{{-- ===================================================================== --}}
{{-- HERO: calm promise, symptom-first search and a living health visual   --}}
{{-- ===================================================================== --}}
<section class="relative bg-hw-hero overflow-hidden">
    <div class="absolute inset-0 bg-hw-dots opacity-40 [mask-image:radial-gradient(ellipse_at_top_right,black,transparent_70%)]" aria-hidden="true"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-20 lg:pt-20 lg:pb-24 grid grid-cols-1 lg:grid-cols-12 gap-14 lg:gap-10 items-center">
        <div class="lg:col-span-6">
            <span class="inline-flex items-center gap-2 pl-1.5 pr-4 py-1.5 rounded-full bg-white border border-[#D3ECE6] shadow-sm text-[13px] font-semibold text-[#0A6E63]">
                <span class="w-6 h-6 rounded-full bg-[#0F8B7D] text-white flex items-center justify-center">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>
                </span>
                Health information reviewed by doctors &amp; dietitians
            </span>

            <h1 class="mt-6 font-serif text-[2.6rem] sm:text-6xl xl:text-[4.1rem] font-semibold text-[#0C2B2E] tracking-tight leading-[1.04]">
                Feel better.<br>
                Live <span class="relative whitespace-nowrap text-[#0F8B7D]">longer<svg class="absolute left-0 -bottom-0.5 w-full h-2.5 text-[#7FE0CF]" viewBox="0 0 200 12" preserveAspectRatio="none" aria-hidden="true"><path d="M2 8c40-6 90-6 196 0" stroke="currentColor" stroke-width="5" fill="none" stroke-linecap="round"/></svg></span>.<br>
                <span class="text-[#2A4446]">Trust what you read.</span>
            </h1>

            <p class="mt-6 text-lg text-[#3F5A58] leading-relaxed max-w-xl">
                Clear, science-backed answers to your everyday health questions — from better sleep and heart health to the supplements actually worth taking.
            </p>

            <form action="{{ route('posts.index') }}" method="GET" class="mt-8 max-w-xl">
                <label for="heroSearch" class="sr-only">Search health topics</label>
                <div class="flex items-center gap-2 p-2 rounded-2xl bg-white border border-[#D3ECE6] shadow-botanical-lg focus-within:border-[#0F8B7D] focus-within:ring-4 focus-within:ring-[#0F8B7D]/10 transition">
                    <svg class="w-5 h-5 ml-3 text-[#5B7472] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    <input id="heroSearch" type="text" name="search" placeholder="Search a symptom, condition or supplement…"
                           class="flex-1 min-w-0 border-0 bg-transparent py-3 text-[15px] text-[#0C2B2E] placeholder-[#7C928F] focus:outline-none focus:ring-0">
                    <button type="submit" class="px-6 py-3 rounded-xl bg-[#0F8B7D] hover:bg-[#0A6E63] text-white text-sm font-bold transition cursor-pointer">
                        Search
                    </button>
                </div>
            </form>

            @if($quickTopics->isNotEmpty())
                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <span class="text-[13px] font-semibold text-[#5B7472] mr-1">Popular:</span>
                    @foreach($quickTopics as $topic)
                        <a href="{{ route('categories.show', $topic->slug) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/80 border border-[#DCE8E6] hover:border-[#0F8B7D]/50 hover:bg-white text-[13px] font-semibold text-[#2A4446] transition">
                            <svg class="w-3.5 h-3.5 {{ $topic->theme['text'] }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $topic->theme['icon'] }}"/></svg>
                            {{ Str::before($topic->name, ' &') }}
                        </a>
                    @endforeach
                </div>
            @endif

            <dl class="mt-10 grid grid-cols-3 gap-4 max-w-xl">
                <div class="border-l-2 border-[#0F8B7D] pl-4">
                    <dt class="text-xs font-semibold text-[#5B7472]">Studies cited</dt>
                    <dd class="text-2xl sm:text-3xl font-extrabold text-[#0C2B2E] mt-0.5" data-count="1950" data-suffix="+">1,950+</dd>
                </div>
                <div class="border-l-2 border-[#2A6FB5] pl-4">
                    <dt class="text-xs font-semibold text-[#5B7472]">Clinician reviewed</dt>
                    <dd class="text-2xl sm:text-3xl font-extrabold text-[#0C2B2E] mt-0.5" data-count="100" data-suffix="%">100%</dd>
                </div>
                <div class="border-l-2 border-[#2E8B57] pl-4">
                    <dt class="text-xs font-semibold text-[#5B7472]">Weekly readers</dt>
                    <dd class="text-2xl sm:text-3xl font-extrabold text-[#0C2B2E] mt-0.5" data-count="40" data-suffix="k+">40k+</dd>
                </div>
            </dl>
        </div>

        {{-- Hero visual --}}
        <div class="lg:col-span-6 relative">
            <div class="relative mx-auto max-w-[540px]">
                <div class="absolute -inset-6 rounded-[3rem] bg-gradient-to-br from-[#BDEFE5]/70 via-white/0 to-[#CFE0F5]/60 blur-2xl" aria-hidden="true"></div>

                @if($heroPost)
                    <a href="{{ route('posts.show', $heroPost->slug) }}" class="relative block rounded-[2rem] overflow-hidden shadow-botanical-lg group aspect-[4/4.4] sm:aspect-[5/5.2] bg-[#DAF0EA]">
                        @if($heroPost->featured_image_url)
                            <img src="{{ $heroPost->featured_image_url }}" alt="{{ $heroPost->title }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-700">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0A2326]/90 via-[#0A2326]/25 to-transparent"></div>
                        <div class="absolute left-0 right-0 bottom-0 p-6 sm:p-8 pb-16 sm:pb-20">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/95 text-[11px] font-bold uppercase tracking-wider text-[#0A6E63]">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#0F8B7D]"></span> Featured story
                            </span>
                            <h2 class="mt-3 font-serif text-2xl sm:text-[1.65rem] font-semibold text-white leading-snug line-clamp-3">
                                {{ $heroPost->title }}
                            </h2>
                            <span class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-[#BDEFE5]">
                                Read the full story <span aria-hidden="true">&rarr;</span>
                            </span>
                        </div>
                    </a>
                @endif

                {{-- Floating: medical review card --}}
                <div class="hw-float absolute -left-3 sm:-left-10 top-8 bg-white rounded-2xl shadow-botanical-lg border border-[#E3ECEA] p-3.5 pr-5 flex items-center gap-3 max-w-[260px]">
                    <span class="w-11 h-11 rounded-full bg-[#EDF7F4] text-[#0F8B7D] flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3v6a4 4 0 0 0 8 0V3M10 13v3a5 5 0 0 0 10 0v-2"/><circle cx="20" cy="12" r="2"/></svg>
                    </span>
                    <span class="leading-tight">
                        <span class="block text-[11px] font-bold uppercase tracking-wider text-[#0F8B7D]">Medically reviewed</span>
                        <span class="block text-sm font-bold text-[#0C2B2E] mt-0.5">{{ $heroPost?->reviewer_name ?? 'Halewell Medical Board' }}</span>
                    </span>
                </div>

                {{-- Floating: heart rhythm card --}}
                <div class="hw-float [animation-delay:1.5s] absolute -right-3 sm:-right-8 top-[38%] bg-white rounded-2xl shadow-botanical-lg border border-[#E3ECEA] p-4 w-[180px] hidden sm:block">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#5B7472]">Heart rhythm</span>
                        <svg class="w-4 h-4 text-[#C2415A]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 21s-7.5-4.6-9.3-9.6C1.5 8 3.6 4.5 7.2 4.5c2 0 3.6 1.1 4.8 2.7 1.2-1.6 2.8-2.7 4.8-2.7 3.6 0 5.7 3.5 4.5 6.9C19.5 16.4 12 21 12 21z"/></svg>
                    </div>
                    <svg class="w-full h-10 mt-2" viewBox="0 0 160 40" fill="none" aria-hidden="true">
                        <path class="hw-pulse-line" d="M0 22h38l8-14 10 28 9-20 6 6h89" stroke="#0F8B7D" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <div class="mt-1 flex items-baseline gap-1">
                        <span class="text-2xl font-extrabold text-[#0C2B2E]">62</span>
                        <span class="text-xs font-semibold text-[#5B7472]">bpm resting</span>
                    </div>
                </div>

                {{-- Floating: daily tip --}}
                <div class="hw-float [animation-delay:3s] absolute left-4 sm:left-6 -bottom-8 bg-[#0C2B2E] text-white rounded-2xl shadow-botanical-lg p-4 pr-5 hidden sm:flex items-center gap-3 max-w-[300px]">
                    <span class="w-10 h-10 rounded-xl bg-[#0F8B7D] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.5 10.9c.6.5 1 1.2 1 2.1h5c0-.9.4-1.6 1-2.1A6 6 0 0 0 12 3z"/></svg>
                    </span>
                    <span class="text-[13px] leading-snug">
                        <span class="block font-bold text-[#7FE0CF]">Today’s tip</span>
                        A 10-minute walk after meals can noticeably flatten blood-sugar spikes.
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===================================================================== --}}
{{-- TRUST BAR                                                             --}}
{{-- ===================================================================== --}}
<section class="bg-white border-y border-[#E3ECEA]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 grid grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach([
            ['title' => 'Reviewed by clinicians', 'text' => 'MDs, RDs and PhDs check every article', 'icon' => 'M12 3 5 6v5c0 4.5 3 8.3 7 10 4-1.7 7-5.5 7-10V6l-7-3zM9 12l2 2 4-4'],
            ['title' => 'Backed by research', 'text' => 'Claims linked to peer-reviewed studies', 'icon' => 'M4 19.5V5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2zM8 7h7M8 11h5'],
            ['title' => 'Independently tested', 'text' => 'Products verified by third-party labs', 'icon' => 'M9 3h6M10 3v6L4.5 18.5A1.7 1.7 0 0 0 6 21h12a1.7 1.7 0 0 0 1.5-2.5L14 9V3'],
            ['title' => 'Updated regularly', 'text' => 'Refreshed as new evidence arrives', 'icon' => 'M20 12a8 8 0 1 1-2.3-5.6M20 4v4h-4'],
        ] as $promise)
            <div class="flex items-center gap-3.5">
                <span class="w-11 h-11 rounded-2xl bg-[#EDF7F4] text-[#0F8B7D] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $promise['icon'] }}"/></svg>
                </span>
                <span>
                    <span class="block text-sm font-bold text-[#0C2B2E]">{{ $promise['title'] }}</span>
                    <span class="block text-xs text-[#5B7472] mt-0.5">{{ $promise['text'] }}</span>
                </span>
            </div>
        @endforeach
    </div>
</section>

{{-- ===================================================================== --}}
{{-- HEALTH TOPICS                                                         --}}
{{-- ===================================================================== --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10" data-reveal>
        <div class="max-w-2xl">
            <span class="text-sm font-bold text-[#0F8B7D]">Explore by topic</span>
            <h2 class="mt-2 font-serif text-3xl sm:text-[2.6rem] font-semibold text-[#0C2B2E] tracking-tight leading-[1.1]">What would you like to improve?</h2>
            <p class="mt-3 text-base text-[#5B7472] leading-relaxed">Pick an area of your health. We’ll show you what the science says and what you can do today.</p>
        </div>
        <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#0F8B7D] hover:text-[#0A6E63] shrink-0">
            View all articles <span aria-hidden="true">&rarr;</span>
        </a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 sm:gap-5">
        @foreach($categories as $category)
            <a href="{{ route('categories.show', $category->slug) }}" data-reveal data-reveal-delay="{{ $loop->index * 60 }}"
               class="card-lift group relative overflow-hidden rounded-3xl {{ $category->theme['soft'] }} p-6 sm:p-7 border border-black/[0.03]">
                <span class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-white shadow-sm {{ $category->theme['text'] }} flex items-center justify-center">
                    <svg class="w-6 h-6 sm:w-7 sm:h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $category->theme['icon'] }}"/></svg>
                </span>
                <h3 class="mt-5 text-lg sm:text-xl font-bold text-[#0C2B2E]">{{ $category->name }}</h3>
                <p class="mt-1 text-sm text-[#3F5A58]">{{ $category->theme['tagline'] }}</p>
                <div class="mt-5 flex items-center justify-between text-sm">
                    <span class="font-semibold {{ $category->theme['text'] }}">{{ $category->posts_count }} {{ Str::plural('article', $category->posts_count) }}</span>
                    <span class="w-8 h-8 rounded-full bg-white {{ $category->theme['text'] }} flex items-center justify-center group-hover:translate-x-1 transition-transform" aria-hidden="true">&rarr;</span>
                </div>
            </a>
        @endforeach
    </div>
</section>

{{-- ===================================================================== --}}
{{-- EDITOR'S PICKS                                                        --}}
{{-- ===================================================================== --}}
@if($leadStory)
<section class="bg-white border-y border-[#E3ECEA]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="flex items-end justify-between gap-4 mb-10" data-reveal>
            <div>
                <span class="text-sm font-bold text-[#0F8B7D]">Editor’s picks</span>
                <h2 class="mt-2 font-serif text-3xl sm:text-[2.6rem] font-semibold text-[#0C2B2E] tracking-tight leading-[1.1]">Worth reading this week</h2>
            </div>
            <a href="{{ route('posts.index') }}" class="hidden sm:inline-flex items-center gap-2 text-sm font-bold text-[#0F8B7D] hover:text-[#0A6E63]">All stories <span aria-hidden="true">&rarr;</span></a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
            <article class="lg:col-span-7 group" data-reveal>
                <a href="{{ route('posts.show', $leadStory->slug) }}" class="block rounded-3xl overflow-hidden aspect-[16/10] bg-[#EDF7F4]">
                    @if($leadStory->featured_image_url)
                        <img src="{{ $leadStory->featured_image_url }}" alt="{{ $leadStory->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-700">
                    @endif
                </a>
                <div class="mt-6">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        @if($leadStory->category)
                            <span class="px-3 py-1 rounded-full border font-semibold {{ $leadStory->category->theme['pill'] }}">{{ $leadStory->category->name }}</span>
                        @endif
                        <span class="text-[#5B7472] font-medium">{{ $leadStory->reading_minutes }} min read</span>
                    </div>
                    <h3 class="mt-3 font-serif text-2xl sm:text-[2rem] font-semibold text-[#0C2B2E] leading-[1.18] group-hover:text-[#0F8B7D] transition-colors">
                        <a href="{{ route('posts.show', $leadStory->slug) }}">{{ $leadStory->title }}</a>
                    </h3>
                    <p class="mt-3 text-[15px] text-[#3F5A58] leading-relaxed line-clamp-3">{{ $leadStory->excerpt ?? Str::limit(strip_tags($leadStory->content), 200) }}</p>
                    @if($leadStory->reviewer_name)
                        <p class="mt-4 inline-flex items-center gap-2 text-sm text-[#2A4446]">
                            <svg class="w-4 h-4 text-[#0F8B7D]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 5 6v5c0 4.5 3 8.3 7 10 4-1.7 7-5.5 7-10V6l-7-3z"/><path d="m9 12 2 2 4-4"/></svg>
                            Medically reviewed by <strong class="font-semibold">{{ $leadStory->reviewer_name }}</strong>
                        </p>
                    @endif
                </div>
            </article>

            <div class="lg:col-span-5 flex flex-col divide-y divide-[#EAF1F0]">
                @foreach($sideStories as $story)
                    <article class="group flex gap-5 py-5 first:pt-0" data-reveal data-reveal-delay="{{ $loop->index * 70 }}">
                        <a href="{{ route('posts.show', $story->slug) }}" class="w-28 h-28 sm:w-32 sm:h-28 rounded-2xl overflow-hidden bg-[#EDF7F4] shrink-0">
                            @if($story->featured_image_url)
                                <img src="{{ $story->featured_image_url }}" alt="{{ $story->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @endif
                        </a>
                        <div class="min-w-0">
                            @if($story->category)
                                <span class="text-xs font-bold {{ $story->category->theme['text'] }}">{{ $story->category->name }}</span>
                            @endif
                            <h3 class="mt-1 font-serif text-lg font-semibold text-[#0C2B2E] leading-snug line-clamp-3 group-hover:text-[#0F8B7D] transition-colors">
                                <a href="{{ route('posts.show', $story->slug) }}">{{ $story->title }}</a>
                            </h3>
                            <span class="mt-1.5 block text-xs text-[#5B7472]">{{ $story->reading_minutes }} min read</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

{{-- ===================================================================== --}}
{{-- FREE HEALTH TOOLS + QUICK CHECK                                       --}}
{{-- ===================================================================== --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
        <div class="lg:col-span-5 rounded-[2rem] bg-[#0C2B2E] text-white p-8 sm:p-10 relative overflow-hidden" data-reveal>
            <div class="absolute inset-0 bg-hw-dots opacity-20" aria-hidden="true"></div>
            <div class="relative">
                <div class="flex items-center justify-between gap-3">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-xs font-semibold text-[#7FE0CF]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#7FE0CF]"></span> Try it now — 10 seconds
                    </span>
                    <div class="inline-flex rounded-full bg-white/10 p-0.5 text-xs font-semibold">
                        <button type="button" id="heroUnitLbs" onclick="setHeroCalcUnit('lbs')" class="px-3 py-1 rounded-full bg-white text-[#0C2B2E] cursor-pointer">lbs</button>
                        <button type="button" id="heroUnitKg" onclick="setHeroCalcUnit('kg')" class="px-3 py-1 rounded-full text-white/80 cursor-pointer">kg</button>
                    </div>
                </div>

                <h2 class="mt-6 font-serif text-3xl font-semibold leading-tight">Quick Daily Protein &amp; Hydration Check</h2>
                <p class="mt-2 text-sm text-white/75 leading-relaxed">Move the slider to your body weight to see how much protein and water you need each day to stay strong as you age.</p>

                <div class="mt-7">
                    <div class="flex items-center justify-between">
                        <label for="heroWeightSlider" class="text-sm font-semibold text-white/90">Your body weight</label>
                        <span id="heroWeightDisplay" class="text-lg font-extrabold text-[#7FE0CF]">165 lbs</span>
                    </div>
                    <input type="range" id="heroWeightSlider" min="95" max="280" value="165" oninput="updateHeroQuickCalc()" class="mt-3 w-full accent-[#3DB5A3] cursor-pointer">
                </div>

                <div class="mt-6 grid grid-cols-2 gap-3">
                    <div class="rounded-2xl bg-white/[0.07] border border-white/10 p-4">
                        <span class="flex items-center gap-1.5 text-xs font-semibold text-white/70">
                            <svg class="w-4 h-4 text-[#7FE0CF]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6.5 6.5 17.5 17.5M4 10l6-6M14 20l6-6M3 7l4-4M17 21l4-4"/></svg>
                            Protein
                        </span>
                        <span id="heroProteinResult" class="mt-1.5 block text-xl font-extrabold">120–150 g/day</span>
                    </div>
                    <div class="rounded-2xl bg-white/[0.07] border border-white/10 p-4">
                        <span class="flex items-center gap-1.5 text-xs font-semibold text-white/70">
                            <svg class="w-4 h-4 text-[#9CC3F0]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11z"/></svg>
                            Water
                        </span>
                        <span id="heroWaterResult" class="mt-1.5 block text-xl font-extrabold">2.6 L / day</span>
                    </div>
                </div>

                <a href="{{ route('tools.show', 'protein-macro-calculator') }}" class="mt-7 inline-flex items-center gap-2 px-5 py-3 rounded-full bg-[#3DB5A3] hover:bg-[#7FE0CF] text-[#0C2B2E] text-sm font-bold transition">
                    Get my full nutrition plan <span aria-hidden="true">&rarr;</span>
                </a>
                <p class="mt-4 text-[11px] text-white/50">Educational estimate only. Talk to your doctor if you have kidney disease or other conditions.</p>
            </div>
        </div>

        <div class="lg:col-span-7">
            <div data-reveal>
                <span class="text-sm font-bold text-[#0F8B7D]">Free health tools</span>
                <h2 class="mt-2 font-serif text-3xl sm:text-[2.4rem] font-semibold text-[#0C2B2E] tracking-tight leading-[1.1]">Personal answers in under a minute</h2>
                <p class="mt-3 text-base text-[#5B7472] leading-relaxed max-w-xl">Private calculators that run right in your browser — nothing you type is stored.</p>
            </div>

            <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach([
                    ['route' => route('tools.show', 'sleep-cycle-planner'), 'title' => 'Sleep Cycle Planner', 'text' => 'Find the best time to sleep and wake up refreshed.', 'soft' => 'bg-[#EEF1FB]', 'tone' => 'text-[#3F5BB5]', 'icon' => 'M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z'],
                    ['route' => route('tools.show', 'hydration-electrolyte-calculator'), 'title' => 'Hydration Calculator', 'text' => 'Daily water and electrolytes for your activity level.', 'soft' => 'bg-[#EAF2FB]', 'tone' => 'text-[#2A6FB5]', 'icon' => 'M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11z'],
                    ['route' => route('tools.show', 'cardiometabolic-ratio-calculator'), 'title' => 'Heart Health Ratios', 'text' => 'Understand your cholesterol and blood-sugar numbers.', 'soft' => 'bg-[#FDEEF1]', 'tone' => 'text-[#C2415A]', 'icon' => 'M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10zM7 12h2.5l1.5-2.5 2 4 1.5-1.5H17'],
                    ['route' => route('routine.index'), 'title' => 'Daily Routine Builder', 'text' => 'Daily Wellness Routine & Supplement Stack Builder with safety checks.', 'soft' => 'bg-[#EAF6EE]', 'tone' => 'text-[#2E8B57]', 'icon' => 'M12 6v6l4 2M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18z'],
                ] as $tool)
                    <a href="{{ $tool['route'] }}" data-reveal data-reveal-delay="{{ $loop->index * 70 }}" class="card-lift group bg-white rounded-3xl border border-[#E3ECEA] p-6 flex flex-col">
                        <span class="w-12 h-12 rounded-2xl {{ $tool['soft'] }} {{ $tool['tone'] }} flex items-center justify-center">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $tool['icon'] }}"/></svg>
                        </span>
                        <h3 class="mt-4 text-lg font-bold text-[#0C2B2E] group-hover:text-[#0F8B7D] transition-colors">{{ $tool['title'] }}</h3>
                        <p class="mt-1 text-sm text-[#5B7472] leading-relaxed flex-1">{{ $tool['text'] }}</p>
                        <span class="mt-4 text-sm font-bold {{ $tool['tone'] }}">Open tool &rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ===================================================================== --}}
{{-- LATEST HEALTH NEWS                                                    --}}
{{-- ===================================================================== --}}
@if($breakingNews->isNotEmpty())
<section class="bg-[#EDF7F4]/60 border-y border-[#DCEFEA]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="flex items-end justify-between gap-4 mb-10" data-reveal>
            <div>
                <span class="inline-flex items-center gap-2 text-sm font-bold text-[#2A6FB5]">
                    <span class="relative flex h-2 w-2"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#2A6FB5] opacity-60"></span><span class="relative inline-flex rounded-full h-2 w-2 bg-[#2A6FB5]"></span></span>
                    Latest health news
                </span>
                <h2 class="mt-2 font-serif text-3xl sm:text-[2.6rem] font-semibold text-[#0C2B2E] tracking-tight leading-[1.1]">New research, explained simply</h2>
            </div>
            <a href="{{ route('posts.index', ['type' => 'news']) }}" class="hidden sm:inline-flex items-center gap-2 text-sm font-bold text-[#0F8B7D] hover:text-[#0A6E63]">All news <span aria-hidden="true">&rarr;</span></a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($breakingNews->take(6) as $news)
                <article class="group bg-white rounded-3xl border border-[#E3ECEA] p-5 flex gap-4 card-lift" data-reveal data-reveal-delay="{{ ($loop->index % 3) * 70 }}">
                    <a href="{{ route('posts.show', $news->slug) }}" class="w-24 h-24 rounded-2xl overflow-hidden bg-[#EDF7F4] shrink-0">
                        @if($news->featured_image_url)
                            <img src="{{ $news->featured_image_url }}" alt="{{ $news->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @endif
                    </a>
                    <div class="min-w-0 flex flex-col">
                        <span class="text-[11px] font-bold uppercase tracking-wider {{ $news->category?->theme['text'] ?? 'text-[#0F8B7D]' }}">{{ $news->category->name ?? 'Research' }}</span>
                        <h3 class="mt-1 text-[15px] font-bold text-[#0C2B2E] leading-snug line-clamp-3 group-hover:text-[#0F8B7D] transition-colors">
                            <a href="{{ route('posts.show', $news->slug) }}">{{ $news->title }}</a>
                        </h3>
                        <span class="mt-auto pt-2 text-xs text-[#5B7472]">{{ $news->published_at?->format('M j, Y') }}</span>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ===================================================================== --}}
{{-- HOW WE REVIEW                                                         --}}
{{-- ===================================================================== --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-5" data-reveal>
            <span class="text-sm font-bold text-[#0F8B7D]">Our promise to you</span>
            <h2 class="mt-2 font-serif text-3xl sm:text-[2.6rem] font-semibold text-[#0C2B2E] tracking-tight leading-[1.1]">Health advice you can actually trust</h2>
            <p class="mt-4 text-base text-[#3F5A58] leading-relaxed">
                The internet is full of health myths. Every Halewell article goes through a three-step process before you read it — and we never let partners influence what our clinicians conclude.
            </p>
            <a href="{{ route('pages.show', 'medical-review-board') }}" class="mt-6 inline-flex items-center gap-2 px-5 py-3 rounded-full border-2 border-[#0C2B2E] text-[#0C2B2E] hover:bg-[#0C2B2E] hover:text-white text-sm font-bold transition">
                Meet our medical review board <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
        <ol class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-4">
            @foreach([
                ['step' => '01', 'title' => 'Researched', 'text' => 'Health writers start from human clinical studies, not trends or press releases.', 'tone' => 'bg-[#EDF7F4] text-[#0F8B7D]'],
                ['step' => '02', 'title' => 'Medically reviewed', 'text' => 'A licensed doctor, dietitian or PhD checks every fact, dose and claim.', 'tone' => 'bg-[#EAF2FB] text-[#2A6FB5]'],
                ['step' => '03', 'title' => 'Kept up to date', 'text' => 'We revisit articles when new evidence changes the advice.', 'tone' => 'bg-[#EAF6EE] text-[#2E8B57]'],
            ] as $step)
                <li class="bg-white rounded-3xl border border-[#E3ECEA] p-6 shadow-botanical" data-reveal data-reveal-delay="{{ $loop->index * 80 }}">
                    <span class="inline-flex w-11 h-11 rounded-2xl {{ $step['tone'] }} items-center justify-center text-sm font-extrabold">{{ $step['step'] }}</span>
                    <h3 class="mt-4 text-lg font-bold text-[#0C2B2E]">{{ $step['title'] }}</h3>
                    <p class="mt-1.5 text-sm text-[#5B7472] leading-relaxed">{{ $step['text'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- ===================================================================== --}}
{{-- LAB-TESTED PRODUCTS                                                   --}}
{{-- ===================================================================== --}}
@if($featuredDeals->isNotEmpty())
<section class="bg-white border-y border-[#E3ECEA] py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10" data-reveal>
            <div class="max-w-2xl">
                <span class="text-sm font-bold text-[#0F8B7D]">Independently lab-tested</span>
                <h2 class="mt-2 font-serif text-3xl sm:text-[2.6rem] font-semibold text-[#0C2B2E] tracking-tight leading-[1.1]">Products we’d recommend to family</h2>
                <p class="mt-3 text-base text-[#5B7472] leading-relaxed">Each pick passed a third-party purity test (COA) for heavy metals, contaminants and label accuracy.</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('deals.index') }}" class="text-sm font-bold text-[#0F8B7D] hover:text-[#0A6E63] mr-3">See all products &rarr;</a>
                <button type="button" onclick="scrollDealsTrack(-1)" aria-label="Previous products" class="w-11 h-11 rounded-full border border-[#DCE8E6] bg-white hover:bg-[#0C2B2E] hover:text-white text-[#0C2B2E] flex items-center justify-center transition cursor-pointer">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                </button>
                <button type="button" onclick="scrollDealsTrack(1)" aria-label="Next products" class="w-11 h-11 rounded-full border border-[#DCE8E6] bg-white hover:bg-[#0C2B2E] hover:text-white text-[#0C2B2E] flex items-center justify-center transition cursor-pointer">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                </button>
            </div>
        </div>

        <div id="homeDealsTrack" class="flex gap-5 overflow-x-auto snap-x snap-mandatory no-scrollbar pb-4 -mx-1 px-1">
            @foreach($featuredDeals as $deal)
                <div class="w-[86vw] sm:w-[360px] lg:w-[380px] shrink-0 snap-start flex">
                    @include('deals._card', ['deal' => $deal])
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ===================================================================== --}}
{{-- SUPPLEMENTS A–Z                                                       --}}
{{-- ===================================================================== --}}
@if($featuredIngredients->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10" data-reveal>
        <div class="max-w-2xl">
            <span class="text-sm font-bold text-[#0F8B7D]">Clinical Ingredient &amp; Dosage Matrix</span>
            <h2 class="mt-2 font-serif text-3xl sm:text-[2.6rem] font-semibold text-[#0C2B2E] tracking-tight leading-[1.1]">Which supplements actually work?</h2>
            <p class="mt-3 text-base text-[#5B7472] leading-relaxed">We grade each supplement by the strength of human research, so you can skip the hype and spend wisely.</p>
        </div>
        <a href="{{ route('ingredients.index') }}" class="text-sm font-bold text-[#0F8B7D] hover:text-[#0A6E63] shrink-0">Browse Supplements A–Z &rarr;</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($featuredIngredients as $ingredient)
            @php
                $gradeTone = match ($ingredient->evidence_grade) {
                    'A' => ['badge' => 'bg-[#0F8B7D] text-white', 'label' => 'Strong evidence', 'bar' => 'w-full bg-[#0F8B7D]'],
                    'B' => ['badge' => 'bg-[#2A6FB5] text-white', 'label' => 'Good evidence', 'bar' => 'w-2/3 bg-[#2A6FB5]'],
                    default => ['badge' => 'bg-[#E3ECEA] text-[#2A4446]', 'label' => 'Early evidence', 'bar' => 'w-1/3 bg-[#8FB0AB]'],
                };
            @endphp
            <a href="{{ route('ingredients.show', $ingredient->slug) }}" data-reveal data-reveal-delay="{{ ($loop->index % 3) * 70 }}" class="card-lift group bg-white rounded-3xl border border-[#E3ECEA] p-6 flex flex-col">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-xs font-semibold text-[#5B7472]">{{ $ingredient->category }}</span>
                        <h3 class="mt-0.5 text-lg font-bold text-[#0C2B2E] group-hover:text-[#0F8B7D] transition-colors">{{ $ingredient->name }}</h3>
                    </div>
                    <span class="w-10 h-10 rounded-xl {{ $gradeTone['badge'] }} flex items-center justify-center text-lg font-extrabold shrink-0" title="Evidence grade {{ $ingredient->evidence_grade }}">{{ $ingredient->evidence_grade }}</span>
                </div>
                @if(! empty($ingredient->primary_benefits))
                    <p class="mt-3 text-sm text-[#3F5A58] leading-relaxed line-clamp-2 flex-1">{{ $ingredient->primary_benefits[0] }}</p>
                @endif
                <div class="mt-5">
                    <div class="flex items-center justify-between text-xs font-semibold">
                        <span class="text-[#2A4446]">{{ $gradeTone['label'] }}</span>
                        <span class="text-[#5B7472]">{{ number_format($ingredient->human_studies_count) }} human studies</span>
                    </div>
                    <div class="mt-2 h-1.5 rounded-full bg-[#EAF1F0] overflow-hidden"><div class="h-full rounded-full {{ $gradeTone['bar'] }}"></div></div>
                </div>
                <div class="mt-4 pt-4 border-t border-[#EAF1F0] text-xs text-[#5B7472]">
                    <span class="font-semibold text-[#2A4446]">Typical dose:</span> {{ $ingredient->clinical_dosage }}
                </div>
            </a>
        @endforeach
    </div>
</section>
@endif

{{-- ===================================================================== --}}
{{-- LATEST ARTICLES                                                       --}}
{{-- ===================================================================== --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10" data-reveal>
        <div>
            <span class="text-sm font-bold text-[#0F8B7D]">Fresh from our health library</span>
            <h2 class="mt-2 font-serif text-3xl sm:text-[2.6rem] font-semibold text-[#0C2B2E] tracking-tight leading-[1.1]">Latest articles</h2>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('posts.index') }}" class="px-4 py-2 rounded-full bg-[#0C2B2E] text-white text-sm font-semibold">All</a>
            @foreach($categories as $category)
                <a href="{{ route('categories.show', $category->slug) }}" class="px-4 py-2 rounded-full border text-sm font-semibold hover:shadow-sm transition {{ $category->theme['pill'] }}">{{ $category->name }}</a>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($latestPosts as $post)
            @include('posts._card', ['post' => $post])
        @endforeach
    </div>

    <div class="mt-12 text-center">
        <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#0F8B7D] hover:bg-[#0A6E63] text-white text-sm font-bold transition shadow-sm">
            Explore the full health library <span aria-hidden="true">&rarr;</span>
        </a>
    </div>
</section>

@endsection

@push('scripts')
<script>
let heroCalcUnit = 'lbs';

function setHeroCalcUnit(unit) {
    if (heroCalcUnit === unit) return;
    const slider = document.getElementById('heroWeightSlider');
    const lbsBtn = document.getElementById('heroUnitLbs');
    const kgBtn = document.getElementById('heroUnitKg');
    const currentVal = parseFloat(slider.value);
    const activeClass = 'px-3 py-1 rounded-full bg-white text-[#0C2B2E] cursor-pointer';
    const idleClass = 'px-3 py-1 rounded-full text-white/80 cursor-pointer';

    if (unit === 'kg') {
        slider.min = 43;
        slider.max = 130;
        slider.value = Math.round(currentVal * 0.453592);
        kgBtn.className = activeClass;
        lbsBtn.className = idleClass;
    } else {
        slider.min = 95;
        slider.max = 280;
        slider.value = Math.round(currentVal / 0.453592);
        lbsBtn.className = activeClass;
        kgBtn.className = idleClass;
    }
    heroCalcUnit = unit;
    updateHeroQuickCalc();
}

function updateHeroQuickCalc() {
    const slider = document.getElementById('heroWeightSlider');
    if (!slider) return;
    const weightVal = parseFloat(slider.value);
    const weightKg = heroCalcUnit === 'lbs' ? weightVal * 0.453592 : weightVal;

    document.getElementById('heroWeightDisplay').textContent = Math.round(weightVal) + ' ' + heroCalcUnit;
    document.getElementById('heroProteinResult').textContent = Math.round(weightKg * 1.6) + '–' + Math.round(weightKg * 2.0) + ' g/day';
    document.getElementById('heroWaterResult').textContent = (weightKg * 0.035).toFixed(1) + ' L / day';
}

function scrollDealsTrack(direction) {
    const track = document.getElementById('homeDealsTrack');
    if (track) track.scrollBy({ left: direction * 400, behavior: 'smooth' });
}
</script>
@endpush
