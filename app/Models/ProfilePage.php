<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilePage extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'title',
        'subtitle',
        'featured_image',
        'data',
    ];

    protected $casts = [
        'data' => 'array',
    ];

    public static function resolvePhotoUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $trimmed = trim($path);
        if ($trimmed === '') {
            return null;
        }

        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://') || str_starts_with($trimmed, '/')) {
            return $trimmed;
        }

        if (str_starts_with($trimmed, 'images/')) {
            return asset($trimmed);
        }

        return asset('storage/' . $trimmed);
    }

    public function getFeaturedImageUrlAttribute(): ?string
    {
        return self::resolvePhotoUrl($this->featured_image);
    }
}
