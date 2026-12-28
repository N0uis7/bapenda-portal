<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\News;
use App\Models\PageVisit;
use App\Models\Uppd;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class ReportController extends Controller
{
    public function news(Request $request): InertiaResponse|Response
    {
        [$startDate, $endDate] = $this->resolveDates($request);
        $categoryId = (string) $request->query('category_id', '');
        $status = (string) $request->query('status', '');

        $query = News::with(['category', 'author'])
            ->tap(fn (Builder $q) => $this->applyCreatedAtRange($q, $startDate, $endDate))
            ->when($categoryId !== '', fn ($q) => $q->where('category_id', $categoryId))
            ->when($status !== '', fn ($q) => $q->where('status', $status));

        $items = $query->latest('published_at')->latest('created_at')->get();

        $summaryByCategory = $items->groupBy(fn ($n) => $n->category?->name ?? 'Tanpa Kategori')
            ->map(fn ($group, $catName) => [
                'category' => $catName,
                'total' => $group->count(),
                'published' => $group->where('status', 'published')->count(),
                'draft' => $group->where('status', 'draft')->count(),
            ])->values();

        $categories = Category::orderBy('name')->get(['id', 'name']);

        if ($request->boolean('export_pdf')) {
            $data = compact('items', 'summaryByCategory', 'categories', 'startDate', 'endDate');
            $pdf = Pdf::loadView('admin.reports.pdf.news', $data)->setPaper('a4', 'landscape');
            return $pdf->download('laporan-publikasi-berita-bapenda-' . now()->format('Ymd') . '.pdf');
        }

        return Inertia::render('Admin/Reports/News', [
            'items' => $items->map(fn (News $item) => [
                'id' => $item->id,
                'title' => $item->title,
                'category_name' => $item->category?->name ?? '-',
                'author_name' => $item->author?->name ?? 'Admin Bapenda',
                'status' => $item->status,
                'published_at_label' => $item->published_at?->format('d/m/Y H:i') ?? '-',
                'views_count' => (int) $item->views_count,
            ])->values(),
            'summaryByCategory' => $summaryByCategory,
            'totals' => [
                'total' => $items->count(),
                'published' => $items->where('status', 'published')->count(),
                'draft' => $items->where('status', 'draft')->count(),
                'views' => (int) $items->sum('views_count'),
            ],
            'categories' => $categories,
            'filters' => [
                'start_date' => $startDate ?? '',
                'end_date' => $endDate ?? '',
                'category_id' => $categoryId,
                'status' => $status,
            ],
        ]);
    }

    public function complaints(Request $request): InertiaResponse|Response
    {
        [$startDate, $endDate] = $this->resolveDates($request);
        $status = (string) $request->query('status', '');
        $type = (string) $request->query('type', '');

        $query = Complaint::with(['uppd', 'responder'])
            ->tap(fn (Builder $q) => $this->applyCreatedAtRange($q, $startDate, $endDate))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($type !== '', fn ($q) => $q->where('type', $type));

        $items = $query->latest()->get();

        $summary = [
            'total' => $items->count(),
            'baru' => $items->where('status', 'Baru')->count(),
            'diproses' => $items->where('status', 'Diproses')->count(),
            'selesai' => $items->where('status', 'Selesai')->count(),
        ];

        if ($request->boolean('export_pdf')) {
            $data = compact('items', 'summary', 'startDate', 'endDate');
            $pdf = Pdf::loadView('admin.reports.pdf.complaints', $data)->setPaper('a4', 'landscape');
            return $pdf->download('laporan-pengaduan-publik-bapenda-' . now()->format('Ymd') . '.pdf');
        }

        return Inertia::render('Admin/Reports/Complaints', [
            'items' => $items->map(fn (Complaint $item) => [
                'id' => $item->id,
                'ticket_number' => $item->ticket_number,
                'reporter_name' => $item->reporter_name,
                'reporter_phone' => $item->reporter_phone,
                'type_label' => $item->type_label,
                'uppd_name' => $item->uppd?->name ?? 'Pusat',
                'subject' => $item->subject,
                'status' => $item->status,
                'created_at_label' => $item->created_at->format('d/m/Y H:i'),
                'responded_at_label' => $item->responded_at?->format('d/m/Y H:i'),
                'response_duration' => $item->response_duration,
            ])->values(),
            'summary' => $summary,
            'filters' => [
                'start_date' => $startDate ?? '',
                'end_date' => $endDate ?? '',
                'status' => $status,
                'type' => $type,
            ],
        ]);
    }

    public function uppds(Request $request): InertiaResponse|Response
    {
        [$startDate, $endDate] = $this->resolveDates($request);
        $status = (string) $request->query('status', '');
        $regency = (string) $request->query('regency', '');

        $query = Uppd::query()
            ->tap(fn (Builder $q) => $this->applyCreatedAtRange($q, $startDate, $endDate))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($regency !== '', fn ($q) => $q->where('regency', $regency));

        $items = $query->orderBy('name')->get();
        $regencies = Uppd::select('regency')->distinct()->orderBy('regency')->pluck('regency')->values();

        if ($request->boolean('export_pdf')) {
            $data = compact('items', 'regencies', 'startDate', 'endDate');
            $pdf = Pdf::loadView('admin.reports.pdf.uppds', $data)->setPaper('a4', 'landscape');
            return $pdf->download('laporan-direktori-uppd-bapenda-' . now()->format('Ymd') . '.pdf');
        }

        return Inertia::render('Admin/Reports/Uppds', [
            'items' => $items->map(fn (Uppd $item) => [
                'id' => $item->id,
                'code' => $item->code,
                'name' => $item->name,
                'regency' => $item->regency,
                'address' => $item->address,
                'phone' => $item->phone,
                'email' => $item->email,
                'status' => $item->status,
            ])->values(),
            'regencies' => $regencies,
            'filters' => [
                'start_date' => $startDate ?? '',
                'end_date' => $endDate ?? '',
                'status' => $status,
                'regency' => $regency,
            ],
        ]);
    }

    public function banners(Request $request): InertiaResponse|Response
    {
        [$startDate, $endDate] = $this->resolveDates($request);
        $isActiveParam = (string) $request->query('is_active', '');

        $query = Banner::with('creator')
            ->when($startDate, function ($q) use ($startDate) {
                $q->where(function ($sub) use ($startDate) {
                    $sub->whereNull('end_date')->orWhereDate('end_date', '>=', $startDate);
                });
            })
            ->when($endDate, function ($q) use ($endDate) {
                $q->where(function ($sub) use ($endDate) {
                    $sub->whereNull('start_date')->orWhereDate('start_date', '<=', $endDate);
                });
            })
            ->when($isActiveParam !== '', fn ($q) => $q->where('is_active', $request->boolean('is_active')));

        $items = $query->orderBy('sort_order')->get();

        $summary = [
            'total' => $items->count(),
            'aktif' => $items->where('is_active', true)->count(),
            'nonaktif' => $items->where('is_active', false)->count(),
        ];

        if ($request->boolean('export_pdf')) {
            $data = compact('items', 'summary', 'startDate', 'endDate');
            $pdf = Pdf::loadView('admin.reports.pdf.banners', $data)->setPaper('a4', 'landscape');
            return $pdf->download('laporan-inventaris-banner-bapenda-' . now()->format('Ymd') . '.pdf');
        }

        return Inertia::render('Admin/Reports/Banners', [
            'items' => $items->map(fn (Banner $item) => [
                'id' => $item->id,
                'sort_order' => $item->sort_order,
                'title' => $item->title,
                'subtitle' => $item->subtitle ?: '-',
                'period_label' => ($item->start_date?->format('d/m/Y') ?? '∞') . ' s.d. ' . ($item->end_date?->format('d/m/Y') ?? '∞'),
                'is_active' => (bool) $item->is_active,
                'creator_name' => $item->creator?->name ?? 'Sistem',
            ])->values(),
            'summary' => $summary,
            'filters' => [
                'start_date' => $startDate ?? '',
                'end_date' => $endDate ?? '',
                'is_active' => $isActiveParam,
            ],
        ]);
    }

    public function activities(Request $request): InertiaResponse|Response
    {
        [$startDate, $endDate] = $this->resolveDates($request);
        $userId = (string) $request->query('user_id', '');
        $action = (string) $request->query('action', '');
        $module = (string) $request->query('module', '');

        $query = ActivityLog::query()
            ->tap(fn (Builder $q) => $this->applyCreatedAtRange($q, $startDate, $endDate))
            ->when($userId !== '', fn ($q) => $q->where('user_id', $userId))
            ->when($action !== '', fn ($q) => $q->where('action', $action))
            ->when($module !== '', fn ($q) => $q->where('module', $module));

        $users = User::orderBy('name')->get(['id', 'name']);
        $modules = ActivityLog::select('module')->distinct()->orderBy('module')->pluck('module')->values();

        if ($request->boolean('export_pdf')) {
            $items = $query->latest('created_at')->get();
            $data = compact('items', 'users', 'modules', 'startDate', 'endDate');
            $pdf = Pdf::loadView('admin.reports.pdf.activities', $data)->setPaper('a4', 'landscape');
            return $pdf->download('laporan-log-aktivitas-bapenda-' . now()->format('Ymd') . '.pdf');
        }

        $paginator = $query->latest('created_at')->paginate(25)->withQueryString();

        $activityItems = $paginator->getCollection()->map(fn (ActivityLog $item) => [
            'id' => $item->id,
            'created_at_label' => $item->created_at?->format('d/m/Y H:i:s') ?? '-',
            'user_name' => $item->user_name,
            'user_role' => $item->user_role,
            'action' => $item->action,
            'module' => $item->module,
            'description' => $item->description,
            'ip_address' => $item->ip_address,
        ])->values()->all();

        return Inertia::render('Admin/Reports/Activities', [
            'activityItems' => Inertia::merge(fn () => $activityItems),
            'activityMeta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'total' => $paginator->total(),
                'next_page' => $paginator->hasMorePages() ? $paginator->currentPage() + 1 : null,
            ],
            'users' => $users,
            'modules' => $modules,
            'filters' => [
                'start_date' => $startDate ?? '',
                'end_date' => $endDate ?? '',
                'user_id' => $userId,
                'action' => $action,
                'module' => $module,
            ],
        ]);
    }

    public function visits(Request $request): InertiaResponse|Response
    {
        [$validatedStart, $validatedEnd] = $this->resolveDates($request);
        $startDate = $request->has('start_date')
            ? $validatedStart
            : now()->subDays(13)->toDateString();
        $endDate = $request->has('end_date')
            ? $validatedEnd
            : now()->toDateString();

        $baseQuery = PageVisit::query()
            ->when($startDate, fn ($q) => $q->where('visit_date', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->where('visit_date', '<=', $endDate));

        $totalHits = (clone $baseQuery)->count();

        $totalUniqueVisitors = (int) (clone $baseQuery)
            ->select(DB::raw("COUNT(DISTINCT CONCAT(visit_date, '|', COALESCE(NULLIF(session_id, ''), ip_address))) as total"))
            ->value('total');

        $rawTrends = (clone $baseQuery)
            ->select(
                'visit_date',
                DB::raw('COUNT(*) as hits'),
                DB::raw("COUNT(DISTINCT COALESCE(NULLIF(session_id, ''), ip_address)) as unique_visitors")
            )
            ->groupBy('visit_date')
            ->orderBy('visit_date')
            ->get()
            ->keyBy(fn ($row) => Carbon::parse($row->visit_date)->toDateString());

        $startCarbon = Carbon::parse($startDate ?: now()->subDays(13)->toDateString())->startOfDay();
        $endCarbon = Carbon::parse($endDate ?: now()->toDateString())->startOfDay();
        if ($endCarbon->lt($startCarbon)) {
            $endCarbon = $startCarbon->copy();
        }

        $dailyTrends = collect();
        for ($cursor = $startCarbon->copy(); $cursor->lte($endCarbon); $cursor->addDay()) {
            $dateKey = $cursor->toDateString();
            $existing = $rawTrends->get($dateKey);
            $dailyTrends->push((object) [
                'visit_date' => $dateKey,
                'hits' => $existing ? (int) $existing->hits : 0,
                'unique_visitors' => $existing ? (int) $existing->unique_visitors : 0,
            ]);
        }

        $totalDays = max($startCarbon->diffInDays($endCarbon) + 1, 1);
        $avgHitsPerDay = round($totalHits / $totalDays, 1);
        $maxDailyHits = max((int) $dailyTrends->max('hits'), 1);

        $perPageStats = (clone $baseQuery)
            ->select(
                'url_path',
                DB::raw('MAX(page_title) as page_title'),
                DB::raw('COUNT(*) as total_hits'),
                DB::raw("COUNT(DISTINCT CONCAT(visit_date, '|', COALESCE(NULLIF(session_id, ''), ip_address))) as unique_visitors")
            )
            ->groupBy('url_path')
            ->orderByDesc('total_hits')
            ->get();

        $topPage = $perPageStats->first();

        if ($request->boolean('export_pdf')) {
            $data = compact(
                'startDate',
                'endDate',
                'totalHits',
                'totalUniqueVisitors',
                'avgHitsPerDay',
                'maxDailyHits',
                'topPage',
                'dailyTrends',
                'perPageStats'
            );
            $pdf = Pdf::loadView('admin.reports.pdf.visits', $data)->setPaper('a4', 'landscape');
            return $pdf->download('laporan-statistik-kunjungan-bapenda-' . now()->format('Ymd') . '.pdf');
        }

        return Inertia::render('Admin/Reports/Visits', [
            'startDate' => $startDate ?? '',
            'endDate' => $endDate ?? '',
            'totalHits' => $totalHits,
            'totalUniqueVisitors' => $totalUniqueVisitors,
            'avgHitsPerDay' => $avgHitsPerDay,
            'maxDailyHits' => $maxDailyHits,
            'topPage' => $topPage ? [
                'url_path' => $topPage->url_path,
                'page_title' => $topPage->page_title,
                'total_hits' => (int) $topPage->total_hits,
            ] : null,
            'dailyTrends' => $dailyTrends->map(fn ($day) => [
                'visit_date' => $day->visit_date,
                'short_date' => Carbon::parse($day->visit_date)->format('d/m'),
                'full_date' => Carbon::parse($day->visit_date)->format('d/m/Y'),
                'hits' => (int) $day->hits,
                'unique_visitors' => (int) $day->unique_visitors,
            ])->values(),
            'perPageStats' => $perPageStats->map(fn ($row) => [
                'url_path' => $row->url_path,
                'page_title' => $row->page_title ?: '-',
                'total_hits' => (int) $row->total_hits,
                'unique_visitors' => (int) $row->unique_visitors,
            ])->values(),
        ]);
    }

    private function resolveDates(Request $request): array
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        return [
            $validated['start_date'] ?? null,
            $validated['end_date'] ?? null,
        ];
    }

    private function applyCreatedAtRange(Builder $query, ?string $startDate, ?string $endDate): void
    {
        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
            ]);
            return;
        }

        if ($startDate) {
            $query->where('created_at', '>=', Carbon::parse($startDate)->startOfDay());
        }

        if ($endDate) {
            $query->where('created_at', '<=', Carbon::parse($endDate)->endOfDay());
        }
    }
}
