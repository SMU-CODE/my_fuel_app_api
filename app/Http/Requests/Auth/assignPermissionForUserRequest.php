<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class assignPermissionForUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        // Add authorization logic here, e.g., only 'admin' or the user themselves
        // can manage user permissions (with careful consideration).
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, */
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'permission' => [
                'required',
                'string',
                'max:50',
                Rule::unique('user_permissions')->where(function ($query) {
                    return $query->where('user_id', $this->user_id);
                }),
            ],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'user_id.required' => 'معرف المستخدم مطلوب.',
            'user_id.integer' => 'معرف المستخدم يجب أن يكون رقمًا صحيحًا.',
            'user_id.exists' => 'المستخدم المحدد غير موجود.',
            'permission.required' => 'اسم الإذن مطلوب.',
            'permission.string' => 'اسم الإذن يجب أن يكون نصًا.',
            'permission.max' => 'اسم الإذن يجب ألا يتجاوز 50 حرفًا.',
            'permission.unique' => 'هذا الإذن موجود بالفعل لهذا المستخدم.',
        ];
    }
}

