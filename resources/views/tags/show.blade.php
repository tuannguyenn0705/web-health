@extends('layouts.app')

@section('title', $tag->name . ' — Research Topic')
@section('meta_description', 'Medically reviewed clinical articles, reviews, and longevity protocols tagged with ' . $tag->name . '.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
    <div class="mb-8">
        <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-[#5B7472] mb-4 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-[#0C2B2E]">Home</a>
            <span class="text-[#DCE8E6]">/</span>
            <span class="text-[#0C2B2E] font-medium">{{ $tag->name }}</span>
        </nav>
        <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#0C2B2E] leading-[1.14]">Topic: {{ $tag->name }}</h1>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($posts as $post)
            @include('posts._card', ['post' => $post])
        @empty
            <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-[#DCE8E6] text-[#5B7472]">
                <p class="font-serif text-xl text-[#0C2B2E]">No articles found under this clinical topic yet.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-10">{{ $posts->links('vendor.pagination.custom') }}</div>
</div>
@endsection
