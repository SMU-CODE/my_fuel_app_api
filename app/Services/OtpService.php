<?php

namespace App\Services;

use App\Exceptions\MyException;
use App\Http\Traits\ApiResponse;
use App\Models\Verification;
use App\Notifications\OtpNotification;
use App\Notifications\PhoneNotifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Throwable;
use Illuminate\Support\Facades\Log;

class OtpService
{
    use ApiResponse;

    protected int $otpLength = 6;
    protected int $otpExpiry = 5; // minutes

    protected int $maxDailySends = 100;
    protected int $maxHourlySends = 10;
    protected int $maxAttempts = 10;
    protected int $lockoutTime = 10;

    protected string $ip;
    protected string $userAgent;

    public function __construct()
    {
        $this->ip = request()->ip();
        $this->userAgent = request()->userAgent() ?? '';
    }

    public function sendOtp(string $identifier, string $type = 'phone', string $channel = 'sms'): void
    {
        $this->validateOtpRequest($type, $channel);
        $this->checkRateLimits($identifier);

        $verification = $this->createVerification($identifier, $type, $channel);
        $this->updateRateLimits($identifier);

        $message = match ($channel) {
            'sms' => 'تم إرسال رمز التحقق عبر رسالة نصية',
            'email' => 'تم إرسال رمز التحقق عبر البريد الإلكتروني',
            'whatsapp' => 'تم إرسال رمز التحقق عبر واتساب',
            default => 'تم إرسال رمز التحقق',
        };

        $mydata = [
            'verify_code' => $verification->code,
        ];

        throw MyException::throw($message, $mydata, Response::HTTP_ACCEPTED);
    }

    public function verifyOtp(string $identifier, string $input, string $type = 'phone', string $channel = 'sms'): bool
    {
        $verifyKey = $this->getVerifyKey($identifier);
        $this->checkVerificationAttempts($verifyKey);

        $verification = $this->getPendingVerification($identifier, $type, $channel);
        $this->validateVerification($verification, $verifyKey);

        if (!$this->isValidVerification($verification, $input, $channel)) {
            $this->handleFailedVerification($verification, $verifyKey);
            throw MyException::throw('رمز التحقق غير صحيح', Response::HTTP_ACCEPTED);
        }

        $this->completeVerification($verification, $verifyKey);
        return true;
    }

    public function getExpiry(): int
    {
        return $this->otpExpiry * 60;
    }

    protected function validateOtpRequest(string $type, string $channel): void
    {
        if (!in_array($type, ['phone', 'email'], true)) {
            throw MyException::throw('نوع التحقق غير مدعوم', Response::HTTP_ACCEPTED);
        }

        if (!in_array($channel, ['sms', 'email'], true)) {
            throw MyException::throw('وسيلة التحقق غير مدعومة', Response::HTTP_ACCEPTED);
        }
    }

    protected function checkRateLimits(string $identifier): void
    {
        $dailyKey = $this->getDailyKey($identifier);
        $hourlyKey = $this->getHourlyKey($identifier);

        if (RateLimiter::tooManyAttempts($dailyKey, $this->maxDailySends)) {
            $wait = ceil(RateLimiter::availableIn($dailyKey) / 60);
            throw MyException::throw("تجاوزت الحد اليومي لإرسال الرموز. يرجى المحاولة بعد $wait دقيقة", Response::HTTP_ACCEPTED);
        }

        if (RateLimiter::tooManyAttempts($hourlyKey, $this->maxHourlySends)) {
            $wait = ceil(RateLimiter::availableIn($hourlyKey) / 60);
            throw MyException::throw("تجاوزت الحد الساعي لإرسال الرموز. يرجى المحاولة بعد $wait دقيقة", Response::HTTP_ACCEPTED);
        }
    }

    protected function createVerification(string $identifier, string $type, string $channel): Verification
    {
        $data = [
            'code' => $channel === 'sms' ? random_int(10 ** ($this->otpLength - 1), (10 ** $this->otpLength) - 1) : null,
            'token' => $channel === 'email' ? Str::random(60) : null,
            'channel' => $channel,
            'expires_at' => Carbon::now()->addMinutes($this->otpExpiry),
            'ip_address' => $this->ip,
            'user_agent' => $this->userAgent,
        ];

        return Verification::updateOrCreate(
            ['identifier' => $identifier, 'type' => $type, 'verified_at' => null],
            $data
        );
    }

    protected function updateRateLimits(string $identifier): void
    {
        RateLimiter::hit($this->getDailyKey($identifier), 86400);
        RateLimiter::hit($this->getHourlyKey($identifier), 3600);
    }

    protected function getVerifyKey(string $identifier): string
    {
        return "otp_verify:{$this->ip}:{$identifier}";
    }

    protected function getDailyKey(string $identifier): string
    {
        return "otp_daily:{$this->ip}:{$identifier}";
    }

    protected function getHourlyKey(string $identifier): string
    {
        return "otp_hourly:{$this->ip}:{$identifier}";
    }

    protected function checkVerificationAttempts(string $verifyKey): void
    {
        if (RateLimiter::tooManyAttempts($verifyKey, $this->maxAttempts)) {
            $wait = ceil(RateLimiter::availableIn($verifyKey) / 60);
            throw MyException::throw("تجاوزت عدد المحاولات المسموحة. يرجى الانتظار $wait دقيقة", Response::HTTP_ACCEPTED);
        }
    }

    protected function getPendingVerification(string $identifier, string $type, string $channel): ?Verification
    {
        return Verification::where([
            'identifier' => $identifier,
            'type' => $type,
            'channel' => $channel,
            'verified_at' => null,
        ])->first();
    }

    protected function validateVerification(?Verification $verification, string $verifyKey): void
    {
        if (!$verification) {
            RateLimiter::hit($verifyKey, $this->lockoutTime * 60);
            throw MyException::throw('رمز التحقق غير صالح', Response::HTTP_ACCEPTED);
        }

        if (Carbon::now()->greaterThan($verification->expires_at)) {
            RateLimiter::hit($verifyKey, $this->lockoutTime * 60);
            throw MyException::throw('انتهت صلاحية رمز التحقق', Response::HTTP_ACCEPTED);
        }
    }

    protected function isValidVerification(Verification $verification, string $input, string $channel): bool
    {
        return $channel === 'email'
            ? hash_equals($verification->token, $input)
            : $verification->checkCode($input);
    }

    protected function handleFailedVerification(Verification $verification, string $verifyKey): void
    {
        $verification->increment('attempts');
        RateLimiter::hit($verifyKey, $this->lockoutTime * 60);
    }

    protected function completeVerification(Verification $verification, string $verifyKey): void
    {
        $verification->update([
            'verified_at' => now(),
            'ip_address' => $this->ip,
            'user_agent' => $this->userAgent,
        ]);

        RateLimiter::clear($verifyKey);
    }
}
