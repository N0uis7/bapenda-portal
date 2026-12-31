<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class LayananSamsatController extends Controller
{
    public function show(string $slug): Response
    {
        $services = $this->getServicesData();

        if (! isset($services[$slug])) {
            abort(404);
        }

        $service = $services[$slug];

        return Inertia::render('Frontend/LayananSamsat/Show', [
            'service' => $service,
            'services' => array_values($services),
        ]);
    }

    public function getServicesData(): array
    {
        $jsonPath = database_path('data/layanan_samsat.json');
        if (! is_file($jsonPath)) {
            return [];
        }

        $decoded = json_decode((string) file_get_contents($jsonPath), true);
        if (! is_array($decoded)) {
            return [];
        }

        $meta = [
            'pelayanan-kesamsatan' => [
                'icon' => 'bi bi-building-check',
                'subtitle' => 'Registrasi kendaraan, pembayaran PKB, BBNKB, dan SWDKLLJ terintegrasi.',
                'callout_type' => 'Dasar Hukum',
                'callout_icon' => 'bi bi-journal-bookmark-fill',
                'callout_text' => 'Peraturan Presiden Republik Indonesia Nomor 5 Tahun 2015 tentang Penyelenggaraan Sistem Administrasi Manunggal Satu Atap Kendaraan Bermotor (Pasal 1 Bab 1).',
                'summary' => 'Sistem Administrasi Manunggal Satu Atap (Samsat) merupakan rangkaian kegiatan pelayanan publik yang dilaksanakan secara terintegrasi dan terkoordinasi dalam Kantor Bersama Samsat.',
                'ketentuan' => [
                    'Penyelenggaraan Registrasi dan Identifikasi Kendaraan Bermotor.',
                    'Pembayaran Pajak Kendaraan Bermotor (PKB).',
                    'Pembayaran Bea Balik Nama Kendaraan Bermotor (BBNKB).',
                    'Pembayaran Sumbangan Wajib Dana Kecelakaan Lalu Lintas dan Angkutan Jalan (SWDKLLJ).',
                ],
            ],
            'samsat-pembantu' => [
                'icon' => 'bi bi-house-door',
                'subtitle' => 'Pelayanan jemput pajak di desa dan wilayah jauh dari Samsat induk.',
                'callout_type' => 'Fokus Layanan',
                'callout_icon' => 'bi bi-geo-alt-fill',
                'callout_text' => 'Pelayanan jemput pajak di desa-desa tertentu yang berlokasi jauh dari kantor Samsat induk.',
                'summary' => 'Samsat Pembantu hadir di tingkat desa untuk mendekatkan akses pembayaran Pajak Kendaraan Bermotor bagi wajib pajak yang berada jauh dari kantor Samsat induk.',
                'ketentuan' => [
                    'Berlokasi di desa-desa tertentu di wilayah Provinsi Kalimantan Selatan.',
                    'Memudahkan wajib pajak melakukan pembayaran PKB tanpa harus datang ke kantor Samsat induk.',
                ],
            ],
            'samsat-keliling' => [
                'icon' => 'bi bi-truck',
                'subtitle' => 'Layanan unit keliling untuk memudahkan pembayaran pajak tahunan.',
                'callout_type' => 'Fokus Layanan',
                'callout_icon' => 'bi bi-truck',
                'callout_text' => 'Unit pelayanan bergerak untuk menjangkau wajib pajak yang tinggal jauh dari pusat kota dan kantor Samsat.',
                'summary' => 'Samsat Keliling diselenggarakan untuk memudahkan masyarakat yang bertempat tinggal jauh dari kota dan kantor pelayanan Samsat dalam menunaikan kewajiban pajaknya.',
                'ketentuan' => [
                    'Menyediakan layanan pembayaran pajak kendaraan secara bergerak di titik lokasi strategis.',
                    'Ditujukan bagi wajib pajak yang berada jauh dari kantor Samsat induk.',
                ],
            ],
            'samsat-mall-pelayanan-publik' => [
                'icon' => 'bi bi-shop',
                'subtitle' => 'Loket pembayaran PKB dan pengesahan STNK tahunan di MPP kabupaten/kota.',
                'callout_type' => 'Fokus Layanan',
                'callout_icon' => 'bi bi-building',
                'callout_text' => 'Pelayanan administrasi publik terintegrasi di Mall Pelayanan Publik (MPP) pada beberapa kabupaten/kota di Provinsi Kalimantan Selatan.',
                'summary' => 'Bapenda Provinsi Kalimantan Selatan melalui UPPD/Samsat hadir di Mall Pelayanan Publik yang mengintegrasikan layanan pusat, daerah, serta BUMN/BUMD.',
                'ketentuan' => [
                    'Melayani pembayaran Pajak Kendaraan Bermotor (PKB).',
                    'Melayani pengesahan STNK 1 tahunan baik secara reguler maupun online dalam daerah Provinsi Kalimantan Selatan.',
                ],
            ],
            'warung-samsat-sore-malam' => [
                'icon' => 'bi bi-moon-stars',
                'subtitle' => 'Layanan pembayaran pajak kendaraan bermotor pada sore dan malam hari.',
                'callout_type' => 'Fokus Layanan',
                'callout_icon' => 'bi bi-clock-history',
                'callout_text' => 'Layanan pembayaran Pajak Kendaraan Bermotor di luar jam kerja reguler Samsat (sore dan malam hari).',
                'summary' => 'Warung Samsat Sore-Malam (Sorelam) mempermudah wajib pajak melakukan pembayaran pajak kendaraan karena tetap melayani pada sore hingga malam hari.',
                'ketentuan' => [
                    'Beroperasi di luar jam kerja kantor Samsat reguler pada sore dan malam hari.',
                    'Melayani pembayaran Pajak Kendaraan Bermotor (PKB).',
                ],
            ],
            'samsat-antar-jemput' => [
                'icon' => 'bi bi-telephone-outbound',
                'subtitle' => 'Layanan jemput antar berkas pajak langsung ke lokasi wajib pajak.',
                'callout_type' => 'Fokus Layanan',
                'callout_icon' => 'bi bi-telephone-inbound-fill',
                'callout_text' => 'Layanan unggulan UPPD Kotabaru dan UPPD Banjarmasin I untuk jemput antar berkas pajak langsung ke rumah wajib pajak.',
                'summary' => 'Wajib pajak cukup menghubungi kantor layanan Samsat melalui telepon, dan petugas dengan unit motor operasional siap mengambil serta mengantarkan STNK ke lokasi wajib pajak.',
                'ketentuan' => [
                    'Permintaan layanan dilakukan via telepon langsung ke kantor layanan Samsat terkait.',
                    'Petugas menjemput berkas ke alamat wajib pajak tanpa perlu datang ke kantor induk.',
                    'Ditujukan untuk memudahkan masyarakat yang tidak sempat keluar rumah dalam mengurus pajak daerah.',
                ],
            ],
            'galuh-samsat' => [
                'icon' => 'bi bi-person-badge',
                'subtitle' => 'Perpanjangan pajak 1 tahun seluruh Kalsel oleh petugas khusus perempuan.',
                'callout_type' => 'Fokus Layanan',
                'callout_icon' => 'bi bi-person-check-fill',
                'callout_text' => 'Layanan perpanjangan pajak 1 tahun untuk seluruh wilayah Kalimantan Selatan dengan petugas khusus perempuan.',
                'summary' => 'Galuh Samsat mempermudah wajib pajak dalam mengurus pengesahan pajak kendaraan tahunan lintas wilayah Kalimantan Selatan dengan pelayanan ramah dari petugas khusus perempuan.',
                'ketentuan' => [
                    'Melayani perpanjangan pajak kendaraan 1 tahun untuk seluruh wilayah Provinsi Kalimantan Selatan.',
                    'Dilayani oleh petugas pemberi layanan khusus perempuan.',
                ],
            ],
            'kedai-samsat' => [
                'icon' => 'bi bi-shop-window',
                'subtitle' => 'Layanan perpanjangan pajak 1 tahun pada sore atau malam hari.',
                'callout_type' => 'Fokus Layanan',
                'callout_icon' => 'bi bi-moon-stars-fill',
                'callout_text' => 'Layanan perpanjangan pajak 1 tahun untuk seluruh wilayah Kalimantan Selatan yang beroperasi pada sore atau malam hari.',
                'summary' => 'Kedai Samsat hadir untuk mempermudah wajib pajak melakukan pembayaran dan perpanjangan pajak kendaraan 1 tahun pada waktu sore maupun malam hari.',
                'ketentuan' => [
                    'Melayani perpanjangan pajak kendaraan 1 tahun untuk seluruh wilayah Provinsi Kalimantan Selatan.',
                    'Tersedia pada jam layanan sore atau malam hari.',
                ],
            ],
        ];

        $services = [];

        foreach ($meta as $slug => $info) {
            if (! isset($decoded[$slug]) || ! is_array($decoded[$slug])) {
                continue;
            }

            $entry = $decoded[$slug];
            $paragraphs = [];
            $requirements = [];

            foreach ($entry['konten'] ?? [] as $block) {
                $tag = strtolower((string) ($block['tag'] ?? ''));
                $text = trim(preg_replace('/\s+/u', ' ', str_replace("\xc2\xa0", ' ', (string) ($block['isi'] ?? ''))));
                if ($text === '') {
                    continue;
                }

                if ($tag === 'p') {
                    $paragraphs[] = $text;
                } elseif ($tag === 'li') {
                    $requirements[] = $text;
                }
            }

            $heroImage = null;
            $images = [];
            $infographics = [];
            $documentationImages = [];
            foreach ($entry['gambar'] ?? [] as $idx => $url) {
                $path = parse_url((string) $url, PHP_URL_PATH) ?: '';
                $origName = urldecode(basename($path));
                $localName = sprintf('%s-%02d-%s', $slug, $idx + 1, $origName);
                $localPath = public_path('images/layanan-samsat/' . $localName);

                $src = is_file($localPath)
                    ? asset('images/layanan-samsat/' . $localName)
                    : (string) $url;

                $item = [
                    'src' => $src,
                    'title' => $this->formatImageTitle($origName, $entry['nama'] ?? 'Layanan Samsat', $idx + 1),
                ];

                if ($idx === 0) {
                    $heroImage = $item;
                    continue;
                }

                $images[] = $item;

                if ($this->isInfographicFilename($origName)) {
                    $infographics[] = $item;
                } else {
                    $documentationImages[] = $item;
                }
            }

            $services[$slug] = [
                'slug' => $slug,
                'name' => (string) ($entry['nama'] ?? Str::title(str_replace('-', ' ', $slug))),
                'url' => (string) ($entry['url'] ?? ''),
                'icon' => $info['icon'],
                'subtitle' => $info['subtitle'],
                'callout_type' => $info['callout_type'],
                'callout_icon' => $info['callout_icon'],
                'callout_text' => $info['callout_text'],
                'summary' => $info['summary'],
                'ketentuan' => $info['ketentuan'],
                'paragraphs' => $paragraphs,
                'requirements' => $requirements,
                'tabel' => is_array($entry['tabel'] ?? null) ? $entry['tabel'] : [],
                'dokumen' => is_array($entry['dokumen'] ?? null) ? $entry['dokumen'] : [],
                'hero_image' => $heroImage,
                'images' => $images,
                'infographics' => $infographics,
                'documentation_images' => $documentationImages,
            ];
        }

        return $services;
    }

    private function isInfographicFilename(string $filename): bool
    {
        return (bool) preg_match('/(persyaratan|infografis|alur|maklumat)/i', $filename);
    }

    private function formatImageTitle(string $filename, string $serviceName, int $index): string
    {
        if (str_contains($filename, '307657368_411057934525349_5281672409758373700_n')) {
            return 'Gedung UPPD Samsat Rantau';
        }

        $base = pathinfo($filename, PATHINFO_FILENAME);
        $base = preg_replace('/-\d+x\d+$/', '', $base);
        $base = str_replace(['_-_', '_', '-'], [' / ', ' ', ' '], $base);
        $base = trim(preg_replace('/\s+/', ' ', $base));

        if ($base === '' || preg_match('/^(WhatsApp Image|\d{8,}|[0-9_]+)$/i', $base)) {
            return $serviceName . ' - Dokumentasi ' . $index;
        }

        $title = Str::title(Str::lower($base));

        return str_replace(
            ['Stnk', 'Bbn', 'Nopol', 'Ranmor', 'Bjm1', 'Brbfto1', 'Mtp', 'Ktb'],
            ['STNK', 'BBN', 'Nopol', 'Ranmor', 'Banjarmasin I', 'Barabai', 'Martapura', 'Kotabaru'],
            $title
        );
    }
}
