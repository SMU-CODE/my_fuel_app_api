<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Traits\ApiResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Exception;

class ChangePasswordController extends Controller
{
    use ApiResponse;

    public function change(ChangePasswordRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!Hash::check($request->current_password, $user->password)) {
                return $this->error(
                    'كلمة المرور الحالية غير صحيحة.',
                    Response::HTTP_UNPROCESSABLE_ENTITY
                );
            }

            $user->update([
                'password' => Hash::make($request->new_password),
            ]);

            return $this->success(
                'تم تغيير كلمة المرور بنجاح.'
            );
        } catch (Exception $e) {
            report($e);
            return $this->ExceptionError(
                $e,
                'فشل تغيير كلمة المرور، يرجى المحاولة لاحقًا.',
            );
        }
    }
}
