<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Deal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DealManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_deals_page_displays_lab_verified_wellness_cards(): void
    {
        Deal::factory()->create([
            'brand_name' => 'Thorne',
            'product_category' => 'sleep-recovery',
            'title' => 'Thorne Magnesium Bisglycinate Powder',
            'description' => 'NSF Certified chelated magnesium glycinate',
            'price_per_serving' => '$0.64 / serving',
            'certification_badge' => 'NSF Certified for Sport',
            'purity_score' => 9.9,
            'affiliate_url' => 'https://www.thorne.com/?ref=vitalisjournal',
            'coupon_code' => 'VITALIS20',
            'badge_text' => '20% OFF',
            'sub_badge_text' => 'NSF SPORT VERIFIED',
            'button_text' => 'Claim Verified Offer',
            'is_active' => true,
        ]);

        Deal::factory()->create([
            'title' => 'Hidden Expired Supplement Offer',
            'is_active' => false,
        ]);

        $response = $this->get(route('deals.index'));

        $response->assertOk();
        $response->assertSee('Thorne Magnesium Bisglycinate Powder');
        $response->assertSee('NSF Certified for Sport');
        $response->assertSee('Purity 9.9/10');
        $response->assertSee('$0.64 / serving');
        $response->assertSee('VITALIS20');
        $response->assertSee('Claim Verified Offer');
        $response->assertSee('https://www.thorne.com/?ref=vitalisjournal');
        $response->assertDontSee('Hidden Expired Supplement Offer');
    }

    public function test_admin_can_create_update_and_delete_lab_verified_deals(): void
    {
        $admin = User::factory()->create();

        $storeResponse = $this->actingAs($admin)->post(route('admin.deals.store'), [
            'brand_name' => 'Momentous',
            'product_category' => 'longevity',
            'title' => 'Momentous Creatine Monohydrate (Creapure)',
            'description' => 'German micronized creatine monohydrate',
            'original_price' => '39.95',
            'sale_price' => '31.96',
            'price_per_serving' => '$0.35 / serving',
            'dosage_summary' => '5,000 mg Creapure • 90 Servings',
            'certification_badge' => 'NSF Certified for Sport',
            'purity_score' => '9.9',
            'affiliate_url' => 'https://www.livemomentous.com/?ref=vitalisjournal',
            'coupon_code' => 'VITALIS20',
            'badge_text' => '20% OFF',
            'sub_badge_text' => 'LAB VERIFIED OFFER',
            'button_text' => 'Claim Verified Offer',
            'order' => 1,
            'is_active' => '1',
        ]);

        $storeResponse->assertRedirect(route('admin.deals.index'));
        $this->assertDatabaseHas('deals', [
            'brand_name' => 'Momentous',
            'title' => 'Momentous Creatine Monohydrate (Creapure)',
            'is_active' => true,
        ]);

        $deal = Deal::firstOrFail();

        $updateResponse = $this->actingAs($admin)->put(route('admin.deals.update', $deal), [
            'brand_name' => 'Momentous',
            'product_category' => 'longevity',
            'title' => 'Momentous Creatine Monohydrate Travel Packs',
            'description' => 'Updated travel sachet bundle',
            'affiliate_url' => 'https://www.livemomentous.com/travel?ref=vitalisjournal',
            'purity_score' => '9.8',
            'order' => 2,
            'is_active' => '1',
        ]);

        $updateResponse->assertRedirect(route('admin.deals.index'));
        $this->assertDatabaseHas('deals', [
            'id' => $deal->id,
            'title' => 'Momentous Creatine Monohydrate Travel Packs',
        ]);

        $deleteResponse = $this->actingAs($admin)->delete(route('admin.deals.destroy', $deal));
        $deleteResponse->assertRedirect(route('admin.deals.index'));
        $this->assertDatabaseMissing('deals', ['id' => $deal->id]);
    }

    public function test_update_post_type_is_no_longer_accepted(): void
    {
        $admin = User::factory()->create();
        $category = Category::create([
            'name' => 'Nutrition & Diet',
            'slug' => 'nutrition-diet',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'Invalid Legacy Type Check',
            'content' => '<p>Content</p>',
            'category_id' => $category->id,
            'type' => 'update',
            'status' => 'published',
        ]);

        $response->assertSessionHasErrors('type');
    }

    public function test_deals_paginate_15_per_page_with_custom_pagination_bar(): void
    {
        Deal::factory()->count(20)->create([
            'is_active' => true,
        ]);

        $response = $this->get(route('deals.index'));

        $response->assertOk();
        $response->assertSeeText('Showing 1 to 15 of 20 results');
        $response->assertSee('?page=2', false);
    }

    public function test_deal_click_tracking_increments_clicks_and_redirects(): void
    {
        $deal = Deal::factory()->create([
            'affiliate_url' => 'https://seed.com/daily-synbiotic?ref=vitalisjournal',
            'clicks_count' => 0,
        ]);

        $response = $this->get(route('deals.go', $deal));

        $response->assertRedirect('https://seed.com/daily-synbiotic?ref=vitalisjournal');
        $this->assertDatabaseHas('deals', [
            'id' => $deal->id,
            'clicks_count' => 1,
        ]);
    }

    public function test_static_trust_and_legal_pages_and_sitemap_are_accessible(): void
    {
        $slugs = [
            'about-us',
            'medical-review-board',
            'affiliate-disclosure',
            'medical-disclaimer',
            'privacy-policy',
            'terms-of-service',
            'contact',
        ];

        foreach ($slugs as $slug) {
            $this->get(route('pages.show', $slug))->assertOk();
        }

        $sitemapResponse = $this->get(route('sitemap'));
        $sitemapResponse->assertOk();
        $sitemapResponse->assertSee('<urlset', false);
        $sitemapResponse->assertSee('/routine-builder', false);
        $sitemapResponse->assertSee('/tools/protein-macro-calculator', false);
    }

    public function test_visitor_can_subscribe_to_newsletter(): void
    {
        $response = $this->post(route('newsletter.subscribe'), [
            'email' => 'clinician@vitalisjournal.org',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('subscribers', [
            'email' => 'clinician@vitalisjournal.org',
            'is_active' => true,
        ]);
    }
}
