<?php

namespace App\Http\Requests\Report;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'station_id' => ['required', 'integer', 'exists:stations,id'],
            'date' => ['required', 'date_format:Y-m-d'],
            'period_type' => ['required', Rule::in(['daily', 'monthly', 'yearly'])],
        ];
    }

    public function messages(): array
    {
        return [
            'station_id.required' => 'معرف المحطة مطلوب.',
            'station_id.integer' => 'معرف المحطة يجب أن يكون رقماً صحيحاً.',
            'station_id.exists' => 'المحطة المحددة غير موجودة.',
            'date.required' => 'التاريخ مطلوب.',
            'date.date_format' => 'صيغة التاريخ غير صحيحة. يجب أن تكون YYYY-MM-DD.',
            'period_type.required' => 'نوع الفترة مطلوب (يومي، شهري، سنوي).',
            'period_type.in' => 'نوع الفترة يجب أن يكون "daily", "monthly", أو "yearly".',
        ];
    }
}
