<?php

namespace App\Http\Requests\Station;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get validation rules for updating an existing station.
     */
    public function rules(): array
    {
        return [
            // 'name' is unique but ignores the current station's ID
            'name' => ['required', 'string', 'max:100', Rule::unique('stations', 'name')->ignore($this->route('id'))],
            'location' => ['required', 'string', 'max:255'],
            'about' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
            // 'image' is nullable for updates (can be omitted or set to null to clear)
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
        ];
    }

    /**
     * Get error messages.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'اسم المحطة مطلوب.',
            'name.unique' => 'اسم المحطة هذا موجود بالفعل.',
            'location.required' => 'موقع المحطة مطلوب.',
            'is_active.required' => 'حالة التفعيل مطلوبة.',
            'is_active.boolean' => 'حالة التفعيل يجب أن تكون قيمة منطقية.',
            'image.image' => 'الملف المرفق يجب أن يكون صورة.',
            'image.mimes' => 'صيغ الصور المدعومة هي: jpeg, png, jpg, gif, svg.',
            'image.max' => 'حجم الصورة يجب ألا يتجاوز 2 ميجابايت.',
        ];
    }
}
