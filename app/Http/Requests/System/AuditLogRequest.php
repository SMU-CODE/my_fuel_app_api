<?php

namespace App\Http\Requests\System;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\ValidationException;
use App\Http\Traits\ApiResponse;
use Symfony\Component\HttpFoundation\Response;

class AuditLogRequest extends FormRequest
{
    use ApiResponse;

    /**
     * Determine if the user is authorized to make this request.
     * Audit logs should typically only be accessible by administrators.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        // TODO: Implement robust authorization check.
        // For example, check if the authenticated user has an 'admin' role or 'view-audit-logs' permission.
        // return $this->user()->hasRole('admin');
        return true; // Temporarily allowing for development
    }

    /**
     * Get the validation rules that apply to the request.
     * These rules are for filtering/searching audit logs.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => ['nullable', 'integer', 'exists:users,id'], // Filter by user who performed the action
            'event' => ['nullable', 'string', 'max:100'], // Filter by event type
            'entity' => ['nullable', 'string', 'max:100'], // Filter by entity type (e.g., 'Booking', 'User')
            'entity_id' => ['nullable', 'integer'], // Filter by specific entity ID
            'start_date' => ['nullable', 'date'], // Filter by date range start
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'], // Filter by date range end
            'ip_address' => ['nullable', 'string', 'max:45'], // Filter by IP address
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'], // Pagination limit
            'page' => ['nullable', 'integer', 'min:1'], // Current page for pagination
            // TODO: Add more filtering options like specific old_values/new_values content (complex)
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
            'user_id.integer' => 'معرف المستخدم يجب أن يكون رقماً صحيحاً.',
            'user_id.exists' => 'معرف المستخدم غير موجود.',
            'event.string' => 'الحدث يجب أن يكون نصاً.',
            'event.max' => 'الحدث يجب أن لا يتجاوز 100 حرف.',
            'entity.string' => 'الكيان يجب أن يكون نصاً.',
            'entity.max' => 'الكيان يجب أن لا يتجاوز 100 حرف.',
            'entity_id.integer' => 'معرف الكيان يجب أن يكون رقماً صحيحاً.',
            'start_date.date' => 'تاريخ البدء يجب أن يكون تاريخاً صالحاً.',
            'end_date.date' => 'تاريخ الانتهاء يجب أن يكون تاريخاً صالحاً.',
            'end_date.after_or_equal' => 'تاريخ الانتهاء يجب أن يكون بعد أو يساوي تاريخ البدء.',
            'ip_address.string' => 'عنوان IP يجب أن يكون نصاً.',
            'ip_address.max' => 'عنوان IP يجب أن لا يتجاوز 45 حرفاً.',
            'per_page.integer' => 'عدد العناصر في الصفحة يجب أن يكون رقماً صحيحاً.',
            'per_page.min' => 'عدد العناصر في الصفحة يجب أن لا يقل عن 1.',
            'per_page.max' => 'عدد العناصر في الصفحة يجب أن لا يتجاوز 100.',
            'page.integer' => 'رقم الصفحة يجب أن يكون رقماً صحيحاً.',
            'page.min' => 'رقم الصفحة يجب أن لا يقل عن 1.',
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param Validator $validator
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            $this->validationError(
                new ValidationException($validator),
                'الرجاء التحقق من معايير البحث المدخلة.',
                'Validation failed for audit log search parameters.'
            )
        );
    }
}
