<?php

namespace App\Http\Requests\Admin;

class FaqRequest extends AdminRequest
{
    protected array $booleans = ['is_published'];

    public function rules(): array
    {
        return [
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:5000'],
            'is_published' => ['boolean'],
            'sort_order' => ['integer', 'min:0', 'max:9999'],
        ];
    }

    public function attributes(): array
    {
        return parent::attributes() + ['question' => 'pertanyaan', 'answer' => 'jawaban'];
    }
}
