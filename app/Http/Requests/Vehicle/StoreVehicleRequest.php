<?php

namespace App\Http\Requests\Vehicle;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'owner_name' => 'required|string|max:50',
            'type' => 'required|string|max:50',
            'fuel_type_id' => [
                'required',
                'integer',
                Rule::exists('fuel_types', 'id'),
            ],
            'engine_number' => [
                'required',
                'string',
                'max:50',
                'unique:vehicles,engine_number',
            ],
            'plate_number' => [
                'required',
                'string',
                'max:15',
                'unique:vehicles,plate_number',
            ],
            'last_refuel_date' => 'nullable|date',
            'is_active' => 'boolean',
            'owner_phone' => [
                'required',
                'string',
                'max:20',
            ],
            'model_year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'color' => 'nullable|string|max:30',
            'qr_code' => 'nullable|string|max:50|unique:vehicles,qr_code',
        ];
    }

    public function messages(): array
    {
        return [
            'owner_name.required' => 'اسم المالك مطلوب.',
            'owner_name.string' => 'يجب أن يكون اسم المالك نصًا.',
            'owner_name.max' => 'يجب ألا يتجاوز اسم المالك 50 حرفًا.',

            'type.required' => 'نوع المركبة مطلوب.',
            'type.string' => 'يجب أن يكون نوع المركبة نصًا.',
            'type.max' => 'يجب ألا يتجاوز نوع المركبة 50 حرفًا.',

            'fuel_type_id.required' => 'نوع الوقود مطلوب.',
            'fuel_type_id.integer' => 'يجب أن يكون نوع الوقود رقمًا صحيحًا.',
            'fuel_type_id.exists' => 'نوع الوقود المحدد غير موجود.',

            'engine_number.required' => 'رقم المحرك مطلوب.',
            'engine_number.string' => 'يجب أن يكون رقم المحرك نصًا.',
            'engine_number.max' => 'يجب ألا يتجاوز رقم المحرك 50 حرفًا.',
            'engine_number.unique' => 'رقم المحرك هذا مسجل بالفعل لمركبة أخرى.',

            'plate_number.required' => 'رقم اللوحة مطلوب.',
            'plate_number.string' => 'يجب أن يكون رقم اللوحة نصًا.',
            'plate_number.max' => 'يجب ألا يتجاوز رقم اللوحة 15 حرفًا.',
            'plate_number.unique' => 'رقم اللوحة هذا مسجل بالفعل لمركبة أخرى.',

            'last_refuel_date.date' => 'تاريخ آخر تعبئة وقود يجب أن يكون تاريخًا صالحًا.',

            'is_active.boolean' => 'حالة التفعيل يجب أن تكون قيمة منطقية (صحيح/خطأ).',

            'owner_phone.required' => 'رقم هاتف المالك مطلوب.',
            'owner_phone.string' => 'يجب أن يكون رقم هاتف المالك نصًا.',
            'owner_phone.max' => 'يجب ألا يتجاوز رقم هاتف المالك 20 رقمًا.',

            'model_year.integer' => 'سنة الموديل يجب أن تكون رقمًا صحيحًا.',
            'model_year.min' => 'سنة الموديل يجب أن تكون أكبر من أو تساوي 1900.',
            'model_year.max' => 'سنة الموديل يجب ألا تتجاوز السنة الحالية + 1.',

            'color.string' => 'اللون يجب أن يكون نصًا.',
            'color.max' => 'يجب ألا يتجاوز اللون 30 حرفًا.',

            'qr_code.unique' => 'رمز QR هذا مسجل بالفعل لمركبة أخرى.',
        ];
    }
}
