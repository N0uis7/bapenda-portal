<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Uppd extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'regency',
        'address',
        'phone',
        'email',
        'operational_hours',
        'services',
        'status',
        'map_url',
        'maps_url',
        'maklumat_image',
        'layanan_unggulan_image',
        'sarana_prasarana_image',
    ];

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', 'aktif');
    }

    public function getServicesArrayAttribute(): array
    {
        if (! $this->services) {
            return [];
        }
        return array_filter(array_map('trim', explode(',', $this->services)));
    }

    public function getGoogleMapsUrlAttribute(): string
    {
        if ($this->maps_url) {
            return $this->maps_url;
        }

        if ($this->map_url) {
            return $this->map_url;
        }

        return 'https://www.google.com/maps/search/?api=1&query=' . urlencode($this->name . ', ' . $this->address);
    }

    public function getGoogleMapsEmbedUrlAttribute(): string
    {
        if ($this->maps_url && str_contains($this->maps_url, '/maps/embed')) {
            return $this->maps_url;
        }

        return 'https://maps.google.com/maps?q=' . urlencode($this->name . ', ' . $this->address) . '&hl=id&z=16&output=embed';
    }

    public function getMaklumatImageUrlAttribute(): ?string
    {
        return $this->maklumat_image ? asset('storage/' . $this->maklumat_image) : null;
    }

    public function getLayananUnggulanImageUrlAttribute(): ?string
    {
        return $this->layanan_unggulan_image ? asset('storage/' . $this->layanan_unggulan_image) : null;
    }

    public function getSaranaPrasaranaImageUrlAttribute(): ?string
    {
        return $this->sarana_prasarana_image ? asset('storage/' . $this->sarana_prasarana_image) : null;
    }
}
