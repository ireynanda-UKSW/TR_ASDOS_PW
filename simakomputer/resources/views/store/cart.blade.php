@extends('layouts.app')

@section('title', 'Keranjang Belanja | simakomputer.')

@section('content')
    <div class="mx-auto max-w-6xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[var(--ink-primary)] sm:text-3xl">
                    Keranjang Belanja
                </h1>
                <p class="mt-1 text-sm text-[var(--ink-secondary)]">
                    Periksa kembali konfigurasi dan jumlah unit sebelum melanjutkan ke checkout.
                </p>
            </div>
            <a href="{{ route('home') }}#katalog" class="btn-glass text-sm">Kembali ke Katalog</a>
        </div>

        @if ($items === [])
            <section class="glass-panel flex flex-col items-center justify-center px-6 py-16 text-center">
                <h2 class="text-lg font-bold text-[var(--ink-primary)]">Keranjang Anda masih kosong</h2>
                <p class="mt-2 max-w-md text-sm text-[var(--ink-secondary)]">
                    Pilih laptop ASUS ROG, Acer Predator, MacBook Pro, atau PC rakitan dari katalog simakomputer.
                </p>
                <a href="{{ route('home') }}#katalog" class="btn-lavender mt-6 text-sm">
                    Pilih Produk di Katalog
                </a>
            </section>
        @else
            <div class="grid gap-6 lg:grid-cols-12">
                <section aria-label="Daftar produk di keranjang" class="space-y-4 lg:col-span-8">
                    @foreach ($items as $item)
                        @php $product = $item['product']; @endphp
                        <article class="glass-card flex flex-col gap-4 p-4 sm:flex-row sm:items-center">
                            <a href="{{ route('products.show', $product->slug) }}" class="block shrink-0 overflow-hidden rounded-xl bg-white sm:w-32">
                                <img src="{{ $product->image_path }}" alt="{{ $product->name }}" width="256" height="192" class="aspect-[4/3] h-full w-full object-contain p-2">
                            </a>

                            <div class="flex-1 space-y-1">
                                <span class="chip-lavender">{{ $product->brand }}</span>
                                <h2 class="text-base font-bold text-[var(--ink-primary)]">
                                    <a href="{{ route('products.show', $product->slug) }}" class="hover:text-[var(--lavender-solid)]">
                                        {{ $product->name }}
                                    </a>
                                </h2>
                                <p class="text-xs text-[var(--ink-secondary)]">{{ $product->processor }} / {{ $product->gpu }}</p>
                                <p class="tabular-nums text-sm font-bold text-[var(--ink-primary)]">
                                    {{ $product->formattedPrice() }}
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 sm:flex-col sm:items-end">
                                <form method="POST" action="{{ route('cart.update', $product) }}" data-loading-form class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <label for="qty-{{ $product->id }}" class="sr-only">Jumlah {{ $product->name }}</label>
                                    <input
                                        id="qty-{{ $product->id }}"
                                        type="number"
                                        name="quantity"
                                        min="0"
                                        max="{{ $product->stock }}"
                                        value="{{ $item['quantity'] }}"
                                        class="field-glass tabular-nums w-20 text-center text-sm"
                                    >
                                    <button type="submit" data-loading-text="..." class="btn-glass px-3 text-xs">
                                        Ubah
                                    </button>
                                </form>

                                <div class="flex items-center gap-3">
                                    <span class="tabular-nums text-sm font-bold text-[var(--ink-primary)]">
                                        Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                    </span>
                                    <form method="POST" action="{{ route('cart.remove', $product) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger-soft min-h-9 px-3 py-1 text-xs">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach

                    <div class="flex justify-end">
                        <form method="POST" action="{{ route('cart.clear') }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-glass text-xs">Kosongkan Keranjang</button>
                        </form>
                    </div>
                </section>

                <aside aria-label="Ringkasan belanja" class="glass-panel h-fit space-y-4 p-6 lg:col-span-4">
                    <h2 class="text-lg font-bold text-[var(--ink-primary)]">Ringkasan Pesanan</h2>
                    <div class="flex items-center justify-between border-t border-[var(--divider)] pt-4 text-sm">
                        <span class="text-[var(--ink-secondary)]">Total Pembayaran</span>
                        <span class="tabular-nums text-xl font-bold text-[var(--ink-primary)]">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>

                    @auth
                        @if (auth()->user()->isPelanggan())
                            <a href="{{ route('checkout.show') }}" class="btn-lavender w-full text-sm">
                                Lanjut ke Checkout
                            </a>
                        @else
                            <div class="rounded-xl border border-[var(--divider)] bg-[var(--glass-bg-subtle)] p-3.5 text-xs text-[var(--ink-secondary)]">
                                Anda masuk sebagai <strong>Admin</strong>. Gunakan akun <strong>Pelanggan</strong> untuk menyelesaikan transaksi checkout.
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn-lavender w-full text-sm">
                            Masuk untuk Checkout
                        </a>
                        <p class="text-center text-xs text-[var(--ink-secondary)]">
                            Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-[var(--lavender-solid)] underline">Daftar sebagai Pelanggan</a>
                        </p>
                    @endauth
                </aside>
            </div>
        @endif
    </div>
@endsection
