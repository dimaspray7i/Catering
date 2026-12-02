<?php

namespace App\Http\Requests\Admin;

class PromotionRequest extends AdminRequest
{
    protected array $booleans = ['is_active'];

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'badge' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => $this->imageRules(),
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'cta_label' => ['nullable', 'string', 'max:60'],
            'cta_url' => ['nullable', 'url:http,https', 'max:500'],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0', 'max:9999'],
        ];
    }

    public function attributes(): array
    {
        return parent::attributes() + [
            'badge' => 'label promo', 'starts_at' => 'tanggal mulai', 'ends_at' => 'tanggal berakhir',
            'cta_label' => 'teks tombol', 'cta_url' => 'link tombol',
        ];
    }
}
