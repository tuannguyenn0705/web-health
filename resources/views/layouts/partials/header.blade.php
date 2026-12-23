{{-- Halewell Health Masthead: calm trust strip + clean primary navigation --}}
@php
    $navLinks = [
        ['label' => 'News', 'url' => route('posts.index', ['type' => 'news']), 'active' => request()->routeIs('posts.index') && request('type') === 'news'],
        ['label' => 'Guides', 'url' => route('posts.index', ['type' => 'guide']), 'active' => request()->routeIs('posts.index') && in_array(request('type'), ['guide', 'tutorial'], true)],
        ['label' => 'Reviews', 'url' => route('posts.index', ['type' => 'review']), 'active' => request()->routeIs('posts.index') && request('type') === 'review'],
        ['label' => 'Supplements A–Z', 'url' => route('ingredients.index'), 'active' => request()->routeIs('ingredients.*')],
        ['label' => 'Health Tools', 'url' => route('tools.index'), 'active' => request()->routeIs('tools.*') || request()->routeIs('routine.*')],
        ['label' => 'Tested Products', 'url' => route('deals.index'), 'active' => request()->routeIs('deals.*')],
    ];
    $healthTopics = $healthTopics ?? collect();
@endphp

<header id="halewellMasthead" class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-[#E3ECEA]">
    {{-- Tier 1: Trust strip --}}
    <div class="hidden md:block bg-[#EDF7F4] border-b border-[#DCEFEA] text-[#0A4F48] text-[12px]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-8 flex items-center justify-between gap-4">
            <p class="flex items-center gap-5 font-medium truncate">
                <span class="inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-[#0F8B7D]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 5 6v5c0 4.5 3 8.3 7 10 4-1.7 7-5.5 7-10V6l-7-3z"/><path d="m9 12 2 2 4-4"/></svg>
                    Medically reviewed by licensed clinicians
                </span>
                <span class="hidden lg:inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-[#0F8B7D]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 3h6M10 3v6L4.5 18.5A1.7 1.7 0 0 0 6 21h12a1.7 1.7 0 0 0 1.5-2.5L14 9V3"/></svg>
                    Products independently lab-tested
                </span>
                <span class="hidden xl:inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-[#0F8B7D]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5V5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2z"/><path d="M8 7h7M8 11h5"/></svg>
                    Every claim linked to peer-reviewed research
                </span>
            </p>
            <div class="flex items-center gap-5 shrink-0 font-semibold">
                <a href="{{ route('pages.show', 'medical-review-board') }}" class="hover:text-[#0F8B7D] transition-colors">Our Medical Review Board</a>
                <a href="{{ route('pages.show', 'about-us') }}" class="hover:text-[#0F8B7D] transition-colors">About Us</a>
            </div>
        </div>
    </div>

    {{-- Tier 2: Primary navigation --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4 lg:gap-3 xl:gap-4">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 shrink-0 group" aria-label="{{ config('app.name') }} home">
            <x-brand-mark size="w-9 h-9" class="group-hover:scale-105 transition-transform" />
            <span class="leading-none">
                <span class="block text-[21px] font-extrabold tracking-tight text-[#0C2B2E]">Halewell</span>
                <span class="block text-[10px] font-bold uppercase tracking-[0.28em] text-[#0F8B7D] mt-0.5">Health</span>
            </span>
        </a>

        <nav aria-label="Primary Navigation" class="hidden lg:flex items-center gap-0.5 xl:gap-1">
            {{-- Health Topics mega dropdown --}}
            <div class="relative group" id="topicsMenuWrap">
                <button type="button"
                        aria-haspopup="true"
                        class="inline-flex items-center gap-1 px-2 xl:px-3 py-2 rounded-full text-[13px] xl:text-[14px] font-semibold whitespace-nowrap transition-colors {{ request()->routeIs('categories.*') ? 'bg-[#EDF7F4] text-[#0A6E63]' : 'text-[#0C2B2E] hover:bg-[#EDF7F4]' }}">
                    Health Topics
                    <svg class="w-3.5 h-3.5 transition-transform group-hover:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div class="invisible opacity-0 translate-y-1 group-hover:visible group-hover:opacity-100 group-hover:translate-y-0 group-focus-within:visible group-focus-within:opacity-100 transition-all duration-200 absolute left-0 top-full pt-3 w-[560px]">
                    <div class="bg-white border border-[#DCE8E6] rounded-2xl shadow-botanical-lg p-3 grid grid-cols-2 gap-1">
                        @foreach($healthTopics as $topic)
                            <a href="{{ route('categories.show', $topic->slug) }}" class="flex items-start gap-3 p-3 rounded-xl hover:bg-[#F6FAF9] transition group/topic">
                                <span class="w-10 h-10 rounded-xl {{ $topic->theme['soft'] }} {{ $topic->theme['text'] }} flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $topic->theme['icon'] }}"/></svg>
                                </span>
                                <span>
                                    <span class="block text-sm font-bold text-[#0C2B2E] group-hover/topic:text-[#0F8B7D]">{{ $topic->name }}</span>
                                    <span class="block text-xs text-[#5B7472] line-clamp-2 mt-0.5">{{ $topic->theme['tagline'] }}</span>
                                </span>
                            </a>
                        @endforeach
                        <a href="{{ route('posts.index') }}" class="col-span-2 mt-1 flex items-center justify-between px-4 py-3 rounded-xl bg-[#EDF7F4] text-sm font-semibold text-[#0A6E63] hover:bg-[#DAF0EA] transition">
                            <span>Browse the full health library</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            @foreach($navLinks as $item)
                <a href="{{ $item['url'] }}"
                   class="px-2 xl:px-3 py-2 rounded-full text-[13px] xl:text-[14px] font-semibold whitespace-nowrap transition-colors {{ $item['active'] ? 'bg-[#EDF7F4] text-[#0A6E63]' : 'text-[#0C2B2E] hover:bg-[#EDF7F4]' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2 shrink-0">
            <button type="button"
                    id="searchTriggerBtn"
                    onclick="toggleHalewellModal('navSearchModal', 'navSearchInput', event)"
                    aria-label="Search articles, ingredients, and tested products"
                    class="h-10 inline-flex items-center gap-2 rounded-full border border-[#DCE8E6] bg-[#F6FAF9] hover:bg-white hover:border-[#0F8B7D]/40 text-[#2A4446] px-3 2xl:pr-4 transition cursor-pointer">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <span class="hidden 2xl:inline text-sm text-[#5B7472]">Search health topics</span>
            </button>

            <button type="button"
                    id="subscribeTriggerBtn"
                    onclick="toggleHalewellModal('navSubscribeModal', 'navSubscribeInput', event)"
                    class="hidden sm:inline-flex h-10 items-center bg-[#0F8B7D] hover:bg-[#0A6E63] text-white text-sm font-semibold px-5 lg:px-4 xl:px-5 rounded-full transition-colors cursor-pointer whitespace-nowrap shadow-sm">
                <span class="lg:hidden xl:inline">Get the&nbsp;</span>Newsletter
            </button>

            <button type="button"
                    onclick="toggleHalewellMobileMenu()"
                    aria-label="Toggle navigation menu"
                    class="lg:hidden w-10 h-10 rounded-full border border-[#DCE8E6] bg-white text-[#0C2B2E] flex items-center justify-center transition cursor-pointer">
                <svg id="mobileMenuOpenIcon" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg id="mobileMenuCloseIcon" class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
    </div>

    {{-- Search popover --}}
    <div id="navSearchModal" class="hidden fixed inset-x-4 top-24 max-w-2xl mx-auto bg-white border border-[#DCE8E6] shadow-botanical-lg rounded-3xl p-5 z-50">
        <form action="{{ route('posts.index') }}" method="GET" id="globalSearchForm" class="space-y-4">
            <label for="navSearchInput" class="block text-sm font-bold text-[#0C2B2E]">
                What would you like to learn about today?
            </label>
            <div class="relative flex items-center">
                <svg class="w-5 h-5 text-[#5B7472] absolute left-4 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input type="text"
                       name="search"
                       id="navSearchInput"
                       value="{{ request('search') }}"
                       placeholder="Try “better sleep”, “magnesium” or “blood sugar”"
                       autocomplete="off"
                       class="w-full bg-[#F6FAF9] border border-[#DCE8E6] rounded-2xl py-3.5 pl-12 pr-28 text-[15px] text-[#0C2B2E] placeholder-[#7C928F] focus:outline-none focus:border-[#0F8B7D] focus:ring-2 focus:ring-[#0F8B7D]/20">
                <button type="submit" class="absolute right-2 px-5 py-2.5 bg-[#0F8B7D] hover:bg-[#0A6E63] text-white text-sm font-semibold rounded-xl transition cursor-pointer">
                    Search
                </button>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-xs text-[#5B7472]">
                <span class="font-semibold">Search in:</span>
                <button type="button" onclick="setGlobalSearchAction('{{ route('posts.index') }}', this)" class="search-scope-pill px-3 py-1 rounded-full bg-[#0C2B2E] text-white font-semibold cursor-pointer">Articles</button>
                <button type="button" onclick="setGlobalSearchAction('{{ route('ingredients.index') }}', this)" class="search-scope-pill px-3 py-1 rounded-full bg-[#EDF7F4] text-[#0C2B2E] hover:bg-[#DCE8E6] font-medium cursor-pointer">Supplements</button>
                <button type="button" onclick="setGlobalSearchAction('{{ route('deals.index') }}', this)" class="search-scope-pill px-3 py-1 rounded-full bg-[#EDF7F4] text-[#0C2B2E] hover:bg-[#DCE8E6] font-medium cursor-pointer">Tested Products</button>
            </div>
            @if($healthTopics->isNotEmpty())
                <div class="pt-3 border-t border-[#EAF1F0]">
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-[#5B7472] mb-2">Popular topics</span>
                    <div class="flex flex-wrap gap-2">
                        @foreach($healthTopics as $topic)
                            <a href="{{ route('categories.show', $topic->slug) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border text-xs font-semibold {{ $topic->theme['pill'] }}">
                                {{ $topic->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </form>
    </div>

    {{-- Newsletter popover --}}
    <div id="navSubscribeModal" class="hidden fixed inset-x-4 top-24 max-w-md mx-auto bg-white border border-[#DCE8E6] shadow-botanical-lg rounded-3xl p-6 z-50">
        <div class="flex items-start justify-between gap-3 mb-4">
            <div>
                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-[#0F8B7D]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#0F8B7D]"></span> Free weekly newsletter
                </span>
                <h3 class="font-serif text-xl font-semibold text-[#0C2B2E] leading-snug mt-1.5">The Healthy Week</h3>
                <p class="text-sm text-[#5B7472] mt-1 leading-relaxed">
                    One calm Sunday email with the week’s most useful health research, explained in plain language.
                </p>
            </div>
            <button type="button" onclick="closeAllHalewellModals()" aria-label="Close newsletter dialog" class="text-[#5B7472] hover:text-[#0C2B2E] p-1 cursor-pointer">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="space-y-2.5">
            @csrf
            <label for="navSubscribeInput" class="sr-only">Email address</label>
            <div class="flex items-center gap-2">
                <input type="email" name="email" id="navSubscribeInput" required placeholder="you@example.com"
                       class="flex-1 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl py-3 px-4 text-sm text-[#0C2B2E] placeholder-[#7C928F] focus:outline-none focus:border-[#0F8B7D] focus:ring-2 focus:ring-[#0F8B7D]/20">
                <button type="submit" class="px-5 py-3 bg-[#0F8B7D] hover:bg-[#0A6E63] text-white text-sm font-semibold rounded-xl transition cursor-pointer whitespace-nowrap">
                    Subscribe
                </button>
            </div>
            <p class="text-[11px] text-[#5B7472]">No spam. Unsubscribe in one click.</p>
        </form>
    </div>

    {{-- Mobile drawer --}}
    <div id="halewellMobileDrawer" class="hidden lg:hidden border-t border-[#DCE8E6] bg-white px-4 pt-4 pb-6 space-y-4 max-h-[calc(100vh-4rem)] overflow-y-auto">
        <div>
            <span class="block text-[11px] font-bold uppercase tracking-wider text-[#5B7472] mb-2 px-1">Health Topics</span>
            <div class="grid grid-cols-2 gap-2">
                @foreach($healthTopics as $topic)
                    <a href="{{ route('categories.show', $topic->slug) }}" class="flex items-center gap-2 p-2.5 rounded-xl {{ $topic->theme['soft'] }} {{ $topic->theme['text'] }} text-sm font-semibold">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $topic->theme['icon'] }}"/></svg>
                        <span class="truncate">{{ $topic->name }}</span>
                    </a>
                @endforeach
            </div>
        </div>
        <div class="grid grid-cols-1 gap-1">
            @foreach($navLinks as $item)
                <a href="{{ $item['url'] }}"
                   class="px-4 py-3 rounded-xl text-[15px] font-semibold transition {{ $item['active'] ? 'bg-[#0F8B7D] text-white' : 'text-[#0C2B2E] hover:bg-[#EDF7F4]' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>
        <button type="button" onclick="toggleHalewellModal('navSubscribeModal', 'navSubscribeInput', event)" class="w-full py-3 rounded-xl bg-[#0F8B7D] text-white text-sm font-semibold">
            Get the free newsletter
        </button>
        <div class="pt-3 border-t border-[#DCE8E6] flex items-center justify-between gap-2 text-xs text-[#5B7472]">
            <span>Every article reviewed by MD / RD / PhD clinicians</span>
            <a href="{{ route('pages.show', 'medical-review-board') }}" class="font-semibold text-[#0F8B7D] shrink-0">Review Board &rarr;</a>
        </div>
    </div>
</header>

<script>
function closeAllHalewellModals() {
    ['navSearchModal', 'navSubscribeModal'].forEach(function (id) {
        const el = document.getElementById(id);
        if (el) el.classList.add('hidden');
    });
}

function toggleHalewellModal(modalId, inputId, event) {
    if (event) event.stopPropagation();
    const modal = document.getElementById(modalId);
    if (!modal) return;
    const wasHidden = modal.classList.contains('hidden');
    closeAllHalewellModals();
    if (wasHidden) {
        modal.classList.remove('hidden');
        const input = document.getElementById(inputId);
        if (input) setTimeout(() => input.focus(), 40);
    }
}

function setGlobalSearchAction(actionUrl, btn) {
    const form = document.getElementById('globalSearchForm');
    if (form) form.action = actionUrl;
    document.querySelectorAll('.search-scope-pill').forEach(function (pill) {
        pill.className = 'search-scope-pill px-3 py-1 rounded-full bg-[#EDF7F4] text-[#0C2B2E] hover:bg-[#DCE8E6] font-medium cursor-pointer';
    });
    btn.className = 'search-scope-pill px-3 py-1 rounded-full bg-[#0C2B2E] text-white font-semibold cursor-pointer';
}

function toggleHalewellMobileMenu() {
    const drawer = document.getElementById('halewellMobileDrawer');
    if (!drawer) return;
    drawer.classList.toggle('hidden');
    document.getElementById('mobileMenuOpenIcon').classList.toggle('hidden');
    document.getElementById('mobileMenuCloseIcon').classList.toggle('hidden');
}

document.addEventListener('click', function (event) {
    [['navSearchModal', 'searchTriggerBtn'], ['navSubscribeModal', 'subscribeTriggerBtn']].forEach(function (pair) {
        const modal = document.getElementById(pair[0]);
        const trigger = document.getElementById(pair[1]);
        if (modal && !modal.classList.contains('hidden') && !modal.contains(event.target) && (!trigger || !trigger.contains(event.target))) {
            modal.classList.add('hidden');
        }
    });
});

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') closeAllHalewellModals();
});
</script>
