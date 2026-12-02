<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Ingredient extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'Minerals' => 'Essential Minerals',
        'Amino Acids' => 'Amino Acids & Ergogenics',
        'Longevity Compounds' => 'Cellular Longevity Compounds',
        'Omega Fatty Acids' => 'Omega Fatty Acids & Lipids',
        'Microbiome' => 'Probiotics & Microbiome',
        'Adaptogens' => 'Adaptogens & Nootropics',
        'Vitamins' => 'Fat- & Water-Soluble Vitamins',
    ];

    public const EVIDENCE_GRADES = [
        'A' => 'Grade A: Strong Human RCTs',
        'B' => 'Grade B: Moderate Clinical Evidence',
        'C' => 'Grade C: Emerging Research',
    ];

    protected $fillable = [
        'name',
        'slug',
        'scientific_name',
        'category',
        'evidence_grade',
        'human_studies_count',
        'primary_benefits',
        'clinical_dosage',
        'optimal_timing',
        'synergies',
        'cautions_interactions',
        'summary',
        'mechanism_of_action',
        'is_featured',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'primary_benefits' => 'array',
            'human_studies_count' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    public function deals(): BelongsToMany
    {
        return $this->belongsToMany(Deal::class)->withTimestamps();
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function getEvidenceLabelAttribute(): string
    {
        return self::EVIDENCE_GRADES[$this->evidence_grade] ?? 'Grade B: Moderate Clinical Evidence';
    }
}
