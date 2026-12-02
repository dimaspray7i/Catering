<?php

namespace App\Http\Requests\Admin;

class GalleryRequest extends AdminRequest
{
    protected array $booleans = ['is_featured', 'is_published'];

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'category' => ['nullable', 'string', 'max:100'],
            'image' => $this->imageRules(required: $this->isMethod('post')),
            'is_featured' => ['boolean'],
            'is_published' => ['boolean'],
            'sort_order' => ['integer', 'min:0', 'max:9999'],
        ];
    }
}
