<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use App\Models\Concerns\HasSlug;
use App\Support\Text;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Package extends Model
{
    use HasImage, HasSlug, SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'tagline', 'description', 'price', 'price_unit', 'image',
        'duration', 'portion', 'protein_options', 'vegetable_info', 'carb_info', 'fruit_info', 'delivery_info', 'nutrition_info', 'advantages', 'additional_info',
        'is_highlighted', 'is_published', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'is_highlighted' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(PackageItem::class)->orderBy('sort_order')->orderBy('id');
    }

    public function menus(): BelongsToMany
    {
        return $this->belongsToMany(Menu::class)->orderBy('menus.sort_order')->orderBy('menus.name');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /** @return list<string> */
    public function proteinList(): array
    {
        return Text::lines($this->protein_options);
    }

    /** @return list<string> */
    public function advantageList(): array
    {
        return Text::lines($this->advantages);
    }
}
