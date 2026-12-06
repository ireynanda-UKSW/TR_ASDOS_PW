<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * List all products for admin management.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $brand = trim((string) $request->query('brand', ''));

        $productsQuery = Product::query()->latest();

        if ($search !== '') {
            $productsQuery->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('processor', 'like', "%{$search}%");
            });
        }

        if ($brand !== '') {
            $productsQuery->where('brand', $brand);
        }

        return view('admin.products.index', [
            'products' => $productsQuery->get(),
            'brands' => Product::BRANDS,
            'filters' => [
                'q' => $search,
                'brand' => $brand,
            ],
        ]);
    }

    /**
     * Show the create product form.
     */
    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(['is_active' => true, 'stock' => 5]),
            'brands' => Product::BRANDS,
            'categories' => Product::CATEGORIES,
            'presetImages' => $this->presetImages(),
        ]);
    }

    /**
     * Store a newly created product in MySQL.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProduct($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['image_path'] = $this->resolveImagePath($request, $data['image_path']);

        Product::create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('status', "Produk {$data['name']} berhasil ditambahkan.");
    }

    /**
     * Show the edit product form.
     */
    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'brands' => Product::BRANDS,
            'categories' => Product::CATEGORIES,
            'presetImages' => $this->presetImages(),
        ]);
    }

    /**
     * Update an existing product.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validateProduct($request);
        $data['image_path'] = $this->resolveImagePath($request, $data['image_path']);

        if ($product->name !== $data['name']) {
            $data['slug'] = $this->uniqueSlug($data['name'], $product->id);
        }

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('status', "Produk {$product->name} berhasil diperbarui.");
    }

    /**
     * Delete a product record.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('status', "Produk {$name} telah dihapus.");
    }

    /**
     * Validate product form input.
     *
     * @return array<string, mixed>
     */
    private function validateProduct(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'brand' => ['required', Rule::in(Product::BRANDS)],
            'category' => ['required', Rule::in(Product::CATEGORIES)],
            'generation' => ['required', 'string', 'max:80'],
            'processor' => ['required', 'string', 'max:140'],
            'gpu' => ['required', 'string', 'max:140'],
            'ram' => ['required', 'string', 'max:80'],
            'storage' => ['required', 'string', 'max:100'],
            'display' => ['required', 'string', 'max:140'],
            'price' => ['required', 'integer', 'min:1000'],
            'original_price' => ['nullable', 'integer', 'min:1000', 'gt:price'],
            'stock' => ['required', 'integer', 'min:0'],
            'image_path' => ['required', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'description' => ['required', 'string', 'max:2000'],
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'price.required' => 'Harga wajib diisi.',
            'original_price.gt' => 'Harga coret harus lebih besar dari harga jual.',
            'stock.required' => 'Stok wajib diisi.',
            'description.required' => 'Deskripsi produk wajib diisi.',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');
        unset($validated['image_file']);

        return $validated;
    }

    /**
     * Upload image if provided, otherwise keep selected local image path.
     */
    private function resolveImagePath(Request $request, string $fallbackPath): string
    {
        if (! $request->hasFile('image_file')) {
            return $fallbackPath;
        }

        $file = $request->file('image_file');
        $filename = 'upload-' . now()->format('YmdHis') . '-' . Str::random(6) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images'), $filename);

        return '/images/' . $filename;
    }

    /**
     * Generate a unique slug for the product name.
     */
    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 2;

        while (
            Product::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Local studio preset images available for quick product assignment.
     *
     * @return array<string, string>
     */
    private function presetImages(): array
    {
        return [
            '/images/catalog/asus-proart-p16-rtx-spark.png' => 'ASUS ProArt P16 RTX Spark (Resmi)',
            '/images/catalog/asus-rog-strix-g16.png' => 'ASUS ROG Strix G16 (Resmi)',
            '/images/catalog/acer-predator-triton-14.jpg' => 'Acer Predator Triton 14 OLED',
            '/images/catalog/msi-raider-16-hx.webp' => 'MSI Raider 16 HX (Resmi)',
            '/images/catalog/msi-katana-15-hx.webp' => 'MSI Katana 15 HX (Resmi)',
            '/images/catalog/lenovo-legion-pro-7i.png' => 'Lenovo Legion Pro 7i (Resmi)',
            '/images/catalog/apple-macbook-pro-16.png' => 'Apple MacBook Pro 16 (Resmi)',
            '/images/catalog/asus-vga-prime-rtx5060.jpg' => 'ASUS PRIME RTX 5060 (Agres)',
            '/images/catalog/asus-vga-prime-rx9070xt.jpg' => 'ASUS PRIME RX 9070 XT (Agres)',
            '/images/catalog/asus-rog-swift-pg32ucdm3.jpg' => 'ASUS ROG Swift OLED 32" (Agres)',
            '/images/catalog/samsung-odyssey-g80sd.jpg' => 'Samsung Odyssey OLED G8 (Agres)',
            '/images/catalog/acer-nitro-vg240y.jpg' => 'Acer Nitro Monitor 24" 260Hz (Agres)',
            '/images/catalog/lenovo-legion-25-10.jpg' => 'Lenovo Legion Monitor 25" 320Hz (Agres)',
            '/images/catalog/asus-mobo-prime-a520mk.jpg' => 'ASUS Motherboard PRIME A520M-K (Agres)',
            '/images/catalog/adata-xpg-kyber-750w.jpg' => 'ADATA XPG PSU Kyber II 750W (Agres)',
            '/images/catalog/sony-wh1000xm6-sandstone.jpg' => 'Sony WH-1000XM6 Sandstone (Agres)',
            '/images/product-acer-swift.jpg' => 'Acer Swift 14 Studio',
            '/images/product-pc-rakitan.jpg' => 'PC Rakitan simakomputer.',
            '/images/banner-simakomputer.jpg' => 'PC Rakitan Workstation',
        ];
    }
}
