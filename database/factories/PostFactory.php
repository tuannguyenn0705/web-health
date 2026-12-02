<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    protected $model = Post::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(7);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'excerpt' => fake()->paragraph(2),
            'content' => '<h2>Clinical Overview</h2><p>'.fake()->paragraph(4).'</p><h2>Dosage & Protocol</h2><p>'.fake()->paragraph(4).'</p>',
            'featured_image' => null,
            'category_id' => Category::factory(),
            'user_id' => User::factory(),
            'status' => 'published',
            'type' => fake()->randomElement(['news', 'review', 'guide']),
            'reviewer_name' => 'Dr. Clara Sterling, MD, MPH',
            'reviewer_credentials' => 'Board-Certified Internal Medicine & Preventive Longevity',
            'evidence_grade' => 'A',
            'key_takeaways' => [
                'Human randomized controlled trials support consistent daily intake at studied dosages.',
                'Third-party Certificate of Analysis verification mitigates heavy-metal contamination risks.',
            ],
            'clinical_references' => [
                [
                    'title' => 'Randomized controlled trial of micronutrient bioavailability in healthy adults',
                    'journal' => 'American Journal of Clinical Nutrition',
                    'year' => '2024',
                    'pmid' => '38192041',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/38192041/',
                ],
            ],
            'views_count' => fake()->numberBetween(120, 4800),
            'is_featured' => false,
            'published_at' => now()->subDays(2),
            'last_medically_reviewed_at' => now()->subDay(),
        ];
    }
}
