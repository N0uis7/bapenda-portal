<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class GalleryController extends Controller
{
    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));

        $query = Gallery::active()->latest('event_date')->latest('id');

        if ($category !== '' && $category !== 'all') {
            if ($category === 'publikasi') {
                $query->whereIn('category', ['publikasi', 'infografis']);
            } else {
                $query->where('category', $category);
            }
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $paginator = $query->paginate(12)->withQueryString();

        $galleryItems = $paginator->getCollection()->map(fn (Gallery $item) => [
            'id' => $item->id,
            'title' => $item->title,
            'description' => $item->description,
            'category' => strtolower((string) $item->category),
            'image_url' => $item->image_url,
            'event_date_label' => $item->event_date?->translatedFormat('d M Y') ?? '-',
        ])->values()->all();

        return Inertia::render('Frontend/Gallery/Index', [
            'galleryItems' => Inertia::merge(fn () => $galleryItems),
            'galleryMeta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'total' => $paginator->total(),
                'next_page' => $paginator->hasMorePages() ? $paginator->currentPage() + 1 : null,
            ],
            'filters' => [
                'q' => $search,
                'category' => $category ?: 'all',
            ],
        ]);
    }
}
