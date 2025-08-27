<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                Rule::requiredIf(!$this->has('otp_code')),
                'string',
                'max:20',
                'regex:/^[\p{Arabic}\p{L}\s_\-\p{N}]+$/u',
            ],
            'phone_number' => [
                'required',
                'string',
                'regex:/^7[0137]\d{7}$/',
                'max:9',
                Rule::unique('users', 'phone_number')->where(fn($q) => $q->whereNull('deleted_at')),
            ],
            'password' => [
                Rule::requiredIf(!$this->has('otp_code')),
                'string',
                Rule::when(!$this->has('otp_code'), ['confirmed']),
                'min:4',
                'regex:/^(?=.*[\p{L}])(?=.*\d).{4,}$/u',
            ],
            'otp_code' => [
                Rule::when(!$this->has('name'), ['required', 'string', 'digits:6']),
                Rule::when($this->has('name'), ['nullable', 'sometimes', 'string', 'digits:6']),
            ],
            'email' => [
                'nullable',
                'string',
                'email',
                'max:100',
                Rule::unique('users', 'email')->where(fn($q) => $q->whereNull('deleted_at')),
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
            'name.required' => 'الاسم مطلوب لإتمام التسجيل',
            'name.string' => 'يجب إدخال اسم صحيح',
            'name.max' => 'الاسم يجب ألا يتجاوز 20 حرفاً',
            'name.regex' => 'يسمح بالأحرف العربية/الإنجليزية والأرقام والشرطات فقط',

            'phone_number.required' => 'رقم الهاتف مطلوب',
            'phone_number.string' => 'يجب إدخال رقم هاتف صحيح',
            'phone_number.regex' => 'يجب أن يبدأ الرقم بـ 70/71/73/77 ويتكون من 9 أرقام',
            'phone_number.max' => 'رقم الهاتف يجب أن يكون 9 أرقام فقط',
            'phone_number.unique' => 'هذا الرقم مسجل مسبقاً',

            'password.required' => 'كلمة المرور مطلوبة للتسجيل',
            'password.string' => 'كلمة المرور يجب أن تكون نصاً',
            'password.confirmed' => 'كلمة المرور وتأكيدها غير متطابقين',
            'password.min' => 'كلمة المرور يجب أن تحتوي على الأقل على 4 أحرف',
            'password.regex' => 'كلمة المرور يجب أن تحتوي على حروف وأرقام',

            'otp_code.required' => 'رمز التحقق مطلوب لإتمام العملية.',
            'otp_code.string' => 'يجب أن يكون رمز التحقق نصاً.',
            'otp_code.digits' => 'رمز التحقق يجب أن يتكون من 6 أرقام.',

            'email.email' => 'يجب أن يكون البريد الإلكتروني بتنسيق صالح.',
            'email.string' => 'يجب أن يكون البريد الإلكتروني نصاً.',
            'email.max' => 'يجب ألا يتجاوز طول البريد الإلكتروني 100 حرف.',
            'email.unique' => 'البريد الإلكتروني مسجل مسبقاً.',

            'type.in' => 'نوع المعرف غير صالح. يجب أن يكون "phone" أو "email".',
            'channel.in' => 'قناة الإرسال غير صالحة. يجب أن تكون "sms" أو "email".',
        ];
    }
}
