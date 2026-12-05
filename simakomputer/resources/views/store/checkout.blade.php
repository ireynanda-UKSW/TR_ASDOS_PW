@extends('layouts.app')

@section('title', 'Checkout Pesanan | simakomputer.')

@section('content')
    <div class="mx-auto max-w-6xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[var(--ink-primary)] sm:text-3xl">
                    Checkout Pesanan
                </h1>
                <p class="mt-1 text-sm text-[var(--ink-secondary)]">
                    Lengkapi data penerima dan metode pembayaran untuk memproses pesanan Anda.
                </p>
            </div>
            <a href="{{ route('cart.index') }}" class="btn-glass text-sm">Kembali ke Keranjang</a>
        </div>

        <div class="grid gap-6 lg:grid-cols-12">
            <form method="POST" action="{{ route('checkout.store') }}" data-loading-form class="glass-panel space-y-5 p-6 sm:p-7 lg:col-span-7">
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

                <fieldset class="space-y-2.5">
                    <legend class="text-sm font-semibold text-[var(--ink-primary)]">Metode Pembayaran</legend>
                    <div class="grid gap-2.5 sm:grid-cols-3">
                        @foreach ($paymentMethods as $key => $label)
                            <label class="glass-subtle flex items-center gap-2.5 p-3 text-sm font-medium text-[var(--ink-primary)]">
                                <input type="radio" name="payment_method" value="{{ $key }}" @checked(old('payment_method', 'transfer_bca') === $key)>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('payment_method')
                        <p class="mt-1 text-xs font-medium text-[var(--danger-text)]">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div>
                    <label for="notes" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Catatan Tambahan (Opsional)</label>
                    <input id="notes" type="text" name="notes" value="{{ old('notes') }}" placeholder="Contoh: Cek dead pixel sebelum kirim, pasang Windows" class="field-glass">
                </div>

                <button type="submit" data-loading-text="Membuat pesanan..." class="btn-lavender w-full">
                    Buat Pesanan Sekarang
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
            </aside>
        </div>
    </div>
@endsection
