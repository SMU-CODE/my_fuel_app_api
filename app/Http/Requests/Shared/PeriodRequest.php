<?php

namespace App\Http\Requests\Shared;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth; // For authorization checks

class PeriodRequest extends FormRequest
{
  
    public function authorize(): bool
    {
   
         // TODO: Auth::check() && Auth::user()->tokenCan('manage-periods')
        return true;
    }

  
    public function rules(): array
    {
        $id = $this->route('period'); 
        return [
            'name' => [
                'required',
                'string',
                'max:50',
               
            ],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

  
    public function messages(): array
    {
        return [
            'name.required' => 'اسم الفترة مطلوب.',
            'name.string' => 'اسم الفترة يجب أن يكون نصًا.',
            'name.max' => 'اسم الفترة يجب ألا يتجاوز 50 حرفًا.',
            'is_active.boolean' => 'حالة التفعيل يجب أن تكون صحيحة أو خاطئة.',
        ];
    }
}
