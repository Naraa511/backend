<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProfessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'profession_name' => ['required', 'string', 'max:250'],
            'description' => ['nullable', 'string'],
            'department_id' => ['required', 'exists:departments,id'],
        ];
    }
}
