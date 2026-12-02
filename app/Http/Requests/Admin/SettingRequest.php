<?php

namespace App\Http\Requests\Admin;

use App\Services\SettingService;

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

    public function rules(): array
    {
        $rules = [];
        foreach ($this->groupFields() as $key => $field) {
            $rules[$key] = match ($field['type']) {
                'image' => $this->imageRules(),
                'url' => ['nullable', 'url:http,https', 'max:500'],
                'email' => ['nullable', 'email', 'max:150'],
                'tel' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
                'color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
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
