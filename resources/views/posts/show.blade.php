@extends('layouts.app')

@section('title', $post->title)
@section('meta_description', $post->excerpt ?? Str::limit(strip_tags($post->content), 160))
@section('og_type', 'article')

@push('schema')
@php
    $schemaData = [
        '@context' => 'https://schema.org',
        '@type' => 'MedicalWebPage',
        'headline' => $post->title,
        'description' => $post->excerpt ?? Str::limit(strip_tags($post->content), 160),
        'datePublished' => ($post->published_at ?? $post->created_at)?->toIso8601String(),
        'dateModified' => ($post->updated_at ?? $post->created_at)?->toIso8601String(),
        'lastReviewed' => ($post->last_medically_reviewed_at ?? $post->updated_at)?->toDateString(),
        'author' => [
            '@type' => 'Person',
            'name' => $post->author->name ?? 'Halewell Editorial Team',
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'Halewell Health',
            'url' => url('/'),
        ],
    ];
    if ($post->reviewer_name) {
        $schemaData['reviewedBy'] = [
            '@type' => 'Person',
            'name' => $post->reviewer_name,
            'jobTitle' => $post->reviewer_credentials,
        ];
    }
@endphp
<script type="application/ld+json">{!! json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

    {{-- Top Clinical Trust Header --}}
    <header class="mb-8 sm:mb-10 max-w-4xl">
        <nav aria-label="Breadcrumb" class="flex items-center flex-wrap gap-2 text-xs sm:text-sm text-[#5B7472] mb-5">
            <a href="{{ route('home') }}" class="hover:text-[#0C2B2E] transition-colors">Home</a>
            <span class="text-[#DCE8E6]">/</span>
            @if($post->category)
                <a href="{{ route('categories.show', $post->category->slug) }}" class="hover:text-[#0C2B2E] transition-colors">
                    {{ $post->category->name }}
                </a>
                <span class="text-[#DCE8E6]">/</span>
            @endif
            <span class="text-[#0C2B2E] font-medium truncate max-w-xs sm:max-w-md">{{ $post->title }}</span>
        </nav>

        {{-- Category, Post Type & Evidence Grade Pills --}}
        <div class="flex flex-wrap items-center gap-2.5 mb-4">
            @if($post->category)
                <a href="{{ route('categories.show', $post->category->slug) }}"
                   class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border transition {{ $post->category->theme['pill'] }}">
                    {{ $post->category->name }}
                </a>
            @endif

            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white text-[#203B3D] border border-[#E3ECEA]">
                {{ $post->type_label }}
            </span>

            @if($post->evidence_grade)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-mono font-semibold bg-[#123A52] text-white">
                    <span>Evidence Grade {{ $post->evidence_grade }}</span>
                </span>
            @endif

            <span class="text-xs font-mono text-[#5B7472]">
                {{ $post->reading_minutes }} min read
            </span>
        </div>

        {{-- Editorial H1 --}}
        <h1 class="font-serif text-3xl sm:text-4xl lg:text-[2.75rem] font-semibold text-[#0C2B2E] tracking-tight leading-[1.12] mb-5">
            {{ $post->title }}
        </h1>

        @if($post->excerpt)
            <p class="text-base sm:text-lg text-[#5B7472] leading-relaxed mb-6">
                {{ $post->excerpt }}
            </p>
        @endif

        {{-- Dual Author + Medical Reviewer Byline Bar --}}
        <div class="bg-white border border-[#DCE8E6] rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-4 sm:gap-6">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-full bg-[#EDF7F4] border border-[#DCE8E6] text-[#0C2B2E] flex items-center justify-center text-xs font-bold uppercase">
                        {{ substr($post->author->name ?? 'V', 0, 1) }}
                    </div>
                    <div>
                        <span class="text-[11px] text-[#5B7472] block">Written by</span>
                        <span class="text-xs sm:text-sm font-semibold text-[#0C2B2E]">{{ $post->author->name ?? 'Halewell Research Desk' }}</span>
                    </div>
                </div>

                @if($post->reviewer_name)
                    <div class="hidden sm:block w-px h-8 bg-[#DCE8E6]"></div>
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-full bg-[#0C2B2E] text-white flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>
                        </div>
                        <div>
                            <span class="text-[11px] text-[#0A6E63] font-semibold block">Medically Reviewed by</span>
                            <a href="{{ route('pages.show', 'medical-review-board') }}" class="text-xs sm:text-sm font-semibold text-[#0C2B2E] hover:text-[#0A6E63] transition-colors">
                                {{ $post->reviewer_name }}
                            </a>
                            @if($post->reviewer_credentials)
                                <span class="block text-[11px] text-[#5B7472]">{{ $post->reviewer_credentials }}</span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <div class="text-xs text-[#5B7472] sm:text-right border-t sm:border-t-0 pt-3 sm:pt-0 border-[#EDF7F4]">
                <div>Updated {{ ($post->last_medically_reviewed_at ?? $post->published_at ?? $post->created_at)->format('M d, Y') }}</div>
                <div class="font-mono text-[11px] mt-0.5">{{ number_format($post->views_count) }} reads</div>
            </div>
        </div>
    </header>

    {{-- 2-Column Clinical Article & Sticky Sidebar Layout --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start mb-16">

        {{-- Left Main Article Column (8 cols) --}}
        <div class="lg:col-span-8 min-w-0">
            @if($post->featured_image_url)
                <div class="mb-8 p-2 bg-white rounded-3xl border border-[#DCE8E6] shadow-botanical">
                    <img src="{{ $post->featured_image_url }}"
                         alt="{{ $post->title }}"
                         class="w-full max-h-[460px] aspect-[16/9] object-cover rounded-2xl">
                </div>
            @endif

            @if(!empty($post->promo_card) && is_array($post->promo_card))
                <div class="mb-8 rounded-2xl border border-[#C9E8E1] bg-gradient-to-r from-[#123A52] via-[#1C2E4A] to-[#0C2B2E] text-white p-4 sm:p-5 shadow-botanical flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="px-2.5 py-0.5 rounded-full bg-[#D9465A] text-white font-mono text-[10.5px] font-bold uppercase tracking-wider">
                                {{ $post->promo_card['badge'] ?? 'ACTIVE PARTNER OFFER' }}
                            </span>
                            @if(!empty($post->promo_card['perks']))
                                <span class="text-[11px] font-mono text-[#7FE0CF]">{{ $post->promo_card['perks'] }}</span>
                            @endif
                        </div>
                        <p class="font-serif text-base sm:text-lg font-semibold text-white leading-snug">
                            {{ $post->promo_card['headline'] ?? 'Limited-Time Partner Savings' }}
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                        <button type="button"
                                onclick="openPostPromoModal()"
                                class="px-4 py-2 rounded-full bg-white/15 hover:bg-white/25 border border-white/25 text-white text-xs font-semibold transition cursor-pointer">
                            Open Offer Card
                        </button>
                        <a href="{{ $post->promo_card['cta_url'] ?? '#' }}"
                           target="_blank"
                           rel="noopener noreferrer nofollow"
                           class="px-4 py-2 rounded-full bg-[#0F8B7D] hover:bg-[#0A6E63] text-white text-xs font-bold transition shadow-xs">
                            {{ $post->promo_card['cta_short_label'] ?? 'Claim Offer' }} &rarr;
                        </a>
                    </div>
                </div>
            @endif

            {{-- Key Clinical Takeaways Summary Card --}}
            @if(!empty($post->key_takeaways) && is_array($post->key_takeaways))
                <section aria-label="Key Clinical Takeaways" class="bg-[#EDF7F4] border border-[#DCE8E6] border-l-4 border-l-[#0A6E63] rounded-2xl p-6 sm:p-7 mb-8">
                    <div class="flex items-center justify-between gap-2 mb-3.5">
                        <h2 class="font-serif text-xl font-semibold text-[#0C2B2E]">Key Clinical Takeaways</h2>
                        @if($post->evidence_grade)
                            <span class="font-mono text-[11px] font-semibold text-[#0A6E63] bg-white px-2.5 py-1 rounded-full border border-[#DCE8E6]">
                                Grade {{ $post->evidence_grade }} RCT Evidence
                            </span>
                        @endif
                    </div>
                    <ul class="space-y-2.5 text-sm sm:text-[15px] text-[#2A4446] leading-relaxed">
                        @foreach($post->key_takeaways as $takeaway)
                            <li class="flex items-start gap-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#0A6E63] mt-2.5 shrink-0"></span>
                                <span>{{ $takeaway }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            {{-- Commercial & Medical Transparency Notice --}}
            <div class="bg-white border border-[#DCE8E6] rounded-xl px-4 py-3 text-xs text-[#5B7472] mb-8 leading-relaxed">
                <strong class="text-[#0C2B2E] font-semibold">Clinical &amp; Commercial Transparency:</strong>
                Educational synthesis only; not personal medical advice. Partner links support our independent COA lab audits at zero additional cost to you. See our
                <a href="{{ route('pages.show', 'medical-disclaimer') }}" class="text-[#0A6E63] underline font-medium">Medical Disclaimer</a> and
                <a href="{{ route('pages.show', 'affiliate-disclosure') }}" class="text-[#0A6E63] underline font-medium">FTC Disclosure</a>.
            </div>

            {{-- Auto-Generated Table of Contents --}}
            <div id="article-toc-box" class="bg-white border border-[#DCE8E6] rounded-2xl p-5 sm:p-6 mb-8 hidden">
                <div class="flex items-center justify-between pb-3 mb-3 border-b border-[#EDF7F4]">
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#0C2B2E]">In This Protocol</span>
                    <span class="text-[11px] font-mono text-[#5B7472]">Section Jump</span>
                </div>
                <ol id="article-toc-list" class="space-y-2 text-sm text-[#2A4446]"></ol>
            </div>

            {{-- Long-Form Clinical Prose --}}
            <article class="bg-white rounded-2xl border border-[#DCE8E6] p-6 sm:p-10 shadow-botanical mb-8">
                <div id="article-prose-body" class="prose prose-lg max-w-none text-[#2A4446] text-[17.5px] leading-[1.78] font-sans prose-headings:font-serif prose-headings:font-semibold prose-headings:text-[#0C2B2E] prose-headings:tracking-tight prose-headings:leading-[1.2] prose-headings:scroll-mt-28 prose-a:text-[#0A6E63] prose-a:font-medium hover:prose-a:text-[#0C2B2E] prose-strong:text-[#0C2B2E] prose-img:rounded-2xl prose-img:border prose-img:border-[#DCE8E6] prose-blockquote:border-l-4 prose-blockquote:border-[#0A6E63] prose-blockquote:bg-[#EDF7F4]/60 prose-blockquote:rounded-r-xl prose-blockquote:py-3 prose-blockquote:px-6">
                    {!! $post->content !!}
                </div>

                @if($post->tags->count() > 0)
                    <div class="flex flex-wrap items-center gap-2 pt-8 mt-8 border-t border-[#EDF7F4]">
                        <span class="text-xs font-semibold text-[#5B7472] mr-1">Clinical Topics:</span>
                        @foreach($post->tags as $tag)
                            <a href="{{ route('tags.show', $tag->slug) }}"
                               class="px-3 py-1 bg-[#F6FAF9] hover:bg-[#EDF7F4] text-[#0C2B2E] rounded-full text-xs font-medium transition border border-[#DCE8E6]">
                                {{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </article>

            {{-- Collapsible Peer-Reviewed Sources & Clinical References (PubMed PMID) --}}
            @if(!empty($post->clinical_references) && is_array($post->clinical_references))
                <details open class="bg-white rounded-2xl border border-[#DCE8E6] p-6 sm:p-8 shadow-botanical mb-8 group">
                    <summary class="flex items-center justify-between cursor-pointer list-none select-none">
                        <div>
                            <h2 class="font-serif text-xl font-semibold text-[#0C2B2E]">
                                Peer-Reviewed Sources &amp; Clinical References ({{ count($post->clinical_references) }})
                            </h2>
                            <p class="text-xs text-[#5B7472] mt-0.5">Direct National Library of Medicine PubMed (PMID) primary literature citations</p>
                        </div>
                        <span class="w-8 h-8 rounded-full bg-[#EDF7F4] text-[#0C2B2E] flex items-center justify-center transition-transform group-open:rotate-180">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </span>
                    </summary>

                    <ol class="mt-5 pt-5 border-t border-[#EDF7F4] space-y-3.5 text-sm text-[#2A4446] list-decimal list-inside">
                        @foreach($post->clinical_references as $ref)
                            <li class="leading-relaxed">
                                <span class="font-medium text-[#0C2B2E]">{{ $ref['title'] ?? 'Clinical Study' }}</span>.
                                @if(!empty($ref['journal']))
                                    <em class="text-[#5B7472]">{{ $ref['journal'] }}</em>{{ !empty($ref['year']) ? ' ('.$ref['year'].').' : '.' }}
                                @endif
                                @if(!empty($ref['pmid']))
                                    <a href="{{ $ref['url'] ?? 'https://pubmed.ncbi.nlm.nih.gov/'.$ref['pmid'].'/' }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1 ml-1 px-2 py-0.5 rounded bg-[#EDF7F4] hover:bg-[#DCE8E6] text-[#0A6E63] font-mono text-xs font-semibold transition">
                                        PMID: {{ $ref['pmid'] }} &nearr;
                                    </a>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </details>
            @endif
        </div>

        {{-- Right Sticky Clinical Utility & Product Sidebar (4 cols) --}}
        <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">

            {{-- Widget 0: Partner Promo Banner Spotlight (when promo_card is present) --}}
            @if(!empty($post->promo_card) && is_array($post->promo_card))
                <div class="rounded-2xl overflow-hidden bg-[#0A2326] border border-[#24364E] text-white shadow-botanical-lg">
                    @if(!empty($post->promo_card['banner_image']))
                        <div class="relative h-36 overflow-hidden">
                            <img src="{{ $post->promo_card['banner_image'] }}"
                                 alt="{{ $post->promo_card['headline'] ?? 'Partner Promotion' }}"
                                 class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0A2326] via-[#0A2326]/35 to-transparent"></div>
                            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full bg-[#D9465A] text-white font-mono text-[10.5px] font-bold uppercase">
                                {{ $post->promo_card['badge'] ?? 'HOLIDAY SALE' }}
                            </span>
                        </div>
                    @endif
                    <div class="p-5 space-y-3">
                        <h3 class="font-serif text-lg font-semibold text-white leading-snug">
                            {{ $post->promo_card['headline'] ?? 'Featured Partner Offer' }}
                        </h3>
                        @if(!empty($post->promo_card['perks']))
                            <p class="text-[11.5px] font-mono text-[#7FE0CF]">
                                {{ $post->promo_card['perks'] }}
                            </p>
                        @endif
                        <div class="flex flex-col gap-2 pt-1">
                            <a href="{{ $post->promo_card['cta_url'] ?? '#' }}"
                               target="_blank"
                               rel="noopener noreferrer nofollow"
                               class="w-full px-4 py-2.5 rounded-full bg-gradient-to-r from-[#1F6FA8] to-[#0F8B7D] hover:brightness-110 text-white text-xs font-bold text-center transition shadow-xs">
                                {{ $post->promo_card['cta_label'] ?? 'Claim Partner Discount' }} &rarr;
                            </a>
                            <button type="button"
                                    onclick="openPostPromoModal()"
                                    class="w-full px-4 py-2 rounded-full bg-white/10 hover:bg-white/20 text-white text-xs font-medium transition cursor-pointer">
                                View All Hot Deals Card
                            </button>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Widget 1: Interactive Calculator Companion --}}
            <div class="bg-gradient-to-br from-[#123A52] via-[#1C3152] to-[#0C2B2E] text-white rounded-2xl p-6 shadow-botanical">
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#5CC9B6]/20 text-[#7FE0CF] font-mono text-[10.5px] font-semibold mb-2">
                    INTERACTIVE TOOLS
                </span>
                <h3 class="font-serif text-xl font-semibold text-white leading-snug">
                    Personalize Your Daily Clinical Targets
                </h3>
                <p class="text-xs text-white/80 mt-2 leading-relaxed">
                    Compute optimal longevity protein intake, 90-minute circadian sleep cycles, or sweat electrolyte needs in 30 seconds.
                </p>
                <div class="mt-4 grid grid-cols-1 gap-2">
                    <a href="{{ route('tools.show', 'protein-macro-calculator') }}" class="px-3.5 py-2.5 rounded-xl bg-white/10 hover:bg-white/15 text-xs font-medium flex items-center justify-between transition">
                        <span>Longevity Protein &amp; TDEE Calculator</span>
                        <span class="font-mono text-[#7FE0CF]">&rarr;</span>
                    </a>
                    <a href="{{ route('tools.show', 'sleep-cycle-planner') }}" class="px-3.5 py-2.5 rounded-xl bg-white/10 hover:bg-white/15 text-xs font-medium flex items-center justify-between transition">
                        <span>Sleep Cycle &amp; Caffeine Cutoff Planner</span>
                        <span class="font-mono text-[#7FE0CF]">&rarr;</span>
                    </a>
                    <a href="{{ route('routine.index') }}" class="mt-1 px-4 py-2.5 rounded-full bg-[#0F8B7D] hover:bg-[#0A6E63] text-white text-xs font-semibold text-center transition">
                        Open Daily Routine Builder
                    </a>
                </div>
            </div>

            {{-- Widget 2: Lab-Verified Product Spotlights --}}
            @if(isset($sidebarDeals) && $sidebarDeals->count() > 0)
                <div class="bg-white rounded-2xl border border-[#DCE8E6] p-5 sm:p-6 shadow-botanical">
                    <div class="flex items-center justify-between pb-3.5 mb-4 border-b border-[#EDF7F4]">
                        <div>
                            <h3 class="font-serif text-lg font-semibold text-[#0C2B2E]">Lab-Verified Picks</h3>
                            <p class="text-[11px] text-[#5B7472]">Third-party COA &amp; Purity Score audited</p>
                        </div>
                        <a href="{{ route('deals.index') }}" class="text-xs font-semibold text-[#0A6E63] hover:underline">
                            All Picks
                        </a>
                    </div>

                    <div class="space-y-4">
                        @foreach($sidebarDeals as $deal)
                            <div class="p-3.5 rounded-xl border border-[#DCE8E6] bg-[#F6FAF9] hover:bg-white transition">
                                <div class="flex items-start justify-between gap-3 mb-2">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        @if($deal->image_url)
                                            <img src="{{ $deal->image_url }}" alt="{{ $deal->title }}" class="w-11 h-11 rounded-lg object-cover border border-[#DCE8E6] shrink-0">
                                        @endif
                                        <div class="min-w-0">
                                            <span class="text-[11px] font-semibold text-[#0A6E63] block">{{ $deal->brand_name ?? 'Verified Partner' }}</span>
                                            <h4 class="text-xs font-bold text-[#0C2B2E] leading-snug line-clamp-2">
                                                <a href="{{ route('deals.go', $deal) }}" target="_blank" rel="noopener noreferrer nofollow" class="hover:text-[#0A6E63]">
                                                    {{ $deal->title }}
                                                </a>
                                            </h4>
                                        </div>
                                    </div>
                                    <span class="bg-[#0F8B7D] text-white text-[10px] font-semibold px-2 py-0.5 rounded shrink-0">
                                        {{ $deal->badge_text ?: 'Offer' }}
                                    </span>
                                </div>

                                @if($deal->price_per_serving || $deal->purity_score)
                                    <div class="flex items-center justify-between text-[11px] font-mono text-[#5B7472] mb-2.5">
                                        <span>{{ $deal->price_per_serving ?? $deal->certification_badge }}</span>
                                        @if($deal->purity_score)
                                            <span class="text-[#0C2B2E] font-semibold">Purity {{ $deal->purity_score }}/10</span>
                                        @endif
                                    </div>
                                @endif

                                <div class="flex items-center justify-between gap-2">
                                    <a href="{{ route('deals.go', $deal) }}" target="_blank" rel="noopener noreferrer nofollow"
                                       class="px-3 py-1.5 bg-[#0C2B2E] hover:bg-[#0A6E63] text-white rounded-full text-[11px] font-semibold transition">
                                        {{ $deal->button_text ?: 'Claim Offer' }}
                                    </a>
                                    @if($deal->coupon_code)
                                        <span class="text-[11px] font-mono font-semibold text-[#0C2B2E] bg-white border border-dashed border-[#5B7472]/50 px-2 py-0.5 rounded">
                                            {{ $deal->coupon_code }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Widget 3: Trending Health Guides --}}
            @if(isset($trendingPosts) && $trendingPosts->count() > 0)
                <div class="bg-white rounded-2xl border border-[#DCE8E6] p-5 sm:p-6 shadow-botanical">
                    <h3 class="font-serif text-lg font-semibold text-[#0C2B2E] pb-3 mb-3.5 border-b border-[#EDF7F4]">
                        Most-Read Clinical Guides
                    </h3>
                    <div class="divide-y divide-[#EDF7F4]">
                        @foreach($trendingPosts as $index => $trending)
                            <article class="py-3 first:pt-0 last:pb-0 flex items-start gap-3 group">
                                <span class="text-xs font-mono font-semibold text-[#0A6E63] pt-0.5">
                                    0{{ $index + 1 }}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <h4 class="text-xs sm:text-sm font-semibold text-[#0C2B2E] group-hover:text-[#0A6E63] transition line-clamp-2 leading-snug">
                                        <a href="{{ route('posts.show', $trending->slug) }}">{{ $trending->title }}</a>
                                    </h4>
                                    <span class="text-[11px] text-[#5B7472] mt-1 block">
                                        {{ $trending->category->name ?? 'Longevity' }} &bull; {{ $trending->reading_minutes }} min read
                                    </span>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </aside>
    </div>

    {{-- Related Articles --}}
    @if($relatedPosts->count() > 0)
        <section class="border-t border-[#DCE8E6] pt-12">
            <div class="flex items-center justify-between mb-8">
                <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-[#0C2B2E]">Related Articles</h2>
                <a href="{{ route('posts.index') }}" class="text-xs sm:text-sm font-semibold text-[#0A6E63] hover:underline">
                    Browse Research Archive &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($relatedPosts as $relPost)
                    @include('posts._card', ['post' => $relPost])
                @endforeach
            </div>
        </section>
    @endif
</div>

@if(!empty($post->promo_card) && is_array($post->promo_card))
    @include('posts._promo-modal', ['promo' => $post->promo_card, 'post' => $post])
@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const prose = document.getElementById('article-prose-body');
    const tocBox = document.getElementById('article-toc-box');
    const tocList = document.getElementById('article-toc-list');
    if (!prose || !tocBox || !tocList) return;

    const headings = Array.from(prose.querySelectorAll('h2, h3'));
    if (headings.length < 2) return;

    headings.forEach(function (heading, idx) {
        const text = heading.textContent.trim();
        if (!text) return;
        const id = heading.id || ('section-' + (idx + 1) + '-' + text.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, ''));
        heading.id = id;

        const li = document.createElement('li');
        if (heading.tagName.toLowerCase() === 'h3') {
            li.className = 'pl-4 text-xs';
        }
        const a = document.createElement('a');
        a.href = '#' + id;
        a.className = 'hover:text-[#0A6E63] transition-colors inline-flex items-baseline gap-2';
        a.innerHTML = '<span class="font-mono text-xs text-[#0A6E63]">' + String(idx + 1).padStart(2, '0') + '</span><span>' + text + '</span>';
        li.appendChild(a);
        tocList.appendChild(li);
    });

    if (tocList.children.length >= 2) {
        tocBox.classList.remove('hidden');
    }
});
</script>
@endpush
@endsection
