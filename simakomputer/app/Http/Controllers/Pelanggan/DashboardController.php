<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Controller halaman Pesanan Saya / Dashboard Pelanggan dan konfirmasi pembayaran milik pelanggan.
 */
class DashboardController extends Controller
{
    /**
     * Menampilkan statistik pesanan pelanggan (total, terbayar, belum bayar, keranjang)
     * beserta riwayat transaksi lengkap dengan logo pembayaran dan QRIS dinamis.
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
                'paid_orders' => $orders->where('payment_status', Order::PAYMENT_STATUS_PAID)->count(),
                'unpaid_orders' => $orders->where('payment_status', Order::PAYMENT_STATUS_UNPAID)->where('status', '!=', 'dibatalkan')->count(),
                'cart_count' => $cartCount,
            ],
        ]);
    }

    /**
     * Memperbarui konfirmasi status pembayaran (Terbayar / Belum Bayar) beserta stempel waktu paid_at.
     * Memastikan pesanan benar-benar milik pelanggan yang sedang login (HTTP 403 jika milik orang lain).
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
