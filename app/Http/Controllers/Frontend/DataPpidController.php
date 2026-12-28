<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\InfoPage;
use Inertia\Inertia;
use Inertia\Response;

class DataPpidController extends Controller
{
    public function showData(string $slug): Response
    {
        return $this->renderSectionPage('data', $slug, 'Frontend/Data/Show', 'Data & Layanan Informasi');
    }

    public function showPpid(string $slug): Response
    {
        return $this->renderSectionPage('ppid', $slug, 'Frontend/Ppid/Show', 'PPID Pelaksana');
    }

    private function renderSectionPage(string $section, string $slug, string $component, string $sectionLabel): Response
    {
        $pages = InfoPage::aktif()->section($section)->get();
        $page = $pages->firstWhere('slug', $slug);

        if (! $page) {
            abort(404);
        }

        return Inertia::render($component, [
            'page' => [
                'id' => $page->id,
                'section' => $page->section,
                'slug' => $page->slug,
                'title' => $page->title,
                'subtitle' => $page->subtitle,
                'icon' => $page->icon,
                'content_blocks' => $page->content_blocks ?? [],
                'documents' => $page->documents ?? [],
                'tables' => $page->tables ?? [],
                'embeds' => $page->embeds ?? [],
                'resolved_images' => $page->resolved_images,
            ],
            'pages' => $pages->map(fn (InfoPage $item) => [
                'slug' => $item->slug,
                'title' => $item->title,
                'icon' => $item->icon,
            ])->values(),
            'section' => $section,
            'sectionLabel' => $sectionLabel,
        ]);
    }
}
