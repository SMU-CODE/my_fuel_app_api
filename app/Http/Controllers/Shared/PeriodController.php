<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shared\PeriodRequest;
use App\Models\Period;
use App\Http\Resources\Shared\PeriodResource;
use App\Http\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth; // For authorization checks
use Symfony\Component\HttpFoundation\Response; // HTTP status codes
use Throwable; // For catching general exceptions

class PeriodController extends Controller
{
    use ApiResponse;

    public function periodsDropdown(): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return $this->error('المستخدم غير مصادق عليه.', Response::HTTP_UNAUTHORIZED);
            }

            $periods = Period::where('is_active', true)
                ->select('id', 'name')
                ->get();

            return $this->success(
                'تم جلب قائمة الفترات الزمنية بنجاح.',
                $periods
            );
        } catch (Throwable $e) {
            return $this->ExceptionError(
                $e,
                'فشل جلب قائمة الفترات الزمنية.'
            );
        }
    }


    public function index(): JsonResponse
    {
        try {
            // TODO: Implement authorization using laravel/sanctum permissions.
            // Example: if (!Auth::user()->tokenCan('view-any-period')) { abort(403, 'غير مصرح لك بمشاهدة الفترات.'); }
            // TODO: Add filtering (e.g., by 'is_active') or pagination if the dataset is large.

            $periods = Period::all(); // Retrieve all period records

            if ($periods->isEmpty()) {
                return $this->success(
                    'لا توجد فترات زمنية حاليًا.',

                );
            }

            return $this->success(
                'تم استعراض الفترات الزمنية بنجاح.',
                PeriodResource::collection($periods),

            );
        } catch (Throwable $e) {
            // Catch any unexpected exceptions during the operation
            return $this->ExceptionError(
                $e,
                'حدث خطأ أثناء استعراض الفترات الزمنية.',
            );
        }
    }

    /**
     * Store a newly created period in storage.
     */
    public function store(PeriodRequest $request): JsonResponse
    {
        try {
            // TODO: Authorize user via laravel/sanctum.
            // Example: if (!Auth::user()->tokenCan('create-period')) { abort(403, 'غير مصرح لك بإنشاء فترات.'); }
            // Typically, only administrative roles should have this permission.

            $period = Period::create($request->validated()); // Create a new period from validated data

            return $this->success(
                'تمت إضافة الفترة الزمنية بنجاح.',
                new PeriodResource($period), // Transform the created period using its resource

            );
        } catch (Throwable $e) {
            return $this->ExceptionError(
                $e,
                'فشل إضافة الفترة الزمنية.',

            );
        }
    }

    /**
     * Display the specified period.
     */
    public function show(Period $period): JsonResponse
    {
        try {
            // TODO: Authorize user via laravel/sanctum.
            // Example: if (!Auth::user()->tokenCan('view-period')) { abort(403, 'غير مصرح لك بمشاهدة هذه الفترة.'); }
            // The policy `PeriodPolicy` (if you create one) would also be a good place for this.

            return $this->success(
                'تم استعراض تفاصيل الفترة الزمنية بنجاح.',
                new PeriodResource($period), // Transform the retrieved period using its resource
            );
        } catch (Throwable $e) {

            return $this->ExceptionError(
                $e,
                'فشل في استعراض تفاصيل الفترة الزمنية.',

            );
        }
    }

    /**
     * Update the specified period in storage.
     */
    public function update(PeriodRequest $request, Period $period): JsonResponse
    {
        try {
            // TODO: Authorize user via laravel/sanctum.
            // Example: if (!Auth::user()->tokenCan('update-period')) { abort(403, 'غير مصرح لك بتحديث الفترات.'); }
            // Only administrative roles should typically update period definitions.

            $period->update($request->validated()); // Update the period with validated data

            return $this->success(
                'تم تحديث الفترة الزمنية بنجاح.',
                new PeriodResource($period), // Transform the updated period using its resource
            );
        } catch (Throwable $e) {
            return $this->ExceptionError(
                $e,
                'فشل في تحديث الفترة الزمنية.',

            );
        }
    }

    /**
     * Remove the specified period from storage.
     */
    public function destroy(Period $period): JsonResponse
    {
        try {
            // TODO: Authorize user via laravel/sanctum.
            // Example: if (!Auth::user()->tokenCan('delete-period')) { abort(403, 'غير مصرح لك بحذف الفترات.'); }
            // TODO: Consider implementing soft deletes if you need to retain historical data for periods.
            // If SoftDeletes trait is used on the Period model, this will perform a soft delete.
            // TODO: Add logic to prevent deletion if the period is currently referenced by active bookings.

            $period->delete(); // Delete the period record

            return $this->success(
                'تم حذف الفترة الزمنية بنجاح.',

            );
        } catch (Throwable $e) {
            return $this->ExceptionError(
                $e,
                'فشل في حذف الفترة الزمنية.',

            );
        }
    }
}
