<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ServiceController extends Controller
{
    public function index(Request $request): Response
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

        $samsatServices = $baseQuery->get()->map(fn (Service $service) => [
            'id' => $service->id,
            'name' => $service->name,
            'slug' => $service->slug,
            'icon' => $service->icon,
            'short_description' => $service->short_description,
            'detail_content' => $service->detail_content,
            'detail_url' => $service->detail_url,
            'is_external_detail_url' => $service->is_external_detail_url,
        ])->values();

        return Inertia::render('Frontend/Services/Index', [
            'samsatServices' => $samsatServices,
            'search' => $search,
        ]);
    }
}
