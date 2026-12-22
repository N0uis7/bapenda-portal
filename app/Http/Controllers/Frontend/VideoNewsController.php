<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\VideoNews;
use Illuminate\View\View;

class VideoNewsController extends Controller
{
    public function index(): View
    {
        $videos = VideoNews::published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();

        return view('frontend.video-news.index', compact('videos'));
    }
}
