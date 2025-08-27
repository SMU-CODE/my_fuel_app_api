<?php

namespace App\Http\Requests\Report;

use Illuminate\Foundation\Http\FormRequest;

class StationDailyInfoReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        // TODO: Add authorization logic here
        return true;
    }

    public function rules(): array
    {
        return [
            'date' => [
                'nullable',
                'date_format:Y-m-d',
            ],
            'month' => [
                'nullable',
                'integer',
                'min:1',
                'max:12',
            ],
            'year' => [
                'nullable',
                'integer',
                'min:2000',
            ],
            'per_page' => 'nullable|integer|min:1',
            'sort_by' => 'nullable|string|in:id,fuel_type_id,max_bookings,shipped_amount,received_amount,info_date,station_id,status,updated_at,expected_shipment,station_name, fuel_type_name',
            'sort_order' => 'nullable|string|in:asc,desc',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $hasDate = $this->has('date') && $this->input('date') !== null;
            $hasMonth = $this->has('month') && $this->input('month') !== null;
            $hasYear = $this->has('year') && $this->input('year') !== null;

            if ($hasDate) {
                if ($hasMonth || $hasYear) {
                    $validator->errors()->add('date', 'لا يمكن تحديد التاريخ مع الشهر أو السنة.');
                    $validator->errors()->add('month', 'لا يمكن تحديد الشهر مع التاريخ.');
                    $validator->errors()->add('year', 'لا يمكن تحديد السنة مع التاريخ.');
                }
            } else if ($hasMonth) {
                if (!$hasYear) {
                    $validator->errors()->add('year', 'يجب تحديد السنة مع الشهر.');
                }
            } else if ($hasYear) {
            } else if (!$hasDate && !$hasMonth && !$hasYear) {
            } else {
                $validator->errors()->add('period', 'يجب تحديد فترة التقرير (يوم، شهر وسنة، أو سنة فقط).');
            }
        });
    }

    public function messages(): array
    {
        return [
            'date.date_format' => 'صيغة التاريخ يجب أن تكون YYYY-MM-DD.',
            'month.integer' => 'الشهر يجب أن يكون رقماً.',
            'month.min' => 'الشهر يجب أن يكون بين 1 و 12.',
            'month.max' => 'الشهر يجب أن يكون بين 1 و 12.',
            'year.integer' => 'السنة يجب أن تكون رقماً.',
            'year.min' => 'السنة يجب أن تكون 2000 أو أحدث.',
            'per_page.integer' => 'عدد العناصر في الصفحة يجب أن يكون رقماً.',
            'per_page.min' => 'عدد العناصر في الصفحة يجب أن يكون 1 على الأقل.',
            'sort_by.in' => 'قيمة الفرز غير صالحة.',
            'sort_order.in' => 'ترتيب الفرز غير صالح (يجب أن يكون asc أو desc).',
        ];
    }
}
