{{-- Partner Promotional Spotlight Notification Card Modal (Triggered on Partner Reviews with promo_card) --}}
@php
    $promoUrl = $promo['cta_url'] ?? '#';
    $promoBanner = $promo['banner_image'] ?? $post->featured_image_url;
    $hotDeals = is_array($promo['hot_deals'] ?? null) ? $promo['hot_deals'] : [];
    $highlights = is_array($promo['highlights'] ?? null) ? $promo['highlights'] : [];
@endphp

<div id="postPromoAlertModal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="promoModalHeadline"
     class="fixed inset-0 z-[70] hidden items-center justify-center p-3 sm:p-5 bg-[#08101A]/75 backdrop-blur-sm opacity-0 transition-opacity duration-300">

    <div id="postPromoAlertDialog"
         class="relative w-full max-w-3xl max-h-[92vh] overflow-y-auto bg-white rounded-3xl border border-[#DFEAE2] shadow-2xl transform scale-95 translate-y-3 transition-all duration-300">

        {{-- Top Brand Hero Banner --}}
        <div class="relative h-52 sm:h-60 bg-[#0B1420] overflow-hidden">
            @if($promoBanner)
                <img src="{{ $promoBanner }}"
                     alt="{{ $promo['headline'] ?? 'Partner Holiday Promotion' }}"
                     class="w-full h-full object-cover object-center">
            @endif
            <div class="absolute inset-0 bg-gradient-to-r from-[#08101A]/95 via-[#0B1624]/82 to-[#0B1624]/25"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#08101A]/90 via-transparent to-black/30"></div>

            {{-- Close Button --}}
            <button type="button"
                    onclick="closePostPromoModal()"
                    aria-label="Close promotional card"
                    class="absolute top-3.5 right-3.5 z-20 w-9 h-9 rounded-full bg-white/15 hover:bg-white text-white hover:text-[#18221F] backdrop-blur-md border border-white/25 flex items-center justify-center transition cursor-pointer">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <path d="M18 6 6 18M6 6l12 12"/>
                </svg>
            </button>

            {{-- Banner Overlay Text --}}
            <div class="absolute inset-0 p-5 sm:p-7 flex flex-col justify-between z-10 max-w-xl">
                <div class="flex flex-wrap items-center gap-2 pr-10">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#C81E3A] text-white font-mono text-[11px] font-bold uppercase tracking-wider shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#FDE68A] animate-pulse"></span>
                        {{ $promo['badge'] ?? 'HOLIDAY SALE — UP TO 50% OFF' }}
                    </span>
                    @if(!empty($promo['perks']))
                        <span class="px-2.5 py-1 rounded-full bg-white/15 backdrop-blur-md text-white/95 font-mono text-[10.5px] font-medium border border-white/15">
                            {{ $promo['perks'] }}
                        </span>
                    @endif
                </div>

                <div>
                    <h2 id="promoModalHeadline" class="font-serif text-xl sm:text-3xl font-semibold text-white leading-[1.15]">
                        {{ $promo['headline'] ?? 'Partner Exclusive Offer' }}
                    </h2>
                    @if(!empty($promo['subheadline']))
                        <p class="text-xs sm:text-sm text-white/85 mt-1.5 leading-relaxed line-clamp-2">
                            {{ $promo['subheadline'] }}
                        </p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Modal Content: Key Summary Points + Hot Promotional Products --}}
        <div class="p-5 sm:p-7 space-y-5 bg-[#F9F8F5]">

            {{-- Key Review Takeaways Strip --}}
            @if(!empty($highlights))
                <div class="bg-white rounded-2xl border border-[#E6E4DD] p-4 sm:p-5">
                    <div class="flex items-center justify-between gap-2 mb-2.5">
                        <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#1B6B50]">
                            Vitalis Lab Summary &bull; Why It Stands Out
                        </span>
                        @if(!empty($promo['rating']))
                            <span class="px-2.5 py-0.5 rounded-full bg-[#FEF6E6] text-[#9A5B0A] border border-[#F3DFB6] font-mono text-[11px] font-bold">
                                Rating {{ $promo['rating'] }}
                            </span>
                        @endif
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-[#2D3B36]">
                        @foreach($highlights as $highlight)
                            <div class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-[#1B6B50] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5"/>
                                </svg>
                                <span class="leading-snug">{{ $highlight }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Hot Promotional Products Grid --}}
            @if(!empty($hotDeals))
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-serif text-lg sm:text-xl font-semibold text-[#18221F]">
                            Hot Promotional Deals Included Right Now
                        </h3>
                        <span class="font-mono text-[11px] font-semibold text-[#B8334A]">
                            Limited-Time Pricing
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                        @foreach($hotDeals as $item)
                            <a href="{{ $item['url'] ?? $promoUrl }}"
                               target="_blank"
                               rel="noopener noreferrer nofollow"
                               class="group bg-white rounded-2xl border border-[#E6E4DD] hover:border-[#C85A32] p-3.5 shadow-2xs hover:shadow-md transition flex flex-col justify-between">
                                <div>
                                    <div class="relative aspect-[4/3] rounded-xl overflow-hidden bg-[#121D2B] mb-3 border border-[#E6E4DD]">
                                        @if(!empty($item['image']))
                                            <img src="{{ $item['image'] }}"
                                                 alt="{{ $item['name'] ?? 'HumeHealth Product' }}"
                                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        @endif
                                        @if(!empty($item['tag']))
                                            <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full bg-[#C81E3A] text-white font-mono text-[10px] font-bold shadow-xs">
                                                {{ $item['tag'] }}
                                            </span>
                                        @endif
                                    </div>

                                    <h4 class="text-sm font-bold text-[#18221F] group-hover:text-[#C85A32] transition-colors leading-snug">
                                        {{ $item['name'] ?? '' }}
                                    </h4>
                                    @if(!empty($item['subtitle']))
                                        <p class="text-[11.5px] text-[#5C6F66] mt-1 leading-snug">
                                            {{ $item['subtitle'] }}
                                        </p>
                                    @endif
                                </div>

                                <div class="mt-3 pt-2.5 border-t border-[#F0EEE8] flex items-center justify-between gap-2">
                                    <div class="font-mono">
                                        @if(!empty($item['price']))
                                            <span class="text-sm font-bold text-[#18221F]">{{ $item['price'] }}</span>
                                        @endif
                                        @if(!empty($item['original_price']))
                                            <span class="text-[11px] text-[#5C6F66] line-through ml-1">{{ $item['original_price'] }}</span>
                                        @endif
                                    </div>
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-[#C85A32] group-hover:translate-x-0.5 transition-transform">
                                        <span>Claim</span>
                                        <span>&rarr;</span>
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Footer Primary Ref Link Action & Dismiss --}}
            <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-3">
                <a href="{{ $promoUrl }}"
                   target="_blank"
                   rel="noopener noreferrer nofollow"
                   class="w-full sm:w-auto flex-1 inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-gradient-to-r from-[#B8334A] via-[#C85A32] to-[#D97706] hover:brightness-110 text-white text-xs sm:text-sm font-bold shadow-warm-banner transition active:scale-[0.99]">
                    <span>{{ $promo['cta_label'] ?? 'Claim Verified Holiday Discount' }}</span>
                    <span>&rarr;</span>
                </a>

                <button type="button"
                        onclick="closePostPromoModal()"
                        class="w-full sm:w-auto px-5 py-3 rounded-full bg-white hover:bg-[#EEF4F0] text-[#24302C] border border-[#DFEAE2] text-xs font-semibold transition cursor-pointer">
                    Read Full Lab Review
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function openPostPromoModal() {
    const modal = document.getElementById('postPromoAlertModal');
    const dialog = document.getElementById('postPromoAlertDialog');
    if (!modal || !dialog) return;

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.classList.add('overflow-hidden');

    requestAnimationFrame(() => {
        modal.classList.remove('opacity-0');
        dialog.classList.remove('scale-95', 'translate-y-3');
    });
}

function closePostPromoModal() {
    const modal = document.getElementById('postPromoAlertModal');
    const dialog = document.getElementById('postPromoAlertDialog');
    if (!modal || !dialog) return;

    modal.classList.add('opacity-0');
    dialog.classList.add('scale-95', 'translate-y-3');
    document.body.classList.remove('overflow-hidden');

    setTimeout(() => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }, 240);
}

document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('postPromoAlertModal');
    if (!modal) return;

    // Pop open the promotional spotlight card when entering the partner review page
    setTimeout(openPostPromoModal, 260);

    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            closePostPromoModal();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closePostPromoModal();
        }
    });
});
</script>
@endpush
