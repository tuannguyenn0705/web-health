<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Deal;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class PhysiciansChoiceReviewSeeder extends Seeder
{
    private const REF_URL = 'https://www.physicianschoice.com/NGUYN63732';

    /**
     * Seed the Physician's Choice label-and-evidence review with its promo modal card and referral deals.
     * Prices, label amounts, policies and the referral discount were checked on physicianschoice.com on December 29, 2026.
     */
    public function run(): void
    {
        $this->seedDeals();

        $editor = User::firstWhere('email', 'editorial@halewell.net') ?? User::first();
        $category = Category::firstWhere('slug', 'gut-microbiome') ?? Category::first();

        if (! $editor || ! $category) {
            return;
        }

        $post = Post::firstOrNew(['slug' => 'physicians-choice-review-probiotic-digestive-enzymes-fiber-jelly']);

        $post->fill([
            'title' => 'Physician\'s Choice Review (2026): Is the 60 Billion Probiotic Worth It?',
            'excerpt' => 'We compared four Physician\'s Choice gut health products with their labels and the published trials. The refund policy is excellent and our link takes 40% off, but the evidence is thinner than the marketing suggests.',
            'content' => $this->content(),
            'featured_image' => '/images/physicianschoice/physicians-choice-featured.webp',
            'category_id' => $category->id,
            'user_id' => $editor->id,
            'status' => 'published',
            'type' => 'review',
            'evidence_grade' => 'C',
            'is_featured' => true,
            'published_at' => $post->published_at ?? now(),
            'key_takeaways' => [
                '60 Billion Probiotic is the one we would try first: 10 strains, a count promised through the expiration date, and about $0.60 a day with our 40% referral discount.',
                'Probiotics are not a sure thing. In a review of 82 IBS trials, the evidence for multi-strain combinations was rated very low certainty.',
                'Women\'s Probiotic contains 60 mg of D-mannose. A 2024 trial used 2,000 mg a day and still found no protection against repeat urinary tract infections.',
                'Fiber Jelly has 600 mcg of chromium and 2 g of xylitol per stick. Ask your doctor first if you take diabetes medicine, and keep it away from dogs.',
            ],
            'clinical_references' => $this->references(),
            'promo_card' => $this->promoCard(),
        ])->save();

        $tagIds = Tag::whereIn('slug', ['gut-brain-axis', 'third-party-coa'])->pluck('id')->all();
        if (! empty($tagIds)) {
            $post->tags()->syncWithoutDetaching($tagIds);
        }
    }

    private function seedDeals(): void
    {
        $deals = [
            [
                'title' => 'Physician\'s Choice 60 Billion Probiotic (10 Strains)',
                'description' => 'Daily shelf-stable probiotic with 10 strains and 60 billion CFUs per capsule, plus a 150 mg organic prebiotic fiber blend.',
                'original_price' => 29.97,
                'sale_price' => 17.98,
                'price_per_serving' => '$0.60 / serving',
                'dosage_summary' => '60 Billion CFUs • 10 Strains • 30 Servings',
                'certification_badge' => 'Non-GMO Project Verified',
                'image' => '/images/physicianschoice/60-billion-probiotic.webp',
                'order' => 23,
            ],
            [
                'title' => 'Physician\'s Choice Digestive Enzymes (16 Enzymes)',
                'description' => 'Mealtime capsule with an 85 mg blend of 16 enzymes, peppermint and ginger, and three Bacillus probiotic strains.',
                'original_price' => 23.95,
                'sale_price' => 14.37,
                'price_per_serving' => '$0.24 / serving',
                'dosage_summary' => '85 mg Enzyme Blend • 60 Servings',
                'certification_badge' => '60-Day Money-Back',
                'image' => '/images/physicianschoice/digestive-enzymes.webp',
                'order' => 24,
            ],
            [
                'title' => 'Physician\'s Choice Women\'s Probiotic (50 Billion CFUs)',
                'description' => 'Six probiotic strains with 100 mg of organic prebiotic fiber, 50 mg of cranberry fruit powder and 60 mg of D-mannose.',
                'original_price' => 29.38,
                'sale_price' => 17.63,
                'price_per_serving' => '$0.59 / serving',
                'dosage_summary' => '50 Billion CFUs • 6 Strains • 30 Servings',
                'certification_badge' => 'Non-GMO Project Verified',
                'image' => '/images/physicianschoice/womens-probiotic.webp',
                'order' => 25,
            ],
            [
                'title' => 'Physician\'s Choice Fiber Jelly (6 g Prebiotic Fiber)',
                'description' => 'Ready-to-eat jelly sticks with 6 g of fiber and 30 calories each. Also contains 600 mcg of chromium and 2 g of xylitol per stick.',
                'original_price' => 14.70,
                'sale_price' => 8.82,
                'price_per_serving' => '$1.26 / stick',
                'dosage_summary' => '6 g Fiber • 30 Calories • 7 Sticks',
                'certification_badge' => '60-Day Money-Back',
                'image' => '/images/physicianschoice/fiber-jelly.webp',
                'order' => 26,
            ],
        ];

        foreach ($deals as $deal) {
            Deal::updateOrCreate(
                ['title' => $deal['title']],
                [
                    ...$deal,
                    'product_category' => 'gut-health',
                    'brand_name' => 'Physician\'s Choice',
                    'affiliate_url' => self::REF_URL,
                    'badge_text' => '40% OFF',
                    'sub_badge_text' => 'REFERRAL DISCOUNT',
                    'button_text' => 'Get 40% Off',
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
            'brand_name' => 'Physician\'s Choice',
            'badge' => '40% OFF WITH OUR LINK',
            'perks' => 'Free US Shipping Over $35 • 60-Day Refunds',
            'headline' => 'Save 40% on Physician\'s Choice Gut Health Supplements',
            'subheadline' => 'Open our partner link and shop as usual. The discount showed up in our cart automatically, with no subscription needed.',
            'rating' => '7.2 / 10 Editorial Score',
            'summary_label' => 'Halewell Review Summary • What We Found',
            'dismiss_label' => 'Read the Full Review',
            'pricing_label' => 'Checked December 29, 2026',
            'banner_image' => '/images/physicianschoice/physicians-choice-banner.webp',
            'cta_label' => 'Get 40% Off at Physician\'s Choice',
            'cta_short_label' => 'Get 40% Off',
            'cta_url' => self::REF_URL,
            'highlights' => [
                '60 Billion Probiotic costs about $0.60 a day after the discount',
                'Full refund within 60 days, with no return required',
                'The company says every batch is checked by an outside lab',
                'Check the bottle count: a three-bottle pack may be preselected',
            ],
            'hot_deals' => [
                [
                    'name' => '60 Billion Probiotic',
                    'tag' => '40% OFF',
                    'subtitle' => '10 strains plus prebiotic fiber • 30 servings',
                    'price' => '$17.98',
                    'original_price' => '$29.97',
                    'image' => '/images/physicianschoice/60-billion-probiotic.webp',
                    'url' => self::REF_URL,
                ],
                [
                    'name' => 'Digestive Enzymes',
                    'tag' => '40% OFF',
                    'subtitle' => '16 enzymes, peppermint and ginger • 60 servings',
                    'price' => '$14.37',
                    'original_price' => '$23.95',
                    'image' => '/images/physicianschoice/digestive-enzymes.webp',
                    'url' => self::REF_URL,
                ],
                [
                    'name' => 'Women\'s Probiotic',
                    'tag' => '40% OFF',
                    'subtitle' => '50 billion CFUs, 6 strains • 30 servings',
                    'price' => '$17.63',
                    'original_price' => '$29.38',
                    'image' => '/images/physicianschoice/womens-probiotic.webp',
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
            ['AGA Clinical Practice Guidelines on the Role of Probiotics in the Management of Gastrointestinal Disorders', 'Gastroenterology', '2020', '32531291'],
            ['Efficacy of Probiotics in Irritable Bowel Syndrome: Systematic Review and Meta-analysis', 'Gastroenterology', '2023', '37541528'],
            ['Alterations in Fecal Microbiota Composition by Probiotic Supplementation in Healthy Adults: A Systematic Review of Randomized Controlled Trials', 'Genome Medicine', '2016', '27159972'],
            ['Efficacy of Digestive Enzyme Supplementation in Functional Dyspepsia: A Randomized, Double-Blind, Placebo-Controlled Trial', 'Biomedicine & Pharmacotherapy', '2023', '37976892'],
            ['Does Oral α-Galactosidase Relieve Irritable Bowel Symptoms?', 'Scandinavian Journal of Gastroenterology', '2016', '26133538'],
            ['d-Mannose for Prevention of Recurrent Urinary Tract Infection Among Women: A Randomized Clinical Trial', 'JAMA Internal Medicine', '2024', '38587819'],
            ['Cranberries for Preventing Urinary Tract Infections', 'Cochrane Database of Systematic Reviews', '2023', '37947276'],
            ['The Effect of Fiber Supplementation on Chronic Constipation in Adults: An Updated Systematic Review and Meta-Analysis', 'American Journal of Clinical Nutrition', '2022', '35816465'],
            ['Chromium Picolinate Supplementation for Overweight or Obese Adults', 'Cochrane Database of Systematic Reviews', '2013', '24293292'],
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
<p>Physician's Choice is a gut health brand founded in 2017 and sold online and in stores such as Walmart, Target and CVS. Its best-known product is a 60 billion CFU probiotic. This review looks at what is in four of its products, what the research supports, and whether the price makes sense.</p>

<p><strong>How we did this review.</strong> We read the Supplement Facts panels, testing statements, prices and policies on the Physician's Choice website on December 29, 2026, and compared the ingredients with published human research. We also tested the referral discount in a cart. We did not run our own lab tests or a personal trial of the products. Halewell Health earns a commission if you buy through our Physician's Choice links.</p>

<h2>The Short Verdict</h2>

<p>Physician's Choice is a low-risk brand to try. The prices are moderate, our link takes 40% off, and you can get your money back within 60 days without sending the product back. The science is the weaker part. Probiotics and enzyme blends help some people, but the trials do not promise a result, and these labels group ingredients into blends that hide the exact amounts.</p>

<div class="not-prose my-8 bg-[#EFF7F5] border border-[#D5E5E2] rounded-3xl p-6 sm:p-8">
    <div class="flex flex-wrap items-end justify-between gap-3 mb-5">
        <h3 class="font-serif text-2xl font-semibold text-[#0C2B2E]">Our Editorial Score</h3>
        <span class="font-mono text-2xl font-bold text-[#0A6E63]">7.2 / 10</span>
    </div>
    <dl class="space-y-3 text-sm text-[#2A4446]">
        <div class="flex items-center justify-between gap-4 pb-3 border-b border-[#D5E5E2]"><dt>Label transparency</dt><dd class="font-mono font-bold text-[#0C2B2E]">6</dd></div>
        <div class="flex items-center justify-between gap-4 pb-3 border-b border-[#D5E5E2]"><dt>Doses that match the research</dt><dd class="font-mono font-bold text-[#0C2B2E]">6</dd></div>
        <div class="flex items-center justify-between gap-4 pb-3 border-b border-[#D5E5E2]"><dt>Outside testing</dt><dd class="font-mono font-bold text-[#0C2B2E]">7</dd></div>
        <div class="flex items-center justify-between gap-4 pb-3 border-b border-[#D5E5E2]"><dt>Price and value</dt><dd class="font-mono font-bold text-[#0C2B2E]">8</dd></div>
        <div class="flex items-center justify-between gap-4"><dt>Refunds and customer service</dt><dd class="font-mono font-bold text-[#0C2B2E]">9</dd></div>
    </dl>
    <p class="mt-5 text-xs text-[#5B7472] leading-relaxed">The overall score is the plain average of the five ratings. It reflects our editors' judgment of public information, not a laboratory result.</p>
</div>

<h2>The Four Products at a Glance</h2>

<table>
    <thead>
        <tr><th>Product</th><th>Key amounts per serving</th><th>One-time price</th><th>With our 40% link</th><th>Cost per serving after discount</th></tr>
    </thead>
    <tbody>
        <tr><td><strong>60 Billion Probiotic</strong> (30 count)</td><td>60 billion CFUs, 10 strains, 150 mg prebiotic fiber</td><td>\$29.97</td><td>\$17.98</td><td>\$0.60</td></tr>
        <tr><td><strong>Digestive Enzymes</strong> (60 count)</td><td>85 mg blend of 16 enzymes, 150 mg peppermint and ginger, 3 probiotic strains</td><td>\$23.95</td><td>\$14.37</td><td>\$0.24</td></tr>
        <tr><td><strong>Women's Probiotic</strong> (30 count)</td><td>50 billion CFUs, 6 strains, 50 mg cranberry, 60 mg D-mannose</td><td>\$29.38</td><td>\$17.63</td><td>\$0.59</td></tr>
        <tr><td><strong>Fiber Jelly</strong> (7 sticks)</td><td>6 g fiber, 600 mcg chromium, 2 g xylitol</td><td>\$14.70</td><td>\$8.82</td><td>\$1.26</td></tr>
    </tbody>
</table>

<h2>60 Billion Probiotic: The Best Seller</h2>

<div class="not-prose my-8 grid grid-cols-1 sm:grid-cols-2 gap-5">
    <figure class="bg-white rounded-2xl border border-[#E3ECEA] p-3">
        <img src="/images/physicianschoice/60-billion-probiotic.webp" alt="Bottle and box of Physician's Choice 60 Billion Probiotic" loading="lazy" class="w-full aspect-square object-cover rounded-xl">
        <figcaption class="text-xs text-[#5B7472] mt-2.5 px-1">One capsule a day. No refrigeration needed.</figcaption>
    </figure>
    <figure class="bg-white rounded-2xl border border-[#E3ECEA] p-3">
        <img src="/images/physicianschoice/60-billion-facts.webp" alt="60 Billion Probiotic Supplement Facts panel listing a 220 mg probiotic blend with 60 billion CFUs and a 150 mg prebiotic blend" loading="lazy" class="w-full aspect-square object-contain rounded-xl">
        <figcaption class="text-xs text-[#5B7472] mt-2.5 px-1">The full label. Images: Physician's Choice.</figcaption>
    </figure>
</div>

<p>Two things stand out in a good way. The company promises 60 billion CFUs at expiration, not just on the day of manufacture. It also names the exact strains on its website, such as La-14, Bl-04 and Lp-115. That matters because probiotic effects depend on the strain, as we explain in our <a href="/posts/gut-brain-axis-synbiotics-probiotic-strains-gastric-survival-trials">guide to probiotic strains</a>.</p>

<p>The bottle itself is less helpful. It prints only the species names, and it does not say how many of the 60 billion belong to each strain. You cannot check whether any one strain reaches the amount used in a study.</p>

<p>What can you expect? A 2023 meta-analysis covered 82 trials in people with irritable bowel syndrome. Some combinations may help, but the certainty of evidence for multi-strain products was rated <strong>very low</strong>. In 2020, the American Gastroenterological Association found too little evidence to recommend probiotics for IBS. And in healthy adults, a 2016 review of seven trials found little sign that probiotics change the overall mix of gut bacteria.</p>

<p><strong>Watch for:</strong> the product page may open with three bottles selected, at \$71.94 before the discount. Switch to one bottle for a first try. Some gas or bloating in the first days is possible. Stop if symptoms get worse.</p>

<h2>Digestive Enzymes: Low Price, Vague Label</h2>

<div class="not-prose my-8 grid grid-cols-1 sm:grid-cols-2 gap-5">
    <figure class="bg-white rounded-2xl border border-[#E3ECEA] p-3">
        <img src="/images/physicianschoice/digestive-enzymes.webp" alt="Bottle and box of Physician's Choice Digestive Enzymes" loading="lazy" class="w-full aspect-square object-cover rounded-xl">
        <figcaption class="text-xs text-[#5B7472] mt-2.5 px-1">Take one capsule with your largest meal.</figcaption>
    </figure>
    <figure class="bg-white rounded-2xl border border-[#E3ECEA] p-3">
        <img src="/images/physicianschoice/digestive-enzymes-facts.webp" alt="Digestive Enzymes Supplement Facts panel listing a 159 mg prebiotic and probiotic blend, a 150 mg herbal blend and an 85 mg digestive enzyme blend" loading="lazy" class="w-full aspect-square object-contain rounded-xl">
        <figcaption class="text-xs text-[#5B7472] mt-2.5 px-1">Enzymes are listed by weight, not activity. Images: Physician's Choice.</figcaption>
    </figure>
</div>

<p>Each capsule has 16 enzymes, but they share 85 mg in total. The label gives that weight and no activity units. Enzyme strength is measured by activity, so the label cannot tell you how much lactose or bean fiber a capsule can handle.</p>

<p>There is some encouraging research on enzymes in general. In a 2023 trial of 120 adults with functional dyspepsia (ongoing indigestion with no clear cause), a multi-enzyme blend improved symptoms and quality of life over two months. That trial used 400 mg a day of a different blend, so the result does not transfer directly. In a separate trial of 125 people with IBS, the enzyme alpha-galactosidase did not perform well enough for the authors to recommend routine use.</p>

<p><strong>Watch for:</strong> if dairy or beans are your only trigger, a single-enzyme product that states its activity units is easier to judge. The formula also contains bromelain and papain, so ask your doctor or pharmacist before using it with a blood thinner or if you are allergic to pineapple or papaya.</p>

<h2>Women's Probiotic: Good Base, Small Extras</h2>

<div class="not-prose my-8 grid grid-cols-1 sm:grid-cols-2 gap-5">
    <figure class="bg-white rounded-2xl border border-[#E3ECEA] p-3">
        <img src="/images/physicianschoice/womens-probiotic.webp" alt="Bottle and box of Physician's Choice Women's Probiotic" loading="lazy" class="w-full aspect-square object-cover rounded-xl">
        <figcaption class="text-xs text-[#5B7472] mt-2.5 px-1">Six strains and 50 billion CFUs per capsule.</figcaption>
    </figure>
    <figure class="bg-white rounded-2xl border border-[#E3ECEA] p-3">
        <img src="/images/physicianschoice/womens-probiotic-facts.webp" alt="Women's Probiotic Supplement Facts panel listing 50 billion CFUs, a 100 mg prebiotic blend, 60 mg D-mannose and 50 mg cranberry fruit powder" loading="lazy" class="w-full aspect-square object-contain rounded-xl">
        <figcaption class="text-xs text-[#5B7472] mt-2.5 px-1">D-mannose and cranberry amounts are disclosed. Images: Physician's Choice.</figcaption>
    </figure>
</div>

<p>This is a general probiotic with two ingredients aimed at urinary health. The amounts deserve a closer look.</p>

<ul>
    <li><strong>D-mannose, 60 mg.</strong> A 2024 trial gave 598 women with repeat urinary tract infections either 2,000 mg a day or a placebo for six months. D-mannose did not lower the infection rate, and the authors advised against it for prevention. This capsule has about 3% of that dose.</li>
    <li><strong>Cranberry fruit powder, 50 mg.</strong> Cranberry has better support. A 2023 Cochrane review of 50 studies found it probably lowers the risk of repeat infections in women who get them often. The label does not state the content of PACs, the compounds thought to do the work, so we cannot compare it with the products studied.</li>
</ul>

<p><strong>Watch for:</strong> do not use this product to treat a urinary tract infection. Burning, fever or back pain needs medical care. If you only want digestive support, the 60 Billion formula has more strains for nearly the same price.</p>

<h2>Fiber Jelly: Convenient, With Two Cautions</h2>

<div class="not-prose my-8">
    <figure class="bg-white rounded-2xl border border-[#E3ECEA] p-3">
        <img src="/images/physicianschoice/fiber-jelly.webp" alt="Physician's Choice Fiber Jelly watermelon box and stick" loading="lazy" class="w-full aspect-[4/3] object-cover rounded-xl">
        <figcaption class="text-xs text-[#5B7472] mt-2.5 px-1">Each box holds seven sticks. Image: Physician's Choice.</figcaption>
    </figure>
</div>

<p>One stick gives you 6 g of fiber, 21% of the Daily Value, for 30 calories. The fiber comes from soluble corn fiber and guar fiber. That is a useful amount for a snack. For constipation, though, a 2022 meta-analysis found clear benefits mainly above 10 g of added fiber a day, with psyllium among the best supported types. Plain psyllium powder is a better-studied choice for that goal.</p>

<p><strong>Caution one: chromium.</strong> Each stick has 600 mcg, or 1,714% of the Daily Value, and the brand allows up to two sticks a day. The US has not set an upper limit for chromium. The National Institutes of Health warns that chromium taken with insulin or other diabetes medicine might cause low blood sugar. As for weight, a Cochrane review found an average loss of about 1.1 kg more than placebo and called the benefit debatable.</p>

<p><strong>Caution two: xylitol.</strong> Each stick has 2 g. Xylitol is safe for most people but <strong>dangerous for dogs</strong>, even in small amounts. Keep the box out of reach of pets.</p>

<h2>Is Physician's Choice Third-Party Tested?</h2>

<p>The company says yes. It states that every batch is checked by an outside laboratory before it ships, names Eurofins and Light Labs as partners, and lists tests for potency, live bacteria counts, heavy metals and harmful microbes. That is more detail than many brands give.</p>

<p>The missing piece is proof you can read. We did not find batch reports or a lookup tool on the pages we checked. The certifications it mentions, such as NSF cGMP, apply to some of the factories it uses. They are not a seal on each finished product. If you want to see results, ask customer service for the certificate of analysis for your lot number.</p>

<h2>Who Is Behind the Brand?</h2>

<p>Physician's Choice was started by Logan Chierotti, who is still its chief executive. The "Developed with Doctors" line on the box refers to a Scientific Advisory Board. The company lists eight members, including a gastroenterologist, a pediatric gastroenterologist and an OB/GYN, along with naturopathic doctors and a nutritionist.</p>

<p>An advisory board is a good sign, but the company picks its members, and it does not replace advice from your own doctor. The company's story page also describes the founder's hearing returning after taking arnica. Treat that as a personal story, not as evidence.</p>

<p>For completeness, a <a href="https://www.classaction.org/news/class-action-lawsuit-challenges-jb7s-protein-daily-value-claims-for-physicians-choice-collagen-peptides" target="_blank" rel="noopener noreferrer nofollow">proposed class action filed in 2019</a> challenged the protein claims on the brand's collagen powder. We did not review that product, and we could not find how the case ended.</p>

<h2>Refunds, Subscriptions and Customer Ratings</h2>

<ul>
    <li><strong>Refunds are generous.</strong> You can get a full refund within 60 days of purchase, and the policy says no return is required. After that, only unopened items are accepted.</li>
    <li><strong>Subscriptions are easy to leave.</strong> You can skip, change or cancel online. The company says it emails you three days before each renewal.</li>
    <li><strong>Shipping is free over \$35</strong> on US orders. Subscription orders ship free.</li>
</ul>

<p>On Trustpilot, the company scores 4.8 out of 5 from 722 reviews. Several of the recent ones we read praise the support team rather than long-term results. The brand's own store also shows high scores, but 60 Billion Probiotic and Collagen Peptides display the same rating and the same count of 5,812 reviews. We would not read that number as feedback on the probiotic alone.</p>

<h2>Who Should Buy, and Who Should Not</h2>

<ul>
    <li><strong>Good fit:</strong> you are a healthy adult who wants to try a multi-strain probiotic for a month or two, at a fair price and with an easy refund.</li>
    <li><strong>Poor fit:</strong> you want exact amounts of each strain or enzyme, or you hope a supplement will replace care for IBS, reflux, an infection or ongoing pain.</li>
    <li><strong>Ask a clinician first:</strong> you have a weakened immune system, are seriously ill, are pregnant or breastfeeding, or take insulin, other diabetes medicine or blood thinners.</li>
</ul>

<p>See a doctor promptly for blood in your stool, unexplained weight loss, trouble swallowing or a lasting change in bowel habits.</p>

<h2>How to Get 40% Off</h2>

<p>Open our partner link and add what you want to your cart. When we tested it on December 29, 2026, the discount took 40% off a one-time order of all four products in this review. You do not need a subscription. Offers can change, so confirm the discount in your cart before you pay. One bottle on its own falls below the \$35 free shipping mark, so check the shipping fee too.</p>

<div class="not-prose mt-10 rounded-3xl overflow-hidden bg-[#0C2B2E] text-white">
    <div class="grid grid-cols-1 sm:grid-cols-12 items-stretch">
        <div class="sm:col-span-5 bg-[#EDF7F4]">
            <img src="/images/physicianschoice/60-billion-probiotic.webp" alt="Physician's Choice 60 Billion Probiotic bottle and box" loading="lazy" class="w-full h-56 sm:h-full object-contain">
        </div>
        <div class="sm:col-span-7 p-6 sm:p-8 space-y-4">
            <h3 class="font-serif text-2xl font-semibold text-white leading-tight">Our pick: one bottle of 60 Billion Probiotic</h3>
            <p class="text-sm text-white/85 leading-relaxed">Try a single bottle for 30 days and keep a short note of your symptoms. If nothing changes, use the 60-day refund.</p>
            <a href="{$refUrl}" {$linkAttributes} class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#0F8B7D] hover:bg-[#0A6E63] text-white text-sm font-bold transition">
                <span>Get 40% Off at Physician's Choice</span><span aria-hidden="true">&rarr;</span>
            </a>
            <p class="text-xs text-white/70">Partner link. We may earn a commission at no extra cost to you.</p>
        </div>
    </div>
</div>

<p><em>These statements have not been evaluated by the Food and Drug Administration. These products are not intended to diagnose, treat, cure or prevent any disease.</em></p>
HTML;
    }
}
