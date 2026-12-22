@extends('layouts.app')

@section('title', $ingredient->name . ' — Clinical Dosage, Evidence Grade & Safety Monograph')
@section('meta_description', Str::limit($ingredient->summary, 155))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">

    {{-- Breadcrumb --}}
    <nav aria-label="Breadcrumb" class="flex items-center flex-wrap gap-2 text-xs sm:text-sm text-[#5B7472] mb-6">
        <a href="{{ route('home') }}" class="hover:text-[#0C2B2E]">Home</a>
        <span class="text-[#DCE8E6]">/</span>
        <a href="{{ route('ingredients.index') }}" class="hover:text-[#0C2B2E]">Ingredient Matrix</a>
        <span class="text-[#DCE8E6]">/</span>
        <span class="text-[#0C2B2E] font-medium">{{ $ingredient->name }}</span>
    </nav>

    {{-- Clinical Evidence Scorecard Hero --}}
    <div class="bg-white rounded-3xl border border-[#DCE8E6] p-6 sm:p-10 shadow-botanical mb-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-8">
                <div class="flex flex-wrap items-center gap-2.5 mb-3">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#EDF7F4] text-[#0A6E63]">
                        {{ $ingredient->category }}
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs font-mono font-semibold bg-[#0C2B2E] text-white">
                        {{ $ingredient->evidence_label }}
                    </span>
                </div>

                <h1 class="font-serif text-3xl sm:text-4xl lg:text-[2.7rem] font-semibold text-[#0C2B2E] tracking-tight leading-[1.12]">
                    {{ $ingredient->name }}
                </h1>
                @if($ingredient->scientific_name)
                    <p class="font-mono text-xs sm:text-sm text-[#5B7472] mt-1.5">{{ $ingredient->scientific_name }}</p>
                @endif

                <p class="text-base sm:text-lg text-[#2A4446] leading-relaxed mt-5">
                    {{ $ingredient->summary }}
                </p>
            </div>

            <div class="lg:col-span-4 bg-[#EDF7F4] rounded-2xl border border-[#DCE8E6] p-5 space-y-4">
                <h2 class="text-xs font-mono font-semibold uppercase tracking-wider text-[#0C2B2E] pb-2 border-b border-[#DCE8E6]">
                    Clinical Evidence Scorecard
                </h2>
                <div class="flex items-baseline justify-between">
                    <span class="text-xs text-[#5B7472]">Evidence Strength</span>
                    <span class="font-mono text-lg font-bold text-[#0C2B2E]">Grade {{ $ingredient->evidence_grade }}</span>
                </div>
                <div class="flex items-baseline justify-between">
                    <span class="text-xs text-[#5B7472]">Published Human Studies</span>
                    <span class="font-mono text-sm font-semibold text-[#0A6E63]">{{ number_format($ingredient->human_studies_count) }} Trials</span>
                </div>
                <div>
                    <span class="text-xs text-[#5B7472] block mb-1">Studied Daily Dosage</span>
                    <span class="font-mono text-xs font-semibold text-[#0C2B2E] bg-white px-3 py-2 rounded-xl border border-[#DCE8E6] block">
                        {{ $ingredient->clinical_dosage ?? 'Consult clinician' }}
                    </span>
                </div>
                <div>
                    <span class="text-xs text-[#5B7472] block mb-1">Optimal Timing &amp; Absorption</span>
                    <span class="text-xs font-medium text-[#2A4446] block leading-relaxed">
                        {{ $ingredient->optimal_timing ?? 'Take consistently with food.' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Detailed Monograph Sections --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-14">
        <div class="lg:col-span-8 space-y-8">

            {{-- Primary Human Trial Benefits --}}
            @if(!empty($ingredient->primary_benefits) && is_array($ingredient->primary_benefits))
                <section class="bg-white rounded-2xl border border-[#DCE8E6] p-6 sm:p-8 shadow-botanical">
                    <h2 class="font-serif text-2xl font-semibold text-[#0C2B2E] mb-4">
                        Documented Human Outcomes
                    </h2>
                    <ul class="space-y-3 text-sm sm:text-base text-[#2A4446] leading-relaxed">
                        @foreach($ingredient->primary_benefits as $benefit)
                            <li class="flex items-start gap-3">
                                <span class="w-5 h-5 rounded-full bg-[#EDF7F4] text-[#0A6E63] flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 6 9 17l-5-5"/>
                                    </svg>
                                </span>
                                <span>{{ $benefit }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            {{-- Cellular Mechanism of Action & Synergies --}}
            <section class="bg-white rounded-2xl border border-[#DCE8E6] p-6 sm:p-8 shadow-botanical space-y-5">
                <div>
                    <h2 class="font-serif text-2xl font-semibold text-[#0C2B2E] mb-3">
                        Pharmacokinetics &amp; Mechanism of Action
                    </h2>
                    <p class="text-sm sm:text-[15.5px] text-[#2A4446] leading-[1.78]">
                        {{ $ingredient->mechanism_of_action ?? $ingredient->summary }}
                    </p>
                </div>

                @if($ingredient->synergies)
                    <div class="pt-5 border-t border-[#EDF7F4]">
                        <h3 class="text-sm font-bold text-[#0C2B2E] mb-1.5">Synergistic Co-Factors &amp; Pairing</h3>
                        <p class="text-sm text-[#5B7472] leading-relaxed">{{ $ingredient->synergies }}</p>
                    </div>
                @endif
            </section>

            {{-- Safety, Contraindications & Drug-Nutrient Interactions --}}
            @if($ingredient->cautions_interactions)
                <section class="bg-[#F3FAF8] rounded-2xl border border-[#CBE4DF] border-l-4 border-l-[#0F8B7D] p-6 sm:p-8">
                    <h2 class="font-serif text-xl font-semibold text-[#0C2B2E] mb-2">
                        Safety, Contraindications &amp; Medication Interactions
                    </h2>
                    <p class="text-sm text-[#2A4446] leading-relaxed">
                        {{ $ingredient->cautions_interactions }}
                    </p>
                    <p class="text-xs text-[#5B7472] mt-3">
                        Always review new supplements with your prescribing physician or clinical pharmacist, particularly when taking prescription medications.
                    </p>
                </section>
            @endif
        </div>

        {{-- Right Sidebar: Related Articles & Routine Builder Link --}}
        <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">
            <div class="bg-[#0C2B2E] text-white rounded-2xl p-6 shadow-botanical">
                <h3 class="font-serif text-xl font-semibold">Check Stack Compatibility</h3>
                <p class="text-xs text-[#DCE8E6]/80 mt-2 leading-relaxed">
                    Adding {{ $ingredient->name }} to an existing daily regimen? Use our Routine Builder to check timing windows and prevent duplicate mineral dosing.
                </p>
                <a href="{{ route('routine.index') }}"
                   class="mt-4 inline-flex w-full items-center justify-center px-4 py-2.5 rounded-full bg-white text-[#0C2B2E] hover:bg-[#EDF7F4] text-xs font-semibold transition">
                    Open Daily Routine Builder &rarr;
                </a>
            </div>

            @if($relatedPosts->count() > 0)
                <div class="bg-white rounded-2xl border border-[#DCE8E6] p-5 shadow-botanical">
                    <h3 class="font-serif text-lg font-semibold text-[#0C2B2E] pb-3 mb-3 border-b border-[#EDF7F4]">
                        Related Clinical Guides
                    </h3>
                    <div class="space-y-3">
                        @foreach($relatedPosts as $post)
                            <a href="{{ route('posts.show', $post->slug) }}" class="block p-3 rounded-xl bg-[#F6FAF9] hover:bg-[#EDF7F4] transition">
                                <span class="text-[11px] font-semibold text-[#0A6E63] block">{{ $post->category->name ?? 'Protocol' }}</span>
                                <span class="text-xs sm:text-sm font-semibold text-[#0C2B2E] line-clamp-2 mt-0.5">{{ $post->title }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($relatedIngredients->count() > 0)
                <div class="bg-white rounded-2xl border border-[#DCE8E6] p-5 shadow-botanical">
                    <h3 class="font-serif text-lg font-semibold text-[#0C2B2E] pb-3 mb-3 border-b border-[#EDF7F4]">
                        Compare Related Compounds
                    </h3>
                    <div class="space-y-2.5">
                        @foreach($relatedIngredients as $rel)
                            <a href="{{ route('ingredients.show', $rel->slug) }}" class="flex items-center justify-between p-2.5 rounded-xl hover:bg-[#EDF7F4] transition">
                                <div>
                                    <span class="text-xs font-bold text-[#0C2B2E] block">{{ $rel->name }}</span>
                                    <span class="text-[11px] text-[#5B7472]">{{ $rel->category }}</span>
                                </div>
                                <span class="font-mono text-xs font-semibold text-[#0A6E63]">Grade {{ $rel->evidence_grade }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </aside>
    </div>

    {{-- Vetted Lab-Tested Products Containing This Compound --}}
    @if($ingredient->deals->count() > 0)
        <section class="border-t border-[#DCE8E6] pt-12">
            <div class="mb-7">
                <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-[#0C2B2E]">
                    Lab-Verified Products Featuring {{ $ingredient->name }}
                </h2>
                <p class="text-sm text-[#5B7472] mt-1">
                    Independently tested formulations matching the bioavailable form and clinical dosage range studied in human trials.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($ingredient->deals as $deal)
                    @include('deals._card', ['deal' => $deal])
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
