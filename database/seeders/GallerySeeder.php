<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\User;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $operator = User::where('role', 'operator')->first();

        $items = [
            ['title' => 'Ucapan Hari Kesehatan & Semangat Pelayanan Publik Kalsel', 'category' => 'ucapan', 'image' => 'galleries/galeri-1.jpg', 'event_date' => '2026-11-24', 'description' => 'Publikasi ucapan resmi Bapenda Provinsi Kalimantan Selatan dalam mendukung peningkatan pelayanan masyarakat.'],
            ['title' => 'Peringatan Hari Pahlawan Nasional Tahun 2026', 'category' => 'ucapan', 'image' => 'galleries/galeri-2.jpg', 'event_date' => '2026-11-11', 'description' => 'Meneladani semangat kepahlawanan dalam mengabdi dan melayani wajib pajak di Kalimantan Selatan.'],
            ['title' => 'Ucapan Selamat Hari Jadi Provinsi & Inovasi Daerah', 'category' => 'ucapan', 'image' => 'galleries/galeri-3.jpg', 'event_date' => '2026-10-30', 'description' => 'Komitmen Bapenda Kalsel memperkuat Pendapatan Asli Daerah demi pembangunan berkelanjutan.'],
            ['title' => 'Peringatan Hari Sumpah Pemuda ke-98', 'category' => 'ucapan', 'image' => 'galleries/galeri-4.jpg', 'event_date' => '2026-10-28', 'description' => 'Bersama generasi muda mendorong transformasi digital layanan perpajakan daerah.'],
            ['title' => 'Sosialisasi Pelayanan Pajak Daerah Terpadu', 'category' => 'kegiatan', 'image' => 'galleries/galeri-5.jpg', 'event_date' => '2026-10-22', 'description' => 'Dokumentasi kegiatan edukasi dan penyebaran informasi layanan Samsat kepada wajib pajak.'],
            ['title' => 'Apel Koordinasi Peningkatan Kinerja UPPD se-Kalsel', 'category' => 'kegiatan', 'image' => 'galleries/galeri-6.jpg', 'event_date' => '2026-10-20', 'description' => 'Koordinasi rutin peningkatan mutu layanan dan target realisasi PKB/BBNKB.'],
            ['title' => 'Infografis Kemudahan Bayar Pajak via Kanal Digital', 'category' => 'infografis', 'image' => 'galleries/galeri-7.jpg', 'event_date' => '2026-10-13', 'description' => 'Panduan visual pembayaran pajak kendaraan tanpa antre menggunakan E-Samsat dan SIGNAL.'],
            ['title' => 'Dokumentasi Pelayanan Prima Bapenda Kalimantan Selatan', 'category' => 'kegiatan', 'image' => 'galleries/galeri-8.jpg', 'event_date' => '2026-11-18', 'description' => 'Aktivitas pelayanan terpadu pegawai UPPD Samsat dalam mendampingi wajib pajak daerah.'],
        ];

        foreach ($items as $item) {
            Gallery::updateOrCreate(
                ['title' => $item['title']],
                array_merge($item, ['is_active' => true, 'user_id' => $operator?->id])
            );
        }
    }
}
