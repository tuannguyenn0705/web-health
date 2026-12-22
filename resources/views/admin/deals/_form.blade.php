@php
    $d = $deal ?? null;
@endphp
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white p-6 rounded-2xl border border-[#DCE8E6] space-y-5">
            <h3 class="text-xs font-semibold uppercase tracking-wider text-[#0C2B2E] border-b border-[#EDF7F4] pb-3">
                Product Identity &amp; Clinical Specifications
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="brand_name" class="block text-xs font-semibold text-[#0C2B2E] mb-1.5">Brand Name</label>
                    <input type="text" name="brand_name" id="brand_name" value="{{ old('brand_name', $d?->brand_name) }}"
                           placeholder="e.g., Thorne, Momentous, Seed"
                           class="w-full px-3.5 py-2.5 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl text-sm text-[#0C2B2E]">
                </div>
                <div>
                    <label for="product_category" class="block text-xs font-semibold text-[#0C2B2E] mb-1.5">Wellness Category</label>
                    <select name="product_category" id="product_category" class="w-full px-3.5 py-2.5 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl text-sm text-[#0C2B2E]">
                        <option value="">-- Select category --</option>
                        @foreach(\App\Models\Deal::PRODUCT_CATEGORIES as $key => $label)
                            <option value="{{ $key }}" {{ old('product_category', $d?->product_category) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="title" class="block text-xs font-semibold text-[#0C2B2E] mb-1.5">Offer Headline / Product Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" id="title" required value="{{ old('title', $d?->title) }}"
                       placeholder="e.g., Thorne Magnesium Bisglycinate Powder (NSF Certified)"
                       class="w-full px-4 py-2.5 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl text-sm font-medium text-[#0C2B2E]">
            </div>

            <div>
                <label for="dosage_summary" class="block text-xs font-semibold text-[#0C2B2E] mb-1.5">Clinical Dosage &amp; Count Summary</label>
                <input type="text" name="dosage_summary" id="dosage_summary" value="{{ old('dosage_summary', $d?->dosage_summary) }}"
                       placeholder="e.g., 200 mg Elemental Magnesium Bisglycinate • 60 Servings"
                       class="w-full px-4 py-2.5 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl font-mono text-xs sm:text-sm text-[#0C2B2E]">
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-[#0C2B2E] mb-1.5">Editorial Product Summary</label>
                <textarea name="description" id="description" rows="3"
                          class="w-full px-4 py-2.5 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl text-sm text-[#0C2B2E]">{{ old('description', $d?->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-[#EDF7F4]">
                <div>
                    <label for="original_price" class="block text-xs font-semibold text-[#0C2B2E] mb-1.5">Retail Price ($)</label>
                    <input type="number" step="0.01" min="0" name="original_price" id="original_price" value="{{ old('original_price', $d?->original_price) }}"
                           placeholder="48.00"
                           class="w-full px-3.5 py-2 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl font-mono text-sm text-[#0C2B2E]">
                </div>
                <div>
                    <label for="sale_price" class="block text-xs font-semibold text-[#0C2B2E] mb-1.5">Partner Offer Price ($)</label>
                    <input type="number" step="0.01" min="0" name="sale_price" id="sale_price" value="{{ old('sale_price', $d?->sale_price) }}"
                           placeholder="38.40"
                           class="w-full px-3.5 py-2 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl font-mono text-sm text-[#0C2B2E]">
                </div>
                <div>
                    <label for="price_per_serving" class="block text-xs font-semibold text-[#0C2B2E] mb-1.5">Price Per Serving</label>
                    <input type="text" name="price_per_serving" id="price_per_serving" value="{{ old('price_per_serving', $d?->price_per_serving) }}"
                           placeholder="$0.64 / serving"
                           class="w-full px-3.5 py-2 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl font-mono text-sm text-[#0C2B2E]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="certification_badge" class="block text-xs font-semibold text-[#0C2B2E] mb-1.5">Third-Party Lab Certification</label>
                    <input type="text" name="certification_badge" id="certification_badge" value="{{ old('certification_badge', $d?->certification_badge ?? 'COA Heavy-Metal Tested') }}"
                           placeholder="NSF Certified for Sport / USP Verified"
                           class="w-full px-3.5 py-2 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl text-sm text-[#0C2B2E]">
                </div>
                <div>
                    <label for="purity_score" class="block text-xs font-semibold text-[#0C2B2E] mb-1.5">Halewell Purity Score (0.0 – 10.0)</label>
                    <input type="number" step="0.1" min="0" max="10" name="purity_score" id="purity_score" value="{{ old('purity_score', $d?->purity_score ?? '9.7') }}"
                           class="w-full px-3.5 py-2 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl font-mono text-sm text-[#0C2B2E]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-[#EDF7F4]">
                <div class="sm:col-span-2">
                    <label for="affiliate_url" class="block text-xs font-semibold text-[#0C2B2E] mb-1.5">Partner Referral URL <span class="text-red-500">*</span></label>
                    <input type="url" name="affiliate_url" id="affiliate_url" required value="{{ old('affiliate_url', $d?->affiliate_url) }}"
                           placeholder="https://..."
                           class="w-full px-3.5 py-2.5 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl font-mono text-xs sm:text-sm text-[#0C2B2E]">
                </div>
                <div>
                    <label for="coupon_code" class="block text-xs font-semibold text-[#0C2B2E] mb-1.5">Promo Code</label>
                    <input type="text" name="coupon_code" id="coupon_code" value="{{ old('coupon_code', $d?->coupon_code) }}"
                           placeholder="HALEWELL20"
                           class="w-full px-3.5 py-2.5 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl font-mono uppercase text-sm text-[#0C2B2E]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="badge_text" class="block text-xs font-medium text-[#5B7472] mb-1.5">Terracotta Offer Badge</label>
                    <input type="text" name="badge_text" id="badge_text" value="{{ old('badge_text', $d?->badge_text ?? '20% OFF') }}"
                           class="w-full px-3.5 py-2 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl text-sm text-[#0C2B2E]">
                </div>
                <div>
                    <label for="sub_badge_text" class="block text-xs font-medium text-[#5B7472] mb-1.5">Verification Sub-Label</label>
                    <input type="text" name="sub_badge_text" id="sub_badge_text" value="{{ old('sub_badge_text', $d?->sub_badge_text ?? 'LAB VERIFIED OFFER') }}"
                           class="w-full px-3.5 py-2 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl text-sm text-[#0C2B2E]">
                </div>
                <div>
                    <label for="button_text" class="block text-xs font-medium text-[#5B7472] mb-1.5">CTA Button Label</label>
                    <input type="text" name="button_text" id="button_text" value="{{ old('button_text', $d?->button_text ?? 'Claim Verified Offer') }}"
                           class="w-full px-3.5 py-2 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl text-sm text-[#0C2B2E]">
                </div>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white p-5 rounded-2xl border border-[#DCE8E6] space-y-4">
            <h3 class="text-xs font-semibold uppercase tracking-wider text-[#0C2B2E] border-b border-[#EDF7F4] pb-2.5">
                Visibility &amp; Ordering
            </h3>

            <div>
                <label for="order" class="block text-xs font-medium text-[#5B7472] mb-1.5">Display Priority (Lower first)</label>
                <input type="number" name="order" id="order" min="0" value="{{ old('order', $d?->order ?? 0) }}"
                       class="w-full px-3.5 py-2 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl text-sm font-mono text-[#0C2B2E]">
            </div>

            <div class="pt-2 border-t border-[#EDF7F4] space-y-2.5">
                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $d ? $d->is_active : true) ? 'checked' : '' }}
                           class="h-4 w-4 text-[#0C2B2E] border-[#DCE8E6] rounded">
                    <span class="text-sm font-medium text-[#0C2B2E]">Active in Public Directory</span>
                </label>

                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $d ? $d->is_featured : true) ? 'checked' : '' }}
                           class="h-4 w-4 text-[#0C2B2E] border-[#DCE8E6] rounded">
                    <span class="text-sm font-medium text-[#0C2B2E]">Featured on Homepage &amp; Sidebars</span>
                </label>
            </div>

            <div class="pt-3 border-t border-[#EDF7F4] flex flex-col gap-2">
                <button type="submit" class="w-full py-2.5 px-4 bg-[#0C2B2E] hover:bg-[#0A6E63] text-white rounded-full text-sm font-semibold transition cursor-pointer">
                    {{ $d ? 'Save Product Updates' : 'Save & Publish Product' }}
                </button>
                <a href="{{ route('admin.deals.index') }}" class="w-full py-2 px-4 bg-[#EDF7F4] hover:bg-[#DCE8E6] text-[#0C2B2E] rounded-full text-xs font-medium transition text-center">
                    Cancel
                </a>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-[#DCE8E6] space-y-3">
            <h3 class="text-xs font-semibold uppercase tracking-wider text-[#0C2B2E] border-b border-[#EDF7F4] pb-2.5">
                Product Studio Image (1:1)
            </h3>
            @if($d?->image_url)
                <div class="w-24 h-24 rounded-xl overflow-hidden border border-[#DCE8E6] bg-[#EDF7F4]">
                    <img src="{{ $d->image_url }}" alt="{{ $d->title }}" class="w-full h-full object-cover">
                </div>
            @endif
            <input type="file" name="image" id="image" accept="image/*"
                   class="block w-full text-xs text-[#5B7472] file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#EDF7F4] file:text-[#0C2B2E] cursor-pointer">
            <p class="text-xs text-[#5B7472]">Square 1:1 studio JPG, PNG, WEBP, or SVG up to 5MB.</p>
        </div>
    </div>
</div>
