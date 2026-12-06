@extends('admin.layouts.admin')

@section('title', ($product->exists ? 'Edit Produk' : 'Tambah Produk') . ' | Admin simakomputer.')

@section('content')
    <div class="max-w-4xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[var(--ink-primary)]">
                    {{ $product->exists ? 'Edit Produk' : 'Tambah Produk Baru' }}
                </h1>
                <p class="mt-1 text-sm text-[var(--ink-secondary)]">
                    Lengkapi spesifikasi perangkat keras agar tampil akurat di katalog simakomputer.
                </p>
            </div>
            <a href="{{ route('admin.products.index') }}" class="btn-glass text-sm">Kembali ke Daftar Produk</a>
        </div>

        <form
            method="POST"
            action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
            enctype="multipart/form-data"
            data-loading-form
            class="glass-panel space-y-5 p-6 sm:p-8"
        >
            @csrf
            @if ($product->exists)
                @method('PUT')
            @endif

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="name" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Nama Produk</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required class="field-glass">
                    @error('name')<p class="mt-1 text-xs text-[var(--danger-text)]">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="brand" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Merek</label>
                    <select id="brand" name="brand" required class="field-glass">
                        @foreach ($brands as $b)
                            <option value="{{ $b }}" @selected(old('brand', $product->brand) === $b)>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="category" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Kategori</label>
                    <select id="category" name="category" required class="field-glass">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}" @selected(old('category', $product->category) === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="generation" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Label Generasi</label>
                    <input id="generation" type="text" name="generation" value="{{ old('generation', $product->generation) }}" placeholder="Contoh: Intel Core Ultra 200HX + RTX 50-Series" required class="field-glass">
                </div>

                <div>
                    <label for="processor" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Prosesor</label>
                    <input id="processor" type="text" name="processor" value="{{ old('processor', $product->processor) }}" required class="field-glass">
                </div>

                <div>
                    <label for="gpu" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Kartu Grafis (GPU)</label>
                    <input id="gpu" type="text" name="gpu" value="{{ old('gpu', $product->gpu) }}" required class="field-glass">
                </div>

                <div>
                    <label for="ram" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">RAM</label>
                    <input id="ram" type="text" name="ram" value="{{ old('ram', $product->ram) }}" required class="field-glass">
                </div>

                <div>
                    <label for="storage" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Penyimpanan (SSD)</label>
                    <input id="storage" type="text" name="storage" value="{{ old('storage', $product->storage) }}" required class="field-glass">
                </div>

                <div>
                    <label for="display" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Layar / Sasis</label>
                    <input id="display" type="text" name="display" value="{{ old('display', $product->display) }}" required class="field-glass">
                </div>

                <div>
                    <label for="price" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Harga Jual (IDR)</label>
                    <input id="price" type="number" name="price" min="1000" value="{{ old('price', $product->price) }}" required class="field-glass tabular-nums">
                    @error('price')<p class="mt-1 text-xs text-[var(--danger-text)]">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="original_price" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Harga Coret / Promo (Opsional)</label>
                    <input id="original_price" type="number" name="original_price" min="1000" value="{{ old('original_price', $product->original_price) }}" class="field-glass tabular-nums">
                    @error('original_price')<p class="mt-1 text-xs text-[var(--danger-text)]">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="stock" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Stok Tersedia</label>
                    <input id="stock" type="number" name="stock" min="0" value="{{ old('stock', $product->stock) }}" required class="field-glass tabular-nums">
                </div>

                <div>
                    <label for="image_path" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Foto Studio Preset</label>
                    <select id="image_path" name="image_path" required class="field-glass">
                        @foreach ($presetImages as $path => $label)
                            <option value="{{ $path }}" @selected(old('image_path', $product->image_path ?: '/images/product-rog-scar.jpg') === $path)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="image_file" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Atau Unggah Foto Sendiri (Opsional, maks 4MB)</label>
                    <input id="image_file" type="file" name="image_file" accept="image/*" class="field-glass text-sm">
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Deskripsi Produk</label>
                    <textarea id="description" name="description" rows="4" required class="field-glass">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>

            <div class="flex flex-wrap gap-6 border-t border-[var(--divider)] pt-4 text-sm">
                <label for="is_featured" class="inline-flex items-center gap-2 font-medium text-[var(--ink-primary)]">
                    <input id="is_featured" type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))>
                    <span>Tampilkan di Sorotan Mingguan</span>
                </label>

                <label for="is_active" class="inline-flex items-center gap-2 font-medium text-[var(--ink-primary)]">
                    <input id="is_active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->exists ? $product->is_active : true))>
                    <span>Aktif di Etalase</span>
                </label>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('admin.products.index') }}" class="btn-glass text-sm">Batal</a>
                <button type="submit" data-loading-text="Menyimpan..." class="btn-lavender text-sm">
                    {{ $product->exists ? 'Simpan Perubahan' : 'Simpan Produk' }}
                </button>
            </div>
        </form>
    </div>
@endsection
