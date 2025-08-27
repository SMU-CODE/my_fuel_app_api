<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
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
                'regex:/^7[0137]\d{7}$/',
                'max:9'
            ],
            'password' => [
                'required',
                'string',
                'min:4',
                'regex:/^(?=.*[\p{L}])(?=.*\d).{4,}$/u'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'phone_number.required' => 'يرجى إدخال رقم الهاتف',
            'phone_number.string' => 'يجب أن يكون رقم الهاتف نصياً',
            'phone_number.regex' => 'يجب أن يبدأ رقم الهاتف بـ 70/71/73/77 ويتكون من 9 أرقام',
            'phone_number.max' => 'رقم الهاتف يجب أن يكون 9 أرقام فقط',

            'password.required' => 'يرجى إدخال كلمة المرور',
            'password.string' => 'يجب أن تكون كلمة المرور نصية',
            'password.min' => 'كلمة المرور يجب أن تحتوي على الأقل على 4 أحرف',
            'password.regex' => 'يجب أن تحتوي كلمة المرور على حروف وأرقام'
        ];
    }
}
