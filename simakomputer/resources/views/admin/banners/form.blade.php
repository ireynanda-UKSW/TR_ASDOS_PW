@extends('layouts.app')

@section('title', ($banner->exists ? 'Edit Banner' : 'Tambah Banner') . ' | Admin simakomputer.')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-bold tracking-tight text-[var(--ink-primary)]">
                {{ $banner->exists ? 'Edit Banner Iklan' : 'Tambah Banner Iklan Baru' }}
            </h1>
            <a href="{{ route('admin.banners.index') }}" class="btn-glass text-sm">Kembali ke Banner</a>
        </div>

        <form
            method="POST"
            action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}"
            enctype="multipart/form-data"
            data-loading-form
            class="glass-panel space-y-4 p-6 sm:p-8"
        >
            @csrf
            @if ($banner->exists)
                @method('PUT')
            @endif

            <div>
                <label for="title" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Judul Banner</label>
                <input id="title" type="text" name="title" value="{{ old('title', $banner->title) }}" required class="field-glass">
            </div>

            <div>
                <label for="subtitle" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Deskripsi Singkat</label>
                <textarea id="subtitle" name="subtitle" rows="3" required class="field-glass">{{ old('subtitle', $banner->subtitle) }}</textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="brand_label" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Label Brand / Kampanye</label>
                    <input id="brand_label" type="text" name="brand_label" value="{{ old('brand_label', $banner->brand_label) }}" placeholder="Contoh: ASUS ROG Partner" required class="field-glass">
                </div>

                <div>
                    <label for="placement" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Posisi Tampil</label>
                    <select id="placement" name="placement" required class="field-glass">
                        @foreach ($placements as $key => $label)
                            <option value="{{ $key }}" @selected(old('placement', $banner->placement) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="cta_label" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Teks Tombol CTA</label>
                    <input id="cta_label" type="text" name="cta_label" value="{{ old('cta_label', $banner->cta_label) }}" placeholder="Contoh: Lihat Seri Acer" required class="field-glass">
                </div>

                <div>
                    <label for="cta_url" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Tautan Tujuan</label>
                    <input id="cta_url" type="text" name="cta_url" value="{{ old('cta_url', $banner->cta_url ?: '/#katalog') }}" required class="field-glass">
                </div>

                <div>
                    <label for="sort_order" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Urutan</label>
                    <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $banner->sort_order ?? 1) }}" required class="field-glass tabular-nums">
                </div>

                <div>
                    <label for="image_path" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Visual Preset</label>
                    <select id="image_path" name="image_path" required class="field-glass">
                        @foreach ($presetImages as $path => $label)
                            <option value="{{ $path }}" @selected(old('image_path', $banner->image_path ?: '/images/banner-simakomputer.jpg') === $path)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="image_file" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Atau Unggah Visual Banner (Opsional)</label>
                <input id="image_file" type="file" name="image_file" accept="image/*" class="field-glass text-sm">
            </div>

            <label for="is_active" class="inline-flex items-center gap-2 pt-2 text-sm font-medium text-[var(--ink-primary)]">
                <input id="is_active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $banner->exists ? $banner->is_active : true))>
                <span>Banner Aktif di Halaman Utama</span>
            </label>

            <div class="flex justify-end gap-3 border-t border-[var(--divider)] pt-4">
                <a href="{{ route('admin.banners.index') }}" class="btn-glass text-sm">Batal</a>
                <button type="submit" data-loading-text="Menyimpan..." class="btn-lavender text-sm">Simpan Banner</button>
            </div>
        </form>
    </div>
@endsection
