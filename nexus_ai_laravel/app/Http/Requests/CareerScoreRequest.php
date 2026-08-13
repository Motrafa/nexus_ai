<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CareerScoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'score' => 'required|integer|min:0|max:100',
            'strengths' => 'required|array',
            'strengths.*' => 'string',
            'weaknesses' => 'required|array',
            'weaknesses.*' => 'string',
            'recommendations' => 'required|array',
            'recommendations.*' => 'string',
        ];
    }

    public function messages(): array
    {
        return [
            'score.required' => 'النتيجة مطلوبة',
            'score.min' => 'النتيجة يجب أن تكون 0 على الأقل',
            'score.max' => 'النتيجة يجب أن تكون 100 كحد أقصى',
            'strengths.required' => 'نقاط القوة مطلوبة',
            'weaknesses.required' => 'نقاط الضعف مطلوبة',
            'recommendations.required' => 'التوصيات مطلوبة',
        ];
    }
}