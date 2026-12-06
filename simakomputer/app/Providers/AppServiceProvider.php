<?php

namespace App\Providers;

use App\Models\Banner;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

/**
 * Service Provider utama untuk membagikan data global ke tampilan Blade (View Composer).
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Mendaftarkan binding layanan ke service container Laravel.
     */
    public function register(): void
    {
        //
    }

    /**
     * Menjalankan konfigurasi global saat aplikasi dimuat:
     * 1. Membagikan jumlah item keranjang ($cartCount) ke semua view (hanya untuk pelanggan yang login).
     * 2. Membagikan ringkasan jumlah data ($adminNavCounts) untuk lencana angka di sidebar Admin.
     */
    public function boot(): void
    {
        // Menghitung total unit di keranjang sesi; tamu dan admin selalu mendapat nilai 0
        View::composer('*', function ($view): void {
            $cart = auth()->check() && ! auth()->user()->isAdmin() ? session('cart', []) : [];
            $view->with('cartCount', is_array($cart) ? array_sum($cart) : 0);
        });

        // Menyediakan penghitung real-time produk, banner, pesanan menunggu, dan pengguna pada Panel Admin
        View::composer('admin.*', function ($view): void {
            $view->with('adminNavCounts', [
                'products' => Product::count(),
                'banners' => Banner::count(),
                'pending_orders' => Order::where('status', 'menunggu')->count(),
                'users' => User::count(),
            ]);
        });
    }
}
