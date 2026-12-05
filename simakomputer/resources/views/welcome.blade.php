@extends('layouts.app')

@section('title', 'simakomputer. | Toko Laptop, PC Rakitan & Komponen Generasi Terbaru')

@section('content')
    <div class="mx-auto max-w-7xl space-y-10 px-4 pt-5 pb-8 sm:px-6 lg:px-8">
        {{-- Top Full Video/Ad Banner (configurable from Admin via MP4 import or video link) --}}
        @if ($topAdBanner)
            <aside
                aria-label="Banner video iklan {{ $topAdBanner->title }}"
                class="glass-panel glass-card-interactive relative overflow-hidden"
            >
                <a
                    href="{{ $topAdBanner->cta_url }}"
                    aria-label="Lihat halaman produk {{ $topAdBanner->title }} {{ $topAdBanner->subtitle }}"
                    class="relative block aspect-video w-full overflow-hidden bg-[#120d22] select-none"
                >
                    @if ($topAdBanner->youtubeEmbedUrl())
                        <iframe
                            src="{{ $topAdBanner->youtubeEmbedUrl() }}"
                            title="Video Iklan {{ $topAdBanner->title }}"
                            width="1280"
                            height="720"
                            tabindex="-1"
                            allow="autoplay; encrypted-media; picture-in-picture"
                            referrerpolicy="strict-origin-when-cross-origin"
                            class="pointer-events-none block h-full w-full border-0"
                        ></iframe>
                        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-16 bg-gradient-to-b from-[#120d22] via-[#120d22]/95 to-transparent"></div>
                        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-14 bg-gradient-to-t from-[#120d22] via-[#120d22]/95 to-transparent"></div>
                    @elseif ($topAdBanner->isDirectVideo())
                        <video
                            autoplay
                            muted
                            loop
                            playsinline
                            preload="auto"
                            width="1280"
                            height="720"
                            poster="{{ $topAdBanner->image_path }}"
                            class="pointer-events-none block h-full w-full select-none object-cover"
                        >
                            <source src="{{ $topAdBanner->video_url }}" type="video/mp4">
                        </video>
                    @else
                        <img
                            src="{{ $topAdBanner->image_path }}"
                            alt="{{ $topAdBanner->title }} {{ $topAdBanner->subtitle }}"
                            width="1280"
                            height="720"
                            fetchpriority="high"
                            class="pointer-events-none block h-full w-full select-none object-cover"
                        >
                    @endif
                </a>
            </aside>
        @endif

        {{-- Quick Category Ribbon (terinspirasi bilah kategori cepat agreskomputer.com dalam gaya lavender glass) --}}
        <nav aria-label="Kategori cepat produk" class="glass-subtle flex flex-wrap items-center gap-2 px-3 py-2.5">
            <a
                href="{{ route('home') }}#katalog"
                class="{{ $filters['category'] === '' ? 'btn-lavender' : 'btn-glass' }} min-h-9 whitespace-nowrap px-3 py-1.5 text-xs"
            >
                <span>Semua Kategori</span>
                <span class="tabular-nums rounded-md bg-black/15 px-1.5 py-0.5 text-xs">{{ $totalActiveProducts }}</span>
            </a>
            @foreach ($categories as $cat)
                @php $catCount = (int) ($categoryCounts[$cat] ?? 0); @endphp
                @if ($catCount > 0)
                    <a
                        href="{{ route('home', array_filter(['category' => $cat, 'brand' => $filters['brand'], 'price_range' => $filters['price_range'], 'q' => $filters['q']])) }}#katalog"
                        class="{{ $filters['category'] === $cat ? 'btn-lavender' : 'btn-glass' }} min-h-9 whitespace-nowrap px-3 py-1.5 text-xs"
                    >
                        <span>{{ $cat }}</span>
                        <span class="tabular-nums rounded-md bg-black/10 px-1.5 py-0.5 text-xs">{{ $catCount }}</span>
                    </a>
                @endif
            @endforeach
        </nav>

        {{-- Section 1: Asymmetric Hero Ad Banner Stage + 2 Brand Spotlight Tiles --}}
        <section aria-label="Banner iklan toko dan brand unggulan" class="grid gap-5 lg:grid-cols-12">
            <div
                data-hero-carousel
                tabindex="0"
                aria-roledescription="carousel"
                aria-label="Banner utama simakomputer."
                class="glass-panel relative flex flex-col overflow-hidden lg:col-span-8"
            >
                <div class="relative min-h-[26rem] w-full flex-1 sm:min-h-[28rem] lg:min-h-[31rem]">
                    @forelse ($heroBanners as $index => $banner)
                        <article
                            data-carousel-slide
                            aria-hidden="{{ $index === 0 ? 'false' : 'true' }}"
                            class="hero-slide {{ $index === 0 ? 'is-active' : '' }}"
                        >
                            <img
                                src="{{ $banner->image_path }}"
                                alt="{{ $banner->title }}"
                                width="1280"
                                height="720"
                                @if ($index === 0) fetchpriority="high" @else loading="lazy" @endif
                                class="h-full w-full object-cover"
                            >
                            <div class="banner-scrim absolute inset-0"></div>

                            <div class="absolute inset-0 grid items-end gap-5 p-5 pb-20 sm:p-8 sm:pb-16 lg:grid-cols-12 lg:items-center lg:p-9 lg:pb-16">
                                <div class="space-y-3 lg:col-span-7">
                                    <span class="inline-flex w-fit items-center rounded-lg border border-white/25 bg-white/15 px-3 py-1 text-xs font-semibold text-white backdrop-blur-md">
                                        {{ $banner->brand_label }}
                                    </span>

                                    @if ($index === 0)
                                        <h1 class="text-2xl font-bold leading-tight tracking-tight text-white sm:text-3xl xl:text-4xl">
                                            {{ $banner->title }}
                                        </h1>
                                    @else
                                        <h2 class="text-2xl font-bold leading-tight tracking-tight text-white sm:text-3xl xl:text-4xl">
                                            {{ $banner->title }}
                                        </h2>
                                    @endif

                                    <p class="text-sm leading-relaxed text-white/90">
                                        {{ $banner->subtitle }}
                                    </p>

                                    <div class="pt-1">
                                        <a href="{{ $banner->cta_url }}" class="btn-lavender">
                                            {{ $banner->cta_label }}
                                        </a>
                                    </div>
                                </div>

                                @if ($banner->showcase_products->isNotEmpty())
                                    <div class="hidden gap-2.5 sm:grid sm:grid-cols-2 lg:col-span-5">
                                        @foreach ($banner->showcase_products->take(4) as $bProduct)
                                            <a
                                                href="{{ route('products.show', $bProduct->slug) }}"
                                                class="group flex items-center gap-2.5 rounded-xl border border-white/20 bg-[#17112c]/72 p-2 text-white backdrop-blur-md transition hover:border-white/55 hover:bg-[#231942]/88"
                                            >
                                                <img
                                                    src="{{ $bProduct->image_path }}"
                                                    alt="{{ $bProduct->name }}"
                                                    width="72"
                                                    height="54"
                                                    class="h-12 w-14 shrink-0 rounded-lg bg-white p-1 object-contain"
                                                >
                                                <div class="min-w-0">
                                                    <p class="truncate text-[11px] font-semibold text-[#d9ccff]">{{ $bProduct->category }}</p>
                                                    <p class="line-clamp-1 text-xs font-bold text-white group-hover:underline">{{ $bProduct->name }}</p>
                                                    <p class="tabular-nums text-[11px] font-semibold text-white/90">{{ $bProduct->formattedPrice() }}</p>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </article>
                    @empty
                        <div class="flex h-full flex-col items-start justify-center p-8 sm:p-12">
                            <h1 class="text-3xl font-bold tracking-tight text-[var(--ink-primary)] sm:text-4xl">
                                simakomputer.
                            </h1>
                            <p class="mt-2 max-w-lg text-sm text-[var(--ink-secondary)]">
                                Belum ada banner aktif. Admin dapat menambahkan banner promosi dari Dashboard Admin.
                            </p>
                        </div>
                    @endforelse
                </div>

                @if ($heroBanners->count() > 1)
                    <div class="absolute right-4 bottom-4 z-10 flex items-center gap-2 rounded-xl border border-white/20 bg-[#140f26]/78 px-3 py-2 text-white backdrop-blur-md">
                        <span data-carousel-counter class="tabular-nums text-xs font-semibold text-white/90">
                            1 / {{ $heroBanners->count() }}
                        </span>
                        <div class="flex items-center gap-1.5 px-1" role="tablist" aria-label="Pilih slide banner">
                            @foreach ($heroBanners as $index => $banner)
                                <button
                                    type="button"
                                    role="tab"
                                    data-carousel-dot
                                    aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                                    aria-label="Slide {{ $index + 1 }}: {{ $banner->brand_label }}"
                                    class="h-2.5 rounded-full transition-all {{ $index === 0 ? 'w-7 bg-white' : 'w-2.5 bg-white/45' }}"
                                ></button>
                            @endforeach
                        </div>
                        <button
                            type="button"
                            data-carousel-prev
                            aria-label="Banner sebelumnya"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-white/20 bg-white/10 text-white hover:bg-white/25"
                        >
                            <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                        </button>
                        <button
                            type="button"
                            data-carousel-next
                            aria-label="Banner berikutnya"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-white/20 bg-white/10 text-white hover:bg-white/25"
                        >
                            <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </button>
                        <button
                            type="button"
                            data-carousel-pause
                            aria-pressed="false"
                            class="rounded-lg border border-white/20 bg-white/10 px-2.5 py-1 text-xs font-semibold text-white hover:bg-white/25"
                        >
                            Jeda
                        </button>
                    </div>
                @endif
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:col-span-4 lg:grid-cols-1">
                @foreach ($spotlightBanners as $spotlight)
                    <article class="glass-card glass-card-interactive relative overflow-hidden">
                        <div class="relative aspect-[16/10] w-full lg:h-full lg:min-h-[12.5rem]">
                            <img
                                src="{{ $spotlight->image_path }}"
                                alt="{{ $spotlight->title }}"
                                width="640"
                                height="480"
                                class="h-full w-full object-cover"
                            >
                            <div class="banner-scrim-bottom absolute inset-0"></div>
                            <div class="absolute inset-0 flex flex-col justify-end p-5">
                                <span class="w-fit rounded-md border border-white/25 bg-white/15 px-2.5 py-0.5 text-xs font-semibold text-white backdrop-blur-md">
                                    {{ $spotlight->brand_label }}
                                </span>
                                <h2 class="mt-2 text-lg font-bold leading-snug text-white">
                                    {{ $spotlight->title }}
                                </h2>
                                <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-white/85">
                                    {{ $spotlight->subtitle }}
                                </p>
                                <div class="mt-3">
                                    <a href="{{ $spotlight->cta_url }}" class="inline-flex min-h-9 items-center rounded-lg bg-white px-3.5 py-1.5 text-xs font-semibold text-[#1a142d] transition hover:bg-[#ede6ff]">
                                        {{ $spotlight->cta_label }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- Banner Galeri Produk Semua Katalog (menampilkan gambar produk dari seluruh 7 kategori katalog) --}}
        <section aria-labelledby="galeri-katalog-heading" class="reveal-on-scroll space-y-4">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 id="galeri-katalog-heading" class="text-xl font-bold tracking-tight text-[var(--ink-primary)] sm:text-2xl">
                        Banner Semua Katalog Produk
                    </h2>
                    <p class="mt-1 text-sm text-[var(--ink-secondary)]">
                        Pilih langsung kategori berdasarkan foto produk nyata dari Laptop Gaming, PC Rakitan, VGA, Monitor, hingga Komponen PC.
                    </p>
                </div>
                <a href="{{ route('home') }}#katalog" class="text-sm font-semibold text-[var(--lavender-solid)] hover:underline">
                    Lihat seluruh {{ $totalActiveProducts }} produk
                </a>
            </div>

            <div class="grid gap-3.5 sm:grid-cols-2 md:grid-cols-4 xl:grid-cols-7">
                @foreach ($categoryShowcases as $showcase)
                    <a
                        href="{{ route('home', ['category' => $showcase['category']]) }}#katalog"
                        class="glass-card glass-card-interactive group flex flex-col overflow-hidden"
                    >
                        <div class="relative aspect-[4/3] overflow-hidden bg-white">
                            <img
                                src="{{ $showcase['lead_product']->image_path }}"
                                alt="{{ $showcase['category'] }}: {{ $showcase['lead_product']->name }}"
                                width="320"
                                height="240"
                                loading="lazy"
                                class="h-full w-full object-contain p-2 transition duration-300 group-hover:scale-105"
                            >
                            <span class="chip-on-photo tabular-nums absolute top-2 right-2 px-2 py-0.5 text-[11px]">
                                {{ $showcase['count'] }} unit
                            </span>
                        </div>
                        <div class="flex flex-1 flex-col justify-between p-3">
                            <h3 class="text-xs font-bold leading-snug text-[var(--ink-primary)] group-hover:text-[var(--lavender-solid)]">
                                {{ $showcase['category'] }}
                            </h3>
                            <p class="tabular-nums mt-1.5 text-[11px] font-semibold text-[var(--ink-secondary)]">
                                Mulai {{ $showcase['formatted_min_price'] }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- Section 2: Interactive Brand Partner Strip with Real MySQL Product Counts --}}
        <section id="brand" aria-labelledby="brand-heading" class="reveal-on-scroll space-y-4">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 id="brand-heading" class="text-xl font-bold tracking-tight text-[var(--ink-primary)] sm:text-2xl">
                        Merek Partner Resmi
                    </h2>
                    <p class="mt-1 text-sm text-[var(--ink-secondary)]">
                        Pilih merek laptop, monitor, kartu grafis, komponen PC, atau rakitan resmi simakomputer.
                    </p>
                </div>
                <span class="tabular-nums text-sm font-medium text-[var(--ink-muted)]">
                    {{ $totalActiveProducts }} produk siap dipilih
                </span>
            </div>

            <div class="flex flex-wrap gap-2.5">
                <a
                    href="{{ route('home', array_filter(['category' => $filters['category'], 'price_range' => $filters['price_range'], 'q' => $filters['q'], 'sort' => $filters['sort']])) }}#katalog"
                    class="{{ $filters['brand'] === '' ? 'btn-lavender' : 'btn-glass' }} text-sm"
                >
                    <span>Semua Merek</span>
                    <span class="tabular-nums rounded-md bg-black/10 px-1.5 py-0.5 text-xs">{{ $totalActiveProducts }}</span>
                </a>
                @foreach (\App\Models\Product::BRANDS as $brandName)
                    @php $count = (int) ($brandCounts[$brandName] ?? 0); @endphp
                    @if ($count > 0)
                        <a
                            href="{{ route('home', array_filter(['brand' => $brandName, 'category' => $filters['category'], 'price_range' => $filters['price_range'], 'q' => $filters['q'], 'sort' => $filters['sort']])) }}#katalog"
                            class="{{ $filters['brand'] === $brandName ? 'btn-lavender' : 'btn-glass' }} text-sm"
                        >
                            <span>{{ $brandName }}</span>
                            <span class="tabular-nums rounded-md bg-black/10 px-1.5 py-0.5 text-xs">{{ $count }}</span>
                        </a>
                    @endif
                @endforeach
            </div>
        </section>

        {{-- Section 3: Asymmetric 1+2 Editorial Featured Showcase --}}
        @if ($featuredProducts->isNotEmpty() && $filters['q'] === '' && $filters['brand'] === '' && $filters['category'] === '' && $filters['price_range'] === '')
            <section aria-labelledby="featured-heading" class="reveal-on-scroll space-y-5">
                <div>
                    <h2 id="featured-heading" class="text-xl font-bold tracking-tight text-[var(--ink-primary)] sm:text-2xl">
                        Sorotan Katalog simakomputer.
                    </h2>
                    <p class="mt-1 text-sm text-[var(--ink-secondary)]">
                        Kombinasi laptop flagship RTX 50-Series dan PC rakitan GTR ONE PLUS siap pakai.
                    </p>
                </div>

                @php
                    $leadProduct = $featuredProducts->first();
                    $sideProducts = $featuredProducts->slice(1, 2);
                @endphp

                <div class="grid gap-5 lg:grid-cols-12">
                    @if ($leadProduct)
                        <article class="glass-panel flex flex-col justify-between overflow-hidden lg:col-span-7">
                            <div class="grid h-full sm:grid-cols-12">
                                <div class="relative aspect-[4/3] bg-white sm:col-span-6 sm:aspect-auto">
                                    <img
                                        src="{{ $leadProduct->image_path }}"
                                        alt="{{ $leadProduct->name }}"
                                        width="640"
                                        height="480"
                                        class="h-full w-full object-contain p-4"
                                    >
                                    @if ($leadProduct->discountPercent())
                                        <span class="chip-promo-on-photo absolute top-3.5 left-3.5">
                                            Hemat {{ $leadProduct->discountPercent() }}%
                                        </span>
                                    @endif
                                </div>

                                <div class="flex flex-col justify-between p-6 sm:col-span-6">
                                    <div class="space-y-3">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="chip-lavender">{{ $leadProduct->brand }}</span>
                                            <span class="text-xs font-medium text-[var(--ink-muted)]">{{ $leadProduct->category }}</span>
                                        </div>

                                        <h3 class="text-lg font-bold leading-snug text-[var(--ink-primary)] sm:text-xl">
                                            <a href="{{ route('products.show', $leadProduct->slug) }}" class="hover:text-[var(--lavender-solid)]">
                                                {{ $leadProduct->name }}
                                            </a>
                                        </h3>

                                        <p class="text-sm leading-relaxed text-[var(--ink-secondary)]">
                                            {{ $leadProduct->description }}
                                        </p>

                                        <dl class="space-y-1.5 border-t border-[var(--divider)] pt-3 text-xs">
                                            <div class="flex justify-between gap-2">
                                                <dt class="text-[var(--ink-muted)]">Prosesor</dt>
                                                <dd class="text-right font-semibold text-[var(--ink-primary)]">{{ $leadProduct->processor }}</dd>
                                            </div>
                                            <div class="flex justify-between gap-2">
                                                <dt class="text-[var(--ink-muted)]">Grafis</dt>
                                                <dd class="text-right font-semibold text-[var(--ink-primary)]">{{ $leadProduct->gpu }}</dd>
                                            </div>
                                            <div class="flex justify-between gap-2">
                                                <dt class="text-[var(--ink-muted)]">Layar / Sasis</dt>
                                                <dd class="text-right font-semibold text-[var(--ink-primary)]">{{ $leadProduct->display }}</dd>
                                            </div>
                                        </dl>
                                    </div>

                                    <div class="mt-5 space-y-3 border-t border-[var(--divider)] pt-4">
                                        <div>
                                            @if ($leadProduct->formattedOriginalPrice())
                                                <span class="tabular-nums block text-xs text-[var(--ink-muted)] line-through">
                                                    {{ $leadProduct->formattedOriginalPrice() }}
                                                </span>
                                            @endif
                                            <span class="tabular-nums text-xl font-bold text-[var(--ink-primary)]">
                                                {{ $leadProduct->formattedPrice() }}
                                            </span>
                                        </div>

                                        <div class="flex flex-wrap gap-2">
                                            <form method="POST" action="{{ route('cart.add', $leadProduct) }}" data-loading-form class="flex-1">
                                                @csrf
                                                <button type="submit" data-loading-text="Menambahkan..." class="btn-lavender w-full text-sm" @disabled($leadProduct->stock < 1)>
                                                    {{ $leadProduct->stock > 0 ? 'Tambah ke Keranjang' : 'Stok Kosong' }}
                                                </button>
                                            </form>
                                            <a href="{{ route('products.show', $leadProduct->slug) }}" class="btn-glass text-sm">
                                                Spesifikasi
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endif

                    <div class="grid gap-5 sm:grid-cols-2 lg:col-span-5 lg:grid-cols-1">
                        @foreach ($sideProducts as $item)
                            <article class="glass-card glass-card-interactive flex flex-col gap-4 p-4 sm:flex-row">
                                <a href="{{ route('products.show', $item->slug) }}" class="block shrink-0 overflow-hidden rounded-xl bg-white sm:w-40">
                                    <img
                                        src="{{ $item->image_path }}"
                                        alt="{{ $item->name }}"
                                        width="320"
                                        height="240"
                                        loading="lazy"
                                        class="aspect-[4/3] h-full w-full object-contain p-2"
                                    >
                                </a>
                                <div class="flex flex-1 flex-col justify-between gap-2">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="chip-lavender">{{ $item->brand }}</span>
                                            @if ($item->discountPercent())
                                                <span class="chip-promo">-{{ $item->discountPercent() }}%</span>
                                            @endif
                                        </div>
                                        <h3 class="mt-2 text-sm font-bold leading-snug text-[var(--ink-primary)] sm:text-base">
                                            <a href="{{ route('products.show', $item->slug) }}" class="hover:text-[var(--lavender-solid)]">
                                                {{ $item->name }}
                                            </a>
                                        </h3>
                                        <p class="mt-1 text-xs text-[var(--ink-secondary)]">
                                            {{ $item->processor }} / {{ $item->gpu }}
                                        </p>
                                    </div>

                                    <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                                        <span class="tabular-nums text-base font-bold text-[var(--ink-primary)]">
                                            {{ $item->formattedPrice() }}
                                        </span>
                                        <a href="{{ route('products.show', $item->slug) }}" class="btn-glass min-h-9 px-3 py-1.5 text-xs">
                                            Lihat Unit
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- Section 4: AgresKomputer-Referenced Sidebar Filter (Kategori, Merek, Filter Cepat Harga) + Katalog --}}
        <section id="katalog" aria-labelledby="katalog-heading" class="reveal-on-scroll space-y-5">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 id="katalog-heading" class="text-xl font-bold tracking-tight text-[var(--ink-primary)] sm:text-2xl">
                        Katalog Produk simakomputer.
                    </h2>
                    <p class="mt-1 text-sm text-[var(--ink-secondary)]">
                        Menampilkan <strong class="tabular-nums text-[var(--ink-primary)]">{{ $products->count() }}</strong> dari <strong class="tabular-nums text-[var(--ink-primary)]">{{ $totalActiveProducts }}</strong> produk aktif.
                    </p>
                </div>

                @if ($filters['q'] !== '' || $filters['brand'] !== '' || $filters['category'] !== '' || $filters['price_range'] !== '' || $filters['sort'] !== 'featured')
                    <a href="{{ route('home') }}#katalog" class="btn-glass text-sm">Reset Semua Filter</a>
                @endif
            </div>

            <div class="grid gap-6 lg:grid-cols-12">
                {{-- Filter Sidebar ala agreskomputer.com/shop --}}
                <aside aria-label="Filter katalog produk" class="glass-panel h-fit space-y-5 p-5 lg:col-span-3">
                    <form method="GET" action="{{ route('home') }}#katalog" data-loading-form class="space-y-4">
                        <div>
                            <label for="catalog-search" class="mb-1.5 block text-xs font-semibold text-[var(--ink-secondary)]">
                                Cari Produk / Spesifikasi
                            </label>
                            <input
                                id="catalog-search"
                                type="search"
                                name="q"
                                value="{{ $filters['q'] }}"
                                placeholder="RTX 5060, OLED, Acer, PSU..."
                                class="field-glass text-sm"
                            >
                        </div>

                        <div>
                            <label for="catalog-category" class="mb-1.5 block text-xs font-semibold text-[var(--ink-secondary)]">
                                Kategori
                            </label>
                            <select id="catalog-category" name="category" class="field-glass text-sm">
                                <option value="">Semua Kategori</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat }}" @selected($filters['category'] === $cat)>
                                        {{ $cat }} ({{ (int) ($categoryCounts[$cat] ?? 0) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="catalog-brand" class="mb-1.5 block text-xs font-semibold text-[var(--ink-secondary)]">
                                Merek
                            </label>
                            <select id="catalog-brand" name="brand" class="field-glass text-sm">
                                <option value="">Semua Merek</option>
                                @foreach (\App\Models\Product::BRANDS as $brandName)
                                    @if (($brandCounts[$brandName] ?? 0) > 0)
                                        <option value="{{ $brandName }}" @selected($filters['brand'] === $brandName)>
                                            {{ $brandName }} ({{ (int) $brandCounts[$brandName] }})
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        @if ($filters['price_range'] !== '')
                            <input type="hidden" name="price_range" value="{{ $filters['price_range'] }}">
                        @endif

                        <div>
                            <label for="catalog-sort" class="mb-1.5 block text-xs font-semibold text-[var(--ink-secondary)]">
                                Urutkan
                            </label>
                            <select id="catalog-sort" name="sort" class="field-glass text-sm">
                                <option value="featured" @selected($filters['sort'] === 'featured')>Pilihan Toko</option>
                                <option value="latest" @selected($filters['sort'] === 'latest')>Terbaru</option>
                                <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Harga Terendah</option>
                                <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Harga Tertinggi</option>
                            </select>
                        </div>

                        <button type="submit" data-loading-text="Menyaring..." class="btn-lavender w-full text-sm">
                            Terapkan Filter
                        </button>
                    </form>

                    <div class="space-y-2 border-t border-[var(--divider)] pt-4">
                        <h3 class="text-xs font-bold text-[var(--ink-primary)]">Filter Cepat Harga</h3>
                        <div class="flex flex-col gap-1.5">
                            <a
                                href="{{ route('home', array_filter(['q' => $filters['q'], 'brand' => $filters['brand'], 'category' => $filters['category'], 'sort' => $filters['sort']])) }}#katalog"
                                class="{{ $filters['price_range'] === '' ? 'btn-lavender' : 'btn-glass' }} min-h-9 justify-start px-3 py-1.5 text-xs"
                            >
                                Semua Rentang Harga
                            </a>
                            @foreach ($priceRanges as $key => $range)
                                <a
                                    href="{{ route('home', array_filter(['price_range' => $key, 'q' => $filters['q'], 'brand' => $filters['brand'], 'category' => $filters['category'], 'sort' => $filters['sort']])) }}#katalog"
                                    class="{{ $filters['price_range'] === $key ? 'btn-lavender' : 'btn-glass' }} tabular-nums min-h-9 justify-start px-3 py-1.5 text-xs"
                                >
                                    {{ $range['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </aside>

                {{-- Product Grid --}}
                <div class="lg:col-span-9">
                    @if ($products->isEmpty())
                        <div class="glass-panel flex flex-col items-center justify-center px-6 py-16 text-center">
                            <h3 class="text-lg font-bold text-[var(--ink-primary)]">
                                Unit tidak ditemukan untuk filter saat ini
                            </h3>
                            <p class="mt-2 max-w-md text-sm text-[var(--ink-secondary)]">
                                Coba ubah rentang harga, pilih kategori lain, atau tampilkan seluruh katalog yang tersedia.
                            </p>
                            <a href="{{ route('home') }}#katalog" class="btn-lavender mt-5 text-sm">
                                Tampilkan Semua Produk
                            </a>
                        </div>
                    @else
                        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                            @foreach ($products as $product)
                                <article class="glass-card glass-card-interactive flex flex-col overflow-hidden">
                                    <div class="relative aspect-[4/3] overflow-hidden bg-white">
                                        <a href="{{ route('products.show', $product->slug) }}" class="block h-full w-full">
                                            <img
                                                src="{{ $product->image_path }}"
                                                alt="{{ $product->name }}"
                                                width="640"
                                                height="480"
                                                loading="lazy"
                                                class="h-full w-full object-contain p-3 transition duration-300 hover:scale-[1.03]"
                                            >
                                        </a>
                                        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                            <span class="chip-on-photo">{{ $product->brand }}</span>
                                            @if ($product->discountPercent())
                                                <span class="chip-promo-on-photo">-{{ $product->discountPercent() }}%</span>
                                            @endif
                                        </div>
                                        @if ($product->stock <= 5 && $product->stock > 0)
                                            <span class="chip-promo-on-photo absolute right-3 bottom-3">
                                                Sisa {{ $product->stock }} unit
                                            </span>
                                        @elseif ($product->stock === 0)
                                            <span class="absolute right-3 bottom-3 rounded-md bg-[#1a142d]/88 px-2.5 py-1 text-xs font-semibold text-white">
                                                Habis
                                            </span>
                                        @endif
                                    </div>

                                    <div class="flex flex-1 flex-col justify-between p-4 sm:p-5">
                                        <div>
                                            <p class="text-xs font-semibold text-[var(--lavender-soft-text)]">
                                                {{ $product->category }}
                                            </p>
                                            <h3 class="mt-1 line-clamp-2 text-sm font-bold leading-snug text-[var(--ink-primary)] sm:text-base">
                                                <a href="{{ route('products.show', $product->slug) }}" class="hover:text-[var(--lavender-solid)]">
                                                    {{ $product->name }}
                                                </a>
                                            </h3>

                                            <ul class="mt-2.5 space-y-1 text-xs text-[var(--ink-secondary)]">
                                                <li class="truncate"><strong class="text-[var(--ink-primary)]">Utama:</strong> {{ $product->processor }}</li>
                                                <li class="truncate"><strong class="text-[var(--ink-primary)]">Grafis:</strong> {{ $product->gpu }}</li>
                                                <li class="truncate"><strong class="text-[var(--ink-primary)]">Detail:</strong> {{ $product->display }}</li>
                                            </ul>
                                        </div>

                                        <div class="mt-4 space-y-3 border-t border-[var(--divider)] pt-3.5">
                                            <div class="flex items-baseline justify-between gap-2">
                                                <div>
                                                    @if ($product->formattedOriginalPrice())
                                                        <span class="tabular-nums block text-xs text-[var(--ink-muted)] line-through">
                                                            {{ $product->formattedOriginalPrice() }}
                                                        </span>
                                                    @endif
                                                    <span class="tabular-nums text-base font-bold text-[var(--ink-primary)] sm:text-lg">
                                                        {{ $product->formattedPrice() }}
                                                    </span>
                                                </div>
                                                <span class="tabular-nums text-xs font-medium text-[var(--ink-muted)]">
                                                    Stok: {{ $product->stock }}
                                                </span>
                                            </div>

                                            <div class="flex gap-2">
                                                <form method="POST" action="{{ route('cart.add', $product) }}" data-loading-form class="flex-1">
                                                    @csrf
                                                    <button type="submit" data-loading-text="Menyimpan..." class="btn-lavender w-full px-3 text-xs" @disabled($product->stock < 1)>
                                                        {{ $product->stock > 0 ? '+ Tambah' : 'Habis' }}
                                                    </button>
                                                </form>
                                                <button
                                                    type="button"
                                                    data-quickview-trigger
                                                    data-name="{{ $product->name }}"
                                                    data-brand="{{ $product->brand }}"
                                                    data-category="{{ $product->category }}"
                                                    data-generation="{{ $product->generation }}"
                                                    data-price="{{ $product->formattedPrice() }}"
                                                    data-stock="{{ $product->stock }}"
                                                    data-processor="{{ $product->processor }}"
                                                    data-gpu="{{ $product->gpu }}"
                                                    data-ram="{{ $product->ram }}"
                                                    data-storage="{{ $product->storage }}"
                                                    data-display="{{ $product->display }}"
                                                    data-description="{{ $product->description }}"
                                                    data-image="{{ $product->image_path }}"
                                                    data-detail-url="{{ route('products.show', $product->slug) }}"
                                                    data-cart-url="{{ route('cart.add', $product) }}"
                                                    class="btn-glass px-3 text-xs"
                                                >
                                                    Cepat
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </section>

        {{-- Section 5: Mid-Page Dual Promo & Brand Ad Banners --}}
        @if ($promoBanners->isNotEmpty())
            <section id="promo" aria-labelledby="promo-heading" class="reveal-on-scroll space-y-5">
                <div>
                    <h2 id="promo-heading" class="text-xl font-bold tracking-tight text-[var(--ink-primary)] sm:text-2xl">
                        Banner Iklan Toko & Partner Resmi
                    </h2>
                    <p class="mt-1 text-sm text-[var(--ink-secondary)]">
                        Promo pilihan untuk upgrade laptop, monitor OLED, kartu grafis, dan komponen PC bergaransi resmi.
                    </p>
                </div>

                <div class="grid gap-5 lg:grid-cols-2">
                    @foreach ($promoBanners as $promo)
                        <article class="glass-panel relative overflow-hidden">
                            <div class="relative min-h-[20rem] w-full sm:min-h-[21rem]">
                                <img
                                    src="{{ $promo->image_path }}"
                                    alt="{{ $promo->title }}"
                                    width="960"
                                    height="480"
                                    loading="lazy"
                                    class="absolute inset-0 h-full w-full object-cover"
                                >
                                <div class="banner-scrim absolute inset-0"></div>
                                <div class="relative z-10 flex h-full flex-col justify-between gap-4 p-6 sm:p-7">
                                    <div class="space-y-2">
                                        <span class="w-fit rounded-md border border-white/25 bg-white/15 px-2.5 py-0.5 text-xs font-semibold text-white backdrop-blur-md">
                                            {{ $promo->brand_label }}
                                        </span>
                                        <h3 class="max-w-lg text-lg font-bold leading-snug text-white sm:text-xl">
                                            {{ $promo->title }}
                                        </h3>
                                        <p class="max-w-lg text-xs leading-relaxed text-white/90 sm:text-sm">
                                            {{ $promo->subtitle }}
                                        </p>
                                    </div>

                                    @if ($promo->showcase_products->isNotEmpty())
                                        <div class="grid gap-2 sm:grid-cols-3">
                                            @foreach ($promo->showcase_products->take(3) as $pItem)
                                                <a
                                                    href="{{ route('products.show', $pItem->slug) }}"
                                                    class="flex items-center gap-2 rounded-xl border border-white/20 bg-[#17112c]/74 p-2 text-white backdrop-blur-md transition hover:border-white/55"
                                                >
                                                    <img
                                                        src="{{ $pItem->image_path }}"
                                                        alt="{{ $pItem->name }}"
                                                        width="56"
                                                        height="42"
                                                        loading="lazy"
                                                        class="h-10 w-12 shrink-0 rounded-lg bg-white p-0.5 object-contain"
                                                    >
                                                    <div class="min-w-0">
                                                        <p class="truncate text-[11px] font-bold text-white">{{ $pItem->brand }}</p>
                                                        <p class="tabular-nums truncate text-[11px] text-[#e0d6ff]">{{ $pItem->formattedPrice() }}</p>
                                                    </div>
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif

                                    <div>
                                        <a href="{{ $promo->cta_url }}" class="btn-lavender text-sm">
                                            {{ $promo->cta_label }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    {{-- Accessible Quick-View Spec Modal (Escape & backdrop closable) --}}
    <div
        data-quickview-modal
        role="dialog"
        aria-modal="true"
        aria-labelledby="quickview-title"
        class="modal-backdrop fixed inset-0 z-50 hidden flex items-center justify-center p-4"
    >
        <div class="glass-modal relative max-h-[90vh] w-full max-w-2xl overflow-y-auto p-6">
            <div class="flex items-start justify-between gap-4 border-b border-[var(--divider)] pb-4">
                <div>
                    <p data-qv-brand class="text-xs font-semibold text-[var(--lavender-soft-text)]"></p>
                    <h2 id="quickview-title" data-qv-title class="mt-1 text-xl font-bold text-[var(--ink-primary)]"></h2>
                    <p data-qv-generation class="mt-0.5 text-xs text-[var(--ink-muted)]"></p>
                </div>
                <button
                    type="button"
                    data-quickview-close
                    aria-label="Tutup pratinjau cepat"
                    class="btn-glass min-h-10 px-3 text-sm"
                >
                    Tutup
                </button>
            </div>

            <div class="mt-5 grid gap-5 sm:grid-cols-12">
                <div class="overflow-hidden rounded-xl bg-white sm:col-span-5">
                    <img data-qv-image src="" alt="" width="480" height="360" class="aspect-[4/3] h-full w-full object-contain p-3">
                </div>
                <div class="space-y-3 sm:col-span-7">
                    <div class="flex items-baseline justify-between gap-2">
                        <span data-qv-price class="tabular-nums text-xl font-bold text-[var(--ink-primary)]"></span>
                        <span data-qv-stock class="text-xs font-semibold text-[var(--ink-secondary)]"></span>
                    </div>
                    <p data-qv-description class="text-sm leading-relaxed text-[var(--ink-secondary)]"></p>
                    <dl class="space-y-1.5 rounded-xl bg-[var(--glass-bg-subtle)] p-3.5 text-xs">
                        <div class="flex justify-between gap-3"><dt class="text-[var(--ink-muted)]">Prosesor / Inti</dt><dd data-qv-cpu class="text-right font-semibold text-[var(--ink-primary)]"></dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-[var(--ink-muted)]">Grafis / Fitur</dt><dd data-qv-gpu class="text-right font-semibold text-[var(--ink-primary)]"></dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-[var(--ink-muted)]">Memori / Daya</dt><dd data-qv-ram class="text-right font-semibold text-[var(--ink-primary)]"></dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-[var(--ink-muted)]">Penyimpanan / Port</dt><dd data-qv-storage class="text-right font-semibold text-[var(--ink-primary)]"></dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-[var(--ink-muted)]">Layar / Sasis</dt><dd data-qv-display class="text-right font-semibold text-[var(--ink-primary)]"></dd></div>
                    </dl>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-end gap-3 border-t border-[var(--divider)] pt-4">
                <a data-qv-detail-link href="#" class="btn-glass text-sm">Buka Halaman Lengkap</a>
                <form data-qv-cart-form method="POST" action="#" data-loading-form>
                    @csrf
                    <button type="submit" data-qv-cart-submit data-loading-text="Menyimpan..." class="btn-lavender text-sm">
                        Tambah ke Keranjang
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
