<?php

namespace App\Http\Controllers\Auth;

use App\Exceptions\MyException;
use App\Helpers\RequestsHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Traits\ApiResponse;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\{Hash, RateLimiter};
use Illuminate\Auth\Events\Lockout;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Exception;

class LoginController extends Controller
{
    use ApiResponse;

    protected const MAX_VERIFY_ATTEMPTS = 5;
    protected const LOCKOUT_TIME = 30;

    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $normalizedPhone = RequestsHelper::validateAndNormalizeYemeniPhoneNumber($request->phone_number);
            $this->checkAttempts("login:{$normalizedPhone}|{$request->ip()}");

            $user = $this->attemptLogin($normalizedPhone, $request->password);

            $user->update(['last_login' => now()]);
            RateLimiter::clear("login:{$normalizedPhone}|{$request->ip()}");

            return $this->success(
                'تم تسجيل الدخول بنجاح',
                $this->formatUserResponse($user)
            );
        } catch (ValidationException $e) {
            return $this->validationError($e);
        } catch (MyException $e) {
            return $this->myExceptionError($e);
        } catch (Exception $e) {
            report($e);
            return $this->error(
                'فشل عملية الدخول',
                Response::HTTP_INTERNAL_SERVER_ERROR,
                ['exception' => $e]
            );
        }
    }

    protected function checkAttempts(string $key): void
    {
        if (RateLimiter::tooManyAttempts($key, self::MAX_VERIFY_ATTEMPTS)) {
            event(new Lockout(request()));
            $seconds = RateLimiter::availableIn($key);
            throw MyException::throw(
                "تم تجاوز عدد المحاولات. الرجاء المحاولة بعد {$seconds} ثانية.",
                Response::HTTP_TOO_MANY_REQUESTS
            );
        }

        RateLimiter::hit($key, now()->addSeconds(self::LOCKOUT_TIME));
    }

    protected function attemptLogin(string $phone, string $password): User
    {
        $user = User::where('phone_number', $phone)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            throw MyException::throw(
                'بيانات الدخول غير صحيحة',
                Response::HTTP_UNAUTHORIZED
            );
        }

        if (!$user->is_active) {
            throw MyException::throw(
                'الحساب غير مفعل. يرجى تفعيل الحساب أولاً',
                Response::HTTP_FORBIDDEN
            );
        }

        return $user;
    }

    protected function formatUserResponse(User $user): array
    {
        return array_merge(
            $user->only(['id', 'name', 'phone_number']),
            ['token' => $user->createToken('auth_token')->plainTextToken]
        );
    }
}
