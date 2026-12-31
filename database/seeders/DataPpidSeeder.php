<?php

namespace Database\Seeders;

use App\Models\InfoPage;
use Illuminate\Database\Seeder;

class DataPpidSeeder extends Seeder
{
    public function run(): void
    {
        $dataDefinitions = [
            'regulasi' => [
                'slug' => 'regulasi',
                'title' => 'Regulasi',
                'subtitle' => 'Peraturan Daerah, Peraturan Gubernur, dan Keputusan Gubernur terkait Pajak Daerah dan Retribusi Daerah.',
                'icon' => 'bi bi-journal-bookmark',
                'order' => 1,
            ],
            'pka' => [
                'slug' => 'pka',
                'title' => 'PKA',
                'subtitle' => 'Dokumen Perencanaan, Keuangan, dan Aset (Renstra, Renja, DPA, RUP, LAKIP, Laporan Keuangan, LHKPN, dan KIB).',
                'icon' => 'bi bi-folder2-open',
                'order' => 2,
            ],
            'lapor' => [
                'slug' => 'lapor',
                'title' => 'Lapor',
                'subtitle' => 'Kanal Aspirasi dan Pengaduan Online Rakyat (SP4N-LAPOR!) Pemerintah Provinsi Kalimantan Selatan.',
                'icon' => 'bi bi-megaphone',
                'order' => 3,
                'extra_links' => [
                    ['title' => 'Buka Portal Resmi SP4N-LAPOR!', 'url' => 'https://www.lapor.go.id/'],
                ],
            ],
            'skm' => [
                'slug' => 'skm',
                'title' => 'SKM (Survei Kepuasan Masyarakat)',
                'subtitle' => 'Publikasi hasil Survei Kepuasan Masyarakat dan tindak lanjut peningkatan mutu layanan Bapenda Kalsel.',
                'icon' => 'bi bi-bar-chart-line',
                'order' => 4,
            ],
            'pengaduan' => [
                'slug' => 'pengaduan',
                'title' => 'Pengaduan',
                'subtitle' => 'Tata cara pengaduan layanan, grafik publikasi pengaduan, dan akses pelacakan tiket pengaduan portal.',
                'icon' => 'bi bi-chat-square-text',
                'order' => 5,
                'extra_links' => [
                    ['title' => 'Formulir Pengaduan & Lacak Tiket Portal', 'url' => '/pengaduan'],
                ],
            ],
            'kalender_kegiatan' => [
                'slug' => 'kalender-kegiatan',
                'title' => 'Kalender Kegiatan',
                'subtitle' => 'Jadwal dan kalender agenda kegiatan Badan Pendapatan Daerah Provinsi Kalimantan Selatan.',
                'icon' => 'bi bi-calendar-event',
                'order' => 6,
            ],
        ];

        $ppidDefinitions = [
            'seputar_ppid' => [
                'slug' => 'seputar-ppid-pelaksana',
                'title' => 'Seputar PPID Pelaksana',
                'subtitle' => 'Profil, visi misi, tugas, tanggung jawab, dan alur permohonan informasi publik PPID Pelaksana Bapenda Kalsel.',
                'icon' => 'bi bi-info-circle',
                'order' => 1,
            ],
            'sk_tim_ppid' => [
                'slug' => 'sk-tim-ppid-pelaksana',
                'title' => 'SK Tim PPID Pelaksana',
                'subtitle' => 'Surat Keputusan Tim Pengelola Informasi dan Dokumentasi (PPID) Pelaksana serta bagan struktur PPID.',
                'icon' => 'bi bi-people',
                'order' => 2,
            ],
            'sop_ppid' => [
                'slug' => 'sop',
                'title' => 'SOP PPID Pelaksana',
                'subtitle' => 'Standar Operasional Prosedur layanan permohonan informasi, penyelesaian keberatan, uji konsekuensi, dan pendokumentasian.',
                'icon' => 'bi bi-diagram-3',
                'order' => 3,
            ],
            'informasi_ppid' => [
                'slug' => 'informasi',
                'title' => 'Informasi',
                'subtitle' => 'Daftar Informasi Berkala, Informasi Dikecualikan, Informasi Serta Merta, Informasi Setiap Saat, dan Rekap Permohonan Data.',
                'icon' => 'bi bi-file-earmark-richtext',
                'order' => 4,
            ],
            'standar_pelayanan_uppd' => [
                'slug' => 'standar-pelayanan-uppd-se-kalsel',
                'title' => 'Standar Pelayanan UPPD Se-Kalsel',
                'subtitle' => 'Kompilasi dokumen Standar Pelayanan seluruh Unit Pelayanan Pendapatan Daerah (UPPD) se-Kalimantan Selatan.',
                'icon' => 'bi bi-building-check',
                'order' => 5,
            ],
        ];

        $this->seedSection('data', database_path('data/konten_layanan_informasi.json'), $dataDefinitions);
        $this->seedSection('ppid', database_path('data/konten_ppid.json'), $ppidDefinitions);
    }

    private function seedSection(string $section, string $jsonPath, array $definitions): void
    {
        $decoded = is_file($jsonPath)
            ? json_decode((string) file_get_contents($jsonPath), true)
            : [];

        if (! is_array($decoded)) {
            $decoded = [];
        }

        foreach ($definitions as $sourceKey => $meta) {
            $entry = is_array($decoded[$sourceKey] ?? null) ? $decoded[$sourceKey] : [];

            $contentBlocks = [];
            foreach ($entry['konten'] ?? [] as $block) {
                $tag = strtolower((string) ($block['tag'] ?? 'p'));
                $text = trim(preg_replace('/\s+/u', ' ', str_replace("\xc2\xa0", ' ', (string) ($block['isi'] ?? ''))));
                if ($text === '') {
                    continue;
                }
                $text = str_replace('[email protected]', 'ppid@bapenda.kalselprov.go.id', $text);
                $contentBlocks[] = [
                    'tag' => $tag,
                    'isi' => $text,
                ];
            }

            $documents = [];
            $seenDocKeys = [];
            foreach (array_merge($entry['dokumen'] ?? [], $entry['tautan_penting'] ?? []) as $doc) {
                $url = trim((string) ($doc['href'] ?? ''));
                $title = trim(preg_replace('/\s+/u', ' ', (string) ($doc['teks'] ?? 'Dokumen')));
                if ($url === '') {
                    continue;
                }
                $dedupKey = strtolower($title . '|' . $url);
                if (isset($seenDocKeys[$dedupKey])) {
                    continue;
                }
                $seenDocKeys[$dedupKey] = true;
                $documents[] = [
                    'title' => $title,
                    'url' => $url,
                ];
            }

            foreach ($meta['extra_links'] ?? [] as $extra) {
                $documents[] = $extra;
            }

            $images = [];
            foreach ($entry['gambar'] ?? [] as $idx => $url) {
                $path = parse_url((string) $url, PHP_URL_PATH) ?: '';
                $origName = urldecode(basename($path)) ?: ('img-' . ($idx + 1) . '.jpg');
                $localRel = sprintf('images/data-ppid/%s-%s-%02d-%s', $section, $sourceKey, $idx + 1, $origName);
                $src = is_file(public_path($localRel)) ? $localRel : (string) $url;

                $images[] = [
                    'src' => $src,
                    'title' => $meta['title'] . ' - Lampiran ' . ($idx + 1),
                ];
            }

            $tables = is_array($entry['tabel'] ?? null) ? $entry['tabel'] : [];
            $embeds = array_values(array_filter(is_array($entry['embeds'] ?? null) ? $entry['embeds'] : []));

            InfoPage::updateOrCreate(
                ['section' => $section, 'slug' => $meta['slug']],
                [
                    'source_key' => $sourceKey,
                    'title' => $meta['title'],
                    'subtitle' => $meta['subtitle'],
                    'icon' => $meta['icon'],
                    'content_blocks' => $contentBlocks,
                    'documents' => $documents,
                    'tables' => $tables,
                    'images' => $images,
                    'embeds' => $embeds,
                    'sort_order' => $meta['order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
