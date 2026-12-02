<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

abstract class AdminRequest extends FormRequest
{
    /** Checkbox fields that must be cast to booleans (unchecked = false). */
    protected array $booleans = [];

    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(collect($this->booleans)->mapWithKeys(fn ($field) => [$field => $this->boolean($field)])->all());

        if ($this->has('sort_order') && blank($this->input('sort_order'))) {
            $this->merge(['sort_order' => 0]);
        }
    }

    /** @return list<string> */
    protected function imageRules(bool $required = false): array
    {
        return [
            $required ? 'required' : 'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:5120',
            'dimensions:max_width=6000,max_height=6000',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama', 'slug' => 'slug URL', 'description' => 'deskripsi', 'price' => 'harga',
            'image' => 'foto', 'photo' => 'foto', 'title' => 'judul', 'category_id' => 'kategori',
            'sort_order' => 'urutan', 'content' => 'isi', 'year' => 'tahun', 'issuer' => 'penerbit',
        ];
    }

    public function messages(): array
    {
        return [
            'image.dimensions' => 'Resolusi foto maksimal 6000 x 6000 piksel.',
            'image.max' => 'Ukuran foto maksimal 5 MB.',
            'photo.max' => 'Ukuran foto maksimal 5 MB.',
        ];
    }
}
