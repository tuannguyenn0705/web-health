{{-- Lab-Verified Wellness Product & Partner Offer Card --}}
@php
    $catBadgeTone = match ($deal->product_category) {
        'sleep-recovery' => 'bg-[#EEF2FA] text-[#1F5C8A] border-[#D5E0F2]',
        'longevity' => 'bg-[#EAF7F4] text-[#0A6E63] border-[#C9E8E1]',
        'metabolic-fitness' => 'bg-[#FCEEF1] text-[#B23A4A] border-[#F2CFD7]',
        'vitamins-minerals' => 'bg-[#E8F6F3] text-[#0A6E63] border-[#C3E6DF]',
        'wearables-labs' => 'bg-[#EBF6F8] text-[#1F5C8A] border-[#C7E5EB]',
        default => 'bg-[#EDF7F4] text-[#0A6E63] border-[#DCE8E6]',
    };
@endphp
<article data-reveal class="card-lift bg-white rounded-2xl border border-[#E3ECEA] hover:border-[#0F8B7D]/50 p-6 shadow-botanical flex flex-col justify-between group"
         data-deal-category="{{ $deal->product_category ?? 'all' }}">
    <div>
        {{-- Top Row: Product Studio Thumbnail + Purity Score & Discount Badge --}}
        <div class="flex items-start justify-between gap-4 pb-4 mb-4 border-b border-[#EEF4F3]">
            <a href="{{ route('deals.go', $deal) }}"
               data-affiliate-url="{{ $deal->affiliate_url }}"
               target="_blank"
               rel="noopener noreferrer nofollow"
               class="w-20 h-20 rounded-2xl overflow-hidden bg-[#EFF7F5] border border-[#D5E5E2] shrink-0 flex items-center justify-center">
                @if($deal->image_url)
                    <img src="{{ $deal->image_url }}"
                         alt="{{ $deal->title }}"
                         loading="lazy"
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                @else
                    <div class="w-full h-full bg-[#123A52] flex flex-col items-center justify-center text-white p-2 text-center">
                        <span class="text-[10px] font-mono font-semibold uppercase tracking-wider text-[#EFF7F5]">COA</span>
                        <span class="text-xs font-semibold text-white mt-0.5">VERIFIED</span>
                    </div>
                @endif
            </a>

            <div class="flex flex-col items-end text-right gap-1.5">
                <div class="flex items-center gap-1.5">
                    @if($deal->purity_score)
                        <span class="inline-flex items-center gap-1 bg-[#EAF7F4] text-[#0A6E63] border border-[#C9E8E1] text-[11px] font-mono font-semibold px-2 py-1 rounded-md" title="Halewell Lab Purity & Dosing Score">
                            Purity {{ number_format((float) $deal->purity_score, 1) }}/10
                        </span>
                    @endif
                    <span class="inline-flex items-center justify-center bg-[#0F8B7D] text-white text-xs font-semibold px-2.5 py-1 rounded-md leading-none shadow-2xs">
                        {{ $deal->badge_text ?: 'Deal' }}
                    </span>
                </div>

                <span class="text-[10.5px] font-semibold text-[#5B7472]">
                    {{ $deal->sub_badge_text ?: 'DISCOUNT DEAL' }}
                </span>

                @if($deal->certification_badge)
                    <span class="inline-flex items-center gap-1 text-[11px] font-medium text-[#0A6E63]">
                        <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                        <span>{{ $deal->certification_badge }}</span>
                    </span>
                @endif
            </div>
        </div>

        {{-- Brand & Category Pill --}}
        <div class="flex items-center justify-between gap-2 mb-1.5">
            @if($deal->brand_name)
                <span class="text-xs font-bold text-[#0F8B7D]">{{ $deal->brand_name }}</span>
            @endif
            @if($deal->product_category)
                <span class="text-[10.5px] font-semibold px-2 py-0.5 rounded-full border {{ $catBadgeTone }}">
                    {{ $deal->category_label }}
                </span>
            @endif
        </div>

        <h3 class="text-base font-bold text-[#0C2B2E] leading-snug mb-2 group-hover:text-[#0F8B7D] transition-colors">
            <a href="{{ route('deals.go', $deal) }}"
               data-affiliate-url="{{ $deal->affiliate_url }}"
               target="_blank"
               rel="noopener noreferrer nofollow">
                {{ $deal->title }}
            </a>
        </h3>

        @if($deal->dosage_summary)
            <div class="font-mono text-[11.5px] text-[#0C2B2E] bg-[#F6FAF9] border border-[#E3ECEA] rounded-lg px-2.5 py-1.5 mb-3">
                {{ $deal->dosage_summary }}
            </div>
        @endif

        @if($deal->description)
            <p class="text-xs sm:text-[13px] text-[#5B7472] leading-relaxed mb-4 line-clamp-2">
                {{ $deal->description }}
            </p>
        @endif

        {{-- Pricing & Price-Per-Serving Row --}}
        @if($deal->sale_price || $deal->price_per_serving)
            <div class="flex items-baseline justify-between gap-2 py-2.5 px-3 rounded-xl bg-[#EFF7F5] border border-[#DCEBE8] mb-4">
                <div class="flex items-baseline gap-2 font-mono">
                    @if($deal->sale_price)
                        <span class="text-base font-bold text-[#0C2B2E]">${{ number_format((float) $deal->sale_price, 2) }}</span>
                    @endif
                    @if($deal->original_price && (!$deal->sale_price || $deal->original_price > $deal->sale_price))
                        <span class="text-xs text-[#5B7472] line-through">${{ number_format((float) $deal->original_price, 2) }}</span>
                    @endif
                </div>
                @if($deal->price_per_serving)
                    <span class="font-mono text-xs font-semibold text-[#0A6E63]">{{ $deal->price_per_serving }}</span>
                @endif
            </div>
        @endif
    </div>

    {{-- Bottom Conversion Bar & Statutory Micro-Note --}}
    <div class="pt-2 border-t border-[#EEF4F3] space-y-2.5">
        <div class="flex items-center justify-between gap-2">
            <a href="{{ route('deals.go', $deal) }}"
               data-affiliate-url="{{ $deal->affiliate_url }}"
               target="_blank"
               rel="noopener noreferrer nofollow"
               class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-[#0F8B7D] hover:bg-[#0C2B2E] text-white rounded-full text-xs font-semibold transition duration-200 whitespace-nowrap active:scale-[0.98]">
                <span>{{ $deal->button_text ?: 'Claim Verified Offer' }}</span>
                <span class="transition-transform group-hover:translate-x-0.5">&rarr;</span>
            </a>

            @if($deal->coupon_code)
                <button type="button"
                        onclick="navigator.clipboard.writeText('{{ e($deal->coupon_code) }}'); const el = this.querySelector('.coupon-label'); const orig = el.innerText; el.innerText = 'COPIED'; this.classList.add('border-[#0F8B7D]', 'bg-[#E8F6F3]'); setTimeout(() => { el.innerText = orig; this.classList.remove('border-[#0F8B7D]', 'bg-[#E8F6F3]'); }, 1800);"
                        title="Copy verified promo code"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 bg-[#F6FAF9] hover:bg-[#EFF7F5] border border-dashed border-[#0A6E63]/60 rounded-lg text-[11px] font-mono font-semibold text-[#0C2B2E] transition cursor-pointer">
                    <svg class="w-3.5 h-3.5 text-[#0F8B7D] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="9" y="9" width="13" height="13" rx="2"/>
                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                    </svg>
                    <span class="coupon-label">{{ $deal->coupon_code }}</span>
                </button>
            @endif
        </div>
        <p class="text-[10.5px] text-[#5B7472]">
            *FDA structure/function disclaimer applies.{{ $deal->purity_score ? ' Independent COA verified.' : '' }}
        </p>
    </div>
</article>
