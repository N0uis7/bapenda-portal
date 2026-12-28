<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class PajakController extends Controller
{
    public function index(): Response
    {
        $taxes = $this->getTaxesData();

        return Inertia::render('Frontend/Pajak/Index', [
            'taxes' => array_values($taxes),
        ]);
    }

    public function show(string $slug): Response
    {
        $taxes = $this->getTaxesData();

        if (! isset($taxes[$slug])) {
            abort(404);
        }

        $tax = $taxes[$slug];

        return Inertia::render('Frontend/Pajak/Show', [
            'tax' => $tax,
            'taxes' => array_values($taxes),
        ]);
    }

    public function getTaxesData(): array
    {
        return [
            'pkb' => [
                'slug' => 'pkb',
                'route_name' => 'pajak.pkb',
                'short_name' => 'PKB',
                'name' => 'Pajak Kendaraan Bermotor (PKB)',
                'icon' => 'bi bi-car-front-fill',
                'menu_desc' => 'Tarif 1,2% pribadi & 0,5% angkutan umum',
                'image' => asset('images/pajak/pkb-1024x448.jpg'),
                'highlight_rate' => '1,2% (Pribadi) · 0,5% (Umum/Sosial)',
                'masa_pajak' => '12 bulan berturut-turut, dibayar sekaligus di muka',
                'dasar_hukum' => 'UU No. 1 Tahun 2022 tentang HKPD dan Peraturan Daerah Provinsi Kalimantan Selatan tentang Pajak Daerah dan Retribusi Daerah.',
                'ringkasan' => 'Pajak atas kepemilikan dan/atau penguasaan kendaraan bermotor yang wajib didaftarkan di wilayah Provinsi Kalimantan Selatan.',
                'objek' => 'Kepemilikan dan/atau penguasaan Kendaraan Bermotor yang wajib didaftarkan di Daerah sesuai ketentuan peraturan perundang-undangan.',
                'pengecualian' => [
                    'Kereta api;',
                    'Kendaraan Bermotor yang semata-mata digunakan untuk keperluan pertahanan dan keamanan negara;',
                    'Kendaraan Bermotor kedutaan, konsulat, perwakilan negara asing dengan asas timbal balik, dan lembaga internasional yang memperoleh fasilitas pembebasan pajak; dan',
                    'Kendaraan Bermotor berbasis energi terbarukan.',
                ],
                'subjek' => 'Orang pribadi atau Badan yang memiliki dan/atau menguasai Kendaraan Bermotor.',
                'wajib_pajak' => 'Orang pribadi atau Badan yang memiliki Kendaraan Bermotor.',
                'dasar_pengenaan' => [
                    'Hasil perkalian antara Nilai Jual Kendaraan Bermotor (NJKB) dengan bobot yang mencerminkan relatif tingkat kerusakan jalan dan/atau pencemaran lingkungan.',
                    'Khusus Kendaraan Bermotor di air ditetapkan hanya berdasarkan NJKB.',
                    'NJKB ditentukan berdasarkan harga pasaran umum pada minggu pertama bulan Desember tahun pajak sebelumnya dan ditinjau paling lama setiap 3 tahun.',
                    'Bobot dinyatakan dalam koefisien (= 1 masih dalam batas toleransi; > 1 melewati batas toleransi) berdasarkan tekanan gandar, jenis bahan bakar, dan isi silinder.',
                ],
                'tarif_table' => [
                    ['kategori' => 'Kendaraan Bermotor Pribadi (Tahun 2025 dst.)', 'tarif' => '1,2%', 'keterangan' => 'Tahun 2024 berlaku 1,5%'],
                    ['kategori' => 'Angkutan Umum, Karyawan, Sekolah, Ambulans, Pemadam, Sosial Keagamaan, Pemerintah/Pemda (Tahun 2025 dst.)', 'tarif' => '0,5%', 'keterangan' => 'Tahun 2024 angkutan umum 1%, sosial/pemerintah 0,5%'],
                ],
                'catatan' => [
                    'PKB dikenakan untuk masa pajak 12 bulan berturut-turut terhitung sejak tanggal pendaftaran dan dibayar sekaligus di muka.',
                    'Apabila terjadi keadaan kahar (force majeure) sehingga kepemilikan/penguasaan tidak sampai 12 bulan, dapat diajukan pengembalian PKB untuk porsi jangka waktu yang belum dilalui sesuai Peraturan Gubernur.',
                ],
            ],
            'pbbkb' => [
                'slug' => 'pbbkb',
                'route_name' => 'pajak.pbbkb',
                'short_name' => 'PBBKB',
                'name' => 'Pajak Bahan Bakar Kendaraan Bermotor (PBBKB)',
                'icon' => 'bi bi-fuel-pump-fill',
                'menu_desc' => 'Tarif 10% atas penyerahan bahan bakar',
                'image' => asset('images/pajak/pbbkb-1024x448.jpg'),
                'highlight_rate' => '10% (Umum/Pribadi) · 50% tarif utk Kendaraan Umum',
                'masa_pajak' => '1 (satu) bulan kalender',
                'dasar_hukum' => 'UU No. 1 Tahun 2022 tentang HKPD dan Peraturan Daerah Provinsi Kalimantan Selatan tentang Pajak Daerah dan Retribusi Daerah.',
                'ringkasan' => 'Pajak atas penyerahan bahan bakar kendaraan bermotor oleh produsen dan/atau importir penyedia bahan bakar kepada konsumen.',
                'objek' => 'Penyerahan Bahan Bakar Kendaraan Bermotor oleh penyedia Bahan Bakar Kendaraan Bermotor kepada konsumen atau pengguna Kendaraan Bermotor.',
                'pengecualian' => [],
                'subjek' => 'Konsumen Bahan Bakar Kendaraan Bermotor.',
                'wajib_pajak' => 'Orang pribadi atau Badan penyedia (produsen dan/atau importir) yang menyerahkan Bahan Bakar Kendaraan Bermotor, baik untuk dijual maupun digunakan sendiri.',
                'dasar_pengenaan' => [
                    'Nilai jual Bahan Bakar Kendaraan Bermotor sebelum dikenakan Pajak Pertambahan Nilai (PPN).',
                    'Pemungutan PBBKB dilakukan langsung oleh penyedia Bahan Bakar Kendaraan Bermotor.',
                ],
                'tarif_table' => [
                    ['kategori' => 'Tarif Umum PBBKB', 'tarif' => '10%', 'keterangan' => 'Dari nilai jual sebelum PPN'],
                    ['kategori' => 'Bahan Bakar Kendaraan Umum', 'tarif' => '50% dari tarif PBBKB pribadi', 'keterangan' => 'Ketentuan khusus sektor angkutan umum'],
                ],
                'catatan' => [
                    'Masa Pajak PBBKB adalah jangka waktu 1 (satu) bulan kalender.',
                ],
            ],
            'bbnkb' => [
                'slug' => 'bbnkb',
                'route_name' => 'pajak.bbnkb',
                'short_name' => 'BBNKB',
                'name' => 'Pajak Bea Balik Nama Kendaraan Bermotor (BBNKB)',
                'icon' => 'bi bi-arrow-left-right',
                'menu_desc' => 'Tarif 12% penyerahan pertama kendaraan baru',
                'image' => asset('images/pajak/pbbnkb-1024x448.jpg'),
                'highlight_rate' => '12% (Penyerahan Pertama Tahun 2025 dst.)',
                'masa_pajak' => 'Setiap penyerahan pertama kendaraan bermotor',
                'dasar_hukum' => 'UU No. 1 Tahun 2022 tentang HKPD dan Peraturan Daerah Provinsi Kalimantan Selatan tentang Pajak Daerah dan Retribusi Daerah.',
                'ringkasan' => 'Pajak atas penyerahan hak milik pertama atas kendaraan bermotor yang wajib didaftarkan di Provinsi Kalimantan Selatan.',
                'objek' => 'Penyerahan pertama atas Kendaraan Bermotor yang wajib didaftarkan di Daerah sesuai ketentuan peraturan perundang-undangan, termasuk pemasukan dari luar negeri untuk dipakai tetap di Daerah.',
                'pengecualian' => [
                    'Kereta api;',
                    'Kendaraan Bermotor yang semata-mata digunakan untuk keperluan pertahanan dan keamanan negara;',
                    'Kendaraan Bermotor kedutaan, konsulat, perwakilan negara asing dengan asas timbal balik, dan lembaga internasional yang memperoleh fasilitas pembebasan pajak;',
                    'Kendaraan Bermotor berbasis energi terbarukan; serta',
                    'Pemasukan dari luar negeri untuk diperdagangkan, dikeluarkan kembali dari wilayah kepabeanan, atau pameran/penelitian (berlaku bila dikeluarkan kembali sebelum 12 bulan).',
                ],
                'subjek' => 'Orang pribadi atau Badan yang menerima penyerahan Kendaraan Bermotor.',
                'wajib_pajak' => 'Orang pribadi atau Badan yang menerima penyerahan Kendaraan Bermotor.',
                'dasar_pengenaan' => [
                    'Nilai Jual Kendaraan Bermotor (NJKB) yang ditetapkan dalam peraturan menteri yang menyelenggarakan urusan pemerintahan dalam negeri.',
                ],
                'tarif_table' => [
                    ['kategori' => 'Tahun 2025 dan seterusnya (Penyerahan Pertama)', 'tarif' => '12%', 'keterangan' => 'Dari Nilai Jual Kendaraan Bermotor (NJKB)'],
                    ['kategori' => 'Tahun 2024 (Penyerahan Pertama)', 'tarif' => '10%', 'keterangan' => 'Tarif transisi sebelum 2025'],
                    ['kategori' => 'Tahun 2024 (Penyerahan Kedua dst.)', 'tarif' => '1%', 'keterangan' => 'Pembebasan BBNKB II berlaku mulai 2025 sesuai UU HKPD'],
                ],
                'catatan' => [
                    'Pengecualian pemasukan dari luar negeri gugur apabila selama 12 bulan berturut-turut kendaraan tidak dikeluarkan kembali dari wilayah kepabeanan Indonesia.',
                ],
            ],
            'alat-berat' => [
                'slug' => 'alat-berat',
                'route_name' => 'pajak.alat_berat',
                'short_name' => 'PAB',
                'name' => 'Pajak Alat Berat (PAB)',
                'icon' => 'bi bi-truck-flatbed',
                'menu_desc' => 'Tarif 0,2% dari nilai jual alat berat',
                'image' => asset('images/pajak/pab-1024x448.jpg'),
                'highlight_rate' => '0,2% per 12 Bulan',
                'masa_pajak' => '12 bulan berturut-turut sejak kepemilikan/penguasaan sah',
                'dasar_hukum' => 'UU No. 1 Tahun 2022 tentang HKPD dan Peraturan Daerah Provinsi Kalimantan Selatan tentang Pajak Daerah dan Retribusi Daerah.',
                'ringkasan' => 'Pajak atas kepemilikan dan/atau penguasaan alat berat yang beroperasi di wilayah Provinsi Kalimantan Selatan.',
                'objek' => 'Kepemilikan dan/atau penguasaan Alat Berat.',
                'pengecualian' => [
                    'Alat Berat yang dimiliki dan/atau dikuasai Pemerintah, Pemerintah Daerah, dan TNI/Polri; serta',
                    'Alat Berat yang dimiliki dan/atau dikuasai kedutaan, konsulat, perwakilan negara asing dengan asas timbal balik, dan lembaga internasional yang memperoleh fasilitas pembebasan pajak.',
                ],
                'subjek' => 'Orang pribadi atau Badan yang memiliki dan/atau menguasai Alat Berat.',
                'wajib_pajak' => 'Orang pribadi atau Badan yang memiliki dan/atau menguasai Alat Berat.',
                'dasar_pengenaan' => [
                    'Nilai jual Alat Berat berdasarkan harga rata-rata pasaran umum alat berat yang bersangkutan.',
                    'Harga rata-rata pasaran umum ditetapkan pada minggu pertama bulan Desember tahun pajak sebelumnya berpedoman pada peraturan Mendagri.',
                    'Dasar pengenaan Pajak Alat Berat ditinjau kembali paling lama setiap 3 (tiga) tahun dengan memperhatikan indeks harga dan perkembangan perekonomian.',
                ],
                'tarif_table' => [
                    ['kategori' => 'Tarif Pajak Alat Berat (PAB)', 'tarif' => '0,2%', 'keterangan' => 'Dikalikan Nilai Jual Alat Berat untuk jangka waktu 12 bulan'],
                ],
                'catatan' => [
                    'Dikenakan untuk setiap jangka waktu 12 bulan berturut-turut terhitung sejak kepemilikan dan/atau penguasaan Alat Berat secara sah.',
                ],
            ],
            'air-permukaan' => [
                'slug' => 'air-permukaan',
                'route_name' => 'pajak.air_permukaan',
                'short_name' => 'PAP',
                'name' => 'Pajak Air Permukaan (PAP)',
                'icon' => 'bi bi-droplet-half',
                'menu_desc' => 'Tarif 10% dari Nilai Perolehan Air Permukaan',
                'image' => asset('images/pajak/pap-1024x448.jpg'),
                'highlight_rate' => '10% dari Nilai Perolehan Air Permukaan',
                'masa_pajak' => '1 (satu) bulan kalender',
                'dasar_hukum' => 'UU No. 1 Tahun 2022 tentang HKPD dan Peraturan Daerah Provinsi Kalimantan Selatan tentang Pajak Daerah dan Retribusi Daerah.',
                'ringkasan' => 'Pajak atas pengambilan dan/atau pemanfaatan air permukaan untuk keperluan komersial maupun industri.',
                'objek' => 'Pengambilan dan/atau pemanfaatan Air Permukaan.',
                'pengecualian' => [
                    'Keperluan dasar rumah tangga;',
                    'Pengairan pertanian rakyat;',
                    'Perikanan rakyat;',
                    'Keperluan keagamaan; dan',
                    'Kegiatan yang mengambil dan memanfaatkan air laut baik di lautan maupun di daratan (air payau).',
                ],
                'subjek' => 'Orang pribadi atau Badan yang melakukan pengambilan dan/atau pemanfaatan Air Permukaan.',
                'wajib_pajak' => 'Orang pribadi atau Badan yang melakukan pengambilan dan/atau pemanfaatan Air Permukaan.',
                'dasar_pengenaan' => [
                    'Nilai Perolehan Air Permukaan (NPAP), yaitu hasil perkalian antara harga dasar Air Permukaan dengan bobot Air Permukaan.',
                    'Harga dasar ditetapkan dalam rupiah berdasarkan biaya pemeliharaan dan pengendalian sumber daya Air Permukaan.',
                    'Bobot dinyatakan dalam koefisien berdasarkan lokasi pengambilan air, volume air, dan kewenangan pengelolaan sumber daya air.',
                    'Besaran NPAP ditetapkan dengan Peraturan Gubernur berpedoman pada ketentuan Menteri PUPR.',
                ],
                'tarif_table' => [
                    ['kategori' => 'Tarif Pajak Air Permukaan (PAP)', 'tarif' => '10%', 'keterangan' => 'Dari Nilai Perolehan Air Permukaan (NPAP)'],
                ],
                'catatan' => [
                    'Masa Pajak PAP adalah jangka waktu 1 (satu) bulan kalender.',
                ],
            ],
            'rokok' => [
                'slug' => 'rokok',
                'route_name' => 'pajak.rokok',
                'short_name' => 'Pajak Rokok',
                'name' => 'Pajak Rokok',
                'icon' => 'bi bi-receipt',
                'menu_desc' => 'Tarif 10% dari cukai rokok pemerintah',
                'image' => asset('images/pajak/pr-1024x448.jpg'),
                'highlight_rate' => '10% dari Cukai Rokok',
                'masa_pajak' => '1 (satu) bulan kalender',
                'dasar_hukum' => 'UU No. 1 Tahun 2022 tentang HKPD dan Peraturan Daerah Provinsi Kalimantan Selatan tentang Pajak Daerah dan Retribusi Daerah.',
                'ringkasan' => 'Pungutan atas cukai rokok yang dipungut pemerintah pusat bersamaan dengan pemungutan cukai rokok.',
                'objek' => 'Konsumsi rokok meliputi sigaret, cerutu, rokok daun, dan bentuk rokok lainnya yang dikenai cukai rokok.',
                'pengecualian' => [
                    'Rokok yang tidak dikenai cukai rokok berdasarkan ketentuan peraturan perundang-undangan di bidang cukai.',
                ],
                'subjek' => 'Konsumen rokok.',
                'wajib_pajak' => 'Pengusaha pabrik rokok/produsen dan importir rokok yang memiliki izin berupa nomor pokok pengusaha barang kena cukai.',
                'dasar_pengenaan' => [
                    'Cukai yang ditetapkan oleh Pemerintah terhadap rokok.',
                    'Pajak Rokok dipungut oleh instansi Pemerintah yang berwenang memungut cukai bersamaan dengan pemungutan cukai rokok.',
                ],
                'tarif_table' => [
                    ['kategori' => 'Tarif Pajak Rokok', 'tarif' => '10%', 'keterangan' => 'Dihitung dari besaran cukai rokok yang ditetapkan Pemerintah'],
                ],
                'catatan' => [
                    'Masa Pajak adalah jangka waktu yang lamanya sama dengan 1 (satu) bulan kalender.',
                ],
            ],
            'opsen-mblb' => [
                'slug' => 'opsen-mblb',
                'route_name' => 'pajak.opsen_mblb',
                'short_name' => 'Opsen MBLB',
                'name' => 'Opsen Pajak Mineral Bukan Logam dan Batuan (MBLB)',
                'icon' => 'bi bi-layers-half',
                'menu_desc' => 'Tarif 25% dari Pajak MBLB terutang',
                'image' => asset('images/pajak/mblb-1024x448.jpg'),
                'highlight_rate' => '25% dari Pajak MBLB Terutang',
                'masa_pajak' => 'Bersamaan dengan pemungutan Pajak MBLB terutang',
                'dasar_hukum' => 'UU No. 1 Tahun 2022 tentang HKPD dan Peraturan Daerah Provinsi Kalimantan Selatan tentang Pajak Daerah dan Retribusi Daerah.',
                'ringkasan' => 'Pungutan tambahan pajak menurut persentase tertentu yang dikenakan atas Pajak MBLB terutang di kabupaten/kota.',
                'objek' => 'Pajak Mineral Bukan Logam dan Batuan (MBLB) terutang.',
                'pengecualian' => [],
                'subjek' => 'Wajib Pajak Mineral Bukan Logam dan Batuan (MBLB).',
                'wajib_pajak' => 'Wajib Pajak Mineral Bukan Logam dan Batuan (MBLB) di wilayah Provinsi Kalimantan Selatan.',
                'dasar_pengenaan' => [
                    'Pajak Mineral Bukan Logam dan Batuan (MBLB) terutang.',
                    'Dipungut oleh pemerintah kabupaten/kota di wilayah Daerah bersamaan dengan pemungutan Pajak MBLB terutang.',
                ],
                'tarif_table' => [
                    ['kategori' => 'Tarif Opsen Pajak MBLB', 'tarif' => '25%', 'keterangan' => 'Dihitung dari besaran Pajak MBLB terutang'],
                ],
                'catatan' => [
                    'Pemungutan Opsen Pajak MBLB dilakukan bersamaan dengan pemungutan Pajak Mineral Bukan Logam dan Batuan terutang oleh pemerintah kabupaten/kota.',
                ],
            ],
        ];
    }
}
