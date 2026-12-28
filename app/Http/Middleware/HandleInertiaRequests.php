<?php

namespace App\Http\Middleware;

use App\Http\Controllers\Frontend\UppdController;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();

        $uppdNav = [];
        foreach (UppdController::UPPD_SLUG_MAP as $slug => $meta) {
            if (! empty($meta['in_nav'])) {
                $uppdNav[] = [
                    'slug' => $slug,
                    'name' => $meta['name'],
                    'short' => $meta['short'],
                ];
            }
        }

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user ? [
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ] : null,
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'newComplaintsCount' => fn () => $user ? Complaint::where('status', 'Baru')->count() : 0,
            'uppdNav' => $uppdNav,
        ];
    }
}
