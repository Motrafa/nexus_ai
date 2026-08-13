<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InterviewAnswerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'session_id' => 'required|exists:interview_sessions,id',
            'question' => 'required|string',
            'answer' => 'nullable|string',
            'feedback' => 'nullable|string',
            'score' => 'nullable|integer|min:0|max:10',
        ];
    }

    public function messages(): array
    {
        return [
            'session_id.required' => 'معرف الجلسة مطلوب',
            'session_id.exists' => 'الجلسة غير موجودة',
            'question.required' => 'السؤال مطلوب',
            'score.min' => 'النتيجة يجب أن تكون 0 على الأقل',
            'score.max' => 'النتيجة يجب أن تكون 10 كحد أقصى',
        ];
    }
}