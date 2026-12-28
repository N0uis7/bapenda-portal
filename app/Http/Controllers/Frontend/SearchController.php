<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\InfoPage;
use App\Models\News;
use App\Models\Uppd;
use App\Models\VideoNews;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class SearchController extends Controller
{
    public function index(Request $request): Response
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $query = trim((string) ($validated['q'] ?? ''));
        $suggestions = ['PKB', 'BBNKB', 'Samsat Keliling', 'Balik Nama', 'PPID'];

        $groups = [
            'berita' => collect(),
            'pajak_layanan' => collect(),
            'uppd' => collect(),
            'data_ppid' => collect(),
        ];

        if ($query !== '') {
            $like = '%' . addcslashes($query, '%_\\') . '%';

            $newsItems = News::published()
                ->where(function ($q) use ($like): void {
                    $q->where('title', 'like', $like)
                        ->orWhere('excerpt', 'like', $like);
                })
                ->latest('published_at')
                ->limit(6)
                ->get()
                ->map(fn (News $item): array => [
                    'badge' => 'Berita & Artikel',
                    'badge_class' => 'bg-primary-subtle text-primary-emphasis',
                    'title' => $item->title,
                    'snippet' => Str::limit(strip_tags((string) ($item->excerpt ?: $item->content)), 150),
                    'meta' => $item->published_at ? $item->published_at->translatedFormat('d M Y') : 'Artikel',
                    'url' => route('news.show', $item->slug),
                ]);

            $videoItems = VideoNews::published()
                ->where(function ($q) use ($like): void {
                    $q->where('title', 'like', $like)
                        ->orWhere('description', 'like', $like);
                })
                ->latest('published_at')
                ->limit(6)
                ->get()
                ->map(fn (VideoNews $item): array => [
                    'badge' => 'Berita Video',
                    'badge_class' => 'bg-danger-subtle text-danger-emphasis',
                    'title' => $item->title,
                    'snippet' => Str::limit(strip_tags((string) ($item->description ?? '')), 150),
                    'meta' => $item->published_at ? $item->published_at->translatedFormat('d M Y') : 'Video',
                    'url' => route('berita-video.index'),
                ]);

            $groups['berita'] = $newsItems->concat($videoItems)->values();

            $taxes = collect((new PajakController())->getTaxesData())
                ->filter(function (array $tax) use ($query): bool {
                    $haystack = implode(' ', [
                        $tax['name'] ?? '',
                        $tax['short_name'] ?? '',
                        $tax['menu_desc'] ?? '',
                        $tax['ringkasan'] ?? '',
                        $tax['objek'] ?? '',
                    ]);

                    return mb_stripos($haystack, $query) !== false;
                })
                ->take(6)
                ->map(fn (array $tax): array => [
                    'badge' => 'Pajak Daerah',
                    'badge_class' => 'bg-info-subtle text-info-emphasis',
                    'title' => $tax['name'],
                    'snippet' => Str::limit((string) ($tax['ringkasan'] ?? $tax['menu_desc'] ?? ''), 150),
                    'meta' => (string) ($tax['highlight_rate'] ?? ''),
                    'url' => route($tax['route_name']),
                ]);

            $samsatServices = collect((new LayananSamsatController())->getServicesData())
                ->filter(function (array $service) use ($query): bool {
                    $haystack = implode(' ', [
                        $service['name'] ?? '',
                        $service['subtitle'] ?? '',
                        $service['summary'] ?? '',
                        $service['callout_text'] ?? '',
                    ]);

                    return mb_stripos($haystack, $query) !== false;
                })
                ->take(6)
                ->map(fn (array $service): array => [
                    'badge' => 'Layanan Samsat',
                    'badge_class' => 'bg-warning-subtle text-warning-emphasis',
                    'title' => $service['name'] ?? '',
                    'snippet' => Str::limit((string) ($service['summary'] ?? $service['subtitle'] ?? ''), 150),
                    'meta' => (string) ($service['subtitle'] ?? ''),
                    'url' => route('layanan_samsat.show', $service['slug']),
                ]);

            $groups['pajak_layanan'] = $taxes->concat($samsatServices)->values();

            $codeToSlug = [];
            foreach (UppdController::UPPD_SLUG_MAP as $slug => $meta) {
                $codeToSlug[$meta['code']] = $slug;
            }

            $groups['uppd'] = Uppd::aktif()
                ->where(function ($q) use ($like): void {
                    $q->where('name', 'like', $like)
                        ->orWhere('regency', 'like', $like)
                        ->orWhere('address', 'like', $like)
                        ->orWhere('services', 'like', $like);
                })
                ->orderBy('name')
                ->limit(8)
                ->get()
                ->map(function (Uppd $uppd) use ($codeToSlug): array {
                    $slug = $codeToSlug[$uppd->code] ?? null;

                    return [
                        'badge' => 'UPPD / Samsat',
                        'badge_class' => 'bg-success-subtle text-success-emphasis',
                        'title' => $uppd->name,
                        'snippet' => Str::limit((string) $uppd->address, 150),
                        'meta' => $uppd->regency,
                        'url' => $slug ? route('uppd.show', $slug) : route('uppd.index', ['q' => $uppd->name]),
                    ];
                })
                ->values();

            $groups['data_ppid'] = InfoPage::aktif()
                ->where(function ($q) use ($like): void {
                    $q->where('title', 'like', $like)
                        ->orWhere('subtitle', 'like', $like);
                })
                ->orderBy('sort_order')
                ->limit(8)
                ->get()
                ->map(fn (InfoPage $page): array => [
                    'badge' => $page->section === 'ppid' ? 'PPID Pelaksana' : 'Data & Regulasi',
                    'badge_class' => 'bg-secondary-subtle text-secondary-emphasis',
                    'title' => $page->title,
                    'snippet' => Str::limit((string) ($page->subtitle ?? ''), 150),
                    'meta' => $page->section === 'ppid' ? 'PPID' : 'Data',
                    'url' => $page->section === 'ppid'
                        ? route('ppid.show', $page->slug)
                        : route('data.show', $page->slug),
                ])
                ->values();
        }

        $totalResults = collect($groups)->sum(fn ($items) => $items->count());

        return Inertia::render('Frontend/Search/Index', [
            'query' => $query,
            'suggestions' => $suggestions,
            'groups' => [
                'berita' => $groups['berita']->values()->all(),
                'pajak_layanan' => $groups['pajak_layanan']->values()->all(),
                'uppd' => $groups['uppd']->values()->all(),
                'data_ppid' => $groups['data_ppid']->values()->all(),
            ],
            'totalResults' => $totalResults,
        ]);
    }
}
