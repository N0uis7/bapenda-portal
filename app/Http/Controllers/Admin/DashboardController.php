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
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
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

        $recentComplaints = Complaint::with('uppd')->latest()->take(5)->get();
        $recentLogs = ActivityLog::latest('created_at')->take(8)->get();

        return view('admin.dashboard', compact('stats', 'visitorStats', 'recentComplaints', 'recentLogs'));
    }
}
