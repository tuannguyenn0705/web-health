@extends('layouts.app')

@section('title', $tool['title'])
@section('meta_description', $tool['summary'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">

    {{-- Breadcrumb & Tool Switcher Pills --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-8 pb-5 border-b border-[#DFEAE2]">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs sm:text-sm text-[#5C6F66]">
            <a href="{{ route('home') }}" class="hover:text-[#0E2A1F]">Home</a>
            <span class="text-[#DFEAE2]">/</span>
            <a href="{{ route('tools.index') }}" class="hover:text-[#0E2A1F]">Health Calculators</a>
            <span class="text-[#DFEAE2]">/</span>
            <span class="text-[#0E2A1F] font-medium">{{ $tool['short_title'] }}</span>
        </nav>

        <div class="flex flex-wrap items-center gap-1.5">
            @foreach($allTools as $slug => $item)
                <a href="{{ route('tools.show', $slug) }}"
                   class="px-3 py-1.5 rounded-full text-xs font-medium transition {{ $slug === $tool['slug'] ? 'bg-[#0E2A1F] text-white font-semibold' : 'bg-white border border-[#DFEAE2] text-[#2D3B36] hover:border-[#1B6B50]' }}">
                    {{ $item['short_title'] }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Header --}}
    <div class="max-w-3xl mb-8">
        <span class="inline-block px-3 py-1 rounded-full bg-[#EEF4F0] text-[#1B6B50] font-mono text-xs font-semibold mb-3">
            {{ $tool['badge'] }}
        </span>
        <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#0E2A1F] tracking-tight leading-[1.12]">
            {{ $tool['title'] }}
        </h1>
        <p class="text-[#5C6F66] text-sm sm:text-base mt-2.5 leading-relaxed">
            {{ $tool['summary'] }}
        </p>
    </div>

    {{-- Interactive Calculator Workspace --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-16">

        {{-- ================================================================= --}}
        {{-- TOOL 1: LONGEVITY TDEE, MACRO & OPTIMAL PROTEIN CALCULATOR        --}}
        {{-- ================================================================= --}}
        @if($tool['slug'] === 'protein-macro-calculator')
            <div class="lg:col-span-6 bg-white rounded-3xl border border-[#DFEAE2] p-6 sm:p-8 shadow-botanical space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-[#EEF4F0]">
                    <h2 class="font-serif text-xl font-semibold text-[#0E2A1F]">Biometric Parameters</h2>
                    <div class="inline-flex rounded-full bg-[#EEF4F0] p-0.5 border border-[#DFEAE2] text-xs font-mono">
                        <button type="button" id="tdeeImperialBtn" onclick="setTdeeUnits('imperial')" class="px-3 py-1 rounded-full bg-[#0E2A1F] text-white font-semibold cursor-pointer">Imperial (lbs/in)</button>
                        <button type="button" id="tdeeMetricBtn" onclick="setTdeeUnits('metric')" class="px-3 py-1 rounded-full text-[#5C6F66] cursor-pointer">Metric (kg/cm)</button>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="tdeeSex" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Biological Sex (BMR Constant)</label>
                        <select id="tdeeSex" onchange="calcTdeeProtein()" class="w-full bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl py-2.5 px-3 text-sm text-[#0E2A1F]">
                            <option value="male">Male (+5 kcal constant)</option>
                            <option value="female">Female (-161 kcal constant)</option>
                        </select>
                    </div>
                    <div>
                        <label for="tdeeAge" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Age (Years)</label>
                        <input type="number" id="tdeeAge" min="18" max="95" value="38" oninput="calcTdeeProtein()"
                               class="w-full bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl py-2.5 px-3.5 text-sm font-mono text-[#0E2A1F]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="tdeeWeight" id="tdeeWeightLabel" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Body Weight (lbs)</label>
                        <input type="number" id="tdeeWeight" min="75" max="400" step="1" value="168" oninput="calcTdeeProtein()"
                               class="w-full bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl py-2.5 px-3.5 text-sm font-mono text-[#0E2A1F]">
                    </div>
                    <div>
                        <label for="tdeeHeight" id="tdeeHeightLabel" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Height (inches)</label>
                        <input type="number" id="tdeeHeight" min="48" max="90" step="0.5" value="69" oninput="calcTdeeProtein()"
                               class="w-full bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl py-2.5 px-3.5 text-sm font-mono text-[#0E2A1F]">
                    </div>
                </div>

                <div>
                    <label for="tdeeActivity" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Weekly Movement &amp; Training Load</label>
                    <select id="tdeeActivity" onchange="calcTdeeProtein()" class="w-full bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl py-2.5 px-3 text-sm text-[#0E2A1F]">
                        <option value="1.2">Sedentary Desk Routine (&lt; 4,000 steps/day)</option>
                        <option value="1.375">Lightly Active (1–2 workouts or 7,000 steps/day)</option>
                        <option value="1.55" selected>Moderately Active (3–4 Zone-2 / Resistance sessions)</option>
                        <option value="1.725">Highly Active (5–6 structured training sessions)</option>
                    </select>
                </div>

                <div>
                    <label for="tdeeGoal" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Primary Metabolic Objective</label>
                    <select id="tdeeGoal" onchange="calcTdeeProtein()" class="w-full bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl py-2.5 px-3 text-sm text-[#0E2A1F]">
                        <option value="maintenance" selected>Longevity Maintenance &amp; Lean Mass Preservation</option>
                        <option value="recomp">Gentle Adipose Loss (-15% kcal, High Muscle Retention)</option>
                        <option value="hypertrophy">Lean Skeletal Muscle Accretion (+10% kcal)</option>
                    </select>
                </div>
            </div>

            <div class="lg:col-span-6 bg-[#EEF4F0] rounded-3xl border border-[#DFEAE2] p-6 sm:p-8 space-y-6">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="text-xs font-mono font-semibold text-[#1B6B50] block">DAILY TARGET ESTIMATE</span>
                        <h2 class="font-serif text-2xl font-semibold text-[#0E2A1F]">Personalized Energy &amp; Protein Output</h2>
                    </div>
                    <span id="tdeeBmrBadge" class="font-mono text-xs bg-white px-3 py-1 rounded-full border border-[#DFEAE2] text-[#0E2A1F]">BMR: 1,715 kcal</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-white rounded-2xl border border-[#DFEAE2] p-5">
                        <span class="text-xs text-[#5C6F66] block">Target Daily Intake</span>
                        <span id="tdeeCaloriesOut" class="font-mono text-3xl font-bold text-[#0E2A1F] mt-1 block">2,658 kcal</span>
                        <span id="tdeeMaintenanceNote" class="text-[11px] text-[#5C6F66] mt-1 block">Matches estimated TDEE</span>
                    </div>
                    <div class="bg-[#0E2A1F] text-white rounded-2xl p-5">
                        <span class="text-xs text-[#DFEAE2]/80 block">Optimal Longevity Protein</span>
                        <span id="tdeeProteinOut" class="font-mono text-3xl font-bold text-white mt-1 block">137 g/day</span>
                        <span id="tdeeProteinRangeOut" class="font-mono text-[11px] text-[#EEF4F0]/80 mt-1 block">Clinical range: 122–168 g/day</span>
                    </div>
                </div>

                {{-- Leucine Threshold Per-Meal Bar --}}
                <div class="bg-white rounded-2xl border border-[#DFEAE2] p-5 space-y-3">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-semibold text-[#0E2A1F]">Per-Meal Leucine Distribution (3 Meals + 1 Protein Anchor)</span>
                        <span id="tdeePerMealOut" class="font-mono font-semibold text-[#1B6B50]">~38 g / meal</span>
                    </div>
                    <div class="w-full h-3 rounded-full bg-[#EEF4F0] overflow-hidden flex gap-0.5">
                        <div class="h-full bg-[#1B6B50] w-1/3 rounded-l-full"></div>
                        <div class="h-full bg-[#1B6B50] w-1/3"></div>
                        <div class="h-full bg-[#0E2A1F] w-1/3 rounded-r-full"></div>
                    </div>
                    <div class="grid grid-cols-3 gap-2 pt-1 text-center font-mono text-xs">
                        <div class="p-2 rounded-lg bg-[#F7F9F7]">
                            <span class="text-[10px] text-[#5C6F66] block">PROTEIN</span>
                            <span id="macroProtG" class="font-semibold text-[#0E2A1F]">137g</span>
                        </div>
                        <div class="p-2 rounded-lg bg-[#F7F9F7]">
                            <span class="text-[10px] text-[#5C6F66] block">DIETARY FAT</span>
                            <span id="macroFatG" class="font-semibold text-[#0E2A1F]">88g</span>
                        </div>
                        <div class="p-2 rounded-lg bg-[#F7F9F7]">
                            <span class="text-[10px] text-[#5C6F66] block">CARBOHYDRATES</span>
                            <span id="macroCarbG" class="font-semibold text-[#0E2A1F]">328g</span>
                        </div>
                    </div>
                </div>

                <p class="text-xs text-[#5C6F66] leading-relaxed">
                    <strong>Educational wellness estimator only — not a substitute for professional medical diagnosis.</strong> Individuals with chronic kidney disease (CKD stages 3–5) should consult a nephrologist or renal dietitian before increasing dietary protein.
                </p>
            </div>

        {{-- ================================================================= --}}
        {{-- TOOL 2: CIRCADIAN SLEEP CYCLE & CAFFEINE CUTOFF PLANNER           --}}
        {{-- ================================================================= --}}
        @elseif($tool['slug'] === 'sleep-cycle-planner')
            <div class="lg:col-span-5 bg-white rounded-3xl border border-[#DFEAE2] p-6 sm:p-8 shadow-botanical space-y-5">
                <h2 class="font-serif text-xl font-semibold text-[#0E2A1F] pb-3 border-b border-[#EEF4F0]">
                    Circadian Anchor Inputs
                </h2>

                <div>
                    <label for="sleepWakeTime" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Target Morning Wake-Up Time</label>
                    <input type="time" id="sleepWakeTime" value="06:30" oninput="calcSleepPlanner()"
                           class="w-full bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl py-2.5 px-3.5 text-base font-mono text-[#0E2A1F]">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="sleepLatency" class="text-xs font-semibold text-[#0E2A1F]">Average Sleep Onset Latency</label>
                        <span id="sleepLatencyOut" class="font-mono text-xs font-semibold text-[#1B6B50]">15 min</span>
                    </div>
                    <input type="range" id="sleepLatency" min="5" max="40" step="5" value="15" oninput="calcSleepPlanner()"
                           class="w-full accent-[#1B6B50] cursor-pointer">
                </div>

                <div>
                    <label for="caffeineSensitivity" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">CYP1A2 Caffeine Metabolism Profile</label>
                    <select id="caffeineSensitivity" onchange="calcSleepPlanner()" class="w-full bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl py-2.5 px-3 text-sm text-[#0E2A1F]">
                        <option value="9">Standard Metabolizer (9-hour pre-bed cutoff)</option>
                        <option value="11">Slow Metabolizer / Deep-Sleep Sensitive (11-hour cutoff)</option>
                        <option value="8">Fast Metabolizer (8-hour minimum cutoff)</option>
                    </select>
                </div>
            </div>

            <div class="lg:col-span-7 bg-[#EEF4F0] rounded-3xl border border-[#DFEAE2] p-6 sm:p-8 space-y-5">
                <span class="text-xs font-mono font-semibold text-[#1B6B50] block">CIRCADIAN PROTOCOL TIMELINE</span>
                <h2 class="font-serif text-2xl font-semibold text-[#0E2A1F]">Optimal Lights-Out &amp; Cutoff Windows</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-[#0E2A1F] text-white rounded-2xl p-5">
                        <span class="text-xs text-[#DFEAE2]/80 block">5 Full Ultradian Cycles (7.5 hrs)</span>
                        <span id="sleep5CycleOut" class="font-mono text-3xl font-bold text-white mt-1 block">10:45 PM</span>
                        <span class="text-[11px] text-[#EEF4F0]/75 mt-1 block">Recommended adult restorative target</span>
                    </div>
                    <div class="bg-white rounded-2xl border border-[#DFEAE2] p-5">
                        <span class="text-xs text-[#5C6F66] block">6 Full Ultradian Cycles (9.0 hrs)</span>
                        <span id="sleep6CycleOut" class="font-mono text-3xl font-bold text-[#0E2A1F] mt-1 block">09:15 PM</span>
                        <span class="text-[11px] text-[#5C6F66] mt-1 block">High athletic load / sleep debt recovery</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="bg-white rounded-2xl border border-[#DFEAE2] p-4">
                        <span class="font-mono text-[10.5px] text-[#1B6B50] font-semibold block">MORNING LIGHT ANCHOR</span>
                        <span id="sleepSunlightOut" class="font-mono text-base font-bold text-[#0E2A1F] mt-1 block">06:30–07:15 AM</span>
                        <span class="text-[11px] text-[#5C6F66] mt-0.5 block">10 min outdoor daylight</span>
                    </div>
                    <div class="bg-white rounded-2xl border border-[#DFEAE2] p-4">
                        <span class="font-mono text-[10.5px] text-[#C85A32] font-semibold block">FINAL CAFFEINE CUTOFF</span>
                        <span id="sleepCaffeineOut" class="font-mono text-base font-bold text-[#0E2A1F] mt-1 block">01:45 PM</span>
                        <span class="text-[11px] text-[#5C6F66] mt-0.5 block">Protects slow-wave N3 depth</span>
                    </div>
                    <div class="bg-white rounded-2xl border border-[#DFEAE2] p-4">
                        <span class="font-mono text-[10.5px] text-[#0E2A1F] font-semibold block">LAST FULL MEAL</span>
                        <span id="sleepMealOut" class="font-mono text-base font-bold text-[#0E2A1F] mt-1 block">07:45 PM</span>
                        <span class="text-[11px] text-[#5C6F66] mt-0.5 block">3-hr nocturnal RHR buffer</span>
                    </div>
                </div>

                <p class="text-xs text-[#5C6F66] leading-relaxed">
                    <strong>Educational wellness estimator only — not a substitute for professional medical diagnosis.</strong> Persistent insomnia, witnessed sleep apnea, or daytime somnolence warrants evaluation by a board-certified sleep physician.
                </p>
            </div>

        {{-- ================================================================= --}}
        {{-- TOOL 3: PRECISION HYDRATION & ELECTROLYTE SWEAT CALCULATOR        --}}
        {{-- ================================================================= --}}
        @elseif($tool['slug'] === 'hydration-electrolyte-calculator')
            <div class="lg:col-span-5 bg-white rounded-3xl border border-[#DFEAE2] p-6 sm:p-8 shadow-botanical space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-[#EEF4F0]">
                    <h2 class="font-serif text-xl font-semibold text-[#0E2A1F]">Fluid &amp; Sweat Inputs</h2>
                    <div class="inline-flex rounded-full bg-[#EEF4F0] p-0.5 border border-[#DFEAE2] text-xs font-mono">
                        <button type="button" id="hydImperialBtn" onclick="setHydUnits('imperial')" class="px-3 py-1 rounded-full bg-[#0E2A1F] text-white font-semibold cursor-pointer">lbs</button>
                        <button type="button" id="hydMetricBtn" onclick="setHydUnits('metric')" class="px-3 py-1 rounded-full text-[#5C6F66] cursor-pointer">kg</button>
                    </div>
                </div>

                <div>
                    <label for="hydWeight" id="hydWeightLabel" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Body Weight (lbs)</label>
                    <input type="number" id="hydWeight" min="75" max="380" value="165" oninput="calcHydration()"
                           class="w-full bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl py-2.5 px-3.5 text-sm font-mono text-[#0E2A1F]">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="hydExerciseMin" class="text-xs font-semibold text-[#0E2A1F]">Active Exercise / Sauna Duration</label>
                        <span id="hydExerciseOut" class="font-mono text-xs font-semibold text-[#1B6B50]">45 min</span>
                    </div>
                    <input type="range" id="hydExerciseMin" min="0" max="150" step="15" value="45" oninput="calcHydration()"
                           class="w-full accent-[#1B6B50] cursor-pointer">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="hydClimate" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Ambient Heat</label>
                        <select id="hydClimate" onchange="calcHydration()" class="w-full bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl py-2.5 px-3 text-sm text-[#0E2A1F]">
                            <option value="1.0" selected>Temperate Indoor / Mild</option>
                            <option value="1.25">Warm Summer (75–85°F)</option>
                            <option value="1.5">Hot / Humid / Sauna</option>
                        </select>
                    </div>
                    <div>
                        <label for="hydSweatType" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Sweat Sodium Concentration</label>
                        <select id="hydSweatType" onchange="calcHydration()" class="w-full bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl py-2.5 px-3 text-sm text-[#0E2A1F]">
                            <option value="700">Light Sweater (~700 mg/L)</option>
                            <option value="950" selected>Average (~950 mg/L)</option>
                            <option value="1300">Salty Sweater (~1,300 mg/L)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 bg-[#EEF4F0] rounded-3xl border border-[#DFEAE2] p-6 sm:p-8 space-y-5">
                <span class="text-xs font-mono font-semibold text-[#1B6B50] block">DAILY FLUID &amp; ELECTROLYTE PROTOCOL</span>
                <h2 class="font-serif text-2xl font-semibold text-[#0E2A1F]">Replenishment Targets</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-[#0E2A1F] text-white rounded-2xl p-5">
                        <span class="text-xs text-[#DFEAE2]/80 block">Total Daily Water Target</span>
                        <span id="hydLitersOut" class="font-mono text-3xl font-bold text-white mt-1 block">3.3 L / day</span>
                        <span id="hydOuncesOut" class="font-mono text-xs text-[#EEF4F0]/80 mt-1 block">~112 fl oz total fluids</span>
                    </div>
                    <div class="bg-white rounded-2xl border border-[#DFEAE2] p-5">
                        <span class="text-xs text-[#5C6F66] block">Workout Sweat Replacement</span>
                        <span id="hydSweatLossOut" class="font-mono text-3xl font-bold text-[#1B6B50] mt-1 block">+0.68 L</span>
                        <span class="text-xs text-[#5C6F66] mt-1 block">Sip before &amp; during training</span>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div class="bg-white rounded-2xl border border-[#DFEAE2] p-4">
                        <span class="font-mono text-[10.5px] text-[#5C6F66] block">SWEAT + BASE SODIUM</span>
                        <span id="hydSodiumOut" class="font-mono text-lg font-bold text-[#0E2A1F] mt-1 block">2,650 mg</span>
                        <span class="text-[11px] text-[#1B6B50] block">Includes training loss</span>
                    </div>
                    <div class="bg-white rounded-2xl border border-[#DFEAE2] p-4">
                        <span class="font-mono text-[10.5px] text-[#5C6F66] block">DIETARY POTASSIUM</span>
                        <span id="hydPotassiumOut" class="font-mono text-lg font-bold text-[#0E2A1F] mt-1 block">3,630 mg</span>
                        <span class="text-[11px] text-[#5C6F66] block">Whole foods + electrolytes</span>
                    </div>
                    <div class="bg-white rounded-2xl border border-[#DFEAE2] p-4">
                        <span class="font-mono text-[10.5px] text-[#5C6F66] block">ELEMENTAL MAGNESIUM</span>
                        <span id="hydMagnesiumOut" class="font-mono text-lg font-bold text-[#0E2A1F] mt-1 block">380 mg</span>
                        <span class="text-[11px] text-[#5C6F66] block">Diet + evening chelate</span>
                    </div>
                </div>

                <p class="text-xs text-[#5C6F66] leading-relaxed">
                    <strong>Educational wellness estimator only — not a substitute for professional medical diagnosis.</strong> Individuals with salt-sensitive hypertension, heart failure, or kidney disease must follow physician-prescribed sodium and fluid limits.
                </p>
            </div>

        {{-- ================================================================= --}}
        {{-- TOOL 4: CARDIOMETABOLIC WAIST-TO-HEIGHT RATIO (WHtR) & BMI        --}}
        {{-- ================================================================= --}}
        @else
            <div class="lg:col-span-5 bg-white rounded-3xl border border-[#DFEAE2] p-6 sm:p-8 shadow-botanical space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-[#EEF4F0]">
                    <h2 class="font-serif text-xl font-semibold text-[#0E2A1F]">Anthropometric Inputs</h2>
                    <div class="inline-flex rounded-full bg-[#EEF4F0] p-0.5 border border-[#DFEAE2] text-xs font-mono">
                        <button type="button" id="whtrImperialBtn" onclick="setWhtrUnits('imperial')" class="px-3 py-1 rounded-full bg-[#0E2A1F] text-white font-semibold cursor-pointer">in / lbs</button>
                        <button type="button" id="whtrMetricBtn" onclick="setWhtrUnits('metric')" class="px-3 py-1 rounded-full text-[#5C6F66] cursor-pointer">cm / kg</button>
                    </div>
                </div>

                <div>
                    <label for="whtrHeight" id="whtrHeightLabel" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Standing Height (inches)</label>
                    <input type="number" id="whtrHeight" min="48" max="220" step="0.5" value="69" oninput="calcWhtr()"
                           class="w-full bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl py-2.5 px-3.5 text-sm font-mono text-[#0E2A1F]">
                </div>

                <div>
                    <label for="whtrWaist" id="whtrWaistLabel" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Waist Circumference at Umbilicus (inches)</label>
                    <input type="number" id="whtrWaist" min="20" max="170" step="0.25" value="32.5" oninput="calcWhtr()"
                           class="w-full bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl py-2.5 px-3.5 text-sm font-mono text-[#0E2A1F]">
                </div>

                <div>
                    <label for="whtrWeight" id="whtrWeightLabel" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Body Weight (lbs)</label>
                    <input type="number" id="whtrWeight" min="75" max="400" step="1" value="165" oninput="calcWhtr()"
                           class="w-full bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl py-2.5 px-3.5 text-sm font-mono text-[#0E2A1F]">
                </div>
            </div>

            <div class="lg:col-span-7 bg-[#EEF4F0] rounded-3xl border border-[#DFEAE2] p-6 sm:p-8 space-y-5">
                <span class="text-xs font-mono font-semibold text-[#1B6B50] block">VISCERAL &amp; ANTHROPOMETRIC SPECTRUM</span>
                <h2 class="font-serif text-2xl font-semibold text-[#0E2A1F]">WHtR &amp; BMI Clinical Readout</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-[#0E2A1F] text-white rounded-2xl p-5">
                        <span class="text-xs text-[#DFEAE2]/80 block">Waist-to-Height Ratio (WHtR)</span>
                        <span id="whtrValueOut" class="font-mono text-3xl font-bold text-white mt-1 block">0.47</span>
                        <span id="whtrStatusOut" class="text-xs text-[#EEF4F0] font-medium mt-1 block">Optimal Cardiometabolic Range (&lt; 0.50)</span>
                    </div>
                    <div class="bg-white rounded-2xl border border-[#DFEAE2] p-5">
                        <span class="text-xs text-[#5C6F66] block">Body Mass Index (BMI)</span>
                        <span id="whtrBmiOut" class="font-mono text-3xl font-bold text-[#0E2A1F] mt-1 block">24.4 kg/m²</span>
                        <span id="whtrBmiNoteOut" class="text-xs text-[#5C6F66] mt-1 block">Standard Reference Range (18.5–24.9)</span>
                    </div>
                </div>

                {{-- Spectrum Bar --}}
                <div class="bg-white rounded-2xl border border-[#DFEAE2] p-5 space-y-2.5">
                    <div class="flex items-center justify-between text-xs font-mono">
                        <span class="text-[#5C6F66]">0.38 Lean</span>
                        <span class="text-[#1B6B50] font-semibold">0.50 Longevity Threshold</span>
                        <span class="text-[#C85A32]">0.60+ Elevated</span>
                    </div>
                    <div class="relative w-full h-3.5 rounded-full bg-gradient-to-r from-[#EEF4F0] via-[#1B6B50] to-[#C85A32]">
                        <div id="whtrMarker" class="absolute top-1/2 -translate-y-1/2 w-4 h-4 rounded-full bg-[#0E2A1F] border-2 border-white shadow" style="left: 42%;"></div>
                    </div>
                    <p id="whtrInterpretation" class="text-xs text-[#2D3B36] pt-1 leading-relaxed">
                        NICE (UK) and preventive cardiology guidelines recommend keeping waist circumference strictly below half your height (`WHtR < 0.50`) to minimize visceral adipose insulin resistance.
                    </p>
                </div>

                <p class="text-xs text-[#5C6F66] leading-relaxed">
                    <strong>Educational wellness estimator only — not a substitute for professional medical diagnosis.</strong> Pair anthropometric screening with fasting ApoB, HbA1c, fasting insulin, and blood pressure panels via your physician.
                </p>
            </div>
        @endif
    </div>

    {{-- Smart Conversion Bridge: Matched Evidence-Graded Articles + Lab-Verified Offers --}}
    <section class="border-t border-[#DFEAE2] pt-12">
        <div class="mb-8">
            <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-[#0E2A1F]">
                Matched Clinical Protocols &amp; Lab-Verified Support
            </h2>
            <p class="text-sm text-[#5C6F66] mt-1">
                Evidence-graded reading and third-party COA-tested formulations aligned with this calculator.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                @foreach($recommendedPosts as $post)
                    @include('posts._card', ['post' => $post])
                @endforeach
            </div>
            <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                @foreach($recommendedDeals as $deal)
                    @include('deals._card', ['deal' => $deal])
                @endforeach
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script>
let tdeeUnit = 'imperial';
let hydUnit = 'imperial';
let whtrUnit = 'imperial';

function setTdeeUnits(mode) {
    if (tdeeUnit === mode) return;
    const wEl = document.getElementById('tdeeWeight');
    const hEl = document.getElementById('tdeeHeight');
    if (mode === 'metric') {
        wEl.value = Math.round(parseFloat(wEl.value) * 0.453592);
        hEl.value = Math.round(parseFloat(hEl.value) * 2.54);
        document.getElementById('tdeeWeightLabel').textContent = 'Body Weight (kg)';
        document.getElementById('tdeeHeightLabel').textContent = 'Height (cm)';
        document.getElementById('tdeeMetricBtn').className = 'px-3 py-1 rounded-full bg-[#0E2A1F] text-white font-semibold cursor-pointer';
        document.getElementById('tdeeImperialBtn').className = 'px-3 py-1 rounded-full text-[#5C6F66] cursor-pointer';
    } else {
        wEl.value = Math.round(parseFloat(wEl.value) / 0.453592);
        hEl.value = (parseFloat(hEl.value) / 2.54).toFixed(1);
        document.getElementById('tdeeWeightLabel').textContent = 'Body Weight (lbs)';
        document.getElementById('tdeeHeightLabel').textContent = 'Height (inches)';
        document.getElementById('tdeeImperialBtn').className = 'px-3 py-1 rounded-full bg-[#0E2A1F] text-white font-semibold cursor-pointer';
        document.getElementById('tdeeMetricBtn').className = 'px-3 py-1 rounded-full text-[#5C6F66] cursor-pointer';
    }
    tdeeUnit = mode;
    calcTdeeProtein();
}

function calcTdeeProtein() {
    const sexEl = document.getElementById('tdeeSex');
    if (!sexEl) return;
    const sex = sexEl.value;
    const age = Math.max(18, parseFloat(document.getElementById('tdeeAge').value) || 35);
    const rawW = Math.max(35, parseFloat(document.getElementById('tdeeWeight').value) || 75);
    const rawH = Math.max(48, parseFloat(document.getElementById('tdeeHeight').value) || 68);
    const mult = parseFloat(document.getElementById('tdeeActivity').value) || 1.55;
    const goal = document.getElementById('tdeeGoal').value;

    const kg = tdeeUnit === 'imperial' ? rawW * 0.453592 : rawW;
    const cm = tdeeUnit === 'imperial' ? rawH * 2.54 : rawH;

    const bmr = Math.round((10 * kg) + (6.25 * cm) - (5 * age) + (sex === 'male' ? 5 : -161));
    const tdee = Math.round(bmr * mult);
    let targetKcal = tdee;
    let note = 'Matches estimated TDEE (' + tdee.toLocaleString() + ' kcal)';
    let protFactor = 1.8;

    if (goal === 'recomp') {
        targetKcal = Math.round(tdee * 0.85);
        note = '15% deficit below ' + tdee.toLocaleString() + ' kcal TDEE';
        protFactor = 2.0;
    } else if (goal === 'hypertrophy') {
        targetKcal = Math.round(tdee * 1.10);
        note = '10% surplus above ' + tdee.toLocaleString() + ' kcal TDEE';
        protFactor = 1.9;
    }

    const protG = Math.round(kg * protFactor);
    const minProt = Math.round(kg * 1.6);
    const maxProt = Math.round(kg * 2.2);
    const fatG = Math.round((targetKcal * 0.30) / 9);
    const carbG = Math.max(50, Math.round((targetKcal - (protG * 4) - (fatG * 9)) / 4));

    document.getElementById('tdeeBmrBadge').textContent = 'BMR: ' + bmr.toLocaleString() + ' kcal';
    document.getElementById('tdeeCaloriesOut').textContent = targetKcal.toLocaleString() + ' kcal';
    document.getElementById('tdeeMaintenanceNote').textContent = note;
    document.getElementById('tdeeProteinOut').textContent = protG + ' g/day';
    document.getElementById('tdeeProteinRangeOut').textContent = 'Clinical range: ' + minProt + '–' + maxProt + ' g/day';
    document.getElementById('tdeePerMealOut').textContent = '~' + Math.round(protG / 3.5) + ' g / meal';
    document.getElementById('macroProtG').textContent = protG + 'g';
    document.getElementById('macroFatG').textContent = fatG + 'g';
    document.getElementById('macroCarbG').textContent = carbG + 'g';
}

function formatMinutesTo12h(totalMins) {
    let m = ((totalMins % 1440) + 1440) % 1440;
    const hrs24 = Math.floor(m / 60);
    const mins = m % 60;
    const suffix = hrs24 >= 12 ? 'PM' : 'AM';
    const hrs12 = hrs24 % 12 || 12;
    return String(hrs12).padStart(2, '0') + ':' + String(mins).padStart(2, '0') + ' ' + suffix;
}

function calcSleepPlanner() {
    const wakeEl = document.getElementById('sleepWakeTime');
    if (!wakeEl) return;
    const parts = (wakeEl.value || '06:30').split(':');
    const wakeMins = (parseInt(parts[0], 10) * 60) + parseInt(parts[1] || 0, 10);
    const latency = parseInt(document.getElementById('sleepLatency').value, 10) || 15;
    const caffHours = parseInt(document.getElementById('caffeineSensitivity').value, 10) || 9;

    document.getElementById('sleepLatencyOut').textContent = latency + ' min';

    const bed5 = wakeMins - (5 * 90) - latency;
    const bed6 = wakeMins - (6 * 90) - latency;
    const caffCutoff = bed5 - (caffHours * 60);
    const mealCutoff = bed5 - 180;

    document.getElementById('sleep5CycleOut').textContent = formatMinutesTo12h(bed5);
    document.getElementById('sleep6CycleOut').textContent = formatMinutesTo12h(bed6);
    document.getElementById('sleepSunlightOut').textContent = formatMinutesTo12h(wakeMins) + '–' + formatMinutesTo12h(wakeMins + 45);
    document.getElementById('sleepCaffeineOut').textContent = formatMinutesTo12h(caffCutoff);
    document.getElementById('sleepMealOut').textContent = formatMinutesTo12h(mealCutoff);
}

function setHydUnits(mode) {
    if (hydUnit === mode) return;
    const wEl = document.getElementById('hydWeight');
    if (mode === 'metric') {
        wEl.value = Math.round(parseFloat(wEl.value) * 0.453592);
        document.getElementById('hydWeightLabel').textContent = 'Body Weight (kg)';
        document.getElementById('hydMetricBtn').className = 'px-3 py-1 rounded-full bg-[#0E2A1F] text-white font-semibold cursor-pointer';
        document.getElementById('hydImperialBtn').className = 'px-3 py-1 rounded-full text-[#5C6F66] cursor-pointer';
    } else {
        wEl.value = Math.round(parseFloat(wEl.value) / 0.453592);
        document.getElementById('hydWeightLabel').textContent = 'Body Weight (lbs)';
        document.getElementById('hydImperialBtn').className = 'px-3 py-1 rounded-full bg-[#0E2A1F] text-white font-semibold cursor-pointer';
        document.getElementById('hydMetricBtn').className = 'px-3 py-1 rounded-full text-[#5C6F66] cursor-pointer';
    }
    hydUnit = mode;
    calcHydration();
}

function calcHydration() {
    const wEl = document.getElementById('hydWeight');
    if (!wEl) return;
    const rawW = Math.max(35, parseFloat(wEl.value) || 75);
    const exMin = parseFloat(document.getElementById('hydExerciseMin').value) || 0;
    const climate = parseFloat(document.getElementById('hydClimate').value) || 1.0;
    const sweatConc = parseFloat(document.getElementById('hydSweatType').value) || 950;

    document.getElementById('hydExerciseOut').textContent = exMin + ' min';

    const kg = hydUnit === 'imperial' ? rawW * 0.453592 : rawW;
    const baseLiters = kg * 0.035;
    const sweatLiters = (exMin / 60) * 0.9 * climate;
    const totalLiters = baseLiters + sweatLiters;
    const flOz = Math.round(totalLiters * 33.814);

    const sodiumMg = Math.round(1900 + (sweatLiters * sweatConc));
    const potassiumMg = Math.round(3400 + (sweatLiters * 250));
    const magnesiumMg = Math.round(Math.min(480, (kg * 4.8) + (sweatLiters * 25)));

    document.getElementById('hydLitersOut').textContent = totalLiters.toFixed(1) + ' L / day';
    document.getElementById('hydOuncesOut').textContent = '~' + flOz + ' fl oz total fluids';
    document.getElementById('hydSweatLossOut').textContent = '+' + sweatLiters.toFixed(2) + ' L';
    document.getElementById('hydSodiumOut').textContent = sodiumMg.toLocaleString() + ' mg';
    document.getElementById('hydPotassiumOut').textContent = potassiumMg.toLocaleString() + ' mg';
    document.getElementById('hydMagnesiumOut').textContent = magnesiumMg + ' mg';
}

function setWhtrUnits(mode) {
    if (whtrUnit === mode) return;
    const hEl = document.getElementById('whtrHeight');
    const waistEl = document.getElementById('whtrWaist');
    const wEl = document.getElementById('whtrWeight');

    if (mode === 'metric') {
        hEl.value = Math.round(parseFloat(hEl.value) * 2.54);
        waistEl.value = (parseFloat(waistEl.value) * 2.54).toFixed(1);
        wEl.value = Math.round(parseFloat(wEl.value) * 0.453592);
        document.getElementById('whtrHeightLabel').textContent = 'Standing Height (cm)';
        document.getElementById('whtrWaistLabel').textContent = 'Waist Circumference at Umbilicus (cm)';
        document.getElementById('whtrWeightLabel').textContent = 'Body Weight (kg)';
        document.getElementById('whtrMetricBtn').className = 'px-3 py-1 rounded-full bg-[#0E2A1F] text-white font-semibold cursor-pointer';
        document.getElementById('whtrImperialBtn').className = 'px-3 py-1 rounded-full text-[#5C6F66] cursor-pointer';
    } else {
        hEl.value = (parseFloat(hEl.value) / 2.54).toFixed(1);
        waistEl.value = (parseFloat(waistEl.value) / 2.54).toFixed(1);
        wEl.value = Math.round(parseFloat(wEl.value) / 0.453592);
        document.getElementById('whtrHeightLabel').textContent = 'Standing Height (inches)';
        document.getElementById('whtrWaistLabel').textContent = 'Waist Circumference at Umbilicus (inches)';
        document.getElementById('whtrWeightLabel').textContent = 'Body Weight (lbs)';
        document.getElementById('whtrImperialBtn').className = 'px-3 py-1 rounded-full bg-[#0E2A1F] text-white font-semibold cursor-pointer';
        document.getElementById('whtrMetricBtn').className = 'px-3 py-1 rounded-full text-[#5C6F66] cursor-pointer';
    }
    whtrUnit = mode;
    calcWhtr();
}

function calcWhtr() {
    const hEl = document.getElementById('whtrHeight');
    if (!hEl) return;
    const rawH = Math.max(40, parseFloat(hEl.value) || 69);
    const rawWaist = Math.max(18, parseFloat(document.getElementById('whtrWaist').value) || 32.5);
    const rawW = Math.max(35, parseFloat(document.getElementById('whtrWeight').value) || 165);

    const whtr = rawWaist / rawH;
    const heightM = (whtrUnit === 'imperial' ? rawH * 2.54 : rawH) / 100;
    const weightKg = whtrUnit === 'imperial' ? rawW * 0.453592 : rawW;
    const bmi = weightKg / (heightM * heightM);

    document.getElementById('whtrValueOut').textContent = whtr.toFixed(2);
    document.getElementById('whtrBmiOut').textContent = bmi.toFixed(1) + ' kg/m²';

    let status = 'Optimal Cardiometabolic Range (< 0.50)';
    if (whtr < 0.40) {
        status = 'Slender / Low Central Mass (< 0.40)';
    } else if (whtr >= 0.50 && whtr < 0.60) {
        status = 'Increased Central Adiposity (0.50–0.59)';
    } else if (whtr >= 0.60) {
        status = 'Elevated Cardiometabolic Attention (>= 0.60)';
    }
    document.getElementById('whtrStatusOut').textContent = status;

    let bmiNote = 'Standard Reference Range (18.5–24.9)';
    if (bmi < 18.5) bmiNote = 'Underweight BMI (< 18.5)';
    else if (bmi >= 25 && bmi < 30 && whtr < 0.50) bmiNote = 'Athletic / Lean-Mass Elevated BMI with Healthy WHtR';
    else if (bmi >= 25 && bmi < 30) bmiNote = 'Overweight BMI Range (25.0–29.9)';
    else if (bmi >= 30) bmiNote = 'Obesity BMI Classification (>= 30.0)';
    document.getElementById('whtrBmiNoteOut').textContent = bmiNote;

    const pct = Math.min(96, Math.max(4, ((whtr - 0.36) / 0.30) * 100));
    document.getElementById('whtrMarker').style.left = pct + '%';
}

document.addEventListener('DOMContentLoaded', function () {
    calcTdeeProtein();
    calcSleepPlanner();
    calcHydration();
    calcWhtr();
});
</script>
@endpush
@endsection
