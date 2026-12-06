@extends('layouts.app')

@section('title', 'Checkout Pesanan | simakomputer.')

@section('content')
    @php
        $selectedMethod = old('payment_method', 'qris');
        $selectedMeta = $paymentCatalog[$selectedMethod] ?? reset($paymentCatalog);
        $selectedPaymentStatus = old('payment_status', \App\Models\Order::PAYMENT_STATUS_UNPAID);
    @endphp

    <div class="mx-auto max-w-6xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[var(--ink-primary)] sm:text-3xl">
                    Checkout Pesanan
                </h1>
                <p class="mt-1 text-sm text-[var(--ink-secondary)]">
                    Lengkapi data penerima, pilih metode pembayaran digital, dan konfirmasi status pembayaran Anda.
                </p>
            </div>
            <a href="{{ route('cart.index') }}" class="btn-glass text-sm">Kembali ke Keranjang</a>
        </div>

        <div class="grid gap-6 lg:grid-cols-12">
            <form method="POST" action="{{ route('checkout.store') }}" data-loading-form class="glass-panel space-y-6 p-6 sm:p-7 lg:col-span-7">
                @csrf

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="customer_name" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Nama Penerima</label>
                        <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name', $user->name) }}" required class="field-glass">
                        @error('customer_name')
                            <p class="mt-1 text-xs font-medium text-[var(--danger-text)]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="customer_phone" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">No. WhatsApp / Telepon</label>
                        <input id="customer_phone" type="tel" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="0812xxxxxxxx" required class="field-glass">
                        @error('customer_phone')
                            <p class="mt-1 text-xs font-medium text-[var(--danger-text)]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="shipping_address" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Alamat Pengiriman Lengkap</label>
                    <textarea id="shipping_address" name="shipping_address" rows="3" required placeholder="Nama jalan, nomor rumah/kos, kecamatan, kota, kode pos" class="field-glass">{{ old('shipping_address') }}</textarea>
                    @error('shipping_address')
                        <p class="mt-1 text-xs font-medium text-[var(--danger-text)]">{{ $message }}</p>
                    @enderror
                </div>

                <fieldset class="space-y-4" data-payment-selector>
                    <legend class="text-sm font-bold text-[var(--ink-primary)]">Pilih Metode Pembayaran Digital</legend>

                    @foreach ($paymentGroups as $group)
                        <div class="space-y-2">
                            <p class="text-xs font-semibold tracking-wide text-[var(--ink-muted)] uppercase">{{ $group['title'] }}</p>
                            <div class="grid gap-2.5 sm:grid-cols-2">
                                @foreach ($group['methods'] as $key => $meta)
                                    <label class="payment-option-card glass-subtle flex items-center gap-3 p-3 transition">
                                        <input
                                            type="radio"
                                            name="payment_method"
                                            value="{{ $key }}"
                                            @checked($selectedMethod === $key)
                                            data-payment-radio
                                            data-label="{{ $meta['label'] }}"
                                            data-logo="{{ $meta['logo'] ?? '' }}"
                                            data-account-label="{{ $meta['account_label'] }}"
                                            data-account-number="{{ $meta['account_number'] }}"
                                            data-instruction="{{ $meta['instruction'] }}"
                                            data-is-qris="{{ $key === 'qris' ? '1' : '0' }}"
                                            class="h-4 w-4 shrink-0 accent-[var(--lavender-solid)]"
                                        >
                                        <div class="payment-logo-pill shrink-0">
                                            @if (! empty($meta['logo']))
                                                <img
                                                    src="{{ $meta['logo'] }}"
                                                    alt="Logo {{ $meta['label'] }}"
                                                    width="76"
                                                    height="26"
                                                    loading="lazy"
                                                    class="max-h-6 max-w-full object-contain"
                                                >
                                            @else
                                                <span class="text-[11px] font-bold text-[#1a142d]">TOKO</span>
                                            @endif
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="truncate text-xs font-bold text-[var(--ink-primary)]">{{ $meta['label'] }}</p>
                                            <p class="truncate text-[11px] text-[var(--ink-muted)]">{{ $meta['subtitle'] }}</p>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    @error('payment_method')
                        <p class="mt-1 text-xs font-medium text-[var(--danger-text)]">{{ $message }}</p>
                    @enderror

                    {{-- Live Digital Payment Instruction Box --}}
                    <div data-payment-panel class="rounded-2xl border border-[var(--glass-outline)] bg-[var(--glass-bg-subtle)] p-4 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div data-payment-panel-logo-wrap class="payment-logo-pill {{ empty($selectedMeta['logo']) ? 'hidden' : '' }}">
                                    <img
                                        data-payment-panel-logo
                                        src="{{ $selectedMeta['logo'] ?? '' }}"
                                        alt="Logo {{ $selectedMeta['label'] }}"
                                        width="76"
                                        height="26"
                                        class="max-h-6 max-w-full object-contain"
                                    >
                                </div>
                                <div>
                                    <p class="text-[11px] font-semibold text-[var(--ink-muted)]" data-payment-panel-account-label>{{ $selectedMeta['account_label'] }}</p>
                                    <p class="tabular-nums text-sm font-bold text-[var(--ink-primary)]" data-payment-panel-number>{{ $selectedMeta['account_number'] }}</p>
                                </div>
                            </div>
                            <button
                                type="button"
                                data-copy-text="{{ $selectedMeta['account_number'] }}"
                                data-payment-copy-btn
                                class="btn-glass min-h-9 px-3 py-1.5 text-xs"
                            >
                                Salin Nomor
                            </button>
                        </div>

                        <div data-payment-qris-box class="{{ $selectedMethod === 'qris' ? 'flex' : 'hidden' }} flex-col items-center gap-4 rounded-2xl border border-[var(--divider)] bg-white p-4 text-[#1a142d] sm:flex-row sm:items-start">
                            <div class="shrink-0 rounded-xl border border-[#1a142d]/15 bg-white p-2 shadow-sm">
                                <img
                                    src="{{ $qrisQrDataUri }}"
                                    alt="QR Code QRIS simakomputer. untuk nominal Rp {{ number_format($total, 0, ',', '.') }}"
                                    width="176"
                                    height="176"
                                    class="block h-44 w-44 object-contain"
                                >
                            </div>
                            <div class="min-w-0 flex-1 space-y-2 text-center sm:text-left">
                                <div class="flex flex-wrap items-center justify-center gap-2 sm:justify-start">
                                    <img src="/images/payments/qris.svg" alt="QRIS" width="76" height="24" class="h-5 w-auto object-contain">
                                    <span class="rounded-md bg-[#ede6ff] px-2 py-0.5 text-[11px] font-bold text-[#4223b8]">Dinamis (Nominal Otomatis)</span>
                                </div>
                                <div class="space-y-0.5">
                                    <p class="text-xs font-bold text-[#1a142d]">SIMAKOMPUTER (SALATIGA)</p>
                                    <p class="tabular-nums text-[11px] text-[#4a4168]">NMID: ID1026000088991 / Ref: {{ $qrisReference }}</p>
                                    <p class="tabular-nums text-sm font-bold text-[#5b35f5]">Nominal: Rp {{ number_format($total, 0, ',', '.') }}</p>
                                </div>
                                <p class="text-[11px] leading-relaxed text-[#4a4168]">
                                    Pindai QR code asli ini lewat GoPay, OVO, DANA, ShopeePay, BCA, Mandiri, BRI, atau BNI.
                                </p>
                                <div class="flex flex-wrap items-center justify-center gap-2 pt-1 sm:justify-start">
                                    <a
                                        href="{{ $qrisQrDataUri }}"
                                        download="qris-simakomputer-{{ $qrisReference }}.svg"
                                        data-no-soft-nav
                                        class="inline-flex min-h-9 items-center rounded-lg border border-[#5b35f5]/25 bg-[#f5f1ff] px-3 py-1.5 text-xs font-semibold text-[#4223b8] transition hover:bg-[#ede6ff]"
                                    >
                                        Unduh QRIS
                                    </a>
                                    <button
                                        type="button"
                                        data-copy-text="{{ $qrisPayload }}"
                                        class="inline-flex min-h-9 items-center rounded-lg border border-black/15 bg-white px-3 py-1.5 text-xs font-semibold text-[#1a142d] transition hover:bg-[#f5f1ff]"
                                    >
                                        Salin Payload QRIS
                                    </button>
                                </div>
                            </div>
                        </div>

                        <p data-payment-panel-instruction class="text-xs leading-relaxed text-[var(--ink-secondary)]">
                            {{ $selectedMeta['instruction'] }}
                        </p>
                    </div>
                </fieldset>

                <fieldset class="space-y-2.5">
                    <legend class="text-sm font-bold text-[var(--ink-primary)]">Konfirmasi Status Pembayaran</legend>
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <label class="payment-option-card glass-subtle flex items-start gap-2.5 p-3.5">
                            <input
                                type="radio"
                                name="payment_status"
                                value="{{ \App\Models\Order::PAYMENT_STATUS_UNPAID }}"
                                @checked($selectedPaymentStatus === \App\Models\Order::PAYMENT_STATUS_UNPAID)
                                class="mt-0.5 h-4 w-4 shrink-0 accent-[var(--lavender-solid)]"
                            >
                            <div>
                                <p class="text-xs font-bold text-[var(--ink-primary)]">Belum Bayar</p>
                                <p class="mt-0.5 text-[11px] text-[var(--ink-muted)]">Buat pesanan dulu, konfirmasi pembayaran kapan saja dari Dashboard Pelanggan.</p>
                            </div>
                        </label>

                        <label class="payment-option-card glass-subtle flex items-start gap-2.5 p-3.5">
                            <input
                                type="radio"
                                name="payment_status"
                                value="{{ \App\Models\Order::PAYMENT_STATUS_PAID }}"
                                @checked($selectedPaymentStatus === \App\Models\Order::PAYMENT_STATUS_PAID)
                                class="mt-0.5 h-4 w-4 shrink-0 accent-[var(--lavender-solid)]"
                            >
                            <div>
                                <p class="text-xs font-bold text-[var(--success-text)]">Sudah Terbayar</p>
                                <p class="mt-0.5 text-[11px] text-[var(--ink-muted)]">Saya sudah mentransfer / memindai QRIS dan siap dikonfirmasi admin.</p>
                            </div>
                        </label>
                    </div>
                </fieldset>

                <div>
                    <label for="notes" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Catatan Tambahan (Opsional)</label>
                    <input id="notes" type="text" name="notes" value="{{ old('notes') }}" placeholder="Contoh: Cek dead pixel sebelum kirim, pasang Windows" class="field-glass">
                </div>

                <button type="submit" data-loading-text="Membuat pesanan..." class="btn-lavender w-full">
                    Buat Pesanan & Simpan Pembayaran
                </button>
            </form>

            <aside aria-label="Ringkasan item checkout" class="glass-panel h-fit space-y-4 p-6 lg:col-span-5">
                <h2 class="text-lg font-bold text-[var(--ink-primary)]">Item yang Dipesan</h2>

                <ul class="divide-y divide-[var(--divider)]">
                    @foreach ($items as $item)
                        <li class="flex items-start justify-between gap-3 py-3 text-sm">
                            <div>
                                <p class="font-semibold text-[var(--ink-primary)]">{{ $item['product']->name }}</p>
                                <p class="tabular-nums text-xs text-[var(--ink-muted)]">
                                    {{ $item['quantity'] }} x {{ $item['product']->formattedPrice() }}
                                </p>
                            </div>
                            <span class="tabular-nums shrink-0 font-semibold text-[var(--ink-primary)]">
                                Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                            </span>
                        </li>
                    @endforeach
                </ul>

                <div class="flex items-center justify-between border-t border-[var(--divider)] pt-4">
                    <span class="text-sm font-medium text-[var(--ink-secondary)]">Total Tagihan</span>
                    <span class="tabular-nums text-xl font-bold text-[var(--ink-primary)]">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </span>
                </div>

                <div class="rounded-xl border border-[var(--divider)] bg-[var(--glass-bg-subtle)] p-3.5">
                    <p class="text-xs font-semibold text-[var(--ink-primary)]">Didukung Pembayaran Digital Resmi</p>
                    <div class="mt-2.5 flex flex-wrap items-center gap-1.5">
                        @foreach (['qris', 'gopay', 'ovo', 'dana', 'shopeepay', 'transfer_bca', 'va_mandiri', 'va_bri', 'va_bni'] as $methodKey)
                            @if (! empty($paymentCatalog[$methodKey]['logo']))
                                <span class="payment-logo-pill-sm" title="{{ $paymentCatalog[$methodKey]['label'] }}">
                                    <img
                                        src="{{ $paymentCatalog[$methodKey]['logo'] }}"
                                        alt="{{ $paymentCatalog[$methodKey]['label'] }}"
                                        width="56"
                                        height="18"
                                        loading="lazy"
                                        class="max-h-4 max-w-full object-contain"
                                    >
                                </span>
                            @endif
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection
