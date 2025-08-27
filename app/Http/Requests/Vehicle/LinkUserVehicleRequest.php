<?php

namespace App\Http\Requests\Vehicle;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Vehicle;

class LinkUserVehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'vehicle_qr_code' => [
                'required',
                'string',
                'max:50',
                Rule::exists('vehicles', 'qr_code')->where('is_active', true),
            ],
            'owner_phone' => [
                'required',
                'string',
                'max:9',
                function ($fail) {
                    $vehicle = Vehicle::where('qr_code', $this->vehicle_qr_code)
                        ->where('is_active', true)
                        ->first();

                    if (!$vehicle) {
                        $fail('المركبة غير نشطة.');
                    }
                },
            ],
            'otp_code' => [
                'nullable',
                'sometimes',
                'string',
                'digits:6',
            ],
            'type' => [
                'nullable',
                'string',
                Rule::in(['phone', 'email']),
            ],
            'channel' => [
                'nullable',
                'string',
                Rule::in(['sms', 'email']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'vehicle_qr_code.required' => 'رمز QR للمركبة مطلوب.',
            'vehicle_qr_code.string' => 'يجب أن يكون رمز QR نصًا.',
            'vehicle_qr_code.max' => 'يجب ألا يتجاوز رمز QR 50 حرفًا.',
            'vehicle_qr_code.exists' => 'رمز QR للمركبة غير موجود أو المركبة غير نشطة.',

            'owner_phone.required' => 'رقم هاتف مالك المركبة مطلوب.',
            'owner_phone.string' => 'يجب أن يكون رقم الهاتف نصًا.',
            'owner_phone.max' => 'يجب ألا يتجاوز رقم الهاتف 9 ارقام.',

            'otp_code.required' => 'رمز التحقق (OTP) مطلوب.',
            'otp_code.string' => 'يجب أن يكون رمز التحقق (OTP) نصًا.',
            'otp_code.digits' => 'يجب أن يتكون رمز التحقق (OTP) من 6 أرقام.',

            'type.in' => 'نوع المعرف غير صالح. يجب أن يكون "phone" أو "email".',
            'channel.in' => 'قناة الإرسال غير صالحة. يجب أن تكون "sms" أو "email".',
        ];
    }
}
