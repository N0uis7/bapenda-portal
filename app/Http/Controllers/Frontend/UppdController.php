<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Uppd;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class UppdController extends Controller
{
    public const UPPD_SLUG_MAP = [
        'banjarmasin-i' => ['code' => 'UPPD-BJM1', 'name' => 'UPPD Banjarmasin I', 'short' => 'Banjarmasin I', 'in_nav' => true],
        'banjarmasin-ii' => ['code' => 'UPPD-BJM2', 'name' => 'UPPD Banjarmasin II', 'short' => 'Banjarmasin II', 'in_nav' => true],
        'banjarbaru' => ['code' => 'UPPD-BJB', 'name' => 'UPPD Banjarbaru', 'short' => 'Banjarbaru', 'in_nav' => true],
        'martapura' => ['code' => 'UPPD-MTP', 'name' => 'UPPD Martapura', 'short' => 'Martapura', 'in_nav' => true],
        'kotabaru' => ['code' => 'UPPD-KTB', 'name' => 'UPPD Kotabaru', 'short' => 'Kotabaru', 'in_nav' => true],
        'pelaihari' => ['code' => 'UPPD-PLH', 'name' => 'UPPD Pelaihari', 'short' => 'Pelaihari', 'in_nav' => true],
        'marabahan' => ['code' => 'UPPD-MRB', 'name' => 'UPPD Marabahan', 'short' => 'Marabahan', 'in_nav' => true],
        'rantau' => ['code' => 'UPPD-RNT', 'name' => 'UPPD Rantau', 'short' => 'Rantau', 'in_nav' => true],
        'kandangan' => ['code' => 'UPPD-KDG', 'name' => 'UPPD Kandangan', 'short' => 'Kandangan', 'in_nav' => true],
        'barabai' => ['code' => 'UPPD-BRB', 'name' => 'UPPD Barabai', 'short' => 'Barabai', 'in_nav' => true],
        'paringin' => ['code' => 'UPPD-PRG', 'name' => 'UPPD Paringin', 'short' => 'Paringin', 'in_nav' => true],
        'batulicin' => ['code' => 'UPPD-BTL', 'name' => 'UPPD Samsat Batulicin', 'short' => 'Batulicin', 'in_nav' => false],
        'amuntai' => ['code' => 'UPPD-AMT', 'name' => 'UPPD Samsat Amuntai', 'short' => 'Amuntai', 'in_nav' => false],
        'tanjung' => ['code' => 'UPPD-TJG', 'name' => 'UPPD Samsat Tanjung', 'short' => 'Tanjung', 'in_nav' => false],
    ];

    public function index(Request $request): Response
    {
        $query = Uppd::aktif();
        $search = trim((string) $request->query('q', ''));
        $regency = trim((string) $request->query('regency', ''));

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('regency', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('services', 'like', "%{$search}%");
            });
        }

        if ($regency !== '') {
            $query->where('regency', $regency);
        }

        $codeToSlug = [];
        foreach (self::UPPD_SLUG_MAP as $slug => $meta) {
            $codeToSlug[$meta['code']] = $slug;
        }

        $uppds = $query->orderBy('name')->get()->map(fn (Uppd $u) => [
            'id' => $u->id,
            'code' => $u->code,
            'slug' => $codeToSlug[$u->code] ?? null,
            'name' => $u->name,
            'regency' => $u->regency,
            'address' => $u->address,
            'phone' => $u->phone,
            'email' => $u->email,
            'operational_hours' => $u->operational_hours,
            'services_array' => array_values($u->services_array),
            'google_maps_url' => $u->google_maps_url,
            'google_maps_embed_url' => $u->google_maps_embed_url,
        ])->values();

        $regencies = Uppd::aktif()->select('regency')->distinct()->orderBy('regency')->pluck('regency')->values();

        return Inertia::render('Frontend/Uppd/Index', [
            'uppds' => $uppds,
            'regencies' => $regencies,
            'filters' => [
                'q' => $search,
                'regency' => $regency,
            ],
        ]);
    }

    public function show(string $slug): Response
    {
        if (! isset(self::UPPD_SLUG_MAP[$slug])) {
            abort(404);
        }

        $allUnits = $this->getUppdUnitsData();
        $unit = $allUnits[$slug] ?? null;

        if (! $unit) {
            abort(404);
        }

        $uppdModel = Uppd::aktif()->where('code', self::UPPD_SLUG_MAP[$slug]['code'])->first();

        if ($uppdModel) {
            if ($uppdModel->maklumat_image_url) {
                array_unshift($unit['standar_pelayanan'], [
                    'src' => $uppdModel->maklumat_image_url,
                    'title' => 'Maklumat Pelayanan ' . $unit['name'],
                ]);
            }
            if ($uppdModel->layanan_unggulan_image_url) {
                array_unshift($unit['unggulan'], [
                    'src' => $uppdModel->layanan_unggulan_image_url,
                    'title' => 'Layanan Unggulan ' . $unit['name'],
                ]);
            }
            if ($uppdModel->sarana_prasarana_image_url) {
                array_unshift($unit['sarana_prasarana'], [
                    'src' => $uppdModel->sarana_prasarana_image_url,
                    'title' => 'Sarana Prasarana ' . $unit['name'],
                ]);
            }
        }

        return Inertia::render('Frontend/Uppd/Show', [
            'unit' => $unit,
            'allUnits' => array_values(array_map(fn ($u) => [
                'slug' => $u['slug'],
                'name' => $u['name'],
            ], $allUnits)),
            'uppdModel' => $uppdModel ? [
                'id' => $uppdModel->id,
                'code' => $uppdModel->code,
                'name' => $uppdModel->name,
                'regency' => $uppdModel->regency,
                'address' => $uppdModel->address,
                'phone' => $uppdModel->phone,
                'email' => $uppdModel->email,
                'operational_hours' => $uppdModel->operational_hours,
                'services_array' => array_values($uppdModel->services_array),
                'google_maps_url' => $uppdModel->google_maps_url,
                'google_maps_embed_url' => $uppdModel->google_maps_embed_url,
            ] : null,
        ]);
    }

    private function getUppdUnitsData(): array
    {
        $jsonPath = database_path('data/uppd_bapenda.json');
        $decoded = is_file($jsonPath)
            ? json_decode((string) file_get_contents($jsonPath), true)
            : [];

        if (! is_array($decoded)) {
            $decoded = [];
        }

        $detailPath = database_path('data/uppd_bapenda_detail.json');
        $detailDecoded = is_file($detailPath)
            ? json_decode((string) file_get_contents($detailPath), true)
            : [];

        if (! is_array($detailDecoded)) {
            $detailDecoded = [];
        }

        $units = [];

        foreach (self::UPPD_SLUG_MAP as $slug => $meta) {
            $entry = is_array($decoded[$slug] ?? null) ? $decoded[$slug] : [];
            $detail = is_array($detailDecoded[$slug] ?? null) ? $detailDecoded[$slug] : [];
            $unitName = (string) ($entry['nama'] ?? $meta['name']);

            $blocks = [];
            foreach ($entry['konten'] ?? [] as $block) {
                $tag = strtolower((string) ($block['tag'] ?? 'p'));
                $text = trim(preg_replace('/\s+/u', ' ', str_replace("\xc2\xa0", ' ', (string) ($block['isi'] ?? ''))));
                if ($text === '' || stripos($text, '[email protected]') !== false) {
                    continue;
                }

                $text = preg_replace('/^m(?=PETUGAS)/i', '', $text);

                if (preg_match('/^(Pejabat Struktural|Kepala\s+(?:UPPD|Sub Bagian|Seksi)|Plt\s*\.?\s*Kepala\s+(?:UPPD|Sub Bagian|Seksi)|Maklumat Pelayanan|Indeks Kepuasan Masyarakat|Layanan Unggulan|Sarana Prasarana|PAP|Pengaduan)/i', $text)) {
                    continue;
                }

                $blocks[] = [
                    'tag' => $tag,
                    'text' => $text,
                ];
            }

            // Build lookup from image URL -> image_box metadata (for Pejabat Struktural & Sarana Prasarana titles)
            $boxByUrl = [];
            $officials = [];
            $officialUrls = [];

            foreach ($detail['image_boxes'] ?? [] as $box) {
                $imgUrl = (string) ($box['img'] ?? '');
                $boxTitle = $this->cleanText((string) ($box['title'] ?? ''));
                $boxDesc = $this->cleanText((string) ($box['desc'] ?? ''));
                if ($imgUrl === '') {
                    continue;
                }

                $boxByUrl[$imgUrl] = ['title' => $boxTitle, 'desc' => $boxDesc];

                if ($boxDesc !== '') {
                    $officialUrls[] = $imgUrl;
                    $officials[] = [
                        'url' => $imgUrl,
                        'src' => $imgUrl,
                        'name' => $boxTitle !== '-' ? $boxTitle : 'Pejabat Struktural',
                        'role' => $boxDesc,
                        'title' => ($boxTitle !== '-' ? $boxTitle . ' - ' : '') . $boxDesc,
                    ];
                }
            }

            $officeImage = null;
            $standarPelayanan = [];
            $unggulan = [];
            $saranaPrasarana = [];

            // Resolve local paths for officials
            $officialIdxByUrl = [];
            foreach ($entry['gambar'] ?? [] as $idx => $url) {
                $path = parse_url((string) $url, PHP_URL_PATH) ?: '';
                $origName = urldecode(basename($path));
                $localName = sprintf('%s-%02d-%s', $slug, $idx + 1, $origName);
                $localPath = public_path('images/uppd/' . $localName);

                $src = is_file($localPath)
                    ? asset('images/uppd/' . $localName)
                    : (string) $url;

                $officialIdxByUrl[(string) $url] = $src;

                if ($idx === 0) {
                    $officeImage = [
                        'src' => $src,
                        'title' => 'Gedung Kantor ' . $unitName,
                    ];
                    continue;
                }

                // Skip official photos here (already handled in $officials)
                if (in_array((string) $url, $officialUrls, true)) {
                    continue;
                }

                $lowerName = strtolower($origName);
                $isStandarDoc = (bool) preg_match('/(maklumat|^mp-\d|ikm|indek|skm|alur|laporan-kajian|standar-pelayanan|pengaduanloket|fotopengaduan)/i', $lowerName);
                $isFacilityBox = isset($boxByUrl[(string) $url]) && $boxByUrl[(string) $url]['desc'] === '';
                $isSnapinsta = str_starts_with($lowerName, 'snapinsta');

                if ($isStandarDoc) {
                    $standarPelayanan[] = [
                        'src' => $src,
                        'title' => $this->formatStandarTitle($origName, $unitName),
                    ];
                    continue;
                }

                if (! $isFacilityBox && ! $isSnapinsta) {
                    $unggulan[] = [
                        'src' => $src,
                        'title' => $this->formatUnggulanTitle($slug, $origName, $unitName, count($unggulan) + 1),
                    ];
                    continue;
                }

                if ($isFacilityBox) {
                    $caption = ($boxByUrl[(string) $url]['title'] ?? '') !== ''
                        ? $boxByUrl[(string) $url]['title']
                        : $this->formatImageTitle($origName, $unitName, count($saranaPrasarana) + 1);

                    $saranaPrasarana[] = [
                        'src' => $src,
                        'title' => $caption,
                    ];
                }
            }

            foreach ($officials as &$off) {
                if (isset($officialIdxByUrl[$off['url']])) {
                    $off['src'] = $officialIdxByUrl[$off['url']];
                }
            }
            unset($off);

            $iframes = array_values(array_filter(is_array($entry['iframes'] ?? null) ? $entry['iframes'] : []));

            $units[$slug] = [
                'slug' => $slug,
                'code' => $meta['code'],
                'name' => $unitName,
                'short' => $meta['short'],
                'url' => (string) ($entry['url'] ?? ''),
                'office_image' => $officeImage,
                'officials' => $officials,
                'standar_pelayanan' => $standarPelayanan,
                'unggulan' => $unggulan,
                'blocks' => $blocks,
                'tabel' => is_array($entry['tabel'] ?? null) ? $entry['tabel'] : [],
                'sarana_prasarana' => $saranaPrasarana,
                'map_embed_url' => $iframes[0] ?? '',
            ];
        }

        return $units;
    }

    private function cleanText(string $text): string
    {
        $cleaned = str_replace(["\u{200B}", "\u{200C}", "\u{200D}", "\xEF\xBB\xBF", "\xc2\xa0"], ['', '', '', '', ' '], $text);

        return trim(preg_replace('/\s+/u', ' ', $cleaned));
    }

    private function formatStandarTitle(string $filename, string $unitName): string
    {
        $lower = strtolower($filename);

        if (preg_match('/(maklumat|^mp-\d)/', $lower)) {
            return 'Maklumat Pelayanan ' . $unitName;
        }
        if (str_contains($lower, 'alur-pap')) {
            return 'Alur Pelayanan Pajak Air Permukaan (PAP)';
        }
        if (str_contains($lower, 'pengaduanloket')) {
            return 'Alur Pengaduan Loket';
        }
        if (str_contains($lower, 'fotopengaduan')) {
            return 'Layanan Pengaduan ' . $unitName;
        }
        if (preg_match('/(ikm|indek|skm|laporan-kajian)/', $lower)) {
            if (preg_match('/(202[3-6])/', $lower, $m)) {
                return 'Indeks Kepuasan Masyarakat (IKM) ' . $m[1];
            }
            return 'Indeks Kepuasan Masyarakat (IKM)';
        }

        return 'Standar Pelayanan ' . $unitName;
    }

    private function formatUnggulanTitle(string $slug, string $filename, string $unitName, int $index): string
    {
        $base = pathinfo($filename, PATHINFO_FILENAME);
        $base = preg_replace('/-\d+x\d+$/', '', $base);
        $lower = strtolower($base);

        $perUnitMap = [
            'banjarmasin-ii' => [
                'samkel-1-mesjid-sabilal-muhtadin-' => 'Samsat Keliling I – Masjid Sabilal Muhtadin',
                'samkel-ii-asrama-phb' => 'Samsat Keliling II – Asrama PHB',
                '8-1' => 'Samsat Keliling III – Universitas Terbuka',
                '5-1' => 'Samsat Keliling IV – Dinas Perhubungan',
                '6-1' => 'Samsat Mall Pelayanan Publik',
                '1-2' => 'Samsat Drive Thru R2',
                '2-2' => 'Kedai Samsat',
                '3-2' => 'Galuh Samsat',
                '4-2' => 'Samsat Antar Jemput',
                '9-1' => 'E-Samsat / SIGNAL',
            ],
        ];

        if (isset($perUnitMap[$slug][$lower])) {
            return $perUnitMap[$slug][$lower];
        }

        $namedMap = [
            'galuh-samsat' => 'Galuh Samsat',
            'kedai-samsat' => 'Kedai Samsat',
            'esamsat' => 'E-Samsat / SIGNAL',
            'samsat-jemput-antar' => 'Samsat Jemput Antar',
            'samkelbjm' => 'Samsat Keliling Banjarmasin',
            'samsatketukpintu' => 'Samsat Ketuk Pintu',
            'sipmantap' => 'SIP MANTAP',
            'nananggaluh' => 'Nanang Galuh Samsat',
            'samkelkdg' => 'Samsat Keliling Kandangan',
            'fotobjb' => 'Layanan Samsat ' . $unitName,
            'fotoktb' => 'Layanan Samsat ' . $unitName,
            'fotokdg' => 'Layanan Samsat ' . $unitName,
            'fotokdg-1' => 'Layanan Lapangan ' . $unitName,
            'fotokdg-2' => 'Pelayanan Pajak ' . $unitName,
        ];

        if (isset($namedMap[$lower])) {
            return $namedMap[$lower];
        }

        $clean = trim(preg_replace('/\s+/', ' ', str_replace(['_', '-'], ' ', $base)));
        if ($clean === '' || preg_match('/^(\d+|\d+\s+\d+)$/', $clean)) {
            return 'Layanan Samsat ' . $unitName . ' #' . $index;
        }

        return Str::title(Str::lower($clean));
    }

    private function formatImageTitle(string $filename, string $unitName, int $index): string
    {
        $base = pathinfo($filename, PATHINFO_FILENAME);
        $base = preg_replace('/-\d+x\d+$/', '', $base);
        $base = str_replace(['_', '-'], ' ', $base);
        $base = trim(preg_replace('/\s+/', ' ', $base));

        if ($base === '' || preg_match('/^(\d+|\d+\s+\d+|WhatsApp Image.*|Snapinsta.*)$/i', $base)) {
            return $unitName . ' - Dokumentasi ' . $index;
        }

        $title = Str::title(Str::lower($base));

        return str_replace(['Uppd', 'Pkb', 'Bbnkb', 'Samkel', 'Ikm', 'Skm', 'Pap'], ['UPPD', 'PKB', 'BBNKB', 'Samsat Keliling', 'IKM', 'SKM', 'PAP'], $title);
    }
}
