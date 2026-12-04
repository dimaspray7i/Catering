<?php

namespace App\Models;

use App\Support\Text;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Shipping rule shown to customers. Never used to calculate a fee automatically:
 * the final shipping cost is confirmed by the business via WhatsApp.
 */
class DeliveryPolicy extends Model
{
    public const FEE_TYPES = ['free' => 'Gratis ongkir', 'fixed' => 'Biaya tetap', 'distance' => 'Sesuai jarak'];

    public const DISTANCE_CONDITIONS = ['below' => 'Di bawah', 'above' => 'Lebih dari'];

    protected $fillable = [
        'name', 'description', 'purchase_types', 'meal_options', 'distance_condition', 'distance_km',
        'fee_type', 'fee_amount', 'fee_unit', 'min_packages', 'is_confirmed', 'admin_note', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'purchase_types' => 'array',
            'meal_options' => 'array',
            'distance_km' => 'float',
            'fee_amount' => 'integer',
            'min_packages' => 'integer',
            'is_confirmed' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function packages(): BelongsToMany
    {
        return $this->belongsToMany(Package::class)->orderBy('packages.sort_order')->orderBy('packages.name');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /** A rule without selected packages is a general rule; otherwise it only concerns the selected packages. */
    public function appliesTo(Package $package): bool
    {
        return $this->packages->isEmpty() || $this->packages->contains('id', $package->id);
    }

    public function feeLabel(): string
    {
        return match ($this->fee_type) {
            'fixed' => $this->fee_amount !== null
                ? Text::rupiah($this->fee_amount).(filled($this->fee_unit) ? ' / '.ltrim($this->fee_unit, '/ ') : '')
                : 'Biaya tambahan',
            'distance' => 'Ongkir sesuai jarak',
            default => 'Gratis ongkir',
        };
    }

    public function distanceLabel(): ?string
    {
        if (! $this->distance_condition || $this->distance_km === null) {
            return null;
        }

        $km = rtrim(rtrim(number_format($this->distance_km, 1, ',', '.'), '0'), ',');

        return (self::DISTANCE_CONDITIONS[$this->distance_condition] ?? '').' '.$km.' km';
    }

    /**
     * Short condition chips for the public site, built only from fields the admin filled in.
     *
     * @return list<string>
     */
    public function conditions(): array
    {
        return array_values(array_filter([
            $this->packages->isNotEmpty() ? $this->packages->pluck('name')->implode(' & ') : null,
            $this->purchase_types ? implode(' / ', $this->purchase_types) : null,
            $this->meal_options ? implode(' / ', $this->meal_options) : null,
            $this->distanceLabel(),
            $this->min_packages ? 'Min. '.$this->min_packages.' paket' : null,
        ]));
    }
}
