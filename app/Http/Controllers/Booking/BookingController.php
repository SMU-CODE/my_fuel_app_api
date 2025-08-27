<?php

namespace App\Http\Controllers\Booking;

use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\BookingRequest;
use App\Models\Booking;
use App\Http\Resources\Booking\BookingResource;
use App\Http\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class BookingController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of the bookings.
     */
    public function index(): JsonResponse
    {
        try {
            // TODO: Apply filtering, pagination, and authorization using laravel/sanctum permissions.
            // Example: if (Auth::user()->tokenCan('view-any-booking')) { ... }
            // Example: $bookings = Booking::where('user_id', Auth::id())->paginate(10);
            $bookings = Booking::with(['user', 'station', 'vehicle', 'fuelType', 'stationDailyInfo', 'period'])->get();

            if ($bookings->isEmpty()) {
                return $this->success(
                    'لا توجد حجوزات حاليًا.',
                    [],
                    Response::HTTP_OK,

                );
            }

            return $this->success(
                'تم استعراض الحجوزات بنجاح.',
                BookingResource::collection($bookings),
                Response::HTTP_OK,
            );
        } catch (Throwable $e) {
            return $this->ExceptionError(
                $e,
                'حدث خطأ أثناء استعراض الحجوزات.',

            );
        }
    }

    /**
     * Store a newly created booking in storage.
     */
    public function store(BookingRequest $request): JsonResponse
    {
        try {
            // TODO: Authorize user via laravel/sanctum, e.g., Auth::user()->tokenCan('create-booking')
            // TODO: Ensure `user_id` in request matches authenticated user's ID or if admin, allow any user_id.
            // TODO: Implement logic for 'ForFriend' type, like sending an SMS for confirmation.

            $booking = Booking::create($request->validated());
            $booking->load(['user', 'station', 'vehicle', 'fuelType', 'stationDailyInfo', 'period']); // Load relations for response

            return $this->success(
                'تمت إضافة الحجز بنجاح.',
                new BookingResource($booking),

            );
        } catch (Throwable $e) {
            return $this->ExceptionError(
                $e,
                'فشل إضافة الحجز.',

            );
        }
    }

    /**
     * Display the specified booking.
     */
    public function show(Booking $booking): JsonResponse
    {
        try {
            // TODO: Authorize user via laravel/sanctum, e.g., Auth::user()->tokenCan('view-booking', $booking)
            // TODO: Ensure regular users can only view their own bookings.

            $booking->load(['user', 'station', 'vehicle', 'fuelType', 'stationDailyInfo', 'period']);

            return $this->success(
                'تم استعراض تفاصيل الحجز بنجاح.',
                new BookingResource($booking),
                Response::HTTP_OK,
            );
        } catch (Throwable $e) {
            return $this->ExceptionError(
                $e,
                'فشل في استعراض تفاصيل الحجز.',

            );
        }
    }

    /**
     * Update the specified booking in storage.
     */
    public function update(BookingRequest $request, Booking $booking): JsonResponse
    {
        try {
            // TODO: Authorize user via laravel/sanctum, e.g., Auth::user()->tokenCan('update-booking', $booking)
            // TODO: Restrict updates based on booking status (e.g., cannot update 'Completed' or 'Cancelled' bookings).
            // TODO: Prevent users from changing other users' bookings unless they are an admin.

            $booking->update($request->validated());
            $booking->load(['user', 'station', 'vehicle', 'fuelType', 'stationDailyInfo', 'period']); // Load relations for response

            return $this->success(
                'تم تحديث الحجز بنجاح.',
                new BookingResource($booking),
                Response::HTTP_OK,
                []
            );
        } catch (Throwable $e) {
            return $this->ExceptionError(
                $e,
                'فشل في تحديث الحجز.',

            );
        }
    }

    /**
     * Remove the specified booking from storage.
     */
    public function destroy(Booking $booking): JsonResponse
    {
        try {
            // TODO: Authorize user via laravel/sanctum, e.g., Auth::user()->tokenCan('delete-booking', $booking)
            // TODO: Implement soft delete logic if needed (Laravel's SoftDeletes trait handles this by setting deleted_at).

            $booking->delete(); // This will soft delete if SoftDeletes trait is used

            return $this->success(
                'تم حذف الحجز بنجاح.',
                null,
                Response::HTTP_OK,
            );
        } catch (Throwable $e) {
            return $this->ExceptionError(
                $e,
                'فشل في حذف الحجز.',

            );
        }
    }
}
