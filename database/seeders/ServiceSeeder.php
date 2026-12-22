<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Mall Pelayanan Publik',
                'slug' => 'mall-pelayanan-publik',
                'icon' => 'bi bi-building-check',
                'short_description' => 'Tempat berlangsungnya kegiatan pelayanan publik berupa pelayanan administrasi pajak daerah yang terintegrasi dengan layanan pusat, daerah, maupun BUMN/BUMD.',
                'detail_content' => 'Gerai Samsat pada Mall Pelayanan Publik (MPP) memudahkan wajib pajak mengurus pengesahan STNK tahunan dan pembayaran PKB sambil mengakses berbagai layanan publik lainnya dalam satu lokasi terpadu.',
                'category' => 'samsat',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Samsat Keliling',
                'slug' => 'samsat-keliling',
                'icon' => 'bi bi-truck-front',
                'short_description' => 'Fasilitas layanan pembantu menggunakan kendaraan operasional untuk pengesahan STNK tahunan, pembayaran PKB dan SWDKLLJ bagi wajib pajak yang jauh dari Kantor UPPD.',
                'detail_content' => 'Armada Samsat Keliling secara terjadwal mengunjungi kantor kecamatan, pasar tradisional, dan pusat keramaian di seluruh kabupaten/kota Kalimantan Selatan.',
                'category' => 'samsat',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'E-Samsat',
                'slug' => 'e-samsat',
                'icon' => 'bi bi-laptop',
                'short_description' => 'Memberikan pelayanan pembayaran Pajak Kendaraan Bermotor (PKB) dan pengesahan STNK secara elektronik melalui kanal perbankan dan aplikasi digital.',
                'detail_content' => 'Pembayaran pajak tahunan dapat dilakukan melalui ATM, mobile banking Bank Kalsel, kanal pembayaran mitra, dan e-billing resmi Bapenda Provinsi Kalimantan Selatan.',
                'category' => 'samsat',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Pelayanan Kesamsatan',
                'slug' => 'pelayanan-kesamsatan',
                'icon' => 'bi bi-shield-check',
                'short_description' => 'Penyelenggaraan Registrasi dan Identifikasi Kendaraan Bermotor, pembayaran PKB, BBNKB, dan SWDKLLJ secara terintegrasi dalam Kantor Bersama Samsat.',
                'detail_content' => 'Kolaborasi tiga instansi (Bapenda Provinsi Kalsel, Ditlantas Polda Kalsel, dan Jasa Raharja) untuk layanan pajak tahunan, 5 tahunan (ganti plat), BBNKB, dan mutasi kendaraan.',
                'category' => 'samsat',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Kedai Samsat',
                'slug' => 'kedai-samsat',
                'icon' => 'bi bi-shop',
                'short_description' => 'Melayani perpanjangan pajak kendaraan tahunan untuk semua wilayah Kalimantan Selatan dengan jam layanan fleksibel hingga sore atau malam hari.',
                'detail_content' => 'Kedai Samsat hadir di titik strategis pusat perbelanjaan dan kawasan niaga untuk memudahkan wajib pajak yang bekerja di jam kantor.',
                'category' => 'samsat',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Galuh Samsat',
                'slug' => 'galuh-samsat',
                'icon' => 'bi bi-person-hearts',
                'short_description' => 'Inovasi layanan perpanjangan pajak 1 tahunan untuk seluruh wilayah Kalimantan Selatan yang memberikan jalur pelayanan khusus ramah perempuan.',
                'detail_content' => 'Galuh Samsat menyediakan loket pelayanan yang nyaman, cepat, dan aman khusus bagi wajib pajak perempuan serta ibu dengan anak.',
                'category' => 'samsat',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'Samsat Antar Jemput',
                'slug' => 'samsat-antar-jemput',
                'icon' => 'bi bi-house-check',
                'short_description' => 'Pelayanan jemput berkas dan pembayaran pajak ke rumah masyarakat untuk memudahkan wajib pajak yang tidak sempat datang langsung ke kantor UPPD.',
                'detail_content' => 'Petugas resmi UPPD menjemput persyaratan pajak tahunan ke alamat wajib pajak dan mengantarkan kembali bukti pelunasan serta pengesahan STNK.',
                'category' => 'samsat',
                'sort_order' => 7,
                'is_active' => true,
            ],
            [
                'name' => 'Samsat Sore Malam',
                'slug' => 'samsat-sore-malam',
                'icon' => 'bi bi-moon-stars',
                'short_description' => 'Menyediakan pelayanan pembayaran pajak kendaraan bermotor di luar jam kerja reguler Samsat pada sore hingga malam hari.',
                'detail_content' => 'Ditujukan bagi masyarakat pekerja dan pelaku usaha agar tetap dapat memenuhi kewajiban perpajakan tanpa mengganggu aktivitas kerja.',
                'category' => 'samsat',
                'sort_order' => 8,
                'is_active' => true,
            ],
            [
                'name' => 'Samsat Pembantu',
                'slug' => 'samsat-pembantu',
                'icon' => 'bi bi-geo-alt-fill',
                'short_description' => 'Kantor layanan permanen sub-Samsat di kecamatan luar wilayah Samsat induk untuk pembayaran PKB dan pengesahan STNK 1 tahunan.',
                'detail_content' => 'Membantu pemerataan akses layanan kesamsatan di kecamatan-kecamatan strategis dengan cakupan pelayanan reguler maupun online dalam provinsi.',
                'category' => 'samsat',
                'sort_order' => 9,
                'is_active' => true,
            ],
            [
                'name' => 'SIGNAL (Samsat Digital)',
                'slug' => 'signal-samsat-digital',
                'icon' => 'bi bi-phone',
                'short_description' => 'Aplikasi resmi Samsat Digital Nasional untuk pengesahan STNK, pembayaran PKB, dan pembayaran SWDKLLJ langsung melalui smartphone.',
                'detail_content' => 'Tersedia di Play Store dan App Store. Dokumen pengesahan STNK (e-TBPKP dan e-Pengesahan) dikirim secara digital dan fisik ke alamat wajib pajak.',
                'category' => 'samsat',
                'sort_order' => 10,
                'is_active' => true,
            ],
            [
                'name' => 'Pajak Kendaraan Bermotor (PKB)',
                'slug' => 'info-pkb',
                'icon' => 'bi bi-car-front-fill',
                'short_description' => 'Informasi tarif dasar, pajak progresif, ketentuan denda keterlambatan, serta program diskon/relaksasi PKB Provinsi Kalimantan Selatan.',
                'detail_content' => 'PKB dipungut atas kepemilikan dan/atau penguasaan kendaraan bermotor setiap tahun sesuai Perda Provinsi Kalimantan Selatan tentang Pajak Daerah dan Retribusi Daerah.',
                'category' => 'pajak_daerah',
                'sort_order' => 11,
                'is_active' => true,
            ],
            [
                'name' => 'Bea Balik Nama Kendaraan Bermotor (BBNKB)',
                'slug' => 'info-bbnkb',
                'icon' => 'bi bi-arrow-left-right',
                'short_description' => 'Ketentuan penyerahan hak milik kendaraan bermotor baru dan pembebasan BBNKB penyerahan kedua sesuai kebijakan daerah terbaru.',
                'detail_content' => 'BBNKB dikenakan atas penyerahan hak milik kendaraan bermotor pertama kali serta didukung program pembebasan BBNKB II untuk tertib administrasi kepemilikan.',
                'category' => 'pajak_daerah',
                'sort_order' => 12,
                'is_active' => true,
            ],
        ];

        foreach ($services as $svc) {
            Service::updateOrCreate(['slug' => $svc['slug']], $svc);
        }
    }
}
