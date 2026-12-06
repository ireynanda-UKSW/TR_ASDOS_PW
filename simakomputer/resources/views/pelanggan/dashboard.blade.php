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
                    Halo, {{ $user->name }} ({{ $user->email }}). Pantau status pesanan, metode pembayaran digital, dan konfirmasi pembayaran Anda di sini.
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
                <p class="text-xs font-semibold text-[var(--ink-muted)]">Status Pembayaran</p>
                <div class="mt-2 flex flex-wrap items-center gap-1.5">
                    <span class="chip-paid tabular-nums">{{ $stats['paid_orders'] }} Terbayar</span>
                    <span class="chip-unpaid tabular-nums">{{ $stats['unpaid_orders'] }} Belum Bayar</span>
                </div>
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
                Riwayat Pesanan & Konfirmasi Pembayaran
            </h2>

            @if ($orders->isEmpty())
                <div class="mt-6 rounded-2xl border border-dashed border-[var(--divider)] bg-[var(--glass-bg-subtle)] px-6 py-12 text-center">
                    <h3 class="text-base font-bold text-[var(--ink-primary)]">Belum ada transaksi tercatat</h3>
                    <p class="mt-1 text-sm text-[var(--ink-secondary)]">
                        Tambahkan laptop atau PC rakitan ke keranjang lalu lakukan checkout agar riwayat dan status pembayaran muncul di sini.
                    </p>
                    <a href="{{ route('home') }}#katalog" class="btn-lavender mt-5 text-sm">Lihat Katalog Produk</a>
                </div>
            @else
                <div class="mt-5 space-y-4">
                    @foreach ($orders as $order)
                        @php($paymentMeta = $order->paymentMeta())
                        <article class="glass-subtle p-4 sm:p-5">
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[var(--divider)] pb-3">
                                <div class="flex flex-wrap items-center gap-3">
                                    @if ($order->paymentLogo())
                                        <span class="payment-logo-pill-sm" title="{{ $order->paymentLabel() }}">
                                            <img src="{{ $order->paymentLogo() }}" alt="Logo {{ $order->paymentLabel() }}" width="56" height="18" class="max-h-4 max-w-full object-contain">
                                        </span>
                                    @endif
                                    <div>
                                        <p class="tabular-nums text-sm font-bold text-[var(--ink-primary)]">{{ $order->order_code }}</p>
                                        <p class="text-xs text-[var(--ink-muted)]">
                                            {{ $order->created_at->format('d M Y, H:i') }} / {{ $order->paymentLabel() }}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($order->isPaid())
                                        <span class="chip-paid">
                                            <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                <path d="M20 6 9 17l-5-5" />
                                            </svg>
                                            <span>Terbayar</span>
                                        </span>
                                    @else
                                        <span class="chip-unpaid">
                                            <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                <circle cx="12" cy="12" r="9" />
                                                <path d="M12 7v5l3 2" />
                                            </svg>
                                            <span>Belum Bayar</span>
                                        </span>
                                    @endif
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

                            <div class="mt-4 space-y-3 rounded-xl border border-[var(--divider)] bg-[var(--glass-bg)] p-3.5">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div class="space-y-0.5 text-xs">
                                        <p class="font-semibold text-[var(--ink-primary)]">
                                            {{ $paymentMeta['account_label'] ?? 'Kode Pembayaran' }}:
                                            <span class="tabular-nums">{{ $order->payment_reference ?: ($paymentMeta['account_number'] ?? '-') }}</span>
                                        </p>
                                        @if ($order->isPaid() && $order->paid_at)
                                            <p class="text-[var(--success-text)]">Dikonfirmasi terbayar pada {{ $order->paid_at->format('d M Y, H:i') }}</p>
                                        @else
                                            <p class="text-[var(--ink-muted)]">{{ $paymentMeta['instruction'] ?? 'Selesaikan pembayaran lalu klik Konfirmasi Terbayar.' }}</p>
                                        @endif
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2">
                                        @if ($order->payment_reference || ! empty($paymentMeta['account_number']))
                                            <button
                                                type="button"
                                                data-copy-text="{{ $order->isQris() ? $order->qrisPayload() : ($order->payment_reference ?: $paymentMeta['account_number']) }}"
                                                class="btn-glass min-h-9 px-3 py-1.5 text-xs"
                                            >
                                                {{ $order->isQris() ? 'Salin Payload QRIS' : 'Salin Kode' }}
                                            </button>
                                        @endif

                                        @if ($order->status !== 'dibatalkan')
                                            <form method="POST" action="{{ route('pelanggan.orders.payment-status', $order) }}" data-loading-form>
                                                @csrf
                                                @method('PATCH')
                                                @if ($order->isPaid())
                                                    <input type="hidden" name="payment_status" value="{{ \App\Models\Order::PAYMENT_STATUS_UNPAID }}">
                                                    <button type="submit" data-loading-text="Memperbarui..." class="btn-glass min-h-9 px-3 py-1.5 text-xs">
                                                        Ubah ke Belum Bayar
                                                    </button>
                                                @else
                                                    <input type="hidden" name="payment_status" value="{{ \App\Models\Order::PAYMENT_STATUS_PAID }}">
                                                    <button type="submit" data-loading-text="Mengonfirmasi..." class="btn-lavender min-h-9 px-3.5 py-1.5 text-xs">
                                                        Konfirmasi Terbayar
                                                    </button>
                                                @endif
                                            </form>
                                        @endif
                                    </div>
                                </div>

                                @if ($order->isQris() && ! $order->isPaid() && $order->status !== 'dibatalkan')
                                    @php($orderQrisSvg = $order->qrisSvgDataUri())
                                    <div class="flex flex-col items-center gap-3.5 rounded-xl border border-[var(--divider)] bg-white p-3.5 text-[#1a142d] sm:flex-row">
                                        <img
                                            src="{{ $orderQrisSvg }}"
                                            alt="QR Code QRIS Pesanan {{ $order->order_code }}"
                                            width="144"
                                            height="144"
                                            class="h-36 w-36 shrink-0 rounded-lg border border-black/10 bg-white p-1 object-contain"
                                        >
                                        <div class="min-w-0 flex-1 space-y-1.5 text-center sm:text-left">
                                            <img src="/images/payments/qris.svg" alt="QRIS" width="68" height="20" class="mx-auto h-4 w-auto object-contain sm:mx-0">
                                            <p class="text-xs font-bold">Scan QRIS untuk {{ $order->order_code }}</p>
                                            <p class="tabular-nums text-xs font-bold text-[#5b35f5]">Nominal Dinamis: {{ $order->formattedTotal() }}</p>
                                            <p class="text-[11px] text-[#4a4168]">Setelah pembayaran berhasil di aplikasi e-wallet / m-banking Anda, klik tombol <strong>Konfirmasi Terbayar</strong>.</p>
                                            <a
                                                href="{{ $orderQrisSvg }}"
                                                download="qris-{{ $order->order_code }}.svg"
                                                data-no-soft-nav
                                                class="inline-flex min-h-8 items-center rounded-lg border border-[#5b35f5]/25 bg-[#f5f1ff] px-3 py-1 text-xs font-semibold text-[#4223b8] hover:bg-[#ede6ff]"
                                            >
                                                Unduh QRIS
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>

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
