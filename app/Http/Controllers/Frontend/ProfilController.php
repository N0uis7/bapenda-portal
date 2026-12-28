<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class ProfilController extends Controller
{
    public function strukturOrganisasi(): Response
    {
        $units = [
            [
                'id' => 'kepala-badan',
                'num' => '01',
                'badge' => 'PIMPINAN',
                'title' => 'Kepala Badan Pendapatan Daerah',
                'official' => 'H. Subhan Nor Yaumil, SE., M.Si',
                'tugas_pokok' => 'Melaksanakan fungsi penunjang urusan pemerintahan yang menjadi kewenangan Daerah dalam bidang pengelolaan pendapatan daerah.',
                'uraian' => [
                    'Merumuskan kebijakan teknis bidang pengelolaan pendapatan daerah.',
                    'Mengoordinasikan, membina, dan mengawasi pelaksanaan pemungutan pajak daerah.',
                    'Mengoordinasikan, membina, dan mengawasi pemungutan retribusi daerah.',
                    'Mengoordinasikan, membina, dan mengawasi pengelolaan dana transfer daerah serta pengembangan pendapatan.',
                    'Mengoordinasikan, membina, mengendalikan, dan mengawasi pengelolaan Unit Pelayanan Pendapatan Daerah (UPPD).',
                    'Membina dan mengawasi pengelolaan kesekretariatan serta melaksanakan tugas lain sesuai kewenangannya.',
                ],
                'fungsi' => [
                    'Perumusan kebijakan teknis bidang pengelolaan pendapatan daerah.',
                    'Koordinasi pelaksanaan pemungutan pajak dan retribusi daerah.',
                    'Perencanaan pengembangan pendapatan pajak, retribusi, dan pendapatan lainnya.',
                    'Pembinaan, pengawasan, pengendalian UPPD, serta pengelolaan kesekretariatan.',
                ],
                'route' => route('profil.kepala'),
                'route_label' => 'Lihat Profil Kepala Bapenda',
            ],
            [
                'id' => 'sekretariat',
                'num' => '02',
                'badge' => 'SEKRETARIAT',
                'title' => 'Sekretariat Bapenda',
                'official' => 'Jaya Abadi, SE (Sekretaris Bapenda)',
                'tugas_pokok' => 'Mengoordinasikan, membina, dan mengendalikan penyusunan rencana dan program, pengelolaan teknologi informasi, pengelolaan anggaran dan aset, serta menyelenggarakan urusan umum dan administrasi kepegawaian.',
                'uraian' => [
                    'Menyusun program, mengoordinasikan, membina, dan mengendalikan rencana kegiatan serta evaluasi dan pelaporan Badan Pendapatan Daerah.',
                    'Mengoordinasikan penyusunan anggaran, pengelolaan pendapatan, dan pengelolaan aset Badan Pendapatan Daerah.',
                    'Mengoordinasikan pengelolaan surat-menyurat, rumah tangga, administrasi kepegawaian, organisasi, tata laksana, dan hubungan masyarakat.',
                ],
                'fungsi' => [
                    'Sub Bagian Perencanaan, Keuangan dan Aset.',
                    'Sub Bagian Umum dan Kepegawaian.',
                ],
                'route' => route('profil.sekretariat'),
                'route_label' => 'Lihat Profil Sekretariat',
            ],
            [
                'id' => 'bidang-pppd',
                'num' => '03',
                'badge' => 'BIDANG PPPD',
                'title' => 'Bidang Perencanaan & Pengendalian Pendapatan Daerah',
                'official' => 'Dessy Erlinda, S.E.',
                'tugas_pokok' => 'Mengoordinasikan, merencanakan, menganalisa, mengendalikan, dan melakukan evaluasi pendapatan daerah.',
                'uraian' => [
                    'Menyusun program, mengoordinasikan, dan merumuskan perencanaan, analisa, pengendalian, dan evaluasi pendapatan daerah.',
                    'Menghimpun bahan sistem pengendalian serta melakukan evaluasi operasional prosedur dan administrasi pelayanan pajak serta retribusi daerah.',
                    'Melaksanakan monitoring, sinkronisasi regulasi, dan evaluasi pemungutan pajak serta retribusi daerah.',
                ],
                'fungsi' => [
                    'Sub Bidang Perencanaan Pendapatan Daerah.',
                    'Sub Bidang Analisa Pendapatan Daerah.',
                    'Sub Bidang Pengendalian dan Evaluasi Pendapatan Daerah.',
                ],
                'route' => route('profil.pppd'),
                'route_label' => 'Lihat Profil Bidang PPPD',
            ],
            [
                'id' => 'bidang-ppd',
                'num' => '04',
                'badge' => 'BIDANG PPD',
                'title' => 'Bidang Pengelolaan Pendapatan Daerah',
                'official' => 'Indra Surya Saputra, S.STP, M.M (Plt.)',
                'tugas_pokok' => 'Mengoordinasikan, membina, mengatur, dan mengendalikan pengelolaan pendapatan daerah.',
                'uraian' => [
                    'Menyusun bahan perumusan kebijakan teknis pengelolaan pendapatan daerah.',
                    'Mengoordinasikan, membina, mengatur, dan mengendalikan perencanaan, pengembangan, pemungutan, serta pelayanan pendapatan daerah.',
                    'Melaksanakan supervisi dan pemantauan pelayanan pajak daerah, retribusi daerah, dan dana transfer daerah.',
                ],
                'fungsi' => [
                    'Sub Bidang Pajak Daerah.',
                    'Sub Bidang Retribusi dan Dana Transfer.',
                    'Sub Bidang Penyusunan Kebijakan Pendapatan Daerah.',
                ],
                'route' => route('profil.ppd'),
                'route_label' => 'Lihat Profil Bidang PPD',
            ],
            [
                'id' => 'bidang-ipsipd',
                'num' => '05',
                'badge' => 'BIDANG IPSIPD',
                'title' => 'Bidang Inovasi & Pengelolaan Sistem Informasi Pendapatan Daerah',
                'official' => 'Andi Irawan, S.Kom., M.I.P',
                'tugas_pokok' => 'Melaksanakan pengembangan dan inovasi pendapatan serta pengelolaan sistem informasi pendapatan daerah baik perangkat lunak maupun perangkat keras guna menunjang peningkatan pendapatan daerah.',
                'uraian' => [
                    'Melakukan inventarisasi dan identifikasi potensi pendapatan daerah serta menghimpun bahan kebijakan teknis pengembangan penerimaan.',
                    'Merumuskan kebijakan teknis pengelolaan sistem informasi pajak daerah serta menghimpun, mengolah, dan menganalisis data pendapatan berbasis teknologi informasi.',
                    'Menyelenggarakan pembangunan, pengembangan, pemeliharaan basis data, dan integrasi sistem informasi layanan pajak, retribusi, dan pendapatan lainnya.',
                ],
                'fungsi' => [
                    'Sub Bidang Inovasi Pendapatan.',
                    'Sub Bidang Infrastruktur dan Tata Kelola Pendapatan.',
                    'Sub Bidang Pengelolaan Data Pendapatan dan Aplikasi Pendapatan.',
                ],
                'route' => route('profil.ipsipd'),
                'route_label' => 'Lihat Profil Bidang IPSIPD',
            ],
            [
                'id' => 'uppd-samsat',
                'num' => '06',
                'badge' => 'UPPD SAMSAT',
                'title' => 'Unit Pelayanan Pendapatan Daerah (UPPD / Samsat)',
                'official' => '14 Unit UPPD se-Kalimantan Selatan',
                'tugas_pokok' => 'Melaksanakan sebagian kegiatan teknis operasional dan/atau kegiatan teknis penunjang pelayanan pemungutan Pajak Kendaraan Bermotor (PKB), BBNKB, dan retribusi daerah di wilayah kabupaten/kota se-Kalimantan Selatan.',
                'uraian' => [
                    'Menyelenggarakan pelayanan kesamsatan bersama mitra terkait (Ditlantas Polda Kalsel dan Jasa Raharja) di Kantor Bersama Samsat Induk, Samsat Pembantu, dan Samsat Keliling.',
                    'Melaksanakan pemungutan, penagihan, verifikasi administrasi, dan pelayanan pengesahan STNK serta pembayaran PKB/BBNKB.',
                    'Menyediakan kanal layanan tambahan seperti Kedai Samsat, Galuh Samsat, Samsat Sore Malam, dan Mall Pelayanan Publik.',
                ],
                'fungsi' => [
                    'Pelayanan registrasi dan pembayaran pajak kendaraan bermotor tingkat kabupaten/kota.',
                    'Pelaksanaan penagihan, pendataan potensi, dan sosialisasi kepatuhan wajib pajak daerah.',
                ],
                'route' => route('uppd.index'),
                'route_label' => 'Buka Direktori UPPD',
            ],
        ];

        return Inertia::render('Frontend/Profil/StrukturOrganisasi', [
            'baganImage' => asset('images/profil/struktur_organisasi-Bagan-Bapenda.jpg'),
            'units' => $units,
        ]);
    }

    public function tupoksi(): Response
    {
        $tugasPokok = 'Badan Pendapatan Daerah Provinsi Kalimantan Selatan mempunyai tugas melaksanakan fungsi penunjang urusan pemerintahan yang menjadi kewenangan Daerah dalam bidang pengelolaan pendapatan daerah.';

        $uraianTugas = [
            'Merumuskan kebijakan teknis bidang pengelolaan pendapatan daerah;',
            'Mengoordinasikan, membina, dan mengawasi pelaksanaan pemungutan pajak daerah;',
            'Mengoordinasikan, membina, dan mengawasi pemungutan retribusi daerah;',
            'Mengoordinasikan, membina, dan mengawasi pengelolaan dana transfer daerah;',
            'Mengoordinasikan, membina, dan mengawasi pengembangan pendapatan;',
            'Mengoordinasikan, membina, mengendalikan, dan mengawasi pengelolaan Unit Pelayanan Pendapatan Daerah (UPPD);',
            'Membina dan mengawasi pengelolaan kesekretariatan; dan',
            'Melaksanakan tugas lain sesuai dengan tugas dan kewenangannya.',
        ];

        $fungsi = [
            'Perumusan kebijakan teknis bidang pengelolaan pendapatan daerah;',
            'Koordinasi pelaksanaan pemungutan pajak dan retribusi daerah;',
            'Perencanaan pengembangan pendapatan pajak, retribusi, dan pendapatan lainnya;',
            'Pembinaan, pengawasan, dan pengendalian UPPD serta pengelolaan kesekretariatan.',
        ];

        return Inertia::render('Frontend/Profil/Tupoksi', compact('tugasPokok', 'uraianTugas', 'fungsi'));
    }

    public function kepalaBapenda(): Response
    {
        $leader = [
            'name' => 'H. Subhan Nor Yaumil, SE., M.Si',
            'title' => 'Kepala Badan Pendapatan Daerah Provinsi Kalimantan Selatan',
            'tenure' => '15 Maret 2023 - Sekarang',
            'photo' => asset('images/profil/kepala_bapenda-WhatsApp-Image-2025-01-23-at-10.22.57.jpeg'),
            'education' => [
                'Sarjana (S1) Ekonomi Akuntansi, Universitas Merdeka Malang (1997)',
                'Pascasarjana (S2) Ilmu Administrasi Negara, Universitas Brawijaya (2003)',
            ],
            'career' => [
                ['year' => '2005', 'role' => 'Kepala Sub Bidang Pembukuan, Badan Keuangan Daerah Kota Banjarmasin'],
                ['year' => '2007', 'role' => 'Kepala Sub Bidang Pengendalian dan Otorisasi, Badan Keuangan Daerah Kota Banjarmasin'],
                ['year' => '2008', 'role' => 'Kepala Sub Bagian Kepegawaian dan Keuangan, Bagian Umum Setda Kota Banjarmasin'],
                ['year' => '2009', 'role' => 'Kepala Bidang Penetapan, Dinas Pendapatan Daerah Kota Banjarmasin'],
                ['year' => '2011', 'role' => 'Kepala Bidang Pajak, Dinas Pendapatan, Pengelolaan Keuangan dan Aset Daerah Kota Banjarmasin'],
                ['year' => '2012', 'role' => 'Sekretaris Dinas Pendapatan, Pengelolaan Keuangan dan Aset Daerah Kota Banjarmasin'],
                ['year' => '2014', 'role' => 'Kepala Dinas Kebudayaan, Pariwisata, Pemuda dan Olahraga Kota Banjarmasin'],
                ['year' => '2014', 'role' => 'Kepala Dinas Pendapatan Daerah Kota Banjarmasin'],
                ['year' => '2016', 'role' => 'Kepala Badan Keuangan Daerah Kota Banjarmasin'],
                ['year' => '2022', 'role' => 'Kepala Badan Keuangan Daerah Provinsi Kalimantan Selatan'],
                ['year' => '2023 - Kini', 'role' => 'Kepala Badan Pendapatan Daerah Provinsi Kalimantan Selatan'],
            ],
            'tugas_pokok' => 'Badan Pendapatan Daerah mempunyai tugas melaksanakan fungsi penunjang urusan pemerintahan yang menjadi kewenangan Daerah dalam bidang pengelolaan pendapatan daerah.',
            'uraian_tugas' => [
                'Merumuskan kebijakan teknis bidang pengelolaan pendapatan daerah;',
                'Mengoordinasikan, membina, dan mengawasi pelaksanaan pemungutan pajak daerah;',
                'Mengoordinasikan, membina, dan mengawasi pemungutan retribusi daerah;',
                'Mengoordinasikan, membina, dan mengawasi pengelolaan dana transfer daerah;',
                'Mengoordinasikan, membina, dan mengawasi pengembangan pendapatan;',
                'Mengoordinasikan, membina, mengendalikan, dan mengawasi pengelolaan Unit Pelayanan Pendapatan Daerah;',
                'Membina dan mengawasi pengelolaan kesekretariatan; dan',
                'Melaksanakan tugas lain sesuai dengan tugas dan kewenangannya.',
            ],
            'fungsi' => [
                'Perumusan kebijakan teknis bidang pengelolaan pendapatan daerah;',
                'Koordinasi pelaksanaan pemungutan pajak dan retribusi daerah;',
                'Perencanaan pengembangan pendapatan pajak, retribusi, dan lainnya;',
                'Pembinaan, pengawasan, dan pengendalian UPPD serta pengelolaan kesekretariatan.',
            ],
        ];

        return Inertia::render('Frontend/Profil/KepalaBapenda', compact('leader'));
    }

    public function sekretariat(): Response
    {
        $unit = [
            'breadcrumb' => 'Sekretariat Bapenda',
            'page_title' => 'Sekretariat Badan Pendapatan Daerah',
            'subtitle' => 'Koordinasi perencanaan program, pengelolaan keuangan dan aset, teknologi informasi, serta urusan umum dan kepegawaian.',
            'head' => [
                'name' => 'Jaya Abadi, SE',
                'role' => 'Sekretaris Bapenda Provinsi Kalimantan Selatan',
                'photo' => asset('images/profil/sekretariat_bapenda-105.png'),
                'tugas_pokok' => 'Mengoordinasikan, membina, dan mengendalikan penyusunan rencana dan program serta pengelolaan teknologi informasi, pengelolaan pendapatan dan aset, serta menyelenggarakan urusan umum dan administrasi kepegawaian.',
                'uraian_tugas' => [
                    'Menyusun program, mengoordinasikan, membina, dan mengendalikan penyusunan program dan rencana kegiatan Badan Pendapatan Daerah;',
                    'Menyusun program, mengoordinasikan, membina, dan mengendalikan evaluasi dan pelaporan kegiatan Badan Pendapatan Daerah;',
                    'Menyusun program, mengoordinasikan, membina, dan mengendalikan pengelolaan teknologi informasi;',
                    'Menyusun program, mengoordinasikan, membina, dan mengendalikan penyusunan anggaran dan pengelolaan pendapatan;',
                    'Menyusun program, mengoordinasikan, membina, dan mengendalikan pengelolaan aset Badan Pendapatan Daerah;',
                    'Menyusun program, mengoordinasikan, membina, dan mengendalikan pengelolaan surat-menyurat dan rumah tangga;',
                    'Menyusun program, mengoordinasikan, membina, dan mengendalikan pengelolaan administrasi kepegawaian;',
                    'Menyusun program, mengoordinasikan, membina, dan mengendalikan pengelolaan organisasi, tata laksana, dan hubungan masyarakat; dan',
                    'Melaksanakan tugas lain sesuai dengan bidang tugas dan kewenangannya.',
                ],
                'fungsi' => [
                    'Penyusunan program, koordinasi, pembinaan, dan pengendalian program serta rencana kegiatan Bapenda;',
                    'Koordinasi evaluasi, pelaporan kegiatan, dan pengelolaan teknologi informasi;',
                    'Koordinasi penyusunan anggaran, pengelolaan pendapatan, dan pengelolaan aset;',
                    'Koordinasi pengelolaan surat-menyurat, rumah tangga, administrasi kepegawaian, organisasi, tata laksana, dan kehumasan.',
                ],
            ],
            'sub_units' => [
                [
                    'name' => 'Ifit Bagus Setiadi, SE',
                    'role' => 'Kepala Sub Bagian Perencanaan, Keuangan dan Aset',
                    'photo' => asset('images/profil/sekretariat_bapenda-pas-foto-bapenda.png'),
                    'tugas_pokok' => 'Melaksanakan penyusunan program, rencana kegiatan, administrasi keuangan, dan pengelolaan aset.',
                    'uraian_tugas' => [
                        'Menyiapkan bahan dan menyusun program serta rencana kegiatan Badan Pendapatan Daerah;',
                        'Menghimpun, mengolah, menganalisis, dan menyajikan data Badan Pendapatan Daerah;',
                        'Menyiapkan bahan dan melaksanakan kerja sama penyusunan rencana stratejik serta evaluasi program;',
                        'Menyiapkan bahan dan menyusun sistem informasi serta Laporan Akuntabilitas Kinerja Badan Pendapatan Daerah;',
                        'Menyiapkan bahan Laporan Pertanggungjawaban (LPJ) dan Laporan Keterangan Pertanggungjawaban (LKPJ);',
                        'Melaksanakan urusan administrasi keuangan meliputi penyusunan anggaran, pembukuan, pelaksanaan DPA/DPPA, penyiapan SPP, verifikasi SPJ, serta penyusunan laporan keuangan;',
                        'Menyiapkan bahan dan memproses administrasi pembayaran gaji dan tunjangan pegawai;',
                        'Menyiapkan bahan petunjuk teknis, inventarisasi, dan pengelolaan aset daerah.',
                    ],
                ],
                [
                    'name' => 'M. Riduansyah, S.M',
                    'role' => 'Kepala Sub Bagian Umum dan Kepegawaian',
                    'photo' => asset('images/profil/sekretariat_bapenda-100.png'),
                    'tugas_pokok' => 'Menyusun perencanaan kebutuhan perlengkapan sarana dan prasarana, urusan rumah tangga, surat-menyurat, ekspedisi dan kearsipan, hubungan masyarakat dan keprotokolan, organisasi dan ketatalaksanaan, serta administrasi kepegawaian.',
                    'uraian_tugas' => [
                        'Menyiapkan bahan dan menyusun rencana pengadaan sarana-prasarana, Rencana Kebutuhan Barang Unit, dan urusan rumah tangga;',
                        'Mengelola fasilitas kerumahtanggaan serta mengendalikan ketertiban dan keamanan lingkungan kantor;',
                        'Melaksanakan inventarisasi dan ketatausahaan barang/aset milik daerah;',
                        'Menyusun rencana kegiatan dan petunjuk teknis pengelolaan surat-menyurat, ekspedisi, kearsipan, kehumasan, keprotokolan, dan ketatalaksanaan;',
                        'Mengelola surat-surat, ekspedisi, arsip, jadwal retensi, serta penghapusan arsip;',
                        'Melaksanakan kegiatan hubungan masyarakat, keprotokolan, serta analisis efektivitas organisasi;',
                        'Menyusun daftar nominatif, daftar urut kepangkatan, fasilitasi penilaian kinerja, mutasi, dokumen, dan pembinaan pegawai.',
                    ],
                ],
            ],
        ];

        return Inertia::render('Frontend/Profil/Unit', compact('unit'));
    }

    public function bidangPppd(): Response
    {
        $unit = [
            'breadcrumb' => 'Bidang PPPD',
            'page_title' => 'Bidang Perencanaan dan Pengendalian Pendapatan Daerah (PPPD)',
            'subtitle' => 'Perencanaan target penerimaan, analisa potensi, serta pengendalian dan evaluasi operasional pemungutan pendapatan daerah.',
            'head' => [
                'name' => 'Dessy Erlinda, S.E.',
                'role' => 'Kepala Bidang Perencanaan dan Pengendalian Pendapatan Daerah',
                'photo' => asset('images/profil/bidang_pppd-pas-foto-bapenda-blank-biru.png'),
                'tugas_pokok' => 'Mengoordinasikan, merencanakan, menganalisa, mengendalikan, dan melakukan evaluasi pendapatan daerah.',
                'uraian_tugas' => [
                    'Menyusun program, mengoordinasikan, dan merumuskan perencanaan, analisa, pengendalian, dan evaluasi pendapatan;',
                    'Menghimpun bahan sistem pengendalian dan evaluasi pendapatan daerah;',
                    'Melakukan pengendalian dan evaluasi operasional prosedur pajak daerah dan retribusi daerah;',
                    'Melaksanakan monitoring dan evaluasi pemungutan pajak daerah dan retribusi daerah;',
                    'Melaksanakan tugas lain sesuai dengan bidang tugas dan kewenangannya.',
                ],
                'fungsi' => [
                    'Penyusunan program, koordinasi, perencanaan, analisa, pengendalian, dan evaluasi pendapatan daerah;',
                    'Penyusunan bahan sistem pengendalian dan evaluasi pendapatan daerah;',
                    'Pengendalian dan evaluasi operasional prosedur serta administrasi pelayanan pajak dan retribusi daerah;',
                    'Pelaksanaan monitoring dan sinkronisasi regulasi serta pemungutan pajak dan retribusi daerah.',
                ],
            ],
            'sub_units' => [
                [
                    'name' => 'Muhammad Husni Thamrin, S.Ak',
                    'role' => 'Kepala Sub Bidang Perencanaan Pendapatan Daerah',
                    'photo' => asset('images/profil/bidang_pppd-107.png'),
                    'tugas_pokok' => 'Melaksanakan penyusunan bahan perhitungan target pendapatan, perencanaan pendapatan, dan pelaksanaan perencanaan kinerja pendapatan.',
                    'uraian_tugas' => [
                        'Menyiapkan dan melaksanakan bahan penyusunan rencana Target Pendapatan Pajak Daerah, Retribusi Daerah, Dana Transfer Daerah, dan Pendapatan Daerah Lainnya yang Sah;',
                        'Menghimpun, mengolah, dan menyajikan data informasi target pendapatan daerah dari seluruh sumber pendapatan daerah;',
                        'Menyiapkan bahan, mengolah, dan menyusun rencana target pendapatan daerah yang akan ditetapkan dalam APBD;',
                        'Menyiapkan bahan dan melaksanakan monitoring serta evaluasi dalam rangka memprediksi target pendapatan daerah.',
                    ],
                ],
                [
                    'name' => 'Emzita Hudaya, ST',
                    'role' => 'Kepala Sub Bidang Analisa Pendapatan Daerah',
                    'photo' => asset('images/profil/bidang_pppd-110.png'),
                    'tugas_pokok' => 'Melaksanakan analisa terhadap target dan realisasi penerimaan pendapatan daerah.',
                    'uraian_tugas' => [
                        'Menghimpun dan menyusun bahan analisa terhadap target pendapatan daerah;',
                        'Melakukan kerja sama dengan pihak terkait dalam rangka analisa perhitungan target pendapatan daerah;',
                        'Menghimpun data penerimaan pendapatan daerah sebagai bahan analisa penerimaan pendapatan daerah;',
                        'Melaksanakan tugas lain sesuai dengan bidang tugas dan kewenangannya.',
                    ],
                ],
                [
                    'name' => 'Ronny Wijaya, S.STP., M.M',
                    'role' => 'Kepala Sub Bidang Pengendalian dan Evaluasi Pendapatan Daerah',
                    'photo' => asset('images/profil/bidang_pppd-ronny.png'),
                    'tugas_pokok' => 'Melaksanakan pengendalian, evaluasi, dan pembinaan operasional pemungutan pendapatan daerah.',
                    'uraian_tugas' => [
                        'Melaksanakan pengendalian operasional prosedur pajak daerah dan retribusi daerah;',
                        'Melaksanakan pengendalian administrasi pelayanan pajak daerah dan retribusi daerah;',
                        'Melaksanakan evaluasi operasional prosedur pajak daerah dan retribusi daerah;',
                        'Melaksanakan monitoring dan sinkronisasi regulasi yang terkait dengan pendapatan daerah;',
                        'Melaksanakan monitoring dan evaluasi internal terhadap penyelenggaraan administrasi penerimaan pendapatan daerah.',
                    ],
                ],
            ],
        ];

        return Inertia::render('Frontend/Profil/Unit', compact('unit'));
    }

    public function bidangPpd(): Response
    {
        $unit = [
            'breadcrumb' => 'Bidang PPD',
            'page_title' => 'Bidang Pengelolaan Pendapatan Daerah (PPD)',
            'subtitle' => 'Koordinasi, pembinaan, fasilitasi, dan supervisi pemungutan pajak daerah, retribusi daerah, dana transfer, serta penyusunan kebijakan.',
            'head' => [
                'name' => 'Indra Surya Saputra, S.STP, M.M',
                'role' => 'Plt. Kepala Bidang Pengelolaan Pendapatan Daerah',
                'photo' => asset('images/profil/bidang_ppd-101.png'),
                'tugas_pokok' => 'Mengoordinasikan, membina, mengatur, dan mengendalikan pengelolaan pendapatan daerah.',
                'uraian_tugas' => [
                    'Menyusun bahan perumusan kebijakan teknis pengelolaan pendapatan daerah;',
                    'Menyusun program, mengoordinasikan, membina, mengatur, dan mengendalikan perencanaan serta pengembangan pendapatan daerah;',
                    'Menyusun program, mengoordinasikan, membina, mengatur, dan mengendalikan pemungutan dan pelayanan pendapatan daerah;',
                    'Menyusun program, mengoordinasikan, membina, mengatur, dan mengendalikan supervisi serta pemantauan pelayanan pendapatan daerah;',
                    'Melaksanakan tugas lain sesuai dengan bidang tugas dan kewenangannya.',
                ],
                'fungsi' => [
                    'Penyusunan program, koordinasi, pembinaan, pengaturan, dan pengendalian pengelolaan serta pengembangan pendapatan daerah;',
                    'Koordinasi, pembinaan, pengaturan, dan pengendalian pemungutan dan pelayanan pendapatan daerah;',
                    'Koordinasi, pembinaan, pengaturan, dan pengendalian supervisi serta pemantauan pelayanan pendapatan daerah.',
                ],
            ],
            'sub_units' => [
                [
                    'name' => 'M. Zharifinur Aufar, S.STP, MA',
                    'role' => 'Kepala Sub Bidang Pajak Daerah',
                    'photo' => asset('images/profil/bidang_ppd-104.png'),
                    'tugas_pokok' => 'Melaksanakan dan memberikan bimbingan teknis, fasilitasi, serta supervisi pemungutan dan pelayanan pajak daerah.',
                    'uraian_tugas' => [
                        'Menyiapkan bahan rencana kegiatan, petunjuk teknis, norma, standar, prosedur, dan kriteria pemungutan serta pelayanan pajak daerah;',
                        'Mengumpulkan, mengolah, menganalisis, dan menyajikan data pendapatan pajak daerah;',
                        'Melaksanakan intensifikasi dan ekstensifikasi pemungutan serta pelayanan pajak daerah;',
                        'Melaksanakan pelayanan dan penyelesaian pengaduan serta keberatan pajak daerah;',
                        'Melaksanakan supervisi, monitoring, dan analisis hasil pengelolaan pajak daerah secara periodik;',
                        'Menyusun laporan kinerja pemungutan dan pelayanan pajak daerah serta berkoordinasi dengan instansi terkait.',
                    ],
                ],
                [
                    'name' => 'Muhammad Ridho Yudha Pratama, S.IP, M.A.P.',
                    'role' => 'Kepala Sub Bidang Retribusi dan Dana Transfer',
                    'photo' => asset('images/profil/bidang_ppd-103.png'),
                    'tugas_pokok' => 'Melaksanakan monitoring, pembinaan, fasilitasi, koordinasi, dan supervisi pemungutan serta pengelolaan pendapatan retribusi daerah, dana transfer, dan pendapatan lainnya.',
                    'uraian_tugas' => [
                        'Menyiapkan bahan rencana kegiatan pemungutan dan pengelolaan pendapatan retribusi daerah, dana transfer, serta pendapatan lainnya;',
                        'Mengumpulkan, mengolah, dan menyajikan data pendapatan retribusi daerah, dana transfer, dan pendapatan lainnya;',
                        'Menyusun laporan hasil penerimaan dan pemungutan pengelolaan retribusi daerah, dana transfer, dan pendapatan lainnya;',
                        'Melaksanakan intensifikasi, ekstensifikasi, dan pemantauan pengelolaan retribusi daerah, dana transfer, dan pendapatan lainnya;',
                        'Melaksanakan koordinasi dengan satuan/unit kerja dan instansi terkait serta menyusun laporan kinerja pengelolaan.',
                    ],
                ],
                [
                    'name' => 'Gusti Muhammad Chalifah, SE',
                    'role' => 'Kepala Sub Bidang Penyusunan Kebijakan Pendapatan Daerah',
                    'photo' => asset('images/profil/bidang_ppd-102.png'),
                    'tugas_pokok' => 'Menyusun kebijakan dalam hal pengelolaan pajak daerah, retribusi daerah, dan dana transfer daerah.',
                    'uraian_tugas' => [
                        'Menyusun dan mengoordinasikan petunjuk teknis pengelolaan pemungutan dan pelayanan pajak daerah, retribusi daerah, serta dana transfer;',
                        'Menyusun dan mengoordinasikan norma, standar, prosedur, dan kriteria pemungutan dan pelayanan pendapatan daerah;',
                        'Menyusun kebijakan penghapusan, keringanan, dan restitusi pajak daerah, retribusi daerah, dan pendapatan lainnya;',
                        'Menyusun kebijakan penghapusan piutang pajak daerah, retribusi daerah, dan pendapatan lainnya;',
                        'Menyelenggarakan telaahan staf sebagai bahan pengambilan kebijakan serta berkoordinasi dengan pihak terkait.',
                    ],
                ],
            ],
        ];

        return Inertia::render('Frontend/Profil/Unit', compact('unit'));
    }

    public function bidangIpsipd(): Response
    {
        $unit = [
            'breadcrumb' => 'Bidang IPSIPD',
            'page_title' => 'Bidang Inovasi dan Pengelolaan Sistem Informasi Pendapatan Daerah (IPSIPD)',
            'subtitle' => 'Pengembangan inovasi pendapatan, tata kelola infrastruktur TI, serta pengelolaan data dan aplikasi pendapatan daerah.',
            'head' => [
                'name' => 'Andi Irawan, S.Kom., M.I.P',
                'role' => 'Kepala Bidang Inovasi dan Pengelolaan Sistem Informasi Pendapatan Daerah',
                'photo' => asset('images/profil/bidang_ipsipd-108.png'),
                'tugas_pokok' => 'Melaksanakan pengembangan dan inovasi pendapatan serta pengelolaan sistem informasi pendapatan daerah baik dari sistem perangkat lunak maupun perangkat keras yang menunjang peningkatan pendapatan daerah.',
                'uraian_tugas' => [
                    'Melakukan inventarisasi dan identifikasi potensi pendapatan daerah;',
                    'Menghimpun bahan perumusan kebijakan teknis pengembangan penerimaan pendapatan daerah;',
                    'Mengoordinasikan pelaksanaan pengkajian terhadap rencana pengembangan penerimaan pendapatan daerah;',
                    'Merumuskan kebijakan teknis pengelolaan sistem informasi pajak daerah serta menghimpun, mengolah, dan menganalisis kebutuhan data berbasis teknologi informasi;',
                    'Mengelola dan memelihara basis data pendapatan daerah (PAD, Dana Transfer Daerah, dan Lain-lain Pendapatan Daerah yang Sah);',
                    'Mengoordinasikan dan menyelenggarakan pembangunan serta pengembangan sistem informasi layanan pajak daerah, retribusi daerah, dan pendapatan lainnya.',
                ],
                'fungsi' => [
                    'Inventarisasi dan identifikasi potensi pendapatan daerah;',
                    'Koordinasi bahan perumusan kebijakan teknis pengembangan penerimaan pendapatan daerah;',
                    'Pengelolaan infrastruktur dan tata kelola pendapatan;',
                    'Pengelolaan data dan aplikasi pendapatan daerah.',
                ],
            ],
            'sub_units' => [
                [
                    'name' => 'Muhammad Noor Aprida Dharmawan, S.E., M.M.',
                    'role' => 'Kepala Sub Bidang Inovasi Pendapatan',
                    'photo' => asset('images/profil/bidang_ipsipd-109.png'),
                    'tugas_pokok' => 'Melaksanakan supervisi, monitoring, dan identifikasi potensi guna inovasi pengembangan pendapatan daerah.',
                    'uraian_tugas' => [
                        'Menyiapkan bahan dan melaksanakan inventarisasi serta identifikasi potensi pendapatan daerah;',
                        'Menghimpun bahan perencanaan kebijakan inovasi terhadap penerimaan pendapatan daerah;',
                        'Melaksanakan koordinasi dan pengkajian terhadap rencana pengembangan penerimaan pendapatan daerah melalui intensifikasi dan ekstensifikasi;',
                        'Melaksanakan koordinasi, supervisi, monitoring, dan identifikasi terkait pengembangan potensi penerimaan pendapatan daerah.',
                    ],
                ],
                [
                    'name' => 'Mahyuni, SE',
                    'role' => 'Kepala Sub Bidang Infrastruktur dan Tata Kelola Pendapatan',
                    'photo' => asset('images/profil/bidang_ipsipd-pas-foto-bapenda-2.png'),
                    'tugas_pokok' => 'Menyelenggarakan pembangunan dan tata kelola sistem informasi layanan pendapatan daerah serta mengelola sarana dan prasarana teknologi informasi pendapatan daerah.',
                    'uraian_tugas' => [
                        'Menyelenggarakan pembangunan, pengembangan, integrasi, dan tata kelola sistem informasi layanan pajak daerah, retribusi daerah, dan pendapatan lainnya;',
                        'Menyiapkan bahan dan melaksanakan inventarisasi kebutuhan sarana dan prasarana penyelenggaraan sistem pendapatan berbasis teknologi;',
                        'Menyelenggarakan koordinasi, pembinaan, dan pengendalian teknis di bidang pengelolaan sistem informasi pendapatan;',
                        'Menyusun Standar Operasional Prosedur (SOP), pengkajian program kerja, serta bahan pengoordinasian dan pembinaan UPPD.',
                    ],
                ],
                [
                    'name' => 'Ridhana Maulani, S.Kom',
                    'role' => 'Kepala Sub Bidang Pengelolaan Data Pendapatan dan Aplikasi Pendapatan',
                    'photo' => asset('images/profil/bidang_ipsipd-111.png'),
                    'tugas_pokok' => 'Melaksanakan dan memberikan bimbingan teknis, fasilitasi, dan supervisi pengelolaan data serta sistem informasi pendapatan daerah.',
                    'uraian_tugas' => [
                        'Menghimpun, mengolah, dan menganalisis kebutuhan data sistem informasi pendapatan berbasis teknologi informasi;',
                        'Menyelenggarakan pengelolaan dan keamanan data serta sistem informasi layanan pajak daerah, retribusi daerah, dan pendapatan lainnya;',
                        'Mengelola data Pendapatan Daerah (PAD, Dana Transfer Daerah, dan Lain-lain Pendapatan Daerah yang Sah);',
                        'Menyusun SOP, mengkaji program kerja, serta menyiapkan bahan pembinaan UPPD terkait Sistem Informasi Pendapatan Daerah.',
                    ],
                ],
            ],
        ];

        return Inertia::render('Frontend/Profil/Unit', compact('unit'));
    }
}
