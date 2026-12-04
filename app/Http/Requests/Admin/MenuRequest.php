<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class MenuRequest extends AdminRequest
{
    protected array $booleans = ['is_available', 'is_featured', 'is_published'];

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'alpha_dash', 'max:170', Rule::unique('menus', 'slug')->ignore($this->route('menu'))],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'ingredients' => ['nullable', 'string', 'max:3000'],
            'price' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'image' => $this->imageRules(),
            // A photo already in the gallery, reused without uploading it again.
            'library_image' => ['nullable', 'string', 'max:255', Rule::exists('galleries', 'image')],
            'calories' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'protein' => ['nullable', 'numeric', 'min:0', 'max:9999'],
            'carbs' => ['nullable', 'numeric', 'min:0', 'max:9999'],
            'fat' => ['nullable', 'numeric', 'min:0', 'max:9999'],
            'nutrition_notes' => ['nullable', 'string', 'max:2000'],
            'admin_note' => ['nullable', 'string', 'max:2000'],
            'is_available' => ['boolean'],
            'is_featured' => ['boolean'],
            'is_published' => ['boolean'],
            'sort_order' => ['integer', 'min:0', 'max:9999'],
        ];
    }

    public function attributes(): array
    {
        return parent::attributes() + ['library_image' => 'foto dari galeri'];
    }
}
