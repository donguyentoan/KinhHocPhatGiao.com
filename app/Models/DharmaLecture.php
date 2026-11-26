<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DharmaLecture extends Model
{
    use HasFactory;

    public const CATEGORY_PHAP_HOC = 'phap_hoc';

    public const CATEGORY_PHAP_HANH = 'phap_hanh';

    protected $fillable = [
        'title',
        'slug',
        'category',
        'excerpt',
        'transcript',
        'speaker',
        'audio_path',
        'duration_seconds',
        'published_at',
        'sort_order',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'duration_seconds' => 'integer',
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

    public function categoryLabel(): string
    {
        return match ($this->category) {
            self::CATEGORY_PHAP_HANH => 'Pháp hành',
            default => 'Pháp học',
        };
    }

    public function categoryBadgeClass(): string
    {
        return match ($this->category) {
            self::CATEGORY_PHAP_HANH => 'bg-[#e8f5e9] text-[#3d5c3d] border-[#c8e6c9]',
            default => 'bg-[#f5ebe0] text-[#6f4a2b] border-[#dcc8b0]',
        };
    }

    public function resolvedAudioUrl(): ?string
    {
        if (! filled($this->audio_path)) {
            return null;
        }

        if (Str::startsWith($this->audio_path, ['http://', 'https://'])) {
            return $this->audio_path;
        }

        if (! $this->isPublished()) {
            return null;
        }

        return route('lectures.audio', $this);
    }

    public function formattedDuration(): ?string
    {
        if ($this->duration_seconds === null || $this->duration_seconds <= 0) {
            return null;
        }

        $hours = intdiv($this->duration_seconds, 3600);
        $minutes = intdiv($this->duration_seconds % 3600, 60);
        $seconds = $this->duration_seconds % 60;

        if ($hours > 0) {
            return sprintf('%d:%02d:%02d', $hours, $minutes, $seconds);
        }

        return sprintf('%d:%02d', $minutes, $seconds);
    }

    public static function slugFromTitle(string $title): string
    {
        return Str::slug($title) ?: 'bai-giang';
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
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function scopeCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }
}
