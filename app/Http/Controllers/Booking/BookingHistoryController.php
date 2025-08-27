<?php

namespace App\Http\Controllers\Booking;

use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\BookingHistoryRequest;
use App\Http\Resources\Booking\HistoryBookingResource;
use App\Http\Traits\ApiResponse;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class BookingHistoryController extends Controller
{
    use ApiResponse;

    public function index(BookingHistoryRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return $this->error('المستخدم غير مصادق عليه.', Response::HTTP_UNAUTHORIZED);
            }

            $query = Booking::where('user_id', $user->id)
                ->with([
                    'station:id,name',
                    'vehicle:id,owner_name,type',
                    'fuelType:id,name',
                    'period:id,name'
                ])
                ->latest('booked_at');

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('from_date')) {
                $query->whereDate('booked_at', '>=', $request->from_date);
            }

            if ($request->filled('to_date')) {
                $query->whereDate('booked_at', '<=', $request->to_date);
            }

            $perPage = $request->input('per_page', 10);

            $bookings = $query->paginate($perPage);

            return $this->paginatedSuccess(
                $bookings->through(fn($booking) => new HistoryBookingResource($booking)),
                'تم استرداد سجل حجوزات المستخدم بنجاح.',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return $this->ExceptionError($e, 'فشل في استرداد سجل الحجوزات.');
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return $this->error('المستخدم غير مصادق عليه.', Response::HTTP_UNAUTHORIZED);
            }

            $booking = Booking::where('id', $id)
                ->where('user_id', $user->id)
                ->with([
                    'station:id,name,location', // إضافة 'location' لتفاصيل الحجز الفردي إذا كانت مهمة
                    'vehicle:id,owner_name,type,plate_number', // إضافة 'plate_number' لتفاصيل الحجز الفردي
                    'fuelType:id,name,price_per_liter,currency', // إضافة تفاصيل الوقود
                    'period:id,name'
                ])
                ->first();

            if (!$booking) {
                return $this->error('الحجز غير موجود أو لا يخص المستخدم المصادق عليه.', Response::HTTP_NOT_FOUND);
            }

            return $this->resource(
                new HistoryBookingResource($booking),
                'تم استرداد تفاصيل الحجز بنجاح.',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return $this->ExceptionError($e, 'فشل في استرداد تفاصيل الحجز.');
        }
    }
}
