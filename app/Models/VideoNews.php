<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoNews extends Model
{
    use HasFactory;

    protected $table = 'video_news';

    protected $fillable = [
        'title',
        'slug',
        'thumbnail',
        'video_url',
        'embed_url',
        'description',
        'published_at',
        'is_published',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_published' => 'boolean',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where(function (Builder $q): void {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    public static function extractYoutubeId(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        $url = trim($url);

        if (preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~i', $url, $matches)) {
            return $matches[1];
        }

        return null;
    }

    public static function toEmbedUrl(?string $url): ?string
    {
        $videoId = self::extractYoutubeId($url);

        return $videoId ? "https://www.youtube.com/embed/{$videoId}" : null;
    }

    public static function youtubeThumbnailUrl(?string $videoId): ?string
    {
        return $videoId ? "https://img.youtube.com/vi/{$videoId}/hqdefault.jpg" : null;
    }

    public function getYoutubeIdAttribute(): ?string
    {
        return self::extractYoutubeId($this->video_url) ?? self::extractYoutubeId($this->embed_url);
    }

    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail) {
            if (str_starts_with($this->thumbnail, 'http://') || str_starts_with($this->thumbnail, 'https://')) {
                return $this->thumbnail;
            }

            return asset('storage/' . $this->thumbnail);
        }

        $fallback = self::youtubeThumbnailUrl($this->youtube_id);
        if ($fallback) {
            return $fallback;
        }

        return asset('assets/images/logo-bapenda.png');
    }
}
