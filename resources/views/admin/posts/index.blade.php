@extends('layouts.admin')

@section('title', 'Clinical Articles')
@section('header_title', 'Clinical Articles & Reviews')

@section('header_actions')
<a href="{{ route('admin.posts.create') }}"
   class="inline-flex items-center bg-[#0C2B2E] hover:bg-[#0A6E63] text-white text-xs sm:text-sm font-semibold px-4 py-2 rounded-full transition">
    + New Clinical Article
</a>
@endsection

@section('content')
<div class="space-y-6">

    <div class="bg-white p-2 rounded-2xl border border-[#DCE8E6] flex flex-wrap gap-1.5">
        @php
            $types = [
                ['key' => null, 'label' => 'All Articles', 'count' => $typeCounts['all'] ?? 0],
                ['key' => 'news', 'label' => 'Health News', 'count' => $typeCounts['news'] ?? 0],
                ['key' => 'review', 'label' => 'Lab Reviews', 'count' => $typeCounts['review'] ?? 0],
                ['key' => 'guide', 'label' => 'Protocols & Guides', 'count' => $typeCounts['guide'] ?? 0],
            ];
            $currentType = request('type') === 'tutorial' ? 'guide' : request('type');
        @endphp

        @foreach($types as $t)
            @php
                $isActive = ($t['key'] === null && !$currentType) || ($t['key'] === $currentType);
            @endphp
            <a href="{{ route('admin.posts.index', array_merge(request()->except(['page']), ['type' => $t['key']])) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-medium transition {{ $isActive ? 'bg-[#0C2B2E] text-white font-semibold' : 'text-[#5B7472] hover:text-[#0C2B2E] hover:bg-[#EDF7F4]' }}">
                <span>{{ $t['label'] }}</span>
                <span class="px-2 py-0.5 rounded-full font-mono text-xs {{ $isActive ? 'bg-white/20 text-white' : 'bg-[#EDF7F4] text-[#0C2B2E]' }}">
                    {{ $t['count'] }}
                </span>
            </a>
        @endforeach
    </div>

    <div class="bg-white p-5 rounded-2xl border border-[#DCE8E6]">
        <form method="GET" action="{{ route('admin.posts.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-center">
            @if(request('type'))
                <input type="hidden" name="type" value="{{ request('type') }}">
            @endif

            <div class="lg:col-span-5">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search headline, excerpt, or medical reviewer..."
                       class="w-full px-4 py-2.5 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl text-sm text-[#0C2B2E] placeholder-[#5B7472] focus:outline-none focus:border-[#0A6E63]">
            </div>

            <div class="lg:col-span-3">
                <select name="status" class="w-full px-3.5 py-2.5 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl text-sm text-[#0C2B2E]">
                    <option value="">All Statuses</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                </select>
            </div>

            <div class="lg:col-span-2">
                <select name="category_id" class="w-full px-3.5 py-2.5 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl text-sm text-[#0C2B2E]">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2 flex items-center gap-2">
                <button type="submit" class="w-full py-2.5 px-4 bg-[#0C2B2E] hover:bg-[#0A6E63] text-white rounded-xl text-sm font-semibold transition cursor-pointer">
                    Filter
                </button>
                @if(request('search') || request('status') || request('category_id'))
                    <a href="{{ route('admin.posts.index', ['type' => request('type')]) }}"
                       class="py-2.5 px-3 bg-[#EDF7F4] hover:bg-[#DCE8E6] text-[#0C2B2E] rounded-xl text-xs font-medium transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-[#DCE8E6] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#EDF7F4] border-b border-[#DCE8E6] text-[#0C2B2E] text-xs font-mono uppercase">
                        <th class="py-3.5 px-6">Article &amp; Reviewer</th>
                        <th class="py-3.5 px-4">Category</th>
                        <th class="py-3.5 px-4">Type &amp; Grade</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-center">Reads</th>
                        <th class="py-3.5 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EDF7F4] text-sm">
                    @forelse($posts as $post)
                        <tr class="hover:bg-[#F6FAF9] transition">
                            <td class="py-4 px-6 max-w-md">
                                <div class="flex items-center gap-3.5">
                                    @if($post->featured_image_url)
                                        <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" class="w-12 h-12 rounded-xl object-cover border border-[#DCE8E6] shrink-0">
                                    @endif
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            @if($post->is_featured)
                                                <span class="px-2 py-0.5 rounded text-[10px] font-mono font-semibold bg-[#F3FAF8] text-[#0F8B7D]">Featured</span>
                                            @endif
                                            <a href="{{ route('admin.posts.edit', $post) }}" class="font-semibold text-[#0C2B2E] hover:text-[#0A6E63] truncate block">
                                                {{ $post->title }}
                                            </a>
                                        </div>
                                        <p class="text-xs text-[#5B7472] truncate mt-0.5">
                                            {{ $post->reviewer_name ? 'Reviewed by ' . $post->reviewer_name : 'No medical reviewer assigned' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-lg bg-[#EDF7F4] text-[#0C2B2E] text-xs font-medium">
                                    {{ $post->category->name ?? 'Uncategorized' }}
                                </span>
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-xs font-medium text-[#2A4446]">{{ $post->type_label }}</span>
                                    @if($post->evidence_grade)
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-mono font-semibold bg-[#0C2B2E] text-white">
                                            Grade {{ $post->evidence_grade }}
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $post->status === 'published' ? 'bg-[#EDF7F4] text-[#0A6E63]' : ($post->status === 'draft' ? 'bg-amber-50 text-amber-800' : 'bg-gray-100 text-gray-700') }}">
                                    {{ ucfirst($post->status) }}
                                </span>
                            </td>

                            <td class="py-4 px-4 text-center font-mono text-xs text-[#0C2B2E]">
                                {{ number_format($post->views_count) }}
                            </td>

                            <td class="py-4 px-6 whitespace-nowrap text-right">
                                <div class="flex items-center justify-end gap-2 text-xs">
                                    <a href="{{ route('posts.show', $post->slug) }}" target="_blank"
                                       class="px-2.5 py-1.5 rounded-lg bg-[#F6FAF9] hover:bg-[#EDF7F4] text-[#0C2B2E] font-medium transition">
                                        View
                                    </a>
                                    <a href="{{ route('admin.posts.edit', $post) }}"
                                       class="px-2.5 py-1.5 rounded-lg bg-[#EDF7F4] hover:bg-[#DCE8E6] text-[#0A6E63] font-semibold transition">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}"
                                          onsubmit="return confirm('Delete this clinical article permanently?');"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 font-medium transition cursor-pointer">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-[#5B7472] text-sm">
                                <p>No clinical articles found.</p>
                                <a href="{{ route('admin.posts.create') }}" class="inline-block mt-2 text-xs font-semibold text-[#0A6E63] hover:underline">
                                    + Create your first clinical article
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($posts->hasPages())
            <div class="p-4 border-t border-[#EDF7F4] bg-[#F6FAF9]">
                {{ $posts->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
