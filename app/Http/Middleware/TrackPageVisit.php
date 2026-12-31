<?php

namespace App\Http\Middleware;

use App\Models\PageVisit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPageVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $userAgent = (string) $request->userAgent();
        $isInertiaNavigation = $request->hasHeader('X-Inertia')
            && ! $request->hasHeader('X-Inertia-Partial-Data');

        // Only record HTTP 200 human public GET page requests (exclude bots, non-Inertia AJAX/JSON, partial/pagination reloads, admin, login, and assets)
        if (
            ! $request->isMethod('GET') ||
            (! $isInertiaNavigation && ($request->ajax() || $request->expectsJson())) ||
            $request->hasHeader('X-Inertia-Partial-Data') ||
            (int) $request->query('page', 1) > 1 ||
            $request->is('admin', 'admin/*', 'login', 'logout', 'storage/*', 'assets/*') ||
            $response->getStatusCode() !== 200 ||
            $this->isBotUserAgent($userAgent)
        ) {
            return $response;
        }

        $path = '/' . ltrim($request->path(), '/');
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        PageVisit::create([
            'ip_address' => $request->ip(),
            'session_id' => $request->hasSession() ? $request->session()->getId() : null,
            'url_path' => $path,
            'page_title' => $this->resolvePageTitle($request, $path),
            'user_agent' => substr($userAgent, 0, 500),
            'visit_date' => now()->toDateString(),
        ]);

        return $response;
    }

    private function isBotUserAgent(string $userAgent): bool
    {
        if (trim($userAgent) === '') {
            return true;
        }

        return (bool) preg_match(
            '/(bot|crawl|spider|slurp|mediapartners|adsbot|bingpreview|facebookexternalhit|facebot|whatsapp|telegrambot|twitterbot|linkedinbot|pinterest|curl|wget|python-requests|python-urllib|go-http-client|headless|phantomjs|lighthouse|pagespeed)/i',
            $userAgent
        );
    }

    private function resolvePageTitle(Request $request, string $path): string
    {
        $routeName = $request->route()?->getName();

        return match ($routeName) {
            'home' => 'Beranda Portal Bapenda Kalsel',
            'news.index' => 'Berita & Artikel Bapenda Kalsel',
            'news.show' => 'Detail Berita: ' . str_replace('-', ' ', ucfirst((string) $request->route('slug'))),
            'uppd.index' => 'Direktori UPPD / Samsat Kalimantan Selatan',
            'complaints.index' => 'Layanan Pengaduan & Permohonan Informasi Publik',
            default => 'Halaman Publik (' . $path . ')',
        };
    }
}