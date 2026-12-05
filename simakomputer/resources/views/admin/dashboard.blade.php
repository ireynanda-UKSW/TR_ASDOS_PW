@extends('admin.layouts.admin')

@section('title', 'Dashboard Admin | simakomputer.')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="chip-lavender">Panel Pengelola</span>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-[var(--ink-primary)] sm:text-3xl">
                    Dashboard Admin
                </h1>
                <p class="mt-1 text-sm text-[var(--ink-secondary)]">
                    Selamat datang, {{ $user->name }}. Kelola stok produk, banner promo etalase, pesanan pelanggan, dan akun pengguna dari satu layar.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.products.create') }}" class="btn-lavender text-sm">Tambah Produk</a>
                <a href="{{ route('admin.banners.create') }}" class="btn-glass text-sm">Tambah Banner</a>
            </div>
        </div>

        <section aria-label="Metrik toko" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="glass-card p-5">
                <p class="text-xs font-semibold text-[var(--ink-muted)]">Produk Aktif</p>
                <p class="tabular-nums mt-2 text-2xl font-bold text-[var(--ink-primary)]">
                    {{ $stats['active_products'] }} <span class="text-sm font-medium text-[var(--ink-muted)]">/ {{ $stats['total_products'] }}</span>
                </p>
            </div>
            <div class="glass-card p-5">
                <p class="text-xs font-semibold text-[var(--ink-muted)]">Banner Iklan Aktif</p>
                <p class="tabular-nums mt-2 text-2xl font-bold text-[var(--ink-primary)]">{{ $stats['active_banners'] }}</p>
            </div>
            <div class="glass-card p-5">
                <p class="text-xs font-semibold text-[var(--ink-muted)]">Total Pesanan</p>
                <p class="tabular-nums mt-2 text-2xl font-bold text-[var(--ink-primary)]">
                    {{ $stats['total_orders'] }}
                    @if ($stats['pending_orders'] > 0)
                        <span class="chip-promo ml-1">{{ $stats['pending_orders'] }} baru</span>
                    @endif
                </p>
            </div>
            <div class="glass-card p-5">
                <p class="text-xs font-semibold text-[var(--ink-muted)]">Pendapatan Tercatat</p>
                <p class="tabular-nums mt-2 text-xl font-bold text-[var(--ink-primary)]">
                    Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}
                </p>
            </div>
        </section>

        <div class="grid gap-6 xl:grid-cols-12">
            <section aria-labelledby="pesanan-terbaru-heading" class="glass-panel p-6 xl:col-span-7">
                <div class="flex items-center justify-between gap-3">
                    <h2 id="pesanan-terbaru-heading" class="text-lg font-bold text-[var(--ink-primary)]">Pesanan Terbaru</h2>
                    <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-[var(--lavender-solid)] hover:underline">Kelola Semua</a>
                </div>

                @if ($recentOrders->isEmpty())
                    <p class="mt-6 rounded-xl border border-dashed border-[var(--divider)] p-6 text-center text-sm text-[var(--ink-secondary)]">
                        Belum ada pesanan masuk dari pelanggan.
                    </p>
                @else
                    <div class="mt-4 overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-[var(--divider)] text-xs text-[var(--ink-muted)]">
                                    <th class="py-2.5 pr-3 font-semibold">Kode</th>
                                    <th class="py-2.5 pr-3 font-semibold">Penerima</th>
                                    <th class="py-2.5 pr-3 font-semibold">Pembayaran</th>
                                    <th class="py-2.5 pr-3 font-semibold">Total</th>
                                    <th class="py-2.5 font-semibold">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[var(--divider)]">
                                @foreach ($recentOrders as $order)
                                    <tr>
                                        <td class="tabular-nums py-3 pr-3 font-semibold text-[var(--ink-primary)]">{{ $order->order_code }}</td>
                                        <td class="py-3 pr-3 text-[var(--ink-secondary)]">{{ $order->customer_name }}</td>
                                        <td class="py-3 pr-3">
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                @if ($order->paymentLogo())
                                                    <span class="payment-logo-pill-sm" title="{{ $order->paymentLabel() }}">
                                                        <img src="{{ $order->paymentLogo() }}" alt="{{ $order->paymentLabel() }}" width="48" height="16" class="max-h-3.5 max-w-full object-contain">
                                                    </span>
                                                @endif
                                                <span class="{{ $order->isPaid() ? 'chip-paid' : 'chip-unpaid' }}">{{ $order->paymentStatusLabel() }}</span>
                                            </div>
                                        </td>
                                        <td class="tabular-nums py-3 pr-3 font-semibold text-[var(--ink-primary)]">{{ $order->formattedTotal() }}</td>
                                        <td class="py-3"><span class="chip-lavender">{{ $order->statusLabel() }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            <section aria-labelledby="stok-menipis-heading" class="glass-panel p-6 xl:col-span-5">
                <div class="flex items-center justify-between gap-3">
                    <h2 id="stok-menipis-heading" class="text-lg font-bold text-[var(--ink-primary)]">Stok Perlu Perhatian</h2>
                    <a href="{{ route('admin.products.index') }}" class="text-sm font-semibold text-[var(--lavender-solid)] hover:underline">Lihat Katalog</a>
                </div>

                @if ($lowStockProducts->isEmpty())
                    <p class="mt-6 rounded-xl border border-dashed border-[var(--divider)] p-6 text-center text-sm text-[var(--ink-secondary)]">
                        Semua produk aktif memiliki stok di atas 5 unit.
                    </p>
                @else
                    <ul class="mt-4 divide-y divide-[var(--divider)]">
                        @foreach ($lowStockProducts as $item)
                            <li class="flex items-center justify-between gap-3 py-3">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-[var(--ink-primary)]">{{ $item->name }}</p>
                                    <p class="text-xs text-[var(--ink-muted)]">{{ $item->brand }}</p>
                                </div>
                                <div class="flex shrink-0 items-center gap-2">
                                    <span class="chip-promo tabular-nums">Sisa {{ $item->stock }}</span>
                                    <a href="{{ route('admin.products.edit', $item) }}" class="btn-glass min-h-8 px-2.5 py-1 text-xs">Edit</a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>

        <section aria-labelledby="pengguna-heading" class="glass-panel p-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 id="pengguna-heading" class="text-lg font-bold text-[var(--ink-primary)]">Pengguna Terdaftar</h2>
                    <p class="tabular-nums text-xs font-medium text-[var(--ink-muted)]">
                        Total {{ $stats['total_users'] }} akun ({{ $stats['total_admins'] }} admin, {{ $stats['total_pelanggan'] }} pelanggan)
                    </p>
                </div>
                <a href="{{ route('admin.users.index') }}" class="btn-glass text-xs sm:text-sm">Kelola Pengguna</a>
            </div>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-[var(--divider)] text-xs text-[var(--ink-muted)]">
                            <th class="py-2.5 pr-4 font-semibold">Nama</th>
                            <th class="py-2.5 pr-4 font-semibold">Email</th>
                            <th class="py-2.5 pr-4 font-semibold">Peran</th>
                            <th class="py-2.5 font-semibold">Terdaftar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--divider)]">
                        @foreach ($users as $account)
                            <tr>
                                <td class="py-3 pr-4 font-semibold text-[var(--ink-primary)]">{{ $account->name }}</td>
                                <td class="py-3 pr-4 text-[var(--ink-secondary)]">{{ $account->email }}</td>
                                <td class="py-3 pr-4"><span class="chip-lavender">{{ $account->role }}</span></td>
                                <td class="tabular-nums py-3 text-[var(--ink-muted)]">{{ $account->created_at?->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
