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
    'placement',
    'sort_order',
    'is_active',
])]
class Banner extends Model
{
    public const PLACEMENT_HERO = 'hero';

    public const PLACEMENT_SPOTLIGHT = 'spotlight';

    public const PLACEMENT_PROMO_STRIP = 'promo_strip';

    public const PLACEMENTS = [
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
}
