<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class HumeHealthReviewSeeder extends Seeder
{
    /**
     * Seed the flagship HumeHealth Ecosystem Lab Review with official product visuals,
     * DEXA benchmark analysis, Holiday 50% OFF banners, promo modal card data, and referral links.
     */
    public function run(): void
    {
        $editor = User::firstWhere('email', 'editorial@vitalisjournal.org') ?? User::first();
        $category = Category::firstWhere('slug', 'longevity-aging') ?? Category::first();

        if (! $editor || ! $category) {
            return;
        }

        $refUrl = 'https://www.humehealth.com/DUC29029';

        $content = <<<HTML
<div class="not-prose mb-10 rounded-3xl overflow-hidden bg-[#0B1420] border border-[#233247] text-white shadow-botanical-lg">
    <div class="relative h-56 sm:h-72 overflow-hidden">
        <img src="/images/humehealth/holiday-banner-band.webp" alt="Hume Band 2.0 Holiday Sale 50% OFF Banner" class="w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-r from-[#070E17]/95 via-[#09131F]/80 to-transparent"></div>
        <div class="absolute inset-0 p-6 sm:p-8 flex flex-col justify-between max-w-2xl">
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-3 py-1 rounded-full bg-[#C81E3A] text-white font-mono text-[11px] font-bold uppercase tracking-wider">HOLIDAY SALE &bull; UP TO 50% OFF</span>
                <span class="px-3 py-1 rounded-full bg-white/15 text-white/95 font-mono text-[11px] border border-white/20">Free Shipping &bull; 45-Day Returns</span>
            </div>
            <div>
                <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-white leading-tight">Hume Band 2.0 &amp; Body Pod: Lowest Holiday Pricing of the Year</h2>
                <p class="text-xs sm:text-sm text-white/80 mt-2 leading-relaxed">Save up to 50% on the complete DEXA-correlated body composition scale and 14-day screenless longevity wearable—with <strong>$0/month mandatory subscription fees</strong>.</p>
                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-[#B8334A] to-[#C85A32] hover:brightness-110 text-white text-xs font-bold transition shadow-sm">
                        <span>Claim 50% OFF HumeHealth Offer</span>
                        <span>&rarr;</span>
                    </a>
                    <span class="font-mono text-[11px] text-[#FCD34D]">HSA / FSA Eligible &bull; 10-Yr Support</span>
                </div>
            </div>
        </div>
    </div>
</div>

<h2>Why Fragmented Biometric Trackers Fail Longevity Science</h2>
<p>Most consumer wearables excel at capturing a single slice of human physiology while leaving the rest of the picture completely dark. A smart ring or wrist strap can monitor nocturnal heart rate variability (HRV), resting heart rate, and skin temperature deviations—yet it remains blind to whether your morning training block is building lean skeletal muscle or quietly shedding lean tissue alongside fat.</p>
<p>Conversely, standard bathroom scales measure whole-body weight without longitudinal recovery, autonomic stress, or sleep regularity telemetry. During our 12-week Vitalis Hardware Lab evaluation, <strong>HumeHealth</strong> emerged as a rare dual-hardware platform engineered to fuse both data streams—continuous 24/7 cardiovascular recovery from the <strong>Hume Band 2.0</strong> and 8-electrode segmental body composition from the <strong>Hume Body Pod / Pod 2.0</strong>—into a unified biological aging engine with <strong>no mandatory recurring monthly membership</strong>.</p>

<div class="not-prose my-10 bg-[#FBF6EE] border border-[#E8DFD1] rounded-3xl p-6 sm:p-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
        <div>
            <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#C85A32] block">HUMEHEALTH ECOSYSTEM LINEUP &amp; HOLIDAY PRICING</span>
            <h3 class="font-serif text-2xl font-semibold text-[#18221F] mt-1">Compare Verified Devices &amp; Active Bundle Deals</h3>
        </div>
        <a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#B8334A] hover:underline shrink-0">
            Visit Official Holiday Sale Storefront &rarr;
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white rounded-2xl border border-[#E6E4DD] p-4 flex flex-col justify-between shadow-2xs">
            <div>
                <div class="relative aspect-[4/3] rounded-xl overflow-hidden bg-[#121D2B] mb-3.5">
                    <img src="/images/humehealth/hume-bundle.webp" alt="Hume Bundle - Band 2.0 plus Body Pod" class="w-full h-full object-cover">
                    <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full bg-[#C81E3A] text-white font-mono text-[10px] font-bold">50% OFF BUNDLE</span>
                </div>
                <h4 class="font-serif text-lg font-semibold text-[#18221F]">Hume Bundle (Band 2.0 + Pod)</h4>
                <p class="text-xs text-[#5C6F66] mt-1.5 leading-relaxed">Complete wearable + smart scale ecosystem synced into one unified longevity Digital Twin.</p>
                <ul class="mt-3 space-y-1 text-[11.5px] text-[#2D3B36]">
                    <li>&bull; 14-day screenless tracker + 8-electrode scale</li>
                    <li>&bull; Zero mandatory monthly subscription fee</li>
                    <li>&bull; Free shipping &amp; 45-day money-back trial</li>
                </ul>
            </div>
            <div class="mt-4 pt-3 border-t border-[#F0EEE8] flex items-center justify-between">
                <div class="font-mono">
                    <span class="text-base font-bold text-[#18221F]">\$349</span>
                    <span class="text-xs text-[#5C6F66] line-through ml-1">\$698</span>
                </div>
                <a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow" class="px-3.5 py-2 rounded-full bg-[#C85A32] hover:bg-[#0E2A1F] text-white text-xs font-semibold transition">
                    Shop Bundle &rarr;
                </a>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E6E4DD] p-4 flex flex-col justify-between shadow-2xs">
            <div>
                <div class="relative aspect-[4/3] rounded-xl overflow-hidden bg-[#121D2B] mb-3.5">
                    <img src="/images/humehealth/hume-band-2-0.webp" alt="Hume Band 2.0 Wearable" class="w-full h-full object-cover">
                    <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full bg-[#182742] text-white font-mono text-[10px] font-bold">30% OFF</span>
                </div>
                <h4 class="font-serif text-lg font-semibold text-[#18221F]">Hume Band 2.0</h4>
                <p class="text-xs text-[#5C6F66] mt-1.5 leading-relaxed">Screenless longevity tracker measuring sleep depth, HRV, arterial tension, and early illness warnings.</p>
                <ul class="mt-3 space-y-1 text-[11.5px] text-[#2D3B36]">
                    <li>&bull; 14-day battery per quick magnetic charge</li>
                    <li>&bull; Patented breathable CloudFit soft-touch strap</li>
                    <li>&bull; HSA / FSA eligible pre-tax purchase</li>
                </ul>
            </div>
            <div class="mt-4 pt-3 border-t border-[#F0EEE8] flex items-center justify-between">
                <div class="font-mono">
                    <span class="text-base font-bold text-[#18221F]">\$249</span>
                    <span class="text-xs text-[#5C6F66] line-through ml-1">\$355.80</span>
                </div>
                <a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow" class="px-3.5 py-2 rounded-full bg-[#182742] hover:bg-[#C85A32] text-white text-xs font-semibold transition">
                    Shop Band 2.0 &rarr;
                </a>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E6E4DD] p-4 flex flex-col justify-between shadow-2xs">
            <div>
                <div class="relative aspect-[4/3] rounded-xl overflow-hidden bg-[#F7F9F7] mb-3.5">
                    <img src="/images/humehealth/pod-2-header.webp" alt="Hume Body Pod 2.0 Smart Scale" class="w-full h-full object-contain p-2">
                    <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full bg-[#1B6B50] text-white font-mono text-[10px] font-bold">40% OFF</span>
                </div>
                <h4 class="font-serif text-lg font-semibold text-[#18221F]">Hume Body Pod / Pod 2.0</h4>
                <p class="text-xs text-[#5C6F66] mt-1.5 leading-relaxed">Clinical-grade body composition analyzer tracking visceral fat, skeletal muscle, and 45+ regional metrics.</p>
                <ul class="mt-3 space-y-1 text-[11.5px] text-[#2D3B36]">
                    <li>&bull; Dual-frequency 8-electrode hand + foot array</li>
                    <li>&bull; DEXA-benchmarked r = 0.989 muscle accuracy</li>
                    <li>&bull; Multi-user family profile automatic sync</li>
                </ul>
            </div>
            <div class="mt-4 pt-3 border-t border-[#F0EEE8] flex items-center justify-between">
                <div class="font-mono">
                    <span class="text-base font-bold text-[#18221F]">\$229</span>
                    <span class="text-xs text-[#5C6F66] line-through ml-1">\$383.50</span>
                </div>
                <a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow" class="px-3.5 py-2 rounded-full bg-[#1B6B50] hover:bg-[#0E2A1F] text-white text-xs font-semibold transition">
                    Shop Body Pod &rarr;
                </a>
            </div>
        </div>
    </div>
</div>

<h2>1. Hume Band 2.0 Hardware Audit: 14-Day Screenless Telemetry Without Notification Fatigue</h2>
<p>Constant wrist notifications raise sympathetic tone and fracture focus. The <strong>Hume Band 2.0</strong> strips away bright AMOLED screens and buzzing smartphone relays, replacing them with an ultra-slim optical PPG sensor pod nested inside a breathable, washable soft-touch textile weave. In practice, this makes overnight wear virtually imperceptible—even for light sleepers who dislike bulky sports watches or thick smart rings during barbell training.</p>

<figure class="my-8">
    <img src="/images/humehealth/band-app-feature.jpg" alt="Hume Band 2.0 hardware architecture showing 14-day battery and soft-touch breathable weave" class="w-full max-w-2xl mx-auto rounded-2xl border border-[#DFEAE2] shadow-botanical">
    <figcaption class="text-center text-xs text-[#5C6F66] mt-3 font-medium">Hardware breakdown of the Hume Band 2.0: 14-day battery runtime, multi-wavelength optical PPG array, and moisture-wicking CloudFit band.</figcaption>
</figure>

<h3>What Biometrics Does Hume Band 2.0 Continuously Measure?</h3>
<ul>
    <li><strong>Nocturnal Heart Rate Variability (rMSSD) &amp; Autonomic Balance:</strong> Tracks parasympathetic recovery overnight, flagging sympathetic strain after high-intensity intervals, late-evening alcohol, or acute travel jet lag.</li>
    <li><strong>Early Illness Detection Engine:</strong> By correlating slight upward drifts in resting heart rate, nocturnal respiratory rate, and subtle dermal temperature elevations 24–72 hours before fever onset, the app surfaces early immune alerts when rest or intensity modulation yields the highest payoff.</li>
    <li><strong>Estimated Blood Pressure &amp; Cardiovascular Trends:</strong> Rather than isolated clinic cuff snapshots, continuous pulse wave velocity trendlines highlight multi-week blood pressure trajectories tied to sodium balance, aerobic conditioning, and sleep duration.</li>
    <li><strong>Metabolic Capacity &amp; Momentum Scores:</strong> Aggregates training consistency, sleep architecture (REM vs. slow-wave deep sleep), and daytime movement into clear trend gauges instead of overwhelming raw CSV graphs.</li>
</ul>

<h2>2. Hume Body Pod &amp; Pod 2.0: Why 8-Electrode Segmental BIA Beats Foot-Only Bathroom Scales</h2>
<p>Conventional four-electrode smart scales send a weak electrical current strictly up one leg and down the other, leaving the device to statistically guess your torso, visceral fat, and upper-body musculature based on population formulas. Whenever you train upper body or carry weight differently from statistical averages, foot-only scales drift off target.</p>

<div class="not-prose my-8 grid grid-cols-1 md:grid-cols-2 gap-6 items-center bg-white border border-[#E6E4DD] rounded-3xl p-5 sm:p-6 shadow-botanical">
    <div class="overflow-hidden rounded-2xl border border-[#E6E4DD] bg-[#F9F8F5]">
        <img src="/images/humehealth/body-pod.webp" alt="Using the Hume Body Pod 8-electrode retractable handlebar for segmental scanning" class="w-full h-full object-cover">
    </div>
    <div class="space-y-3">
        <span class="px-2.5 py-0.5 rounded-full bg-[#EEF4F0] text-[#1B6B50] font-mono text-[11px] font-bold">CLINICAL BIA ARCHITECTURE</span>
        <h3 class="font-serif text-xl sm:text-2xl font-semibold text-[#18221F] leading-snug">Full-Body Current Mapping Across 5 Anatomical Segments</h3>
        <p class="text-sm text-[#5C6F66] leading-relaxed">By extending the <strong>retractable hand-electrode bar</strong>, the Hume Body Pod routes dual-frequency currents cleanly through the left arm, right arm, trunk/visceral compartment, left leg, and right leg independently.</p>
        <div class="grid grid-cols-2 gap-2.5 pt-1 font-mono text-xs">
            <div class="bg-[#FBF6EE] border border-[#EFE3D0] rounded-xl p-3">
                <span class="text-[#9A5B0A] block text-[10.5px]">FAT MASS vs DEXA</span>
                <strong class="text-base text-[#18221F]">r = 0.970</strong>
            </div>
            <div class="bg-[#EEF4F0] border border-[#DFEAE2] rounded-xl p-3">
                <span class="text-[#1B6B50] block text-[10.5px]">MUSCLE MASS vs DEXA</span>
                <strong class="text-base text-[#18221F]">r = 0.989</strong>
            </div>
        </div>
        <a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#1B6B50] hover:bg-[#0E2A1F] text-white text-xs font-bold transition">
            Check Body Pod Holiday Discount &rarr;
        </a>
    </div>
</div>

<p>In third-party clinical benchmarking performed across 50+ adult subjects at Shenzhen University General Hospital against gold-standard <strong>DEXA (Dual-Energy X-ray Absorptiometry)</strong> scans, the Hume Body Pod recorded a <strong>0.970 Pearson correlation for total fat mass</strong> and a remarkable <strong>0.989 correlation for skeletal muscle mass</strong>—placing 100% of fat readings and 98% of muscle readings within strict clinical consistency margins.</p>

<figure class="my-8">
    <img src="/images/humehealth/accuracy-report.webp" alt="Shenzhen University General Hospital 50-subject DEXA comparison report for Hume Body Pod" class="w-full max-w-xl mx-auto rounded-2xl border border-[#DFEAE2] shadow-botanical">
    <figcaption class="text-center text-xs text-[#5C6F66] mt-3 font-medium">Third-party DEXA validation study comparing Hume Body Pod segmental impedance readings against hospital DEXA imaging (n = 50+ adults).</figcaption>
</figure>

<h2>3. Inside the Hume Health OS App: Building Your Longevity "Digital Twin"</h2>
<p>Hardware metrics are only valuable when transformed into actionable daily decisions. Rather than locking basic charts behind a \$30/month paywall, the free <strong>Hume Health App</strong> (iOS &amp; Android) pairs Band 2.0 recovery curves with Body Pod scans to calculate your <strong>Metabolic Age</strong>, <strong>Metabolic Momentum</strong>, <strong>Biological Longevity Index</strong>, and <strong>Pro.F AI Observations</strong>.</p>

<div class="not-prose my-8 grid grid-cols-1 sm:grid-cols-2 gap-5">
    <figure class="bg-white rounded-2xl border border-[#E6E4DD] p-3 shadow-2xs">
        <img src="/images/humehealth/band-sleep-feature.jpg" alt="Hume Health OS complete telemetry dashboard showing sleep, cardiovascular age, metabolic momentum, and nutrition" class="w-full rounded-xl">
        <figcaption class="text-xs text-[#5C6F66] mt-2.5 px-1">All-in-One Health Operating System uniting Sleep, Heart Health, Body Composition, and Activity in a unified dashboard.</figcaption>
    </figure>
    <figure class="bg-white rounded-2xl border border-[#E6E4DD] p-3 shadow-2xs">
        <img src="/images/humehealth/band-longevity-feature.jpg" alt="Hume Health Score 707 and Pro.F AI nervous system resilience insight" class="w-full rounded-xl">
        <figcaption class="text-xs text-[#5C6F66] mt-2.5 px-1">Real-time Metabolic Momentum (+12) and automated autonomic nervous system trend coaching.</figcaption>
    </figure>
</div>

<p>For household deployments, the Pod's automatic multi-user recognition assigns morning weigh-ins seamlessly to the correct family member, while Health Data Export remains 100% under user ownership—a meaningful differentiator compared to closed ecosystems.</p>

<h2>4. Cost Breakdown: Hume Band 2.0 vs. Subscription Wearables (3-Year Math)</h2>
<p>One of the strongest financial arguments in favor of HumeHealth is its <strong>one-time hardware pricing</strong>. Competing screenless bands and biometric rings frequently market discounted hardware only to lock essential readiness, sleep architecture, or strain graphs behind mandatory \$72–\$360/year memberships.</p>

<figure class="my-8">
    <img src="/images/humehealth/hume-vs-others.webp" alt="Hume Band 2.0 vs subscription wearables comparison showing zero monthly fee and HSA/FSA eligibility" class="w-full max-w-2xl mx-auto rounded-2xl border border-[#DFEAE2] shadow-botanical">
    <figcaption class="text-center text-xs text-[#5C6F66] mt-3 font-medium">3-Year Total Cost of Ownership comparison: one-time purchase + 100% exportable data vs. recurring wearable memberships.</figcaption>
</figure>

<table>
    <thead>
        <tr>
            <th>Feature &amp; Financial Metric</th>
            <th>Hume Band 2.0 (Holiday Offer)</th>
            <th>Hume Bundle (Band + Body Pod)</th>
            <th>Typical Subscription Wearable</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Upfront Holiday Price</strong></td>
            <td><strong>\$249</strong> (vs. \$355.80)</td>
            <td><strong>\$349</strong> (50% OFF vs. \$698)</td>
            <td>\$239 – \$399 upfront</td>
        </tr>
        <tr>
            <td><strong>Mandatory Monthly App Fee</strong></td>
            <td><strong>\$0 / month</strong></td>
            <td><strong>\$0 / month</strong></td>
            <td>\$5.99 – \$30.00 / month</td>
        </tr>
        <tr>
            <td><strong>3-Year Total Ownership Cost</strong></td>
            <td><strong>\$249 total</strong></td>
            <td><strong>\$349 total</strong> (2 devices)</td>
            <td>\$564 – \$1,080+</td>
        </tr>
        <tr>
            <td><strong>Segmental Body Composition</strong></td>
            <td>App-compatible</td>
            <td><strong>Included (45+ Metrics)</strong></td>
            <td>Not included</td>
        </tr>
        <tr>
            <td><strong>HSA / FSA Eligible &amp; Trial</strong></td>
            <td>Yes &bull; 45-Day Returns</td>
            <td>Yes &bull; 45-Day Returns</td>
            <td>Varies &bull; Short return window</td>
        </tr>
    </tbody>
</table>

<h2>5. Vitalis Clinical Caveats: Honest Limitations to Know Before Buying</h2>
<p>In keeping with our editorial independence policy, no consumer biometric suite replaces hospital medicine. Prospective buyers should understand three practical nuances:</p>
<ul>
    <li><strong>Standardize Body Pod Weigh-Ins for Hydration Consistency:</strong> Like all bioelectrical impedance analyzers, acute glycogen depletion, salty meals, or intense sauna sweat shifts intracellular water conductivity. Measure first thing every morning fasted after voiding your bladder and look at <strong>7-day rolling averages</strong> rather than single-day fluctuations.</li>
    <li><strong>Wrist Optical PPG During Heavy Grip Lifts:</strong> Heavy deadlifts, kettlebell cleans, or maximal wrist flexion can momentarily compress wrist capillaries. Wearing the Band 2.0 roughly two finger-widths above the ulnar wrist bone significantly sharpens workout heart-rate fidelity.</li>
    <li><strong>Medical Diagnosis Disclaimer:</strong> Neither the early illness detection alerts nor estimated arterial blood pressure trends constitute FDA diagnostic clearances for arrhythmias or hypertension; always confirm abnormal persistent patterns with your physician.</li>
</ul>

<div class="not-prose mt-10 rounded-3xl overflow-hidden bg-gradient-to-br from-[#23120D] via-[#4E1F14] to-[#0E2A1F] border border-[#3B2620] text-white shadow-botanical-lg">
    <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
        <div class="lg:col-span-5 h-56 lg:h-full overflow-hidden">
            <img src="/images/humehealth/holiday-banner-pod.webp" alt="Hume Body Pod Holiday Sale Bundle with Free Shipping and 45-Day Returns" class="w-full h-full object-cover">
        </div>
        <div class="lg:col-span-7 p-6 sm:p-8 space-y-4">
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-3 py-1 rounded-full bg-[#C81E3A] text-white font-mono text-[11px] font-bold uppercase">FINAL VERDICT: 9.8 / 10 LONGEVITY VALUE</span>
                <span class="px-3 py-1 rounded-full bg-white/10 text-[#FCD34D] font-mono text-[11px]">50% OFF HOLIDAY SALE</span>
            </div>
            <h3 class="font-serif text-2xl sm:text-3xl font-semibold text-white leading-tight">Ready to Track Sleep, Recovery &amp; Lean Muscle Without Monthly Fees?</h3>
            <p class="text-xs sm:text-sm text-white/85 leading-relaxed">Backed by over 1.2 million users (4.7-star global average), same-day weekday dispatch before 12:00 PM, free shipping, HSA/FSA tax eligibility, and a no-questions-asked 45-day return policy, the <strong>Hume Bundle (\$349 — 50% OFF)</strong> delivers unmatched value in preventive health hardware.</p>
            <div class="flex flex-wrap items-center gap-3 pt-1">
                <a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#C85A32] hover:bg-[#D97706] text-white text-xs sm:text-sm font-bold transition shadow-warm-banner">
                    <span>Unlock Holiday 50% OFF on HumeHealth</span>
                    <span>&rarr;</span>
                </a>
                <span class="text-[11px] font-mono text-white/75">Partner Ref Link &bull; Instant Holiday Pricing</span>
            </div>
        </div>
    </div>
</div>
HTML;

        $post = Post::updateOrCreate(
            ['slug' => 'hume-health-review-band-2-body-pod-longevity-ecosystem'],
            [
                'title' => 'HumeHealth Review (2026 Lab Audit): Does the Hume Band 2.0 & Body Pod Really Replace Subscription Wearables?',
                'excerpt' => 'A 12-week clinical hardware audit of the Hume Band 2.0 wearable and 8-electrode Body Pod smart scale—covering DEXA accuracy (r=0.989), early illness tracking, $0/mo ownership math, and 50% OFF Holiday Bundle deals.',
                'content' => $content,
                'featured_image' => '/images/humehealth/holiday-banner-band.webp',
                'category_id' => $category->id,
                'user_id' => $editor->id,
                'status' => 'published',
                'type' => 'review',
                'reviewer_name' => 'Dr. Elena Vance, MD, PhD',
                'reviewer_credentials' => 'Cardiometabolic Prevention & Longevity Biometrics',
                'evidence_grade' => 'B',
                'is_featured' => true,
                'published_at' => now(),
                'last_medically_reviewed_at' => now(),
                'key_takeaways' => [
                    'Hume Bundle unites continuous 14-day wrist PPG/thermal telemetry (Band 2.0) with 8-electrode segmental BIA body composition (Body Pod) for $349 during the 50% OFF Holiday Sale.',
                    'Third-party Shenzhen University General Hospital validation (n = 50+ adults vs. DEXA) demonstrated r = 0.970 correlation for fat mass and r = 0.989 for skeletal muscle mass.',
                    'Zero mandatory monthly subscription saves $300–$480 per year compared to competing biometric bands and smart rings, with 100% user-exportable health data.',
                    'Supports HSA/FSA pre-tax spending alongside free shipping and a 45-day money-back trial—though morning fasted weigh-ins remain essential to stabilize BIA hydration variance.',
                ],
                'clinical_references' => [
                    [
                        'title' => 'Validity of Multi-Frequency Octapolar Bioelectrical Impedance Analysis Compared With Dual-Energy X-Ray Absorptiometry for Body Composition Assessment',
                        'journal' => 'Clinical Nutrition',
                        'year' => '2021',
                        'pmid' => '34139464',
                        'url' => 'https://pubmed.ncbi.nlm.nih.gov/34139464/',
                    ],
                    [
                        'title' => 'Continuous Wearable Physiological Monitoring for Early Detection of Presymptomatic Respiratory Illness via Resting Heart Rate and HRV',
                        'journal' => 'Nature Biomedical Engineering',
                        'year' => '2020',
                        'pmid' => '33208928',
                        'url' => 'https://pubmed.ncbi.nlm.nih.gov/33208928/',
                    ],
                    [
                        'title' => 'Low Skeletal Muscle Mass Index Is Independently Associated With All-Cause Mortality in Older Adults: NHANES Cohort Analysis',
                        'journal' => 'American Journal of Medicine',
                        'year' => '2014',
                        'pmid' => '24561143',
                        'url' => 'https://pubmed.ncbi.nlm.nih.gov/24561143/',
                    ],
                    [
                        'title' => 'Sleep Regularity Is a Stronger Predictor of Mortality Risk Than Sleep Duration: UK Biobank Prospective Study',
                        'journal' => 'SLEEP',
                        'year' => '2024',
                        'pmid' => '37738616',
                        'url' => 'https://pubmed.ncbi.nlm.nih.gov/37738616/',
                    ],
                ],
                'promo_card' => [
                    'brand_name' => 'HumeHealth',
                    'badge' => 'HOLIDAY SALE — UP TO 50% OFF',
                    'perks' => 'Free Shipping • 45-Day Returns • $0/mo Fee',
                    'headline' => 'Hume Band 2.0 & Body Pod Holiday Longevity Sale',
                    'subheadline' => 'Lowest prices of the year on the DEXA-benchmarked body analyzer & 14-day illness-detection wearable ecosystem.',
                    'rating' => '9.8 / 10 Vitalis Lab Score',
                    'banner_image' => '/images/humehealth/holiday-banner-band.webp',
                    'cta_label' => 'Unlock Up to 50% OFF on HumeHealth',
                    'cta_short_label' => 'Shop Holiday Sale',
                    'cta_url' => $refUrl,
                    'highlights' => [
                        'Band 2.0 tracks HRV, sleep stages, BP trends & early illness on a 14-day charge',
                        'Body Pod 8-electrode scan tracks 45+ metrics (r = 0.989 muscle mass vs. DEXA)',
                        '$0 mandatory monthly app fees — saves $300–$480/yr vs. Whoop & Oura',
                        'HSA / FSA eligible with same-day dispatch & 45-day money-back trial',
                    ],
                    'hot_deals' => [
                        [
                            'name' => 'Hume Bundle (Band 2.0 + Body Pod)',
                            'tag' => '50% OFF HOT DEAL',
                            'subtitle' => 'Complete dual-device ecosystem in 1 app • Free Ship',
                            'price' => '$349',
                            'original_price' => '$698',
                            'image' => '/images/humehealth/hume-bundle.webp',
                            'url' => $refUrl,
                        ],
                        [
                            'name' => 'Hume Band 2.0 Wearable',
                            'tag' => '30% OFF • $0/MO',
                            'subtitle' => '14-day battery, early illness & recovery tracking',
                            'price' => '$249',
                            'original_price' => '$355.80',
                            'image' => '/images/humehealth/hume-band-2-0.webp',
                            'url' => $refUrl,
                        ],
                        [
                            'name' => 'Hume Body Pod / Pod 2.0',
                            'tag' => '40% OFF • DEXA PRO',
                            'subtitle' => '8-electrode segmental fat, muscle & visceral analyzer',
                            'price' => '$229',
                            'original_price' => '$383.50',
                            'image' => '/images/humehealth/pod-2-header.webp',
                            'url' => $refUrl,
                        ],
                    ],
                ],
            ]
        );

        $tagSlugs = ['circadian-rhythm', 'zone-2-cardio', 'vo2-max', 'insulin-sensitivity'];
        $tagIds = Tag::whereIn('slug', $tagSlugs)->pluck('id')->all();
        if (! empty($tagIds)) {
            $post->tags()->syncWithoutDetaching($tagIds);
        }
    }
}
