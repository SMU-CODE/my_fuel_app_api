<?php

namespace App\Http\Requests\Booking;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class BookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // TODO: Implement authentication using laravel/sanctum
        // Example: Auth::check() && Auth::user()->tokenCan('create-booking')
        // For now, allow all requests for development
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'booked_at' => ['required', 'date', 'after_or_equal:now'],
            'type' => ['required', Rule::in(['Direct', 'ForFriend', 'Other'])],
            'status' => ['nullable', Rule::in(['Pending', 'Confirmed', 'Completed', 'Cancelled'])],
            'fuel_amount' => ['required', 'numeric', 'min:0.01'],
            'total_price' => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['nullable', Rule::in(['cash', 'credit_card', 'mobile_payment'])],
            'notes' => ['nullable', 'string', 'max:1000'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'station_id' => ['required', 'integer', 'exists:stations,id'],
            'vehicle_id' => ['required', 'integer', 'exists:vehicles,id'],
            'fuel_type_id' => ['required', 'integer', 'exists:fuel_types,id'],
            'station_daily_info_id' => ['required', 'integer', 'exists:station_daily_infos,id'],
            'cancellation_date' => ['nullable', 'date', 'after_or_equal:booked_at', 'required_if:status,Cancelled'],
            'completion_date' => ['nullable', 'date', 'after_or_equal:booked_at', 'required_if:status,Completed'],
            'period_id' => ['nullable', 'integer', 'exists:periods,id'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'booked_at.required' => 'تاريخ ووقت الحجز مطلوب.',
            'booked_at.date' => 'تاريخ ووقت الحجز يجب أن يكون تاريخًا صحيحًا.',
            'booked_at.after_or_equal' => 'تاريخ ووقت الحجز يجب أن يكون في الوقت الحالي أو بعده.',
            'type.required' => 'نوع الحجز مطلوب.',
            'type.in' => 'نوع الحجز غير صالح. الأنواع المسموح بها هي: Direct, ForFriend, Other.',
            'fuel_amount.required' => 'كمية الوقود مطلوبة.',
            'fuel_amount.numeric' => 'كمية الوقود يجب أن تكون رقمًا.',
            'fuel_amount.min' => 'كمية الوقود يجب أن تكون على الأقل 0.01.',
            'user_id.required' => 'معرف المستخدم مطلوب.',
            'user_id.exists' => 'المستخدم المحدد غير موجود.',
            'station_id.required' => 'معرف المحطة مطلوب.',
            'station_id.exists' => 'المحطة المحددة غير موجودة.',
            'vehicle_id.required' => 'معرف المركبة مطلوب.',
            'vehicle_id.exists' => 'المركبة المحددة غير موجودة.',
            'fuel_type_id.required' => 'نوع الوقود مطلوب.',
            'fuel_type_id.exists' => 'نوع الوقود المحدد غير موجود.',
            'station_daily_info_id.required' => 'معرف معلومات المحطة اليومية مطلوب.',
            'station_daily_info_id.exists' => 'معلومات المحطة اليومية المحددة غير موجودة.',
            'cancellation_date.required_if' => 'تاريخ الإلغاء مطلوب عند تحديث الحالة إلى "Cancelled".',
            'cancellation_date.after_or_equal' => 'تاريخ الإلغاء يجب أن يكون بعد أو مساوياً لتاريخ الحجز.',
            'completion_date.required_if' => 'تاريخ الإكمال مطلوب عند تحديث الحالة إلى "Completed".',
            'completion_date.after_or_equal' => 'تاريخ الإكمال يجب أن يكون بعد أو مساوياً لتاريخ الحجز.',
            'period_id.exists' => 'الفترة الزمنية المحددة غير موجودة.',
        ];
    }
}
