<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Reads site content: database values override the defaults in config/site.php.
 */
class SettingService
{
    private const CACHE_KEY = 'site_settings';

    /** @var array<string, string|null>|null */
    private ?array $values = null;

    public function get(string $key, mixed $fallback = null): mixed
    {
        $values = $this->all();

        return filled($values[$key] ?? null) ? $values[$key] : $fallback;
    }

    /** @return array<string, string|null> */
    public function all(): array
    {
        return $this->values ??= array_merge($this->defaults(), $this->stored());
    }

    /** @return array<string, array{label: string, type: string, default: mixed, help: ?string, group: string}> */
    public function fields(): array
    {
        $fields = [];
        foreach (config('site.groups') as $group => $definition) {
            foreach ($definition['fields'] as $key => $field) {
                $fields[$key] = [
                    'label' => $field[0],
                    'type' => $field[1],
                    'default' => $field[2] ?? null,
                    'help' => $field[3] ?? null,
                    'group' => $group,
                ];
            }
        }

        return $fields;
    }

    /** @param array<string, string|null> $values */
    public function save(array $values): void
    {
        foreach ($values as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        $this->flush();
    }

    /** Address as shown to visitors, e.g. "Komplek Tasbih 2, Medan, Indonesia 20133". Null when no street address is set. */
    public function fullAddress(): ?string
    {
        $street = trim((string) $this->get('address'));
        if ($street === '') {
            return null;
        }

        return collect([$street, $this->get('city'), trim('Indonesia '.$this->get('postal_code'))])
            ->map(fn ($part) => trim((string) $part))->filter()->unique()->implode(', ');
    }

    /** "lat,lng" from the admin's map pin, or null when not set / not valid. */
    public function mapCoordinates(): ?string
    {
        $value = preg_replace('/\s+/', '', (string) $this->get('maps_coordinates'));

        return preg_match('/^-?\d{1,2}(\.\d+)?,-?\d{1,3}(\.\d+)?$/', $value) ? $value : null;
    }

    /** Embeddable map (no API key): the admin's pin when set, otherwise a search for the address. */
    public function mapEmbedUrl(): ?string
    {
        $query = $this->mapCoordinates() ?? $this->fullAddress();

        return $query ? 'https://maps.google.com/maps?q='.rawurlencode($query).'&z=16&output=embed' : null;
    }

    /** Link for "Lihat Lokasi": the admin's Google Maps link, otherwise a search for the address. */
    public function mapsLink(): ?string
    {
        if (filled($this->get('maps_url'))) {
            return (string) $this->get('maps_url');
        }
        $query = $this->mapCoordinates() ?? $this->fullAddress();

        return $query ? 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($query) : null;
    }

    /** Google Maps directions to the business (opens the route planner from the visitor's location). */
    public function directionsLink(): ?string
    {
        $destination = $this->mapCoordinates() ?? $this->fullAddress();

        return $destination ? 'https://www.google.com/maps/dir/?api=1&destination='.rawurlencode($destination) : null;
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        $this->values = null;
    }

    /** @return array<string, string|null> */
    private function defaults(): array
    {
        return array_map(fn (array $field) => $field['default'], $this->fields());
    }

    /** @return array<string, string|null> */
    private function stored(): array
    {
        try {
            return Cache::rememberForever(self::CACHE_KEY, fn () => Schema::hasTable('settings')
                ? Setting::query()->pluck('value', 'key')->all()
                : []);
        } catch (Throwable) {
            return [];
        }
    }
}
