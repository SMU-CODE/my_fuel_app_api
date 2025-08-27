<?php

namespace App\Http\Controllers\Auth;

use App\Exceptions\MyException;
use App\Helpers\RequestsHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Traits\ApiResponse;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;
use Exception;
use Illuminate\Validation\ValidationException;

class RegisterController extends Controller
{
    use ApiResponse;

    protected const MAX_VERIFY_ATTEMPTS = 5;
    protected const LOCKOUT_TIME = 30;

    public function __construct(
        protected OtpService $otpService
    ) {}

    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $type = $request->input('type', 'phone');
            $channel = $request->input('channel', $type === 'phone' ? 'sms' : 'email');

            if ($type === 'phone') {
                $normalizedPhone = RequestsHelper::validateAndNormalizeYemeniPhoneNumber($request->phone_number);
                $request->merge(['phone_number' => $normalizedPhone]);
            }
            if ($request->filled('name')) {
                $sanitizedName = RequestsHelper::sanitizeName($request->name);
                $request->merge(['name' => $sanitizedName]);
            }

            $identifier = $type === 'phone' ? $request->phone_number : $request->email;
            $this->checkAttempts("otp-register:{$identifier}");

            if ($request->filled('otp_code') && preg_match('/^\d{6}$/', (string)$request->input('otp_code'))) {
                return $this->completeRegistration($request, $type, $channel);
            } else {
                return $this->initiateRegistration($request, $type, $channel);
            }
        } catch (ValidationException $e) {
            return $this->validationError($e);
        } catch (MyException $e) {
            return $this->myExceptionError($e);
        } catch (Exception $e) {
            report($e);
            return $this->ExceptionError(
                $e,
                'فشل عام في عملية التسجيل. الرجاء المحاولة مرة أخرى.',
            );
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

    protected function initiateRegistration(RegisterRequest $request, string $type, string $channel): JsonResponse
    {
        $identifier = $type === 'phone' ? $request->phone_number : $request->email;

        $this->otpService->sendOtp($identifier, $type, $channel);

        return $this->success(
            $channel === 'sms' ? 'تم إرسال رمز التحقق إلى رقم هاتفك' : 'تم إرسال رمز التحقق إلى بريدك الإلكتروني',
            ['next_step' => 'verify_otp'],
            Response::HTTP_OK
        );
    }

    protected function completeRegistration(RegisterRequest $request, string $type, string $channel): JsonResponse
    {
        $identifier = $type === 'phone' ? $request->phone_number : $request->email;

        $this->otpService->verifyOtp($identifier, (string) $request->otp_code, $type, $channel);

        $user = $this->createOrUpdateUser($request, $type);

        RateLimiter::clear("otp-register:{$identifier}");

        return $this->success(
            'تم تسجيل الحساب بنجاح، يمكنك الآن تسجيل الدخول',
            $this->formatUserResponse($user),
        );
    }

    protected function createOrUpdateUser(RegisterRequest $request, string $type): User
    {
        $userData = [
            'is_active' => true,
            'email_verified_at' => now(),
        ];

        if ($request->filled('name')) {
            $userData['name'] = $request->name;
        }

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        if ($type === 'phone') {
            $user = User::withTrashed()->firstOrNew(['phone_number' => $request->phone_number]);

            if ($request->filled('email')) {
                $userData['email'] = $request->email;
            } else {
                if (!$user->exists || empty($user->email)) {
                    $userData['email'] = $request->phone_number . '@temp.com';
                }
            }
        } else {
            $user = User::withTrashed()->firstOrNew(['email' => $request->email]);

            if ($request->filled('phone_number')) {
                $userData['phone_number'] = $request->phone_number;
            }
        }

        if ($user->exists) {
            if ($user->trashed()) {
                $user->restore();
            }
            $user->update($userData);
        } else {
            $user->fill($userData + ['role_id' => config('api.default_role_id')])->save();
        }

        return $user;
    }

    protected function formatUserResponse(User $user): array
    {
        return $user->only(['id', 'name', 'phone_number', 'email']);
    }
}
