<?php

namespace App\Http\Requests\Admin;

class TestimonialRequest extends AdminRequest
{
    protected array $booleans = ['is_published'];

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'info' => ['nullable', 'string', 'max:150'],
            'content' => ['required', 'string', 'max:2000'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'photo' => $this->imageRules(),
            'is_published' => ['boolean'],
            'sort_order' => ['integer', 'min:0', 'max:9999'],
        ];
    }
}
