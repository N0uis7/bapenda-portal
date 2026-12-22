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
use Illuminate\View\View;

class ReportController extends Controller
{
    public function news(Request $request): View|Response
    {
        [$startDate, $endDate] = $this->resolveDates($request);

        $query = News::with(['category', 'author'])
            ->tap(fn (Builder $q) => $this->applyCreatedAtRange($q, $startDate, $endDate))
            ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->category_id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status));

        $items = $query->latest('published_at')->latest('created_at')->get();

        $summaryByCategory = $items->groupBy(fn ($n) => $n->category?->name ?? 'Tanpa Kategori')
            ->map(fn ($group, $catName) => [
                'category' => $catName,
                'total' => $group->count(),
                'published' => $group->where('status', 'published')->count(),
                'draft' => $group->where('status', 'draft')->count(),
            ])->values();

        $categories = Category::orderBy('name')->get();

        $data = compact('items', 'summaryByCategory', 'categories', 'startDate', 'endDate');

        if ($request->boolean('export_pdf')) {
            $pdf = Pdf::loadView('admin.reports.pdf.news', $data)->setPaper('a4', 'landscape');
            return $pdf->download('laporan-publikasi-berita-bapenda-' . now()->format('Ymd') . '.pdf');
        }

        return view('admin.reports.news', $data);
    }

    public function complaints(Request $request): View|Response
    {
        [$startDate, $endDate] = $this->resolveDates($request);

        $query = Complaint::with(['uppd', 'responder'])
            ->tap(fn (Builder $q) => $this->applyCreatedAtRange($q, $startDate, $endDate))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->type));

        $items = $query->latest()->get();

        $summary = [
            'total' => $items->count(),
            'baru' => $items->where('status', 'Baru')->count(),
            'diproses' => $items->where('status', 'Diproses')->count(),
            'selesai' => $items->where('status', 'Selesai')->count(),
        ];

        $data = compact('items', 'summary', 'startDate', 'endDate');

        if ($request->boolean('export_pdf')) {
            $pdf = Pdf::loadView('admin.reports.pdf.complaints', $data)->setPaper('a4', 'landscape');
            return $pdf->download('laporan-pengaduan-publik-bapenda-' . now()->format('Ymd') . '.pdf');
        }

        return view('admin.reports.complaints', $data);
    }

    public function uppds(Request $request): View|Response
    {
        [$startDate, $endDate] = $this->resolveDates($request);

        $query = Uppd::query()
            ->tap(fn (Builder $q) => $this->applyCreatedAtRange($q, $startDate, $endDate))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('regency'), fn ($q) => $q->where('regency', $request->regency));

        $items = $query->orderBy('name')->get();
        $regencies = Uppd::select('regency')->distinct()->orderBy('regency')->pluck('regency');

        $data = compact('items', 'regencies', 'startDate', 'endDate');

        if ($request->boolean('export_pdf')) {
            $pdf = Pdf::loadView('admin.reports.pdf.uppds', $data)->setPaper('a4', 'landscape');
            return $pdf->download('laporan-direktori-uppd-bapenda-' . now()->format('Ymd') . '.pdf');
        }

        return view('admin.reports.uppds', $data);
    }

    public function banners(Request $request): View|Response
    {
        [$startDate, $endDate] = $this->resolveDates($request);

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
            ->when($request->filled('is_active') && $request->is_active !== '', fn ($q) => $q->where('is_active', $request->boolean('is_active')));

        $items = $query->orderBy('sort_order')->get();

        $summary = [
            'total' => $items->count(),
            'aktif' => $items->where('is_active', true)->count(),
            'nonaktif' => $items->where('is_active', false)->count(),
        ];

        $data = compact('items', 'summary', 'startDate', 'endDate');

        if ($request->boolean('export_pdf')) {
            $pdf = Pdf::loadView('admin.reports.pdf.banners', $data)->setPaper('a4', 'landscape');
            return $pdf->download('laporan-inventaris-banner-bapenda-' . now()->format('Ymd') . '.pdf');
        }

        return view('admin.reports.banners', $data);
    }

    public function activities(Request $request): View|Response
    {
        [$startDate, $endDate] = $this->resolveDates($request);

        $query = ActivityLog::query()
            ->tap(fn (Builder $q) => $this->applyCreatedAtRange($q, $startDate, $endDate))
            ->when($request->filled('user_id'), fn ($q) => $q->where('user_id', $request->user_id))
            ->when($request->filled('action'), fn ($q) => $q->where('action', $request->action))
            ->when($request->filled('module'), fn ($q) => $q->where('module', $request->module));

        $items = $query->latest('created_at')->get();
        $users = User::orderBy('name')->get();
        $modules = ActivityLog::select('module')->distinct()->orderBy('module')->pluck('module');

        $data = compact('items', 'users', 'modules', 'startDate', 'endDate');

        if ($request->boolean('export_pdf')) {
            $pdf = Pdf::loadView('admin.reports.pdf.activities', $data)->setPaper('a4', 'landscape');
            return $pdf->download('laporan-log-aktivitas-bapenda-' . now()->format('Ymd') . '.pdf');
        }

        return view('admin.reports.activities', $data);
    }

    public function visits(Request $request): View|Response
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

        if ($request->boolean('export_pdf')) {
            $pdf = Pdf::loadView('admin.reports.pdf.visits', $data)->setPaper('a4', 'landscape');
            return $pdf->download('laporan-statistik-kunjungan-bapenda-' . now()->format('Ymd') . '.pdf');
        }

        return view('admin.reports.visits', $data);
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
