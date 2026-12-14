<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUploadService
{
    public function store(UploadedFile $file, string $folder, ?string $oldPath = null): string
    {
        if ($oldPath && $this->isLocalPath($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        $filename = Str::uuid().'.'.$file->extension();
        $path = $file->storeAs('uploads/'.$folder, $filename, 'public');

        $this->optimize($path);

        return $path;
    }

    /**
     * Downscale oversized uploads to a 1920px maximum width and re-encode
     * at a web-friendly quality when GD is available. No-ops gracefully
     * when GD is missing or the file is not a real image (e.g. test fakes).
     */
    private function optimize(string $path): void
    {
        if (! extension_loaded('gd')) {
            return;
        }

        try {
            $absolute = Storage::disk('public')->path($path);
            $info = @getimagesize($absolute);

            if ($info === false || $info[0] <= 1920) {
                return;
            }

            $type = $info[2];
            $source = match ($type) {
                IMAGETYPE_JPEG => @imagecreatefromjpeg($absolute),
                IMAGETYPE_PNG => @imagecreatefrompng($absolute),
                IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($absolute) : false,
                default => false,
            };

            if ($source === false) {
                return;
            }

            $width = imagesx($source);
            $height = imagesy($source);
            $newWidth = 1920;
            $newHeight = (int) round($height * ($newWidth / $width));
            $resized = imagecreatetruecolor($newWidth, $newHeight);

            if ($type === IMAGETYPE_PNG) {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
            }

            imagecopyresampled($resized, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

            match ($type) {
                IMAGETYPE_JPEG => imagejpeg($resized, $absolute, 82),
                IMAGETYPE_PNG => imagepng($resized, $absolute, 6),
                IMAGETYPE_WEBP => imagewebp($resized, $absolute, 82),
                default => null,
            };

            imagedestroy($source);
            imagedestroy($resized);
        } catch (\Throwable) {
            // Optimization is best-effort; the original upload remains valid.
        }
    }

    public function isLocalPath(?string $path): bool
    {
        return $path && ! Str::startsWith($path, ['http://', 'https://', '//']);
    }

    public static function url(?string $path, ?string $fallback = null): ?string
    {
        if (empty($path)) {
            return $fallback;
        }

        if (Str::startsWith($path, ['http://', 'https://', '//', 'data:'])) {
            return $path;
        }

        return asset('storage/'.$path);
    }
}
