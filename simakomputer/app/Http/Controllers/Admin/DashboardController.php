<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with real store metrics from MySQL.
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
