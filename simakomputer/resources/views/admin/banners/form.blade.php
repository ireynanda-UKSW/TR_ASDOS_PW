@extends('admin.layouts.admin')

@section('title', ($banner->exists ? 'Edit Banner' : 'Tambah Banner') . ' | Admin simakomputer.')

@section('content')
    <div class="max-w-3xl space-y-6">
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
                <label for="image_file" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Atau Unggah Visual Gambar / Poster (Opsional)</label>
                <input id="image_file" type="file" name="image_file" accept="image/*" class="field-glass text-sm">
            </div>

            <div class="space-y-4 rounded-2xl border border-[var(--divider)] bg-[var(--glass-bg-subtle)] p-4">
                <p class="text-sm font-bold text-[var(--ink-primary)]">Video Banner (Opsional, khusus Banner Video Atas / MP4 / Link)</p>

                <div>
                    <label for="video_file" class="mb-1.5 block text-xs font-semibold text-[var(--ink-primary)]">Import File Video MP4 / WebM (Maks 50MB)</label>
                    <div class="flex flex-wrap items-center gap-2.5 rounded-xl border border-[var(--input-border)] bg-[var(--input-bg)] p-2">
                        <input
                            id="video_file"
                            type="file"
                            name="video_file"
                            accept="video/mp4,video/webm"
                            data-video-file-input
                            class="sr-only"
                        >
                        <label for="video_file" class="btn-glass min-h-10 px-3.5 py-2 text-xs">
                            <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="17 8 12 3 7 8" />
                                <line x1="12" y1="3" x2="12" y2="15" />
                            </svg>
                            <span>Upload File MP4</span>
                        </label>
                        <span data-video-file-name class="min-w-0 flex-1 truncate px-1 text-xs text-[var(--ink-muted)]">
                            Belum ada file dipilih
                        </span>
                    </div>
                    @error('video_file')<p class="mt-1 text-xs text-[var(--danger-text)]">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="video_url" class="mb-1.5 block text-xs font-semibold text-[var(--ink-primary)]">Atau Link Video (URL MP4 langsung / path /videos/... / Link YouTube)</label>
                    <input id="video_url" type="text" name="video_url" value="{{ old('video_url', $banner->video_url) }}" placeholder="Contoh: /videos/banner-proart-rtx-spark.mp4 atau https://www.youtube.com/watch?v=..." class="field-glass text-sm">
                </div>

                @if ($banner->hasVideo())
                    <label for="clear_video" class="inline-flex items-center gap-2 text-xs font-medium text-[var(--danger-text)]">
                        <input id="clear_video" type="checkbox" name="clear_video" value="1">
                        <span>Hapus video saat ini (kembali ke gambar saja)</span>
                    </label>
                @endif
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
