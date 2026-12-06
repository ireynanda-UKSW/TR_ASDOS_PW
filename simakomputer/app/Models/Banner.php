<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Eloquent untuk tabel "banners" (banner video iklan atas, hero carousel, spotlight, dan promo strip).
 */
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
     * Mengatur konversi tipe data urutan tampil (integer) dan status aktif (boolean).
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
     * Query scope untuk mengambil banner aktif secara berurutan berdasarkan sort_order lalu id.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Mengecek apakah banner memiliki sumber video (MP4 lokal, URL video, atau tautan YouTube).
     */
    public function hasVideo(): bool
    {
        return is_string($this->video_url) && trim($this->video_url) !== '';
    }

    /**
     * Mengekstrak ID video YouTube dari video_url lalu mengubahnya ke URL embed tanpa kontrol
     * (autoplay, mute, loop) menggunakan domain youtube-nocookie.com.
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
     * Mengecek apakah video_url adalah file video langsung (MP4/WebM) dan bukan tautan YouTube.
     */
    public function isDirectVideo(): bool
    {
        return $this->hasVideo() && $this->youtubeEmbedUrl() === null;
    }
}
