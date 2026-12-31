<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryRequest;
use App\Models\Gallery;
use App\Services\ActivityLogger;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class GalleryController extends Controller
{
    public function __construct(private readonly ImageUploadService $imageUploader)
    {
    }

    public function index(Request $request): Response
    {
        $category = trim((string) $request->query('category', ''));

        $galleries = Gallery::with('creator')
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->latest('event_date')
            ->paginate(12)
            ->withQueryString();

        $galleries->through(fn (Gallery $item) => [
            'id' => $item->id,
            'title' => $item->title,
            'category' => $item->category,
            'is_active' => (bool) $item->is_active,
            'image_url' => $item->image_url,
            'event_date_label' => $item->event_date?->format('d/m/Y') ?? '-',
        ]);

        return Inertia::render('Admin/Galleries/Index', [
            'galleries' => $galleries,
            'filters' => [
                'category' => $category,
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Galleries/Form', [
            'gallery' => null,
            'defaultDate' => now()->format('Y-m-d'),
        ]);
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

    public function edit(Gallery $gallery): Response
    {
        return Inertia::render('Admin/Galleries/Form', [
            'gallery' => [
                'id' => $gallery->id,
                'title' => $gallery->title,
                'category' => $gallery->category,
                'description' => $gallery->description ?? '',
                'event_date' => $gallery->event_date?->format('Y-m-d') ?? '',
                'is_active' => (bool) $gallery->is_active,
                'image_url' => $gallery->image_url,
            ],
            'defaultDate' => now()->format('Y-m-d'),
        ]);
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
        } else {
            unset($data['image']);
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
