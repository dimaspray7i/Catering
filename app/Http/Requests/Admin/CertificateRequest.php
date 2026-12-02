<?php

namespace App\Http\Requests\Admin;

class CertificateRequest extends AdminRequest
{
    protected array $booleans = ['is_published'];

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'issuer' => ['nullable', 'string', 'max:150'],
            'year' => ['nullable', 'integer', 'min:1950', 'max:'.(now()->year + 1)],
            'issued_at' => ['nullable', 'date', 'before_or_equal:today'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => $this->imageRules(required: $this->isMethod('post')),
            'is_published' => ['boolean'],
            'sort_order' => ['integer', 'min:0', 'max:9999'],
        ];
    }
}
