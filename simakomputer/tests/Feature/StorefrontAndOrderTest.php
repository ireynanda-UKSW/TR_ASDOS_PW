<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontAndOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_displays_seeded_banners_and_products(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('simakomputer')
            ->assertSee('ASUS ROG Strix G16')
            ->assertSee('Acer Predator Triton 14')
            ->assertSee('ASUS VGA NVIDIA GeForce PRIME RTX 5060');
    }

    public function test_storefront_filters_by_brand_price_range_and_shows_empty_state(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/?brand=Acer')
            ->assertStatus(200)
            ->assertSee('Acer Predator Triton 14')
            ->assertSee('Acer Nitro Gaming Monitor 24')
            ->assertViewHas('products', fn ($products) => $products->every(fn ($p) => $p->brand === 'Acer'));

        $this->get('/?price_range=under_2_5')
            ->assertStatus(200)
            ->assertSee('ASUS Motherboard mATX PRIME A520M-K')
            ->assertViewHas('products', fn ($products) => $products->count() === 3 && $products->every(fn ($p) => $p->price <= 2500000));

        $this->get('/?q=TIDAK_ADA_PRODUK_999')
            ->assertStatus(200)
            ->assertSee('Unit tidak ditemukan untuk filter saat ini');
    }

    public function test_pelanggan_can_add_to_cart_and_complete_checkout(): void
    {
        $this->seed(DatabaseSeeder::class);

        $pelanggan = User::where('email', 'pelanggan@simakomputer.test')->firstOrFail();
        $product = Product::where('slug', 'acer-swift-14-lunar-lake-oled')->firstOrFail();
        $initialStock = $product->stock;

        $this->actingAs($pelanggan)
            ->post(route('cart.add', $product), ['quantity' => 2])
            ->assertRedirect();

        $this->actingAs($pelanggan)
            ->get(route('cart.index'))
            ->assertStatus(200)
            ->assertSee($product->name);

        $response = $this->actingAs($pelanggan)
            ->post(route('checkout.store'), [
                'customer_name' => 'Pelanggan Demo',
                'customer_phone' => '081234567890',
                'shipping_address' => 'Jl. Diponegoro No. 52, Salatiga',
                'payment_method' => 'qris',
                'notes' => 'Cek layar sebelum dikirim',
            ]);

        $response->assertRedirect(route('pelanggan.dashboard'));

        $this->assertDatabaseHas('orders', [
            'user_id' => $pelanggan->id,
            'total_amount' => $product->price * 2,
            'status' => 'menunggu',
        ]);

        $this->assertSame($initialStock - 2, $product->fresh()->stock);

        $this->actingAs($pelanggan)
            ->get(route('pelanggan.dashboard'))
            ->assertStatus(200)
            ->assertSee($product->name);
    }

    public function test_admin_can_manage_products_banners_and_orders(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@simakomputer.test')->firstOrFail();
        $pelanggan = User::where('email', 'pelanggan@simakomputer.test')->firstOrFail();

        $this->actingAs($pelanggan)
            ->get(route('admin.products.index'))
            ->assertStatus(403);

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'name' => 'ASUS TUF Gaming A16 (2026)',
                'brand' => 'ASUS ROG',
                'category' => 'Laptop Gaming',
                'generation' => 'AMD Ryzen 9 + RTX 5060',
                'processor' => 'AMD Ryzen 9 8945HS',
                'gpu' => 'NVIDIA GeForce RTX 5060 Laptop 8GB',
                'ram' => '16GB DDR5-5600',
                'storage' => '1TB PCIe Gen 4 NVMe SSD',
                'display' => '16" FHD+ 165Hz',
                'price' => 21999000,
                'stock' => 6,
                'image_path' => '/images/product-rog-scar.jpg',
                'description' => 'Laptop gaming tangguh berstandar militer.',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', ['name' => 'ASUS TUF Gaming A16 (2026)']);

        $this->actingAs($admin)
            ->post(route('admin.banners.store'), [
                'title' => 'Promo Akhir Tahun simakomputer.',
                'subtitle' => 'Potongan harga langsung untuk seri laptop OLED terbaru.',
                'brand_label' => 'Promo Akhir Tahun',
                'cta_label' => 'Cek Promo',
                'cta_url' => '/#katalog',
                'image_path' => '/images/banner-simakomputer.jpg',
                'placement' => Banner::PLACEMENT_PROMO_STRIP,
                'sort_order' => 3,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.banners.index'));

        $this->assertDatabaseHas('banners', ['title' => 'Promo Akhir Tahun simakomputer.']);

        $order = Order::create([
            'order_code' => 'SMK-TEST-0001',
            'user_id' => $pelanggan->id,
            'customer_name' => 'Pelanggan Demo',
            'customer_phone' => '081200001111',
            'shipping_address' => 'Salatiga',
            'payment_method' => 'transfer_bca',
            'total_amount' => 17899000,
            'status' => 'menunggu',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.orders.status', $order), ['status' => 'diproses'])
            ->assertRedirect(route('admin.orders.index'));

        $this->assertSame('diproses', $order->fresh()->status);
    }
}
