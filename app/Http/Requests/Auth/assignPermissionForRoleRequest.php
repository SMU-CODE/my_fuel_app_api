<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class assignPermissionForRoleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        // Add authorization logic here, e.g., only 'admin' can manage role permissions.
        return true;
    }

   
    public function rules(): array
    {
        return [
            'role_id' => ['required', 'integer', 'exists:roles,id'],
            'permission' => [
                'required',
                'string',
                'max:50',
                // Ensure the combination of role_id and permission is unique
                Rule::unique('role_permissions')->where(function ($query) {
                    return $query->where('role_id', $this->role_id);
                }),
            ],
            'description' => ['nullable', 'string'],
            'priority_level' => ['nullable', 'integer', 'min:1'],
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
            'role_id.required' => 'معرف الدور مطلوب.',
            'role_id.integer' => 'معرف الدور يجب أن يكون رقمًا صحيحًا.',
            'role_id.exists' => 'الدور المحدد غير موجود.',
            'permission.required' => 'اسم الإذن مطلوب.',
            'permission.string' => 'اسم الإذن يجب أن يكون نصًا.',
            'permission.max' => 'اسم الإذن يجب ألا يتجاوز 50 حرفًا.',
            'permission.unique' => 'هذا الإذن موجود بالفعل لهذا الدور.',
            'description.string' => 'الوصف يجب أن يكون نصًا.',
            'priority_level.integer' => 'مستوى الأولوية يجب أن يكون رقمًا صحيحًا.',
            'priority_level.min' => 'مستوى الأولوية يجب أن يكون 1 على الأقل.',
        ];
    }
}

