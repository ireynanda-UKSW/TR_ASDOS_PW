<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /**
     * Display the checkout summary and shipping form.
     */
    public function show(Request $request): View|RedirectResponse
    {
        $cart = $request->session()->get('cart', []);

        if ($cart === []) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong. Tambahkan produk terlebih dahulu.');
        }

        $products = Product::query()
            ->active()
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        $items = [];
        $total = 0;

        foreach ($cart as $productId => $quantity) {
            $product = $products->get((int) $productId);

            if (! $product || $product->stock < 1) {
                continue;
            }

            $qty = min((int) $quantity, $product->stock);
            $subtotal = $product->price * $qty;
            $total += $subtotal;

            $items[] = [
                'product' => $product,
                'quantity' => $qty,
                'subtotal' => $subtotal,
            ];
        }

        if ($items === []) {
            $request->session()->forget('cart');

            return redirect()->route('cart.index')->with('error', 'Produk di keranjang tidak lagi tersedia.');
        }

        return view('store.checkout', [
            'user' => $request->user(),
            'items' => $items,
            'total' => $total,
            'paymentMethods' => Order::PAYMENT_METHODS,
        ]);
    }

    /**
     * Create an order from the authenticated pelanggan's cart.
     */
    public function store(Request $request): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);

        if ($cart === []) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:40'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'payment_method' => ['required', Rule::in(array_keys(Order::PAYMENT_METHODS))],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'customer_name.required' => 'Nama penerima wajib diisi.',
            'customer_phone.required' => 'Nomor telepon / WhatsApp wajib diisi.',
            'shipping_address.required' => 'Alamat pengiriman wajib diisi.',
            'payment_method.required' => 'Pilih metode pembayaran.',
        ]);

        try {
            $order = DB::transaction(function () use ($request, $cart, $validated): Order {
                $products = Product::query()
                    ->whereIn('id', array_keys($cart))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $lineItems = [];
                $total = 0;

                foreach ($cart as $productId => $quantity) {
                    $product = $products->get((int) $productId);
                    $qty = (int) $quantity;

                    if (! $product || ! $product->is_active || $qty < 1 || $product->stock < $qty) {
                        throw new \RuntimeException('Stok salah satu produk di keranjang tidak mencukupi.');
                    }

                    $subtotal = $product->price * $qty;
                    $total += $subtotal;

                    $lineItems[] = [
                        'product' => $product,
                        'quantity' => $qty,
                        'subtotal' => $subtotal,
                    ];
                }

                $order = Order::create([
                    'order_code' => 'SMK-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
                    'user_id' => $request->user()->id,
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => $validated['customer_phone'],
                    'shipping_address' => $validated['shipping_address'],
                    'payment_method' => $validated['payment_method'],
                    'notes' => $validated['notes'] ?? null,
                    'total_amount' => $total,
                    'status' => 'menunggu',
                ]);

                foreach ($lineItems as $item) {
                    $order->items()->create([
                        'product_id' => $item['product']->id,
                        'product_name' => $item['product']->name,
                        'unit_price' => $item['product']->price,
                        'quantity' => $item['quantity'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    $item['product']->decrement('stock', $item['quantity']);
                }

                return $order;
            });
        } catch (\RuntimeException $exception) {
            return redirect()->route('cart.index')->with('error', $exception->getMessage());
        }

        $request->session()->forget('cart');

        return redirect()
            ->route('pelanggan.dashboard')
            ->with('status', "Pesanan {$order->order_code} berhasil dibuat dan menunggu konfirmasi admin.");
    }
}
