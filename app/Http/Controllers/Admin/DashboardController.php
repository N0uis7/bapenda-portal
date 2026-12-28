<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Banner;
use App\Models\Complaint;
use App\Models\Gallery;
use App\Models\News;
use App\Models\PageVisit;
use App\Models\Uppd;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $stats = [
            'news_total' => News::count(),
            'news_published' => News::where('status', 'published')->count(),
            'banners_active' => Banner::where('is_active', true)->count(),
            'galleries_total' => Gallery::count(),
            'uppds_active' => Uppd::where('status', 'aktif')->count(),
            'complaints_baru' => Complaint::where('status', 'Baru')->count(),
            'complaints_diproses' => Complaint::where('status', 'Diproses')->count(),
            'complaints_selesai' => Complaint::where('status', 'Selesai')->count(),
        ];

        $visitorStats = Schema::hasTable('page_visits')
            ? PageVisit::getSummaryStats()
            : ['today_visitors' => 0, 'total_visitors' => 0, 'total_hits' => 0];

        $recentComplaints = Complaint::with('uppd')->latest()->take(5)->get()->map(fn (Complaint $c) => [
            'id' => $c->id,
            'ticket_number' => $c->ticket_number,
            'reporter_name' => $c->reporter_name,
            'subject' => $c->subject,
            'status' => $c->status,
        ])->values();

        $recentLogs = ActivityLog::latest('created_at')->take(8)->get()->map(fn (ActivityLog $log) => [
            'id' => $log->id,
            'user_name' => $log->user_name,
            'action' => $log->action,
            'module' => $log->module,
            'description' => $log->description,
            'created_at_human' => $log->created_at?->diffForHumans() ?? '-',
        ])->values();

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'visitorStats' => $visitorStats,
            'recentComplaints' => $recentComplaints,
            'recentLogs' => $recentLogs,
            'todayLabel' => now()->translatedFormat('d M Y'),
        ]);
    }
}
