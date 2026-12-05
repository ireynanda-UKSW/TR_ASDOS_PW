<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BannerController extends Controller
{
    /**
     * List all promotional and brand ad banners.
     */
    public function index(): View
    {
        $banners = Banner::query()
            ->orderBy('placement')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.banners.index', [
            'banners' => $banners,
            'placements' => Banner::PLACEMENTS,
        ]);
    }

    /**
     * Show the create banner form.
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
     * Store a new promotional banner.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateBanner($request);
        $data['image_path'] = $this->resolveImagePath($request, $data['image_path']);

        Banner::create($data);

        return redirect()
            ->route('admin.banners.index')
            ->with('status', "Banner \"{$data['title']}\" berhasil ditambahkan.");
    }

    /**
     * Show the edit banner form.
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
     * Update an existing promotional banner.
     */
    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $data = $this->validateBanner($request);
        $data['image_path'] = $this->resolveImagePath($request, $data['image_path']);

        $banner->update($data);

        return redirect()
            ->route('admin.banners.index')
            ->with('status', "Banner \"{$banner->title}\" berhasil diperbarui.");
    }

    /**
     * Delete a promotional banner.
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
     * Validate banner form input.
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
            'placement' => ['required', Rule::in(array_keys(Banner::PLACEMENTS))],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        unset($validated['image_file']);

        return $validated;
    }

    /**
     * Upload banner image if provided, otherwise keep selected local image path.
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
     * Local preset banner visuals.
     *
     * @return array<string, string>
     */
    private function presetImages(): array
    {
        return [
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
