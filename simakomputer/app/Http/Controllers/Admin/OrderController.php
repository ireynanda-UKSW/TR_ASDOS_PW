<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Controller pengelolaan pesanan pelanggan di Panel Admin (filter ganda, update status kirim,
 * dan konfirmasi status pembayaran Terbayar / Belum Bayar).
 */
class OrderController extends Controller
{
    /**
     * Menampilkan seluruh pesanan pelanggan beserta itemnya, mendukung filter status pengiriman
     * (menunggu/diproses/dikirim/selesai/dibatalkan) dan status pembayaran (terbayar/belum_bayar).
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));
        $paymentStatus = trim((string) $request->query('payment_status', ''));

        $ordersQuery = Order::query()
            ->with(['user', 'items'])
            ->latest();

        if ($search !== '') {
            $ordersQuery->where(function ($query) use ($search): void {
                $query->where('order_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%")
                    ->orWhere('payment_reference', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('email', 'like', "%{$search}%"));
            });
        }

        if ($status !== '' && array_key_exists($status, Order::STATUSES)) {
            $ordersQuery->where('status', $status);
        }

        if ($paymentStatus !== '' && array_key_exists($paymentStatus, Order::PAYMENT_STATUSES)) {
            $ordersQuery->where('payment_status', $paymentStatus);
        }

        return view('admin.orders.index', [
            'orders' => $ordersQuery->get(),
            'statuses' => Order::STATUSES,
            'paymentStatuses' => Order::PAYMENT_STATUSES,
            'activeSearch' => $search,
            'activeStatus' => $status,
            'activePaymentStatus' => $paymentStatus,
            'paidCount' => Order::query()->where('payment_status', Order::PAYMENT_STATUS_PAID)->count(),
            'unpaidCount' => Order::query()->where('payment_status', Order::PAYMENT_STATUS_UNPAID)->count(),
        ]);
    }

    /**
     * Memperbarui status pemrosesan dan pengiriman pesanan pelanggan.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
        ]);

        $order->update(['status' => $validated['status']]);

        return redirect()
            ->route('admin.orders.index')
            ->with('status', "Status pesanan {$order->order_code} diperbarui menjadi {$order->statusLabel()}.");
    }

    /**
     * Mengonfirmasi atau mengubah status pembayaran pesanan (Terbayar / Belum Bayar) oleh Admin
     * serta mencatat atau menghapus stempel waktu paid_at secara otomatis.
     */
    public function updatePaymentStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'payment_status' => ['required', Rule::in(array_keys(Order::PAYMENT_STATUSES))],
        ]);

        $isPaid = $validated['payment_status'] === Order::PAYMENT_STATUS_PAID;

        $order->update([
            'payment_status' => $validated['payment_status'],
            'paid_at' => $isPaid ? ($order->paid_at ?? now()) : null,
        ]);

        return redirect()
            ->route('admin.orders.index')
            ->with('status', "Konfirmasi pembayaran {$order->order_code} diperbarui menjadi {$order->paymentStatusLabel()}.");
    }
}
