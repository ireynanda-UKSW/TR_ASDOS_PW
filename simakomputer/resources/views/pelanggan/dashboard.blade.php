@extends('layouts.app')

@section('title', 'Dashboard Pelanggan | simakomputer.')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="chip-lavender">Akun Pelanggan</span>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-[var(--ink-primary)] sm:text-3xl">
                    Dashboard Pelanggan
                </h1>
                <p class="mt-1 text-sm text-[var(--ink-secondary)]">
                    Halo, {{ $user->name }} ({{ $user->email }}). Pantau status pesanan dan keranjang belanja Anda di sini.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('home') }}#katalog" class="btn-lavender text-sm">Belanja di Katalog</a>
                <a href="{{ route('cart.index') }}" class="btn-glass text-sm">Buka Keranjang ({{ $stats['cart_count'] }})</a>
            </div>
        </div>

        <section aria-label="Ringkasan akun pelanggan" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="glass-card p-5">
                <p class="text-xs font-semibold text-[var(--ink-muted)]">Total Pesanan</p>
                <p class="tabular-nums mt-2 text-2xl font-bold text-[var(--ink-primary)]">{{ $stats['total_orders'] }}</p>
            </div>
            <div class="glass-card p-5">
                <p class="text-xs font-semibold text-[var(--ink-muted)]">Pesanan Aktif</p>
                <p class="tabular-nums mt-2 text-2xl font-bold text-[var(--ink-primary)]">{{ $stats['active_orders'] }}</p>
            </div>
            <div class="glass-card p-5">
                <p class="text-xs font-semibold text-[var(--ink-muted)]">Item di Keranjang</p>
                <p class="tabular-nums mt-2 text-2xl font-bold text-[var(--ink-primary)]">{{ $stats['cart_count'] }}</p>
            </div>
            <div class="glass-card p-5">
                <p class="text-xs font-semibold text-[var(--ink-muted)]">Total Belanja Tercatat</p>
                <p class="tabular-nums mt-2 text-xl font-bold text-[var(--ink-primary)]">
                    Rp {{ number_format($stats['total_spent'], 0, ',', '.') }}
                </p>
            </div>
        </section>

        <section aria-labelledby="riwayat-pesanan-heading" class="glass-panel p-6">
            <h2 id="riwayat-pesanan-heading" class="text-lg font-bold text-[var(--ink-primary)]">
                Riwayat Pesanan Anda
            </h2>

            @if ($orders->isEmpty())
                <div class="mt-6 rounded-2xl border border-dashed border-[var(--divider)] bg-[var(--glass-bg-subtle)] px-6 py-12 text-center">
                    <h3 class="text-base font-bold text-[var(--ink-primary)]">Belum ada transaksi tercatat</h3>
                    <p class="mt-1 text-sm text-[var(--ink-secondary)]">
                        Tambahkan laptop atau PC rakitan ke keranjang lalu lakukan checkout agar riwayat muncul di sini.
                    </p>
                    <a href="{{ route('home') }}#katalog" class="btn-lavender mt-5 text-sm">Lihat Katalog Produk</a>
                </div>
            @else
                <div class="mt-5 space-y-4">
                    @foreach ($orders as $order)
                        <article class="glass-subtle p-4 sm:p-5">
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[var(--divider)] pb-3">
                                <div>
                                    <p class="tabular-nums text-sm font-bold text-[var(--ink-primary)]">{{ $order->order_code }}</p>
                                    <p class="text-xs text-[var(--ink-muted)]">
                                        {{ $order->created_at->format('d M Y, H:i') }} / {{ $order->paymentLabel() }}
                                    </p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="chip-lavender">{{ $order->statusLabel() }}</span>
                                    <span class="tabular-nums text-base font-bold text-[var(--ink-primary)]">
                                        {{ $order->formattedTotal() }}
                                    </span>
                                </div>
                            </div>

                            <ul class="mt-3 space-y-1.5 text-sm">
                                @foreach ($order->items as $item)
                                    <li class="flex justify-between gap-3">
                                        <span class="text-[var(--ink-secondary)]">
                                            {{ $item->product_name }} <strong class="tabular-nums text-[var(--ink-primary)]">({{ $item->quantity }}x)</strong>
                                        </span>
                                        <span class="tabular-nums font-medium text-[var(--ink-primary)]">{{ $item->formattedSubtotal() }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <p class="mt-3 text-xs text-[var(--ink-muted)]">
                                Penerima: {{ $order->customer_name }} ({{ $order->customer_phone }}), {{ $order->shipping_address }}
                            </p>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
