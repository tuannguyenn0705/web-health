@extends('layouts.app')

@section('title', 'Vitalis Journal — Evidence-Based Health, Longevity & Lab-Verified Wellness')
@section('meta_description', 'Peer-reviewed clinical health news, longevity protocols, interactive biomarker calculators, and third-party COA verified wellness offers.')

@section('content')

{{-- ===================================================================== --}}
{{-- LIVE BREAKING CLINICAL NEWS TICKER BAR (WARM SUNLIT SAND & RUBY)      --}}
{{-- ===================================================================== --}}
@if($breakingNews->count() > 0)
<div class="bg-[#FBF6EE] border-b border-[#EDE2D0] overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-10 flex items-center gap-4">
        <div class="flex items-center gap-2 shrink-0 pr-3 border-r border-[#E4D5BE]">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#B8334A] opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-[#B8334A]"></span>
            </span>
            <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#B8334A]">
                Clinical Pulse
            </span>
        </div>

        <div class="overflow-hidden flex-1 relative">
            <div class="animate-clinical-ticker items-center gap-8 text-xs font-medium text-[#24302C]">
                @foreach($breakingNews->concat($breakingNews) as $newsItem)
                    <a href="{{ route('posts.show', $newsItem->slug) }}" class="inline-flex items-center gap-2 hover:text-[#C85A32] transition-colors whitespace-nowrap">
                        <span class="font-mono text-[10.5px] font-semibold text-[#9A5B0A] bg-[#FEF6E6] border border-[#F3DFB6] px-1.5 py-0.5 rounded">
                            {{ $newsItem->category->name ?? 'Research' }}
                        </span>
                        <span>{{ $newsItem->title }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif

{{-- ===================================================================== --}}
{{-- SECTION 1: 5-SLIDE FULL-VISUAL HERO SLIDESHOW + LIVE WELLNESS WIDGETS --}}
{{-- ===================================================================== --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-12 lg:py-9">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch">

        {{-- Left Column (8 cols): Interactive 5-Slide Editorial Hero Slideshow --}}
        <div class="lg:col-span-8 flex flex-col gap-3">
            <div id="vitalisHeroSlider"
                 onmouseenter="pauseHeroSlider(true)"
                 onmouseleave="pauseHeroSlider(false)"
                 class="relative rounded-3xl overflow-hidden shadow-botanical-lg bg-[#121D2B] h-[420px] sm:h-[490px] select-none">

                @foreach($featuredPosts as $idx => $slide)
                    @php
                        $slidePill = match($slide->category?->slug) {
                            'sleep-science' => 'bg-[#3B5BA5] text-white',
                            'metabolic-health' => 'bg-[#B8334A] text-white',
                            'nutrition-diet' => 'bg-[#C85A32] text-white',
                            'mental-clarity' => 'bg-[#0F6A7B] text-white',
                            'longevity-aging' => 'bg-[#D97706] text-white',
                            default => 'bg-[#1B6B50] text-white',
                        };
                    @endphp
                    <article data-hero-slide="{{ $idx }}"
                             class="hero-slide {{ $idx === 0 ? 'hero-slide-active opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none' }} absolute inset-0 transition-opacity duration-700 ease-out flex flex-col justify-end">
                        @if($slide->featured_image_url)
                            <img src="{{ $slide->featured_image_url }}"
                                 alt="{{ $slide->title }}"
                                 class="hero-slide-img absolute inset-0 w-full h-full object-cover">
                        @endif

                        {{-- Rich Cinematic Editorial Scrim --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0D1622] via-[#0D1622]/60 to-black/15"></div>

                        {{-- Top Slide Counter & Evidence Pill --}}
                        <div class="absolute top-5 left-5 right-5 flex items-center justify-between gap-3 z-20">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-3 py-1 rounded-full text-[11px] font-semibold uppercase tracking-wider {{ $slidePill }} shadow-sm">
                                    {{ $slide->category->name ?? 'Featured Investigation' }}
                                </span>
                                @if($slide->evidence_grade)
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-mono font-semibold bg-white/95 text-[#18221F]">
                                        Grade {{ $slide->evidence_grade }} RCT
                                    </span>
                                @endif
                            </div>

                            <span class="font-mono text-xs text-white/85 bg-black/35 backdrop-blur-md px-3 py-1 rounded-full border border-white/15">
                                0{{ $idx + 1 }} / 0{{ $featuredPosts->count() }}
                            </span>
                        </div>

                        {{-- Bottom Headline, Reviewer & CTA --}}
                        <div class="relative z-20 p-6 sm:p-9 lg:p-10 max-w-3xl">
                            <h1 class="font-serif text-2xl sm:text-3xl lg:text-[2.35rem] font-semibold text-white tracking-tight leading-[1.13] mb-3">
                                <a href="{{ route('posts.show', $slide->slug) }}" class="hover:text-[#FCD34D] transition-colors">
                                    {{ $slide->title }}
                                </a>
                            </h1>

                            <p class="text-xs sm:text-sm text-white/85 leading-relaxed line-clamp-2 max-w-2xl mb-5">
                                {{ $slide->excerpt ?? Str::limit(strip_tags($slide->content), 155) }}
                            </p>

                            <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-white/15">
                                <div class="text-xs text-white/85">
                                    @if($slide->reviewer_name)
                                        <span class="font-semibold text-white">Medically reviewed by {{ $slide->reviewer_name }}</span>
                                        <span class="hidden sm:inline text-white/60"> &bull; {{ $slide->reading_minutes }} min read</span>
                                    @else
                                        <span class="font-semibold text-white">Vitalis Research Desk</span>
                                    @endif
                                </div>

                                <a href="{{ route('posts.show', $slide->slug) }}"
                                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#C85A32] hover:bg-[#D97706] text-white text-xs font-semibold transition shadow-sm">
                                    <span>Read Investigation</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach

                {{-- Prev / Next Glass Navigation Arrows --}}
                <div class="absolute bottom-6 right-6 z-30 hidden sm:flex items-center gap-2">
                    <button type="button" onclick="stepHeroSlide(-1)" aria-label="Previous slide"
                            class="w-9 h-9 rounded-full bg-white/15 hover:bg-white/30 backdrop-blur-md border border-white/25 text-white flex items-center justify-center transition cursor-pointer">
                        &lsaquo;
                    </button>
                    <button type="button" onclick="stepHeroSlide(1)" aria-label="Next slide"
                            class="w-9 h-9 rounded-full bg-white/15 hover:bg-white/30 backdrop-blur-md border border-white/25 text-white flex items-center justify-center transition cursor-pointer">
                        &rsaquo;
                    </button>
                </div>

                {{-- Animated Auto-Play Progress Line --}}
                <div class="absolute bottom-0 left-0 right-0 h-1 bg-white/15 z-30">
                    <div id="heroSlideProgress" class="h-full bg-gradient-to-r from-[#C85A32] via-[#F59E0B] to-[#FCD34D] w-0"></div>
                </div>
            </div>

            {{-- 5-Tab Story Selector Thumbnails Below Slideshow --}}
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5">
                @foreach($featuredPosts as $idx => $slide)
                    <button type="button"
                            onclick="goToHeroSlide({{ $idx }})"
                            data-hero-tab="{{ $idx }}"
                            class="hero-tab text-left p-3 rounded-2xl border transition cursor-pointer {{ $idx === 0 ? 'bg-white border-[#C85A32] shadow-botanical' : 'bg-white/60 border-[#E6E4DD] hover:bg-white' }}">
                        <span class="font-mono text-[10px] font-bold uppercase block {{ $idx === 0 ? 'text-[#C85A32]' : 'text-[#5C6F66]' }}">
                            0{{ $idx + 1 }} &bull; {{ Str::limit($slide->category->name ?? 'Health', 14) }}
                        </span>
                        <span class="text-xs font-semibold text-[#18221F] line-clamp-2 mt-1 leading-snug block">
                            {{ $slide->title }}
                        </span>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Right Column (4 cols): Warm Apricot Quick Biomarker Widget + Twilight Sleep/Routine Banner --}}
        <div class="lg:col-span-4 flex flex-col justify-between gap-5">

            {{-- Top Card: Warm Sunlit Cream & Terracotta Quick Protein/Hydration Check --}}
            <div class="bg-gradient-to-br from-[#FBF6EE] via-[#FFFDF9] to-[#FDF2EC] border border-[#EEDBC8] rounded-3xl p-6 shadow-botanical flex-1 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-[#C85A32]/12 text-[#B84A24] font-mono text-[10.5px] font-bold">
                            INSTANT BIOMARKER CHECK
                        </span>
                        <div class="inline-flex rounded-full bg-white p-0.5 border border-[#E8DFD1] text-[11px] font-mono">
                            <button type="button" id="heroUnitLbs" onclick="setHeroCalcUnit('lbs')" class="px-2.5 py-0.5 rounded-full bg-[#C85A32] text-white font-semibold cursor-pointer">lbs</button>
                            <button type="button" id="heroUnitKg" onclick="setHeroCalcUnit('kg')" class="px-2.5 py-0.5 rounded-full text-[#5C6F66] cursor-pointer">kg</button>
                        </div>
                    </div>

                    <h2 class="font-serif text-xl font-semibold text-[#18221F]">
                        Quick Daily Protein &amp; Hydration Check
                    </h2>
                    <p class="text-xs text-[#5C6F66] leading-relaxed mt-1 mb-4">
                        Slide your body weight to compute PROT-AGE longevity protein (`1.6–2.0 g/kg`) and daily fluid targets.
                    </p>

                    <div class="bg-white rounded-2xl border border-[#EFE3D0] p-4 space-y-3">
                        <div class="flex items-center justify-between">
                            <label for="heroWeightSlider" class="text-xs font-semibold text-[#18221F]">Body Weight</label>
                            <span id="heroWeightDisplay" class="font-mono text-sm font-bold text-[#C85A32]">165 lbs</span>
                        </div>
                        <input type="range" id="heroWeightSlider" min="95" max="280" value="165" oninput="updateHeroQuickCalc()"
                               class="w-full accent-[#C85A32] cursor-pointer">

                        <div class="grid grid-cols-2 gap-2.5 pt-1">
                            <div class="bg-[#FDF2EC] rounded-xl p-3 border border-[#F4D7C8]">
                                <span class="text-[10.5px] font-semibold text-[#B84A24] block">Longevity Protein</span>
                                <span id="heroProteinResult" class="font-mono text-base font-bold text-[#18221F] mt-0.5 block">120–150 g/day</span>
                            </div>
                            <div class="bg-[#EBF6F8] rounded-xl p-3 border border-[#C7E5EB]">
                                <span class="text-[10.5px] font-semibold text-[#0E5E6F] block">Daily Hydration</span>
                                <span id="heroWaterResult" class="font-mono text-base font-bold text-[#18221F] mt-0.5 block">2.6 L / day</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-[#EFE3D0] flex items-center justify-between text-xs">
                    <span class="text-[#5C6F66]">4 Interactive Tools</span>
                    <a href="{{ route('tools.show', 'protein-macro-calculator') }}" class="font-bold text-[#C85A32] hover:text-[#18221F] transition">
                        Full TDEE Calculator &rarr;
                    </a>
                </div>
            </div>

            {{-- Bottom Promo Banner: Deep Twilight Indigo Routine & Sleep Stack Banner --}}
            <div class="relative rounded-3xl overflow-hidden bg-gradient-to-br from-[#182742] via-[#1E3358] to-[#122038] text-white p-6 shadow-botanical">
                <div class="relative z-10 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="px-2.5 py-0.5 rounded-full bg-[#F59E0B]/20 text-[#FCD34D] border border-[#F59E0B]/30 font-mono text-[10.5px] font-semibold">
                            CIRCADIAN STACK ENGINE
                        </span>
                        <span class="font-mono text-[11px] text-white/70">Free Tool</span>
                    </div>

                    <h2 class="font-serif text-xl font-semibold leading-snug">
                        Build Your Morning-to-Evening Longevity Routine
                    </h2>
                    <p class="text-xs text-white/80 leading-relaxed">
                        Combine zero-cost sunlight &amp; Zone-2 habits with Grade-A nutrients—complete with automatic duplicate-dose &amp; blood-thinner safety checks.
                    </p>

                    <div class="pt-1 flex items-center gap-2.5">
                        <a href="{{ route('routine.index') }}"
                           class="px-4 py-2 rounded-full bg-[#F59E0B] hover:bg-[#D97706] text-[#18221F] text-xs font-bold transition">
                            Build My Routine &rarr;
                        </a>
                        <a href="{{ route('tools.show', 'sleep-cycle-planner') }}"
                           class="px-3.5 py-2 rounded-full bg-white/12 hover:bg-white/20 text-white text-xs font-medium transition">
                            Sleep Planner
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ===================================================================== --}}
{{-- SECTION 2: MULTI-COLOR ANIMATED CLINICAL EVIDENCE COUNTERS            --}}
{{-- ===================================================================== --}}
<section class="bg-white border-y border-[#E6E4DD]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-9">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
            <div data-reveal class="border-t-2 border-[#C85A32] pt-4">
                <span class="font-mono text-2xl sm:text-3xl font-bold text-[#18221F] block" data-count="1950" data-suffix="+">1,950+</span>
                <span class="text-xs sm:text-sm font-bold text-[#C85A32] mt-1 block">Human RCTs Synthesized</span>
                <p class="text-xs text-[#5C6F66] mt-0.5">Direct PubMed PMID primary clinical citations across monographs.</p>
            </div>
            <div data-reveal data-reveal-delay="80" class="border-t-2 border-[#28406E] pt-4">
                <span class="font-mono text-2xl sm:text-3xl font-bold text-[#18221F] block" data-count="100" data-suffix="%">100%</span>
                <span class="text-xs sm:text-sm font-bold text-[#28406E] mt-1 block">MD / RD / PhD Reviewed</span>
                <p class="text-xs text-[#5C6F66] mt-0.5">Every clinical protocol audited by credentialed specialists.</p>
            </div>
            <div data-reveal data-reveal-delay="160" class="border-t-2 border-[#D97706] pt-4">
                <span class="font-mono text-2xl sm:text-3xl font-bold text-[#18221F] block" data-count="9.8" data-decimals="1" data-suffix="/10">9.8/10</span>
                <span class="text-xs sm:text-sm font-bold text-[#B4690E] mt-1 block">COA Purity Benchmark</span>
                <p class="text-xs text-[#5C6F66] mt-0.5">NSF Sport, USP Verified &amp; heavy-metal tested supplement picks.</p>
            </div>
            <div data-reveal data-reveal-delay="240" class="border-t-2 border-[#B8334A] pt-4">
                <span class="font-mono text-2xl sm:text-3xl font-bold text-[#18221F] block" data-count="20" data-suffix="+">20+</span>
                <span class="text-xs sm:text-sm font-bold text-[#B8334A] mt-1 block">In-Depth Clinical Reports</span>
                <p class="text-xs text-[#5C6F66] mt-0.5">Zero sponsored verdicts and strict commercial separation.</p>
            </div>
        </div>
    </div>
</section>

{{-- ===================================================================== --}}
{{-- SECTION 3: BREAKING CLINICAL HEALTH NEWSROOM (MULTI-COLOR DESK)       --}}
{{-- ===================================================================== --}}
@if($breakingNews->count() >= 4)
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-9" data-reveal>
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#FCEEF1] border border-[#F2CFD7] text-[#A32940] font-mono text-xs font-semibold mb-2.5">
                <span class="w-2 h-2 rounded-full bg-[#B8334A]"></span>
                <span>PEER-REVIEWED CLINICAL DESK</span>
            </div>
            <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-[#18221F] tracking-tight leading-[1.14]">
                Breaking Health &amp; Longevity News
            </h2>
        </div>
        <a href="{{ route('posts.index', ['type' => 'news']) }}" class="text-xs sm:text-sm font-bold text-[#B8334A] hover:text-[#18221F] transition">
            View All Clinical News &rarr;
        </a>
    </div>

    @php
        $leadNews = $breakingNews->first();
        $wireNews = $breakingNews->slice(1, 4);
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-stretch">
        {{-- Left Spotlight News Story (6 cols) --}}
        @if($leadNews)
            <article data-reveal class="lg:col-span-6 card-lift bg-white rounded-3xl border border-[#E6E4DD] overflow-hidden shadow-botanical flex flex-col justify-between group">
                <div>
                    <a href="{{ route('posts.show', $leadNews->slug) }}" class="block aspect-[16/10] overflow-hidden relative bg-[#FBF6EE]">
                        @if($leadNews->featured_image_url)
                            <img src="{{ $leadNews->featured_image_url }}" alt="{{ $leadNews->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        @endif
                        <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-xs font-mono font-semibold bg-[#B8334A] text-white">
                            BREAKING STUDY
                        </span>
                    </a>
                    <div class="p-6 sm:p-8">
                        <div class="flex items-center gap-2.5 mb-3 text-xs">
                            <span class="px-2.5 py-0.5 rounded-full border font-semibold {{ $leadNews->category?->theme['pill'] ?? 'bg-[#EEF4F0] text-[#1B6B50]' }}">
                                {{ $leadNews->category->name ?? 'Clinical News' }}
                            </span>
                            <span class="font-mono text-[#5C6F66]">Grade {{ $leadNews->evidence_grade ?? 'A' }} Evidence</span>
                        </div>
                        <h3 class="font-serif text-2xl sm:text-3xl font-semibold text-[#18221F] leading-[1.18] group-hover:text-[#B8334A] transition-colors mb-3">
                            <a href="{{ route('posts.show', $leadNews->slug) }}">{{ $leadNews->title }}</a>
                        </h3>
                        <p class="text-sm sm:text-base text-[#5C6F66] leading-relaxed">
                            {{ $leadNews->excerpt }}
                        </p>
                    </div>
                </div>
                <div class="px-6 sm:px-8 py-4 bg-[#FBF6EE]/60 border-t border-[#F0EAE0] flex items-center justify-between text-xs">
                    <span class="font-medium text-[#18221F]">Reviewed by {{ $leadNews->reviewer_name }}</span>
                    <a href="{{ route('posts.show', $leadNews->slug) }}" class="font-bold text-[#B8334A]">Read Study Breakdown &rarr;</a>
                </div>
            </article>
        @endif

        {{-- Right 4-Story Clinical Wire Stack (6 cols) --}}
        <div class="lg:col-span-6 flex flex-col justify-between gap-4">
            @foreach($wireNews as $idx => $news)
                <article data-reveal data-reveal-delay="{{ ($idx + 1) * 70 }}"
                         class="card-lift bg-white rounded-2xl border border-[#E6E4DD] p-4 sm:p-5 shadow-botanical flex items-center gap-4 group">
                    @if($news->featured_image_url)
                        <a href="{{ route('posts.show', $news->slug) }}" class="w-24 h-24 sm:w-28 sm:h-24 rounded-xl overflow-hidden shrink-0 bg-[#FBF6EE]">
                            <img src="{{ $news->featured_image_url }}" alt="{{ $news->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        </a>
                    @endif
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2 mb-1.5 text-[11px]">
                            <span class="px-2 py-0.5 rounded-full border font-semibold {{ $news->category?->theme['pill'] ?? '' }}">
                                {{ $news->category->name ?? 'News' }}
                            </span>
                            @if($news->evidence_grade)
                                <span class="font-mono text-[#5C6F66]">Grade {{ $news->evidence_grade }}</span>
                            @endif
                        </div>
                        <h3 class="font-serif text-base sm:text-lg font-semibold text-[#18221F] leading-snug line-clamp-2 group-hover:text-[#C85A32] transition-colors">
                            <a href="{{ route('posts.show', $news->slug) }}">{{ $news->title }}</a>
                        </h3>
                        <p class="text-xs text-[#5C6F66] mt-1">
                            {{ $news->reviewer_name }} &bull; {{ $news->reading_minutes }} min read
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ===================================================================== --}}
{{-- SECTION 4: VIBRANT MID-PAGE CAMPAIGN BANNER (TERRACOTTA & AMBER)      --}}
{{-- ===================================================================== --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div data-reveal class="relative rounded-3xl overflow-hidden bg-gradient-to-r from-[#26150F] via-[#7E3319] to-[#C85A32] text-white shadow-warm-banner">
        <img src="{{ asset('images/banners/lab-purity-campaign.jpg') }}"
             alt="2026 Supplement Purity & Lab Verification Report"
             loading="lazy"
             class="absolute inset-0 w-full h-full object-cover opacity-25 mix-blend-luminosity pointer-events-none">

        <div class="relative z-10 p-8 sm:p-11 lg:p-14 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-8 space-y-3.5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full bg-[#FEF6E6] text-[#9A5B0A] font-mono text-xs font-bold">
                        2026 SUPPLEMENT PURITY REPORT
                    </span>
                    <span class="px-3 py-1 rounded-full bg-white/15 text-white text-xs font-mono">
                        SAVE UP TO 25% WITH PARTNER CODES
                    </span>
                </div>

                <h2 class="font-serif text-2xl sm:text-3xl lg:text-4xl font-semibold leading-[1.14] max-w-2xl">
                    Stop Guessing Supplement Potency. Shop Batch-Tested Formulations Only.
                </h2>

                <p class="text-sm sm:text-base text-white/85 max-w-2xl leading-relaxed">
                    Independent analyses show up to 40% of retail supplements misstate active milligram dosages or exceed oxidation thresholds. Explore our COA-audited directory displaying exact price per serving and Purity Scores.
                </p>
            </div>

            <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-3 lg:items-end">
                <a href="{{ route('deals.index') }}"
                   class="px-6 py-3.5 rounded-full bg-[#FEF6E6] hover:bg-white text-[#18221F] text-xs sm:text-sm font-bold transition text-center shadow-sm">
                    Browse Lab-Verified Deals &rarr;
                </a>
                <a href="{{ route('ingredients.index') }}"
                   class="px-6 py-3 rounded-full bg-white/15 hover:bg-white/25 border border-white/25 text-white text-xs sm:text-sm font-semibold transition text-center">
                    Compare Ingredient Dosages
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ===================================================================== --}}
{{-- SECTION 5: SWIPABLE LAB-VERIFIED PRODUCT SLIDER / SHOWCASE            --}}
{{-- ===================================================================== --}}
<section class="bg-[#FBF6EE] border-y border-[#ECE0CC] py-16 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8" data-reveal>
            <div class="max-w-2xl">
                <span class="font-mono text-xs font-bold uppercase tracking-wider text-[#C85A32] block mb-1.5">
                    NSF Sport &bull; USP &bull; Heavy-Metal Tested
                </span>
                <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-[#18221F] tracking-tight leading-[1.14]">
                    Lab-Verified Wellness Slider &amp; Reader Offers
                </h2>
            </div>

            <div class="flex items-center gap-3">
                <div class="flex flex-wrap items-center gap-1.5" role="tablist" aria-label="Filter Verified Wellness Deals">
                    <button type="button" onclick="filterHomeDeals('all', this)" class="home-deal-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#C85A32] text-white cursor-pointer">All Picks</button>
                    <button type="button" onclick="filterHomeDeals('wearables-labs', this)" class="home-deal-tab px-3.5 py-1.5 rounded-full text-xs font-medium bg-white text-[#24302C] border border-[#E4D5BE] hover:border-[#C85A32] cursor-pointer">Wearables &amp; Tech</button>
                    <button type="button" onclick="filterHomeDeals('longevity', this)" class="home-deal-tab px-3.5 py-1.5 rounded-full text-xs font-medium bg-white text-[#24302C] border border-[#E4D5BE] hover:border-[#C85A32] cursor-pointer">Longevity</button>
                    <button type="button" onclick="filterHomeDeals('sleep-recovery', this)" class="home-deal-tab px-3.5 py-1.5 rounded-full text-xs font-medium bg-white text-[#24302C] border border-[#E4D5BE] hover:border-[#C85A32] cursor-pointer">Sleep</button>
                    <button type="button" onclick="filterHomeDeals('gut-health', this)" class="home-deal-tab px-3.5 py-1.5 rounded-full text-xs font-medium bg-white text-[#24302C] border border-[#E4D5BE] hover:border-[#C85A32] cursor-pointer">Gut</button>
                </div>

                <div class="hidden sm:flex items-center gap-1.5 pl-2 border-l border-[#E4D5BE]">
                    <button type="button" onclick="scrollDealsTrack(-1)" aria-label="Slide products left"
                            class="w-9 h-9 rounded-full bg-white hover:bg-[#18221F] text-[#18221F] hover:text-white border border-[#E4D5BE] flex items-center justify-center transition cursor-pointer">
                        &lsaquo;
                    </button>
                    <button type="button" onclick="scrollDealsTrack(1)" aria-label="Slide products right"
                            class="w-9 h-9 rounded-full bg-white hover:bg-[#18221F] text-[#18221F] hover:text-white border border-[#E4D5BE] flex items-center justify-center transition cursor-pointer">
                        &rsaquo;
                    </button>
                </div>
            </div>
        </div>

        <div id="homeDealsTrack" class="flex gap-6 overflow-x-auto snap-x snap-mandatory no-scrollbar pb-4">
            @foreach($featuredDeals as $deal)
                <div class="w-[86vw] sm:w-[360px] lg:w-[380px] shrink-0 snap-start" data-deal-slide="{{ $deal->product_category ?? 'all' }}">
                    @include('deals._card', ['deal' => $deal])
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===================================================================== --}}
{{-- SECTION 6: MULTI-TONE INTERACTIVE HEALTH CALCULATORS BENTO (4 TILES)  --}}
{{-- ===================================================================== --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
    <div class="max-w-2xl mb-10" data-reveal>
        <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-[#18221F] tracking-tight leading-[1.14]">
            Interactive Biomarker &amp; Protocol Calculators
        </h2>
        <p class="text-sm sm:text-base text-[#5C6F66] mt-2 leading-relaxed">
            Personalize clinical equations in seconds—computed locally in your browser with Imperial &amp; Metric toggles.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
        {{-- Cell 1: Deep Twilight-to-Emerald Routine Builder --}}
        <div data-reveal class="md:col-span-7 md:row-span-2 card-lift bg-gradient-to-br from-[#182742] via-[#132E35] to-[#0E2A1F] text-white rounded-3xl p-7 sm:p-9 flex flex-col justify-between shadow-botanical">
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-[#F59E0B] text-[#18221F] text-xs font-mono font-bold mb-4">
                    3-STEP PERSONALIZED STACK BUILDER
                </span>
                <h3 class="font-serif text-2xl sm:text-3xl font-semibold leading-[1.16] max-w-xl">
                    Daily Wellness Routine &amp; Supplement Stack Builder
                </h3>
                <p class="text-sm text-white/80 mt-3 max-w-lg leading-relaxed">
                    Select up to two wellness goals, dietary constraints, and medication sensitivities to generate a Morning, Midday, and Evening schedule with duplicate-dose protection.
                </p>

                <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="rounded-2xl bg-white/10 border border-white/15 p-4">
                        <span class="font-mono text-[11px] text-[#FCD34D] block">07:00 AM &bull; MORNING</span>
                        <p class="text-xs font-semibold text-white mt-1">10-Min Sunlight + Electrolytes + D3/K2</p>
                    </div>
                    <div class="rounded-2xl bg-white/10 border border-white/15 p-4">
                        <span class="font-mono text-[11px] text-[#67E8F9] block">01:00 PM &bull; MIDDAY</span>
                        <p class="text-xs font-semibold text-white mt-1">Post-Meal Walk + Omega-3 rTG + Creatine</p>
                    </div>
                    <div class="rounded-2xl bg-white/10 border border-white/15 p-4">
                        <span class="font-mono text-[11px] text-[#C4B5FD] block">09:30 PM &bull; EVENING</span>
                        <p class="text-xs font-semibold text-white mt-1">Dim &lt;30 Lux + 300 mg Mg Bisglycinate</p>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-white/15 flex flex-wrap items-center justify-between gap-4">
                <span class="text-xs text-white/75">Built-in Anticoagulant, Thyroid &amp; Mineral Overlap Checker</span>
                <a href="{{ route('routine.index') }}"
                   class="px-5 py-2.5 rounded-full bg-white text-[#18221F] hover:bg-[#FEF6E6] text-xs font-bold transition">
                    Launch Routine Builder &rarr;
                </a>
            </div>
        </div>

        {{-- Cell 2: Twilight Indigo Sleep Cycle Planner --}}
        <a href="{{ route('tools.show', 'sleep-cycle-planner') }}" data-reveal data-reveal-delay="80"
           class="md:col-span-5 card-lift bg-[#EEF2FA] border border-[#D5E0F2] rounded-3xl p-6 sm:p-7 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between gap-2 mb-2">
                    <span class="font-mono text-xs font-bold text-[#28406E]">90-MIN ULTRADIAN CYCLES</span>
                    <span class="text-sm font-bold text-[#28406E] group-hover:translate-x-1 transition-transform">&rarr;</span>
                </div>
                <h3 class="font-serif text-xl sm:text-2xl font-semibold text-[#182742]">
                    Circadian Sleep &amp; Caffeine Cutoff Planner
                </h3>
                <p class="text-xs sm:text-sm text-[#42526E] mt-2 leading-relaxed">
                    Align bedtime with 5 or 6 complete sleep cycles and find your adenosine-safe final coffee cutoff.
                </p>
            </div>
            <div class="mt-5 pt-3 border-t border-[#D5E0F2] flex items-center justify-between font-mono text-xs text-[#182742]">
                <span>Wake 06:30 &rarr; Bed 22:45</span>
                <span class="font-bold text-[#28406E]">Cutoff 13:45</span>
            </div>
        </a>

        {{-- Cell 3: Sunlit Amber Hydration & Sweat Calculator --}}
        <a href="{{ route('tools.show', 'hydration-electrolyte-calculator') }}" data-reveal data-reveal-delay="140"
           class="md:col-span-3 card-lift bg-[#FEF6E6] border border-[#F3DFB6] rounded-3xl p-6 flex flex-col justify-between group">
            <div>
                <span class="font-mono text-[11px] font-bold text-[#9A5B0A]">SWEAT SODIUM MODEL</span>
                <h3 class="font-serif text-xl font-semibold text-[#18221F] mt-1.5">
                    Hydration &amp; Electrolytes
                </h3>
                <p class="text-xs text-[#6B5635] mt-2 leading-relaxed">
                    Water, sodium, potassium &amp; magnesium scaled to Zone-2 heat and sauna sweat rates.
                </p>
            </div>
            <span class="mt-4 text-xs font-bold text-[#9A5B0A] group-hover:translate-x-1 transition-transform inline-block">Calculate Needs &rarr;</span>
        </a>

        {{-- Cell 4: Ruby Cardiometabolic WHtR Analyzer --}}
        <a href="{{ route('tools.show', 'cardiometabolic-ratio-calculator') }}" data-reveal data-reveal-delay="200"
           class="md:col-span-2 card-lift bg-[#FCEEF1] border border-[#F2CFD7] rounded-3xl p-6 flex flex-col justify-between group">
            <div>
                <span class="font-mono text-[11px] font-bold text-[#A32940]">&lt; 0.50 TARGET</span>
                <h3 class="font-serif text-lg font-semibold text-[#18221F] mt-1.5 leading-snug">
                    Waist-to-Height &amp; BMI Analyzer
                </h3>
            </div>
            <span class="mt-4 text-xs font-bold text-[#A32940] group-hover:translate-x-1 transition-transform inline-block">Check Ratio &rarr;</span>
        </a>
    </div>
</section>

{{-- ===================================================================== --}}
{{-- SECTION 7: CLINICAL INGREDIENT MATRIX + LATEST ARCHIVE + DIGEST       --}}
{{-- ===================================================================== --}}
@if($featuredIngredients->count() > 0)
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-7" data-reveal>
        <div>
            <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-[#18221F] tracking-tight leading-[1.14]">
                Clinical Ingredient &amp; Dosage Matrix
            </h2>
            <p class="text-sm text-[#5C6F66] mt-1">Evidence-graded compounds benchmarked by replicated human randomized trials.</p>
        </div>
        <a href="{{ route('ingredients.index') }}" class="text-xs sm:text-sm font-bold text-[#0F6A7B] hover:underline">
            Explore Full Matrix &rarr;
        </a>
    </div>

    <div data-reveal class="bg-white rounded-3xl border border-[#E6E4DD] shadow-botanical overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#FBF6EE] border-b border-[#ECE0CC] text-[11px] font-mono uppercase text-[#18221F]">
                        <th class="py-4 px-6 font-semibold">Compound &amp; Studied Form</th>
                        <th class="py-4 px-4 font-semibold">Class</th>
                        <th class="py-4 px-4 font-semibold">Evidence</th>
                        <th class="py-4 px-4 font-semibold">Human Trials</th>
                        <th class="py-4 px-4 font-semibold">Clinical Daily Dosage</th>
                        <th class="py-4 px-6 text-right font-semibold">Monograph</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F2EFE9] text-sm">
                    @foreach($featuredIngredients as $ingredient)
                        <tr class="hover:bg-[#F9F8F5] transition-colors">
                            <td class="py-4 px-6">
                                <a href="{{ route('ingredients.show', $ingredient->slug) }}" class="font-bold text-[#18221F] hover:text-[#C85A32] block">
                                    {{ $ingredient->name }}
                                </a>
                                @if($ingredient->scientific_name)
                                    <span class="text-xs text-[#5C6F66]">{{ $ingredient->scientific_name }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-xs font-medium text-[#5C6F66] whitespace-nowrap">{{ $ingredient->category }}</td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-mono font-semibold {{ $ingredient->evidence_grade === 'A' ? 'bg-[#182742] text-white' : 'bg-[#FEF6E6] text-[#9A5B0A]' }}">
                                    Grade {{ $ingredient->evidence_grade }}
                                </span>
                            </td>
                            <td class="py-4 px-4 font-mono text-xs font-bold text-[#C85A32] whitespace-nowrap">
                                {{ number_format($ingredient->human_studies_count) }} RCTs
                            </td>
                            <td class="py-4 px-4 font-mono text-xs text-[#24302C]">{{ $ingredient->clinical_dosage }}</td>
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <a href="{{ route('ingredients.show', $ingredient->slug) }}" class="text-xs font-bold text-[#0F6A7B] hover:text-[#C85A32]">
                                    Examine &rarr;
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endif

{{-- Latest Multi-Category Articles Grid + Newsletter Banner --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
    <div class="mb-8" data-reveal>
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-[#18221F] tracking-tight leading-[1.14]">
                Latest Protocols, Reviews &amp; Investigations
            </h2>
            <a href="{{ route('posts.index') }}" class="text-xs sm:text-sm font-bold text-[#C85A32] hover:underline">
                Browse All 20+ Articles &rarr;
            </a>
        </div>

        <div class="flex flex-wrap items-center gap-2 mt-5">
            <a href="{{ route('posts.index') }}"
               class="px-4 py-1.5 rounded-full text-xs font-semibold bg-[#18221F] text-white">
                All Health Topics ({{ $categories->sum('posts_count') }})
            </a>
            @foreach($categories as $category)
                <a href="{{ route('categories.show', $category->slug) }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition hover:scale-[1.02] {{ $category->theme['pill'] }}">
                    {{ $category->name }} ({{ $category->posts_count }})
                </a>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($latestPosts as $post)
            @include('posts._card', ['post' => $post])
        @endforeach
    </div>
</section>

@push('scripts')
<script>
// 1. 5-Slide Hero Editorial Slideshow Engine
let currentHeroSlide = 0;
let heroSlidePaused = false;
let heroProgressPct = 0;
const HERO_INTERVAL_MS = 6000;
const HERO_TICK_MS = 60;

function goToHeroSlide(index) {
    const slides = document.querySelectorAll('[data-hero-slide]');
    const tabs = document.querySelectorAll('[data-hero-tab]');
    if (!slides.length) return;

    currentHeroSlide = ((index % slides.length) + slides.length) % slides.length;
    heroProgressPct = 0;

    slides.forEach((slide, idx) => {
        if (idx === currentHeroSlide) {
            slide.classList.remove('opacity-0', 'z-0', 'pointer-events-none');
            slide.classList.add('hero-slide-active', 'opacity-100', 'z-10');
        } else {
            slide.classList.remove('hero-slide-active', 'opacity-100', 'z-10');
            slide.classList.add('opacity-0', 'z-0', 'pointer-events-none');
        }
    });

    tabs.forEach((tab, idx) => {
        const label = tab.querySelector('span:first-child');
        if (idx === currentHeroSlide) {
            tab.className = 'hero-tab text-left p-3 rounded-2xl border transition cursor-pointer bg-white border-[#C85A32] shadow-botanical';
            if (label) label.className = 'font-mono text-[10px] font-bold uppercase block text-[#C85A32]';
        } else {
            tab.className = 'hero-tab text-left p-3 rounded-2xl border transition cursor-pointer bg-white/60 border-[#E6E4DD] hover:bg-white';
            if (label) label.className = 'font-mono text-[10px] font-bold uppercase block text-[#5C6F66]';
        }
    });

    const bar = document.getElementById('heroSlideProgress');
    if (bar) bar.style.width = '0%';
}

function stepHeroSlide(delta) {
    goToHeroSlide(currentHeroSlide + delta);
}

function pauseHeroSlider(state) {
    heroSlidePaused = state;
}

setInterval(() => {
    if (heroSlidePaused) return;
    const slides = document.querySelectorAll('[data-hero-slide]');
    if (slides.length <= 1) return;

    heroProgressPct += (HERO_TICK_MS / HERO_INTERVAL_MS) * 100;
    const bar = document.getElementById('heroSlideProgress');
    if (bar) bar.style.width = Math.min(100, heroProgressPct) + '%';

    if (heroProgressPct >= 100) {
        stepHeroSlide(1);
    }
}, HERO_TICK_MS);

// 2. Quick Daily Protein & Hydration Estimator
let heroCalcUnit = 'lbs';

function setHeroCalcUnit(unit) {
    if (heroCalcUnit === unit) return;
    const slider = document.getElementById('heroWeightSlider');
    const lbsBtn = document.getElementById('heroUnitLbs');
    const kgBtn = document.getElementById('heroUnitKg');
    const currentVal = parseFloat(slider.value);

    if (unit === 'kg') {
        slider.min = 43;
        slider.max = 130;
        slider.value = Math.round(currentVal * 0.453592);
        kgBtn.className = 'px-2.5 py-0.5 rounded-full bg-[#C85A32] text-white font-semibold cursor-pointer';
        lbsBtn.className = 'px-2.5 py-0.5 rounded-full text-[#5C6F66] cursor-pointer';
    } else {
        slider.min = 95;
        slider.max = 280;
        slider.value = Math.round(currentVal / 0.453592);
        lbsBtn.className = 'px-2.5 py-0.5 rounded-full bg-[#C85A32] text-white font-semibold cursor-pointer';
        kgBtn.className = 'px-2.5 py-0.5 rounded-full text-[#5C6F66] cursor-pointer';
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
    const lowProtein = Math.round(weightKg * 1.6);
    const highProtein = Math.round(weightKg * 2.0);
    const litersWater = (weightKg * 0.035).toFixed(1);

    document.getElementById('heroProteinResult').textContent = lowProtein + '–' + highProtein + ' g/day';
    document.getElementById('heroWaterResult').textContent = litersWater + ' L / day';
}

// 3. Swipable Lab-Verified Deals Carousel & Filter
function scrollDealsTrack(direction) {
    const track = document.getElementById('homeDealsTrack');
    if (!track) return;
    track.scrollBy({ left: direction * 400, behavior: 'smooth' });
}

function filterHomeDeals(category, btn) {
    document.querySelectorAll('.home-deal-tab').forEach(function (tab) {
        tab.className = 'home-deal-tab px-3.5 py-1.5 rounded-full text-xs font-medium bg-white text-[#24302C] border border-[#E4D5BE] hover:border-[#C85A32] cursor-pointer';
    });
    btn.className = 'home-deal-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#C85A32] text-white cursor-pointer';

    document.querySelectorAll('#homeDealsTrack [data-deal-slide]').forEach(function (slide) {
        const cardCat = slide.getAttribute('data-deal-slide');
        if (category === 'all' || cardCat === category) {
            slide.classList.remove('hidden');
        } else {
            slide.classList.add('hidden');
        }
    });
}
</script>
@endpush
@endsection
