<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\News;
use App\Services\HtmlSanitizer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class NewsController extends Controller
{
    public function index(Request $request): Response
    {
        $query = News::with(['category', 'author'])->published();

        $search = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('category', ''));

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($categorySlug !== '') {
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        $paginator = $query->latest('published_at')->paginate(9)->withQueryString();

        $newsItems = $paginator->getCollection()->map(fn (News $item) => [
            'id' => $item->id,
            'title' => $item->title,
            'slug' => $item->slug,
            'excerpt' => Str::limit($item->excerpt ?: strip_tags((string) $item->content), 130),
            'thumbnail_url' => $item->thumbnail_url,
            'category_name' => $item->category?->name ?? 'Berita',
            'author_name' => $item->author?->name ?? 'Admin Bapenda',
            'published_at_label' => $item->published_at?->format('d M Y') ?? '-',
            'views_count' => (int) $item->views_count,
        ])->values()->all();

        $categories = Category::withCount(['news' => fn ($q) => $q->published()])
            ->orderBy('name')
            ->get()
            ->map(fn (Category $cat) => [
                'id' => $cat->id,
                'name' => $cat->name,
                'slug' => $cat->slug,
                'news_count' => (int) $cat->news_count,
            ])->values();

        return Inertia::render('Frontend/News/Index', [
            'newsItems' => Inertia::merge(fn () => $newsItems),
            'newsMeta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'total' => $paginator->total(),
                'next_page' => $paginator->hasMorePages() ? $paginator->currentPage() + 1 : null,
            ],
            'categories' => $categories,
            'filters' => [
                'q' => $search,
                'category' => $categorySlug,
            ],
        ]);
    }

    public function show(string $slug): Response
    {
        $news = News::with(['category', 'author'])
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $news->increment('views_count');

        $relatedNews = News::with('category')
            ->published()
            ->where('id', '!=', $news->id)
            ->where('category_id', $news->category_id)
            ->latest('published_at')
            ->take(3)
            ->get()
            ->map(fn (News $item) => [
                'id' => $item->id,
                'title' => $item->title,
                'slug' => $item->slug,
                'thumbnail_url' => $item->thumbnail_url,
                'category_name' => $item->category?->name ?? 'Berita',
                'published_at_label' => $item->published_at?->format('d M Y') ?? '-',
            ])->values();

        return Inertia::render('Frontend/News/Show', [
            'news' => [
                'id' => $news->id,
                'title' => $news->title,
                'slug' => $news->slug,
                'excerpt' => $news->excerpt,
                'content' => HtmlSanitizer::sanitize($news->content),
                'thumbnail_url' => $news->thumbnail_url,
                'category_name' => $news->category?->name ?? 'Berita',
                'category_slug' => $news->category?->slug ?? '',
                'author_name' => $news->author?->name ?? 'Admin Bapenda',
                'published_at_label' => $news->published_at?->translatedFormat('d F Y, H:i') ?? '-',
                'views_count' => (int) $news->views_count,
            ],
            'relatedNews' => $relatedNews,
        ]);
    }
}
