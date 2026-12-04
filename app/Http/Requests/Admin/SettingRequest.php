<?php

namespace App\Http\Requests\Admin;

use App\Services\SettingService;
use App\Support\WhatsApp;
use Closure;
use Illuminate\Validation\Rule;

class SettingRequest extends AdminRequest
{
    /** @return array<string, array{label: string, type: string}> Fields of the group being edited. */
    public function groupFields(): array
    {
        $group = $this->route('group');

        return array_filter(app(SettingService::class)->fields(), fn ($field) => $field['group'] === $group);
    }

    protected function prepareForValidation(): void
    {
        foreach ($this->groupFields() as $key => $field) {
            if ($field['type'] === 'boolean') {
                $this->merge([$key => $this->boolean($key)]);
            }
        }
    }

    /** Image settings that may reuse a gallery photo (not the logo or favicon). */
    public static function allowsLibrary(string $key): bool
    {
        return ! in_array($key, ['logo', 'favicon'], true);
    }

    public function rules(): array
    {
        $rules = [];
        foreach ($this->groupFields() as $key => $field) {
            if ($field['type'] === 'image' && self::allowsLibrary($key)) {
                $rules[$key.'_library'] = ['nullable', 'string', 'max:255', Rule::exists('galleries', 'image')];
            }
            $rules[$key] = match ($field['type']) {
                'image' => $this->imageRules(),
                'url' => ['nullable', 'url:http,https', 'max:500'],
                'email' => ['nullable', 'email', 'max:150'],
                'tel' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
                'whatsapp' => ['nullable', 'string', 'max:25', 'regex:/^[0-9+\-\s()]+$/', function (string $attribute, mixed $value, Closure $fail) {
                    if (WhatsApp::normalize((string) $value) === null) {
                        $fail('Nomor :attribute tidak valid. Gunakan format 08xx atau 628xx (10-15 digit).');
                    }
                }],
                'color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
                'coordinates' => ['nullable', 'regex:/^\s*-?\d{1,2}(\.\d+)?\s*,\s*-?\d{1,3}(\.\d+)?\s*$/'],
                'boolean' => ['boolean'],
                'text' => ['nullable', 'string', 'max:255'],
                default => ['nullable', 'string', 'max:10000'],
            };
        }

        return $rules;
    }

    public function attributes(): array
    {
        return array_map(fn ($field) => $field['label'], $this->groupFields());
    }

    public function messages(): array
    {
        return [
            '*.regex' => 'Format :attribute tidak valid.',
            '*.max' => ':attribute terlalu panjang atau terlalu besar.',
        ];
    }
}
