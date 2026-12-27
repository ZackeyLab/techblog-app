<?php

namespace App\Http\Requests\Tag;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50',
                Rule::unique('tags', 'name')->ignore($this->route('tag')),
            ],
        ];
    }
}
