<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $baseQuery = Service::active()->where('category', 'samsat');

        if ($search !== '') {
            $baseQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('detail_content', 'like', "%{$search}%");
            });
        }

        $samsatServices = $baseQuery->get()->values();

        return view('frontend.services.index', compact(
            'samsatServices',
            'search'
        ));
    }
}
