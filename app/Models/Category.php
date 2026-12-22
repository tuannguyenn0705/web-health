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
     * @return array{tagline: string, pill: string, solid: string, dot: string, border: string, soft: string, text: string, icon: string}
     */
    public function getThemeAttribute(): array
    {
        return match ($this->slug) {
            'sleep-science' => [
                'tagline' => 'Fall asleep faster, wake up restored',
                'pill' => 'bg-[#EEF1FB] text-[#2F4A9E] border-[#D9E0F6]',
                'solid' => 'bg-[#3F5BB5] text-white',
                'dot' => 'bg-[#3F5BB5]',
                'border' => 'hover:border-[#3F5BB5]/50',
                'soft' => 'bg-[#EEF1FB]',
                'text' => 'text-[#2F4A9E]',
                'icon' => 'M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z',
            ],
            'nutrition-diet' => [
                'tagline' => 'Eat well without the confusion',
                'pill' => 'bg-[#EAF6EE] text-[#23754A] border-[#CFEAD8]',
                'solid' => 'bg-[#2E8B57] text-white',
                'dot' => 'bg-[#2E8B57]',
                'border' => 'hover:border-[#2E8B57]/50',
                'soft' => 'bg-[#EAF6EE]',
                'text' => 'text-[#23754A]',
                'icon' => 'M12 21c-4-2-7-6-7-11a7 7 0 0 1 14 0c0 5-3 9-7 11zM12 21V9m0 4 3-3m-3 6-3-3',
            ],
            'longevity-aging' => [
                'tagline' => 'Stay strong and sharp for decades',
                'pill' => 'bg-[#E6F5F2] text-[#0A6E63] border-[#C6E8E1]',
                'solid' => 'bg-[#0F8B7D] text-white',
                'dot' => 'bg-[#0F8B7D]',
                'border' => 'hover:border-[#0F8B7D]/50',
                'soft' => 'bg-[#E6F5F2]',
                'text' => 'text-[#0A6E63]',
                'icon' => 'M12 3v18M7 7c0 3 5 3 5 5s-5 2-5 5m10-10c0 3-5 3-5 5s5 2 5 5',
            ],
            'metabolic-health' => [
                'tagline' => 'Heart, blood sugar and energy',
                'pill' => 'bg-[#FDEEF1] text-[#A8334B] border-[#F6D3DA]',
                'solid' => 'bg-[#C2415A] text-white',
                'dot' => 'bg-[#C2415A]',
                'border' => 'hover:border-[#C2415A]/50',
                'soft' => 'bg-[#FDEEF1]',
                'text' => 'text-[#A8334B]',
                'icon' => 'M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10zM7 12h2.5l1.5-2.5 2 4 1.5-1.5H17',
            ],
            'mental-clarity' => [
                'tagline' => 'Focus, mood and brain health',
                'pill' => 'bg-[#F3EFFB] text-[#5E43A8] border-[#E2D9F5]',
                'solid' => 'bg-[#7B5CC4] text-white',
                'dot' => 'bg-[#7B5CC4]',
                'border' => 'hover:border-[#7B5CC4]/50',
                'soft' => 'bg-[#F3EFFB]',
                'text' => 'text-[#5E43A8]',
                'icon' => 'M9.5 4a3.5 3.5 0 0 0-3.4 4.3A3.5 3.5 0 0 0 6 15a3 3 0 0 0 6 1V5.5A1.5 1.5 0 0 0 9.5 4zm5 0a3.5 3.5 0 0 1 3.4 4.3A3.5 3.5 0 0 1 18 15a3 3 0 0 1-6 1',
            ],
            'gut-microbiome' => [
                'tagline' => 'Digestion, probiotics and immunity',
                'pill' => 'bg-[#F2F7E8] text-[#50701A] border-[#DDEBC6]',
                'solid' => 'bg-[#6B8E23] text-white',
                'dot' => 'bg-[#6B8E23]',
                'border' => 'hover:border-[#6B8E23]/50',
                'soft' => 'bg-[#F2F7E8]',
                'text' => 'text-[#50701A]',
                'icon' => 'M8 4c-2 0-3 1.5-3 3.5S7 11 9 11s4 1 4 3-1.5 3-3.5 3S6 18 6 20m8-16c2 0 4 1 4 3.5S16 11 15 12m-1 8c2.5 0 4-1.5 4-3.5',
            ],
            default => [
                'tagline' => 'Evidence-based everyday health',
                'pill' => 'bg-[#EDF7F4] text-[#0A6E63] border-[#DCE8E6]',
                'solid' => 'bg-[#0A6E63] text-white',
                'dot' => 'bg-[#0A6E63]',
                'border' => 'hover:border-[#0A6E63]/50',
                'soft' => 'bg-[#EDF7F4]',
                'text' => 'text-[#0A6E63]',
                'icon' => 'M12 5v14M5 12h14',
            ],
        };
    }
}
