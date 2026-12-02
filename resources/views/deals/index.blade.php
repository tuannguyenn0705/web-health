@extends('layouts.app')

@section('title', 'Lab-Verified Wellness Products & Partner Deals')
@section('meta_description', 'Shop third-party tested supplements, biometric sleep wearables, and clean electrolyte offers audited for Purity Score, clinical dosage, and price per serving.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

    {{-- Vibrant Campaign Hero Banner on Deals Directory --}}
    <div class="relative rounded-3xl overflow-hidden mb-10 bg-gradient-to-r from-[#261610] via-[#7A3118] to-[#C85A32] text-white shadow-warm-banner">
        <img src="{{ asset('images/banners/lab-purity-campaign.jpg') }}"
             alt="2026 Lab-Verified Supplement Purity Directory"
             class="absolute inset-0 w-full h-full object-cover opacity-25 mix-blend-luminosity pointer-events-none">
        <div class="relative z-10 p-7 sm:p-10 lg:p-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-8 space-y-3">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full bg-[#FEF6E6] text-[#9A5B0A] font-mono text-xs font-bold">
                        2026 COA PURITY AUDIT
                    </span>
                    <span class="px-3 py-1 rounded-full bg-white/15 text-white font-mono text-xs">
                        NSF Sport &bull; USP &bull; IFOS 5-Star
                    </span>
                </div>
                <h1 class="font-serif text-3xl sm:text-4xl lg:text-[2.65rem] font-semibold tracking-tight leading-[1.12]">
                    Lab-Verified Wellness Formulations &amp; Partner Savings
                </h1>
                <p class="text-white/85 text-sm sm:text-base max-w-2xl leading-relaxed">
                    Every supplement and wearable below clears independent heavy-metal, oxidation, and clinical milligram potency benchmarks—with negotiated reader promo codes up to 25% off.
                </p>
            </div>

            <div class="lg:col-span-4">
                <form action="{{ route('deals.index') }}" method="GET" class="bg-white/12 backdrop-blur-md border border-white/20 rounded-2xl p-4 space-y-2.5">
                    @if(request('filter'))
                        <input type="hidden" name="filter" value="{{ request('filter') }}">
                    @endif
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <label for="dealSearchInput" class="block text-xs font-semibold text-white">Find a Verified Supplement or Brand</label>
                    <div class="relative">
                        <input type="text"
                               id="dealSearchInput"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Thorne, Creapure, Omega-3, NSF..."
                               class="w-full bg-white rounded-xl py-2.5 pl-3.5 pr-20 text-sm text-[#18221F] placeholder-[#5C6F66] focus:outline-none">
                        <button type="submit"
                                class="absolute right-1.5 top-1/2 -translate-y-1/2 px-3.5 py-1.5 bg-[#182742] hover:bg-[#0E2A1F] text-white text-xs font-semibold rounded-lg transition cursor-pointer">
                            Search
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Category & Promo Filter Strip --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8 pb-5 border-b border-[#E6E4DD]">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('deals.index', array_filter(['search' => request('search')])) }}"
               class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium transition {{ !request('category') && !request('filter') ? 'bg-[#182742] text-white font-semibold' : 'bg-white text-[#24302C] border border-[#E6E4DD] hover:border-[#C85A32]' }}">
                All Verified Picks
            </a>
            <a href="{{ route('deals.index', array_filter(['filter' => 'coupon', 'search' => request('search')])) }}"
               class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium transition {{ request('filter') === 'coupon' ? 'bg-[#C85A32] text-white font-semibold' : 'bg-[#FDF2EC] text-[#B84A24] border border-[#F4D7C8] hover:bg-[#C85A32] hover:text-white' }}">
                Active Promo Codes
            </a>
            @foreach(\App\Models\Deal::PRODUCT_CATEGORIES as $catKey => $catLabel)
                <a href="{{ route('deals.index', array_filter(['category' => $catKey, 'search' => request('search')])) }}"
                   class="px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-medium transition {{ request('category') === $catKey ? 'bg-[#182742] text-white font-semibold' : 'bg-white text-[#24302C] border border-[#E6E4DD] hover:border-[#C85A32]' }}">
                    {{ $catLabel }}
                </a>
            @endforeach
        </div>

        <p class="text-xs text-[#5C6F66] shrink-0">
            Reader-supported directory &bull;
            <a href="{{ route('pages.show', 'affiliate-disclosure') }}" class="text-[#C85A32] font-semibold underline">FTC Disclosure</a>
        </p>
    </div>

    @if(request('search'))
        <div class="mb-6 flex items-center justify-between bg-white px-4 py-3 rounded-xl border border-[#E6E4DD] text-sm text-[#24302C]">
            <span>Showing results for <strong class="text-[#18221F]">"{{ request('search') }}"</strong> ({{ $deals->total() }} verified products)</span>
            <a href="{{ route('deals.index') }}" class="text-xs font-semibold text-[#C85A32] hover:underline">Clear search</a>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($deals as $deal)
            @include('deals._card', ['deal' => $deal])
        @empty
            <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-[#E6E4DD]">
                <p class="font-serif text-xl font-semibold text-[#18221F]">No verified products matched your current filter.</p>
                <p class="text-sm text-[#5C6F66] mt-1.5">Clear your search query or explore another wellness category.</p>
                <a href="{{ route('deals.index') }}" class="inline-flex mt-4 px-5 py-2 rounded-full bg-[#C85A32] text-white text-xs font-semibold">Reset Filters</a>
            </div>
        @endforelse
    </div>

    <div class="mt-10">
        {{ $deals->links('vendor.pagination.custom') }}
    </div>
</div>
@endsection
