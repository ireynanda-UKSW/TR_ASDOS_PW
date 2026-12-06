<?php

use App\Http\Controllers\Admin\BannerController as AdminBannerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Pelanggan\DashboardController as PelangganDashboardController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Publik Etalase (Dapat Diakses Tanpa Login)
|--------------------------------------------------------------------------
| - GET /                : Menampilkan halaman utama etalase, banner video ProArt,
|                          hero carousel, kategori, merek, dan filter katalog produk.
| - GET /produk/{slug}   : Menampilkan detail spesifikasi 1 produk dan produk terkait.
*/
Route::get('/', [StorefrontController::class, 'index'])->name('home');
Route::get('/produk/{product:slug}', [StorefrontController::class, 'show'])->name('products.show');

/*
|--------------------------------------------------------------------------
| Rute Tamu / Belum Login (Middleware: guest)
|--------------------------------------------------------------------------
| Pengguna yang sudah login akan otomatis diarahkan keluar dari rute ini.
*/
Route::middleware('guest')->group(function (): void {
    // Halaman dan proses login untuk Admin maupun Pelanggan
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    // Halaman dan proses pendaftaran akun baru (otomatis berperan pelanggan)
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

/*
|--------------------------------------------------------------------------
| Rute Wajib Login (Middleware: auth)
|--------------------------------------------------------------------------
| Tamu yang mengakses rute di bawah ini diarahkan ke /login disertai toast peringatan.
*/
Route::middleware('auth')->group(function (): void {
    // Keluar dari sesi akun saat ini
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Rute pengarah otomatis ke dashboard sesuai peran (admin atau pelanggan)
    Route::get('/dashboard', function (Request $request) {
        return redirect()->route($request->user()->dashboardRoute());
    })->name('dashboard');

    /*
    |----------------------------------------------------------------------
    | Panel Administrasi Toko (Middleware: role:admin)
    |----------------------------------------------------------------------
    | Hanya akun berperan "admin" yang dapat mengakses seluruh endpoint /admin/*.
    */
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function (): void {
            // Halaman masuk portal admin dan dashboard metrik utama
            Route::get('/', fn () => redirect()->route('admin.dashboard'))->name('home');
            Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

            // CRUD Produk Katalog (daftar, tambah, simpan, edit, perbarui, hapus)
            Route::get('/produk', [AdminProductController::class, 'index'])->name('products.index');
            Route::get('/produk/tambah', [AdminProductController::class, 'create'])->name('products.create');
            Route::post('/produk', [AdminProductController::class, 'store'])->name('products.store');
            Route::get('/produk/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
            Route::put('/produk/{product}', [AdminProductController::class, 'update'])->name('products.update');
            Route::delete('/produk/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

            // CRUD Banner Iklan serta editor khusus unggah video MP4 / link ProArt paling atas
            Route::get('/banner', [AdminBannerController::class, 'index'])->name('banners.index');
            Route::post('/banner/video-atas', [AdminBannerController::class, 'updateTopAd'])->name('banners.top-ad');
            Route::get('/banner/tambah', [AdminBannerController::class, 'create'])->name('banners.create');
            Route::post('/banner', [AdminBannerController::class, 'store'])->name('banners.store');
            Route::get('/banner/{banner}/edit', [AdminBannerController::class, 'edit'])->name('banners.edit');
            Route::put('/banner/{banner}', [AdminBannerController::class, 'update'])->name('banners.update');
            Route::delete('/banner/{banner}', [AdminBannerController::class, 'destroy'])->name('banners.destroy');

            // Kelola Pesanan Pelanggan: filter, ubah status pengiriman, dan konfirmasi bayar
            Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
            Route::patch('/pesanan/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
            Route::patch('/pesanan/{order}/pembayaran', [AdminOrderController::class, 'updatePaymentStatus'])->name('orders.payment-status');

            // Kelola Pengguna: daftar akun, tambah akun, ubah peran, dan hapus akun
            Route::get('/pengguna', [AdminUserController::class, 'index'])->name('users.index');
            Route::post('/pengguna', [AdminUserController::class, 'store'])->name('users.store');
            Route::patch('/pengguna/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
            Route::delete('/pengguna/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
        });

    /*
    |----------------------------------------------------------------------
    | Area Pelanggan: Riwayat Pesanan & Konfirmasi Pembayaran (role:pelanggan)
    |----------------------------------------------------------------------
    */
    Route::middleware('role:pelanggan')
        ->prefix('pelanggan')
        ->name('pelanggan.')
        ->group(function (): void {
            // Halaman Pesanan Saya (riwayat transaksi, QRIS dinamis, dan status bayar)
            Route::get('/dashboard', PelangganDashboardController::class)->name('dashboard');
            // Konfirmasi status pembayaran Terbayar / Belum Bayar oleh pemilik pesanan
            Route::patch('/pesanan/{order}/pembayaran', [PelangganDashboardController::class, 'updatePaymentStatus'])->name('orders.payment-status');
        });

    /*
    |----------------------------------------------------------------------
    | Keranjang Belanja & Checkout Digital (Khusus Pelanggan: role:pelanggan)
    |----------------------------------------------------------------------
    */
    Route::middleware('role:pelanggan')->group(function (): void {
        // Operasi keranjang berbasis sesi (lihat, tambah, ubah jumlah, hapus, kosongkan)
        Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
        Route::post('/keranjang/tambah/{product}', [CartController::class, 'add'])->name('cart.add');
        Route::patch('/keranjang/ubah/{product}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/keranjang/hapus/{product}', [CartController::class, 'remove'])->name('cart.remove');
        Route::delete('/keranjang/kosongkan', [CartController::class, 'clear'])->name('cart.clear');

        // Halaman checkout pembayaran digital (9 logo + QRIS asli) dan pembuatan pesanan
        Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
        Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    });
});
