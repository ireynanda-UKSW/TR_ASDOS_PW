<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the pelanggan dashboard with order history and account summary.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $orders = $user->orders()
            ->with('items')
            ->latest()
            ->get();

        $cartCount = array_sum($request->session()->get('cart', []));

        return view('pelanggan.dashboard', [
            'user' => $user,
            'orders' => $orders,
            'stats' => [
                'total_orders' => $orders->count(),
                'active_orders' => $orders->whereIn('status', ['menunggu', 'diproses', 'dikirim'])->count(),
                'total_spent' => $orders->where('status', '!=', 'dibatalkan')->sum('total_amount'),
                'cart_count' => $cartCount,
            ],
        ]);
    }
}
