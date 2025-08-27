<?php

namespace App\Http\Requests\Station;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class addNewStationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get validation rules for adding a new station.
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('stations', 'name')], // Unique for new entries
            'location' => ['required', 'string', 'max:255'],
            'about' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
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
