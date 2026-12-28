<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\VideoNews;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class VideoNewsController extends Controller
{
    public function index(Request $request): Response
    {
        $paginator = VideoNews::published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        $videoItems = $paginator->getCollection()->map(fn (VideoNews $video) => [
            'id' => $video->id,
            'title' => $video->title,
            'slug' => $video->slug,
            'description' => $video->description,
            'video_url' => $video->video_url,
            'embed_url' => $video->embed_url ?: VideoNews::toEmbedUrl($video->video_url),
            'thumbnail_url' => $video->thumbnail_url,
            'published_at_label' => $video->published_at?->translatedFormat('d M Y') ?? '-',
        ])->values()->all();

        return Inertia::render('Frontend/VideoNews/Index', [
            'videoItems' => Inertia::merge(fn () => $videoItems),
            'videoMeta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'total' => $paginator->total(),
                'next_page' => $paginator->hasMorePages() ? $paginator->currentPage() + 1 : null,
            ],
        ]);
    }
}
