{{-- Halewell article card: image, topic, medical review signal --}}
@php
    $catTheme = $post->category?->theme ?? [
        'pill' => 'bg-[#EDF7F4] text-[#0A6E63] border-[#DCE8E6]',
        'text' => 'text-[#0A6E63]',
        'dot' => 'bg-[#0F8B7D]',
        'border' => 'hover:border-[#0F8B7D]/50',
    ];
    $typeBadge = match ($post->type) {
        'news' => ['label' => 'Health News', 'class' => 'bg-[#2A6FB5] text-white'],
        'review' => ['label' => 'Lab Review', 'class' => 'bg-[#0F8B7D] text-white'],
        default => ['label' => 'Guide', 'class' => 'bg-white/95 text-[#0C2B2E]'],
    };
@endphp
<article data-reveal class="card-lift bg-white rounded-3xl border border-[#E3ECEA] {{ $catTheme['border'] }} overflow-hidden group flex flex-col">
    <a href="{{ route('posts.show', $post->slug) }}" class="block aspect-[16/10] bg-[#EDF7F4] overflow-hidden relative">
        @if($post->featured_image_url)
            <img src="{{ $post->featured_image_url }}"
                 alt="{{ $post->title }}"
                 loading="lazy"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
        @else
            <div class="w-full h-full bg-gradient-to-br from-[#DAF0EA] to-[#EAF2FB] flex items-center justify-center">
                <x-brand-mark size="w-14 h-14" class="opacity-80" />
            </div>
        @endif

        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-bold shadow-sm {{ $typeBadge['class'] }}">
            {{ $typeBadge['label'] }}
        </span>
    </a>

    <div class="p-6 flex flex-col flex-1">
        <div class="flex flex-wrap items-center gap-2 mb-3 text-xs">
            <span class="font-bold {{ $catTheme['text'] }}">
                {{ $post->category->name ?? 'Everyday Health' }}
            </span>
            <span class="text-[#B4C7C4]" aria-hidden="true">&bull;</span>
            <span class="text-[#5B7472]">{{ $post->reading_minutes }} min read</span>
        </div>

        <h3 class="font-serif text-xl font-semibold text-[#0C2B2E] leading-[1.25] mb-2.5 line-clamp-3 group-hover:text-[#0F8B7D] transition-colors">
            <a href="{{ route('posts.show', $post->slug) }}">
                {{ $post->title }}
            </a>
        </h3>

        <p class="text-[#5B7472] text-sm leading-relaxed line-clamp-2 mb-5 flex-1">
            {{ $post->excerpt ?? Str::limit(strip_tags($post->content), 130) }}
        </p>

        <div class="pt-4 border-t border-[#EAF1F0] flex items-center justify-between gap-2 text-xs text-[#5B7472]">
            @if($post->reviewer_name)
                <span class="inline-flex items-center gap-1.5 text-[#2A4446] font-semibold truncate" title="{{ $post->reviewer_credentials }}">
                    <svg class="w-4 h-4 text-[#0F8B7D] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 5 6v5c0 4.5 3 8.3 7 10 4-1.7 7-5.5 7-10V6l-7-3z"/><path d="m9 12 2 2 4-4"/></svg>
                    <span class="truncate">Reviewed by {{ $post->reviewer_name }}</span>
                </span>
            @else
                <span>{{ $post->author->name ?? 'Halewell Editorial' }}</span>
            @endif
            <span class="shrink-0">{{ $post->published_at?->format('M j') }}</span>
        </div>
    </div>
</article>
