<?php

namespace App\Http\Requests\Booking;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Booking;

class CancelBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        $bookingId = $this->route('booking_id') ?? $this->input('booking_id');
        $booking = Booking::find($bookingId);

        if (!$booking) {
            return false;
        }

        $user = $this->user();

        return $booking->user_id === $user->id || $user->hasRole('admin');
    }

    public function rules(): array
    {
        return [
            'booking_id' => [
                'required',
                'integer',
                Rule::exists('bookings', 'id')->where(function ($query) {
                    $user = $this->user();
                    if ($user->hasRole('admin')) {
                        return;
                    }
                    $query->where('user_id', $user->id);
                }),
            ],
            'cancellation_reason' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'booking_id.required' => 'معرف الحجز مطلوب.',
            'booking_id.integer' => 'معرف الحجز يجب أن يكون رقمًا صحيحًا.',
            'booking_id.exists' => 'الحجز المحدد غير موجود أو لا يمكنك إلغاؤه.',
            'cancellation_reason.string' => 'سبب الإلغاء يجب أن يكون نصًا.',
            'cancellation_reason.max' => 'يجب ألا يتجاوز سبب الإلغاء 500 حرف.',
        ];
    }
}
