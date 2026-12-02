<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

class Deal extends Model
{
    use HasFactory;

    public const PRODUCT_CATEGORIES = [
        'longevity' => 'Longevity & Cellular Health',
        'sleep-recovery' => 'Sleep & Nervous System',
        'gut-health' => 'Gut Microbiome & Digestion',
        'metabolic-fitness' => 'Electrolytes & Metabolic Performance',
        'vitamins-minerals' => 'Foundational Vitamins & Minerals',
        'wearables-labs' => 'Biometric Wearables & Lab Testing',
    ];

    protected $fillable = [
        'brand_name',
        'product_category',
        'title',
        'description',
        'original_price',
        'sale_price',
        'price_per_serving',
        'dosage_summary',
        'certification_badge',
        'purity_score',
        'image',
        'affiliate_url',
        'coupon_code',
        'badge_text',
        'sub_badge_text',
        'button_text',
        'is_active',
        'is_featured',
        'order',
        'clicks_count',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'order' => 'integer',
            'clicks_count' => 'integer',
            'original_price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'purity_score' => 'decimal:1',
        ];
    }

    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class)->withTimestamps();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://') || str_starts_with($this->image, '/')) {
            return $this->image;
        }

        return Storage::url($this->image);
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::PRODUCT_CATEGORIES[$this->product_category] ?? 'Verified Wellness';
    }
}
