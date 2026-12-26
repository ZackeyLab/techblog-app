<?php

namespace App\Http\Requests\Article;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('tag_ids_present')) {
            $this->merge([
                'tag_ids' => $this->input('tag_ids', []),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:100'],
            'content' => ['sometimes', 'required', 'string'],
            'category_id' => ['sometimes', 'nullable', 'ulid', 'exists:categories,id'],
            'media_id' => ['sometimes', 'nullable', 'ulid', 'exists:media,id'],
            'tag_ids' => ['sometimes', 'array'],
            'tag_ids.*' => ['required', 'ulid', 'distinct', 'exists:tags,id'],
        ];
    }
}
