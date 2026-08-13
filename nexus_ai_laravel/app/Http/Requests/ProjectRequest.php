<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'technologies' => 'nullable|array',
            'technologies.*' => 'string',
            'link' => 'nullable|url|max:255',
            'image' => 'nullable|image|max:2048',
            'started_at' => 'nullable|date',
            'ended_at' => 'nullable|date|after_or_equal:started_at',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'عنوان المشروع مطلوب',
            'description.required' => 'وصف المشروع مطلوب',
            'link.url' => 'الرابط يجب أن يكون رابطاً صحيحاً',
            'image.image' => 'يجب أن يكون الملف صورة',
            'image.max' => 'حجم الصورة يجب أن لا يتجاوز 2 ميجابايت',
            'ended_at.after_or_equal' => 'تاريخ النهاية يجب أن يكون بعد تاريخ البداية',
        ];
    }
}