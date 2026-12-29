<?php

namespace Tests\Feature;

use App\Models\Deal;
use App\Models\Ingredient;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalewellHealthPlatformTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_homepage_renders_halewell_sections_and_zero_legacy_ai_remnants(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSeeText('Halewell');
        $response->assertSeeText('What would you like to improve?');
        $response->assertSeeText('Sleep Science');
        $response->assertDontSee('Vitalis Journal');
        $response->assertDontSee('vitalisjournal');
        $response->assertSee('editorial@halewell.net');
        $response->assertDontSee('#C85A32');
        $response->assertSeeText('Quick Daily Protein & Hydration Check');
        $response->assertSeeText('Daily Wellness Routine & Supplement Stack Builder');
        $response->assertSeeText('Clinical Ingredient & Dosage Matrix');
        $response->assertSeeText('Medical Disclaimer');
        $response->assertSeeText('Food and Drug Administration');

        $html = $response->getContent();
        $this->assertStringNotContainsStringIgnoringCase('aihubinsider', $html);
        $this->assertStringNotContainsStringIgnoringCase('AI Hub Insider', $html);
        $this->assertStringNotContainsString('G-282N4KZ1Z7', $html);
    }

    public function test_google_analytics_tag_renders_only_when_configured(): void
    {
        config(['services.google_analytics.id' => null]);
        $withoutGa = $this->get(route('home'))->getContent();
        $this->assertStringNotContainsString('googletagmanager.com/gtag/js', $withoutGa);

        config(['services.google_analytics.id' => 'G-HALEWELL999']);
        $withGa = $this->get(route('home'))->getContent();
        $this->assertStringContainsString('G-HALEWELL999', $withGa);
    }

    public function test_ingredient_evidence_matrix_index_filters_and_detail_monograph(): void
    {
        $deal = Deal::factory()->create([
            'brand_name' => 'Thorne',
            'title' => 'Thorne Magnesium Bisglycinate',
            'is_active' => true,
        ]);

        $gradeA = Ingredient::factory()->create([
            'name' => 'Magnesium Bisglycinate',
            'slug' => 'magnesium-bisglycinate',
            'category' => 'Minerals',
            'evidence_grade' => 'A',
            'human_studies_count' => 64,
            'clinical_dosage' => '300–400 mg elemental daily',
        ]);
        $gradeA->deals()->attach($deal->id);

        Ingredient::factory()->create([
            'name' => 'Nicotinamide Riboside',
            'slug' => 'nicotinamide-riboside',
            'category' => 'Longevity Compounds',
            'evidence_grade' => 'B',
        ]);

        $indexResponse = $this->get(route('ingredients.index', ['grade' => 'A']));
        $indexResponse->assertOk();
        $indexResponse->assertSee('Magnesium Bisglycinate');
        $indexResponse->assertDontSee('Nicotinamide Riboside');

        $detailResponse = $this->get(route('ingredients.show', 'magnesium-bisglycinate'));
        $detailResponse->assertOk();
        $detailResponse->assertSee('Clinical Evidence Scorecard');
        $detailResponse->assertSee('300–400 mg elemental daily');
        $detailResponse->assertSee('Thorne Magnesium Bisglycinate');
    }

    public function test_all_four_health_calculators_and_routine_builder_render_cleanly(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('tools.index'))->assertOk()->assertSeeText('Interactive Health & Biomarker Calculators');

        $calculatorSlugs = [
            'protein-macro-calculator',
            'sleep-cycle-planner',
            'hydration-electrolyte-calculator',
            'cardiometabolic-ratio-calculator',
        ];

        foreach ($calculatorSlugs as $slug) {
            $res = $this->get(route('tools.show', $slug));
            $res->assertOk();
            $res->assertSee('Educational wellness estimator only');
        }

        $this->get('/tools/non-existent-calculator')->assertNotFound();

        $routineResponse = $this->get(route('routine.index'));
        $routineResponse->assertOk();
        $routineResponse->assertSeeText('Daily Wellness Routine & Stack Builder');
        $routineResponse->assertSeeText('Taking Blood Thinners / Anticoagulants');
    }

    public function test_admin_can_manage_ingredient_monographs_and_linked_deals(): void
    {
        $admin = User::factory()->create();
        $deal = Deal::factory()->create([
            'brand_name' => 'Nordic Naturals',
            'title' => 'Ultimate Omega 2X',
        ]);

        $storeResponse = $this->actingAs($admin)->post(route('admin.ingredients.store'), [
            'name' => 'Astaxanthin Carotenoid',
            'scientific_name' => 'Haematococcus pluvialis ketocarotenoid',
            'category' => 'Longevity Compounds',
            'evidence_grade' => 'B',
            'human_studies_count' => 42,
            'clinical_dosage' => '6–12 mg daily with lipid meal',
            'optimal_timing' => 'Midday with dietary fat',
            'synergies' => 'Omega-3 EPA/DHA',
            'cautions_interactions' => 'Monitor alongside 5-alpha-reductase inhibitors or antihypertensives.',
            'summary' => 'Lipid-soluble marine xanthophyll carotenoid spanning cell membranes.',
            'primary_benefits_text' => "Protects phospholipid bilayers from singlet oxygen\nSupports dermal UV resilience",
            'is_featured' => '1',
            'deals' => [$deal->id],
        ]);

        $storeResponse->assertRedirect(route('admin.ingredients.index'));
        $ingredient = Ingredient::where('slug', 'astaxanthin-carotenoid')->firstOrFail();
        $this->assertCount(1, $ingredient->deals);

        $updateResponse = $this->actingAs($admin)->put(route('admin.ingredients.update', $ingredient), [
            'name' => 'Astaxanthin Carotenoid',
            'scientific_name' => 'Haematococcus pluvialis ketocarotenoid',
            'category' => 'Longevity Compounds',
            'evidence_grade' => 'A',
            'human_studies_count' => 55,
            'clinical_dosage' => '8–12 mg daily',
            'summary' => 'Updated clinical summary.',
            'deals' => [],
        ]);

        $updateResponse->assertRedirect(route('admin.ingredients.index'));
        $this->assertDatabaseHas('ingredients', [
            'id' => $ingredient->id,
            'evidence_grade' => 'A',
            'human_studies_count' => 55,
        ]);

        $deleteResponse = $this->actingAs($admin)->delete(route('admin.ingredients.destroy', $ingredient));
        $deleteResponse->assertRedirect(route('admin.ingredients.index'));
        $this->assertDatabaseMissing('ingredients', ['id' => $ingredient->id]);
    }

    public function test_humehealth_review_renders_promo_modal_banners_and_referral_deals(): void
    {
        $this->seed(DatabaseSeeder::class);

        $reviewResponse = $this->get(route('posts.show', 'hume-health-review-band-2-body-pod-longevity-ecosystem'));

        $reviewResponse->assertOk();
        $reviewResponse->assertSee('id="postPromoAlertModal"', false);
        $reviewResponse->assertSeeText('Hume Band 2.0 & Body Pod Holiday Longevity Sale');
        $reviewResponse->assertSeeText('Hume Bundle (Band 2.0 + Body Pod)');
        $reviewResponse->assertSee('/images/humehealth/holiday-banner-band.webp', false);
        $reviewResponse->assertSee('https://www.humehealth.com/DUC29029', false);
        $reviewResponse->assertDontSee('\$349', false);

        $otherSlug = Post::whereNull('promo_card')->value('slug');
        $this->assertNotEmpty($otherSlug);
        $nonPromoResponse = $this->get(route('posts.show', $otherSlug));
        $nonPromoResponse->assertOk();
        $nonPromoResponse->assertDontSee('id="postPromoAlertModal"', false);

        $dealsResponse = $this->get(route('deals.index', ['category' => 'wearables-labs']));
        $dealsResponse->assertOk();
        $dealsResponse->assertSeeText('Hume Bundle (Hume Band 2.0 + Body Pod)');
        $dealsResponse->assertSee('https://www.humehealth.com/DUC29029', false);
    }

    public function test_brainmd_review_renders_offer_deals_and_no_unverified_reviewer(): void
    {
        $this->seed(DatabaseSeeder::class);

        $post = Post::where('slug', 'brainmd-review-happy-saffron-gaba-omega-3-creatine')->firstOrFail();
        $this->assertNull($post->reviewer_name);

        $response = $this->get(route('posts.show', $post->slug));

        $response->assertOk();
        $response->assertSee('id="postPromoAlertModal"', false);
        $response->assertSee('https://www.brainmd.com/NGUYN36993', false);
        $response->assertSeeText('Halewell Review Summary');
        $response->assertSeeText('We did not run our own lab tests');
        $response->assertSeeText('$53.95');
        $response->assertDontSee('\$', false);
        $response->assertDontSeeText('Medically Reviewed by');
        $response->assertDontSeeText('Halewell Lab Summary');

        foreach (Post::whereIn('slug', [
            'creatine-monohydrate-cognitive-aging-memory-sleep-deprivation-trials',
            'omega-3-fish-oil-oxidation-totox-heavy-metal-lab-review',
        ])->get() as $linkedPost) {
            $response->assertSee('/posts/'.$linkedPost->slug, false);
            $this->get(route('posts.show', $linkedPost->slug))->assertOk();
        }

        $this->get(route('deals.index'))
            ->assertOk()
            ->assertSeeText('BrainMD Smart Creatine+ (NSF Certified for Sport)');
    }

    public function test_physicians_choice_review_renders_offer_deals_and_no_unverified_reviewer(): void
    {
        $this->seed(DatabaseSeeder::class);

        $post = Post::where('slug', 'physicians-choice-review-probiotic-digestive-enzymes-fiber-jelly')->firstOrFail();
        $this->assertNull($post->reviewer_name);

        $response = $this->get(route('posts.show', $post->slug));

        $response->assertOk();
        $response->assertSee('id="postPromoAlertModal"', false);
        $response->assertSee('https://www.physicianschoice.com/NGUYN63732', false);
        $response->assertSeeText('Halewell Review Summary');
        $response->assertSeeText('We did not run our own lab tests');
        $response->assertSeeText('$17.98');
        $response->assertDontSee('\$', false);
        $response->assertDontSeeText('Medically Reviewed by');
        $response->assertDontSeeText('Halewell Lab Summary');
        $response->assertDontSeeText('Limited-Time Pricing');

        $linkedSlug = 'gut-brain-axis-synbiotics-probiotic-strains-gastric-survival-trials';
        $response->assertSee('/posts/'.$linkedSlug, false);
        $this->get(route('posts.show', $linkedSlug))->assertOk();

        $this->get(route('deals.index'))
            ->assertOk()
            ->assertSeeText("Physician's Choice 60 Billion Probiotic (10 Strains)");

        $deal = Deal::where('brand_name', "Physician's Choice")->firstOrFail();
        $this->assertNull($deal->purity_score);
        $this->view('deals._card', ['deal' => $deal])->assertDontSee('Independent COA verified');
    }
}
