<?php

namespace App\Http\Controllers\Refueling;

use App\Http\Controllers\Controller;
use App\Http\Requests\Refueling\VehicleRefuelingRequest;
use App\Http\Resources\Refueling\RefuelingResource;
use App\Exceptions\MyException;
use App\Models\Booking;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class VehicleRefuelingController extends Controller
{
    use \App\Http\Traits\ApiResponse;

    /**
     * Complete pending vehicle refueling
     */
    public function vehicleRefueling(VehicleRefuelingRequest $request)
    {
        DB::beginTransaction();

        try {
            $worker = $request->user();

            // Validate worker station association
            if (!$worker->station_id) {
                throw new MyException('ليس لديك الصلاحية راجع الادارة', Response::HTTP_FORBIDDEN);
            }

            $vehicle = Vehicle::where('qr_code', $request->vehicle_qr_code)->first();
            if (!$vehicle) {
                throw new MyException('المركبة غير مسجلة في النظام.', Response::HTTP_NOT_FOUND);
            }

            $booking = Booking::where('vehicle_qr_code', $request->vehicle_qr_code)
                ->where('status', 'Pending')
                ->where('station_id', $worker->station_id)
                ->first();

            if (!$booking) {
                throw new MyException('لا يوجد حجز معلق لهذه المركبة في المحطة الحالية.', Response::HTTP_NOT_FOUND);
            }

            $booking->update([
                'status' => 'Completed',
                'completion_date' => Carbon::now(),
                'user_id' => $worker->id
            ]);

            $vehicle->touch('last_refuel_date');

            DB::commit();

            return $this->success(
                'تم إتمام عملية التعبئة بنجاح',
                new RefuelingResource($booking->fresh())
            );
        } catch (MyException $e) {
            DB::rollBack();
            return $this->myExceptionError($e);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error(
                'حدث خطأ تقني أثناء تنفيذ العملية',
                Response::HTTP_INTERNAL_SERVER_ERROR,
                exception: $e
            );
        }
    }


    /**
     * Retrieve vehicle information by QR code
     */
    public function getVehicleInfoByQr(VehicleRefuelingRequest $request): JsonResponse
    {
        try {
            /*     $worker = $request->user();

            // Verify worker has station assignment
            if (!$worker->station_id) {
                throw new MyException('العامل غير مسجل في أي محطة وقود.', Response::HTTP_FORBIDDEN);
            } */

            $vehicle = Vehicle::with(['fuelType:id,name,price_per_liter'])
                ->where('qr_code', $request->vehicle_qr_code)
                ->first([
                    'id',
                    'qr_code',
                    'owner_name',
                    'type',
                    'fuel_type_id',
                    'engine_number',
                    'plate_number',
                    'last_refuel_date',
                    'is_active',
                    'owner_phone',
                    'model_year',
                    'color',

                ]);

            if (!$vehicle) {
                throw new MyException('المركبة غير مسجلة في النظام.', Response::HTTP_NOT_FOUND);
            }

            // Check if vehicle is active
            if (!$vehicle->is_active) {
                throw new MyException('المركبة غير مفعلة حالياً.', Response::HTTP_FORBIDDEN);
            }

            // Add last refueling info if available
            $lastRefueling = Booking::where('vehicle_id', $vehicle->id)
                ->where('status', 'Completed')
                ->latest('completion_date')
                ->first([
                    'fuel_amount',
                    'total_price',
                    'completion_date',
                    'station_id'
                ]);

            $responseData = [
                'vehicle' => $vehicle,
                'fuel_type' => $vehicle->fuelType,
                'last_refueling' => $lastRefueling,
                //   'current_station' => $worker->station_id
            ];

            return $this->success(
                'تم جلب معلومات المركبة بنجاح',
                $vehicle
                //$responseData
            );
        } catch (MyException $e) {
            return $this->myExceptionError($e);
        } catch (Throwable $e) {
            return $this->error(
                'حدث خطأ أثناء جلب معلومات المركبة',
                Response::HTTP_INTERNAL_SERVER_ERROR,
                exception: $e
            );
        }
    }
}
