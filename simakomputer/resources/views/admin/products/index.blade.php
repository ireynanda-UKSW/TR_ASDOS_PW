@extends('admin.layouts.admin')

@section('title', 'Kelola Produk | Admin simakomputer.')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[var(--ink-primary)] sm:text-3xl">Kelola Produk</h1>
                <p class="mt-1 text-sm text-[var(--ink-secondary)]">Tambah, perbarui spesifikasi, harga, dan stok seluruh unit etalase.</p>
            </div>
            <a href="{{ route('admin.products.create') }}" class="btn-lavender text-sm">Tambah Produk Baru</a>
        </div>

        <section class="glass-panel p-5">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-wrap items-end gap-3">
                    <div>
                        <label for="admin-prod-search" class="mb-1 block text-xs font-semibold text-[var(--ink-secondary)]">Cari Produk</label>
                        <input id="admin-prod-search" type="search" name="q" value="{{ $filters['q'] }}" placeholder="Nama / merek / CPU" class="field-glass text-sm">
                    </div>
                    <div>
                        <label for="admin-prod-brand" class="mb-1 block text-xs font-semibold text-[var(--ink-secondary)]">Merek</label>
                        <select id="admin-prod-brand" name="brand" class="field-glass text-sm">
                            <option value="">Semua Merek</option>
                            @foreach ($brands as $b)
                                <option value="{{ $b }}" @selected($filters['brand'] === $b)>{{ $b }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn-glass text-sm">Saring</button>
                </form>

                <a href="{{ route('admin.products.create') }}" class="btn-lavender text-sm">Tambah Produk Baru</a>
            </div>
        </section>

        <section class="glass-panel overflow-hidden p-6">
            @if ($products->isEmpty())
                <div class="py-12 text-center">
                    <h2 class="text-base font-bold text-[var(--ink-primary)]">Belum ada produk yang cocok</h2>
                    <p class="mt-1 text-sm text-[var(--ink-secondary)]">Ubah filter pencarian atau tambahkan produk baru.</p>
                    <a href="{{ route('admin.products.create') }}" class="btn-lavender mt-4 text-sm">Tambah Produk</a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-[var(--divider)] text-xs text-[var(--ink-muted)]">
                                <th class="py-3 pr-4 font-semibold">Produk</th>
                                <th class="py-3 pr-4 font-semibold">Merek / Kategori</th>
                                <th class="py-3 pr-4 font-semibold">Harga</th>
                                <th class="py-3 pr-4 font-semibold">Stok</th>
                                <th class="py-3 pr-4 font-semibold">Status</th>
                                <th class="py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--divider)]">
                            @foreach ($products as $product)
                                <tr>
                                    <td class="py-3.5 pr-4">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $product->image_path }}" alt="{{ $product->name }}" width="64" height="48" class="h-12 w-16 rounded-lg bg-white p-1 object-contain">
                                            <div>
                                                <p class="font-semibold text-[var(--ink-primary)]">{{ $product->name }}</p>
                                                <p class="text-xs text-[var(--ink-muted)]">{{ $product->processor }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 pr-4">
                                        <span class="chip-lavender">{{ $product->brand }}</span>
                                        <p class="mt-1 text-xs text-[var(--ink-secondary)]">{{ $product->category }}</p>
                                    </td>
                                    <td class="tabular-nums py-3.5 pr-4 font-semibold text-[var(--ink-primary)]">
                                        {{ $product->formattedPrice() }}
                                    </td>
                                    <td class="tabular-nums py-3.5 pr-4 font-semibold text-[var(--ink-primary)]">
                                        {{ $product->stock }}
                                    </td>
                                    <td class="py-3.5 pr-4">
                                        <span class="{{ $product->is_active ? 'chip-lavender' : 'chip-promo' }}">
                                            {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('admin.products.edit', $product) }}" class="btn-glass min-h-9 px-3 py-1 text-xs">Edit</a>
                                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk {{ addslashes($product->name) }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-danger-soft min-h-9 px-3 py-1 text-xs">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
@endsection
