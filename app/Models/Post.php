<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Post extends Model
{
    use HasFactory;

    public const EVIDENCE_GRADES = [
        'A' => 'Grade A: Strong Human RCTs',
        'B' => 'Grade B: Moderate Clinical Data',
        'C' => 'Grade C: Emerging Mechanistic Research',
    ];

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'category_id',
        'user_id',
        'status',
        'type',
        'reviewer_name',
        'reviewer_credentials',
        'evidence_grade',
        'key_takeaways',
        'clinical_references',
        'promo_card',
        'views_count',
        'is_featured',
        'published_at',
        'last_medically_reviewed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
            'last_medically_reviewed_at' => 'datetime',
            'views_count' => 'integer',
            'key_takeaways' => 'array',
            'clinical_references' => 'array',
            'promo_card' => 'array',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class)->withTimestamps();
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->where('published_at', '<=', now());
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        if (in_array($type, ['guide', 'tutorial'], true)) {
            return $query->whereIn('type', ['guide', 'tutorial']);
        }

        return $query->where('type', $type);
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    public function getFeaturedImageUrlAttribute(): ?string
    {
        if (! $this->featured_image) {
            return null;
        }

        if (
            str_starts_with($this->featured_image, 'http://')
            || str_starts_with($this->featured_image, 'https://')
            || str_starts_with($this->featured_image, '/')
        ) {
            return $this->featured_image;
        }

        return Storage::url($this->featured_image);
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'news' => 'Health News',
            'review' => 'Lab Review',
            'guide', 'tutorial' => 'Protocol & Guide',
            default => 'Clinical Article',
        };
    }

    public function getReadingMinutesAttribute(): int
    {
        $wordCount = str_word_count(strip_tags((string) $this->content));

        return max(1, (int) ceil($wordCount / 210));
    }
}
