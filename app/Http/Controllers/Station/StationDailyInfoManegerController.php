<?php

namespace App\Http\Controllers\Station;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\StationDailyInfo;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\Station\AddNewStationDailyInfoRequest;
use App\Http\Requests\Station\UpdateStationDailyInfoRequest;
use App\Http\Resources\Station\StationDailyInfoResource;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Database\QueryException;
use Exception;

class StationDailyInfoManegerController extends Controller
{
    use ApiResponse;

    /**
     * عرض جميع معلومات المحطات اليومية.
     */
    public function index(): JsonResponse
    {
        try {
            $dailyInfos = StationDailyInfo::with(['station', 'fuelType'])->get();
            return $this->success('تم استعراض بيانات اليومية للمحطات بنجاح.', StationDailyInfoResource::collection($dailyInfos));
        } catch (Exception $e) {
            return $this->exceptionError($e, 'فشل في استعراض البيانات اليومية للمحطات. يرجى المحاولة لاحقاً.');
        }
    }

    /**
     * عرض تفاصيل معلومات محطة يومية محددة.
     */
    public function show(int $id): JsonResponse
    {
        try {
            $stationDailyInfo = StationDailyInfo::with(['station', 'fuelType'])->find($id);

            if (!$stationDailyInfo) {
                return $this->error('البيانات اليومية للمحطة غير موجودة.', Response::HTTP_NOT_FOUND);
            }

            return $this->success('تم استعراض تفاصيل البيانات اليومية للمحطة بنجاح.', new StationDailyInfoResource($stationDailyInfo));
        } catch (Exception $e) {
            return $this->exceptionError($e, 'فشل في استعراض تفاصيل البيانات اليومية للمحطة. يرجى المحاولة لاحقاً.');
        }
    }

    /**
     * تخزين معلومات يومية جديدة للمحطة.
     */
    public function store(AddNewStationDailyInfoRequest $request): JsonResponse
    {
        try {
            $dailyInfo = StationDailyInfo::create($request->validated());
            return $this->success('تمت إضافة بيانات اليومية للمحطة بنجاح.', new StationDailyInfoResource($dailyInfo), Response::HTTP_CREATED);
        } catch (QueryException $e) {
            // التحقق من تكرار القيد الفريد (station_id, info_date, fuel_type_id)
            if ($e->getCode() === '23000') {
                return $this->error('لا يمكن إضافة بيانات يومية لنفس المحطة ونوع الوقود والتاريخ مرة أخرى.', Response::HTTP_CONFLICT);
            }
            return $this->exceptionError($e, 'فشل في إضافة البيانات اليومية للمحطة بسبب مشكلة في قاعدة البيانات. يرجى المحاولة لاحقاً.');
        } catch (Exception $e) {
            return $this->exceptionError($e, 'فشل في إضافة البيانات اليومية للمحطة. يرجى المحاولة لاحقاً.');
        }
    }

    /**
     * تحديث معلومات محطة يومية موجودة.
     */
    public function update(UpdateStationDailyInfoRequest $request, int $id): JsonResponse
    {
        try {
            $dailyInfo = StationDailyInfo::find($id);

            if (!$dailyInfo) {
                return $this->error('البيانات اليومية للمحطة غير موجودة.', Response::HTTP_NOT_FOUND);
            }

            $dailyInfo->update($request->validated());
            return $this->success('تم تحديث بيانات اليومية للمحطة بنجاح.', new StationDailyInfoResource($dailyInfo));
        } catch (QueryException $e) {
            // التحقق من تكرار القيد الفريد بعد التحديث
            if ($e->getCode() === '23000') {
                return $this->error('لا يمكن تحديث البيانات اليومية لوجود تعارض مع بيانات أخرى (محطة، تاريخ، نوع وقود).', Response::HTTP_CONFLICT);
            }
            return $this->exceptionError($e, 'فشل في تحديث البيانات اليومية للمحطة بسبب مشكلة في قاعدة البيانات. يرجى المحاولة لاحقاً.');
        } catch (Exception $e) {
            return $this->exceptionError($e, 'فشل في تحديث البيانات اليومية للمحطة. يرجى المحاولة لاحقاً.');
        }
    }

    /**
     * حذف معلومات محطة يومية محددة.
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $dailyInfo = StationDailyInfo::find($id);

            if (!$dailyInfo) {
                return $this->error('البيانات اليومية للمحطة غير موجودة.', Response::HTTP_NOT_FOUND);
            }

            $dailyInfo->delete();
            return $this->success('تم حذف البيانات اليومية للمحطة بنجاح.', null, Response::HTTP_NO_CONTENT);
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                return $this->error('لا يمكن حذف البيانات اليومية للمحطة لارتباطها بسجلات أخرى (مثل الحجوزات). يرجى حذف السجلات المرتبطة أولاً.', Response::HTTP_CONFLICT);
            }
            return $this->exceptionError($e, 'فشل في حذف البيانات اليومية للمحطة بسبب مشكلة في قاعدة البيانات. يرجى المحاولة لاحقاً.');
        } catch (Exception $e) {
            return $this->exceptionError($e, 'فشل في حذف البيانات اليومية للمحطة. يرجى المحاولة لاحقاً.');
        }
    }
}
