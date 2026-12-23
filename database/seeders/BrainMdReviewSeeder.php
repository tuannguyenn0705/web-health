<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Deal;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class BrainMdReviewSeeder extends Seeder
{
    private const REF_URL = 'https://www.brainmd.com/NGUYN36993';

    /**
     * Seed the BrainMD label-and-evidence review with its promo modal card and referral deals.
     * Prices, label amounts and policies were read from brainmd.com on December 23, 2026.
     */
    public function run(): void
    {
        $this->seedDeals();

        $editor = User::firstWhere('email', 'editorial@halewell.net') ?? User::first();
        $category = Category::firstWhere('slug', 'mental-clarity') ?? Category::first();

        if (! $editor || ! $category) {
            return;
        }

        $post = Post::firstOrNew(['slug' => 'brainmd-review-happy-saffron-gaba-omega-3-creatine']);

        $post->fill([
            'title' => 'BrainMD Review (2026): Are Dr. Amen\'s Brain Supplements Worth the Price?',
            'excerpt' => 'We compared four BrainMD best sellers with their own labels, the published trials and the fine print. Two are easy to recommend, one needs a dosing caution, and the free trial has a catch.',
            'content' => $this->content(),
            'featured_image' => '/images/brainmd/brainmd-featured.webp',
            'category_id' => $category->id,
            'user_id' => $editor->id,
            'status' => 'published',
            'type' => 'review',
            'evidence_grade' => 'B',
            'is_featured' => true,
            'published_at' => $post->published_at ?? now(),
            'key_takeaways' => [
                'Smart Creatine+ is the easiest pick: 5 g of creatine monohydrate with no other ingredients, NSF Certified for Sport, at about $0.62 a serving before any discount.',
                'Happy Saffron Plus uses amounts close to those in human trials (30 mg saffron extract, 400 mg Longvida curcumin), but ask your doctor first if you take an antidepressant.',
                'GABA Calming Support has the weakest evidence of the four, and each capsule carries 8 mg of vitamin B6, which adds up quickly at the label maximum of six capsules a day.',
                'BrainMD\'s free trials turn into monthly subscriptions after 14 to 21 days, and customer complaints center on billing and cancellation. A one-time order avoids that.',
            ],
            'clinical_references' => $this->references(),
            'promo_card' => $this->promoCard(),
        ])->save();

        $tagIds = Tag::whereIn('slug', ['omega-3-epa-dha', 'third-party-coa', 'cognitive-reserve'])->pluck('id')->all();
        if (! empty($tagIds)) {
            $post->tags()->syncWithoutDetaching($tagIds);
        }
    }

    private function seedDeals(): void
    {
        $deals = [
            [
                'title' => 'BrainMD Happy Saffron Plus (Saffron, Longvida Curcumin & Zinc)',
                'product_category' => 'longevity',
                'description' => 'Three-ingredient mood and memory formula with 30 mg affron saffron extract, 400 mg Longvida curcumin and 20 mg zinc per three capsules.',
                'original_price' => 53.95,
                'sale_price' => 45.86,
                'price_per_serving' => '$1.53 / serving',
                'dosage_summary' => '30 mg Saffron • 400 mg Longvida • 30 Servings',
                'certification_badge' => 'Intertek Tested',
                'image' => '/images/brainmd/happy-saffron-plus.webp',
                'order' => 20,
            ],
            [
                'title' => 'BrainMD Smart Creatine+ (NSF Certified for Sport)',
                'product_category' => 'metabolic-fitness',
                'description' => 'Single-ingredient instantized creatine monohydrate, 5 g per scoop with no fillers, flavors or sweeteners.',
                'original_price' => 36.95,
                'sale_price' => 31.41,
                'price_per_serving' => '$0.52 / serving',
                'dosage_summary' => '5 g Creatine Monohydrate • 60 Servings',
                'certification_badge' => 'NSF Certified for Sport',
                'image' => '/images/brainmd/smart-creatine.webp',
                'order' => 21,
            ],
            [
                'title' => 'BrainMD Omega-3 Power (860 mg EPA + 580 mg DHA)',
                'product_category' => 'vitamins-minerals',
                'description' => 'Triglyceride-form fish oil softgels with 1,440 mg combined EPA and DHA per two-softgel serving.',
                'original_price' => 28.95,
                'sale_price' => 24.61,
                'price_per_serving' => '$0.82 / serving',
                'dosage_summary' => '860 mg EPA + 580 mg DHA • 30 Servings',
                'certification_badge' => 'Intertek Tested',
                'image' => '/images/brainmd/omega-3-power.webp',
                'order' => 22,
            ],
        ];

        foreach ($deals as $deal) {
            Deal::updateOrCreate(
                ['title' => $deal['title']],
                [
                    ...$deal,
                    'brand_name' => 'BrainMD',
                    'affiliate_url' => self::REF_URL,
                    'badge_text' => '15% OFF',
                    'sub_badge_text' => 'REFERRAL DISCOUNT',
                    'button_text' => 'Get 15% Off',
                    'is_active' => true,
                    'is_featured' => false,
                ]
            );
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function promoCard(): array
    {
        return [
            'brand_name' => 'BrainMD',
            'badge' => '15% OFF WITH OUR LINK',
            'perks' => 'Free US Shipping Over $75 • 60-Day Returns',
            'headline' => 'Save 15% on BrainMD Brain Health Supplements',
            'subheadline' => 'Open our partner link, claim the offer on BrainMD\'s site, and the discount is applied at checkout.',
            'rating' => '7.4 / 10 Editorial Score',
            'summary_label' => 'Halewell Review Summary • What We Found',
            'dismiss_label' => 'Read the Full Review',
            'banner_image' => '/images/brainmd/brainmd-banner.webp',
            'cta_label' => 'Get 15% Off at BrainMD',
            'cta_short_label' => 'Get 15% Off',
            'cta_url' => self::REF_URL,
            'highlights' => [
                'Smart Creatine+ is NSF Certified for Sport with one ingredient',
                'Happy Saffron Plus uses amounts close to published human trials',
                'All four products we reviewed list an outside testing lab',
                'Choose a one-time purchase if you do not want a subscription',
            ],
            'hot_deals' => [
                [
                    'name' => 'Happy Saffron Plus',
                    'tag' => '15% OFF',
                    'subtitle' => 'Saffron, Longvida curcumin and zinc • 30 servings',
                    'price' => '$45.86',
                    'original_price' => '$53.95',
                    'image' => '/images/brainmd/happy-saffron-plus.webp',
                    'url' => self::REF_URL,
                ],
                [
                    'name' => 'Smart Creatine+',
                    'tag' => '15% OFF • NSF',
                    'subtitle' => '5 g creatine monohydrate • 60 servings',
                    'price' => '$31.41',
                    'original_price' => '$36.95',
                    'image' => '/images/brainmd/smart-creatine.webp',
                    'url' => self::REF_URL,
                ],
                [
                    'name' => 'Omega-3 Power',
                    'tag' => '15% OFF',
                    'subtitle' => '860 mg EPA + 580 mg DHA • 30 servings',
                    'price' => '$24.61',
                    'original_price' => '$28.95',
                    'image' => '/images/brainmd/omega-3-power.webp',
                    'url' => self::REF_URL,
                ],
            ],
        ];
    }

    /**
     * @return list<array{title: string, journal: string, year: string, pmid: string, url: string}>
     */
    private function references(): array
    {
        $references = [
            ['The Efficacy of Saffron in the Treatment of Mild to Moderate Depression: A Meta-analysis', 'Planta Medica', '2019', '30036891'],
            ['Investigation of the Effects of Solid Lipid Curcumin on Cognition and Mood in a Healthy Older Population', 'Journal of Psychopharmacology', '2015', '25277322'],
            ['Further Evidence of Benefits to Mood and Working Memory from Lipidated Curcumin in Healthy Older People', 'Nutrients', '2020', '32512782'],
            ['Efficacy of Omega-3 PUFAs in Depression: A Meta-analysis', 'Translational Psychiatry', '2019', '31383846'],
            ['The Effects of Creatine Supplementation on Cognitive Function in Adults: A Systematic Review and Meta-analysis', 'Frontiers in Nutrition', '2024', '39070254'],
            ['Effects of Oral Gamma-Aminobutyric Acid (GABA) Administration on Stress and Sleep in Humans: A Systematic Review', 'Frontiers in Neuroscience', '2020', '33041752'],
            ['Scientific Opinion on the Tolerable Upper Intake Level for Vitamin B6', 'EFSA Journal', '2023', '37207271'],
            ['Scientifically Unfounded Claims in Diagnosing and Treating Patients', 'American Journal of Psychiatry', '2010', '20439400'],
        ];

        return array_map(fn (array $reference): array => [
            'title' => $reference[0],
            'journal' => $reference[1],
            'year' => $reference[2],
            'pmid' => $reference[3],
            'url' => "https://pubmed.ncbi.nlm.nih.gov/{$reference[3]}/",
        ], $references);
    }

    private function content(): string
    {
        $refUrl = self::REF_URL;
        $linkAttributes = 'target="_blank" rel="noopener noreferrer nofollow sponsored"';

        return <<<HTML
<p>BrainMD is the supplement company founded by psychiatrist Daniel G. Amen, MD. It sells capsules, powders and gummies aimed at mood, memory, focus and sleep, usually at a higher price than a drugstore equivalent. This review looks at whether the best sellers justify that price.</p>

<p><strong>How we did this review.</strong> We read the Supplement Facts panels, testing statements, prices and policies on BrainMD's website on December 23, 2026, and compared the ingredient amounts with published human research. We did not run our own lab tests or a personal trial of the products. Halewell Health earns a commission if you buy through our BrainMD links.</p>

<h2>The Short Verdict</h2>

<p>BrainMD is a reasonable choice if you want clearly labeled formulas and are willing to pay more for them. The ingredient amounts are fully disclosed, with no proprietary blends in the four products we checked. The weak spots are the thin evidence behind some formulas and a subscription system that draws repeated complaints.</p>

<div class="not-prose my-8 bg-[#EFF7F5] border border-[#D5E5E2] rounded-3xl p-6 sm:p-8">
    <div class="flex flex-wrap items-end justify-between gap-3 mb-5">
        <h3 class="font-serif text-2xl font-semibold text-[#0C2B2E]">Our Editorial Score</h3>
        <span class="font-mono text-2xl font-bold text-[#0A6E63]">7.4 / 10</span>
    </div>
    <dl class="space-y-3 text-sm text-[#2A4446]">
        <div class="flex items-center justify-between gap-4 pb-3 border-b border-[#D5E5E2]"><dt>Label transparency</dt><dd class="font-mono font-bold text-[#0C2B2E]">9</dd></div>
        <div class="flex items-center justify-between gap-4 pb-3 border-b border-[#D5E5E2]"><dt>Doses that match the research</dt><dd class="font-mono font-bold text-[#0C2B2E]">8</dd></div>
        <div class="flex items-center justify-between gap-4 pb-3 border-b border-[#D5E5E2]"><dt>Outside testing</dt><dd class="font-mono font-bold text-[#0C2B2E]">8</dd></div>
        <div class="flex items-center justify-between gap-4 pb-3 border-b border-[#D5E5E2]"><dt>Price and value</dt><dd class="font-mono font-bold text-[#0C2B2E]">7</dd></div>
        <div class="flex items-center justify-between gap-4"><dt>Billing and customer service</dt><dd class="font-mono font-bold text-[#0C2B2E]">5</dd></div>
    </dl>
    <p class="mt-5 text-xs text-[#5B7472] leading-relaxed">The overall score is the plain average of the five ratings. It reflects our editors' judgment of public information, not a laboratory result.</p>
</div>

<h2>The Four Products at a Glance</h2>

<table>
    <thead>
        <tr><th>Product</th><th>Key amounts per serving</th><th>One-time price</th><th>Cost per serving</th><th>Outside testing listed</th></tr>
    </thead>
    <tbody>
        <tr><td><strong>Happy Saffron Plus</strong></td><td>30 mg saffron extract, 400 mg Longvida curcumin, 20 mg zinc</td><td>\$53.95</td><td>\$1.80</td><td>Intertek</td></tr>
        <tr><td><strong>Smart Creatine+</strong></td><td>5 g creatine monohydrate</td><td>\$36.95</td><td>\$0.62</td><td>NSF Certified for Sport</td></tr>
        <tr><td><strong>Omega-3 Power</strong> (60 count)</td><td>860 mg EPA, 580 mg DHA</td><td>\$28.95</td><td>\$0.97</td><td>Intertek</td></tr>
        <tr><td><strong>GABA Calming Support</strong></td><td>250 mg GABA, 33 mg L-theanine, 50 mg lemon balm, 8 mg vitamin B6</td><td>\$44.95</td><td>\$0.50 per capsule</td><td>Intertek</td></tr>
    </tbody>
</table>

<h2>Happy Saffron Plus: The Best Seller</h2>

<div class="not-prose my-8 grid grid-cols-1 sm:grid-cols-2 gap-5">
    <figure class="bg-white rounded-2xl border border-[#E3ECEA] p-3">
        <img src="/images/brainmd/happy-saffron-plus.webp" alt="Bottle of BrainMD Happy Saffron Plus with capsules" loading="lazy" class="w-full aspect-square object-cover rounded-xl">
        <figcaption class="text-xs text-[#5B7472] mt-2.5 px-1">One bottle holds 90 capsules, which is 30 servings.</figcaption>
    </figure>
    <figure class="bg-white rounded-2xl border border-[#E3ECEA] p-3">
        <img src="/images/brainmd/happy-saffron-facts.webp" alt="Happy Saffron Plus Supplement Facts panel listing zinc 20 mg, Longvida curcumin extract 400 mg and affron saffron extract 30 mg" loading="lazy" class="w-full aspect-square object-contain rounded-xl">
        <figcaption class="text-xs text-[#5B7472] mt-2.5 px-1">The full label. Images: BrainMD.</figcaption>
    </figure>
</div>

<p>This is the formula with the most interesting research behind its ingredients. A 2019 meta-analysis pooled nine randomized trials in people with mild to moderate depression and found that saffron reduced symptoms more than placebo. The trials were small, and the finding applies to saffron in general, not to this product.</p>

<p>The curcumin is Longvida, the same branded extract and 400 mg amount used in two placebo-controlled trials of healthy older adults. Both reported better working memory and less fatigue. They enrolled 60 and 80 people, so treat the result as promising. The label also shows that 400 mg of extract supplies 92 mg of curcuminoids, which is normal for this ingredient.</p>

<p><strong>Watch for:</strong> a serving is three capsules, and it contains 20 mg of zinc. That is half of the 40 mg daily upper limit for adults in the US, so check your multivitamin before adding it. If you take an SSRI or any other antidepressant, speak with your doctor or pharmacist first. BrainMD gives the same advice.</p>

<h2>Smart Creatine+: The Easiest Recommendation</h2>

<p>There is one ingredient here: 5 g of creatine monohydrate per scoop. It is also the only product of the four that carries NSF Certified for Sport, a certification that includes screening for substances banned in sport.</p>

<p>Creatine is best known for strength, but the brain research is growing. A 2024 meta-analysis of 16 randomized trials (492 people) found a modest improvement in memory, which the authors rated as moderate-certainty evidence. It found no significant improvement in overall cognitive function. You can read more in our <a href="/posts/creatine-monohydrate-cognitive-aging-memory-sleep-deprivation-trials">guide to creatine and cognitive aging</a>.</p>

<p><strong>Watch for:</strong> plain creatine monohydrate from other certified brands can cost less. People with kidney disease should ask a doctor before using it.</p>

<h2>Omega-3 Power: Good Dose, Generous Marketing</h2>

<p>Two softgels provide 860 mg of EPA and 580 mg of DHA. That is a useful amount, and EPA makes up about 60% of the two combined. In a 2019 meta-analysis of 26 trials, formulas with at least 60% EPA, at up to 1 g of EPA a day, were the ones linked to improvement in depressive symptoms.</p>

<p>One detail to know: BrainMD's product page advertises "1,600 mg EPA and DHA." The label adds up to <strong>1,440 mg</strong> of EPA and DHA. The other 160 mg is listed as "other omega-3 fatty acids."</p>

<p><strong>Watch for:</strong> BrainMD suggests up to four softgels a day for enhanced benefits, but more EPA was not better in that analysis. If you take a blood thinner or have surgery planned, check with your doctor. Our <a href="/posts/omega-3-fish-oil-oxidation-totox-heavy-metal-lab-review">fish oil quality guide</a> explains what else to look for.</p>

<h2>GABA Calming Support: The One We Would Skip First</h2>

<div class="not-prose my-8 grid grid-cols-1 sm:grid-cols-2 gap-5">
    <figure class="bg-white rounded-2xl border border-[#E3ECEA] p-3">
        <img src="/images/brainmd/gaba-calming-support.webp" alt="Bottle of BrainMD GABA Calming Support" loading="lazy" class="w-full aspect-square object-cover rounded-xl">
        <figcaption class="text-xs text-[#5B7472] mt-2.5 px-1">90 capsules. The label suggests one to six a day.</figcaption>
    </figure>
    <figure class="bg-white rounded-2xl border border-[#E3ECEA] p-3">
        <img src="/images/brainmd/gaba-facts.webp" alt="GABA Calming Support Supplement Facts panel listing vitamin B6 8 mg, magnesium 33 mg, GABA 250 mg, lemon balm extract 50 mg and L-theanine 33 mg per capsule" loading="lazy" class="w-full aspect-square object-contain rounded-xl">
        <figcaption class="text-xs text-[#5B7472] mt-2.5 px-1">Amounts are per single capsule. Images: BrainMD.</figcaption>
    </figure>
</div>

<p>GABA is a calming brain chemical, but swallowing it is a different matter. A 2020 systematic review of 14 placebo-controlled studies found limited evidence for stress and very limited evidence for sleep.</p>

<p>The vitamin B6 deserves more attention. Each capsule has 8 mg, so six capsules supply 48 mg a day. The US upper limit for adults is 100 mg, but in 2023 the European Food Safety Authority set its limit at <strong>12 mg a day</strong> because long-term excess B6 can cause nerve damage. Two capsules already pass the European figure. If you try this product, we would stay at one capsule a day and count the B6 in your other supplements.</p>

<h2>Is BrainMD Third-Party Tested?</h2>

<p>Partly, and the company is fairly open about it. BrainMD says every finished product comes with a manufacturer's Certificate of Analysis, and that a "growing number" are also checked by an outside laboratory. The product pages for Happy Saffron Plus, GABA Calming Support and Omega-3 Power list a passed test by Intertek. Smart Creatine+ is NSF Certified for Sport.</p>

<p>Look for that testing section on the specific product you want. Do not assume it covers the whole catalog.</p>

<h2>Who Is Dr. Daniel Amen?</h2>

<p>Dr. Amen is a psychiatrist, bestselling author and founder of Amen Clinics, which uses SPECT brain scans in psychiatric care. BrainMD's marketing refers to a database of more than 300,000 scans.</p>

<p>That use of scans is disputed. In 2010, two researchers writing in the <em>American Journal of Psychiatry</em> described such claims as scientifically unfounded, and mainstream psychiatry does not use SPECT to diagnose conditions such as depression or anxiety. The scan database is not evidence that a supplement works. Judge each product by its ingredients and doses.</p>

<h2>Subscriptions, Free Trials and Returns</h2>

<p>This is where buyers should slow down.</p>

<ul>
    <li><strong>Free trials renew.</strong> After 14 days (21 for Brain &amp; Memory Power Boost) you are enrolled in a monthly subscription. BrainMD lists prices from \$35.66 to \$89.21 a month and says it notifies you before the first charge.</li>
    <li><strong>Online cancellation is limited.</strong> BrainMD says it is currently available to California and New York residents. Everyone else has to email, call or use live chat.</li>
    <li><strong>Returns last 60 days.</strong> Unopened supplements qualify for a refund minus shipping. For opened bottles, the policy leads with store credit and says refunds are also available.</li>
    <li><strong>Shipping is free over \$75</strong> within the contiguous US.</li>
</ul>

<p>Ratings differ sharply by source. On BrainMD's own site, Happy Saffron Plus averages 4.7 out of 5 from about 1,160 reviews. On Trustpilot, the company scores 2.8 out of 5 from only 23 reviews, with subscriptions and cancellation among the common topics. The Trustpilot sample is small, but the pattern fits the policy above.</p>

<h2>Who Should Buy, and Who Should Not</h2>

<ul>
    <li><strong>Good fit:</strong> you want a fully disclosed label, you value NSF or Intertek testing, and you plan to order one or two specific products.</li>
    <li><strong>Poor fit:</strong> you are looking for the lowest price, or you want a supplement to replace treatment for depression, anxiety, ADHD or memory loss.</li>
    <li><strong>Ask a clinician first:</strong> you are pregnant or breastfeeding, have a kidney or liver condition, or take antidepressants, blood thinners, sedatives or blood pressure medicine.</li>
</ul>

<h2>How to Get 15% Off</h2>

<p>Open our partner link, tap the 15% offer that appears on BrainMD's site and claim it. BrainMD states that the discount is applied automatically at checkout. Confirm it in your cart before paying, because we could not verify that it combines with sale prices or subscription savings. Also check that <strong>one-time purchase</strong> is selected if that is what you want.</p>

<div class="not-prose mt-10 rounded-3xl overflow-hidden bg-[#0C2B2E] text-white">
    <div class="grid grid-cols-1 sm:grid-cols-12 items-stretch">
        <div class="sm:col-span-5 bg-[#EDF7F4]">
            <img src="/images/brainmd/brain-performance-bundle.webp" alt="BrainMD Advanced Blood Flow, Omega-3 Power and Happy Saffron Plus bottles" loading="lazy" class="w-full h-56 sm:h-full object-cover">
        </div>
        <div class="sm:col-span-7 p-6 sm:p-8 space-y-4">
            <h3 class="font-serif text-2xl font-semibold text-white leading-tight">Our pick: start with one product, not a stack</h3>
            <p class="text-sm text-white/85 leading-relaxed">Smart Creatine+ offers the best mix of evidence, testing and price. Give any new supplement a few weeks on its own so you can tell whether it helps.</p>
            <a href="{$refUrl}" {$linkAttributes} class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#0F8B7D] hover:bg-[#0A6E63] text-white text-sm font-bold transition">
                <span>Get 15% Off at BrainMD</span><span aria-hidden="true">&rarr;</span>
            </a>
            <p class="text-xs text-white/70">Partner link. We may earn a commission at no extra cost to you.</p>
        </div>
    </div>
</div>

<p><em>These statements have not been evaluated by the Food and Drug Administration. These products are not intended to diagnose, treat, cure or prevent any disease. If you are struggling with your mental health, contact a licensed professional. In the US, you can call or text 988 at any time.</em></p>
HTML;
    }
}
