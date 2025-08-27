<?php

namespace App\Http\Controllers\Auth;

use App\Exceptions\MyException;
use App\Helpers\RequestsHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Traits\ApiResponse;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Exception;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\{Hash, RateLimiter};

class ResetPasswordController extends Controller
{
    use ApiResponse;

    protected const MAX_VERIFY_ATTEMPTS = 5;
    protected const LOCKOUT_TIME = 30;


    public function __construct(
        protected OtpService $otpService
    ) {}

    public function reset(ResetPasswordRequest $request): JsonResponse
    {
        try {
            $r  = $request->phone_number;

            // throw MyException::throw("{$r}");
            $type = $request->input('type', 'phone');
            $channel = $request->input('channel', $type === 'phone' ? 'sms' : 'email');


            if ($type === 'phone') {
                $normalizedPhone = RequestsHelper::validateAndNormalizeYemeniPhoneNumber($request->phone_number);
                $request->merge(['phone_number' => $normalizedPhone]);
            }
            $identifier = $type === 'phone' ? $request->phone_number : $request->email;

            $this->checkAttempts("otp-reset:{$identifier}");

            if ($request->filled('otp_code') && preg_match('/^\d{6}$/', (string)$request->input('otp_code'))) {
                return $this->completePasswordReset($request, $identifier, $type, $channel);
            } else {
                return $this->initiatePasswordReset($identifier, $type, $channel);
            }
        } catch (MyException $e) {
            return $this->myExceptionError($e);
        } catch (\Throwable $e) {
            report($e);
            return $this->ExceptionError($e, 'فشل في إعادة تعيين كلمة المرور. الرجاء المحاولة مرة أخرى.');
        }
    }

    protected function checkAttempts(string $key): void
    {
        if (RateLimiter::tooManyAttempts($key, self::MAX_VERIFY_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($key);
            throw new MyException("تم تجاوز عدد المحاولات. الرجاء المحاولة بعد {$seconds} ثانية.", Response::HTTP_TOO_MANY_REQUESTS);
        }
        RateLimiter::hit($key, now()->addSeconds(self::LOCKOUT_TIME));
    }

    protected function initiatePasswordReset(string $identifier, string $type, string $channel): JsonResponse
    {
        $this->otpService->sendOtp($identifier, $type, $channel);

        return $this->success(
            $channel === 'sms' ? 'تم إرسال رمز التحقق إلى رقم هاتفك' : 'تم إرسال رمز التحقق إلى بريدك الإلكتروني',
            ['next_step' => 'verify_otp'],
            Response::HTTP_OK
        );
    }

    protected function completePasswordReset(ResetPasswordRequest $request, string $identifier, string $type, string $channel): JsonResponse
    {
        $this->otpService->verifyOtp($identifier, (string) $request->otp_code, $type, $channel);

        $user = $this->updateUserPassword($identifier, $request->password, $type);

        RateLimiter::clear("otp-reset:{$identifier}");

        return $this->success(
            'تمت إعادة تعيين كلمة المرور بنجاح',
            $this->formatUserResponse($user),
            Response::HTTP_OK
        );
    }

    protected function updateUserPassword(string $identifier, string $newPassword, string $type): User
    {
        $user = $type === 'phone'
            ? User::where('phone_number', $identifier)->firstOrFail()
            : User::where('email', $identifier)->firstOrFail();

        $user->update([
            'password' => Hash::make($newPassword),
        ]);

        return $user;
    }

    protected function formatUserResponse(User $user): array
    {
        return $user->only(['id', 'name', 'phone_number', 'email']);
    }
}
