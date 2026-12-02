<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    use HasImage;

    protected $fillable = ['title', 'badge', 'description', 'image', 'starts_at', 'ends_at', 'cta_label', 'cta_url', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return ['starts_at' => 'date', 'ends_at' => 'date', 'is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    /** Active promos whose period (if set) includes today. */
    public function scopeRunning(Builder $query): Builder
    {
        $today = now()->toDateString();

        return $query->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhereDate('starts_at', '<=', $today))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhereDate('ends_at', '>=', $today));
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->latest('id');
    }

    /** Human status for the admin list: Aktif, Terjadwal, Berakhir or Nonaktif. */
    public function status(): string
    {
        return match (true) {
            ! $this->is_active => 'Nonaktif',
            $this->starts_at?->isFuture() ?? false => 'Terjadwal',
            $this->ends_at !== null && $this->ends_at->endOfDay()->isPast() => 'Berakhir',
            default => 'Aktif',
        };
    }

    public function periodLabel(): ?string
    {
        $format = fn ($date) => $date->translatedFormat('j M Y');

        return match (true) {
            $this->starts_at && $this->ends_at => $format($this->starts_at).' – '.$format($this->ends_at),
            (bool) $this->ends_at => 'Berlaku s.d. '.$format($this->ends_at),
            (bool) $this->starts_at => 'Mulai '.$format($this->starts_at),
            default => null,
        };
    }
}
