<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $query = News::with(['category', 'author'])->published();

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $newsList = $query->latest('published_at')->paginate(9)->withQueryString();
        $categories = Category::withCount(['news' => fn ($q) => $q->published()])->orderBy('name')->get();

        return view('frontend.news.index', compact('newsList', 'categories'));
    }

    public function show(string $slug): View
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
            ->get();

        return view('frontend.news.show', compact('news', 'relatedNews'));
    }
}
