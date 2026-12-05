<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'subtitle',
    'brand_label',
    'cta_label',
    'cta_url',
    'image_path',
    'video_url',
    'placement',
    'sort_order',
    'is_active',
])]
class Banner extends Model
{
    public const PLACEMENT_TOP_AD = 'top_ad';

    public const PLACEMENT_HERO = 'hero';

    public const PLACEMENT_SPOTLIGHT = 'spotlight';

    public const PLACEMENT_PROMO_STRIP = 'promo_strip';

    public const PLACEMENTS = [
        self::PLACEMENT_TOP_AD => 'Banner Iklan Atas (Video / Leaderboard)',
        self::PLACEMENT_HERO => 'Banner Utama (Carousel)',
        self::PLACEMENT_SPOTLIGHT => 'Spotlight Samping Hero',
        self::PLACEMENT_PROMO_STRIP => 'Banner Promo Tengah',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Scope active banners ordered by sort order.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Determine whether this banner has a video source configured.
     */
    public function hasVideo(): bool
    {
        return is_string($this->video_url) && trim($this->video_url) !== '';
    }

    /**
     * Extract a privacy-enhanced YouTube embed URL when video_url points to YouTube.
     */
    public function youtubeEmbedUrl(): ?string
    {
        if (! $this->hasVideo()) {
            return null;
        }

        $url = trim((string) $this->video_url);
        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/', $url, $matches) !== 1) {
            return null;
        }

        $id = $matches[1];

        return "https://www.youtube-nocookie.com/embed/{$id}?autoplay=1&mute=1&loop=1&playlist={$id}&controls=0&modestbranding=1&rel=0&iv_load_policy=3&disablekb=1&fs=0&playsinline=1";
    }

    /**
     * Determine whether video_url is a direct MP4/WebM file or URL rather than YouTube.
     */
    public function isDirectVideo(): bool
    {
        return $this->hasVideo() && $this->youtubeEmbedUrl() === null;
    }
}
