<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsRequest;
use App\Models\Category;
use App\Models\News;
use App\Services\ActivityLogger;
use App\Services\HtmlSanitizer;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class NewsController extends Controller
{
    public function __construct(private readonly ImageUploadService $imageUploader)
    {
    }

    public function index(Request $request): Response
    {
        $query = News::with(['category', 'author']);

        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        if ($search !== '') {
            $query->where('title', 'like', "%{$search}%");
        }
        if ($status !== '') {
            $query->where('status', $status);
        }

        $paginator = $query->latest()->paginate(10)->withQueryString();

        $newsItems = $paginator->getCollection()->map(fn (News $item) => [
            'id' => $item->id,
            'title' => $item->title,
            'slug' => $item->slug,
            'thumbnail_url' => $item->thumbnail_url,
            'category_name' => $item->category?->name ?? 'Tanpa Kategori',
            'author_name' => $item->author?->name ?? 'Admin Bapenda',
            'status' => $item->status,
            'views_count' => (int) $item->views_count,
            'published_at_label' => $item->published_at?->format('d/m/Y H:i') ?? '-',
        ])->values()->all();

        return Inertia::render('Admin/News/Index', [
            'newsItems' => Inertia::merge(fn () => $newsItems),
            'newsMeta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'total' => $paginator->total(),
                'next_page' => $paginator->hasMorePages() ? $paginator->currentPage() + 1 : null,
            ],
            'filters' => [
                'q' => $search,
                'status' => $status,
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/News/Form', [
            'news' => null,
            'categories' => Category::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['content'] = HtmlSanitizer::sanitize($data['content']);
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

    public function edit(News $news): Response
    {
        return Inertia::render('Admin/News/Form', [
            'news' => [
                'id' => $news->id,
                'category_id' => $news->category_id,
                'title' => $news->title,
                'excerpt' => $news->excerpt ?? '',
                'content' => $news->content,
                'status' => $news->status,
                'published_at' => $news->published_at?->format('Y-m-d\TH:i') ?? '',
                'thumbnail_url' => $news->thumbnail ? $news->thumbnail_url : null,
            ],
            'categories' => Category::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->validated();
        $data['content'] = HtmlSanitizer::sanitize($data['content']);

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
        } else {
            unset($data['thumbnail']);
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
