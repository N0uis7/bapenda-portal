<?php

namespace Database\Seeders;

use App\Models\Uppd;
use Illuminate\Database\Seeder;

class UppdSeeder extends Seeder
{
    public function run(): void
    {
        $uppds = [
            [
                'code' => 'UPPD-BJM1',
                'name' => 'UPPD Samsat Banjarmasin I',
                'regency' => 'Kota Banjarmasin',
                'address' => 'Jl. Jend. A. Yani Km. 6, Pemurus Luar, Kec. Banjarmasin Timur, Kota Banjarmasin, Kalimantan Selatan 70249',
                'phone' => '(0511) 3252410',
                'email' => 'banjarmasin1@bapenda.kalselprov.go.id',
                'operational_hours' => 'Senin - Kamis: 08.00 - 15.00 WITA | Jumat: 08.00 - 11.30 WITA | Sabtu: 08.00 - 12.00 WITA',
                'services' => 'Samsat Induk, Samsat Keliling, Kedai Samsat, Galuh Samsat, Drive Thru, Samsat Sore Malam',
                'status' => 'aktif',
            ],
            [
                'code' => 'UPPD-BJM2',
                'name' => 'UPPD Samsat Banjarmasin II',
                'regency' => 'Kota Banjarmasin',
                'address' => 'Jl. Brigjen H. Hasan Basri No. 08, Kayu Tangi, Kec. Banjarmasin Utara, Kota Banjarmasin, Kalimantan Selatan 70123',
                'phone' => '(0511) 3304512',
                'email' => 'banjarmasin2@bapenda.kalselprov.go.id',
                'operational_hours' => 'Senin - Kamis: 08.00 - 15.00 WITA | Jumat: 08.00 - 11.30 WITA | Sabtu: 08.00 - 12.00 WITA',
                'services' => 'Samsat Induk, Samsat Keliling, Mall Pelayanan Publik, Samsat Antar Jemput',
                'status' => 'aktif',
            ],
            [
                'code' => 'UPPD-BJB',
                'name' => 'UPPD Samsat Banjarbaru',
                'regency' => 'Kota Banjarbaru',
                'address' => 'Jl. Pangeran Suriansyah No. 12, Loktabat Utara, Kec. Banjarbaru Utara, Kota Banjarbaru, Kalimantan Selatan 70711',
                'phone' => '(0511) 4772115',
                'email' => 'banjarbaru@bapenda.kalselprov.go.id',
                'operational_hours' => 'Senin - Kamis: 08.00 - 15.00 WITA | Jumat: 08.00 - 11.30 WITA | Sabtu: 08.00 - 12.00 WITA',
                'services' => 'Samsat Induk, Mall Pelayanan Publik Banjarbaru, Samsat Keliling, Kedai Samsat, Samsat Sore Malam',
                'status' => 'aktif',
            ],
            [
                'code' => 'UPPD-MTP',
                'name' => 'UPPD Samsat Martapura',
                'regency' => 'Kabupaten Banjar',
                'address' => 'Jl. A. Yani Km. 39, Jawa, Kec. Martapura, Kabupaten Banjar, Kalimantan Selatan 70614',
                'phone' => '(0511) 4721409',
                'email' => 'martapura@bapenda.kalselprov.go.id',
                'operational_hours' => 'Senin - Kamis: 08.00 - 15.00 WITA | Jumat: 08.00 - 11.30 WITA | Sabtu: 08.00 - 12.00 WITA',
                'services' => 'Samsat Induk, Samsat Pembantu Gambut, Samsat Keliling, Galuh Samsat',
                'status' => 'aktif',
            ],
            [
                'code' => 'UPPD-PLH',
                'name' => 'UPPD Samsat Pelaihari',
                'regency' => 'Kabupaten Tanah Laut',
                'address' => 'Jl. A. Syairani Komplek Perkantoran Gagas, Angsau, Kec. Pelaihari, Kabupaten Tanah Laut, Kalimantan Selatan 70814',
                'phone' => '(0512) 21088',
                'email' => 'pelaihari@bapenda.kalselprov.go.id',
                'operational_hours' => 'Senin - Kamis: 08.00 - 15.00 WITA | Jumat: 08.00 - 11.30 WITA | Sabtu: 08.00 - 12.00 WITA',
                'services' => 'Samsat Induk, Samsat Keliling, Samsat Pembantu Kintap, Mall Pelayanan Publik Tanah Laut',
                'status' => 'aktif',
            ],
            [
                'code' => 'UPPD-BTL',
                'name' => 'UPPD Samsat Batulicin',
                'regency' => 'Kabupaten Tanah Bumbu',
                'address' => 'Jl. Dharma Praja, Gunung Tinggi, Kec. Batulicin, Kabupaten Tanah Bumbu, Kalimantan Selatan 72271',
                'phone' => '(0518) 71345',
                'email' => 'batulicin@bapenda.kalselprov.go.id',
                'operational_hours' => 'Senin - Kamis: 08.00 - 15.00 WITA | Jumat: 08.00 - 11.30 WITA | Sabtu: 08.00 - 12.00 WITA',
                'services' => 'Samsat Induk, Samsat Keliling Sungai Loban & Satui, Kedai Samsat',
                'status' => 'aktif',
            ],
            [
                'code' => 'UPPD-KTB',
                'name' => 'UPPD Samsat Kotabaru',
                'regency' => 'Kabupaten Kotabaru',
                'address' => 'Jl. Pangeran Diponegoro No. 45, Kotabaru Tengah, Kec. Pulau Laut Utara, Kabupaten Kotabaru, Kalimantan Selatan 72111',
                'phone' => '(0518) 21402',
                'email' => 'kotabaru@bapenda.kalselprov.go.id',
                'operational_hours' => 'Senin - Kamis: 08.00 - 15.00 WITA | Jumat: 08.00 - 11.30 WITA | Sabtu: 08.00 - 12.00 WITA',
                'services' => 'Samsat Induk, Samsat Keliling, Samsat Pembantu Sengayam',
                'status' => 'aktif',
            ],
            [
                'code' => 'UPPD-MRB',
                'name' => 'UPPD Samsat Marabahan',
                'regency' => 'Kabupaten Barito Kuala',
                'address' => 'Jl. Jend. Sudirman No. 27, Ulu Benteng, Kec. Marabahan, Kabupaten Barito Kuala, Kalimantan Selatan 70513',
                'phone' => '(0511) 4799120',
                'email' => 'marabahan@bapenda.kalselprov.go.id',
                'operational_hours' => 'Senin - Kamis: 08.00 - 15.00 WITA | Jumat: 08.00 - 11.30 WITA | Sabtu: 08.00 - 12.00 WITA',
                'services' => 'Samsat Induk, Samsat Keliling Handil Bakti, Samsat Pembantu',
                'status' => 'aktif',
            ],
            [
                'code' => 'UPPD-RNT',
                'name' => 'UPPD Samsat Rantau',
                'regency' => 'Kabupaten Tapin',
                'address' => 'Jl. Brigjen H. Hasan Basry Km. 2, Rantau Kiwa, Kec. Tapin Utara, Kabupaten Tapin, Kalimantan Selatan 71111',
                'phone' => '(0517) 31209',
                'email' => 'rantau@bapenda.kalselprov.go.id',
                'operational_hours' => 'Senin - Kamis: 08.00 - 15.00 WITA | Jumat: 08.00 - 11.30 WITA | Sabtu: 08.00 - 12.00 WITA',
                'services' => 'Samsat Induk, Samsat Keliling, Kedai Samsat Binuang',
                'status' => 'aktif',
            ],
            [
                'code' => 'UPPD-KDG',
                'name' => 'UPPD Samsat Kandangan',
                'regency' => 'Kabupaten Hulu Sungai Selatan',
                'address' => 'Jl. Jend. Sudirman Km. 3, Tibung Raya, Kec. Kandangan, Kabupaten Hulu Sungai Selatan, Kalimantan Selatan 71213',
                'phone' => '(0517) 21341',
                'email' => 'kandangan@bapenda.kalselprov.go.id',
                'operational_hours' => 'Senin - Kamis: 08.00 - 15.00 WITA | Jumat: 08.00 - 11.30 WITA | Sabtu: 08.00 - 12.00 WITA',
                'services' => 'Samsat Induk, Samsat Keliling Negara, Mall Pelayanan Publik HSS',
                'status' => 'aktif',
            ],
            [
                'code' => 'UPPD-BRB',
                'name' => 'UPPD Samsat Barabai',
                'regency' => 'Kabupaten Hulu Sungai Tengah',
                'address' => 'Jl. Brigjen H. Hasan Basri No. 18, Barabai Barat, Kec. Barabai, Kabupaten Hulu Sungai Tengah, Kalimantan Selatan 71311',
                'phone' => '(0517) 41256',
                'email' => 'barabai@bapenda.kalselprov.go.id',
                'operational_hours' => 'Senin - Kamis: 08.00 - 15.00 WITA | Jumat: 08.00 - 11.30 WITA | Sabtu: 08.00 - 12.00 WITA',
                'services' => 'Samsat Induk, Samsat Keliling, Galuh Samsat',
                'status' => 'aktif',
            ],
            [
                'code' => 'UPPD-AMT',
                'name' => 'UPPD Samsat Amuntai',
                'regency' => 'Kabupaten Hulu Sungai Utara',
                'address' => 'Jl. Norman Umar No. 14, Kebun Sari, Kec. Amuntai Tengah, Kabupaten Hulu Sungai Utara, Kalimantan Selatan 71414',
                'phone' => '(0527) 61288',
                'email' => 'amuntai@bapenda.kalselprov.go.id',
                'operational_hours' => 'Senin - Kamis: 08.00 - 15.00 WITA | Jumat: 08.00 - 11.30 WITA | Sabtu: 08.00 - 12.00 WITA',
                'services' => 'Samsat Induk, Samsat Keliling, Samsat Pembantu Danau Panggang',
                'status' => 'aktif',
            ],
            [
                'code' => 'UPPD-TJG',
                'name' => 'UPPD Samsat Tanjung',
                'regency' => 'Kabupaten Tabalong',
                'address' => 'Jl. A. Yani Km. 8, Maburai, Kec. Murung Pudak, Kabupaten Tabalong, Kalimantan Selatan 71571',
                'phone' => '(0526) 2021456',
                'email' => 'tanjung@bapenda.kalselprov.go.id',
                'operational_hours' => 'Senin - Kamis: 08.00 - 15.00 WITA | Jumat: 08.00 - 11.30 WITA | Sabtu: 08.00 - 12.00 WITA',
                'services' => 'Samsat Induk, Samsat Keliling Kelua, Mall Pelayanan Publik Tabalong',
                'status' => 'aktif',
            ],
            [
                'code' => 'UPPD-PRG',
                'name' => 'UPPD Samsat Paringin',
                'regency' => 'Kabupaten Balangan',
                'address' => 'Jl. A. Yani Km. 3,5, Batu Piring, Kec. Paringin Selatan, Kabupaten Balangan, Kalimantan Selatan 71662',
                'phone' => '(0526) 2029110',
                'email' => 'paringin@bapenda.kalselprov.go.id',
                'operational_hours' => 'Senin - Kamis: 08.00 - 15.00 WITA | Jumat: 08.00 - 11.30 WITA | Sabtu: 08.00 - 12.00 WITA',
                'services' => 'Samsat Induk, Samsat Keliling Halong & Juai, Kedai Samsat',
                'status' => 'aktif',
            ],
        ];

        foreach ($uppds as $uppd) {
            $uppd['maps_url'] = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($uppd['name'] . ', ' . $uppd['address']);
            Uppd::updateOrCreate(['code' => $uppd['code']], $uppd);
        }
    }
}
