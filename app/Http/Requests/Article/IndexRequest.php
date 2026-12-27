<?php

namespace App\Http\Requests\Article;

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
            'category' => ['nullable', 'ulid'],
            'tag' => ['nullable', 'ulid'],
            'user' => ['nullable', 'ulid'],
            'status' => ['nullable',Rule::in([
                'draft',
                'scheduled',
                'published',
                'private',
            ])],

            // ソート
            'sort_by' => ['nullable',Rule::in([
                'title',
                'views',
                'created_at',
                'updated_at',
                'published_at',
            ]),],
            'sort_order' => ['nullable', Rule::in(['asc', 'desc'])],
        ];
    }
}
