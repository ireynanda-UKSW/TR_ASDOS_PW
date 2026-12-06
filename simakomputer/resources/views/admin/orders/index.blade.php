@extends('admin.layouts.admin')

@section('title', 'Kelola Pesanan | Admin simakomputer.')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[var(--ink-primary)] sm:text-3xl">Pesanan Pelanggan</h1>
                <p class="mt-1 text-sm text-[var(--ink-secondary)]">Konfirmasi status pembayaran (Terbayar / Belum Bayar) serta perbarui status pemrosesan dan pengiriman pesanan.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="chip-paid tabular-nums">{{ $paidCount }} Terbayar</span>
                <span class="chip-unpaid tabular-nums">{{ $unpaidCount }} Belum Bayar</span>
            </div>
        </div>

        <div class="space-y-3">
            <form method="GET" action="{{ route('admin.orders.index') }}" role="search" class="flex flex-wrap items-center gap-2">
                @if ($activeStatus !== '')
                    <input type="hidden" name="status" value="{{ $activeStatus }}">
                @endif
                @if ($activePaymentStatus !== '')
                    <input type="hidden" name="payment_status" value="{{ $activePaymentStatus }}">
                @endif
                <label for="admin-order-search" class="sr-only">Cari pesanan</label>
                <input
                    id="admin-order-search"
                    type="search"
                    name="q"
                    value="{{ $activeSearch }}"
                    placeholder="Cari kode pesanan, nama penerima, telepon, atau email..."
                    class="field-glass max-w-md text-sm"
                >
                <button type="submit" class="btn-lavender text-xs sm:text-sm">Cari Pesanan</button>
                @if ($activeSearch !== '')
                    <a href="{{ route('admin.orders.index', array_filter(['status' => $activeStatus, 'payment_status' => $activePaymentStatus])) }}" class="btn-glass text-xs sm:text-sm">Reset</a>
                @endif
            </form>

            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-semibold text-[var(--ink-muted)]">Pembayaran:</span>
                <a href="{{ route('admin.orders.index', array_filter(['q' => $activeSearch, 'status' => $activeStatus])) }}" class="{{ $activePaymentStatus === '' ? 'btn-lavender' : 'btn-glass' }} min-h-9 px-3 py-1.5 text-xs">
                    Semua Pembayaran
                </a>
                @foreach ($paymentStatuses as $payKey => $payLabel)
                    <a href="{{ route('admin.orders.index', array_filter(['q' => $activeSearch, 'status' => $activeStatus, 'payment_status' => $payKey])) }}" class="{{ $activePaymentStatus === $payKey ? 'btn-lavender' : 'btn-glass' }} min-h-9 px-3 py-1.5 text-xs">
                        {{ $payLabel }}
                    </a>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-semibold text-[var(--ink-muted)]">Pengiriman:</span>
                <a href="{{ route('admin.orders.index', array_filter(['q' => $activeSearch, 'payment_status' => $activePaymentStatus])) }}" class="{{ $activeStatus === '' ? 'btn-lavender' : 'btn-glass' }} min-h-9 px-3 py-1.5 text-xs">
                    Semua Status
                </a>
                @foreach ($statuses as $key => $label)
                    <a href="{{ route('admin.orders.index', array_filter(['q' => $activeSearch, 'status' => $key, 'payment_status' => $activePaymentStatus])) }}" class="{{ $activeStatus === $key ? 'btn-lavender' : 'btn-glass' }} min-h-9 px-3 py-1.5 text-xs">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        <section class="space-y-4">
            @forelse ($orders as $order)
                <article class="glass-panel p-5 sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-4 border-b border-[var(--divider)] pb-4">
                        <div class="space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <p class="tabular-nums text-base font-bold text-[var(--ink-primary)]">{{ $order->order_code }}</p>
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
                            </div>

                            <div class="flex flex-wrap items-center gap-2 text-xs text-[var(--ink-secondary)]">
                                @if ($order->paymentLogo())
                                    <span class="payment-logo-pill-sm" title="{{ $order->paymentLabel() }}">
                                        <img src="{{ $order->paymentLogo() }}" alt="Logo {{ $order->paymentLabel() }}" width="56" height="18" class="max-h-4 max-w-full object-contain">
                                    </span>
                                @endif
                                <strong class="text-[var(--ink-primary)]">{{ $order->paymentLabel() }}</strong>
                                @if ($order->payment_reference)
                                    <span class="tabular-nums text-[var(--ink-muted)]">({{ $order->payment_reference }})</span>
                                @endif
                                @if ($order->isPaid() && $order->paid_at)
                                    <span class="text-[var(--success-text)]">Dibayar {{ $order->paid_at->format('d M Y, H:i') }}</span>
                                @endif
                            </div>

                            <p class="text-xs text-[var(--ink-secondary)]">
                                {{ $order->customer_name }} ({{ $order->customer_phone }}) / Akun: {{ $order->user?->email ?? '-' }}
                            </p>
                            <p class="text-xs text-[var(--ink-muted)]">
                                {{ $order->shipping_address }}
                            </p>
                        </div>

                        <div class="flex flex-col items-end gap-2">
                            <form method="POST" action="{{ route('admin.orders.payment-status', $order) }}" data-loading-form class="flex flex-wrap items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <label for="payment-{{ $order->id }}" class="sr-only">Status pembayaran {{ $order->order_code }}</label>
                                <select id="payment-{{ $order->id }}" name="payment_status" class="field-glass w-44 text-xs sm:text-sm">
                                    @foreach ($paymentStatuses as $payKey => $payLabel)
                                        <option value="{{ $payKey }}" @selected($order->payment_status === $payKey)>{{ $payLabel }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" data-loading-text="Menyimpan..." class="btn-glass text-xs sm:text-sm">
                                    Konfirmasi Bayar
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.orders.status', $order) }}" data-loading-form class="flex flex-wrap items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <label for="status-{{ $order->id }}" class="sr-only">Status pesanan {{ $order->order_code }}</label>
                                <select id="status-{{ $order->id }}" name="status" class="field-glass w-44 text-xs sm:text-sm">
                                    @foreach ($statuses as $key => $label)
                                        <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" data-loading-text="Menyimpan..." class="btn-lavender text-xs sm:text-sm">Perbarui Status</button>
                            </form>
                        </div>
                    </div>

                    <ul class="mt-3 space-y-1.5 text-sm">
                        @foreach ($order->items as $item)
                            <li class="flex justify-between gap-3">
                                <span class="text-[var(--ink-secondary)]">{{ $item->product_name }} <strong class="tabular-nums text-[var(--ink-primary)]">({{ $item->quantity }}x)</strong></span>
                                <span class="tabular-nums font-semibold text-[var(--ink-primary)]">{{ $item->formattedSubtotal() }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-[var(--divider)] pt-3 text-sm">
                        <span class="text-xs text-[var(--ink-muted)]">
                            Dibuat {{ $order->created_at->format('d M Y, H:i') }}
                            @if ($order->notes) / Catatan: {{ $order->notes }} @endif
                        </span>
                        <span class="tabular-nums text-base font-bold text-[var(--ink-primary)]">Total: {{ $order->formattedTotal() }}</span>
                    </div>
                </article>
            @empty
                <div class="glass-panel py-14 text-center">
                    <h2 class="text-base font-bold text-[var(--ink-primary)]">Belum ada pesanan pada filter ini</h2>
                    <p class="mt-1 text-sm text-[var(--ink-secondary)]">Pesanan baru dari pelanggan akan muncul otomatis di halaman ini.</p>
                </div>
            @endforelse
        </section>
    </div>
@endsection
