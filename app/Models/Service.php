<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'icon',
        'short_description',
        'detail_content',
        'category',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public const SAMSAT_SLUG_MAP = [
        'mall-pelayanan-publik' => 'samsat-mall-pelayanan-publik',
        'samsat-mall-pelayanan-publik' => 'samsat-mall-pelayanan-publik',
        'samsat-keliling' => 'samsat-keliling',
        'pelayanan-kesamsatan' => 'pelayanan-kesamsatan',
        'kedai-samsat' => 'kedai-samsat',
        'galuh-samsat' => 'galuh-samsat',
        'samsat-antar-jemput' => 'samsat-antar-jemput',
        'samsat-sore-malam' => 'warung-samsat-sore-malam',
        'warung-samsat-sore-malam' => 'warung-samsat-sore-malam',
        'samsat-pembantu' => 'samsat-pembantu',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function getDetailUrlAttribute(): ?string
    {
        if (isset(self::SAMSAT_SLUG_MAP[$this->slug])) {
            return route('layanan_samsat.show', self::SAMSAT_SLUG_MAP[$this->slug]);
        }

        return match ($this->slug) {
            'signal-samsat-digital' => 'https://samsatdigital.id/',
            default => null,
        };
    }

    public function getIsExternalDetailUrlAttribute(): bool
    {
        return $this->detail_url !== null && str_starts_with($this->detail_url, 'http') && ! str_starts_with($this->detail_url, url('/'));
    }
}
