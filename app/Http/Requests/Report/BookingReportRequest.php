<?php

namespace App\Http\Requests\Report;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookingReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && ($this->user()->hasRole('admin') || $this->user()->hasPermission('view_reports'));
    }

    public function rules(): array
    {
        return [
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'station_ids' => ['nullable', 'array'],
            'station_ids.*' => ['integer', Rule::exists('stations', 'id')],
            'fuel_type_ids' => ['nullable', 'array'],
            'fuel_type_ids.*' => ['integer', Rule::exists('fuel_types', 'id')],
            'status' => ['nullable', 'array'],
            'status.*' => ['string', Rule::in(['Pending', 'Confirmed', 'Completed', 'Cancelled'])],
            'user_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'group_by' => ['nullable', 'string', Rule::in(['station', 'fuel_type', 'status', 'user', 'date'])],
            'format' => ['nullable', 'string', Rule::in(['json', 'html'])], 
        ];
    }

    public function messages(): array
    {
        return [
            'start_date.date_format' => 'تاريخ البدء يجب أن يكون بتنسيق YYYY-MM-DD.',
            'end_date.date_format' => 'تاريخ الانتهاء يجب أن يكون بتنسيق YYYY-MM-DD.',
            'end_date.after_or_equal' => 'تاريخ الانتهاء يجب أن يكون بعد أو مساوياً لتاريخ البدء.',
            'station_ids.array' => 'معرفات المحطات يجب أن تكون مصفوفة.',
            'station_ids.*.integer' => 'معرف المحطة يجب أن يكون رقمًا صحيحًا.',
            'station_ids.*.exists' => 'أحد معرفات المحطات غير موجود.',
            'fuel_type_ids.array' => 'معرفات أنواع الوقود يجب أن تكون مصفوفة.',
            'fuel_type_ids.*.integer' => 'معرف نوع الوقود يجب أن يكون رقمًا صحيحًا.',
            'fuel_type_ids.*.exists' => 'أحد معرفات أنواع الوقود غير موجود.',
            'status.array' => 'الحالات يجب أن تكون مصفوفة.',
            'status.*.string' => 'الحالة يجب أن تكون نصًا.',
            'status.*.in' => 'الحالة المحددة غير صالحة.',
            'user_id.integer' => 'معرف المستخدم يجب أن يكون رقمًا صحيحًا.',
            'user_id.exists' => 'معرف المستخدم غير موجود.',
            'group_by.string' => 'التجميع حسب يجب أن يكون نصًا.',
            'group_by.in' => 'قيمة التجميع حسب غير صالحة. القيم المسموحة: station, fuel_type, status, user, date.',
            'format.in' => 'صيغة التقرير غير صالحة. القيم المسموحة: json, html.',    ];
    }
}
