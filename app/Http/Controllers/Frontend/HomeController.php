<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Service;
use App\Models\Uppd;
use App\Models\VideoNews;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        $banners = Banner::active()->get()->map(fn (Banner $b) => [
            'id' => $b->id,
            'title' => $b->title,
            'subtitle' => $b->subtitle,
            'link_url' => $b->link_url,
            'image_url' => $b->image_url,
        ])->values();

        $totalServices = Service::active()->count();

        $samsatServices = Service::active()
            ->where('category', 'samsat')
            ->get()
            ->map(fn (Service $service) => [
                'id' => $service->id,
                'name' => $service->name,
                'slug' => $service->slug,
                'icon' => $service->icon,
                'short_description' => $service->short_description,
                'detail_url' => $service->detail_url,
                'is_external_detail_url' => $service->is_external_detail_url,
            ])->values();

        $latestNews = News::with(['category', 'author'])
            ->published()
            ->latest('published_at')
            ->take(6)
            ->get()
            ->map(fn (News $n) => [
                'id' => $n->id,
                'title' => $n->title,
                'slug' => $n->slug,
                'excerpt' => $n->excerpt ?: strip_tags((string) $n->content),
                'thumbnail_url' => $n->thumbnail_url,
                'category_name' => $n->category?->name ?? 'Berita',
                'author_name' => $n->author?->name ?? 'Admin Bapenda',
                'published_at_label' => $n->published_at?->format('d M Y') ?? '-',
            ])->values();

        $latestVideos = VideoNews::published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get()
            ->map(fn (VideoNews $v) => [
                'id' => $v->id,
                'title' => $v->title,
                'description' => $v->description,
                'embed_url' => $v->embed_url ?: VideoNews::toEmbedUrl($v->video_url),
                'thumbnail_url' => $v->thumbnail_url,
                'published_at_label' => $v->published_at?->translatedFormat('d M Y') ?? '-',
            ])->values();

        $galleries = Gallery::active()
            ->latest('event_date')
            ->get()
            ->map(fn (Gallery $g) => [
                'id' => $g->id,
                'title' => $g->title,
                'description' => $g->description,
                'category' => strtolower((string) $g->category),
                'image_url' => $g->image_url,
                'event_date_label' => $g->event_date?->translatedFormat('d M Y') ?? '-',
            ])->values();

        $uppds = Uppd::aktif()->orderBy('name')->take(6)->get()->map(fn (Uppd $u) => [
            'id' => $u->id,
            'code' => $u->code,
            'name' => $u->name,
            'regency' => $u->regency,
            'address' => $u->address,
            'phone' => $u->phone,
        ])->values();

        $totalUppd = Uppd::aktif()->count();

        return Inertia::render('Frontend/Home', compact(
            'banners',
            'totalServices',
            'samsatServices',
            'latestNews',
            'latestVideos',
            'galleries',
            'uppds',
            'totalUppd'
        ));
    }
}
