<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * List all customer orders with items, fulfillment status, and payment status filters.
     */
    public function index(Request $request): View
    {
        $status = trim((string) $request->query('status', ''));
        $paymentStatus = trim((string) $request->query('payment_status', ''));

        $ordersQuery = Order::query()
            ->with(['user', 'items'])
            ->latest();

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
            'activeStatus' => $status,
            'activePaymentStatus' => $paymentStatus,
            'paidCount' => Order::query()->where('payment_status', Order::PAYMENT_STATUS_PAID)->count(),
            'unpaidCount' => Order::query()->where('payment_status', Order::PAYMENT_STATUS_UNPAID)->count(),
        ]);
    }

    /**
     * Update an order's fulfillment status.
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
     * Confirm or update an order's payment status (Terbayar / Belum Bayar).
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
