<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Stores uploaded images on the "uploads" disk, resized and converted to WebP
 * for faster page loads. Uses the bundled GD extension (no extra dependency).
 */
class ImageService
{
    private const QUALITY = 82;

    public function store(UploadedFile $file, string $directory, int $maxWidth = 1600): string
    {
        $source = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));
        if ($source === false) {
            throw new RuntimeException('File gambar tidak dapat dibaca.');
        }

        $source = $this->applyOrientation($source, $file);
        $image = $this->resize($source, $maxWidth);

        ob_start();
        imagewebp($image, null, self::QUALITY);
        $binary = (string) ob_get_clean();

        $path = trim($directory, '/').'/'.date('Y/m').'/'.Str::lower(Str::random(32)).'.webp';
        Storage::disk('uploads')->put($path, $binary);

        return $path;
    }

    /** Replaces an existing file with a new upload and returns the new path. */
    public function replace(?string $oldPath, UploadedFile $file, string $directory, int $maxWidth = 1600): string
    {
        $path = $this->store($file, $directory, $maxWidth);
        $this->delete($oldPath);

        return $path;
    }

    /**
     * Resolves the new value of an image field from a form submission:
     * a new upload replaces the current file, "remove_{field}" clears it,
     * otherwise the current path is kept.
     */
    public function fromRequest(Request $request, string $field, ?string $current, string $directory, int $maxWidth = 1600): ?string
    {
        if ($request->hasFile($field)) {
            return $this->replace($current, $request->file($field), $directory, $maxWidth);
        }

        if ($request->boolean('remove_'.$field)) {
            $this->delete($current);

            return null;
        }

        return $current;
    }

    public function delete(?string $path): void
    {
        // Never allow traversal outside the uploads disk.
        if ($path && ! str_contains($path, '..') && Storage::disk('uploads')->exists($path)) {
            Storage::disk('uploads')->delete($path);
        }
    }

    private function resize(\GdImage $source, int $maxWidth): \GdImage
    {
        $width = imagesx($source);
        $height = imagesy($source);
        $targetWidth = min($width, $maxWidth);
        $targetHeight = (int) round($height * ($targetWidth / $width));

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

        return $canvas;
    }

    /** Rotates JPEG photos taken on phones according to their EXIF orientation. */
    private function applyOrientation(\GdImage $image, UploadedFile $file): \GdImage
    {
        if (! function_exists('exif_read_data') || ! in_array($file->getMimeType(), ['image/jpeg', 'image/jpg'], true)) {
            return $image;
        }

        $orientation = (int) (@exif_read_data($file->getRealPath())['Orientation'] ?? 1);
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

        return $rotated ?: $image;
    }
}
