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
     * List all customer orders with items.
     */
    public function index(Request $request): View
    {
        $status = trim((string) $request->query('status', ''));

        $ordersQuery = Order::query()
            ->with(['user', 'items'])
            ->latest();

        if ($status !== '' && array_key_exists($status, Order::STATUSES)) {
            $ordersQuery->where('status', $status);
        }

        return view('admin.orders.index', [
            'orders' => $ordersQuery->get(),
            'statuses' => Order::STATUSES,
            'activeStatus' => $status,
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
}
