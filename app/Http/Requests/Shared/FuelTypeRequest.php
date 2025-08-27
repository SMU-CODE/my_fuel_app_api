<?php

namespace App\Http\Requests\Shared; 

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule; 
use Illuminate\Support\Facades\Auth; 

class FuelTypeRequest extends FormRequest
{
 
    public function authorize(): bool
    {
             // TODO: Implement Example: Auth::check() && Auth::user()->tokenCan('manage-fuel-types');
       
        return true;
    }

   
    public function rules(): array
    {
        $id = $this->route('fuel_type') ? $this->route('fuel_type')->id : null;

        return [
            'name' => [
                'required',
                'string',
                'max:50',
              
                Rule::unique('fuel_types', 'name')->ignore($id),
            ],
            'is_active' => ['nullable', 'boolean'],
            'price_per_liter' => ['required', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'max:3'],
        ];
    }

    
    public function messages(): array
    {
        return [
            'name.required' => 'اسم نوع الوقود مطلوب.',
            'name.string' => 'اسم نوع الوقود يجب أن يكون نصًا.',
            'name.max' => 'اسم نوع الوقود يجب ألا يتجاوز 50 حرفًا.',
            'name.unique' => 'اسم نوع الوقود هذا موجود بالفعل.',
            'is_active.boolean' => 'حالة التفعيل يجب أن تكون صحيحة أو خاطئة.',
            'price_per_liter.required' => 'سعر اللتر مطلوب.',
            'price_per_liter.numeric' => 'سعر اللتر يجب أن يكون رقمًا.',
            'price_per_liter.min' => 'سعر اللتر يجب أن يكون رقمًا موجبًا.',
            'currency.string' => 'العملة يجب أن تكون نصًا.',
            'currency.max' => 'العملة يجب ألا تتجاوز 3 أحرف.',
        ];
    }
}
