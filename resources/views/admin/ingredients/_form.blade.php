@php
    $ing = $ingredient ?? null;
    $benefitsString = ($ing && is_array($ing->primary_benefits)) ? implode("\n", $ing->primary_benefits) : '';
    $selectedDealIds = is_array(old('deals')) ? old('deals') : ($ing ? $ing->deals->pluck('id')->all() : []);
@endphp

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white p-6 rounded-2xl border border-[#DFEAE2] space-y-5">
            <h3 class="text-xs font-semibold uppercase tracking-wider text-[#0E2A1F] border-b border-[#EEF4F0] pb-3">
                Clinical Monograph &amp; Evidence Profile
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Compound Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" required value="{{ old('name', $ing?->name) }}"
                           placeholder="e.g., Magnesium Bisglycinate"
                           class="w-full px-3.5 py-2.5 bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl text-sm font-medium text-[#0E2A1F]">
                </div>
                <div>
                    <label for="scientific_name" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Scientific / Chemical Nomenclature</label>
                    <input type="text" name="scientific_name" id="scientific_name" value="{{ old('scientific_name', $ing?->scientific_name) }}"
                           placeholder="Magnesium Bisglycinate Chelate (C4H8MgN2O4)"
                           class="w-full px-3.5 py-2.5 bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl text-sm text-[#0E2A1F]">
                </div>
            </div>

            <div>
                <label for="summary" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Clinical Summary <span class="text-red-500">*</span></label>
                <textarea name="summary" id="summary" rows="3" required
                          class="w-full px-4 py-2.5 bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl text-sm text-[#0E2A1F]">{{ old('summary', $ing?->summary) }}</textarea>
            </div>

            <div>
                <label for="primary_benefits_text" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Documented Human Outcomes (One per line)</label>
                <textarea name="primary_benefits_text" id="primary_benefits_text" rows="4"
                          placeholder="Improves sleep onset latency in randomized trials&#10;Supports parasympathetic GABAergic recovery"
                          class="w-full px-4 py-2.5 bg-[#EEF4F0]/50 border border-[#DFEAE2] rounded-xl text-sm text-[#0E2A1F]">{{ old('primary_benefits_text', $benefitsString) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="clinical_dosage" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Studied Daily Clinical Dosage</label>
                    <input type="text" name="clinical_dosage" id="clinical_dosage" value="{{ old('clinical_dosage', $ing?->clinical_dosage) }}"
                           placeholder="300–400 mg elemental Magnesium daily"
                           class="w-full px-3.5 py-2.5 bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl font-mono text-xs sm:text-sm text-[#0E2A1F]">
                </div>
                <div>
                    <label for="optimal_timing" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Optimal Timing &amp; Absorption</label>
                    <input type="text" name="optimal_timing" id="optimal_timing" value="{{ old('optimal_timing', $ing?->optimal_timing) }}"
                           placeholder="45–60 minutes before sleep"
                           class="w-full px-3.5 py-2.5 bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl text-sm text-[#0E2A1F]">
                </div>
            </div>

            <div>
                <label for="synergies" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Synergistic Co-Factors</label>
                <input type="text" name="synergies" id="synergies" value="{{ old('synergies', $ing?->synergies) }}"
                       placeholder="Vitamin D3, Vitamin B6 (P5P), L-Theanine"
                       class="w-full px-3.5 py-2.5 bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl text-sm text-[#0E2A1F]">
            </div>

            <div>
                <label for="mechanism_of_action" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Pharmacokinetics &amp; Mechanism of Action</label>
                <textarea name="mechanism_of_action" id="mechanism_of_action" rows="4"
                          class="w-full px-4 py-2.5 bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl text-sm text-[#0E2A1F]">{{ old('mechanism_of_action', $ing?->mechanism_of_action) }}</textarea>
            </div>

            <div>
                <label for="cautions_interactions" class="block text-xs font-semibold text-[#C85A32] mb-1.5">Safety, Contraindications &amp; Drug-Nutrient Interactions</label>
                <textarea name="cautions_interactions" id="cautions_interactions" rows="3"
                          class="w-full px-4 py-2.5 bg-[#FDF8F4] border border-[#E7CFC0] rounded-xl text-sm text-[#0E2A1F]">{{ old('cautions_interactions', $ing?->cautions_interactions) }}</textarea>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white p-5 rounded-2xl border border-[#DFEAE2] space-y-4">
            <h3 class="text-xs font-semibold uppercase tracking-wider text-[#0E2A1F] border-b border-[#EEF4F0] pb-2.5">
                Evidence Classification
            </h3>

            <div>
                <label for="category" class="block text-xs font-medium text-[#5C6F66] mb-1.5">Compound Class <span class="text-red-500">*</span></label>
                <select name="category" id="category" required class="w-full px-3.5 py-2.5 bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl text-sm text-[#0E2A1F]">
                    @foreach(\App\Models\Ingredient::CATEGORIES as $catKey => $catLabel)
                        <option value="{{ $catKey }}" {{ old('category', $ing?->category) === $catKey ? 'selected' : '' }}>{{ $catLabel }} ({{ $catKey }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="evidence_grade" class="block text-xs font-medium text-[#5C6F66] mb-1.5">Evidence Grade <span class="text-red-500">*</span></label>
                <select name="evidence_grade" id="evidence_grade" required class="w-full px-3.5 py-2.5 bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl text-sm text-[#0E2A1F]">
                    <option value="A" {{ old('evidence_grade', $ing?->evidence_grade ?? 'A') === 'A' ? 'selected' : '' }}>Grade A: Strong Human RCTs</option>
                    <option value="B" {{ old('evidence_grade', $ing?->evidence_grade) === 'B' ? 'selected' : '' }}>Grade B: Moderate Clinical Evidence</option>
                    <option value="C" {{ old('evidence_grade', $ing?->evidence_grade) === 'C' ? 'selected' : '' }}>Grade C: Emerging Research</option>
                </select>
            </div>

            <div>
                <label for="human_studies_count" class="block text-xs font-medium text-[#5C6F66] mb-1.5">Published Human Studies Count</label>
                <input type="number" name="human_studies_count" id="human_studies_count" min="0" value="{{ old('human_studies_count', $ing?->human_studies_count ?? 25) }}"
                       class="w-full px-3.5 py-2 bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl font-mono text-sm text-[#0E2A1F]">
            </div>

            <label class="flex items-center gap-2.5 cursor-pointer select-none pt-2 border-t border-[#EEF4F0]">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $ing ? $ing->is_featured : true) ? 'checked' : '' }}
                       class="h-4 w-4 text-[#0E2A1F] border-[#DFEAE2] rounded">
                <span class="text-sm font-medium text-[#0E2A1F]">Spotlight in Homepage Matrix</span>
            </label>

            <div class="pt-3 border-t border-[#EEF4F0] flex flex-col gap-2">
                <button type="submit" class="w-full py-2.5 px-4 bg-[#0E2A1F] hover:bg-[#1B6B50] text-white rounded-full text-sm font-semibold transition cursor-pointer">
                    {{ $ing ? 'Save Monograph Updates' : 'Save & Publish Monograph' }}
                </button>
                <a href="{{ route('admin.ingredients.index') }}" class="w-full py-2 px-4 bg-[#EEF4F0] hover:bg-[#DFEAE2] text-[#0E2A1F] rounded-full text-xs font-medium transition text-center">
                    Cancel
                </a>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-[#DFEAE2] space-y-3">
            <h3 class="text-xs font-semibold uppercase tracking-wider text-[#0E2A1F] border-b border-[#EEF4F0] pb-2.5">
                Matched COA-Verified Products
            </h3>
            <div class="max-h-56 overflow-y-auto space-y-2 pr-1">
                @foreach($deals as $deal)
                    <label class="flex items-start gap-2.5 text-xs text-[#2D3B36] cursor-pointer p-1.5 rounded-lg hover:bg-[#F7F9F7]">
                        <input type="checkbox" name="deals[]" value="{{ $deal->id }}"
                               {{ in_array($deal->id, $selectedDealIds) ? 'checked' : '' }}
                               class="mt-0.5 h-3.5 w-3.5 text-[#0E2A1F] border-[#DFEAE2] rounded shrink-0">
                        <span>
                            <strong class="text-[#0E2A1F]">{{ $deal->brand_name }}</strong> — {{ $deal->title }}
                        </span>
                    </label>
                @endforeach
            </div>
        </div>
    </div>
</div>
