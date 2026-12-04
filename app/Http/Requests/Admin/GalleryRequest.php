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
            // On create, one photo (image) or several at once (images[], max 20) can be uploaded.
            'image' => $this->isMethod('post') ? ['required_without:images', ...array_slice($this->imageRules(), 1)] : $this->imageRules(),
            'images' => ['nullable', 'array', 'max:20'],
            'images.*' => $this->imageRules(required: true),
            'is_featured' => ['boolean'],
            'is_published' => ['boolean'],
            'sort_order' => ['integer', 'min:0', 'max:9999'],
        ];
    }

    public function messages(): array
    {
        return parent::messages() + [
            'image.required_without' => 'Pilih minimal satu foto.',
            'images.max' => 'Maksimal 20 foto sekali unggah.',
            'images.*.max' => 'Ukuran setiap foto maksimal 5 MB.',
            'images.*.mimes' => 'Setiap foto harus berformat JPG, PNG, atau WebP.',
            'images.*.image' => 'Setiap file harus berupa gambar.',
        ];
    }
}
