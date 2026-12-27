<?php

namespace App\Http\Requests\Category;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class IndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // フィルタ
            'search' => ['nullable', 'string', 'max:100'],
            'usage' => ['nullable',Rule::in([
                'is_used',
                'not_used',
            ])],

            // ソート
            'sort_by' => ['nullable',Rule::in([
                'name',
                'articles_count',
                'created_at',
                'updated_at',
            ]),],
            'sort_order' => ['nullable', Rule::in(['asc', 'desc'])],
        ];
    }
}
