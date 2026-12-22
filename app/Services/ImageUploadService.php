<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUploadService
{
    public const PRESETS = [
        'gallery' => [
            'width' => 800,
            'height' => 1000,
            'mode' => 'cover_top',
            'quality' => 85,
        ],
        'uppd_poster' => [
            'width' => 900,
            'height' => 1200,
            'mode' => 'contain_white',
            'quality' => 85,
        ],
        'uppd_facility' => [
            'width' => 1200,
            'height' => 750,
            'mode' => 'cover_center',
            'quality' => 85,
        ],
        'news' => [
            'width' => 1200,
            'height' => 750,
            'mode' => 'cover_center',
            'quality' => 85,
        ],
        'video_news' => [
            'width' => 1280,
            'height' => 720,
            'mode' => 'cover_center',
            'quality' => 85,
        ],
        'banner' => [
            'width' => 1600,
            'height' => 700,
            'mode' => 'cover_center',
            'quality' => 85,
        ],
    ];

    /**
     * Proses, optimalkan, dan simpan gambar ke disk public sesuai preset rasio target.
     */
    public function store(UploadedFile $file, string $directory, string $preset, ?string $oldPath = null): string
    {
        $config = self::PRESETS[$preset] ?? self::PRESETS['news'];
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $ext = 'jpg';
        }

        $directory = trim($directory, '/');
        $filename = Str::random(40) . '.' . $ext;
        $relativePath = $directory . '/' . $filename;

        if (! extension_loaded('gd')) {
            $savedPath = $file->storeAs($directory, $filename, 'public');
            if ($savedPath && $oldPath && $savedPath !== $oldPath) {
                $this->delete($oldPath);
            }

            return $savedPath;
        }

        $binary = $this->processWithGd($file->getRealPath(), $ext, $config);
        if ($binary === null) {
            $savedPath = $file->storeAs($directory, $filename, 'public');
            if ($savedPath && $oldPath && $savedPath !== $oldPath) {
                $this->delete($oldPath);
            }

            return $savedPath;
        }

        $stored = Storage::disk('public')->put($relativePath, $binary);
        if ($stored && $oldPath && $relativePath !== $oldPath) {
            $this->delete($oldPath);
        }

        return $relativePath;
    }

    /**
     * Hapus file gambar lama dari disk public bila ada.
     */
    public function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private function processWithGd(string $realPath, string $ext, array $config): ?string
    {
        $raw = @file_get_contents($realPath);
        if ($raw === false) {
            return null;
        }

        $src = @imagecreatefromstring($raw);
        if (! $src) {
            return null;
        }

        $src = $this->fixOrientation($src, $realPath, $ext);
        $srcW = imagesx($src);
        $srcH = imagesy($src);

        if ($srcW <= 0 || $srcH <= 0) {
            imagedestroy($src);
            return null;
        }

        $targetW = (int) $config['width'];
        $targetH = (int) $config['height'];
        $mode = $config['mode'];
        $quality = (int) $config['quality'];

        $dst = imagecreatetruecolor($targetW, $targetH);
        if (! $dst) {
            imagedestroy($src);
            return null;
        }

        if ($mode === 'contain_white') {
            $white = imagecolorallocate($dst, 255, 255, 255);
            imagefill($dst, 0, 0, $white);

            $scale = min($targetW / $srcW, $targetH / $srcH);
            $drawW = max(1, (int) round($srcW * $scale));
            $drawH = max(1, (int) round($srcH * $scale));
            $dstX = (int) floor(($targetW - $drawW) / 2);
            $dstY = (int) floor(($targetH - $drawH) / 2);

            imagecopyresampled($dst, $src, $dstX, $dstY, 0, 0, $drawW, $drawH, $srcW, $srcH);
        } else {
            if (in_array($ext, ['png', 'webp'], true)) {
                imagealphablending($dst, false);
                imagesavealpha($dst, true);
                $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
                imagefill($dst, 0, 0, $transparent);
            }

            $srcRatio = $srcW / $srcH;
            $dstRatio = $targetW / $targetH;

            if ($srcRatio > $dstRatio) {
                // Sumber lebih lebar: potong horizontal di tengah
                $cropH = $srcH;
                $cropW = (int) round($srcH * $dstRatio);
                $srcX = (int) floor(($srcW - $cropW) / 2);
                $srcY = 0;
            } else {
                // Sumber lebih tinggi: potong dari atas (cover_top) atau tengah (cover_center)
                $cropW = $srcW;
                $cropH = (int) round($srcW / $dstRatio);
                $srcX = 0;
                $srcY = $mode === 'cover_top' ? 0 : (int) floor(($srcH - $cropH) / 2);
            }

            imagecopyresampled($dst, $src, 0, 0, $srcX, $srcY, $targetW, $targetH, $cropW, $cropH);
        }

        ob_start();
        if ($ext === 'png') {
            imagepng($dst, null, 6);
        } elseif ($ext === 'webp' && function_exists('imagewebp')) {
            imagewebp($dst, null, $quality);
        } else {
            imagejpeg($dst, null, $quality);
        }
        $output = ob_get_clean();

        imagedestroy($src);
        imagedestroy($dst);

        return is_string($output) && $output !== '' ? $output : null;
    }

    private function fixOrientation(\GdImage $image, string $realPath, string $ext): \GdImage
    {
        if (! in_array($ext, ['jpg', 'jpeg'], true) || ! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($realPath);
        $orientation = (int) ($exif['Orientation'] ?? 1);
        $angle = match ($orientation) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        if ($angle === 0) {
            return $image;
        }

        $rotated = imagerotate($image, $angle, 0);
        if ($rotated instanceof \GdImage) {
            imagedestroy($image);
            return $rotated;
        }

        return $image;
    }
}
