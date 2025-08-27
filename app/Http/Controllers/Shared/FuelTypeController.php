<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shared\FuelTypeRequest;
use App\Models\FuelType;
use App\Http\Resources\Shared\FuelTypeResource;
use App\Http\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class FuelTypeController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of the fuel types.
     */
    public function index(): JsonResponse
    {
        try {
            // TODO: Implement authorization using laravel/sanctum permissions.
            // Example: if (!Auth::user()->tokenCan('view-any-fuel-type')) { abort(403, 'غير مصرح لك بمشاهدة أنواع الوقود.'); }
            // TODO: Add filtering (e.g., by 'is_active') or pagination if the dataset is large.

            $fuelTypes = FuelType::all(); // Retrieve all fuel type records

            if ($fuelTypes->isEmpty()) {
                return $this->success(
                    'لا توجد أنواع وقود حاليًا.',
                    [],
                    Response::HTTP_OK, // HTTP 200 OK
                );
            }

            return $this->success(
                'تم استعراض أنواع الوقود بنجاح.',
                FuelTypeResource::collection($fuelTypes)
            );
        } catch (Throwable $e) {

            return $this->ExceptionError(
                $e,
                'حدث خطأ أثناء استعراض أنواع الوقود.',
                200

            );
        }
    }

    /**
     * Store a newly created fuel type in storage.
     */
    public function store(FuelTypeRequest $request): JsonResponse
    {
        try {
            // TODO: Authorize user via laravel/sanctum.
            // Example: if (!Auth::user()->tokenCan('create-fuel-type')) { abort(403, 'غير مصرح لك بإنشاء أنواع وقود.'); }
            // Typically, only administrative roles should have this permission.

            $fuelType = FuelType::create($request->validated()); // Create a new fuel type from validated data

            return $this->success(
                'تمت إضافة نوع الوقود بنجاح.',
                new FuelTypeResource($fuelType), // Transform the created fuel type using its resource

            );
        } catch (Throwable $e) {
            return $this->ExceptionError(
                $e,
                'فشل إضافة نوع الوقود.',
            );
        }
    }

    /**
     * Display the specified fuel type.
     */
    public function show(FuelType $fuelType): JsonResponse
    {
        try {
            // TODO: Authorize user via laravel/sanctum.
            // Example: if (!Auth::user()->tokenCan('view-fuel-type')) { abort(403, 'غير مصرح لك بمشاهدة نوع الوقود هذا.'); }
            // The policy `FuelTypePolicy` (if you create one) would also be a good place for this.

            return $this->success(
                'تم استعراض تفاصيل نوع الوقود بنجاح.',
                new FuelTypeResource($fuelType), // Transform the retrieved fuel type using its resource
                Response::HTTP_OK, // HTTP 200 OK
            );
        } catch (Throwable $e) {
            // The $fuelType parameter will automatically trigger a 404 if not found,
            // but a generic catch block is good for other unexpected errors.
            return $this->error(
                'فشل في استعراض تفاصيل نوع الوقود.',
                Response::HTTP_INTERNAL_SERVER_ERROR, // HTTP 500 Internal Server Error (if not 404)
                ['dev_msg' => 'failed_to_retrieve_fuel_type: ' . $e->getMessage()],
                $e
            );
        }
    }

    /**
     * Update the specified fuel type in storage.
     */
    public function update(FuelTypeRequest $request, FuelType $fuelType): JsonResponse
    {
        try {
            // TODO: Authorize user via laravel/sanctum.
            // Example: if (!Auth::user()->tokenCan('update-fuel-type')) { abort(403, 'غير مصرح لك بتحديث أنواع الوقود.'); }
            // Only administrative roles should typically update fuel type definitions.

            $fuelType->update($request->validated()); // Update the fuel type with validated data

            return $this->success(
                'تم تحديث نوع الوقود بنجاح.',
                new FuelTypeResource($fuelType), // Transform the updated fuel type using its resource
                Response::HTTP_OK, // HTTP 200 OK
            );
        } catch (Throwable $e) {
            return $this->error(
                'فشل في تحديث نوع الوقود.',
                Response::HTTP_INTERNAL_SERVER_ERROR, // HTTP 500 Internal Server Error
                ['dev_msg' => 'fuel_type_update_failure: ' . $e->getMessage()],
                $e
            );
        }
    }

    /**
     * Remove the specified fuel type from storage.
     */
    public function destroy(FuelType $fuelType): JsonResponse
    {
        try {
            // TODO: Authorize user via laravel/sanctum.
            // Example: if (!Auth::user()->tokenCan('delete-fuel-type')) { abort(403, 'غير مصرح لك بحذف أنواع الوقود.'); }
            // TODO: Implement checks to prevent deletion if this fuel type is referenced by existing bookings, vehicles, or daily station infos.
            // Consider soft deletes if you need to retain historical data.

            $fuelType->delete(); // Delete the fuel type record

            return $this->success(
                'تم حذف نوع الوقود بنجاح.',
                null, // No data returned for a successful deletion
                Response::HTTP_OK, // HTTP 200 OK
            );
        } catch (Throwable $e) {
            return $this->error(
                'فشل في حذف نوع الوقود.',
                Response::HTTP_INTERNAL_SERVER_ERROR, // HTTP 500 Internal Server Error
                ['dev_msg' => 'fuel_type_deletion_failure: ' . $e->getMessage()],
                $e
            );
        }
    }
}
