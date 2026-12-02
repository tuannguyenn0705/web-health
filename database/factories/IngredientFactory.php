<?php

namespace Database\Factories;

use App\Models\Ingredient;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Ingredient>
 */
class IngredientFactory extends Factory
{
    protected $model = Ingredient::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true).' Chelate';

        return [
            'name' => ucwords($name),
            'slug' => Str::slug($name),
            'scientific_name' => 'Magnesium Bisglycinate Chelate',
            'category' => fake()->randomElement(array_keys(Ingredient::CATEGORIES)),
            'evidence_grade' => fake()->randomElement(['A', 'B', 'C']),
            'human_studies_count' => fake()->numberBetween(12, 180),
            'primary_benefits' => [
                'Supports slow-wave sleep architecture',
                'Promotes parasympathetic nervous system recovery',
                'Assists cellular ATP synthesis',
            ],
            'clinical_dosage' => '300–400 mg elemental daily',
            'optimal_timing' => '45–60 minutes before sleep',
            'synergies' => 'Vitamin D3, Pyridoxal-5-Phosphate (Vitamin B6)',
            'cautions_interactions' => 'Separate by at least 2 hours from oral tetracyclines, fluoroquinolones, or bisphosphonates.',
            'summary' => fake()->paragraph(2),
            'mechanism_of_action' => fake()->paragraph(3),
            'is_featured' => true,
        ];
    }
}
