{{-- Multi-Tone Medically Reviewed Clinical Article Card with 3D Hover Lift --}}
@php
    $catTheme = $post->category?->theme ?? [
        'pill' => 'bg-[#EEF4F0] text-[#1B6B50] border-[#DFEAE2]',
        'solid' => 'bg-[#1B6B50] text-white',
        'dot' => 'bg-[#1B6B50]',
        'border' => 'hover:border-[#1B6B50]/50',
    ];
@endphp
<article data-reveal class="card-lift bg-white rounded-2xl border border-[#E6E4DD] {{ $catTheme['border'] }} shadow-botanical overflow-hidden group flex flex-col">
    <a href="{{ route('posts.show', $post->slug) }}" class="block aspect-[16/10] bg-[#FBF6EE] overflow-hidden relative">
        @if($post->featured_image_url)
            <img src="{{ $post->featured_image_url }}"
                 alt="{{ $post->title }}"
                 loading="lazy"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
        @else
            <div class="w-full h-full bg-gradient-to-br from-[#182742] to-[#0E2A1F] flex flex-col items-center justify-center text-white p-6 text-center">
                <span class="font-serif italic text-lg text-[#FBF6EE]">Vitalis Journal</span>
                <span class="text-[11px] font-mono text-white/75 mt-1">{{ $post->category->name ?? 'Clinical Research' }}</span>
            </div>
        @endif

        <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2 pointer-events-none">
            @if($post->type === 'news')
                <span class="px-2.5 py-1 rounded-full text-[10.5px] font-mono font-semibold bg-[#B8334A] text-white shadow-xs">
                    CLINICAL NEWS
                </span>
            @elseif($post->type === 'review')
                <span class="px-2.5 py-1 rounded-full text-[10.5px] font-mono font-semibold bg-[#C85A32] text-white shadow-xs">
                    LAB REVIEW
                </span>
            @else
                <span class="px-2.5 py-1 rounded-full text-[10.5px] font-mono font-semibold bg-[#182742]/90 text-white backdrop-blur-md">
                    PROTOCOL
                </span>
            @endif

            @if($post->evidence_grade)
                <span class="px-2.5 py-1 rounded-full text-[10.5px] font-mono font-semibold backdrop-blur-md bg-white/95 text-[#0E2A1F] shadow-xs">
                    Grade {{ $post->evidence_grade }}
                </span>
            @endif
        </div>
    </a>

    <div class="p-5 sm:p-6 flex flex-col flex-1">
        <div class="flex flex-wrap items-center gap-2 mb-3 text-xs">
            <span class="font-semibold px-2.5 py-0.5 rounded-full border {{ $catTheme['pill'] }}">
                {{ $post->category->name ?? 'Clinical Health' }}
            </span>
            <span class="font-mono text-[11px] text-[#5C6F66]">{{ $post->reading_minutes }} min read</span>
        </div>

        <h3 class="font-serif text-xl font-semibold text-[#18221F] leading-[1.22] mb-2.5 line-clamp-2 group-hover:text-[#C85A32] transition-colors">
            <a href="{{ route('posts.show', $post->slug) }}">
                {{ $post->title }}
            </a>
        </h3>

        <p class="text-[#5C6F66] text-sm leading-relaxed line-clamp-3 mb-4 flex-1">
            {{ $post->excerpt ?? Str::limit(strip_tags($post->content), 130) }}
        </p>

        <div class="pt-3.5 border-t border-[#F0EEE8] flex items-center justify-between gap-2 text-xs text-[#5C6F66]">
            @if($post->reviewer_name)
                <span class="inline-flex items-center gap-1.5 text-[#18221F] font-medium truncate" title="{{ $post->reviewer_credentials }}">
                    <span class="w-2 h-2 rounded-full {{ $catTheme['dot'] }} shrink-0"></span>
                    <span class="truncate">{{ $post->reviewer_name }}</span>
                </span>
            @else
                <span>{{ $post->author->name ?? 'Vitalis Editorial' }}</span>
            @endif
            <span class="shrink-0 font-mono text-[11px]">{{ $post->published_at?->format('M d') }}</span>
        </div>
    </div>
</article>
