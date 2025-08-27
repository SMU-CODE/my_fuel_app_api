<?php

namespace App\Http\Controllers\Booking;

use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\MakeBookingRequest;
use App\Models\Booking;
use App\Models\UserVehicle;
use App\Models\FuelType;
use App\Models\StationDailyInfo;
use App\Http\Resources\Booking\BookingResource;
use App\Http\Traits\ApiResponse;
use App\Exceptions\MyException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\JsonResponse;
use Throwable;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;

class MakeBookingController extends Controller
{
    use ApiResponse;

    public function __invoke(MakeBookingRequest $request): JsonResponse
    {
        DB::beginTransaction();

        $fuelAmount = $request->input('fuel_amount', 10) ?? 20;
        $payment_method = $request->input('payment_method', 'cash') ?? 'cash';
        $type = $request->input('type', 'Direct') ?? 'Direct';
        $today = now()->toDateString();
        $date = Carbon::parse($today)->format("Y-m-d"); // Ensure $date is based on today for consistency

        try {
            $user = $request->user();

            $userVehicle = UserVehicle::with([
                'vehicle' => fn($q) => $q->select('id', 'qr_code', 'fuel_type_id', 'last_refuel_date'),
                'vehicle.fuelType' => fn($q) => $q->select('id', 'name'),
                'vehicle.bookings' => fn($q) => $q->whereDate('booked_at', $today)
                    ->select('id', 'vehicle_id', 'booked_at', 'status')
            ])
                ->where('vehicle_id', $request->vehicle_id)
                ->where('user_id', $user->id)
                ->first();

            if (!$userVehicle || !$userVehicle->vehicle) {
                throw new MyException('المركبة غير مسجلة أو لا تملك صلاحية الحجز بها', Response::HTTP_FORBIDDEN);
            }

            $vehicle = $userVehicle->vehicle;

            if ($vehicle->last_refuel_date && Carbon::parse($vehicle->last_refuel_date)->diffInDays($today) < 5) {
                throw new MyException('لا يمكن الحجز لهذة المركبة قبل مرور 5 أيام من آخر تعبئة', Response::HTTP_FORBIDDEN);
            }

            if ($vehicle->bookings->isNotEmpty()) {
                throw new MyException('تم حجز هذه المركبة اليوم مسبقاً', Response::HTTP_CONFLICT);
            }

            $fuelTypeId = $request->input('fuel_type_id', $vehicle->fuel_type_id);
            $fuelType = FuelType::find($fuelTypeId);

            if (!$fuelType) {
                throw new MyException("نوع الوقود (ID: $fuelTypeId) غير متوفر في النظام", Response::HTTP_NOT_FOUND);
            }

            $stationDailyInfo = StationDailyInfo::where('id', $request->station_daily_info_id)
                ->whereDate('info_date', $date)
                ->first();

            if (!$stationDailyInfo) {
                throw new MyException("$date المحطة غير متاحة للحجز اليوم", Response::HTTP_NOT_FOUND);
            }

            if ($stationDailyInfo->fuel_type_id != $fuelTypeId) { // Fix: Changed == to != for compatibility check
                throw new MyException('نوع وقود المركبة لا يتطابق مع المتوفر في المحطة لهذا اليوم', Response::HTTP_UNPROCESSABLE_ENTITY);
            }

            if ($stationDailyInfo->remaining_amount < $fuelAmount) {
                throw new MyException('الكمية المطلوبة غير متوفرة في المحطة', Response::HTTP_UNPROCESSABLE_ENTITY);
            }

            $booking = Booking::create([
                'user_id' => $user->id,
                'station_id' => $stationDailyInfo->station_id,
                'vehicle_id' => $vehicle->id,
                'vehicle_qr_code' => $vehicle->qr_code,
                'type' => $type,
                'status' => 'Pending',
                'fuel_amount' => $fuelAmount,
                'total_price' => $fuelAmount * $fuelType->price_per_liter,
                'payment_method' => $payment_method,
                'fuel_type_id' => $fuelType->id,
                'period_id' => $request->period_id,
                'station_daily_info_id' => $stationDailyInfo->id,
                'booked_at' => now(),
                'notes' => $request->input('notes'),
            ]);


            $vehicle->update(['last_refuel_date' => $today]);

            DB::commit();

            return $this->success(
                'تم الحجز بنجاح',
                new BookingResource($booking),
            );
        } catch (MyException $e) {
            DB::rollBack();
            return $this->myExceptionError($e);
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error("Error making booking: " . $e->getMessage(), ['exception' => $e]); // Added logging
            return $this->ExceptionError(
                $e,
                'حدث خطأ غير متوقع أثناء إنشاء الحجز',
            );
        }
    }
}
