<?php

namespace App\Http\Controllers\Vehicle;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\Vehicle;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Throwable;
use App\Exceptions\MyException;
use App\Helpers\RequestsHelper;
use App\Http\Requests\Vehicle\StoreVehicleRequest;
use App\Http\Requests\Vehicle\UpdateVehicleRequest;

class VehicleManegerController extends Controller
{
    use ApiResponse;

    /**
     * Store a newly created vehicle in storage.
     *
     * @param VehicleRequest $request
     * @return JsonResponse
     */
    public function store(StoreVehicleRequest $request): JsonResponse
    {
        try {
            // TODO: Implement authorization check (e.g., only admins can add vehicles)
            /*
            if (!Auth::user()->can('create-vehicle')) {
                return $this->error('ليس لديك صلاحية لإضافة مركبة.', Response::HTTP_FORBIDDEN);
            }
            */

            // Validate and normalize the Yemeni phone number
            $ownerPhone = RequestsHelper::validateAndNormalizeYemeniPhoneNumber($request->owner_phone);

            // Create vehicle with validated data and normalized phone number
            $vehicleData = $request->validated();
            $vehicleData['owner_phone'] = $ownerPhone; // Override with the normalized number

            $vehicle = Vehicle::create($vehicleData);

            return $this->success(
                'تمت إضافة المركبة بنجاح.',
                $vehicle,
                Response::HTTP_CREATED // Use 201 for successful creation
            );
        } catch (MyException $e) {
            // Catch custom MyException and use the dedicated handler
            return $this->myExceptionError($e);
        } catch (Throwable $e) {
            // Catch any other general exceptions
            return $this->ExceptionError(
                $e,
                'فشل إضافة المركبة.',
                // Use 500 for general server errors
            );
        }
    }

    /**
     * Update the specified vehicle in storage.
     *
     * @param VehicleRequest $request
     * @param Vehicle $id
     * @return JsonResponse
     */
    public function update(UpdateVehicleRequest $request, Vehicle $id): JsonResponse
    {
        try {
            // TODO: Implement authorization check (e.g., only admins or owner can update vehicle)
            /*
            if (!Auth::user()->can('update-vehicle', $id)) {
                return $this->error('ليس لديك صلاحية لتعديل هذه المركبة.', Response::HTTP_FORBIDDEN);
            }
            */

            // Validate and normalize the Yemeni phone number if it's being updated
            $vehicleData = $request->validated();

            if (isset($vehicleData['owner_phone'])) {
                $ownerPhone = RequestsHelper::validateAndNormalizeYemeniPhoneNumber($vehicleData['owner_phone']);
                $vehicleData['owner_phone'] = $ownerPhone;
            }

            $id->update($vehicleData);

            return $this->success(
                'تم تحديث معلومات المركبة بنجاح.',

            );
        } catch (MyException $e) {
            return $this->myExceptionError($e);
        } catch (Throwable $e) {
            return $this->ExceptionError(
                $e,
                'فشل تحديث معلومات المركبة.',

            );
        }
    }


    public function destroy(Vehicle $id): JsonResponse
    {
        try {
            // TODO: Implement authorization check (e.g., only admins can delete vehicles)
            if (!Auth::user()->can('delete-vehicle', $id)) {
                return $this->error(
                    'ليس لديك صلاحية لحذف هذه المركبة.',
                    Response::HTTP_FORBIDDEN
                );
            }

            $id->delete();

            return $this->success(
                'تم حذف المركبة بنجاح.',
                null, // No data needed for a successful deletion
                Response::HTTP_NO_CONTENT // Use 204 for successful deletion with no content
            );
        } catch (MyException $e) {
            return $this->myExceptionError($e);
        } catch (Throwable $e) {
            return $this->ExceptionError(
                $e,
                'فشل حذف المركبة.',

            );
        }
    }
}
