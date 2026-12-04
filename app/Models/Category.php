<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasImage, HasSlug;

    protected $fillable = ['name', 'slug', 'description', 'image', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Adds cover_image: the photo of the first published menu of the category (shared file, no copy),
     * used when the category has no photo of its own.
     */
    public function scopeWithCover(Builder $query): Builder
    {
        return $query->addSelect(['cover_image' => Menu::query()->select('image')
            ->whereColumn('category_id', 'categories.id')
            ->where('is_published', true)
            ->whereNotNull('image')
            // a menu not already shown in Menu Pilihan first, so the homepage does not repeat the photo
            ->orderBy('is_featured')->orderBy('sort_order')->orderBy('id')
            ->limit(1)]);
    }

    /** The category photo, or its first menu photo (needs withCover()). */
    public function coverUrl(): ?string
    {
        return $this->imageUrl() ?? $this->imageUrl('cover_image');
    }
}
