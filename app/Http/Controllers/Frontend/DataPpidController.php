<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\InfoPage;
use Illuminate\View\View;

class DataPpidController extends Controller
{
    public function showData(string $slug): View
    {
        return $this->renderSectionPage('data', $slug, 'frontend.data.show', 'Data & Layanan Informasi');
    }

    public function showPpid(string $slug): View
    {
        return $this->renderSectionPage('ppid', $slug, 'frontend.ppid.show', 'PPID Pelaksana');
    }

    private function renderSectionPage(string $section, string $slug, string $viewName, string $sectionLabel): View
    {
        $pages = InfoPage::aktif()->section($section)->get();
        $page = $pages->firstWhere('slug', $slug);

        if (! $page) {
            abort(404);
        }

        return view($viewName, [
            'page' => $page,
            'pages' => $pages,
            'section' => $section,
            'sectionLabel' => $sectionLabel,
        ]);
    }
}
