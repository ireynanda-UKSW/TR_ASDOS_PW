<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\QrisGenerator;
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
            ->assertSee('navbar-search-desktop', false)
            ->assertSee('simakomputer')
            ->assertSee('/videos/banner-proart-rtx-spark.mp4', false)
            ->assertSee('ASUS ProArt P16 (H7607)')
            ->assertSee('ASUS ROG Strix G16')
            ->assertSee('Acer Predator Triton 14')
            ->assertSee('ASUS VGA NVIDIA GeForce PRIME RTX 5060');

        $this->get('/produk/asus-proart-p16-h7607-rtx-spark-128gb')
            ->assertStatus(200)
            ->assertSee('NVIDIA RTX Spark N1X')
            ->assertSee('128GB LPDDR5X Unified Memory');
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

        $this->get('/?q=ProArt')
            ->assertStatus(200)
            ->assertSee('ASUS ProArt P16 (H7607)')
            ->assertViewHas('products', fn ($products) => $products->count() === 1);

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

        $this->actingAs($pelanggan)
            ->get(route('checkout.show'))
            ->assertStatus(200)
            ->assertSee('data:image/svg+xml;base64,', false)
            ->assertSee('/images/payments/qris.svg', false)
            ->assertSee('/images/payments/gopay.svg', false)
            ->assertSee('/images/payments/ovo.svg', false)
            ->assertSee('/images/payments/dana.svg', false)
            ->assertSee('/images/payments/shopeepay.svg', false)
            ->assertSee('/images/payments/bca.svg', false)
            ->assertSee('/images/payments/mandiri.svg', false)
            ->assertSee('/images/payments/bri.svg', false)
            ->assertSee('/images/payments/bni.svg', false);

        $response = $this->actingAs($pelanggan)
            ->post(route('checkout.store'), [
                'customer_name' => 'Pelanggan Demo',
                'customer_phone' => '081234567890',
                'shipping_address' => 'Jl. Diponegoro No. 52, Salatiga',
                'payment_method' => 'gopay',
                'payment_status' => Order::PAYMENT_STATUS_UNPAID,
                'notes' => 'Cek layar sebelum dikirim',
            ]);

        $response->assertRedirect(route('pelanggan.dashboard'));

        $this->assertDatabaseHas('orders', [
            'user_id' => $pelanggan->id,
            'payment_method' => 'gopay',
            'payment_status' => Order::PAYMENT_STATUS_UNPAID,
            'total_amount' => $product->price * 2,
            'status' => 'menunggu',
        ]);

        $this->assertSame($initialStock - 2, $product->fresh()->stock);

        $order = Order::where('user_id', $pelanggan->id)->latest()->firstOrFail();

        $this->actingAs($pelanggan)
            ->get(route('pelanggan.dashboard'))
            ->assertStatus(200)
            ->assertSee($product->name)
            ->assertSee('Belum Bayar')
            ->assertSee('/images/payments/gopay.svg', false);

        $this->actingAs($pelanggan)
            ->patch(route('pelanggan.orders.payment-status', $order), [
                'payment_status' => Order::PAYMENT_STATUS_PAID,
            ])
            ->assertRedirect(route('pelanggan.dashboard'));

        $this->assertTrue($order->fresh()->isPaid());
        $this->assertNotNull($order->fresh()->paid_at);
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
            ->from(route('admin.products.create'))
            ->post(route('admin.products.store'), [
                'name' => 'Mousepad Gaming XL',
                'brand' => 'ASUS ROG',
                'category' => 'Aksesori & Audio',
                'generation' => 'Gen 2026',
                'processor' => '-',
                'gpu' => '-',
                'ram' => '-',
                'storage' => '-',
                'display' => '900x400mm',
                'price' => 75000,
                'original_price' => 50000,
                'stock' => 10,
                'image_path' => '/images/product-rog-scar.jpg',
                'description' => 'Mousepad gaming.',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.products.create'))
            ->assertSessionHasErrors('original_price');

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

        $this->actingAs($admin)
            ->patch(route('admin.orders.payment-status', $order), ['payment_status' => Order::PAYMENT_STATUS_PAID])
            ->assertRedirect(route('admin.orders.index'));

        $this->assertTrue($order->fresh()->isPaid());

        $this->actingAs($admin)
            ->get(route('admin.orders.index', ['payment_status' => Order::PAYMENT_STATUS_PAID]))
            ->assertStatus(200)
            ->assertSee($order->order_code)
            ->assertSee('Terbayar');

        $this->actingAs($admin)
            ->patch(route('admin.orders.payment-status', $order), ['payment_status' => Order::PAYMENT_STATUS_UNPAID])
            ->assertRedirect(route('admin.orders.index'));

        $this->assertFalse($order->fresh()->isPaid());

        $this->actingAs($admin)
            ->get(route('admin.home'))
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Staff Admin Baru',
                'email' => 'staff@simakomputer.test',
                'password' => 'password123',
                'role' => User::ROLE_ADMIN,
            ])
            ->assertRedirect(route('admin.users.index'));

        $newStaff = User::where('email', 'staff@simakomputer.test')->firstOrFail();
        $this->assertSame(User::ROLE_ADMIN, $newStaff->role);

        $this->actingAs($admin)
            ->patch(route('admin.users.role', $newStaff), ['role' => User::ROLE_PELANGGAN])
            ->assertRedirect(route('admin.users.index'));

        $this->assertSame(User::ROLE_PELANGGAN, $newStaff->fresh()->role);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $newStaff))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['email' => 'staff@simakomputer.test']);

        $this->actingAs($admin)
            ->post(route('admin.banners.top-ad'), [
                'title' => 'ASUS ProArt P16 Custom Link',
                'subtitle' => 'NVIDIA RTX Spark N1X',
                'cta_url' => '/produk/asus-proart-p16-h7607-rtx-spark-128gb',
                'video_url' => 'https://www.youtube.com/watch?v=haiaZmCxuDA',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.banners.index'));

        $topAd = Banner::where('placement', Banner::PLACEMENT_TOP_AD)->firstOrFail();
        $this->assertSame('https://www.youtube.com/watch?v=haiaZmCxuDA', $topAd->video_url);
        $this->assertStringContainsString('youtube-nocookie.com/embed/haiaZmCxuDA', (string) $topAd->youtubeEmbedUrl());

        $this->actingAs($admin)
            ->post(route('admin.banners.top-ad'), [
                'title' => 'ASUS ProArt P16 MP4',
                'subtitle' => 'NVIDIA RTX Spark N1X 128GB',
                'cta_url' => '/produk/asus-proart-p16-h7607-rtx-spark-128gb',
                'video_url' => '/videos/banner-proart-rtx-spark.mp4',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.banners.index'));

        $this->assertTrue($topAd->fresh()->isDirectVideo());
    }

    public function test_qris_generator_creates_valid_emvco_payload_and_real_svg_qr_code(): void
    {
        $payload = QrisGenerator::buildPayload(1950000, 'SMK-20261206-QR01');

        $this->assertStringStartsWith('000201010212', $payload);
        $this->assertStringContainsString('ID.CO.QRIS.WWW', $payload);
        $this->assertStringContainsString('5303360', $payload);
        $this->assertStringContainsString('54071950000', $payload);
        $this->assertStringContainsString('SIMAKOMPUTER', $payload);
        $this->assertStringContainsString('SALATIGA', $payload);

        $bodyWithoutCrc = substr($payload, 0, -4);
        $expectedCrc = QrisGenerator::crc16($bodyWithoutCrc);
        $this->assertSame($expectedCrc, substr($payload, -4));

        $svgDataUri = QrisGenerator::toSvgDataUri(1950000, 'SMK-20261206-QR01');
        $this->assertStringStartsWith('data:image/svg+xml;base64,', $svgDataUri);

        $decodedSvg = base64_decode(substr($svgDataUri, strlen('data:image/svg+xml;base64,')));
        $this->assertNotFalse($decodedSvg);
        $this->assertStringContainsString('<svg', $decodedSvg);
        $this->assertStringContainsString('<path', $decodedSvg);
    }
}
