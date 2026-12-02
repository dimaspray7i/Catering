<?php

namespace App\Models\Concerns;

/**
 * Resolves public URLs for images stored on the "uploads" disk.
 */
trait HasImage
{
    public function imageUrl(string $attribute = 'image'): ?string
    {
        $path = $this->{$attribute};

        return $path ? asset('uploads/'.ltrim($path, '/')) : null;
    }
}
