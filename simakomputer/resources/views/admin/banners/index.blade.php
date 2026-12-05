@extends('admin.layouts.admin')

@section('title', 'Kelola Banner Iklan | Admin simakomputer.')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[var(--ink-primary)] sm:text-3xl">Banner Iklan & Promo</h1>
                <p class="mt-1 text-sm text-[var(--ink-secondary)]">Kelola banner video iklan ProArt paling atas (import MP4 atau link video) serta banner promo etalase.</p>
            </div>
            <a href="{{ route('admin.banners.create') }}" class="btn-lavender text-sm">Tambah Banner Baru</a>
        </div>

        {{-- Dedicated Quick Editor for Top Video Ad Banner (Import MP4 / Link) --}}
        <section aria-labelledby="top-ad-video-heading" class="glass-panel p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[var(--divider)] pb-4">
                <div>
                    <span class="chip-lavender">Banner Video Utama (Paling Atas)</span>
                    <h2 id="top-ad-video-heading" class="mt-1.5 text-lg font-bold text-[var(--ink-primary)]">
                        Ganti Banner Video Iklan ProArt (Import MP4 / Link)
                    </h2>
                    <p class="mt-0.5 text-xs text-[var(--ink-secondary)]">
                        Unggah file MP4/WebM langsung dari komputer Anda atau tempel tautan video MP4 / YouTube. Saat diklik pelanggan, banner langsung mengarah ke tautan produk tujuan.
                    </p>
                </div>
                <a href="{{ route('home') }}" class="btn-glass text-xs">
                    Lihat di Etalase
                </a>
            </div>

            <div class="mt-5 grid gap-6 xl:grid-cols-12">
                <div class="space-y-2.5 xl:col-span-5">
                    <p class="text-xs font-semibold text-[var(--ink-secondary)]">Pratinjau Video Aktif Saat Ini</p>
                    <div data-video-preview-container class="relative aspect-video overflow-hidden rounded-2xl border border-[var(--glass-outline)] bg-[#120d22]">
                        @if ($topAdBanner && $topAdBanner->youtubeEmbedUrl())
                            <iframe
                                src="{{ $topAdBanner->youtubeEmbedUrl() }}"
                                title="Pratinjau Video Banner Atas"
                                width="640"
                                height="360"
                                class="pointer-events-none block h-full w-full border-0"
                            ></iframe>
                        @elseif ($topAdBanner && $topAdBanner->isDirectVideo())
                            <video
                                autoplay
                                muted
                                loop
                                playsinline
                                width="640"
                                height="360"
                                poster="{{ $topAdBanner->image_path }}"
                                class="block h-full w-full object-cover"
                            >
                                <source src="{{ $topAdBanner->video_url }}" type="video/mp4">
                            </video>
                        @elseif ($topAdBanner)
                            <img src="{{ $topAdBanner->image_path }}" alt="{{ $topAdBanner->title }}" width="640" height="360" class="h-full w-full object-contain bg-white p-4">
                        @else
                            <div class="flex h-full items-center justify-center p-4 text-center text-xs text-white/75">
                                Belum ada banner video aktif.
                            </div>
                        @endif
                    </div>
                    @if ($topAdBanner)
                        <p class="truncate text-xs text-[var(--ink-muted)]">
                            Sumber aktif: <strong class="text-[var(--ink-primary)]">{{ $topAdBanner->video_url ?: $topAdBanner->image_path }}</strong>
                        </p>
                    @endif
                </div>

                <form
                    method="POST"
                    action="{{ route('admin.banners.top-ad') }}"
                    enctype="multipart/form-data"
                    data-loading-form
                    class="space-y-4 xl:col-span-7"
                >
                    @csrf

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="top-ad-title" class="mb-1.5 block text-xs font-semibold text-[var(--ink-primary)]">Judul Banner</label>
                            <input
                                id="top-ad-title"
                                type="text"
                                name="title"
                                value="{{ old('title', $topAdBanner?->title ?? 'ASUS ProArt P16 (H7607)') }}"
                                required
                                class="field-glass text-sm"
                            >
                            @error('title')<p class="mt-1 text-xs text-[var(--danger-text)]">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="top-ad-subtitle" class="mb-1.5 block text-xs font-semibold text-[var(--ink-primary)]">Subjudul / Seri Chip</label>
                            <input
                                id="top-ad-subtitle"
                                type="text"
                                name="subtitle"
                                value="{{ old('subtitle', $topAdBanner?->subtitle ?? 'NVIDIA RTX Spark N1X 128GB') }}"
                                required
                                class="field-glass text-sm"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="top-ad-video-file" class="mb-1.5 block text-xs font-semibold text-[var(--ink-primary)]">
                            Opsi 1: Import File Video MP4 / WebM (Maks 50MB)
                        </label>
                        <div class="flex flex-wrap items-center gap-2.5 rounded-xl border border-[var(--input-border)] bg-[var(--input-bg)] p-2">
                            <input
                                id="top-ad-video-file"
                                type="file"
                                name="video_file"
                                accept="video/mp4,video/webm"
                                data-video-file-input
                                class="sr-only"
                            >
                            <label for="top-ad-video-file" class="btn-glass min-h-10 px-3.5 py-2 text-xs">
                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                    <path d="M14 2v6h6" />
                                </svg>
                                <span>Pilih File MP4</span>
                            </label>
                            <span data-video-file-name class="min-w-0 flex-1 truncate px-1 text-xs text-[var(--ink-muted)]">
                                Belum ada file dipilih
                            </span>
                            <button
                                type="submit"
                                data-upload-video-btn
                                data-loading-text="Mengunggah video..."
                                class="btn-lavender min-h-10 px-4 py-2 text-xs"
                            >
                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                    <polyline points="17 8 12 3 7 8" />
                                    <line x1="12" y1="3" x2="12" y2="15" />
                                </svg>
                                <span>Upload Video</span>
                            </button>
                        </div>
                        @error('video_file')<p class="mt-1 text-xs text-[var(--danger-text)]">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="top-ad-video-url" class="mb-1.5 block text-xs font-semibold text-[var(--ink-primary)]">
                            Opsi 2: Link Video (URL MP4 langsung, path lokal /videos/..., atau link YouTube)
                        </label>
                        <input
                            id="top-ad-video-url"
                            type="text"
                            name="video_url"
                            value="{{ old('video_url', $topAdBanner?->video_url ?? '/videos/banner-proart-rtx-spark.mp4') }}"
                            placeholder="Contoh: /videos/banner-proart-rtx-spark.mp4 atau https://www.youtube.com/watch?v=..."
                            class="field-glass text-sm"
                        >
                        @error('video_url')<p class="mt-1 text-xs text-[var(--danger-text)]">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="top-ad-cta-url" class="mb-1.5 block text-xs font-semibold text-[var(--ink-primary)]">
                            Tautan Produk Tujuan Saat Banner Diklik
                        </label>
                        <input
                            id="top-ad-cta-url"
                            type="text"
                            name="cta_url"
                            list="product-url-options"
                            value="{{ old('cta_url', $topAdBanner?->cta_url ?? '/produk/asus-proart-p16-h7607-rtx-spark-128gb') }}"
                            required
                            class="field-glass text-sm"
                        >
                        <datalist id="product-url-options">
                            @foreach ($products as $prod)
                                <option value="/produk/{{ $prod->slug }}">{{ $prod->name }}</option>
                            @endforeach
                        </datalist>
                        @error('cta_url')<p class="mt-1 text-xs text-[var(--danger-text)]">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
                        <label for="top-ad-active" class="inline-flex items-center gap-2 text-sm font-medium text-[var(--ink-primary)]">
                            <input id="top-ad-active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $topAdBanner ? $topAdBanner->is_active : true))>
                            <span>Aktifkan di Bagian Paling Atas Etalase</span>
                        </label>

                        <button type="submit" data-loading-text="Menyimpan video..." class="btn-lavender text-sm">
                            Simpan Banner Video
                        </button>
                    </div>
                </form>
            </div>
        </section>

        {{-- All Banners List --}}
        <section aria-label="Daftar seluruh banner" class="grid gap-5 md:grid-cols-2">
            @forelse ($banners as $banner)
                <article class="glass-card overflow-hidden">
                    <div class="relative aspect-[16/9] bg-[var(--lavender-soft)]">
                        @if ($banner->isDirectVideo())
                            <video
                                muted
                                loop
                                playsinline
                                width="640"
                                height="360"
                                poster="{{ $banner->image_path }}"
                                class="h-full w-full object-cover"
                            >
                                <source src="{{ $banner->video_url }}" type="video/mp4">
                            </video>
                        @else
                            <img src="{{ $banner->image_path }}" alt="{{ $banner->title }}" width="640" height="360" class="h-full w-full object-cover">
                        @endif
                        <div class="banner-scrim-bottom absolute inset-0"></div>
                        <div class="absolute inset-x-0 bottom-0 p-4 text-white">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-md bg-white/20 px-2 py-0.5 text-xs font-semibold backdrop-blur-md">{{ $banner->brand_label }}</span>
                                <span class="rounded-md bg-black/40 px-2 py-0.5 text-xs">{{ $placements[$banner->placement] ?? $banner->placement }}</span>
                                @if ($banner->hasVideo())
                                    <span class="rounded-md bg-[#5b35f5] px-2 py-0.5 text-xs font-semibold">Video</span>
                                @endif
                            </div>
                            <h2 class="mt-2 text-base font-bold">{{ $banner->title }}</h2>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 p-4">
                        <div class="min-w-0 space-y-0.5 text-xs text-[var(--ink-secondary)]">
                            <p class="truncate">CTA: <strong class="text-[var(--ink-primary)]">{{ $banner->cta_label }}</strong> ({{ $banner->cta_url }})</p>
                            <p>Urutan: <strong class="tabular-nums text-[var(--ink-primary)]">{{ $banner->sort_order }}</strong> / Status: <strong>{{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}</strong></p>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.banners.edit', $banner) }}" class="btn-glass min-h-9 px-3 py-1 text-xs">Edit</a>
                            <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}" onsubmit="return confirm('Hapus banner ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger-soft min-h-9 px-3 py-1 text-xs">Hapus</button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="glass-panel col-span-full py-12 text-center">
                    <p class="text-sm text-[var(--ink-secondary)]">Belum ada banner iklan.</p>
                </div>
            @endforelse
        </section>
    </div>
@endsection
