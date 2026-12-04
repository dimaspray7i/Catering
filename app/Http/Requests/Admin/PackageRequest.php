<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class PackageRequest extends AdminRequest
{
    protected array $booleans = ['is_highlighted', 'is_published'];

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'alpha_dash', 'max:140', Rule::unique('packages', 'slug')->ignore($this->route('package'))],
            'tagline' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'price_unit' => ['nullable', 'string', 'max:50'],
            'image' => $this->imageRules(),
            'duration' => ['nullable', 'string', 'max:100'],
            'portion' => ['nullable', 'string', 'max:100'],
            'proteins' => ['nullable', 'array', 'max:30'],
            'proteins.*.name' => ['nullable', 'string', 'max:80', 'not_regex:/[|\r\n]/'],
            'proteins.*.note' => ['nullable', 'string', 'max:80', 'not_regex:/[|\r\n]/'],
            'vegetable_info' => ['nullable', 'string', 'max:200'],
            'vegetable_note' => ['nullable', 'string', 'max:200'],
            'carb_info' => ['nullable', 'string', 'max:200'],
            'fruit_info' => ['nullable', 'string', 'max:200'],
            'delivery_info' => ['nullable', 'string', 'max:2000'],
            'nutrition_info' => ['nullable', 'string', 'max:2000'],
            'items_text' => ['nullable', 'string', 'max:5000'],
            'advantages' => ['nullable', 'string', 'max:5000'],
            'additional_info' => ['nullable', 'string', 'max:5000'],
            'admin_note' => ['nullable', 'string', 'max:2000'],
            'menu_ids' => ['nullable', 'array'],
            'menu_ids.*' => ['integer', 'exists:menus,id'],
            'is_highlighted' => ['boolean'],
            'is_published' => ['boolean'],
            'sort_order' => ['integer', 'min:0', 'max:9999'],
        ];
    }

    public function attributes(): array
    {
        return parent::attributes() + ['proteins.*.name' => 'nama protein', 'proteins.*.note' => 'frekuensi protein', 'vegetable_note' => 'keterangan sayuran'];
    }
}
