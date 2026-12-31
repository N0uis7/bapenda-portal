<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VideoNewsRequest;
use App\Models\VideoNews;
use App\Services\ActivityLogger;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class VideoNewsController extends Controller
{
    public function __construct(private readonly ImageUploadService $imageUploader)
    {
    }

    public function index(Request $request): Response
    {
        $query = VideoNews::query();
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        if ($search !== '') {
            $query->where('title', 'like', "%{$search}%");
        }
        if ($status !== '') {
            $query->where('is_published', $status === 'published');
        }

        $videos = $query->orderByDesc('published_at')->orderByDesc('id')->paginate(10)->withQueryString();
        $videos->through(fn (VideoNews $item) => [
            'id' => $item->id,
            'title' => $item->title,
            'description' => $item->description,
            'video_url' => $item->video_url,
            'thumbnail_url' => $item->thumbnail_url,
            'is_published' => (bool) $item->is_published,
            'published_at_label' => $item->published_at?->format('d/m/Y H:i') ?? '-',
        ]);

        return Inertia::render('Admin/VideoNews/Index', [
            'videos' => $videos,
            'filters' => [
                'q' => $search,
                'status' => $status,
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/VideoNews/Form', [
            'video' => null,
        ]);
    }

    public function store(VideoNewsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['title']);
        $data['embed_url'] = VideoNews::toEmbedUrl($data['video_url']);
        $data['is_published'] = (bool) $data['is_published'];

        if ($data['is_published'] && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $this->imageUploader->store($request->file('thumbnail'), 'video-news', 'video_news');
        } else {
            $videoId = VideoNews::extractYoutubeId($data['video_url']);
            $data['thumbnail'] = VideoNews::youtubeThumbnailUrl($videoId);
        }

        $video = VideoNews::create($data);
        ActivityLogger::log('create', 'Berita Video', "Menambahkan berita video: {$video->title}", $video->id);

        return redirect()->route('admin.video-news.index')->with('success', 'Berita video berhasil disimpan.');
    }

    public function edit(VideoNews $video_news): Response
    {
        return Inertia::render('Admin/VideoNews/Form', [
            'video' => [
                'id' => $video_news->id,
                'title' => $video_news->title,
                'video_url' => $video_news->video_url,
                'description' => $video_news->description ?? '',
                'is_published' => (bool) $video_news->is_published,
                'published_at' => $video_news->published_at?->format('Y-m-d\TH:i') ?? '',
                'thumbnail_url' => $video_news->thumbnail_url,
            ],
        ]);
    }

    public function update(VideoNewsRequest $request, VideoNews $video_news): RedirectResponse
    {
        $data = $request->validated();
        $data['embed_url'] = VideoNews::toEmbedUrl($data['video_url']);
        $data['is_published'] = (bool) $data['is_published'];

        if ($video_news->title !== $data['title']) {
            $data['slug'] = $this->generateUniqueSlug($data['title'], $video_news->id);
        }

        if ($data['is_published'] && empty($data['published_at']) && empty($video_news->published_at)) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('thumbnail')) {
            $oldThumb = $video_news->thumbnail;
            $data['thumbnail'] = $this->imageUploader->store($request->file('thumbnail'), 'video-news', 'video_news');
            if ($oldThumb && $oldThumb !== $data['thumbnail']) {
                $this->deleteLocalThumbnailIfUnused($oldThumb, $video_news->id);
            }
        } elseif (! $video_news->thumbnail || str_starts_with($video_news->thumbnail, 'https://img.youtube.com/')) {
            $videoId = VideoNews::extractYoutubeId($data['video_url']);
            $data['thumbnail'] = VideoNews::youtubeThumbnailUrl($videoId);
        } else {
            unset($data['thumbnail']);
        }

        $video_news->update($data);
        ActivityLogger::log('update', 'Berita Video', "Memperbarui berita video: {$video_news->title}", $video_news->id);

        return redirect()->route('admin.video-news.index')->with('success', 'Berita video berhasil diperbarui.');
    }

    public function destroy(VideoNews $video_news): RedirectResponse
    {
        $title = $video_news->title;
        $id = $video_news->id;
        $thumb = $video_news->thumbnail;

        $video_news->delete();
        $this->deleteLocalThumbnailIfUnused($thumb, $id);

        ActivityLogger::log('delete', 'Berita Video', "Menghapus berita video: {$title}", $id);

        return redirect()->route('admin.video-news.index')->with('success', 'Berita video berhasil dihapus.');
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'berita-video';
        $slug = $base;
        $i = 1;

        while (VideoNews::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    private function deleteLocalThumbnailIfUnused(?string $path, int $ignoreId): void
    {
        if (! $path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        if (! VideoNews::where('thumbnail', $path)->where('id', '!=', $ignoreId)->exists()) {
            $this->imageUploader->delete($path);
        }
    }
}
