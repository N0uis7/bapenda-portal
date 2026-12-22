<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BannerRequest;
use App\Models\Banner;
use App\Services\ActivityLogger;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function __construct(private readonly ImageUploadService $imageUploader)
    {
    }
    public function index(): View
    {
        $banners = Banner::with('creator')->orderBy('sort_order')->paginate(10);
        return view('admin.banners.index', compact('banners'));
    }

    public function create(): View
    {
        return view('admin.banners.form', ['banner' => new Banner(['sort_order' => 1, 'is_active' => true])]);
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

    public function edit(Banner $banner): View
    {
        return view('admin.banners.form', compact('banner'));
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
