<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * Controller halaman etalase publik simakomputer. (beranda toko, filter katalog, dan detail produk).
 */
class StorefrontController extends Controller
{
    /**
     * Menampilkan beranda utama toko beserta banner video iklan atas, hero carousel,
     * spotlight, banner promo, galeri 7 kategori, hitungan merek/kategori, dan daftar produk
     * yang dapat disaring berdasarkan kata kunci (q), merek, kategori, rentang harga, serta urutan.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $brand = trim((string) $request->query('brand', ''));
        $category = trim((string) $request->query('category', ''));
        $priceRange = trim((string) $request->query('price_range', ''));
        $sort = trim((string) $request->query('sort', 'featured'));

        $allActiveProducts = Product::query()
            ->active()
            ->orderByDesc('is_featured')
            ->orderBy('id')
            ->get();

        $topAdBanner = Banner::query()
            ->active()
            ->where('placement', Banner::PLACEMENT_TOP_AD)
            ->first();

        $heroBanners = Banner::query()
            ->active()
            ->where('placement', Banner::PLACEMENT_HERO)
            ->get()
            ->map(function (Banner $banner) use ($allActiveProducts): Banner {
                $banner->setAttribute(
                    'showcase_products',
                    $this->resolveBannerProducts($banner, $allActiveProducts, 4)
                );

                return $banner;
            });

        $spotlightBanners = Banner::query()
            ->active()
            ->where('placement', Banner::PLACEMENT_SPOTLIGHT)
            ->limit(2)
            ->get()
            ->map(function (Banner $banner) use ($allActiveProducts): Banner {
                $banner->setAttribute(
                    'showcase_products',
                    $this->resolveBannerProducts($banner, $allActiveProducts, 2)
                );

                return $banner;
            });

        $promoBanners = Banner::query()
            ->active()
            ->where('placement', Banner::PLACEMENT_PROMO_STRIP)
            ->limit(2)
            ->get()
            ->map(function (Banner $banner) use ($allActiveProducts): Banner {
                $banner->setAttribute(
                    'showcase_products',
                    $this->resolveBannerProducts($banner, $allActiveProducts, 3)
                );

                return $banner;
            });

        $featuredProducts = $allActiveProducts
            ->where('is_featured', true)
            ->sortByDesc('price')
            ->take(3)
            ->values();

        $productsQuery = Product::query()->active();

        if ($search !== '') {
            $productsQuery->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('processor', 'like', "%{$search}%")
                    ->orWhere('gpu', 'like', "%{$search}%")
                    ->orWhere('generation', 'like', "%{$search}%");
            });
        }

        if ($brand !== '') {
            $productsQuery->where('brand', $brand);
        }

        if ($category !== '') {
            $productsQuery->where('category', $category);
        }

        if ($priceRange !== '' && array_key_exists($priceRange, Product::PRICE_RANGES)) {
            $range = Product::PRICE_RANGES[$priceRange];
            $productsQuery->where('price', '>=', $range['min']);
            if ($range['max'] !== null) {
                $productsQuery->where('price', '<=', $range['max']);
            }
        }

        match ($sort) {
            'price_asc' => $productsQuery->orderBy('price'),
            'price_desc' => $productsQuery->orderByDesc('price'),
            'latest' => $productsQuery->latest(),
            default => $productsQuery->orderByDesc('is_featured')->orderBy('id'),
        };

        $products = $productsQuery->get();

        $brandCounts = $allActiveProducts
            ->groupBy('brand')
            ->map(fn (Collection $group): int => $group->count());

        $categoryCounts = $allActiveProducts
            ->groupBy('category')
            ->map(fn (Collection $group): int => $group->count());

        $categoryShowcases = collect(Product::CATEGORIES)
            ->map(function (string $catName) use ($allActiveProducts): ?array {
                $items = $allActiveProducts->where('category', $catName)->values();
                if ($items->isEmpty()) {
                    return null;
                }

                $lead = $items->first();
                $minPrice = (int) $items->min('price');

                return [
                    'category' => $catName,
                    'count' => $items->count(),
                    'min_price' => $minPrice,
                    'formatted_min_price' => 'Rp ' . number_format($minPrice, 0, ',', '.'),
                    'lead_product' => $lead,
                ];
            })
            ->filter()
            ->values();

        return view('welcome', [
            'topAdBanner' => $topAdBanner,
            'heroBanners' => $heroBanners,
            'spotlightBanners' => $spotlightBanners,
            'promoBanners' => $promoBanners,
            'categoryShowcases' => $categoryShowcases,
            'featuredProducts' => $featuredProducts,
            'products' => $products,
            'brandCounts' => $brandCounts,
            'categoryCounts' => $categoryCounts,
            'totalActiveProducts' => $allActiveProducts->count(),
            'categories' => Product::CATEGORIES,
            'priceRanges' => Product::PRICE_RANGES,
            'filters' => [
                'q' => $search,
                'brand' => $brand,
                'category' => $category,
                'price_range' => $priceRange,
                'sort' => $sort,
            ],
        ]);
    }

    /**
     * Menampilkan halaman detail spesifikasi lengkap satu produk berdasarkan slug-nya,
     * beserta hingga 3 produk terkait dengan merek atau kategori yang sama (404 jika nonaktif).
     */
    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $relatedProducts = Product::query()
            ->active()
            ->whereKeyNot($product->id)
            ->where(function ($query) use ($product): void {
                $query->where('brand', $product->brand)
                    ->orWhere('category', $product->category);
            })
            ->limit(3)
            ->get();

        return view('store.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }

    /**
     * Memilih daftar produk katalog aktif yang paling relevan untuk ditampilkan
     * sebagai mini-kartu produk di dalam banner hero, spotlight, maupun promo strip.
     *
     * @param  Collection<int, Product>  $allProducts
     * @return Collection<int, Product>
     */
    private function resolveBannerProducts(Banner $banner, Collection $allProducts, int $limit): Collection
    {
        $haystack = strtolower($banner->title . ' ' . $banner->brand_label . ' ' . $banner->cta_url);

        if ($banner->placement === Banner::PLACEMENT_HERO && $banner->sort_order === 1) {
            // Slide utama: tampilkan produk lintas kategori utama (PC Rakitan, Laptop Gaming, VGA, Monitor).
            $priorityCategories = ['PC Rakitan', 'Laptop Gaming', 'Graphic Card (VGA)', 'Monitor', 'Ultrabook & Kreator', 'Komponen PC'];
            $matched = collect($priorityCategories)
                ->map(fn (string $cat): ?Product => $allProducts->firstWhere('category', $cat))
                ->filter();
        } elseif (str_contains($haystack, 'asus') || str_contains($haystack, 'rog')) {
            $matched = $allProducts->filter(fn (Product $p): bool => in_array($p->brand, ['ASUS ROG', 'ASUS'], true));
        } elseif (str_contains($haystack, 'acer') || str_contains($haystack, 'predator')) {
            $matched = $allProducts->where('brand', 'Acer');
        } elseif (str_contains($haystack, 'monitor') || str_contains($haystack, 'oled')) {
            $matched = $allProducts->where('category', 'Monitor');
        } elseif (str_contains($haystack, 'vga') || str_contains($haystack, 'graphic')) {
            $matched = $allProducts->filter(fn (Product $p): bool => in_array($p->category, ['Graphic Card (VGA)', 'Komponen PC'], true));
        } elseif (str_contains($haystack, 'under_2_5') || str_contains($haystack, 'komponen')) {
            $matched = $allProducts->filter(fn (Product $p): bool => in_array($p->category, ['Komponen PC', 'Monitor', 'Audio & Software'], true));
        } elseif (str_contains($haystack, 'msi') || str_contains($haystack, 'legion') || str_contains($haystack, 'macbook')) {
            $matched = $allProducts->filter(fn (Product $p): bool => in_array($p->brand, ['MSI', 'Lenovo', 'Apple'], true));
        } elseif (str_contains($haystack, 'one for all') || str_contains($haystack, 'pc+rakitan')) {
            $matched = $allProducts->where('category', 'PC Rakitan');
        } else {
            // Flagship banner: pick 1 representative product across diverse catalog categories.
            $matched = $allProducts
                ->groupBy('category')
                ->map(fn (Collection $group): ?Product => $group->first())
                ->filter();
        }

        if ($matched->count() < $limit) {
            $existingIds = $matched->pluck('id')->all();
            $fallback = $allProducts
                ->reject(fn (Product $p): bool => in_array($p->id, $existingIds, true))
                ->take($limit - $matched->count());
            $matched = $matched->concat($fallback);
        }

        return $matched->take($limit)->values();
    }
}
