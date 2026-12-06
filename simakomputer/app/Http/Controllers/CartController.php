<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller pengelolaan keranjang belanja berbasis sesi (khusus akun Pelanggan yang sudah login).
 */
class CartController extends Controller
{
    /**
     * Menampilkan isi keranjang belanja pelanggan dengan menyinkronkan harga dan stok terbaru dari MySQL.
     */
    public function index(Request $request): View
    {
        $cart = $request->session()->get('cart', []);
        $productIds = array_keys($cart);

        $products = Product::query()
            ->active()
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        $items = [];
        $total = 0;

        foreach ($cart as $productId => $quantity) {
            $product = $products->get((int) $productId);

            if (! $product) {
                continue;
            }

            $safeQty = min((int) $quantity, max(1, $product->stock));
            $subtotal = $product->price * $safeQty;
            $total += $subtotal;

            $items[] = [
                'product' => $product,
                'quantity' => $safeQty,
                'subtotal' => $subtotal,
            ];
        }

        return view('store.cart', [
            'items' => $items,
            'total' => $total,
        ]);
    }

    /**
     * Menambahkan sejumlah unit produk ke keranjang sesi sambil memastikan produk aktif
     * dan total kuantitas tidak melebihi stok yang tersedia di database.
     */
    public function add(Request $request, Product $product): RedirectResponse
    {
        if (! $product->is_active || $product->stock < 1) {
            return back()->with('error', 'Stok unit sedang kosong.');
        }

        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $qtyToAdd = (int) ($validated['quantity'] ?? 1);
        $cart = $request->session()->get('cart', []);
        $currentQty = (int) ($cart[$product->id] ?? 0);
        $newQty = min($currentQty + $qtyToAdd, $product->stock);

        $cart[$product->id] = $newQty;
        $request->session()->put('cart', $cart);

        return back()->with('status', "{$product->name} ditambahkan ke keranjang.");
    }

    /**
     * Memperbarui jumlah unit produk di keranjang; jika diset 0 otomatis menghapus item,
     * dan menolak jika melebihi sisa stok di database.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:50'],
        ]);

        $cart = $request->session()->get('cart', []);
        $qty = (int) $validated['quantity'];

        if ($qty <= 0) {
            unset($cart[$product->id]);
            $request->session()->put('cart', $cart);

            return redirect()->route('cart.index')->with('status', "{$product->name} dihapus dari keranjang.");
        }

        if ($qty > $product->stock) {
            return redirect()->route('cart.index')->with('error', "Stok tersisa untuk {$product->name} hanya {$product->stock} unit.");
        }

        $cart[$product->id] = $qty;
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('status', 'Jumlah unit di keranjang diperbarui.');
    }

    /**
     * Menghapus satu produk tertentu dari keranjang belanja sesi.
     */
    public function remove(Request $request, Product $product): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$product->id]);
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('status', "{$product->name} dihapus dari keranjang.");
    }

    /**
     * Mengosongkan seluruh item di dalam keranjang belanja sesi sekaligus.
     */
    public function clear(Request $request): RedirectResponse
    {
        $request->session()->forget('cart');

        return redirect()->route('cart.index')->with('status', 'Keranjang dikosongkan.');
    }
}
