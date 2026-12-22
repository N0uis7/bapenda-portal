<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Berita Utama', 'slug' => 'berita-utama', 'description' => 'Berita terkini seputar kegiatan dan kebijakan Bapenda Provinsi Kalimantan Selatan.'],
            ['name' => 'Layanan Samsat', 'slug' => 'layanan-samsat', 'description' => 'Informasi jadwal dan inovasi pelayanan Samsat se-Kalimantan Selatan.'],
            ['name' => 'Sosialisasi & Edukasi', 'slug' => 'sosialisasi-edukasi', 'description' => 'Kegiatan sosialisasi pajak daerah dan insentif pajak kepada masyarakat.'],
            ['name' => 'Inovasi & Digitalisasi', 'slug' => 'inovasi-digitalisasi', 'description' => 'Pengembangan sistem informasi pendapatan daerah dan layanan berbasis digital.'],
            ['name' => 'Info Pajak Daerah', 'slug' => 'info-pajak-daerah', 'description' => 'Informasi tarif, regulasi, dan tata cara pembayaran PKB, BBNKB, dan pajak daerah lainnya.'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
