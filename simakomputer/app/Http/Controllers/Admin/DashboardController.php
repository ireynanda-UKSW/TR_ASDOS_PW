<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller halaman utama Dashboard Admin (ringkasan metrik bisnis toko dari MySQL).
 */
class DashboardController extends Controller
{
    /**
     * Mengumpulkan metrik real-time (jumlah user, produk aktif, banner aktif, total & pending pesanan,
     * total pendapatan non-batal), 6 pesanan terbaru, produk stok menipis (<= 5), dan 10 pengguna terbaru.
     */
    public function __invoke(Request $request): View
    {
        $stats = [
            'total_users' => User::count(),
            'total_admins' => User::where('role', User::ROLE_ADMIN)->count(),
            'total_pelanggan' => User::where('role', User::ROLE_PELANGGAN)->count(),
            'total_products' => Product::count(),
            'active_products' => Product::active()->count(),
            'active_banners' => Banner::active()->count(),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'menunggu')->count(),
            'total_revenue' => (int) Order::where('status', '!=', 'dibatalkan')->sum('total_amount'),
        ];

        $users = User::query()
            ->latest()
            ->select(['id', 'name', 'email', 'role', 'created_at'])
            ->limit(10)
            ->get();

        $recentOrders = Order::query()
            ->with('items')
            ->latest()
            ->limit(6)
            ->get();

        $lowStockProducts = Product::query()
            ->active()
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->limit(6)
            ->get();

        return view('admin.dashboard', [
            'user' => $request->user(),
            'stats' => $stats,
            'users' => $users,
            'recentOrders' => $recentOrders,
            'lowStockProducts' => $lowStockProducts,
        ]);
    }
}
