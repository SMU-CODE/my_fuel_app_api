<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        // You might want to add authorization logic here,
        // e.g., only 'admin' role can create/update roles.
        // For now, returning true to allow the request to proceed.
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $roleId = $this->route('role') ? $this->route('role')->id : null;

        return [
            'name' => ['required', 'string', 'max:50'],
            'key' => [
                'required',
                'string',
                'max:30',
                // Ensure the key is unique, ignoring the current role's key during updates
                Rule::unique('roles', 'key')->ignore($roleId),
            ],
            'description' => ['nullable', 'string'],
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
            'name.required' => 'اسم الدور مطلوب.',
            'name.string' => 'اسم الدور يجب أن يكون نصًا.',
            'name.max' => 'اسم الدور يجب ألا يتجاوز 50 حرفًا.',
            'key.required' => 'مفتاح الدور مطلوب.',
            'key.string' => 'مفتاح الدور يجب أن يكون نصًا.',
            'key.max' => 'مفتاح الدور يجب ألا يتجاوز 30 حرفًا.',
            'key.unique' => 'مفتاح الدور هذا مستخدم بالفعل.',
            'description.string' => 'الوصف يجب أن يكون نصًا.',
        ];
    }
}

