<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InfoPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'section',
        'slug',
        'source_key',
        'title',
        'subtitle',
        'icon',
        'content_blocks',
        'documents',
        'tables',
        'images',
        'embeds',
        'featured_image',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'content_blocks' => 'array',
        'documents' => 'array',
        'tables' => 'array',
        'images' => 'array',
        'embeds' => 'array',
        'is_active' => 'boolean',
    ];

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeSection(Builder $query, string $section): Builder
    {
        return $query->where('section', $section)->orderBy('sort_order');
    }

    public function getFeaturedImageUrlAttribute(): ?string
    {
        return $this->featured_image ? asset('storage/' . $this->featured_image) : null;
    }

    public function getResolvedImagesAttribute(): array
    {
        $items = [];

        if ($this->featured_image_url) {
            $items[] = [
                'src' => $this->featured_image_url,
                'title' => $this->title,
            ];
        }

        foreach ($this->images ?? [] as $img) {
            $src = (string) ($img['src'] ?? '');
            if ($src === '') {
                continue;
            }
            if (! str_starts_with($src, 'http://') && ! str_starts_with($src, 'https://') && ! str_starts_with($src, '/')) {
                $src = asset($src);
            }
            $items[] = [
                'src' => $src,
                'title' => (string) ($img['title'] ?? $this->title),
            ];
        }

        return $items;
    }
}
