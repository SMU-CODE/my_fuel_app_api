<?php

namespace App\Http\Controllers\Vehicle;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Exceptions\MyException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use App\Models\UserVehicle;

class VehicleUnlinkController extends Controller
{
    use ApiResponse;

    public function unlink(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            if (!$user) {
                throw MyException::throw('المستخدم غير مصادق عليه.', Response::HTTP_UNAUTHORIZED);
            }

            $request->validate([
                'vehicle_qr_code' => [
                    'required',
                    'string',
                    'max:50',
                    'exists:user_vehicles,vehicle_qr_code,user_id,' . $user->id,
                ],
            ], [
                'vehicle_qr_code.required' => 'يجب توفير رمز QR للمركبة.',
                'vehicle_qr_code.string' => 'يجب أن يكون رمز QR نصًا.',
                'vehicle_qr_code.max' => 'يجب ألا يتجاوز رمز QR 50 حرفًا.',
                'vehicle_qr_code.exists' => 'هذه المركبة غير مرتبطة بحسابك.',
            ]);

            $vehicleQrCode = $request->vehicle_qr_code;
            //OR    $vehicle = Vehicle::where('qr_code', $vehicleQrCode)->first();

            UserVehicle::where('user_id', $user->id)
                ->where('vehicle_qr_code', $vehicleQrCode)
                ->delete();

            return $this->success('تم فصل المركبة من حسابك بنجاح.');
        } catch (ValidationException $e) {
            return $this->validationError($e);
        } catch (MyException $e) {
            return $this->myExceptionError($e);
        } catch (\Exception $e) {
            report($e);
            return $this->error('فشل عملية فصل المركبة.', Response::HTTP_INTERNAL_SERVER_ERROR, [], $e);
        }
    }
}
