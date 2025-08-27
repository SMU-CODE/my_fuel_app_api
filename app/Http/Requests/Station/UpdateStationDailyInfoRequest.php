<?php

namespace App\Http\Requests\Station;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStationDailyInfoRequest extends FormRequest
{
  
    public function authorize(): bool
    {
        return auth()->check();
    }

  
    public function rules(): array
    {
        // الحصول على معرف السجل اليومي من المسار (URL)
        $dailyInfoId = $this->route('station_daily_info');
        return [
            'fuel_type_id' => ['required', 'integer', 'exists:fuel_types,id'],
            'max_bookings' => ['required', 'integer', 'min:0'],
            'shipped_amount' => ['required', 'numeric', 'min:0'],
            'received_amount' => ['required', 'numeric', 'min:0'],
            'info_date' => [
                'required',
                'date_format:Y-m-d',

            ],
            'station_id' => ['required', 'integer', 'exists:stations,id'],
            'status' => ['required', 'in:1,0'],
            'expected_shipment' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'fuel_type_id.required' => 'نوع الوقود مطلوب.',
            'fuel_type_id.integer' => 'معرف نوع الوقود يجب أن يكون رقماً صحيحاً.',
            'fuel_type_id.exists' => 'معرف نوع الوقود غير صالح.',
            'max_bookings.required' => 'الحد الأقصى للحجوزات مطلوب.',
            'max_bookings.integer' => 'الحد الأقصى للحجوزات يجب أن يكون رقماً صحيحاً.',
            'max_bookings.min' => 'الحد الأقصى للحجوزات لا يمكن أن يكون سالباً.',
            'shipped_amount.required' => 'الكمية المشحونة مطلوبة.',
            'shipped_amount.numeric' => 'الكمية المشحونة يجب أن تكون رقماً.',
            'shipped_amount.min' => 'الكمية المشحونة لا يمكن أن تكون سالبة.',
            'received_amount.required' => 'الكمية المستلمة مطلوبة.',
            'received_amount.numeric' => 'الكمية المستلمة يجب أن تكون رقماً.',
            'received_amount.min' => 'الكمية المستلمة لا يمكن أن تكون سالبة.',
            'info_date.required' => 'تاريخ المعلومات مطلوب.',
            'info_date.date_format' => 'صيغة تاريخ المعلومات غير صحيحة (yyyy-MM-dd).',
            'station_id.required' => 'معرف المحطة مطلوب.',
            'station_id.integer' => 'معرف المحطة يجب أن يكون رقماً صحيحاً.',
            'station_id.exists' => 'معرف المحطة غير صالح.',
            'status.required' => 'حالة السجل اليومي مطلوبة.',
            'status.in' => 'حالة السجل اليومي يجب أن تكون 1 (نشط) أو 0 (غير نشط).',
            'expected_shipment.numeric' => 'الشحنة المتوقعة يجب أن تكون رقماً.',
            'expected_shipment.min' => 'الشحنة المتوقعة لا يمكن أن تكون سالبة.',
            'notes.string' => 'الملاحظات يجب أن تكون نصاً.',
            'notes.max' => 'الملاحظات لا يمكن أن تتجاوز 1000 حرف.',
        ];
    }
}
