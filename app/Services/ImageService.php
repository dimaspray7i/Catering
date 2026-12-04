<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Stores uploaded images on the "uploads" disk, resized and converted to WebP
 * for faster page loads. Uses the bundled GD extension (no extra dependency).
 *
 * Next to every image, smaller copies are saved ("name-480w.webp", "name-960w.webp")
 * so thumbnails and cards can download a size that fits instead of the full photo.
 * One stored file may be used by several records (e.g. a gallery photo reused for a menu);
 * it is only removed when no record uses it anymore.
 */
class ImageService
{
    private const QUALITY = 82;

    /** Widths of the smaller copies used in srcset. */
    public const VARIANT_WIDTHS = [480, 960];

    /** Every column that stores a path on the uploads disk (table => column). */
    private const REFERENCES = [
        ['galleries', 'image'], ['menus', 'image'], ['packages', 'image'], ['categories', 'image'],
        ['promotions', 'image'], ['certificates', 'image'], ['testimonials', 'photo'], ['settings', 'value'],
    ];

    public function store(UploadedFile $file, string $directory, int $maxWidth = 1600): string
    {
        $source = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));
        if ($source === false) {
            throw new RuntimeException('File gambar tidak dapat dibaca.');
        }

        $source = $this->applyOrientation($source, $file);
        $image = $this->resize($source, $maxWidth);

        $path = trim($directory, '/').'/'.date('Y/m').'/'.Str::lower(Str::random(32)).'.webp';
        Storage::disk('uploads')->put($path, $this->encode($image));
        $this->writeVariants($image, $path);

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

    /**
     * Like fromRequest(), but a photo picked from the gallery (field $libraryField, holding a gallery
     * image path validated by the caller) is used when nothing is uploaded or removed. The gallery file
     * is shared, never copied; the previous file is released through delete(), which keeps used files.
     */
    public function fromRequestOrLibrary(Request $request, string $field, ?string $current, string $directory, int $maxWidth, string $libraryField): ?string
    {
        $picked = $request->input($libraryField);
        if ($request->hasFile($field) || $request->boolean('remove_'.$field) || blank($picked)) {
            return $this->fromRequest($request, $field, $current, $directory, $maxWidth);
        }
        if ($picked !== $current) {
            $this->delete($current);
        }

        return $picked;
    }

    /**
     * Removes a file and its smaller copies, unless another record still uses it.
     * Call this while the record giving up the file still points at it (before it is
     * updated or deleted): that one reference is expected, any further one keeps the file.
     */
    public function delete(?string $path): void
    {
        if (! $this->isSafePath($path) || $this->references($path) > 1) {
            return;
        }

        $disk = Storage::disk('uploads');
        foreach ([$path, ...array_values($this->variantPaths($path))] as $file) {
            if ($disk->exists($file)) {
                $disk->delete($file);
            }
        }
    }

    /** Number of records (soft-deleted ones included) that point at this file. */
    public function references(string $path): int
    {
        return array_sum(array_map(fn (array $ref) => DB::table($ref[0])->where($ref[1], $path)->count(), self::REFERENCES));
    }

    /** srcset value for an uploaded image, or null when no smaller copy exists. */
    public function srcset(?string $path): ?string
    {
        if (! $this->isSafePath($path)) {
            return null;
        }

        $disk = Storage::disk('uploads');
        $candidates = [];
        foreach ($this->variantPaths($path) as $width => $variant) {
            if (is_file($disk->path($variant))) {
                $candidates[] = asset('uploads/'.$variant).' '.$width.'w';
            }
        }
        if (! $candidates || ! ($size = @getimagesize($disk->path($path)))) {
            return null;
        }
        $candidates[] = asset('uploads/'.$path).' '.$size[0].'w';

        return implode(', ', $candidates);
    }

    /** Creates missing smaller copies for an already stored image. Returns how many were written. */
    public function generateVariants(string $path): int
    {
        $disk = Storage::disk('uploads');
        if (! $this->isSafePath($path) || ! $disk->exists($path)) {
            return 0;
        }
        $missing = array_filter($this->variantPaths($path), fn ($variant) => ! $disk->exists($variant));
        if (! $missing || ! ($image = @imagecreatefromstring($disk->get($path)))) {
            return 0;
        }

        return $this->writeVariants($image, $path, array_keys($missing));
    }

    public function isVariant(string $path): bool
    {
        return (bool) preg_match('/-\d+w\.webp$/', $path);
    }

    /** @return array<int, string> width => path */
    private function variantPaths(string $path): array
    {
        $base = preg_replace('/\.webp$/', '', $path);
        $paths = [];
        foreach (self::VARIANT_WIDTHS as $width) {
            $paths[$width] = $base.'-'.$width.'w.webp';
        }

        return str_ends_with($path, '.webp') && ! $this->isVariant($path) ? $paths : [];
    }

    private function writeVariants(\GdImage $image, string $path, ?array $widths = null): int
    {
        $written = 0;
        foreach ($this->variantPaths($path) as $width => $variant) {
            if (($widths === null || in_array($width, $widths, true)) && imagesx($image) > $width) {
                Storage::disk('uploads')->put($variant, $this->encode($this->resize($image, $width)));
                $written++;
            }
        }

        return $written;
    }

    private function encode(\GdImage $image): string
    {
        ob_start();
        imagewebp($image, null, self::QUALITY);

        return (string) ob_get_clean();
    }

    private function isSafePath(?string $path): bool
    {
        // Never allow traversal outside the uploads disk.
        return $path !== null && $path !== '' && ! str_contains($path, '..');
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
