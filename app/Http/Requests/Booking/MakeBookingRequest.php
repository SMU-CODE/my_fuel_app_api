<?php

namespace App\Http\Requests\Booking;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MakeBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'vehicle_id' => ['required', 'integer', 'exists:vehicles,id'],
            'station_daily_info_id' => [
                'required',
                'integer',
                'exists:station_daily_infos,id',
            ],
            'period_id' => ['required', 'integer', 'exists:periods,id'],
            'fuel_type_id' => ['nullable', 'sometimes', 'integer', 'exists:fuel_types,id'],
            'fuel_amount' => ['nullable', 'numeric', 'min:1', 'max:1000'],
            'type' => ['nullable', 'sometimes', 'string', Rule::in(['Direct', 'ForFriend', 'Other'])],
            'payment_method' => ['nullable', 'sometimes', 'string', Rule::in(['cash', 'credit_card', 'mobile_payment'])],
            'notes' => ['nullable', 'sometimes', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'vehicle_id.required' => 'معرف المركبة مطلوب',
            'vehicle_id.integer' => 'معرف المركبة يجب أن يكون رقماً صحيحاً',
            'vehicle_id.exists' => 'المركبة غير مسجلة في النظام',
            'station_daily_info_id.required' => 'معرف سجل المحطة اليومي مطلوب',
            'station_daily_info_id.integer' => 'معرف سجل المحطة يجب أن يكون رقماً صحيحاً',
            'station_daily_info_id.exists' => 'سجل المحطة اليومي غير موجود في النظام', // Added message for new exists rule
            'fuel_type_id.integer' => 'نوع الوقود يجب أن يكون رقماً صحيحاً',
            'fuel_type_id.exists' => 'نوع الوقود غير مسجل في النظام',
            'period_id.required' => 'الفترة الزمنية مطلوبة',
            'period_id.integer' => 'الفترة الزمنية يجب أن تكون رقماً صحيحاً',
            'period_id.exists' => 'الفترة الزمنية غير مسجلة',
            'fuel_amount.numeric' => 'يجب أن تكون كمية الوقود رقماً',
            'fuel_amount.min' => 'الحد الأدنى لكمية الوقود هو 1 لتر',
            'fuel_amount.max' => 'الحد الأقصى لكمية الوقود هو 1000 لتر',
            'type.string' => 'نوع الحجز يجب أن يكون نصاً',
            'type.in' => 'نوع الحجز غير صالح (المسموح: Direct, ForFriend, Other)',
            'payment_method.string' => 'طريقة الدفع يجب أن تكون نصاً',
            'payment_method.in' => 'طريقة الدفع غير صالحة (المسموح: cash, credit_card, mobile_payment)',
            'notes.string' => 'الملاحظات يجب أن تكون نصاً',
            'notes.max' => 'الحد الأقصى للملاحظات هو 500 حرف',
        ];
    }
}
