<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SkillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // سيتم التحقق من الصلاحيات في Policy
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'level' => 'required|in:beginner,intermediate,advanced,expert',
            'description' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم المهارة مطلوب',
            'level.required' => 'مستوى المهارة مطلوب',
            'level.in' => 'المستوى يجب أن يكون: مبتدئ، متوسط، متقدم، خبير',
        ];
    }
}