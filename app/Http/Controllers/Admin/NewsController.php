<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsRequest;
use App\Models\Category;
use App\Models\News;
use App\Services\ActivityLogger;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function __construct(private readonly ImageUploadService $imageUploader)
    {
    }
    public function index(Request $request): View
    {
        $query = News::with(['category', 'author']);

        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $newsList = $query->latest()->paginate(10)->withQueryString();
        return view('admin.news.index', compact('newsList'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.news.form', ['news' => new News(), 'categories' => $categories]);
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $data['slug'] = $this->generateUniqueSlug($data['title']);

        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $this->imageUploader->store($request->file('thumbnail'), 'news', 'news');
        }

        $news = News::create($data);
        ActivityLogger::log('create', 'Berita', "Menambahkan berita: {$news->title} ({$news->status})", $news->id);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil disimpan.');
    }

    public function edit(News $news): View
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.news.form', compact('news', 'categories'));
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->validated();

        if ($news->title !== $data['title']) {
            $data['slug'] = $this->generateUniqueSlug($data['title'], $news->id);
        }

        if ($data['status'] === 'published' && empty($data['published_at']) && empty($news->published_at)) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('thumbnail')) {
            $oldThumb = $news->thumbnail;
            $data['thumbnail'] = $this->imageUploader->store($request->file('thumbnail'), 'news', 'news');
            if ($oldThumb && $oldThumb !== $data['thumbnail']) {
                $this->deleteThumbnailIfUnused($oldThumb, $news->id);
            }
        }

        $news->update($data);
        ActivityLogger::log('update', 'Berita', "Memperbarui berita: {$news->title} ({$news->status})", $news->id);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $title = $news->title;
        $id = $news->id;
        $thumb = $news->thumbnail;

        $news->delete();
        $this->deleteThumbnailIfUnused($thumb, $id);

        ActivityLogger::log('delete', 'Berita', "Menghapus berita: {$title}", $id);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dihapus.');
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;

        while (News::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    private function deleteThumbnailIfUnused(?string $path, int $ignoreId): void
    {
        if ($path && ! News::where('thumbnail', $path)->where('id', '!=', $ignoreId)->exists()) {
            $this->imageUploader->delete($path);
        }
    }
}
