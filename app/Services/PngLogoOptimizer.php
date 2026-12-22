<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class PngLogoOptimizer
{
    public const int MAX_DIMENSION = 1024;

    /**
     * Resize (if larger than MAX_DIMENSION) and losslessly compress an uploaded PNG logo.
     */
    public static function optimize(
        TemporaryUploadedFile $file,
        string $disk = 'public',
        string $directory = 'school-logos',
        int $maxDimension = self::MAX_DIMENSION,
    ): string {
        $realPath = $file->getRealPath();
        $raw = $realPath !== false ? @file_get_contents($realPath) : false;

        if ($raw === false || ! function_exists('imagecreatefromstring')) {
            return $file->storePublicly($directory, $disk);
        }

        $source = @imagecreatefromstring($raw);
        if (! $source instanceof \GdImage) {
            return $file->storePublicly($directory, $disk);
        }

        $width = imagesx($source);
        $height = imagesy($source);

        if ($width <= 0 || $height <= 0) {
            return $file->storePublicly($directory, $disk);
        }

        $targetWidth = $width;
        $targetHeight = $height;

        if ($width > $maxDimension || $height > $maxDimension) {
            $scale = min($maxDimension / $width, $maxDimension / $height);
            $targetWidth = max(1, (int) round($width * $scale));
            $targetHeight = max(1, (int) round($height * $scale));
        }

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        if (! $canvas instanceof \GdImage) {
            return $file->storePublicly($directory, $disk);
        }

        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        imagefill($canvas, 0, 0, $transparent);

        imagecopyresampled(
            $canvas,
            $source,
            0,
            0,
            0,
            0,
            $targetWidth,
            $targetHeight,
            $width,
            $height,
        );

        ob_start();
        $encoded = imagepng($canvas, null, 9, PNG_ALL_FILTERS);
        $pngBytes = ob_get_clean();

        if (! $encoded || ! is_string($pngBytes) || $pngBytes === '') {
            return $file->storePublicly($directory, $disk);
        }

        $path = trim($directory, '/').'/'.Str::ulid().'.png';
        Storage::disk($disk)->put($path, $pngBytes);

        return $path;
    }
}
