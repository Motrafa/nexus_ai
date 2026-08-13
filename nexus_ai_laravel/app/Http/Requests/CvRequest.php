<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CvRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'language' => 'nullable|in:ar,en',
            'metadata' => 'nullable|array',
        ];
    }

    public function messages(): array
    {
        return [
            'language.in' => 'اللغة يجب أن تكون عربية أو إنجليزية',
        ];
    }
}