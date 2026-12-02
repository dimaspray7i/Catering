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
