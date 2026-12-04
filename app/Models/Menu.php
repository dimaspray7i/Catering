<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    use HasImage, HasSlug, SoftDeletes;

    protected $fillable = [
        'category_id', 'name', 'slug', 'short_description', 'description', 'ingredients', 'price', 'image',
        'calories', 'protein', 'carbs', 'fat', 'nutrition_notes', 'admin_note',
        'is_available', 'is_featured', 'is_published', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'calories' => 'integer',
            'protein' => 'float',
            'carbs' => 'float',
            'fat' => 'float',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function packages(): BelongsToMany
    {
        return $this->belongsToMany(Package::class);
    }

    /** Menus shown on the public site: published and inside an active category. */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->whereHas('category', fn (Builder $q) => $q->where('is_active', true));
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function hasNutrition(): bool
    {
        return $this->calories !== null || $this->protein !== null
            || $this->carbs !== null || $this->fat !== null || filled($this->nutrition_notes);
    }
}
