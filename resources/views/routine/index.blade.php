@extends('layouts.app')

@section('title', 'Daily Wellness Routine & Supplement Stack Builder')
@section('meta_description', 'Build a personalized Morning, Midday, and Evening health protocol combining zero-cost behavioral anchors, evidence-graded nutrients, and automatic overlap & interaction safety checks.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">

    {{-- Header --}}
    <div class="max-w-3xl mb-10">
        <span class="inline-block px-3 py-1 rounded-full bg-[#EDF7F4] text-[#0A6E63] font-mono text-xs font-semibold mb-3">
            Interactive Protocol &amp; Safety Engine
        </span>
        <h1 class="font-serif text-3xl sm:text-4xl lg:text-[2.7rem] font-semibold text-[#0C2B2E] tracking-tight leading-[1.12]">
            Daily Wellness Routine &amp; Stack Builder
        </h1>
        <p class="text-[#5B7472] text-sm sm:text-base mt-2.5 leading-relaxed">
            Configure up to two primary wellness goals alongside your dietary preferences and medication sensitivities. Our engine builds a circadian Morning-to-Evening timeline, merges duplicate compounds, and flags potential nutrient-medication interactions.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        {{-- Left Column (5 cols): Step 1 & Step 2 Configuration --}}
        <div class="lg:col-span-5 space-y-6">

            {{-- Step 1: Select up to 2 Wellness Goals --}}
            <section class="bg-white rounded-3xl border border-[#DCE8E6] p-6 shadow-botanical">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <span class="font-mono text-xs font-semibold text-[#0A6E63] block">STEP 01</span>
                        <h2 class="font-serif text-xl font-semibold text-[#0C2B2E]">Select Primary Goals (Max 2)</h2>
                    </div>
                    <span id="goalCountBadge" class="font-mono text-xs bg-[#EDF7F4] text-[#0C2B2E] px-2.5 py-1 rounded-full font-semibold">2 / 2 selected</span>
                </div>

                <div class="space-y-2.5" id="routineGoalsList">
                    @php
                        $goalOptions = [
                            ['id' => 'sleep', 'title' => 'Deep Restorative Sleep', 'desc' => 'Slow-wave N3 depth, sleep latency & nocturnal HRV', 'checked' => true],
                            ['id' => 'longevity', 'title' => 'Cellular Longevity & Energy', 'desc' => 'Mitochondrial NAD+, omega-3 index & vascular health', 'checked' => true],
                            ['id' => 'focus', 'title' => 'Calm Focus & Stress Resilience', 'desc' => 'Alpha-wave cortical clarity & HPA-axis composure', 'checked' => false],
                            ['id' => 'gut', 'title' => 'Gut Microbiome & Immunity', 'desc' => 'Tight-junction barrier integrity & microbial diversity', 'checked' => false],
                            ['id' => 'muscle', 'title' => 'Muscle, Joint & Metabolic Health', 'desc' => 'Skeletal muscle synthesis, glucose clearance & electrolytes', 'checked' => false],
                        ];
                    @endphp

                    @foreach($goalOptions as $g)
                        <label class="goal-card flex items-start gap-3 p-3.5 rounded-2xl border cursor-pointer transition select-none {{ $g['checked'] ? 'border-[#0C2B2E] bg-[#EDF7F4]/70' : 'border-[#DCE8E6] bg-[#F6FAF9] hover:bg-white' }}">
                            <input type="checkbox"
                                   name="routine_goal"
                                   value="{{ $g['id'] }}"
                                   {{ $g['checked'] ? 'checked' : '' }}
                                   onchange="handleGoalToggle(this)"
                                   class="mt-1 h-4 w-4 text-[#0C2B2E] focus:ring-[#0A6E63] border-[#5B7472] rounded">
                            <div>
                                <span class="text-sm font-bold text-[#0C2B2E] block">{{ $g['title'] }}</span>
                                <span class="text-xs text-[#5B7472]">{{ $g['desc'] }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </section>

            {{-- Step 2: Dietary Preferences & Medication / Sensitivity Safety Flags --}}
            <section class="bg-white rounded-3xl border border-[#DCE8E6] p-6 shadow-botanical space-y-5">
                <div>
                    <span class="font-mono text-xs font-semibold text-[#0A6E63] block">STEP 02</span>
                    <h2 class="font-serif text-xl font-semibold text-[#0C2B2E]">Preferences &amp; Safety Filters</h2>
                </div>

                <div>
                    <label for="routineTier" class="block text-xs font-semibold text-[#0C2B2E] mb-1.5">Protocol Complexity</label>
                    <select id="routineTier" onchange="renderRoutineProtocol()" class="w-full bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl py-2.5 px-3 text-sm text-[#0C2B2E]">
                        <option value="comprehensive" selected>Comprehensive Evidence-Graded Stack</option>
                        <option value="essentials">Budget-Conscious Essentials Only</option>
                    </select>
                </div>

                <div class="space-y-2 pt-2 border-t border-[#EDF7F4]">
                    <span class="text-xs font-semibold text-[#0C2B2E] block">Lifestyle &amp; Dietary Constraints</span>
                    <label class="flex items-center gap-2.5 text-xs sm:text-sm text-[#2A4446] cursor-pointer">
                        <input type="checkbox" id="prefCaffeineFree" onchange="renderRoutineProtocol()" class="h-4 w-4 text-[#0C2B2E] rounded border-[#5B7472]">
                        <span>Caffeine-Free Protocol</span>
                    </label>
                    <label class="flex items-center gap-2.5 text-xs sm:text-sm text-[#2A4446] cursor-pointer">
                        <input type="checkbox" id="prefVegan" onchange="renderRoutineProtocol()" class="h-4 w-4 text-[#0C2B2E] rounded border-[#5B7472]">
                        <span>100% Plant-Based / Vegan</span>
                    </label>
                </div>

                <div class="space-y-2 pt-3 border-t border-[#EDF7F4]">
                    <span class="text-xs font-semibold text-[#0F8B7D] block">Medications &amp; Sensitivities (Safety Check)</span>
                    <label class="flex items-center gap-2.5 text-xs sm:text-sm text-[#2A4446] cursor-pointer">
                        <input type="checkbox" id="flagBloodThinners" onchange="renderRoutineProtocol()" class="h-4 w-4 text-[#0F8B7D] rounded border-[#5B7472]">
                        <span>Taking Blood Thinners / Anticoagulants (e.g., Warfarin)</span>
                    </label>
                    <label class="flex items-center gap-2.5 text-xs sm:text-sm text-[#2A4446] cursor-pointer">
                        <input type="checkbox" id="flagPregnancy" onchange="renderRoutineProtocol()" class="h-4 w-4 text-[#0F8B7D] rounded border-[#5B7472]">
                        <span>Pregnancy or Breastfeeding</span>
                    </label>
                    <label class="flex items-center gap-2.5 text-xs sm:text-sm text-[#2A4446] cursor-pointer">
                        <input type="checkbox" id="flagSensitiveStomach" onchange="renderRoutineProtocol()" class="h-4 w-4 text-[#0F8B7D] rounded border-[#5B7472]">
                        <span>Sensitive Stomach / GI Tract</span>
                    </label>
                    <label class="flex items-center gap-2.5 text-xs sm:text-sm text-[#2A4446] cursor-pointer">
                        <input type="checkbox" id="flagThyroidAntibiotics" onchange="renderRoutineProtocol()" class="h-4 w-4 text-[#0F8B7D] rounded border-[#5B7472]">
                        <span>Oral Thyroid Hormone or Antibiotic Regimen</span>
                    </label>
                </div>
            </section>
        </div>

        {{-- Right Column (7 cols): Step 3 Instant Personalized Output --}}
        <div class="lg:col-span-7 space-y-6" id="routineOutputContainer">

            {{-- Action Header --}}
            <div class="bg-[#0C2B2E] text-white rounded-3xl p-6 sm:p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="font-mono text-xs text-[#EDF7F4]/80 block">STEP 03 &bull; PERSONALIZED PROTOCOL</span>
                    <h2 class="font-serif text-2xl font-semibold text-white mt-0.5">Your Circadian Daily Timeline</h2>
                </div>
                <div class="flex items-center gap-2.5 shrink-0">
                    <button type="button" onclick="copyRoutineSummary(this)"
                            class="px-4 py-2 rounded-full bg-white text-[#0C2B2E] hover:bg-[#EDF7F4] text-xs font-semibold transition cursor-pointer">
                        Copy My Protocol
                    </button>
                    <button type="button" onclick="window.print()"
                            class="px-4 py-2 rounded-full bg-white/12 hover:bg-white/20 text-white text-xs font-semibold transition cursor-pointer">
                        Print
                    </button>
                </div>
            </div>

            {{-- Dynamic Redundancy & Interaction Safety Alerts --}}
            <div id="routineSafetyAlerts" class="space-y-3"></div>

            {{-- Morning / Midday / Evening Timeline Cards --}}
            <div class="space-y-5">
                <section class="bg-white rounded-3xl border border-[#DCE8E6] p-6 sm:p-7 shadow-botanical">
                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-[#EDF7F4]">
                        <div>
                            <span class="font-mono text-xs font-semibold text-[#0A6E63]">07:00 – 09:00 AM</span>
                            <h3 class="font-serif text-xl font-semibold text-[#0C2B2E]">Morning Circadian Anchor</h3>
                        </div>
                        <span class="text-xs text-[#5B7472]">Cortisol Awakening &amp; Hydration</span>
                    </div>
                    <div id="routineMorningList" class="space-y-3"></div>
                </section>

                <section class="bg-white rounded-3xl border border-[#DCE8E6] p-6 sm:p-7 shadow-botanical">
                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-[#EDF7F4]">
                        <div>
                            <span class="font-mono text-xs font-semibold text-[#0A6E63]">12:30 – 03:00 PM</span>
                            <h3 class="font-serif text-xl font-semibold text-[#0C2B2E]">Midday Metabolic &amp; Lipid Window</h3>
                        </div>
                        <span class="text-xs text-[#5B7472]">Fat-Soluble Absorption &amp; Movement</span>
                    </div>
                    <div id="routineMiddayList" class="space-y-3"></div>
                </section>

                <section class="bg-white rounded-3xl border border-[#DCE8E6] p-6 sm:p-7 shadow-botanical">
                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-[#EDF7F4]">
                        <div>
                            <span class="font-mono text-xs font-semibold text-[#0A6E63]">08:30 – 10:30 PM</span>
                            <h3 class="font-serif text-xl font-semibold text-[#0C2B2E]">Evening Parasympathetic Wind-Down</h3>
                        </div>
                        <span class="text-xs text-[#5B7472]">Slow-Wave Architecture &amp; Recovery</span>
                    </div>
                    <div id="routineEveningList" class="space-y-3"></div>
                </section>
            </div>

            {{-- Matched Third-Party Tested Formulations --}}
            <section class="bg-[#EDF7F4] rounded-3xl border border-[#DCE8E6] p-6 sm:p-7">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="font-serif text-xl font-semibold text-[#0C2B2E]">Matched COA-Verified Formulations</h3>
                        <p class="text-xs text-[#5B7472]">Optional third-party lab-tested picks matching the studied compounds in your protocol</p>
                    </div>
                    <a href="{{ route('deals.index') }}" class="text-xs font-semibold text-[#0A6E63] hover:underline">Full Directory &rarr;</a>
                </div>
                <div id="routineMatchedDeals" class="grid grid-cols-1 sm:grid-cols-2 gap-4"></div>
            </section>

            <p class="text-xs text-[#5B7472] leading-relaxed">
                <strong>Medical &amp; FDA Disclaimer:</strong> This routine builder generates generalized educational schedules and does not prescribe or diagnose. Always review any supplement stack with your physician or clinical pharmacist before starting.
            </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
const HALEWELL_DEALS = @json($deals);

const PROTOCOL_LIBRARY = {
    sleep: {
        morning: [
            { kind: 'habit', title: '10–15 Minutes Direct Outdoor Morning Sunlight', detail: 'View natural outdoor light within 30 minutes of waking (no sunglasses) to anchor suprachiasmatic nucleus timing and evening melatonin onset.' }
        ],
        midday: [
            { kind: 'habit', title: 'Strict Afternoon Caffeine Cutoff (9–10 Hours Pre-Bed)', detail: 'Prevents residual caffeine from blocking adenosine A1/A2A receptors and fragmenting deep N3 slow-wave sleep.' }
        ],
        evening: [
            { kind: 'habit', title: 'Dim Indoor Lighting (< 30 Lux) & 65–67°F Bedroom Cooling', detail: 'Supports distal vasodilation and the 1°C core temperature drop required for rapid sleep onset.' },
            { kind: 'nutrient', key: 'magnesium', name: 'Magnesium Bisglycinate Chelate', grade: 'Grade A', slug: 'magnesium-bisglycinate', dose: '300 mg elemental Magnesium', timing: '45–60 min before sleep', essential: true, dealMatch: 'Magnesium' },
            { kind: 'nutrient', key: 'theanine', name: 'Pure L-Theanine (Evening Calm)', grade: 'Grade B', slug: 'l-theanine', dose: '200 mg L-isomer', timing: '60 min before sleep', essential: false, dealMatch: 'Magnesium' }
        ]
    },
    focus: {
        morning: [
            { kind: 'nutrient', key: 'theanine_am', name: 'L-Theanine + Morning Hydration', grade: 'Grade B', slug: 'l-theanine', dose: '200 mg L-Theanine (paired 2:1 with coffee, or standalone if caffeine-free)', timing: 'With morning beverage', essential: true, dealMatch: 'Electrolyte' },
            { kind: 'nutrient', key: 'creatine', name: 'Micronized Creatine Monohydrate', grade: 'Grade A', slug: 'creatine-monohydrate', dose: '5,000 mg daily', timing: 'Morning or midday with fluids', essential: true, dealMatch: 'Creatine' }
        ],
        midday: [
            { kind: 'habit', title: '90-Minute Ultradian Deep-Work Block + Non-Sleep Deep Rest (NSDR)', detail: 'Follow intense cognitive sprints with a 10-minute eyes-closed parasympathetic reset to lower afternoon cortisol.' }
        ],
        evening: [
            { kind: 'nutrient', key: 'magnesium', name: 'Magnesium Bisglycinate Chelate', grade: 'Grade A', slug: 'magnesium-bisglycinate', dose: '300 mg elemental Magnesium', timing: '45–60 min before sleep', essential: false, dealMatch: 'Magnesium' }
        ]
    },
    longevity: {
        morning: [
            { kind: 'nutrient', key: 'd3k2', name: 'Plant-Based Vitamin D3 + K2 (MK-7)', grade: 'Grade A', slug: 'vitamin-d3-k2-mk7', dose: '2,000–5,000 IU D3 + 100 mcg MK-7 (titrated to 25(OH)D labs)', timing: 'With fat-containing breakfast', essential: true, dealMatch: 'Vitamin D3' },
            { kind: 'nutrient', key: 'nr', name: 'Nicotinamide Riboside (NAD+ Precursor)', grade: 'Grade B', slug: 'nicotinamide-riboside', dose: '300–500 mg NR Chloride', timing: 'Morning to align with circadian NAMPT', essential: false, dealMatch: 'Niagen' }
        ],
        midday: [
            { kind: 'habit', title: '45-Minute Zone-2 Aerobic Session (3–4x Weekly)', detail: 'Sustained conversational pace below 2.0 mmol/L lactate to expand slow-twitch mitochondrial density and VO2 max.' },
            { kind: 'nutrient', key: 'omega3', name: 'Omega-3 Triglyceride (EPA + DHA)', grade: 'Grade A', slug: 'omega-3-triglyceride-epa-dha', dose: '2,000 mg combined EPA/DHA', timing: 'With midday or evening fat-containing meal', essential: true, veganAlt: 'Algal Oil DHA + EPA Triglyceride (1,500 mg vegan marine microalgae)', dealMatch: 'Omega' },
            { kind: 'nutrient', key: 'coq10', name: 'CoQ10 Ubiquinol', grade: 'Grade A', slug: 'coq10-ubiquinol', dose: '100–200 mg reduced Ubiquinol', timing: 'With olive-oil or avocado meal', essential: false, dealMatch: 'Omega' }
        ],
        evening: [
            { kind: 'habit', title: '3-Hour Pre-Sleep Final Meal Buffer', detail: 'Completing digestion before sleep lowers nocturnal resting heart rate by 4–7 bpm and elevates overnight vagal HRV.' }
        ]
    },
    gut: {
        morning: [
            { kind: 'nutrient', key: 'probiotic', name: 'Acid-Resistant Synbiotic (L. rhamnosus GG)', grade: 'Grade A', slug: 'lactobacillus-rhamnosus-gg', dose: '15–53.6 Billion AFU delayed-release', timing: '15 min prior to breakfast', essential: true, dealMatch: 'Seed' }
        ],
        midday: [
            { kind: 'habit', title: '30+ Weekly Diverse Plants & 2 Fermented Food Servings', detail: 'Combine prebiotic polyphenols with live kefir, sauerkraut, or kimchi to expand butyrate-producing taxa and lower IL-6.' },
            { kind: 'habit', title: '10-Minute Post-Meal Brisk Walk', detail: 'Stimulates gastric motility and clears postprandial blood glucose excursions by up to 25%.' }
        ],
        evening: [
            { kind: 'nutrient', key: 'magnesium', name: 'Magnesium Bisglycinate (Non-Laxative Chelate)', grade: 'Grade A', slug: 'magnesium-bisglycinate', dose: '250–300 mg elemental Magnesium', timing: 'Evening wind-down', essential: false, dealMatch: 'Magnesium' }
        ]
    },
    muscle: {
        morning: [
            { kind: 'habit', title: '35–40 g Leucine-Threshold Protein Breakfast', detail: 'Delivers ~3.0 g L-leucine to overcome age-related morning anabolic resistance and stabilize glycemic tone.' },
            { kind: 'nutrient', key: 'electrolytes', name: 'Zero-Sugar Balanced Electrolytes', grade: 'Grade A', slug: 'magnesium-bisglycinate', dose: '500–1,000 mg Sodium + 200 mg Potassium', timing: 'Pre-training or morning hydration', essential: false, dealMatch: 'LMNT' }
        ],
        midday: [
            { kind: 'nutrient', key: 'creatine', name: 'Creapure Micronized Creatine Monohydrate', grade: 'Grade A', slug: 'creatine-monohydrate', dose: '5,000 mg daily', timing: 'Post-resistance training or with lunch', essential: true, dealMatch: 'Creatine' },
            { kind: 'nutrient', key: 'omega3', name: 'Omega-3 Triglyceride (EPA + DHA)', grade: 'Grade A', slug: 'omega-3-triglyceride-epa-dha', dose: '2,000 mg combined EPA/DHA', timing: 'With meal for joint & membrane recovery', essential: true, veganAlt: 'Algal Oil DHA + EPA Triglyceride (1,500 mg plant-based microalgae)', dealMatch: 'Omega' }
        ],
        evening: [
            { kind: 'nutrient', key: 'magnesium', name: 'Magnesium Bisglycinate Chelate', grade: 'Grade A', slug: 'magnesium-bisglycinate', dose: '300–350 mg elemental Magnesium', timing: '45–60 min before sleep for neuromuscular recovery', essential: true, dealMatch: 'Magnesium' }
        ]
    }
};

function handleGoalToggle(checkbox) {
    const checked = Array.from(document.querySelectorAll('input[name="routine_goal"]:checked'));
    if (checked.length > 2) {
        checkbox.checked = false;
        return;
    }
    if (checked.length === 0) {
        checkbox.checked = true;
        return;
    }

    document.querySelectorAll('#routineGoalsList .goal-card').forEach(function (card) {
        const input = card.querySelector('input');
        card.className = 'goal-card flex items-start gap-3 p-3.5 rounded-2xl border cursor-pointer transition select-none ' +
            (input.checked ? 'border-[#0C2B2E] bg-[#EDF7F4]/70' : 'border-[#DCE8E6] bg-[#F6FAF9] hover:bg-white');
    });

    document.getElementById('goalCountBadge').textContent = checked.length + ' / 2 selected';
    renderRoutineProtocol();
}

function renderTimelineBucket(items) {
    if (!items.length) {
        return '<p class="text-xs text-[#5B7472]">Maintain calm hydration and whole-food nutrition during this window.</p>';
    }
    return items.map(function (item) {
        if (item.kind === 'habit') {
            return `<div class="p-4 rounded-2xl bg-[#F6FAF9] border border-[#EDF7F4]">
                <div class="flex items-center justify-between gap-2 mb-1">
                    <span class="text-sm font-bold text-[#0C2B2E]">${item.title}</span>
                    <span class="px-2.5 py-0.5 rounded-full text-[10.5px] font-mono font-semibold bg-[#EDF7F4] text-[#0A6E63]">Zero-Cost Habit</span>
                </div>
                <p class="text-xs text-[#5B7472] leading-relaxed">${item.detail}</p>
            </div>`;
        }
        return `<div class="p-4 rounded-2xl bg-white border border-[#DCE8E6]">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                <a href="/ingredients/${item.slug}" class="text-sm font-bold text-[#0C2B2E] hover:text-[#0A6E63] underline decoration-[#DCE8E6]">${item.displayName || item.name}</a>
                <div class="flex items-center gap-1.5">
                    <span class="px-2 py-0.5 rounded text-[10.5px] font-mono font-semibold bg-[#0C2B2E] text-white">${item.grade}</span>
                    <span class="font-mono text-xs font-semibold text-[#0A6E63]">${item.dose}</span>
                </div>
            </div>
            <p class="text-xs text-[#5B7472]">Timing: ${item.timing}</p>
        </div>`;
    }).join('');
}

function renderRoutineProtocol() {
    const selectedGoals = Array.from(document.querySelectorAll('input[name="routine_goal"]:checked')).map(el => el.value);
    const tier = document.getElementById('routineTier').value;
    const caffeineFree = document.getElementById('prefCaffeineFree').checked;
    const vegan = document.getElementById('prefVegan').checked;
    const bloodThinners = document.getElementById('flagBloodThinners').checked;
    const pregnancy = document.getElementById('flagPregnancy').checked;
    const sensitiveStomach = document.getElementById('flagSensitiveStomach').checked;
    const thyroidAntibiotics = document.getElementById('flagThyroidAntibiotics').checked;

    const seenNutrients = new Set();
    const mergedDuplicates = [];
    const buckets = { morning: [], midday: [], evening: [] };
    const dealKeywords = new Set();

    selectedGoals.forEach(function (goalKey) {
        const plan = PROTOCOL_LIBRARY[goalKey];
        if (!plan) return;
        ['morning', 'midday', 'evening'].forEach(function (slot) {
            (plan[slot] || []).forEach(function (entry) {
                if (entry.kind === 'nutrient') {
                    if (tier === 'essentials' && !entry.essential) return;
                    if (pregnancy && (entry.key === 'nr' || entry.key === 'theanine' || entry.key === 'theanine_am')) return;

                    if (seenNutrients.has(entry.key)) {
                        mergedDuplicates.push(entry.name);
                        return;
                    }
                    seenNutrients.add(entry.key);

                    const copy = Object.assign({}, entry);
                    if (vegan && copy.veganAlt) {
                        copy.displayName = copy.veganAlt;
                    }
                    if (caffeineFree && copy.key === 'theanine_am') {
                        copy.dose = '200 mg Pure L-Theanine (Standalone Caffeine-Free)';
                        copy.timing = 'Morning with herbal tea or water';
                    }
                    if (sensitiveStomach) {
                        copy.timing = copy.timing + ' (take alongside food for gentle GI tolerance)';
                    }
                    if (copy.dealMatch) dealKeywords.add(copy.dealMatch);
                    buckets[slot].push(copy);
                } else {
                    if (caffeineFree && entry.title.includes('Caffeine')) return;
                    if (!buckets[slot].some(h => h.title === entry.title)) {
                        buckets[slot].push(entry);
                    }
                }
            });
        });
    });

    const alerts = [];
    if (mergedDuplicates.length > 0) {
        const uniqueNames = Array.from(new Set(mergedDuplicates)).join(', ');
        alerts.push({
            tone: 'emerald',
            title: 'Redundancy & Duplicate-Dose Protection Active',
            body: `Your selected goals shared overlapping compounds (${uniqueNames}). We automatically consolidated them into a single clinically safe daily dose to prevent excess intake.`
        });
    }
    if (bloodThinners) {
        alerts.push({
            tone: 'amber',
            title: 'Anticoagulant / Blood-Thinner Interaction Warning',
            body: 'Vitamin K2 (MK-7) directly antagonizes coumarin anticoagulants (Warfarin), and high-dose Omega-3s (>3 g/day) or CoQ10 may alter clotting metrics. Do NOT initiate Vitamin K2 or Omega-3 concentrates without explicit clearance from your anticoagulation clinic.'
        });
    }
    if (pregnancy) {
        alerts.push({
            tone: 'amber',
            title: 'Pregnancy & Lactation Safety Filter Applied',
            body: 'Emerging longevity precursors (Nicotinamide Riboside) and Concentrated Nootropics (L-Theanine) have been automatically excluded due to insufficient gestational RCT safety data. Confirm all prenatal dosages with your OB-GYN.'
        });
    }
    if (thyroidAntibiotics) {
        alerts.push({
            tone: 'amber',
            title: 'Mineral Chelation Timing Alert (Levothyroxine / Antibiotics)',
            body: 'Divalent minerals such as Magnesium chelate oral thyroid hormone and fluoroquinolone/tetracycline antibiotics in the gut. Separate Magnesium and electrolyte doses by at least 4 hours from morning medication.'
        });
    }

    document.getElementById('routineSafetyAlerts').innerHTML = alerts.map(function (a) {
        const classes = a.tone === 'amber'
            ? 'bg-[#F3FAF8] border-[#CBE4DF] border-l-4 border-l-[#0F8B7D]'
            : 'bg-[#EDF7F4] border-[#DCE8E6] border-l-4 border-l-[#0A6E63]';
        return `<div class="rounded-2xl border p-4 sm:p-5 ${classes}">
            <h4 class="text-xs sm:text-sm font-bold text-[#0C2B2E]">${a.title}</h4>
            <p class="text-xs text-[#2A4446] mt-1 leading-relaxed">${a.body}</p>
        </div>`;
    }).join('');

    document.getElementById('routineMorningList').innerHTML = renderTimelineBucket(buckets.morning);
    document.getElementById('routineMiddayList').innerHTML = renderTimelineBucket(buckets.midday);
    document.getElementById('routineEveningList').innerHTML = renderTimelineBucket(buckets.evening);

    const matched = HALEWELL_DEALS.filter(function (d) {
        if (vegan && d.title.toLowerCase().includes('fish oil')) return false;
        for (const kw of dealKeywords) {
            if ((d.title && d.title.toLowerCase().includes(kw.toLowerCase())) || (d.brand && d.brand.toLowerCase().includes(kw.toLowerCase()))) {
                return true;
            }
        }
        return false;
    }).slice(0, 4);

    const dealsToShow = matched.length ? matched : HALEWELL_DEALS.slice(0, 2);
    document.getElementById('routineMatchedDeals').innerHTML = dealsToShow.map(function (d) {
        return `<div class="bg-white rounded-2xl border border-[#DCE8E6] p-4 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-1">
                    <span class="text-[11px] font-semibold text-[#0A6E63]">${d.brand || 'Verified Pick'}</span>
                    ${d.purity_score ? `<span class="font-mono text-[10.5px] bg-[#EDF7F4] text-[#0C2B2E] px-2 py-0.5 rounded font-semibold">Purity ${d.purity_score}/10</span>` : ''}
                </div>
                <h4 class="text-xs sm:text-sm font-bold text-[#0C2B2E] leading-snug">${d.title}</h4>
                <p class="font-mono text-[11px] text-[#5B7472] mt-1">${d.price_per_serving || d.certification || ''}</p>
            </div>
            <div class="mt-3 pt-2.5 border-t border-[#EDF7F4] flex items-center justify-between">
                <a href="${d.go_url}" target="_blank" rel="noopener noreferrer nofollow" class="px-3 py-1.5 rounded-full bg-[#0C2B2E] hover:bg-[#0A6E63] text-white text-[11px] font-semibold transition">Claim Verified Offer</a>
                ${d.coupon_code ? `<span class="font-mono text-[11px] font-semibold text-[#0C2B2E]">Code: ${d.coupon_code}</span>` : ''}
            </div>
        </div>`;
    }).join('');
}

function copyRoutineSummary(btn) {
    const morning = Array.from(document.querySelectorAll('#routineMorningList .font-bold')).map(el => '- ' + el.textContent.trim()).join('\n');
    const midday = Array.from(document.querySelectorAll('#routineMiddayList .font-bold')).map(el => '- ' + el.textContent.trim()).join('\n');
    const evening = Array.from(document.querySelectorAll('#routineEveningList .font-bold')).map(el => '- ' + el.textContent.trim()).join('\n');
    const text = `HALEWELL HEALTH — DAILY WELLNESS PROTOCOL\n\nMORNING:\n${morning}\n\nMIDDAY:\n${midday}\n\nEVENING:\n${evening}\n\nEducational protocol only; consult a physician prior to supplementation.`;
    navigator.clipboard.writeText(text);
    const orig = btn.textContent;
    btn.textContent = 'Protocol Copied';
    setTimeout(() => { btn.textContent = orig; }, 1800);
}

document.addEventListener('DOMContentLoaded', renderRoutineProtocol);
</script>
@endpush
@endsection
