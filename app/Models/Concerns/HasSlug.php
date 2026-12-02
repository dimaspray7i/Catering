<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Generates a unique slug from the "name" attribute when none is provided.
 */
trait HasSlug
{
    public static function bootHasSlug(): void
    {
        static::saving(function ($model) {
            // Keep existing URLs stable: only (re)build the slug when it is empty or edited explicitly.
            if (! $model->slug || $model->isDirty('slug')) {
                $source = $model->slug ?: $model->name;
                $model->slug = static::uniqueSlug(Str::slug($source) ?: Str::lower(Str::random(8)), $model->getKey());
            }
        });

        static::deleted(function ($model) {
            if (method_exists($model, 'isForceDeleting') && ! $model->isForceDeleting()) {
                static::releaseSlug($model);
            }
        });
    }

    /** Releases the slug of a soft-deleted record so a new record can reuse the same URL. */
    public static function releaseSlug($model): void
    {
        $model->slug = Str::limit($model->slug, 120, '').'-dihapus-'.$model->getKey();
        $model->saveQuietly();
    }

    protected static function uniqueSlug(string $base, mixed $ignoreId = null): string
    {
        $slug = Str::limit($base, 150, '');
        $query = fn (string $candidate) => static::query()
            ->when(method_exists(static::class, 'bootSoftDeletes'), fn ($q) => $q->withTrashed())
            ->where('slug', $candidate)
            ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
            ->exists();

        $candidate = $slug;
        $i = 2;
        while ($query($candidate)) {
            $candidate = $slug.'-'.$i++;
        }

        return $candidate;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
