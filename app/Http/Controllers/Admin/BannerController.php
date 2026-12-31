<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BannerRequest;
use App\Models\Banner;
use App\Services\ActivityLogger;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class BannerController extends Controller
{
    public function __construct(private readonly ImageUploadService $imageUploader)
    {
    }

    public function index(): Response
    {
        $banners = Banner::with('creator')->orderBy('sort_order')->paginate(10);
        $banners->through(function (Banner $banner) {
            $daysLeft = null;
            if ($banner->is_active && $banner->end_date) {
                $diff = (int) now()->startOfDay()->diffInDays($banner->end_date->copy()->startOfDay(), false);
                if ($diff >= 0 && $diff < 14) {
                    $daysLeft = $diff;
                }
            }

            return [
                'id' => $banner->id,
                'title' => $banner->title,
                'subtitle' => $banner->subtitle,
                'link_url' => $banner->link_url,
                'sort_order' => $banner->sort_order,
                'is_active' => (bool) $banner->is_active,
                'image_url' => $banner->image_url,
                'start_date_label' => $banner->start_date?->format('d/m/Y') ?? '∞',
                'end_date_label' => $banner->end_date?->format('d/m/Y') ?? '∞',
                'expiring_days_left' => $daysLeft,
            ];
        });

        return Inertia::render('Admin/Banners/Index', compact('banners'));
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Banners/Form', [
            'banner' => null,
        ]);
    }

    public function store(BannerRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['user_id'] = auth()->id();
        $data['image'] = $this->imageUploader->store($request->file('image'), 'banners', 'banner');

        $banner = Banner::create($data);
        ActivityLogger::log('create', 'Banner', "Menambahkan banner: {$banner->title}", $banner->id);

        return redirect()->route('admin.banners.index')->with('success', 'Banner berhasil ditambahkan.');
    }

    public function edit(Banner $banner): Response
    {
        return Inertia::render('Admin/Banners/Form', [
            'banner' => [
                'id' => $banner->id,
                'title' => $banner->title,
                'subtitle' => $banner->subtitle ?? '',
                'description' => $banner->description ?? '',
                'link_url' => $banner->link_url ?? '',
                'sort_order' => $banner->sort_order,
                'is_active' => (bool) $banner->is_active,
                'start_date' => $banner->start_date?->format('Y-m-d') ?? '',
                'end_date' => $banner->end_date?->format('Y-m-d') ?? '',
                'image_url' => $banner->image_url,
            ],
        ]);
    }

    public function update(BannerRequest $request, Banner $banner): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $oldImage = ($banner->image && ! Banner::where('image', $banner->image)->where('id', '!=', $banner->id)->exists())
                ? $banner->image
                : null;
            $data['image'] = $this->imageUploader->store($request->file('image'), 'banners', 'banner', $oldImage);
        } else {
            unset($data['image']);
        }

        $banner->update($data);
        ActivityLogger::log('update', 'Banner', "Memperbarui banner: {$banner->title}", $banner->id);

        return redirect()->route('admin.banners.index')->with('success', 'Banner berhasil diperbarui.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $title = $banner->title;
        $id = $banner->id;
        $img = $banner->image;

        $banner->delete();
        if ($img && ! Banner::where('image', $img)->exists()) {
            $this->imageUploader->delete($img);
        }

        ActivityLogger::log('delete', 'Banner', "Menghapus banner: {$title}", $id);

        return redirect()->route('admin.banners.index')->with('success', 'Banner berhasil dihapus.');
    }
}
