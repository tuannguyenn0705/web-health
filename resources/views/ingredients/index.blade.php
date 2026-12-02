@extends('layouts.app')

@section('title', 'Clinical Ingredient & Nutrient Evidence Matrix')
@section('meta_description', 'Examine human randomized controlled trial evidence grades, effective clinical dosages, optimal absorption timing, and drug-nutrient interactions across flagship longevity compounds.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">

    {{-- Header & Evidence Grading Legend --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end mb-10">
        <div class="lg:col-span-7">
            <h1 class="font-serif text-3xl sm:text-4xl lg:text-[2.65rem] font-semibold text-[#0E2A1F] tracking-tight leading-[1.12]">
                Clinical Ingredient &amp; Evidence Matrix
            </h1>
            <p class="text-[#5C6F66] text-sm sm:text-base mt-2.5 leading-relaxed max-w-2xl">
                Transparent, independent monographs grading popular wellness compounds strictly by replicated human randomized controlled trials (RCTs), bioavailable chelate forms, and clinical milligram dosages.
            </p>
        </div>

        <div class="lg:col-span-5 grid grid-cols-3 gap-2.5">
            <a href="{{ route('ingredients.index', ['grade' => 'A']) }}"
               class="p-3.5 rounded-2xl border transition {{ request('grade') === 'A' ? 'bg-[#0E2A1F] text-white border-[#0E2A1F]' : 'bg-white border-[#DFEAE2] hover:border-[#1B6B50]' }}">
                <span class="font-mono text-xs font-semibold block {{ request('grade') === 'A' ? 'text-[#EEF4F0]' : 'text-[#1B6B50]' }}">GRADE A</span>
                <span class="font-serif text-2xl font-semibold block mt-0.5">{{ $gradeCounts['A'] }}</span>
                <span class="text-[11px] {{ request('grade') === 'A' ? 'text-white/80' : 'text-[#5C6F66]' }}">Strong Human RCTs</span>
            </a>
            <a href="{{ route('ingredients.index', ['grade' => 'B']) }}"
               class="p-3.5 rounded-2xl border transition {{ request('grade') === 'B' ? 'bg-[#0E2A1F] text-white border-[#0E2A1F]' : 'bg-white border-[#DFEAE2] hover:border-[#1B6B50]' }}">
                <span class="font-mono text-xs font-semibold block {{ request('grade') === 'B' ? 'text-[#EEF4F0]' : 'text-[#1B6B50]' }}">GRADE B</span>
                <span class="font-serif text-2xl font-semibold block mt-0.5">{{ $gradeCounts['B'] }}</span>
                <span class="text-[11px] {{ request('grade') === 'B' ? 'text-white/80' : 'text-[#5C6F66]' }}">Moderate Clinical</span>
            </a>
            <a href="{{ route('ingredients.index') }}"
               class="p-3.5 rounded-2xl border transition {{ !request('grade') ? 'bg-[#EEF4F0] border-[#1B6B50]' : 'bg-white border-[#DFEAE2] hover:border-[#1B6B50]' }}">
                <span class="font-mono text-xs font-semibold text-[#0E2A1F] block">ALL FORMS</span>
                <span class="font-serif text-2xl font-semibold text-[#0E2A1F] block mt-0.5">{{ $gradeCounts['all'] }}</span>
                <span class="text-[11px] text-[#5C6F66]">Total Monographs</span>
            </a>
        </div>
    </div>

    {{-- Search, Category & Health Goal Filter Bar --}}
    <div class="bg-white rounded-2xl border border-[#DFEAE2] p-5 shadow-botanical mb-8 space-y-4">
        <form action="{{ route('ingredients.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3.5 items-end">
            <div class="md:col-span-5">
                <label for="ingredientSearch" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Search Compound or Mechanism</label>
                <input type="text"
                       id="ingredientSearch"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="e.g., Magnesium Bisglycinate, NAD+, EPA, Creatine..."
                       class="w-full bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl py-2.5 px-3.5 text-sm text-[#0E2A1F] placeholder-[#5C6F66] focus:outline-none focus:border-[#1B6B50]">
            </div>

            <div class="md:col-span-3">
                <label for="ingredientCategory" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Compound Class</label>
                <select id="ingredientCategory" name="category" class="w-full bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl py-2.5 px-3 text-sm text-[#0E2A1F] focus:outline-none focus:border-[#1B6B50]">
                    <option value="">All Categories</option>
                    @foreach(\App\Models\Ingredient::CATEGORIES as $catKey => $catName)
                        <option value="{{ $catKey }}" {{ request('category') === $catKey ? 'selected' : '' }}>{{ $catName }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <label for="ingredientGrade" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Evidence Grade</label>
                <select id="ingredientGrade" name="grade" class="w-full bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl py-2.5 px-3 text-sm text-[#0E2A1F] focus:outline-none focus:border-[#1B6B50]">
                    <option value="">All Grades</option>
                    <option value="A" {{ request('grade') === 'A' ? 'selected' : '' }}>Grade A (Strong RCTs)</option>
                    <option value="B" {{ request('grade') === 'B' ? 'selected' : '' }}>Grade B (Moderate)</option>
                    <option value="C" {{ request('grade') === 'C' ? 'selected' : '' }}>Grade C (Emerging)</option>
                </select>
            </div>

            <div class="md:col-span-2 flex items-center gap-2">
                <button type="submit" class="w-full py-2.5 px-4 bg-[#0E2A1F] hover:bg-[#1B6B50] text-white rounded-xl text-xs font-semibold transition cursor-pointer">
                    Apply Filter
                </button>
                @if(request()->anyFilled(['search', 'category', 'grade', 'goal']))
                    <a href="{{ route('ingredients.index') }}" class="py-2.5 px-3 bg-[#EEF4F0] hover:bg-[#DFEAE2] text-[#0E2A1F] rounded-xl text-xs font-medium transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Quick Health Goal Pills --}}
        <div class="pt-3 border-t border-[#EEF4F0] flex flex-wrap items-center gap-2 text-xs">
            <span class="text-[#5C6F66] font-medium mr-1">Filter by Health Goal:</span>
            @foreach([
                'sleep' => 'Deep Sleep & Calm',
                'longevity' => 'Cellular Longevity',
                'cognitive' => 'Memory & Focus',
                'gut' => 'Gut Barrier & Immunity',
                'cardiometabolic' => 'Muscle & Cardiometabolic',
            ] as $goalKey => $goalLabel)
                <a href="{{ route('ingredients.index', ['goal' => request('goal') === $goalKey ? null : $goalKey]) }}"
                   class="px-3 py-1 rounded-full font-medium transition {{ request('goal') === $goalKey ? 'bg-[#1B6B50] text-white' : 'bg-[#F7F9F7] text-[#2D3B36] border border-[#DFEAE2] hover:border-[#1B6B50]' }}">
                    {{ $goalLabel }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Ingredient Evidence Cards Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($ingredients as $ingredient)
            <article class="bg-white rounded-2xl border border-[#DFEAE2] p-6 sm:p-7 shadow-botanical hover:border-[#1B6B50]/60 transition flex flex-col justify-between">
                <div>
                    <div class="flex flex-wrap items-start justify-between gap-3 mb-3">
                        <div>
                            <span class="text-xs font-semibold text-[#1B6B50]">{{ $ingredient->category }}</span>
                            <h2 class="font-serif text-2xl font-semibold text-[#0E2A1F] mt-0.5">
                                <a href="{{ route('ingredients.show', $ingredient->slug) }}" class="hover:text-[#1B6B50] transition-colors">
                                    {{ $ingredient->name }}
                                </a>
                            </h2>
                            @if($ingredient->scientific_name)
                                <p class="text-xs text-[#5C6F66] italic">{{ $ingredient->scientific_name }}</p>
                            @endif
                        </div>

                        <div class="flex flex-col items-end gap-1 shrink-0">
                            <span class="px-3 py-1 rounded-full text-xs font-mono font-semibold {{ $ingredient->evidence_grade === 'A' ? 'bg-[#0E2A1F] text-white' : 'bg-[#EEF4F0] text-[#0E2A1F] border border-[#DFEAE2]' }}">
                                Grade {{ $ingredient->evidence_grade }}
                            </span>
                            <span class="font-mono text-[11px] text-[#5C6F66]">
                                {{ number_format($ingredient->human_studies_count) }} Human Studies
                            </span>
                        </div>
                    </div>

                    <p class="text-sm text-[#2D3B36] leading-relaxed mb-4">
                        {{ $ingredient->summary }}
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-3.5 rounded-xl bg-[#F7F9F7] border border-[#EEF4F0] mb-4">
                        <div>
                            <span class="text-[10.5px] uppercase tracking-wider font-semibold text-[#5C6F66] block">Clinical Dosage</span>
                            <span class="font-mono text-xs font-semibold text-[#0E2A1F] mt-0.5 block">{{ $ingredient->clinical_dosage ?? 'See monograph' }}</span>
                        </div>
                        <div>
                            <span class="text-[10.5px] uppercase tracking-wider font-semibold text-[#5C6F66] block">Optimal Timing</span>
                            <span class="text-xs font-medium text-[#2D3B36] mt-0.5 block">{{ Str::limit($ingredient->optimal_timing ?? 'With meals', 48) }}</span>
                        </div>
                    </div>

                    @if(!empty($ingredient->primary_benefits) && is_array($ingredient->primary_benefits))
                        <ul class="space-y-1.5 text-xs text-[#5C6F66] mb-5">
                            @foreach(array_slice($ingredient->primary_benefits, 0, 2) as $benefit)
                                <li class="flex items-start gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#1B6B50] mt-1.5 shrink-0"></span>
                                    <span>{{ $benefit }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="pt-4 border-t border-[#EEF4F0] flex items-center justify-between text-xs">
                    <span class="text-[#5C6F66]">
                        {{ $ingredient->deals_count }} lab-verified {{ Str::plural('formulation', $ingredient->deals_count) }} matched
                    </span>
                    <a href="{{ route('ingredients.show', $ingredient->slug) }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#EEF4F0] hover:bg-[#0E2A1F] text-[#0E2A1F] hover:text-white font-semibold transition">
                        <span>Full Clinical Monograph</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-[#DFEAE2]">
                <p class="font-serif text-xl font-semibold text-[#0E2A1F]">No compounds matched your filter criteria.</p>
                <a href="{{ route('ingredients.index') }}" class="inline-flex mt-4 px-5 py-2 rounded-full bg-[#0E2A1F] text-white text-xs font-semibold">Reset Matrix</a>
            </div>
        @endforelse
    </div>

    <div class="mt-10">
        {{ $ingredients->links('vendor.pagination.custom') }}
    </div>
</div>
@endsection
