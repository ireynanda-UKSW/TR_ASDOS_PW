<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Controller pengelolaan banner iklan etalase serta editor khusus banner video ProArt (import MP4 / link).
 */
class BannerController extends Controller
{
    /**
     * Menampilkan halaman kelola banner: editor cepat Banner Video Iklan Atas (ProArt)
     * beserta daftar seluruh banner promosi (Hero, Spotlight, Promo Strip).
     */
    public function index(): View
    {
        $banners = Banner::query()
            ->orderBy('placement')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $topAdBanner = $banners->firstWhere('placement', Banner::PLACEMENT_TOP_AD);

        $products = Product::query()
            ->active()
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        return view('admin.banners.index', [
            'banners' => $banners,
            'topAdBanner' => $topAdBanner,
            'products' => $products,
            'placements' => Banner::PLACEMENTS,
        ]);
    }

    /**
     * Memperbarui banner video iklan paling atas (placement: top_ad) melalui unggah file MP4/WebM
     * (maks 50MB) atau tautan MP4/YouTube, lengkap dengan tautan produk tujuan saat diklik pelanggan.
     */
    public function updateTopAd(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['required', 'string', 'max:320'],
            'cta_url' => ['required', 'string', 'max:255'],
            'video_url' => ['nullable', 'string', 'max:500'],
            'video_file' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm', 'max:51200'],
        ], [
            'title.required' => 'Judul banner video wajib diisi.',
            'cta_url.required' => 'Tautan produk tujuan wajib diisi.',
            'video_file.mimetypes' => 'File video harus berformat MP4 atau WebM.',
            'video_file.max' => 'Ukuran file video maksimal 50MB.',
        ]);

        $topAd = Banner::query()->firstOrNew(
            ['placement' => Banner::PLACEMENT_TOP_AD],
            [
                'brand_label' => 'ASUS ProArt',
                'cta_label' => 'Cek Spesifikasi',
                'image_path' => '/images/catalog/asus-proart-p16-rtx-spark.png',
                'sort_order' => 1,
            ]
        );

        $videoUrl = $this->resolveVideoUrl($request, $validated['video_url'] ?? $topAd->video_url);

        $topAd->fill([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'],
            'cta_url' => $validated['cta_url'],
            'video_url' => $videoUrl,
            'is_active' => $request->boolean('is_active'),
        ]);
        $topAd->save();

        return redirect()
            ->route('admin.banners.index')
            ->with('status', 'Banner video iklan atas berhasil diperbarui dan langsung aktif di etalase.');
    }

    /**
     * Menampilkan formulir tambah banner iklan baru.
     */
    public function create(): View
    {
        return view('admin.banners.form', [
            'banner' => new Banner([
                'placement' => Banner::PLACEMENT_HERO,
                'sort_order' => 1,
                'is_active' => true,
            ]),
            'placements' => Banner::PLACEMENTS,
            'presetImages' => $this->presetImages(),
        ]);
    }

    /**
     * Memvalidasi dan menyimpan banner iklan baru (termasuk unggah gambar/video jika diisi).
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateBanner($request);
        $data['image_path'] = $this->resolveImagePath($request, $data['image_path']);
        $data['video_url'] = $this->resolveVideoUrl($request, $data['video_url'] ?? null);

        Banner::create($data);

        return redirect()
            ->route('admin.banners.index')
            ->with('status', "Banner \"{$data['title']}\" berhasil ditambahkan.");
    }

    /**
     * Menampilkan formulir edit untuk satu banner iklan yang sudah ada.
     */
    public function edit(Banner $banner): View
    {
        return view('admin.banners.form', [
            'banner' => $banner,
            'placements' => Banner::PLACEMENTS,
            'presetImages' => $this->presetImages(),
        ]);
    }

    /**
     * Memperbarui data, gambar, atau sumber video dari banner iklan yang dipilih.
     */
    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $data = $this->validateBanner($request);
        $data['image_path'] = $this->resolveImagePath($request, $data['image_path']);
        $data['video_url'] = $this->resolveVideoUrl($request, $data['video_url'] ?? null);

        $banner->update($data);

        return redirect()
            ->route('admin.banners.index')
            ->with('status', "Banner \"{$banner->title}\" berhasil diperbarui.");
    }

    /**
     * Menghapus satu banner iklan dari tabel "banners".
     */
    public function destroy(Banner $banner): RedirectResponse
    {
        $title = $banner->title;
        $banner->delete();

        return redirect()
            ->route('admin.banners.index')
            ->with('status', "Banner \"{$title}\" telah dihapus.");
    }

    /**
     * Memvalidasi input formulir banner termasuk posisi penempatan, file gambar (maks 4MB),
     * dan file video MP4/WebM (maks 50MB).
     *
     * @return array<string, mixed>
     */
    private function validateBanner(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['required', 'string', 'max:320'],
            'brand_label' => ['required', 'string', 'max:80'],
            'cta_label' => ['required', 'string', 'max:80'],
            'cta_url' => ['required', 'string', 'max:255'],
            'image_path' => ['required', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'video_url' => ['nullable', 'string', 'max:500'],
            'video_file' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm', 'max:51200'],
            'placement' => ['required', Rule::in(array_keys(Banner::PLACEMENTS))],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ], [
            'video_file.mimetypes' => 'File video harus berformat MP4 atau WebM.',
            'video_file.max' => 'Ukuran file video maksimal 50MB.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        unset($validated['image_file'], $validated['video_file']);

        return $validated;
    }

    /**
     * Menyimpan file gambar/poster banner unggahan ke public/images/ atau memakai path preset.
     */
    private function resolveImagePath(Request $request, string $fallbackPath): string
    {
        if (! $request->hasFile('image_file')) {
            return $fallbackPath;
        }

        $file = $request->file('image_file');
        $filename = 'banner-' . now()->format('YmdHis') . '-' . Str::random(6) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images'), $filename);

        return '/images/' . $filename;
    }

    /**
     * Menentukan sumber video banner: hapus jika dicentang clear_video, simpan file MP4/WebM unggahan
     * ke public/videos/, atau gunakan tautan video/YouTube yang dimasukkan admin.
     */
    private function resolveVideoUrl(Request $request, ?string $inputUrl): ?string
    {
        if ($request->boolean('clear_video')) {
            return null;
        }

        if ($request->hasFile('video_file')) {
            $file = $request->file('video_file');
            $dir = public_path('videos');
            if (! is_dir($dir)) {
                mkdir($dir, 0777, true);
            }

            $ext = strtolower($file->getClientOriginalExtension() ?: 'mp4');
            $filename = 'ad-' . now()->format('YmdHis') . '-' . Str::random(6) . '.' . $ext;
            $file->move($dir, $filename);

            return '/videos/' . $filename;
        }

        $trimmed = trim((string) $inputUrl);

        return $trimmed !== '' ? $trimmed : null;
    }

    /**
     * Daftar pilihan gambar visual preset lokal untuk banner iklan.
     *
     * @return array<string, string>
     */
    private function presetImages(): array
    {
        return [
            '/images/catalog/asus-proart-p16-rtx-spark.png' => 'ASUS ProArt P16 RTX Spark (Poster Video)',
            '/images/banner-simakomputer.jpg' => 'Banner Showroom simakomputer.',
            '/images/banner-asus-rog.jpg' => 'Banner ASUS ROG 2026',
            '/images/banner-acer-predator.jpg' => 'Banner Acer Predator 2026',
            '/images/product-acer-swift.jpg' => 'Spotlight Acer Swift',
            '/images/product-pc-rakitan.jpg' => 'Spotlight PC Rakitan',
            '/images/product-macbook-pro.jpg' => 'Spotlight MacBook Pro',
            '/images/product-monitor-oled.jpg' => 'Spotlight Monitor OLED 240Hz',
            '/images/product-vga-rtx5060.jpg' => 'Spotlight VGA RTX 50-Series',
        ];
    }
}
