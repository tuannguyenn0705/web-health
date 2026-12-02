{{-- 2-Tier Multi-Tone Editorial Health Masthead (Total Desktop Height: 76px) --}}
<header id="vitalisMasthead" class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-[#E6E4DD] transition-shadow duration-200">
    {{-- Tier 1: Slim 28px Micro-Trust Strip in Deep Twilight Navy --}}
    <div class="hidden md:block bg-[#182742] text-white/90 h-7 text-[11px] tracking-tight">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center justify-between gap-4">
            <p class="truncate font-medium text-white/85">
                <span class="text-[#FCD34D] font-semibold">Vitalis Clinical</span> <span class="text-white/35 mx-1.5">&bull;</span> Every Article Medically Reviewed <span class="text-white/35 mx-1.5">&bull;</span> Independent COA Lab-Verified Picks
            </p>
            <div class="flex items-center gap-4 shrink-0 text-white/80">
                <a href="{{ route('tools.index') }}" class="hover:text-[#FCD34D] transition-colors">Interactive Calculators</a>
                <a href="{{ route('ingredients.index') }}" class="hover:text-[#FCD34D] transition-colors">Ingredient Matrix</a>
                <a href="{{ route('pages.show', 'medical-review-board') }}" class="hover:text-[#FCD34D] transition-colors">Editorial Standards</a>
            </div>
        </div>
    </div>

    {{-- Tier 2: Main Single-Line Navigation Bar (48px Desktop) --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 md:h-12 flex items-center justify-between gap-3">
        {{-- Brand Monogram & Wordmark --}}
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 shrink-0 group focus:outline-none">
            <span class="w-7 h-7 rounded-lg bg-[#C85A32] group-hover:bg-[#182742] transition-colors flex items-center justify-center text-white shadow-2xs">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 21c-4.5-1.5-7.5-5.5-7.5-10.5C4.5 6 8.5 3 12 3c3.5 0 7.5 3 7.5 7.5 0 5-3 9-7.5 10.5z"/>
                    <path d="M8.5 12.5h2.2l1.3-3 1.6 5 1.2-2h2.2"/>
                </svg>
            </span>
            <span class="font-serif text-lg font-semibold tracking-tight text-[#18221F] leading-none">
                Vitalis <span class="italic font-normal text-[#C85A32]">Journal</span>
            </span>
        </a>

        {{-- Center Single-Line Desktop Navigation --}}
        @php
            $navLinks = [
                ['label' => 'Health News', 'url' => route('posts.index', ['type' => 'news']), 'active' => request()->routeIs('posts.index') && request('type') === 'news'],
                ['label' => 'Product Reviews', 'url' => route('posts.index', ['type' => 'review']), 'active' => request()->routeIs('posts.index') && request('type') === 'review'],
                ['label' => 'Protocols & Guides', 'url' => route('posts.index', ['type' => 'guide']), 'active' => request()->routeIs('posts.index') && in_array(request('type'), ['guide', 'tutorial'], true)],
                ['label' => 'Ingredient Matrix', 'url' => route('ingredients.index'), 'active' => request()->routeIs('ingredients.*')],
                ['label' => 'Health Calculators', 'url' => route('tools.index'), 'active' => request()->routeIs('tools.*')],
                ['label' => 'Routine Builder', 'url' => route('routine.index'), 'active' => request()->routeIs('routine.*')],
                ['label' => 'Verified Deals', 'url' => route('deals.index'), 'active' => request()->routeIs('deals.*')],
            ];
        @endphp

        <nav aria-label="Primary Navigation" class="hidden lg:flex items-center gap-0.5 xl:gap-1.5 shrink-0">
            @foreach($navLinks as $item)
                <a href="{{ $item['url'] }}"
                   class="px-2.5 py-1.5 rounded-full text-[12.5px] xl:text-[13px] font-medium whitespace-nowrap transition-colors {{ $item['active'] ? 'bg-[#EEF4F0] text-[#0E2A1F] font-semibold' : 'text-[#2D3B36] hover:text-[#1B6B50] hover:bg-[#EEF4F0]/60' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        {{-- Right Actions: Instant Search + Newsletter Pill + Mobile Menu --}}
        <div class="flex items-center gap-2 shrink-0">
            <button type="button"
                    id="searchTriggerBtn"
                    onclick="toggleVitalisModal('navSearchModal', 'navSearchInput', event)"
                    aria-label="Search articles, ingredients, and vetted products"
                    class="w-8 h-8 rounded-full border border-[#DFEAE2] bg-white hover:bg-[#EEF4F0] text-[#2D3B36] hover:text-[#0E2A1F] flex items-center justify-center transition cursor-pointer active:scale-[0.98]">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-3.5-3.5"/>
                </svg>
            </button>

            <button type="button"
                    id="subscribeTriggerBtn"
                    onclick="toggleVitalisModal('navSubscribeModal', 'navSubscribeInput', event)"
                    class="bg-[#C85A32] hover:bg-[#182742] text-white text-xs font-semibold px-3.5 py-1.5 rounded-full transition-colors cursor-pointer whitespace-nowrap active:scale-[0.98]">
                Newsletter
            </button>

            <button type="button"
                    onclick="toggleVitalisMobileMenu()"
                    aria-label="Toggle navigation menu"
                    class="lg:hidden w-8 h-8 rounded-full border border-[#DFEAE2] bg-white text-[#0E2A1F] flex items-center justify-center transition cursor-pointer">
                <svg id="mobileMenuOpenIcon" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round">
                    <path d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
                <svg id="mobileMenuCloseIcon" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round">
                    <path d="M6 6l12 12M18 6L6 18"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Expandable Instant Search Popover --}}
    <div id="navSearchModal" class="hidden fixed inset-x-4 top-20 max-w-xl mx-auto bg-white border border-[#DFEAE2] shadow-botanical-lg rounded-2xl p-4 z-50">
        <form action="{{ route('posts.index') }}" method="GET" id="globalSearchForm" class="space-y-3">
            <label for="navSearchInput" class="block text-xs font-semibold text-[#0E2A1F]">
                Search Vitalis Clinical Library
            </label>
            <div class="relative flex items-center">
                <svg class="w-4 h-4 text-[#5C6F66] absolute left-3.5 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-3.5-3.5"/>
                </svg>
                <input type="text"
                       name="search"
                       id="navSearchInput"
                       value="{{ request('search') }}"
                       placeholder="Magnesium bisglycinate, Zone 2, creatine, omega-3..."
                       autocomplete="off"
                       class="w-full bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl py-2.5 pl-10 pr-24 text-sm text-[#0E2A1F] placeholder-[#5C6F66] focus:outline-none focus:border-[#1B6B50] focus:ring-1 focus:ring-[#1B6B50]">
                <button type="submit" class="absolute right-1.5 px-3.5 py-1.5 bg-[#0E2A1F] hover:bg-[#1B6B50] text-white text-xs font-semibold rounded-lg transition cursor-pointer">
                    Search
                </button>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-2 pt-1 text-[11px] text-[#5C6F66]">
                <div class="flex flex-wrap items-center gap-1.5">
                    <span>Search in:</span>
                    <button type="button" onclick="setGlobalSearchAction('{{ route('posts.index') }}', this)" class="search-scope-pill px-2 py-0.5 rounded-full bg-[#0E2A1F] text-white font-semibold cursor-pointer">Articles</button>
                    <button type="button" onclick="setGlobalSearchAction('{{ route('ingredients.index') }}', this)" class="search-scope-pill px-2 py-0.5 rounded-full bg-[#EEF4F0] text-[#0E2A1F] hover:bg-[#DFEAE2] font-medium cursor-pointer">Ingredients</button>
                    <button type="button" onclick="setGlobalSearchAction('{{ route('deals.index') }}', this)" class="search-scope-pill px-2 py-0.5 rounded-full bg-[#EEF4F0] text-[#0E2A1F] hover:bg-[#DFEAE2] font-medium cursor-pointer">Lab-Verified Products</button>
                </div>
                <a href="{{ route('routine.index') }}" class="text-[#1B6B50] font-semibold hover:underline">Build Daily Routine &rarr;</a>
            </div>
        </form>
    </div>

    {{-- Expandable Newsletter Modal Popover --}}
    <div id="navSubscribeModal" class="hidden fixed inset-x-4 top-20 max-w-md mx-auto bg-white border border-[#DFEAE2] shadow-botanical-lg rounded-2xl p-5 z-50">
        <div class="flex items-start justify-between gap-3 mb-3">
            <div>
                <h3 class="font-serif text-lg font-semibold text-[#0E2A1F] leading-snug">Weekly Clinical &amp; Longevity Digest</h3>
                <p class="text-xs text-[#5C6F66] mt-1 leading-relaxed">
                    One calm Sunday briefing summarizing new human RCTs, biomarker protocols, and independent COA supplement audits.
                </p>
            </div>
            <button type="button" onclick="closeAllVitalisModals()" aria-label="Close newsletter dialog" class="text-[#5C6F66] hover:text-[#0E2A1F] p-1 cursor-pointer">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round">
                    <path d="M6 6l12 12M18 6L6 18"/>
                </svg>
            </button>
        </div>
        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="space-y-2.5">
            @csrf
            <label for="navSubscribeInput" class="block text-xs font-semibold text-[#2D3B36]">Email address</label>
            <div class="flex items-center gap-2">
                <input type="email"
                       name="email"
                       id="navSubscribeInput"
                       required
                       placeholder="you@domain.com"
                       class="flex-1 bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl py-2.5 px-3.5 text-xs text-[#0E2A1F] placeholder-[#5C6F66] focus:outline-none focus:border-[#1B6B50]">
                <button type="submit" class="px-4 py-2.5 bg-[#0E2A1F] hover:bg-[#1B6B50] text-white text-xs font-semibold rounded-xl transition cursor-pointer whitespace-nowrap">
                    Join Digest
                </button>
            </div>
        </form>
    </div>

    {{-- Mobile Collapsible Navigation Drawer --}}
    <div id="vitalisMobileDrawer" class="hidden lg:hidden border-t border-[#DFEAE2] bg-white px-4 pt-3 pb-5 space-y-3">
        <div class="grid grid-cols-1 gap-1">
            @foreach($navLinks as $item)
                <a href="{{ $item['url'] }}"
                   class="px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ $item['active'] ? 'bg-[#0E2A1F] text-white font-semibold' : 'text-[#2D3B36] hover:bg-[#EEF4F0]' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>
        <div class="pt-3 border-t border-[#DFEAE2] flex flex-wrap items-center justify-between gap-2 text-xs text-[#5C6F66]">
            <span>Every article reviewed by MD / RD / PhD clinicians</span>
            <a href="{{ route('pages.show', 'medical-review-board') }}" class="font-semibold text-[#1B6B50]">Review Board &rarr;</a>
        </div>
    </div>
</header>

<script>
function closeAllVitalisModals() {
    ['navSearchModal', 'navSubscribeModal'].forEach(function (id) {
        const el = document.getElementById(id);
        if (el) el.classList.add('hidden');
    });
}

function toggleVitalisModal(modalId, inputId, event) {
    if (event) event.stopPropagation();
    const modal = document.getElementById(modalId);
    if (!modal) return;
    const wasHidden = modal.classList.contains('hidden');
    closeAllVitalisModals();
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
        pill.className = 'search-scope-pill px-2 py-0.5 rounded-full bg-[#EEF4F0] text-[#0E2A1F] hover:bg-[#DFEAE2] font-medium cursor-pointer';
    });
    btn.className = 'search-scope-pill px-2 py-0.5 rounded-full bg-[#0E2A1F] text-white font-semibold cursor-pointer';
}

function toggleVitalisMobileMenu() {
    const drawer = document.getElementById('vitalisMobileDrawer');
    const openIcon = document.getElementById('mobileMenuOpenIcon');
    const closeIcon = document.getElementById('mobileMenuCloseIcon');
    if (!drawer) return;
    drawer.classList.toggle('hidden');
    openIcon.classList.toggle('hidden');
    closeIcon.classList.toggle('hidden');
}

document.addEventListener('click', function (event) {
    const searchModal = document.getElementById('navSearchModal');
    const searchBtn = document.getElementById('searchTriggerBtn');
    if (searchModal && !searchModal.classList.contains('hidden') && !searchModal.contains(event.target) && (!searchBtn || !searchBtn.contains(event.target))) {
        searchModal.classList.add('hidden');
    }
    const subModal = document.getElementById('navSubscribeModal');
    const subBtn = document.getElementById('subscribeTriggerBtn');
    if (subModal && !subModal.classList.contains('hidden') && !subModal.contains(event.target) && (!subBtn || !subBtn.contains(event.target))) {
        subModal.classList.add('hidden');
    }
});

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') closeAllVitalisModals();
});
</script>
