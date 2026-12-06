<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_register_pages_are_accessible_to_guests(): void
    {
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
    }

    public function test_admin_can_login_and_is_redirected_to_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@simakomputer.test',
        ]);

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Dashboard Admin');
    }

    public function test_pelanggan_can_login_and_is_redirected_to_home(): void
    {
        $pelanggan = User::factory()->pelanggan()->create([
            'email' => 'pelanggan@simakomputer.test',
        ]);

        $response = $this->post('/login', [
            'email' => $pelanggan->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($pelanggan);
        $response->assertRedirect(route('home'));

        $this->get(route('pelanggan.dashboard'))
            ->assertStatus(200)
            ->assertSee('Pesanan Saya');
    }

    public function test_login_fails_with_invalid_password(): void
    {
        $user = User::factory()->pelanggan()->create();

        $response = $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_pelanggan_cannot_access_admin_dashboard(): void
    {
        $pelanggan = User::factory()->pelanggan()->create();

        $this->actingAs($pelanggan)
            ->get(route('admin.dashboard'))
            ->assertStatus(403);
    }

    public function test_admin_cannot_access_pelanggan_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('pelanggan.dashboard'))
            ->assertStatus(403);
    }

    public function test_guests_are_redirected_to_login_from_protected_dashboards(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('pelanggan.dashboard'))->assertRedirect(route('login'));
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_guests_must_login_to_access_cart_and_checkout_features(): void
    {
        $product = Product::create([
            'name' => 'Laptop Uji Auth',
            'slug' => 'laptop-uji-auth',
            'brand' => 'ASUS',
            'category' => 'Laptop Gaming',
            'generation' => 'Gen 2026',
            'processor' => 'Ryzen 9',
            'gpu' => 'RTX 5060',
            'ram' => '16GB',
            'storage' => '1TB SSD',
            'display' => '16" OLED',
            'price' => 20000000,
            'stock' => 5,
            'image_path' => '/images/product-rog-scar.jpg',
            'description' => 'Produk uji proteksi keranjang.',
            'is_active' => true,
        ]);

        $this->get(route('cart.index'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        $this->post(route('cart.add', $product), ['quantity' => 1])
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        $this->patch(route('cart.update', $product), ['quantity' => 2])
            ->assertRedirect(route('login'));

        $this->delete(route('cart.remove', $product))
            ->assertRedirect(route('login'));

        $this->delete(route('cart.clear'))
            ->assertRedirect(route('login'));

        $this->get(route('checkout.show'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        $this->post(route('checkout.store'), [])
            ->assertRedirect(route('login'));
    }

    public function test_admin_cannot_access_cart_or_add_products_to_cart(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::create([
            'name' => 'Laptop Uji Admin Cart',
            'slug' => 'laptop-uji-admin-cart',
            'brand' => 'ASUS',
            'category' => 'Laptop Gaming',
            'generation' => 'Gen 2026',
            'processor' => 'Ryzen 9',
            'gpu' => 'RTX 5060',
            'ram' => '16GB',
            'storage' => '1TB SSD',
            'display' => '16" OLED',
            'price' => 20000000,
            'stock' => 5,
            'image_path' => '/images/product-rog-scar.jpg',
            'description' => 'Produk uji larangan keranjang admin.',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('cart.index'))
            ->assertStatus(403);

        $this->actingAs($admin)
            ->post(route('cart.add', $product), ['quantity' => 1])
            ->assertStatus(403);

        $this->actingAs($admin)
            ->patch(route('cart.update', $product), ['quantity' => 2])
            ->assertStatus(403);

        $this->actingAs($admin)
            ->delete(route('cart.remove', $product))
            ->assertStatus(403);

        $this->actingAs($admin)
            ->delete(route('cart.clear'))
            ->assertStatus(403);

        $this->actingAs($admin)
            ->get(route('home'))
            ->assertStatus(200)
            ->assertDontSee(route('cart.index'), false)
            ->assertDontSee(route('cart.add', $product), false);

        $this->actingAs($admin)
            ->get(route('products.show', $product->slug))
            ->assertStatus(200)
            ->assertDontSee(route('cart.index'), false)
            ->assertDontSee(route('cart.add', $product), false);
    }

    public function test_generic_dashboard_redirects_according_to_role(): void
    {
        $admin = User::factory()->admin()->create();
        $pelanggan = User::factory()->pelanggan()->create();

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($pelanggan)
            ->get(route('dashboard'))
            ->assertRedirect(route('pelanggan.dashboard'));
    }

    public function test_registration_always_creates_pelanggan_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => User::ROLE_ADMIN,
        ]);

        $response->assertRedirect(route('home'));

        $user = User::where('email', 'budi@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame(User::ROLE_PELANGGAN, $user->role);
        $this->assertAuthenticatedAs($user);
    }

    public function test_authenticated_users_are_redirected_away_from_guest_routes(): void
    {
        $admin = User::factory()->admin()->create();
        $pelanggan = User::factory()->pelanggan()->create();

        $this->actingAs($admin)
            ->get('/login')
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($pelanggan)
            ->get('/register')
            ->assertRedirect(route('home'));
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->pelanggan()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $this->assertGuest();
        $response->assertRedirect(route('login'));
    }
}
