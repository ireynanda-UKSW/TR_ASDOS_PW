<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'slug',
    'brand',
    'category',
    'generation',
    'processor',
    'gpu',
    'ram',
    'storage',
    'display',
    'price',
    'original_price',
    'stock',
    'image_path',
    'description',
    'is_featured',
    'is_active',
])]
class Product extends Model
{
    public const BRANDS = [
        'ASUS ROG',
        'ASUS',
        'Acer',
        'Lenovo',
        'MSI',
        'Apple',
        'Samsung',
        'ADATA',
        'Sony',
        'simakomputer.',
    ];

    public const CATEGORIES = [
        'Laptop Gaming',
        'Ultrabook & Kreator',
        'PC Rakitan',
        'Graphic Card (VGA)',
        'Monitor',
        'Komponen PC',
        'Audio & Software',
    ];

    public const PRICE_RANGES = [
        'under_2_5' => ['label' => '< Rp 2.500.000', 'min' => 0, 'max' => 2500000],
        '2_5_to_10' => ['label' => 'Rp 2,5 Jt - 10 Jt', 'min' => 2500001, 'max' => 10000000],
        '10_to_25' => ['label' => 'Rp 10 Jt - 25 Jt', 'min' => 10000001, 'max' => 25000000],
        '25_to_40' => ['label' => 'Rp 25 Jt - 40 Jt', 'min' => 25000001, 'max' => 40000000],
        'above_40' => ['label' => '> Rp 40 Jt', 'min' => 40000001, 'max' => null],
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'original_price' => 'integer',
            'stock' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Scope active products visible in the storefront.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Get order items referencing this product.
     *
     * @return HasMany<OrderItem, $this>
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Format price in Indonesian Rupiah.
     */
    public function formattedPrice(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    /**
     * Format original price in Indonesian Rupiah when discounted.
     */
    public function formattedOriginalPrice(): ?string
    {
        if (! $this->original_price || $this->original_price <= $this->price) {
            return null;
        }

        return 'Rp ' . number_format($this->original_price, 0, ',', '.');
    }

    /**
     * Calculate discount percentage when an original price is set.
     */
    public function discountPercent(): ?int
    {
        if (! $this->original_price || $this->original_price <= $this->price) {
            return null;
        }

        return (int) round((($this->original_price - $this->price) / $this->original_price) * 100);
    }
}
