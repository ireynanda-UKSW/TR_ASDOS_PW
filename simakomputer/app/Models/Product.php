<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Eloquent untuk tabel "products" (katalog laptop, PC rakitan, VGA, monitor, dan komponen).
 */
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
     * Mengatur konversi tipe data kolom angka (harga, stok) dan boolean (unggulan, aktif).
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
     * Query scope untuk menyaring hanya produk berstatus aktif yang tampil di etalase.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Relasi One-to-Many: daftar baris item pesanan yang pernah membeli produk ini.
     *
     * @return HasMany<OrderItem, $this>
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Memformat harga jual produk menjadi string Rupiah (contoh: Rp 17.899.000).
     */
    public function formattedPrice(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    /**
     * Memformat harga coret (sebelum diskon) jika nilainya lebih besar dari harga jual.
     */
    public function formattedOriginalPrice(): ?string
    {
        if (! $this->original_price || $this->original_price <= $this->price) {
            return null;
        }

        return 'Rp ' . number_format($this->original_price, 0, ',', '.');
    }

    /**
     * Menghitung persentase potongan diskon (hemat %) dari selisih harga asli dan harga jual.
     */
    public function discountPercent(): ?int
    {
        if (! $this->original_price || $this->original_price <= $this->price) {
            return null;
        }

        return (int) round((($this->original_price - $this->price) / $this->original_price) * 100);
    }
}
