@extends('layouts.app')

@section('title', $page->meta_title ?: $page->title)
@section('meta_description', $page->meta_description ?: Str::limit(strip_tags($page->content), 160))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs sm:text-sm text-[#5C6F66] mb-6">
        <a href="{{ route('home') }}" class="hover:text-[#0E2A1F] transition">Home</a>
        <span class="text-[#DFEAE2]">/</span>
        <span class="text-[#0E2A1F] font-medium">{{ $page->title }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
        <aside class="lg:col-span-3 lg:sticky lg:top-24">
            <div class="bg-white rounded-2xl border border-[#DFEAE2] p-5 shadow-botanical">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-[#5C6F66] mb-3 px-2">
                    Governance &amp; Standards
                </h2>
                <nav class="space-y-1">
                    @foreach($allPages as $navPage)
                        @php $isActive = $navPage->slug === $page->slug; @endphp
                        <a href="{{ route('pages.show', $navPage->slug) }}"
                           class="block px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-medium transition {{ $isActive ? 'bg-[#0E2A1F] text-white font-semibold' : 'text-[#2D3B36] hover:bg-[#EEF4F0]' }}">
                            {{ $navPage->title }}
                        </a>
                    @endforeach
                </nav>

                <div class="mt-6 pt-5 border-t border-[#EEF4F0] px-2 space-y-3 text-xs">
                    <div>
                        <p class="font-semibold text-[#0E2A1F] mb-1">Editorial &amp; Research Desk</p>
                        <p class="text-[#5C6F66] leading-relaxed mb-1.5">
                            Citation updates, COA submissions, or review board inquiries:
                        </p>
                        <a href="mailto:editorial@vitalisjournal.org" class="font-semibold text-[#1B6B50] hover:underline">
                            editorial@vitalisjournal.org
                        </a>
                    </div>
                    <div class="pt-3 border-t border-[#EEF4F0] text-[#5C6F66]">
                        <span class="text-[10px] uppercase tracking-wider font-semibold block mb-0.5">U.S. Editorial Address</span>
                        <p class="text-[#2D3B36] font-medium leading-relaxed">
                            750 Lexington Ave, Suite 900<br>
                            New York, NY 10022, United States
                        </p>
                    </div>
                </div>
            </div>
        </aside>

        <div class="lg:col-span-9">
            <div class="bg-white rounded-2xl border border-[#DFEAE2] p-6 sm:p-10 lg:p-12 shadow-botanical">
                <header class="pb-6 mb-8 border-b border-[#EEF4F0]">
                    <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#0E2A1F] tracking-tight leading-[1.15] mb-2">
                        {{ $page->title }}
                    </h1>
                    <p class="text-xs font-mono text-[#5C6F66]">
                        Last reviewed: {{ $page->updated_at?->format('F d, Y') ?? now()->format('F d, Y') }}
                    </p>
                </header>

                <div class="prose prose-lg max-w-none text-[#2D3B36] leading-[1.75] prose-headings:font-serif prose-headings:font-semibold prose-headings:text-[#0E2A1F] prose-a:text-[#1B6B50] prose-a:font-medium hover:prose-a:text-[#0E2A1F]">
                    {!! $page->content !!}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
