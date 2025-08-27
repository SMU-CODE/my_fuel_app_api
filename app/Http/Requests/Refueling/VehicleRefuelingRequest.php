<?php

namespace App\Http\Requests\Refueling;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleRefuelingRequest extends FormRequest
{
    /** Determine if the user is authorized to make this request. */
    public function authorize(): bool
    {
        //TODO return auth()->check() && auth()->user()->hasRole('station_worker');
        return true;
    }

 public function rules(): array
    {
        return [
            'vehicle_qr_code' => 'required|string|exists:vehicles,qr_code',
        ];
    }

    public function messages(): array
    {
        return [
            'vehicle_qr_code.required' => 'رمز QR للمركبة مطلوب.',
            'vehicle_qr_code.exists' => 'المركبة غير مسجلة في النظام.',
        ];
    }
}
