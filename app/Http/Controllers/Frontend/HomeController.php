<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Service;
use App\Models\Uppd;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $banners = Banner::active()->get();
        $totalServices = Service::active()->count();
        $latestNews = News::with(['category', 'author'])
            ->published()
            ->latest('published_at')
            ->take(6)
            ->get();
        $galleries = Gallery::active()->latest('event_date')->get();
        $uppds = Uppd::aktif()->orderBy('name')->take(6)->get();
        $totalUppd = Uppd::aktif()->count();

        return view('frontend.home', compact(
            'banners',
            'totalServices',
            'latestNews',
            'galleries',
            'uppds',
            'totalUppd'
        ));
    }
}
