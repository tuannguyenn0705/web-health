<?php

namespace Database\Factories;

use App\Models\Deal;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Deal>
 */
class DealFactory extends Factory
{
    protected $model = Deal::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $original = fake()->randomFloat(2, 34, 89);
        $sale = round($original * 0.8, 2);

        return [
            'brand_name' => fake()->randomElement(['Thorne', 'Momentous', 'Nordic Naturals', 'Seed', 'Sports Research']),
            'product_category' => fake()->randomElement(array_keys(Deal::PRODUCT_CATEGORIES)),
            'title' => fake()->numberBetween(15, 30).'% Off Clinical Magnesium Bisglycinate',
            'description' => fake()->sentence(10),
            'original_price' => $original,
            'sale_price' => $sale,
            'price_per_serving' => '$'.number_format($sale / 30, 2).' / serving',
            'dosage_summary' => '200 mg Elemental Magnesium • 60 Servings',
            'certification_badge' => 'NSF Certified for Sport',
            'purity_score' => 9.8,
            'image' => null,
            'affiliate_url' => fake()->url(),
            'coupon_code' => 'HALEWELL20',
            'badge_text' => '20% OFF',
            'sub_badge_text' => 'LAB VERIFIED OFFER',
            'button_text' => 'Claim Verified Offer',
            'is_active' => true,
            'is_featured' => true,
            'order' => 0,
            'clicks_count' => 0,
        ];
    }
}
