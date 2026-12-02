<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/** Optional small WebP display image; the original APOD is never changed. */
class ApodPreview
{
    public static function path(string $originalPath): string
    {
        return 'apod/previews/'.hash('sha256', $originalPath).'.webp';
    }

    public static function generate(string $originalPath): bool
    {
        if (! extension_loaded('gd') || ! function_exists('imagewebp')) {
            return false;
        }

        $disk = Storage::disk('public');
        $previewPath = self::path($originalPath);

        if ($disk->exists($previewPath)) {
            return true;
        }

        if (! $disk->exists($originalPath)) {
            return false;
        }

        $extension = strtolower(pathinfo($originalPath, PATHINFO_EXTENSION));

        // Animated GIFs should stay animated, and unsupported types use the original.
        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return false;
        }

        $imageInfo = @getimagesize($disk->path($originalPath));

        if (! $imageInfo || $imageInfo[0] < 1 || $imageInfo[1] < 1 || $imageInfo[0] * $imageInfo[1] > 25000000) {
            return false;
        }

        $source = @imagecreatefromstring($disk->get($originalPath));

        if ($source === false) {
            return false;
        }

        $width = imagesx($source);
        $height = imagesy($source);
        $targetWidth = min($width, 1200);
        $targetHeight = max(1, (int) round($height * $targetWidth / $width));
        $resized = imagecreatetruecolor($targetWidth, $targetHeight);
        $saved = false;

        try {
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

            ob_start();
            $success = imagewebp($resized, null, 76);
            $webp = ob_get_clean();

            if ($success && is_string($webp) && $webp !== '') {
                $saved = $disk->put($previewPath, $webp);
            }
        } finally {
            imagedestroy($resized);
            imagedestroy($source);
        }

        return $saved;
    }
}
