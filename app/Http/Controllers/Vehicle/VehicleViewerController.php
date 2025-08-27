<?php

namespace App\Http\Controllers\Vehicle;

use App\Exceptions\MyException;
use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\Vehicle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class VehicleViewerController extends Controller
{
    use ApiResponse;




    public function getUserVehiclesWithDetails(): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return $this->error('المستخدم غير مصادق عليه.', Response::HTTP_UNAUTHORIZED);
            }

            $linkedVehicles = $user->userVehicles()->with(['vehicle' => function ($query) {
                $query->select(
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
                );
            }])->get();

            $vehicles = $linkedVehicles->map(function ($userVehicle) {
                $vehicle = $userVehicle->vehicle;

                if (!$vehicle) {
                    return null;
                }

                //  canBook
                $lastRefuelDate = $vehicle->last_refuel_date
                    ? \Carbon\Carbon::parse($vehicle->last_refuel_date)
                    : null;

                if (!$lastRefuelDate) {
                    // لا يوجد تاريخ تعبئة → جاهزة للحجز
                    $vehicle->canBook = true;
                } else {
                     $limitDate = $lastRefuelDate->copy()->addDays(5);
                    $vehicle->canBook = now()->greaterThanOrEqualTo($limitDate);
                }

                return $vehicle;
            })->filter()->values();

            if ($vehicles->isEmpty()) {
                return $this->error('لا يوجد مركبات مرتبطة.', Response::HTTP_NOT_FOUND);
            }

            return $this->success(
                'تم جلب جميع المركبات المرتبطة بنجاح.',
                $vehicles,
                Response::HTTP_OK
            );
        } catch (Throwable $e) {
            return $this->ExceptionError(
                $e,
                'فشل جلب جميع المركبات المرتبطة.'
            );
        }
    }





    public function getUserVehiclesDropdown(): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return $this->error('المستخدم غير مصادق عليه.', Response::HTTP_UNAUTHORIZED,);
            }

            // Eager load the related vehicle details, filtering for active vehicles only
            $linkedVehicles = $user->userVehicles()->whereHas('vehicle', function ($query) {
                $query->where('is_active', true); // Only active vehicles
            })->with(['vehicle' => function ($query) {
                // Explicitly select only the required fields for dropdown
                $query->select('id', 'qr_code', 'owner_name', 'type');
            }])->get();

            // Map to the desired dropdown format
            $dropdownList = $linkedVehicles->map(function ($userVehicle) {
                $vehicle = $userVehicle->vehicle;
                if ($vehicle) {
                    return [
                        'vehicle_id' => $vehicle->id,
                        'qr_code' => $vehicle->qr_code,
                        'vehicle_details' => $vehicle->type . ' / ' . $vehicle->owner_name,
                    ];
                }
                return null; // In case a vehicle relationship somehow returns null
            })->filter()->values(); // Filter out nulls and re-index the collection

            return $this->success(
                'تم جلب قائمة المركبات المرتبطة (النشطة) بنجاح.',
                $dropdownList,

            );
        } catch (Throwable $e) {
            return $this->ExceptionError(
                $e,
                'فشل جلب قائمة المركبات المرتبطة (النشطة).',

            );
        }
    }
}
