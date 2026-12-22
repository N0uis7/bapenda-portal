<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\User;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        $banners = [
            [
                'title' => 'Portal Resmi Bapenda Provinsi Kalimantan Selatan',
                'subtitle' => 'Inovasi Layanan Pajak Daerah Cepat, Transparan & Akuntabel',
                'description' => 'Akses informasi Pajak Kendaraan Bermotor (PKB), Bea Balik Nama (BBNKB), jadwal Samsat Keliling, dan layanan pengaduan publik dalam satu portal terintegrasi.',
                'image' => 'banners/banner-1.jpg',
                'link_url' => '/uppd',
                'sort_order' => 1,
                'is_active' => true,
                'start_date' => '2026-10-01',
                'end_date' => '2026-12-31',
                'user_id' => $admin?->id,
            ],
            [
                'title' => 'Informasi Pajak Daerah & Program Insentif PKB',
                'subtitle' => 'Manfaatkan Kemudahan Pembayaran Melalui E-Samsat & SIGNAL',
                'description' => 'Dapatkan informasi tarif pajak, pembebasan denda administrasi, dan diskon pajak kendaraan bermotor di seluruh UPPD se-Kalimantan Selatan.',
                'image' => 'banners/banner-2.jpg',
                'link_url' => '/berita',
                'sort_order' => 2,
                'is_active' => true,
                'start_date' => '2026-10-15',
                'end_date' => '2026-12-31',
                'user_id' => $admin?->id,
            ],
            [
                'title' => 'Call Center & Layanan Informasi Samsat Kalsel',
                'subtitle' => 'Hubungi (0511) 5910591 atau Ajukan Tiket Layanan Online',
                'description' => 'Sampaikan pertanyaan perpajakan, permohonan informasi PPID, maupun pengaduan pelayanan secara langsung dan pantau progres tiket Anda secara real-time.',
                'image' => 'banners/banner-3.jpg',
                'link_url' => '/pengaduan',
                'sort_order' => 3,
                'is_active' => true,
                'start_date' => '2026-11-01',
                'end_date' => '2027-03-31',
                'user_id' => $admin?->id,
            ],
            [
                'title' => 'Kampanye Tertib Pajak Kendaraan Triwulan III 2026',
                'subtitle' => 'Arsip Kampanye Sosialisasi Pajak Daerah',
                'description' => 'Kampanye edukasi wajib pajak daerah periode Triwulan III Tahun 2026.',
                'image' => 'banners/banner-2.jpg',
                'link_url' => '/berita',
                'sort_order' => 4,
                'is_active' => false,
                'start_date' => '2026-07-01',
                'end_date' => '2026-09-30',
                'user_id' => $admin?->id,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::updateOrCreate(['title' => $banner['title']], $banner);
        }
    }
}
