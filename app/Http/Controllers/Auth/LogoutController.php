<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LogoutController extends Controller
{
    use ApiResponse;

    public function logout(): JsonResponse
    {
        // تأكد أن المستخدم مسجل الدخول
        if (!Auth::check()) {
            return $this->error(
                'لم يتم العثور على جلسة مستخدم فعالة',
                Response::HTTP_UNAUTHORIZED
            );
        }

        try {
            $user = Auth::user();

            // طريقة آمنة لحذف الـ tokens
            if (method_exists($user, 'tokens')) {
                $user->tokens()->delete();
            }



            return $this->success(
                'تم تسجيل الخروج بنجاح',
                null,
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return $this->error(
                'فشل في عملية تسجيل الخروج',
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }
}
