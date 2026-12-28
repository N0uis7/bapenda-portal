<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class LayananPajakController extends Controller
{
    public function index(): Response
    {
        $services = $this->getServicesData();

        return Inertia::render('Frontend/LayananPajak/Index', [
            'services' => array_values($services),
        ]);
    }

    public function show(string $slug): Response
    {
        $services = $this->getServicesData();

        if (! isset($services[$slug])) {
            abort(404);
        }

        $service = $services[$slug];

        return Inertia::render('Frontend/LayananPajak/Show', [
            'service' => $service,
            'services' => array_values($services),
        ]);
    }

    private function getServicesData(): array
    {
        return [
            'alat-berat' => [
                'slug' => 'alat-berat',
                'route_name' => 'layanan_pajak.alat_berat',
                'pajak_route' => 'pajak.alat_berat',
                'short_name' => 'Pelayanan PAB',
                'name' => 'Pelayanan Pajak Alat Berat (PAB)',
                'icon' => 'bi bi-truck-flatbed',
                'menu_desc' => 'Ketentuan & alur pelayanan Pajak Alat Berat',
                'cover' => asset('images/layanan-pajak/pab-PAB-dan-PAB-1-1024x576.jpg'),
                'tarif_highlight' => '0,2% per 12 Bulan',
                'masa_pajak' => '12 bulan berturut-turut sejak kepemilikan/penguasaan sah',
                'dasar_hukum' => 'Peraturan Pemerintah (PP) Nomor 35 Tahun 2023 tentang Ketentuan Umum Pajak Daerah dan Retribusi Daerah dan Peraturan Daerah Provinsi Kalimantan Selatan Nomor 1 Tahun 2024 tentang Pajak Daerah dan Retribusi Daerah.',
                'deskripsi' => 'Menurut Peraturan Pemerintah (PP) Nomor 35 Tahun 2023 dan Peraturan Daerah Provinsi Kalimantan Selatan Nomor 1 Tahun 2024, Pajak Alat Berat adalah iuran wajib dan/atau kontribusi wajib kepada daerah yang terutang oleh orang pribadi atau badan yang bersifat memaksa berdasarkan undang-undang, dengan tidak mendapatkan imbalan secara langsung dan digunakan untuk membiayai penyelenggaraan Pemerintahan Daerah dan pembangunan daerah.',
                'objek' => 'Kepemilikan dan/atau penguasaan Alat Berat yang digunakan di wilayah Provinsi Kalimantan Selatan.',
                'pengecualian' => [
                    'Alat Berat yang dimiliki dan/atau dikuasai Pemerintah, Pemerintah Daerah, dan TNI/Polri;',
                    'Alat Berat yang dimiliki dan/atau dikuasai kedutaan, konsulat, perwakilan negara asing dengan asas timbal balik, serta lembaga internasional yang memperoleh fasilitas pembebasan pajak.',
                ],
                'infografis' => [
                    [
                        'src' => asset('images/layanan-pajak/pab-PAB-dan-PAB-1-1024x576.jpg'),
                        'title' => 'Pengenalan Pelayanan Pajak Alat Berat (Bagian 1)',
                    ],
                    [
                        'src' => asset('images/layanan-pajak/pab-PAB-dan-PAB-1024x576.jpg'),
                        'title' => 'Pengenalan Pelayanan Pajak Alat Berat (Bagian 2)',
                    ],
                    [
                        'src' => asset('images/layanan-pajak/pab-1-1024x576.jpg'),
                        'title' => 'Panduan Pelayanan Pajak Alat Berat - Slide 1',
                    ],
                    [
                        'src' => asset('images/layanan-pajak/pab-2-1024x576.jpg'),
                        'title' => 'Panduan Pelayanan Pajak Alat Berat - Slide 2',
                    ],
                    [
                        'src' => asset('images/layanan-pajak/pab-3-1024x576.jpg'),
                        'title' => 'Panduan Pelayanan Pajak Alat Berat - Slide 3',
                    ],
                    [
                        'src' => asset('images/layanan-pajak/pab-4-1024x576.jpg'),
                        'title' => 'Panduan Pelayanan Pajak Alat Berat - Slide 4',
                    ],
                ],
            ],
            'air-permukaan' => [
                'slug' => 'air-permukaan',
                'route_name' => 'layanan_pajak.air_permukaan',
                'pajak_route' => 'pajak.air_permukaan',
                'short_name' => 'Pelayanan PAP',
                'name' => 'Pelayanan Pajak Air Permukaan (PAP)',
                'icon' => 'bi bi-droplet-half',
                'menu_desc' => 'Ketentuan & alur pelayanan Pajak Air Permukaan',
                'cover' => asset('images/layanan-pajak/pap-5-1024x576.jpg'),
                'tarif_highlight' => '10% dari Nilai Perolehan Air Permukaan',
                'masa_pajak' => '1 (satu) bulan kalender',
                'dasar_hukum' => 'Undang-Undang Nomor 1 Tahun 2022 tentang HKPD, PP Nomor 35 Tahun 2023, dan Peraturan Daerah Provinsi Kalimantan Selatan Nomor 1 Tahun 2024 tentang Pajak Daerah dan Retribusi Daerah.',
                'deskripsi' => 'Objek Pajak Air Permukaan adalah pengambilan dan/atau pemanfaatan Air Permukaan oleh orang pribadi atau Badan di wilayah Provinsi Kalimantan Selatan.',
                'objek' => 'Pengambilan dan/atau pemanfaatan Air Permukaan untuk keperluan usaha, industri, dan pemanfaatan lainnya.',
                'pengecualian' => [
                    'Keperluan dasar rumah tangga;',
                    'Pengairan pertanian rakyat;',
                    'Perikanan rakyat;',
                    'Keperluan keagamaan; dan',
                    'Kegiatan yang mengambil dan memanfaatkan air laut baik yang berada di lautan dan/atau di daratan (air payau).',
                ],
                'infografis' => [
                    [
                        'src' => asset('images/layanan-pajak/pap-5-1024x576.jpg'),
                        'title' => 'Panduan Pelayanan Pajak Air Permukaan - Slide 1',
                    ],
                    [
                        'src' => asset('images/layanan-pajak/pap-6-1024x576.jpg'),
                        'title' => 'Panduan Pelayanan Pajak Air Permukaan - Slide 2',
                    ],
                    [
                        'src' => asset('images/layanan-pajak/pap-7-1024x576.jpg'),
                        'title' => 'Panduan Pelayanan Pajak Air Permukaan - Slide 3',
                    ],
                    [
                        'src' => asset('images/layanan-pajak/pap-8-1024x576.jpg'),
                        'title' => 'Panduan Pelayanan Pajak Air Permukaan - Slide 4',
                    ],
                    [
                        'src' => asset('images/layanan-pajak/pap-shutterstock_725506729-1024x683.jpg'),
                        'title' => 'Ilustrasi Pemanfaatan Sumber Daya Air Permukaan',
                    ],
                    [
                        'src' => asset('images/layanan-pajak/pap-Lake_Kinney_mit_Mount_Whitehorn-1024x678.jpg'),
                        'title' => 'Ilustrasi Ekosistem Air Permukaan',
                    ],
                ],
            ],
        ];
    }
}
