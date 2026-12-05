@extends('layouts.app')

@section('title', 'Kelola Banner Iklan | Admin simakomputer.')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[var(--ink-primary)] sm:text-3xl">Banner Iklan & Promo</h1>
                <p class="mt-1 text-sm text-[var(--ink-secondary)]">Atur iklan toko simakomputer. dan partner laptop (ASUS ROG, Acer, Lenovo, Apple).</p>
            </div>
            @include('admin.partials.nav')
        </div>

        <div class="flex justify-end">
            <a href="{{ route('admin.banners.create') }}" class="btn-lavender text-sm">Tambah Banner Baru</a>
        </div>

        <section class="grid gap-5 md:grid-cols-2">
            @forelse ($banners as $banner)
                <article class="glass-card overflow-hidden">
                    <div class="relative aspect-[16/9] bg-[var(--lavender-soft)]">
                        <img src="{{ $banner->image_path }}" alt="{{ $banner->title }}" width="640" height="360" class="h-full w-full object-cover">
                        <div class="banner-scrim-bottom absolute inset-0"></div>
                        <div class="absolute inset-x-0 bottom-0 p-4 text-white">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-md bg-white/20 px-2 py-0.5 text-xs font-semibold backdrop-blur-md">{{ $banner->brand_label }}</span>
                                <span class="rounded-md bg-black/40 px-2 py-0.5 text-xs">{{ $placements[$banner->placement] ?? $banner->placement }}</span>
                            </div>
                            <h2 class="mt-2 text-base font-bold">{{ $banner->title }}</h2>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 p-4">
                        <div class="space-y-0.5 text-xs text-[var(--ink-secondary)]">
                            <p>CTA: <strong class="text-[var(--ink-primary)]">{{ $banner->cta_label }}</strong> ({{ $banner->cta_url }})</p>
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
