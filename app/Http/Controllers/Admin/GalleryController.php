<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryRequest;
use App\Models\Gallery;
use App\Services\ActivityLogger;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function __construct(private readonly ImageUploadService $imageUploader)
    {
    }
    public function index(Request $request): View
    {
        $galleries = Gallery::with('creator')
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->latest('event_date')
            ->paginate(12)
            ->withQueryString();

        return view('admin.galleries.index', compact('galleries'));
    }

    public function create(): View
    {
        return view('admin.galleries.form', ['gallery' => new Gallery(['is_active' => true, 'event_date' => now()])]);
    }

    public function store(GalleryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['user_id'] = auth()->id();
        $data['image'] = $this->imageUploader->store($request->file('image'), 'galleries', 'gallery');

        $gallery = Gallery::create($data);
        ActivityLogger::log('create', 'Galeri', "Mengunggah foto galeri: {$gallery->title}", $gallery->id);

        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery): View
    {
        return view('admin.galleries.form', compact('gallery'));
    }

    public function update(GalleryRequest $request, Gallery $gallery): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $oldImage = ($gallery->image && ! Gallery::where('image', $gallery->image)->where('id', '!=', $gallery->id)->exists())
                ? $gallery->image
                : null;
            $data['image'] = $this->imageUploader->store($request->file('image'), 'galleries', 'gallery', $oldImage);
        }

        $gallery->update($data);
        ActivityLogger::log('update', 'Galeri', "Memperbarui galeri: {$gallery->title}", $gallery->id);

        return redirect()->route('admin.galleries.index')->with('success', 'Data galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $title = $gallery->title;
        $id = $gallery->id;
        $img = $gallery->image;

        $gallery->delete();
        if ($img && ! Gallery::where('image', $img)->exists()) {
            $this->imageUploader->delete($img);
        }

        ActivityLogger::log('delete', 'Galeri', "Menghapus galeri: {$title}", $id);

        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil dihapus.');
    }
}
