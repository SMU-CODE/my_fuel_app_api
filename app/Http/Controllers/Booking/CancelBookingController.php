<?php

namespace App\Http\Controllers\Booking;

use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\CancelBookingRequest;
use App\Models\Booking;
use App\Models\StationDailyInfo;
use App\Http\Resources\Booking\BookingResource;
use App\Http\Traits\ApiResponse;
use App\Exceptions\MyException;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\JsonResponse;
use Throwable;
use Carbon\Carbon;

class CancelBookingController extends Controller
{
    use ApiResponse;

    public function __invoke(CancelBookingRequest $request): JsonResponse
    {
        DB::beginTransaction();

        try {
            $bookingId = $request->input('booking_id');
            $cancellationReason = $request->input('cancellation_reason');
            $user = $request->user();

            $booking = Booking::with('stationDailyInfo')->find($bookingId);

            if (!$booking) {
                throw new MyException('الحجز غير موجود.', Response::HTTP_NOT_FOUND);
            }

            if ($booking->user_id !== $user->id && !$user->hasRole('admin')) {
                throw new MyException(
                    'ليس لديك صلاحية لإلغاء هذا الحجز.',
                    Response::HTTP_FORBIDDEN
                );
            }

            if ($booking->status === 'Completed') {
                throw new MyException('لا يمكن إلغاء حجز مكتمل بالفعل.', Response::HTTP_BAD_REQUEST);
            }
            if ($booking->status === 'Cancelled') {
                throw new MyException('الحجز ملغى بالفعل.', Response::HTTP_BAD_REQUEST);
            }

            $originalStatus = $booking->status;

            $booking->status = 'Cancelled';
            $booking->cancellation_date = now();
            if ($cancellationReason) {
                $booking->notes = ($booking->notes ? $booking->notes . "\n" : '') . 'سبب الإلغاء: ' . $cancellationReason;
            }
            $booking->save();

            if ($booking->stationDailyInfo) {
                $booking->stationDailyInfo->save();
            }

            Log::info("Booking Cancelled", [
                'booking_id' => $booking->id,
                'user_id' => $user->id,
                'original_status' => $originalStatus,
                'new_status' => 'Cancelled',
                'cancellation_reason' => $cancellationReason,
                'ip_address' => $request->ip(),
                'user_agent' => $request->header('User-Agent'),
            ]);

            DB::commit();

            return $this->success(
                'تم إلغاء الحجز بنجاح.',
                new BookingResource($booking->load(['user', 'station', 'vehicle', 'fuelType', 'stationDailyInfo', 'period'])),
                Response::HTTP_OK
            );
        } catch (MyException $e) {
            DB::rollBack();
            return $this->myExceptionError($e);
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error("Failed to cancel booking: " . $e->getMessage(), [
                'exception' => $e,
                'request_data' => $request->all(),
                'user_id' => $user->id ?? null,
            ]);
            return $this->ExceptionError(
                $e,
                'فشل إلغاء الحجز. يرجى المحاولة مرة أخرى.',

            );
        }
    }
}
