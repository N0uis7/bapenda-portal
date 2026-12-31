<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ProfilePage;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

class ProfilController extends Controller
{
    public function strukturOrganisasi(): Response
    {
        $page = ProfilePage::where('slug', 'struktur-organisasi')->firstOrFail();
        $rawUnits = $page->data['units'] ?? [];

        $units = array_map(function (array $unit): array {
            $routeName = $unit['route_name'] ?? null;
            $unit['route'] = ($routeName && Route::has($routeName))
                ? route($routeName)
                : ($unit['route'] ?? null);
            return $unit;
        }, $rawUnits);

        return Inertia::render('Frontend/Profil/StrukturOrganisasi', [
            'baganImage' => $page->featured_image_url ?: asset('images/profil/struktur_organisasi-Bagan-Bapenda.jpg'),
            'units' => $units,
        ]);
    }

    public function tupoksi(): Response
    {
        $page = ProfilePage::where('slug', 'tupoksi')->firstOrFail();
        $data = $page->data ?? [];

        return Inertia::render('Frontend/Profil/Tupoksi', [
            'tugasPokok' => (string) ($data['tugas_pokok'] ?? ''),
            'uraianTugas' => array_values($data['uraian_tugas'] ?? []),
            'fungsi' => array_values($data['fungsi'] ?? []),
        ]);
    }

    public function kepalaBapenda(): Response
    {
        $page = ProfilePage::where('slug', 'kepala-bapenda')->firstOrFail();
        $data = $page->data ?? [];

        $leader = [
            'name' => (string) ($data['name'] ?? ''),
            'position' => (string) ($data['position'] ?? 'Kepala Badan Pendapatan Daerah Provinsi Kalimantan Selatan'),
            'title' => (string) ($data['position'] ?? 'Kepala Badan Pendapatan Daerah Provinsi Kalimantan Selatan'),
            'tenure' => (string) ($data['tenure'] ?? ''),
            'nip' => (string) ($data['nip'] ?? ''),
            'rank' => (string) ($data['rank'] ?? ''),
            'photo' => $page->featured_image_url,
            'bio' => (string) ($data['bio'] ?? ''),
            'tugas_pokok' => (string) ($data['tugas_pokok'] ?? ''),
            'uraian_tugas' => array_values($data['uraian_tugas'] ?? []),
            'fungsi' => array_values($data['fungsi'] ?? []),
        ];

        return Inertia::render('Frontend/Profil/KepalaBapenda', compact('leader'));
    }

    public function sekretariat(): Response
    {
        return $this->renderUnit('sekretariat');
    }

    public function bidangPppd(): Response
    {
        return $this->renderUnit('bidang-pppd');
    }

    public function bidangPpd(): Response
    {
        return $this->renderUnit('bidang-ppd');
    }

    public function bidangIpsipd(): Response
    {
        return $this->renderUnit('bidang-ipsipd');
    }

    private function renderUnit(string $slug): Response
    {
        $page = ProfilePage::where('slug', $slug)->firstOrFail();
        $data = $page->data ?? [];
        $head = $data['head'] ?? [];
        $headPhoto = $head['photo'] ?? $page->featured_image;

        $subUnits = array_map(function (array $sub): array {
            $sub['photo'] = ProfilePage::resolvePhotoUrl($sub['photo'] ?? null);
            $sub['uraian_tugas'] = array_values($sub['uraian_tugas'] ?? []);
            return $sub;
        }, $data['sub_units'] ?? []);

        $unit = [
            'breadcrumb' => (string) ($data['breadcrumb'] ?? $page->title),
            'page_title' => $page->title,
            'subtitle' => (string) ($page->subtitle ?? ''),
            'head' => [
                'name' => (string) ($head['name'] ?? ''),
                'role' => (string) ($head['role'] ?? ''),
                'photo' => ProfilePage::resolvePhotoUrl($headPhoto),
                'tugas_pokok' => (string) ($head['tugas_pokok'] ?? ''),
                'uraian_tugas' => array_values($head['uraian_tugas'] ?? []),
                'fungsi' => array_values($head['fungsi'] ?? []),
            ],
            'sub_units' => $subUnits,
        ];

        return Inertia::render('Frontend/Profil/Unit', compact('unit'));
    }
}
