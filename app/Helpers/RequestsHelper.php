<?php

namespace App\Helpers;

use Illuminate\Support\Str;
use App\Exceptions\MyException;
use Symfony\Component\HttpFoundation\Response;

class RequestsHelper
{
    /**
     * Validates and normalizes Yemeni phone number with all checks
     * 
     * @param string $phone Phone number to validate
     * @return string Normalized phone number in format 00967XXXXXXXXX
     * @throws MyException When phone is invalid or has duplicate country code
     */
    public static function validateAndNormalizeYemeniPhoneNumber(string $phone): string
    {
        // First check for duplicate country code
        if (preg_match('/^(00)?967967/', preg_replace('/[^0-9]/', '', $phone))) {
            throw MyException::throw(
                'تنسيق رقم الهاتف غير صحيح: رمز الدولة مكرر',
                ['original_phone' => $phone],
                Response::HTTP_UNPROCESSABLE_ENTITY,
                ['phone' => 'رمز الدولة مكرر']
            );
        }

        // Normalize the phone number
        $digitsOnly = preg_replace('/[^0-9]/', '', $phone);
        $digitsOnly = ltrim($digitsOnly, '0');

        if (str_starts_with($digitsOnly, '967')) {
            $digitsOnly = substr($digitsOnly, 3);
        }

        // Validate Yemeni phone pattern
        if (!preg_match('/^(77|78|71|73|70)[0-9]{7}$/', $digitsOnly)) {
            throw MyException::throw(
                'يجب إدخال رقم هاتف يمني صحيح يبدأ بـ 77 أو 78 أو 71 أو 73 أو 70 ويتكون من 9 أرقام',
                ['original_phone' => $phone, 'processed_phone' => $digitsOnly],
                Response::HTTP_UNPROCESSABLE_ENTITY,
                ['phone' => 'صيغة رقم الهاتف غير صالحة']
            );
        }

        return '00967' . $digitsOnly;
    }

    /**
     * Sanitizes name with validation
     * 
     * @param string $name Name to sanitize
     * @return string Sanitized name
     * @throws MyException When name is invalid
     */
    public static function sanitizeName(string $name): string
    {
        $cleanName = trim(htmlspecialchars($name, ENT_QUOTES, 'UTF-8'));
        
        if (empty($cleanName)) {
            throw MyException::throw(
                'الاسم لا يمكن أن يكون فارغاً',
                ['original_name' => $name],
                Response::HTTP_UNPROCESSABLE_ENTITY,
                ['name' => 'حقل الاسم مطلوب']
            );
        }

        if (strlen($cleanName) > 255) {
            throw MyException::throw(
                'الاسم لا يمكن أن يتجاوز 255 حرفاً',
                ['original_name' => $name, 'length' => strlen($cleanName)],
                Response::HTTP_UNPROCESSABLE_ENTITY,
                ['name' => 'الاسم طويل جداً']
            );
        }

        return $cleanName;
    }

    /**
     * @deprecated Use validateAndNormalizeYemeniPhoneNumber() instead
     */
    public static function normalizeYemeniPhoneNumberOrNull(string $phone): ?string
    {
        try {
            return self::validateAndNormalizeYemeniPhoneNumber($phone);
        } catch (MyException $e) {
            return null;
        }
    }
}
