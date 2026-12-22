<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\News;
use App\Models\User;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@bapenda.test')->first();
        $op1 = User::where('email', 'operator@bapenda.test')->first();
        $op2 = User::where('email', 'operator.pelaihari@bapenda.test')->first();

        $catUtama = Category::where('slug', 'berita-utama')->first();
        $catSamsat = Category::where('slug', 'layanan-samsat')->first();
        $catSosialisasi = Category::where('slug', 'sosialisasi-edukasi')->first();
        $catInovasi = Category::where('slug', 'inovasi-digitalisasi')->first();
        $catPajak = Category::where('slug', 'info-pajak-daerah')->first();

        $articles = [
            [
                'category_id' => $catUtama->id,
                'user_id' => $op2?->id ?? $op1->id,
                'title' => 'UPPD Samsat Pelaihari Juara 1 Kategori Instansi Vertikal pada Tanah Laut Expo 2026',
                'slug' => 'uppd-samsat-pelaihari-juara-1-tanah-laut-expo-2026',
                'excerpt' => 'Stand Unit Pelayanan Pendapatan Daerah (UPPD) Samsat Pelaihari berhasil meraih Juara 1 kategori Instansi Vertikal pada Tanah Laut Expo 2026 tanggal 25 s.d. 29 November 2026.',
                'content' => "PELAIHARI – Stand Unit Pelayanan Pendapatan Daerah (UPPD) Samsat Pelaihari berhasil keluar sebagai Juara 1 kategori Instansi Vertikal pada ajang Tanah Laut Expo 2026 yang resmi ditutup oleh Bupati Tanah Laut pada Minggu (29/11/2026) malam.\n\nSelama lima hari pelaksanaan pameran, UPPD Samsat Pelaihari tidak hanya menghadirkan tampilan booth informatif, tetapi juga membuka layanan konsultasi perpajakan daerah, pengecekan status PKB, serta pembayaran pajak tahunan langsung di lokasi pameran.\n\nKepala UPPD Samsat Pelaihari menyampaikan apresiasi kepada masyarakat Kabupaten Tanah Laut yang antusias memanfaatkan layanan jemput bola selama Tanah Laut Expo 2026 berlangsung.",
                'thumbnail' => 'news/news-1.jpg',
                'status' => 'published',
                'published_at' => '2026-12-01 09:00:00',
                'views_count' => 245,
            ],
            [
                'category_id' => $catSamsat->id,
                'user_id' => $op1->id,
                'title' => 'Wajib Pajak Manfaatkan Pelayanan Pajak Kendaraan di Kantor Kecamatan Sungai Loban',
                'slug' => 'wajib-pajak-manfaatkan-pelayanan-pajak-kecamatan-sungai-loban',
                'excerpt' => 'UPPD Samsat Batulicin kembali melaksanakan kegiatan Samsat Keliling di Kantor Kecamatan Sungai Loban untuk mendekatkan layanan pajak kendaraan kepada masyarakat.',
                'content' => "SUNGAI LOBAN – UPPD Samsat Batulicin melaksanakan pelayanan Samsat Keliling bertempat di halaman Kantor Kecamatan Sungai Loban, Kabupaten Tanah Bumbu.\n\nKegiatan ini merupakan agenda rutin pelayanan jemput bola agar masyarakat di wilayah kecamatan yang cukup jauh dari kantor induk tetap dapat melakukan pengesahan STNK tahunan, pembayaran PKB, dan SWDKLLJ dengan mudah dan cepat.\n\nWajib pajak cukup membawa KTP asli, STNK asli, serta notice pajak terakhir untuk dilayani langsung oleh petugas Samsat Keliling.",
                'thumbnail' => 'news/news-2.jpg',
                'status' => 'published',
                'published_at' => '2026-11-30 14:30:00',
                'views_count' => 178,
            ],
            [
                'category_id' => $catSamsat->id,
                'user_id' => $op1->id,
                'title' => 'Dekatkan Pelayanan, Pembayaran Pajak Hadir di Halaman Kantor Disdukcapil Batulicin',
                'slug' => 'dekatkan-pelayanan-pembayaran-pajak-halaman-kantor-disdukcapil',
                'excerpt' => 'UPPD Samsat Batulicin menggelar layanan Samsat Keliling di halaman Kantor Dinas Kependudukan dan Pencatatan Sipil guna memperluas jangkauan pelayanan publik.',
                'content' => "BATULICIN – Dalam upaya memperluas jangkauan pelayanan sekaligus memberikan kemudahan bagi masyarakat yang sedang mengurus dokumen kependudukan, UPPD Samsat Batulicin menghadirkan armada Samsat Keliling di halaman Kantor Disdukcapil.\n\nSinergi antar-instansi pelayanan publik ini disambut positif oleh warga karena dapat menyelesaikan kewajiban pajak kendaraan bermotor tanpa harus menempuh jarak jauh ke kantor pusat UPPD.",
                'thumbnail' => 'news/news-3.jpg',
                'status' => 'published',
                'published_at' => '2026-11-30 11:15:00',
                'views_count' => 152,
            ],
            [
                'category_id' => $catSosialisasi->id,
                'user_id' => $op1->id,
                'title' => 'UPPD Banjarbaru Gencarkan Sosialisasi Pelayanan dan Diskon Pajak di Pasar Bauntung',
                'slug' => 'uppd-banjarbaru-sosialisasi-diskon-pajak-pasar-bauntung',
                'excerpt' => 'Dalam upaya meningkatkan pemahaman masyarakat terhadap kewajiban perpajakan, UPPD Banjarbaru menyambangi Pasar Bauntung Lama dan Pasar Bauntung Baru.',
                'content' => "BANJARBARU – Unit Pelayanan Pendapatan Daerah (UPPD) Banjarbaru terus menggencarkan sosialisasi pelayanan serta program diskon Pajak Kendaraan Bermotor (PKB) dan pembebasan BBNKB II di kawasan Pasar Bauntung Lama dan Pasar Bauntung Baru.\n\nPetugas membagikan brosur informasi jadwal Kedai Samsat, Samsat Sore Malam, serta mengedukasi pedagang dan pengunjung pasar mengenai kemudahan pembayaran melalui aplikasi SIGNAL dan E-Samsat Bank Kalsel.",
                'thumbnail' => 'news/news-4.jpg',
                'status' => 'published',
                'published_at' => '2026-11-28 10:00:00',
                'views_count' => 310,
            ],
            [
                'category_id' => $catSosialisasi->id,
                'user_id' => $admin->id,
                'title' => 'Sosialisasi Diskon Pajak & Lokasi Layanan PKB di Lingkup Perkantoran Gubernur Kalsel',
                'slug' => 'sosialisasi-diskon-pajak-perkantoran-gubernur-kalsel',
                'excerpt' => 'UPPD Banjarbaru melaksanakan sosialisasi insentif pajak daerah sekaligus membagikan panduan lokasi layanan pembayaran PKB kepada ASN di Perkantoran Pemprov Kalsel.',
                'content' => "BANJARBARU – Bapenda Provinsi Kalimantan Selatan melalui UPPD Banjarbaru menyelenggarakan sosialisasi program insentif Pajak Kendaraan Bermotor (PKB) di lingkungan SKPD Perkantoran Gubernur Kalimantan Selatan, Trikora.\n\nMelalui kegiatan ini, seluruh aparatur sipil negara diharapkan menjadi teladan kepatuhan pajak daerah sekaligus turut menyebarluaskan informasi kanal layanan Samsat kepada masyarakat luas.",
                'thumbnail' => 'news/news-5.jpg',
                'status' => 'published',
                'published_at' => '2026-11-25 09:30:00',
                'views_count' => 195,
            ],
            [
                'category_id' => $catPajak->id,
                'user_id' => $admin->id,
                'title' => 'Panduan Lengkap Syarat & Tarif Pajak Kendaraan Bermotor (PKB) dan BBNKB di Kalsel',
                'slug' => 'panduan-syarat-tarif-pkb-dan-bbnkb-kalsel',
                'excerpt' => 'Ketahui dokumen persyaratan perpanjangan STNK tahunan, balik nama kendaraan (BBNKB), serta cara cek besaran tagihan pajak kendaraan Anda secara daring.',
                'content' => "Masyarakat Kalimantan Selatan kini dapat mengecek rincian kewajiban Pajak Kendaraan Bermotor (PKB) dan Bea Balik Nama Kendaraan Bermotor (BBNKB) dengan lebih transparan.\n\nSyarat pengesahan STNK tahunan meliputi e-KTP asli sesuai nama di STNK, STNK asli, dan SKPD/Notice Pajak terakhir. Sedangkan untuk proses BBNKB atau perpanjangan 5 tahunan wajib melampirkan BPKB asli dan hasil cek fisik kendaraan di Kantor Bersama Samsat terdekat.",
                'thumbnail' => 'news/news-4.jpg',
                'status' => 'published',
                'published_at' => '2026-11-20 08:45:00',
                'views_count' => 420,
            ],
            [
                'category_id' => $catInovasi->id,
                'user_id' => $op1->id,
                'title' => 'Bidang IPSIPD Bapenda Kalsel Kembangkan Integrasi Portal Layanan & Pelaporan Publik',
                'slug' => 'bidang-ipsipd-kembangkan-integrasi-portal-layanan-publik',
                'excerpt' => 'Bidang Inovasi dan Pengelolaan Sistem Informasi Pendapatan Daerah (IPSIPD) terus memperkuat digitalisasi layanan informasi pajak dan pelacakan pengaduan berbasis tiket.',
                'content' => "BANJARBARU – Bidang Inovasi dan Pengelolaan Sistem Informasi Pendapatan Daerah (IPSIPD) Bapenda Provinsi Kalimantan Selatan melakukan pemutakhiran sistem portal informasi publik guna mempercepat penyampaian berita kegiatan UPPD, direktori layanan Samsat, serta layanan pengaduan terintegrasi dengan pelacakan nomor tiket.\n\nLangkah ini menjadi bagian dari transformasi digital pemerintahan daerah menuju pelayanan publik yang responsif dan akuntabel.",
                'thumbnail' => 'news/news-5.jpg',
                'status' => 'draft',
                'published_at' => null,
                'views_count' => 12,
            ],
        ];

        foreach ($articles as $article) {
            News::updateOrCreate(['slug' => $article['slug']], $article);
        }
    }
}
