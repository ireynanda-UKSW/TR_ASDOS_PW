<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the pelanggan dashboard with order history and payment status summary.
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
                'paid_orders' => $orders->where('payment_status', Order::PAYMENT_STATUS_PAID)->count(),
                'unpaid_orders' => $orders->where('payment_status', Order::PAYMENT_STATUS_UNPAID)->where('status', '!=', 'dibatalkan')->count(),
                'total_spent' => $orders->where('status', '!=', 'dibatalkan')->sum('total_amount'),
                'cart_count' => $cartCount,
            ],
        ]);
    }

    /**
     * Confirm or toggle payment status (Terbayar / Belum Bayar) for the authenticated customer's order.
     */
    public function updatePaymentStatus(Request $request, Order $order): RedirectResponse
    {
        abort_if($order->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'payment_status' => ['required', Rule::in(array_keys(Order::PAYMENT_STATUSES))],
        ]);

        $isPaid = $validated['payment_status'] === Order::PAYMENT_STATUS_PAID;

        $order->update([
            'payment_status' => $validated['payment_status'],
            'paid_at' => $isPaid ? ($order->paid_at ?? now()) : null,
        ]);

        $message = $isPaid
            ? "Konfirmasi pembayaran untuk {$order->order_code} berhasil dicatat sebagai Terbayar."
            : "Status pembayaran {$order->order_code} dikembalikan menjadi Belum Bayar.";

        return redirect()
            ->route('pelanggan.dashboard')
            ->with('status', $message);
    }
}
