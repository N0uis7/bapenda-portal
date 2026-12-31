<?php

namespace Database\Seeders;

use App\Models\VideoNews;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BeritaVideoSeeder extends Seeder
{
    public function run(): void
    {
        $jsonPath = database_path('data/berita_video.json');
        if (! File::exists($jsonPath)) {
            $this->command?->warn("File berita_video.json tidak ditemukan di {$jsonPath}.");
            return;
        }

        $payload = json_decode(File::get($jsonPath), true);
        if (! is_array($payload)) {
            $this->command?->warn('Format JSON berita_video.json tidak valid.');
            return;
        }

        $root = $payload['berita_video'] ?? $payload;
        $rawItems = [];

        if (! empty($root['daftar_video']) && is_array($root['daftar_video'])) {
            foreach ($root['daftar_video'] as $item) {
                if (is_string($item)) {
                    $rawItems[] = ['video_url' => $item];
                } elseif (is_array($item)) {
                    $rawItems[] = $item;
                }
            }
        }

        if (! empty($root['semua_video_url']) && is_array($root['semua_video_url'])) {
            foreach ($root['semua_video_url'] as $url) {
                if (is_string($url)) {
                    $rawItems[] = ['video_url' => $url];
                }
            }
        }

        $seenIds = [];
        $index = 0;

        foreach ($rawItems as $item) {
            $videoUrl = trim((string) ($item['video_url'] ?? $item['url'] ?? ''));
            $videoId = VideoNews::extractYoutubeId($videoUrl);
            if (! $videoId || isset($seenIds[$videoId])) {
                continue;
            }

            $seenIds[$videoId] = true;
            $index++;

            $embedUrl = "https://www.youtube.com/embed/{$videoId}";
            $thumbnail = trim((string) ($item['thumbnail'] ?? ''));
            if ($thumbnail === '') {
                $thumbnail = VideoNews::youtubeThumbnailUrl($videoId);
            }

            $title = trim((string) ($item['title'] ?? $item['judul'] ?? ''));
            if ($title === '') {
                $title = "Berita Video Bapenda Kalsel #{$index}";
            }

            $slug = Str::slug($title);
            if ($slug === '') {
                $slug = 'berita-video-' . Str::lower($videoId);
            }

            // Pastikan slug unik bila judul sama
            if (VideoNews::where('slug', $slug)->where('embed_url', '!=', $embedUrl)->exists()) {
                $slug .= '-' . Str::lower($videoId);
            }

            $description = trim((string) ($item['description'] ?? $item['deskripsi'] ?? ''));
            $publishedAt = ! empty($item['published_at'])
                ? $item['published_at']
                : now()->subDays($index - 1);

            VideoNews::updateOrCreate(
                ['embed_url' => $embedUrl],
                [
                    'title' => $title,
                    'slug' => $slug,
                    'thumbnail' => $thumbnail,
                    'video_url' => $videoUrl,
                    'description' => $description !== '' ? $description : null,
                    'published_at' => $publishedAt,
                    'is_published' => true,
                ]
            );
        }

        $this->command?->info("BeritaVideoSeeder selesai: {$index} video diproses.");
    }
}
