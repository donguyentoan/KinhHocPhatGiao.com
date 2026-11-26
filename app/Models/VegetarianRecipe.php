<?php

namespace App\Models;

use App\Models\Concerns\ResolvesStorageImageUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class VegetarianRecipe extends Model
{
    use HasFactory;
    use ResolvesStorageImageUrl;

    public const DIFFICULTY_DE = 'de';

    public const DIFFICULTY_TRUNG_BINH = 'trung-binh';

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'ingredients',
        'content',
        'health_tips',
        'image_url',
        'prep_minutes',
        'servings',
        'difficulty',
        'published_at',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_featured' => 'boolean',
        'prep_minutes' => 'integer',
        'servings' => 'integer',
        'sort_order' => 'integer',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function isPublished(): bool
    {
        return $this->published_at !== null && $this->published_at->lte(now());
    }

    public function teaser(): string
    {
        // Cache trong static để tránh preg_replace + Str::limit lặp lại
        static $cache = [];

        $cacheKey = spl_object_id($this);
        if (isset($cache[$cacheKey])) {
            return $cache[$cacheKey];
        }

        if (filled($this->excerpt)) {
            return $cache[$cacheKey] = $this->excerpt;
        }

        return $cache[$cacheKey] = Str::limit(preg_replace('/\s+/', ' ', (string) $this->content), 160);
    }

    public function difficultyLabel(): string
    {
        return match ($this->difficulty) {
            self::DIFFICULTY_TRUNG_BINH => 'Trung bình',
            default => 'Dễ',
        };
    }

    public function resolvedImageUrl(): string
    {
        return $this->resolveStorageImageUrl($this->image_url);
    }

    public static function slugFromTitle(string $title): string
    {
        return Str::slug($title) ?: 'mon-chay';
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('published_at');
    }
}
