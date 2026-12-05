@extends('layouts.app')

@section('title', 'Kelola Pesanan | Admin simakomputer.')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[var(--ink-primary)] sm:text-3xl">Pesanan Pelanggan</h1>
                <p class="mt-1 text-sm text-[var(--ink-secondary)]">Perbarui status pemrosesan dan pengiriman pesanan yang masuk.</p>
            </div>
            @include('admin.partials.nav')
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.orders.index') }}" class="{{ $activeStatus === '' ? 'btn-lavender' : 'btn-glass' }} text-xs sm:text-sm">Semua Status</a>
            @foreach ($statuses as $key => $label)
                <a href="{{ route('admin.orders.index', ['status' => $key]) }}" class="{{ $activeStatus === $key ? 'btn-lavender' : 'btn-glass' }} text-xs sm:text-sm">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <section class="space-y-4">
            @forelse ($orders as $order)
                <article class="glass-panel p-5 sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-4 border-b border-[var(--divider)] pb-4">
                        <div class="space-y-1">
                            <p class="tabular-nums text-base font-bold text-[var(--ink-primary)]">{{ $order->order_code }}</p>
                            <p class="text-xs text-[var(--ink-secondary)]">
                                {{ $order->customer_name }} ({{ $order->customer_phone }}) / Akun: {{ $order->user?->email ?? '-' }}
                            </p>
                            <p class="text-xs text-[var(--ink-muted)]">
                                {{ $order->shipping_address }} ({{ $order->paymentLabel() }})
                            </p>
                        </div>

                        <form method="POST" action="{{ route('admin.orders.status', $order) }}" data-loading-form class="flex flex-wrap items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <label for="status-{{ $order->id }}" class="sr-only">Status pesanan {{ $order->order_code }}</label>
                            <select id="status-{{ $order->id }}" name="status" class="field-glass w-48 text-sm">
                                @foreach ($statuses as $key => $label)
                                    <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <button type="submit" data-loading-text="Menyimpan..." class="btn-lavender text-xs sm:text-sm">Perbarui Status</button>
                        </form>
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
