<?php

namespace Database\Seeders;

use App\Models\PageVisit;
use Illuminate\Database\Seeder;

class PageVisitSeeder extends Seeder
{
    public function run(): void
    {
        if (PageVisit::count() > 0) {
            return;
        }

        $pages = [
            ['url_path' => '/', 'page_title' => 'Beranda Portal Bapenda Kalsel', 'weight' => 45],
            ['url_path' => '/berita', 'page_title' => 'Berita & Artikel Bapenda Kalsel', 'weight' => 25],
            ['url_path' => '/uppd', 'page_title' => 'Direktori UPPD / Samsat Kalimantan Selatan', 'weight' => 20],
            ['url_path' => '/pengaduan', 'page_title' => 'Layanan Pengaduan & Permohonan Informasi Publik', 'weight' => 14],
            ['url_path' => '/berita/uppd-samsat-pelaihari-juara-1-tanah-laut-expo-2026', 'page_title' => 'Detail Berita: UPPD Samsat Pelaihari Juara 1 Tanah Laut Expo 2026', 'weight' => 10],
            ['url_path' => '/berita/panduan-syarat-tarif-pkb-dan-bbnkb-kalsel', 'page_title' => 'Detail Berita: Panduan Syarat & Tarif PKB dan BBNKB', 'weight' => 12],
        ];

        $userAgents = [
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/128.0.0.0 Safari/537.36',
            'Mozilla/5.0 (Linux; Android 14; SM-A546E) AppleWebKit/537.36 Chrome/128.0.0.0 Mobile Safari/537.36',
            'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 Mobile/15E148 Safari/604.1',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:129.0) Gecko/20100101 Firefox/129.0',
        ];

        $rows = [];
        $now = now();

        // Seed 14 days of realistic public traffic ending today
        for ($daysAgo = 13; $daysAgo >= 0; $daysAgo--) {
            $dateObj = $now->copy()->subDays($daysAgo);
            $visitDate = $dateObj->toDateString();

            // 8 to 22 unique visitors per day
            $uniqueVisitorsToday = 8 + (($daysAgo * 3 + 5) % 15);

            for ($v = 1; $v <= $uniqueVisitorsToday; $v++) {
                $sessionId = 'seed-sess-' . $visitDate . '-' . str_pad((string) $v, 3, '0', STR_PAD_LEFT);
                $ipAddress = '103.24.' . (10 + ($v % 40)) . '.' . (20 + ($v * 3 % 200));
                $ua = $userAgents[$v % count($userAgents)];

                // Each visitor generates 1 to 3 page hits
                $hitsByVisitor = 1 + ($v % 3);
                for ($h = 0; $h < $hitsByVisitor; $h++) {
                    $page = $pages[($v + $h + $daysAgo) % count($pages)];
                    $timestamp = $dateObj->copy()->setTime(8 + (($v + $h) % 12), ($v * 7 + $h * 11) % 60, ($h * 17) % 60);

                    $rows[] = [
                        'ip_address' => $ipAddress,
                        'session_id' => $sessionId,
                        'url_path' => $page['url_path'],
                        'page_title' => $page['page_title'],
                        'user_agent' => $ua,
                        'visit_date' => $visitDate,
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                    ];
                }
            }
        }

        foreach (array_chunk($rows, 100) as $chunk) {
            PageVisit::insert($chunk);
        }
    }
}
