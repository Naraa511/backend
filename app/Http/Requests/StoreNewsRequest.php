<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:250'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'string', 'max:500'],
            'department_id' => ['required', 'exists:departments,id'],
            'profession_id' => ['nullable', 'exists:professions,id'],
            'news_type_id' => ['required', 'exists:news_types,id'],
            'created_by' => ['required', 'exists:users,id'],
            'status' => ['nullable', 'boolean'],
        ];
    }
}
