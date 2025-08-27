<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ResetPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'phone_number' => [
                'required',
                'string',
                'max:20',
            ],
            'otp_code' => [
                'nullable',
                'string',
                'digits:6',
            ],
            'password' => [
                Rule::requiredIf(!$this->has('otp_code')),
                'string',
                'min:4',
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
            'phone_number.required' => 'رقم الهاتف مطلوب.',
            'phone_number.string' => 'رقم الهاتف يجب أن يكون نصاً.',
            'phone_number.max' => 'رقم الهاتف لا يجب أن يتجاوز 9 ارقام.',

            'otp_code.string' => 'رمز التحقق يجب أن يكون نصاً.',
            'otp_code.digits' => 'رمز التحقق يجب أن يتكون من 6 أرقام.',

            'password.required' => 'كلمة المرور الجديدة مطلوبة.',
            'password.min' => 'كلمة المرور قصيرة جداً.',

            'type.in' => 'نوع المعرف غير صالح.',
            'channel.in' => 'قناة الإرسال غير صالحة.',
        ];
    }
}
