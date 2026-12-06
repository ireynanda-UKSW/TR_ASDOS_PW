@extends('layouts.app')

@section('title', $product->name . ' | simakomputer.')

@section('content')
    <div class="mx-auto max-w-7xl space-y-10 px-4 py-8 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="text-sm text-[var(--ink-secondary)]">
            <a href="{{ route('home') }}" class="hover:text-[var(--lavender-solid)]">Beranda</a>
            <span class="mx-2">/</span>
            <a href="{{ route('home', ['brand' => $product->brand]) }}#katalog" class="hover:text-[var(--lavender-solid)]">{{ $product->brand }}</a>
            <span class="mx-2">/</span>
            <span class="font-medium text-[var(--ink-primary)]">{{ $product->name }}</span>
        </nav>

        <section class="glass-panel grid gap-8 p-6 sm:p-8 lg:grid-cols-12">
            <div class="overflow-hidden rounded-2xl bg-white lg:col-span-6">
                <img
                    src="{{ $product->image_path }}"
                    alt="{{ $product->name }}"
                    width="800"
                    height="600"
                    fetchpriority="high"
                    class="aspect-[4/3] h-full w-full object-contain p-5"
                >
            </div>

            <div class="flex flex-col justify-between space-y-6 lg:col-span-6">
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="chip-lavender">{{ $product->brand }}</span>
                        <span class="chip-lavender">{{ $product->category }}</span>
                        @if ($product->discountPercent())
                            <span class="chip-promo">Hemat {{ $product->discountPercent() }}%</span>
                        @endif
                    </div>

                    <div>
                        <p class="text-xs font-semibold text-[var(--lavender-soft-text)]">{{ $product->generation }}</p>
                        <h1 class="mt-1 text-2xl font-bold tracking-tight text-[var(--ink-primary)] sm:text-3xl">
                            {{ $product->name }}
                        </h1>
                    </div>

                    <div>
                        @if ($product->formattedOriginalPrice())
                            <p class="tabular-nums text-sm text-[var(--ink-muted)] line-through">
                                {{ $product->formattedOriginalPrice() }}
                            </p>
                        @endif
                        <p class="tabular-nums text-3xl font-bold text-[var(--ink-primary)]">
                            {{ $product->formattedPrice() }}
                        </p>
                        <p class="mt-1 text-sm text-[var(--ink-secondary)]">
                            Status stok:
                            <strong class="tabular-nums text-[var(--ink-primary)]">
                                {{ $product->stock > 0 ? $product->stock . ' unit siap kirim' : 'Stok kosong' }}
                            </strong>
                        </p>
                    </div>

                    <p class="text-sm leading-relaxed text-[var(--ink-secondary)]">
                        {{ $product->description }}
                    </p>

                    <div class="glass-subtle p-4">
                        <h2 class="text-sm font-bold text-[var(--ink-primary)]">Spesifikasi Perangkat Keras</h2>
                        <dl class="mt-3 divide-y divide-[var(--divider)] text-sm">
                            <div class="flex justify-between gap-4 py-2"><dt class="text-[var(--ink-muted)]">Prosesor</dt><dd class="text-right font-medium text-[var(--ink-primary)]">{{ $product->processor }}</dd></div>
                            <div class="flex justify-between gap-4 py-2"><dt class="text-[var(--ink-muted)]">Kartu Grafis</dt><dd class="text-right font-medium text-[var(--ink-primary)]">{{ $product->gpu }}</dd></div>
                            <div class="flex justify-between gap-4 py-2"><dt class="text-[var(--ink-muted)]">Memori (RAM)</dt><dd class="text-right font-medium text-[var(--ink-primary)]">{{ $product->ram }}</dd></div>
                            <div class="flex justify-between gap-4 py-2"><dt class="text-[var(--ink-muted)]">Penyimpanan</dt><dd class="text-right font-medium text-[var(--ink-primary)]">{{ $product->storage }}</dd></div>
                            <div class="flex justify-between gap-4 py-2"><dt class="text-[var(--ink-muted)]">Layar / Sasis</dt><dd class="text-right font-medium text-[var(--ink-primary)]">{{ $product->display }}</dd></div>
                        </dl>
                    </div>
                </div>

                @unless (auth()->user()?->isAdmin())
                    <form method="POST" action="{{ route('cart.add', $product) }}" data-loading-form class="flex flex-wrap items-end gap-3 border-t border-[var(--divider)] pt-5">
                        @csrf
                        <div class="w-28">
                            <label for="quantity" class="mb-1 block text-xs font-semibold text-[var(--ink-secondary)]">Jumlah</label>
                            <input
                                id="quantity"
                                type="number"
                                name="quantity"
                                min="1"
                                max="{{ max(1, $product->stock) }}"
                                value="1"
                                class="field-glass tabular-nums text-center"
                                @disabled($product->stock < 1)
                            >
                        </div>
                        <button type="submit" data-loading-text="Menambahkan..." class="btn-lavender flex-1" @disabled($product->stock < 1)>
                            {{ $product->stock > 0 ? 'Tambah ke Keranjang' : 'Stok Sedang Habis' }}
                        </button>
                        <a href="{{ route('cart.index') }}" class="btn-glass">Lihat Keranjang</a>
                    </form>
                @else
                    <div class="flex flex-wrap items-center gap-3 border-t border-[var(--divider)] pt-5">
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn-lavender">
                            Edit Produk di Panel Admin
                        </a>
                    </div>
                @endunless
            </div>
        </section>

        @if ($relatedProducts->isNotEmpty())
            <section aria-labelledby="related-heading" class="space-y-4">
                <h2 id="related-heading" class="text-xl font-bold text-[var(--ink-primary)]">
                    Unit Serupa di simakomputer.
                </h2>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($relatedProducts as $related)
                        <article class="glass-card glass-card-interactive overflow-hidden">
                            <a href="{{ route('products.show', $related->slug) }}" class="block aspect-[4/3] bg-white">
                                <img src="{{ $related->image_path }}" alt="{{ $related->name }}" width="480" height="360" loading="lazy" class="h-full w-full object-contain p-3">
                            </a>
                            <div class="space-y-2 p-4">
                                <span class="chip-lavender">{{ $related->brand }}</span>
                                <h3 class="text-base font-bold text-[var(--ink-primary)]">
                                    <a href="{{ route('products.show', $related->slug) }}" class="hover:text-[var(--lavender-solid)]">{{ $related->name }}</a>
                                </h3>
                                <p class="tabular-nums text-base font-bold text-[var(--ink-primary)]">{{ $related->formattedPrice() }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
