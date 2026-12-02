<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'parent_id',
        'order',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Return distinct editorial accent classes per health category so pages feel vibrant and color-coded.
     *
     * @return array{pill: string, solid: string, dot: string, border: string}
     */
    public function getThemeAttribute(): array
    {
        return match ($this->slug) {
            'sleep-science' => [
                'pill' => 'bg-[#EEF2FA] text-[#28406E] border-[#D5E0F2]',
                'solid' => 'bg-[#28406E] text-white',
                'dot' => 'bg-[#3B5BA5]',
                'border' => 'hover:border-[#3B5BA5]/50',
            ],
            'nutrition-diet' => [
                'pill' => 'bg-[#FDF2EC] text-[#B84A24] border-[#F4D7C8]',
                'solid' => 'bg-[#C85A32] text-white',
                'dot' => 'bg-[#C85A32]',
                'border' => 'hover:border-[#C85A32]/50',
            ],
            'longevity-aging' => [
                'pill' => 'bg-[#FEF6E6] text-[#9A5B0A] border-[#F3DFB6]',
                'solid' => 'bg-[#B4690E] text-white',
                'dot' => 'bg-[#D97706]',
                'border' => 'hover:border-[#D97706]/50',
            ],
            'metabolic-health' => [
                'pill' => 'bg-[#FCEEF1] text-[#A32940] border-[#F2CFD7]',
                'solid' => 'bg-[#B8334A] text-white',
                'dot' => 'bg-[#B8334A]',
                'border' => 'hover:border-[#B8334A]/50',
            ],
            'mental-clarity' => [
                'pill' => 'bg-[#EBF6F8] text-[#0E5E6F] border-[#C7E5EB]',
                'solid' => 'bg-[#0F6A7B] text-white',
                'dot' => 'bg-[#0F6A7B]',
                'border' => 'hover:border-[#0F6A7B]/50',
            ],
            default => [
                'pill' => 'bg-[#EEF4F0] text-[#1B6B50] border-[#DFEAE2]',
                'solid' => 'bg-[#1B6B50] text-white',
                'dot' => 'bg-[#1B6B50]',
                'border' => 'hover:border-[#1B6B50]/50',
            ],
        };
    }
}
