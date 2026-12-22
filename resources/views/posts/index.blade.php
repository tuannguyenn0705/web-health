@extends('layouts.app')

@section('title', 'Clinical Research, Product Reviews & Longevity Protocols')
@section('meta_description', 'Browse peer-reviewed health reporting, independent COA supplement evaluations, and actionable longevity protocols audited by the Halewell Medical Review Board.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
    <div class="mb-8 flex flex-col lg:flex-row lg:items-end justify-between gap-6">
        <div class="max-w-2xl">
            <h1 class="font-serif text-3xl sm:text-4xl lg:text-[2.6rem] font-semibold text-[#0C2B2E] tracking-tight leading-[1.12]">
                @if(request('type'))
                    @switch(request('type'))
                        @case('news') Clinical &amp; Health News @break
                        @case('review') Lab-Tested Product Reviews @break
                        @case('guide')
                        @case('tutorial') Longevity Protocols &amp; Wellness Guides @break
                        @default All Medically Reviewed Articles
                    @endswitch
                @elseif(request('search'))
                    Search Results for "{{ request('search') }}"
                @else
                    Medically Reviewed Research &amp; Longevity Guides
                @endif
            </h1>
            <p class="text-[#5B7472] text-sm sm:text-base mt-2 leading-relaxed">
                Every clinical guide and product review is graded against human randomized controlled trials and audited by credentialed MD, RD, PharmD, and PhD reviewers.
            </p>
        </div>

        <form action="{{ route('posts.index') }}" method="GET" class="w-full lg:w-80 relative shrink-0">
            @if(request('type'))
                <input type="hidden" name="type" value="{{ request('type') }}">
            @endif
            <label for="articleSearchInput" class="sr-only">Search clinical articles</label>
            <input type="text"
                   id="articleSearchInput"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search topics, PMID, nutrients..."
                   class="w-full bg-white border border-[#DCE8E6] rounded-full py-2.5 pl-4 pr-24 text-sm text-[#0C2B2E] placeholder-[#5B7472] focus:outline-none focus:border-[#0A6E63]">
            <button type="submit" class="absolute right-1.5 top-1/2 -translate-y-1/2 px-4 py-1.5 bg-[#0C2B2E] hover:bg-[#0A6E63] text-white text-xs font-semibold rounded-full transition cursor-pointer">
                Search
            </button>
        </form>
    </div>

    {{-- Filter Bar: Article Type + Evidence Grade --}}
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8 pb-5 border-b border-[#DCE8E6]">
        <div class="flex flex-wrap items-center gap-2">
            @php
                $typeTabs = [
                    null => 'All Research',
                    'news' => 'Health News',
                    'review' => 'Lab Reviews',
                    'guide' => 'Protocols & Guides',
                ];
                $currentType = request('type') === 'tutorial' ? 'guide' : request('type');
            @endphp
            @foreach($typeTabs as $key => $label)
                @php
                    $isActive = ($key === null && !$currentType) || ($currentType === $key);
                @endphp
                <a href="{{ route('posts.index', array_filter(['type' => $key, 'grade' => request('grade'), 'search' => request('search')])) }}"
                   class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium transition {{ $isActive ? 'bg-[#0C2B2E] text-white font-semibold' : 'bg-white text-[#2A4446] border border-[#DCE8E6] hover:border-[#0A6E63]' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="flex items-center gap-1.5 text-xs">
            <span class="text-[#5B7472] mr-1">Evidence:</span>
            @foreach(['A' => 'Grade A', 'B' => 'Grade B'] as $gradeKey => $gradeLabel)
                <a href="{{ route('posts.index', array_filter(['type' => request('type'), 'grade' => request('grade') === $gradeKey ? null : $gradeKey, 'search' => request('search')])) }}"
                   class="px-3 py-1 rounded-full font-mono font-medium transition {{ request('grade') === $gradeKey ? 'bg-[#0A6E63] text-white' : 'bg-[#EDF7F4] text-[#0C2B2E] hover:bg-[#DCE8E6]' }}">
                    {{ $gradeLabel }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($posts as $post)
            @include('posts._card', ['post' => $post])
        @empty
            <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-[#DCE8E6]">
                <p class="font-serif text-xl font-semibold text-[#0C2B2E]">No clinical articles matched your criteria.</p>
                <a href="{{ route('posts.index') }}" class="inline-flex mt-4 px-5 py-2 rounded-full bg-[#0C2B2E] text-white text-xs font-semibold">View All Articles</a>
            </div>
        @endforelse
    </div>

    <div class="mt-10">
        {{ $posts->appends(request()->query())->links('vendor.pagination.custom') }}
    </div>
</div>
@endsection
