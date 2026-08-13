<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CertificateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'issuer' => 'required|string|max:255',
            'issue_date' => 'required|date',
            'expiry_date' => 'nullable|date|after_or_equal:issue_date',
            'credential_url' => 'nullable|url|max:255',
            'image' => 'nullable|image|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم الشهادة مطلوب',
            'issuer.required' => 'الجهة المصدرة مطلوبة',
            'issue_date.required' => 'تاريخ الإصدار مطلوب',
            'expiry_date.after_or_equal' => 'تاريخ الانتهاء يجب أن يكون بعد تاريخ الإصدار',
            'credential_url.url' => 'الرابط يجب أن يكون رابطاً صحيحاً',
            'image.image' => 'يجب أن يكون الملف صورة',
            'image.max' => 'حجم الصورة يجب أن لا يتجاوز 2 ميجابايت',
        ];
    }
}