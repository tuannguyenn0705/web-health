@extends('layouts.admin')

@section('title', 'Halewell Editorial & Commerce Console')
@section('header_title', 'Halewell Editorial & Commerce Console')

@section('header_actions')
<div class="flex items-center gap-2.5">
    <a href="{{ route('admin.ingredients.create') }}"
       class="inline-flex items-center bg-white hover:bg-[#EDF7F4] text-[#0C2B2E] border border-[#DCE8E6] text-xs sm:text-sm font-semibold px-4 py-2 rounded-full transition">
        + Add Ingredient
    </a>
    <a href="{{ route('admin.posts.create') }}"
       class="inline-flex items-center bg-[#0C2B2E] hover:bg-[#0A6E63] text-white text-xs sm:text-sm font-semibold px-4 py-2 rounded-full transition">
        + New Clinical Article
    </a>
</div>
@endsection

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <a href="{{ route('admin.posts.index') }}" class="bg-white rounded-2xl border border-[#DCE8E6] p-5 hover:border-[#0A6E63] transition block">
            <p class="text-xs font-mono font-semibold text-[#5B7472] uppercase">Clinical Articles</p>
            <p class="font-mono text-3xl font-bold text-[#0C2B2E] mt-2">{{ $stats['total_posts'] }}</p>
            <p class="mt-2.5 text-xs text-[#0A6E63] font-semibold">
                {{ $stats['published_posts'] }} published &bull; {{ $stats['draft_posts'] }} drafts &rarr;
            </p>
        </a>

        <a href="{{ route('admin.ingredients.index') }}" class="bg-white rounded-2xl border border-[#DCE8E6] p-5 hover:border-[#0A6E63] transition block">
            <p class="text-xs font-mono font-semibold text-[#5B7472] uppercase">Ingredient Matrix</p>
            <p class="font-mono text-3xl font-bold text-[#0A6E63] mt-2">{{ $stats['total_ingredients'] ?? 0 }}</p>
            <p class="mt-2.5 text-xs text-[#5B7472] font-medium">
                Evidence-graded monographs &rarr;
            </p>
        </a>

        <a href="{{ route('admin.deals.index') }}" class="bg-white rounded-2xl border border-[#DCE8E6] p-5 hover:border-[#0A6E63] transition block">
            <p class="text-xs font-mono font-semibold text-[#5B7472] uppercase">Partner Offer Clicks</p>
            <p class="font-mono text-3xl font-bold text-[#0F8B7D] mt-2">{{ number_format($stats['total_deal_clicks'] ?? 0) }}</p>
            <p class="mt-2.5 text-xs text-[#5B7472] font-medium">
                Across {{ $stats['total_deals'] ?? 0 }} COA-verified deals &rarr;
            </p>
        </a>

        <div class="bg-white rounded-2xl border border-[#DCE8E6] p-5">
            <p class="text-xs font-mono font-semibold text-[#5B7472] uppercase">Digest Subscribers</p>
            <p class="font-mono text-3xl font-bold text-[#0C2B2E] mt-2">{{ number_format($stats['total_subscribers'] ?? 0) }}</p>
            <p class="mt-2.5 text-xs text-[#5B7472] font-medium">
                Weekly Longevity Digest list
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-[#DCE8E6] p-6">
            <div class="flex justify-between items-center mb-4 pb-3 border-b border-[#EDF7F4]">
                <h2 class="font-serif text-lg font-semibold text-[#0C2B2E]">Recent Medically Reviewed Articles</h2>
                <a href="{{ route('admin.posts.create') }}" class="text-xs font-semibold text-[#0A6E63] hover:underline">+ New Article</a>
            </div>
            <div class="divide-y divide-[#EDF7F4]">
                @forelse($recentPosts as $post)
                    <div class="flex items-center justify-between py-3 first:pt-0 last:pb-0 gap-3">
                        <div class="min-w-0">
                            <a href="{{ route('admin.posts.edit', $post) }}" class="text-sm font-semibold text-[#0C2B2E] hover:text-[#0A6E63] truncate block">
                                {{ $post->title }}
                            </a>
                            <p class="text-xs text-[#5B7472] mt-0.5">
                                {{ $post->category->name ?? 'Uncategorized' }} &bull; {{ $post->reviewer_name ?: 'Pending Medical Review' }}
                            </p>
                        </div>
                        <span class="px-2.5 py-0.5 text-xs font-mono font-semibold rounded-full shrink-0 {{ $post->status === 'published' ? 'bg-[#EDF7F4] text-[#0A6E63]' : 'bg-amber-50 text-amber-800' }}">
                            {{ ucfirst($post->status) }}
                        </span>
                    </div>
                @empty
                    <p class="text-[#5B7472] text-sm py-4 text-center">No clinical articles created yet.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#DCE8E6] p-6">
            <div class="flex justify-between items-center mb-4 pb-3 border-b border-[#EDF7F4]">
                <h2 class="font-serif text-lg font-semibold text-[#0C2B2E]">Top Performing Lab-Verified Deals</h2>
                <a href="{{ route('admin.deals.index') }}" class="text-xs font-semibold text-[#0A6E63] hover:underline">Manage Deals</a>
            </div>
            <div class="divide-y divide-[#EDF7F4]">
                @forelse($topDeals as $deal)
                    <div class="flex items-center justify-between py-3 first:pt-0 last:pb-0 gap-3">
                        <div class="min-w-0">
                            <a href="{{ route('admin.deals.edit', $deal) }}" class="text-sm font-semibold text-[#0C2B2E] hover:text-[#0A6E63] truncate block">
                                {{ $deal->title }}
                            </a>
                            <p class="text-xs text-[#5B7472] mt-0.5 truncate">
                                {{ $deal->brand_name ?? 'Partner' }} &bull; {{ $deal->certification_badge ?? 'COA Verified' }}
                            </p>
                        </div>
                        <span class="px-2.5 py-0.5 text-xs font-mono font-semibold rounded-full shrink-0 bg-[#F3FAF8] text-[#0F8B7D]">
                            {{ number_format($deal->clicks_count ?? 0) }} clicks
                        </span>
                    </div>
                @empty
                    <p class="text-[#5B7472] text-sm py-4 text-center">No wellness deals listed yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
