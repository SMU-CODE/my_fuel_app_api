<?php

namespace App\Http\Controllers\Vehicle;

use App\Http\Controllers\Controller;
use App\Http\Requests\Vehicle\LinkUserVehicleRequest;
use App\Http\Traits\ApiResponse;
use App\Models\UserVehicle;
use App\Services\OtpService;
use App\Exceptions\MyException;
use App\Helpers\RequestsHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Vehicle;

class VehicleLinkController extends Controller
{
    use ApiResponse;

    public function __construct(protected OtpService $otpService) {}

    public function link(LinkUserVehicleRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();
            if (!$user) {
                throw MyException::throw('المستخدم غير مصادق عليه.', Response::HTTP_UNAUTHORIZED);
            }

            $type = 'phone';
            $channel = 'sms';

            if ($request->filled('otp_code') && preg_match('/^\d{6}$/', (string)$request->input('otp_code'))) {
                return $this->completeLinking($request, $user, $type, $channel);
            } else {
                return $this->initiateLinking($request, $user, $type, $channel);
            }
        } catch (ValidationException $e) {
            return $this->validationError($e);
        } catch (MyException $e) {
            return $this->myExceptionError($e);
        } catch (\Exception $e) {
            report($e);
            return $this->error('فشل عملية ربط المركبة.', Response::HTTP_INTERNAL_SERVER_ERROR, [], $e);
        }
    }

    protected function initiateLinking(LinkUserVehicleRequest $request, $user, string $type, string $channel): JsonResponse
    {
        $vehicleQrCode = $request->vehicle_qr_code;
        $ownerPhone = RequestsHelper::validateAndNormalizeYemeniPhoneNumber($request->owner_phone);


        $this->validateVehicleLink($user->id, $vehicleQrCode);

        $this->otpService->sendOtp($ownerPhone, $type, $channel);

        return $this->success(
            'تم إرسال رمز التحقق إلى رقم هاتف مالك المركبة',
            [
                'next_step' => 'verify_otp',
                'phone_number' => $ownerPhone,
                'expires_in' => $this->otpService->getExpiry()
            ],
            Response::HTTP_OK
        );
    }

    protected function completeLinking(LinkUserVehicleRequest $request, $user, string $type, string $channel): JsonResponse
    {
        $vehicleQrCode = $request->vehicle_qr_code;
        $ownerPhone = RequestsHelper::validateAndNormalizeYemeniPhoneNumber($request->owner_phone);
        $otpCode = $request->otp_code;
        $vehicle = Vehicle::where('qr_code', $vehicleQrCode)->first();


        $this->validateVehicleLink($user->id, $vehicleQrCode);

        $this->otpService->verifyOtp($ownerPhone, $otpCode, $type, $channel);

        $link = UserVehicle::firstOrCreate([
            'user_id' => $user->id,
            'vehicle_id' => $vehicle->id,
            'vehicle_qr_code' => $vehicleQrCode

        ]);

        return $this->success(
            'تم ربط المركبة بحسابك بنجاح',
        );
    }

    protected function validateVehicleLink($userId, $vehicleQrCode): void
    {
        if (UserVehicle::where('user_id', $userId)->where('vehicle_qr_code', $vehicleQrCode)->exists()) {
            throw MyException::throw('هذه المركبة مرتبطة بحسابك بالفعل.', Response::HTTP_CONFLICT);
        }

        if (UserVehicle::where('vehicle_qr_code', $vehicleQrCode)->where('user_id', '!=', $userId)->exists()) {
            throw MyException::throw('هذه المركبة مرتبطة بحساب آخر بالفعل.', Response::HTTP_CONFLICT);
        }
    }
}
