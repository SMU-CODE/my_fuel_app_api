<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Http\Requests\Report\StationDailyInfoReportRequest;
use App\Http\Resources\Report\StationDailyInfoReportResource;
use App\Http\Traits\ApiResponse;
use App\Models\StationDailyInfo;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class StationDailyInfoReportController extends Controller
{
    use ApiResponse;

    public function getStationDailyInfoReports(StationDailyInfoReportRequest $request): JsonResponse
    {
        try {
            $query = StationDailyInfo::query();

            if ($request->has('date')) {
                $query->whereDate('info_date', Carbon::parse($request->input('date'))->toDateString());
            } elseif ($request->has(['month', 'year'])) {
                $query->whereMonth('info_date', $request->input('month'))
                    ->whereYear('info_date', $request->input('year'));
            } elseif ($request->has('year')) {
                $query->whereYear('info_date', $request->input('year'));
            } else {
                $query->whereDate('info_date', Carbon::today()->toDateString());
            }

            $query->with([
                'station:id,name,location,image,is_active',
                'fuelType:id,name',
                'bookings:id,station_daily_info_id,type,status,payment_method,fuel_amount,total_price,booked_at,cancellation_date,completion_date'
            ]);

            $sortBy = $request->input('sort_by');
            $sortOrder = $request->input('sort_order', 'asc');

            if ($sortBy === 'station_name') {
                $query->join('stations', 'station_daily_infos.station_id', '=', 'stations.id')
                    ->orderBy('stations.name', $sortOrder)
                    ->select('station_daily_infos.*');
            } elseif ($sortBy === 'fuel_type_name') {
                $query->join('fuel_types', 'station_daily_infos.fuel_type_id', '=', 'fuel_types.id')
                    ->orderBy('fuel_types.name', $sortOrder)
                    ->select('station_daily_infos.*');
            } elseif ($sortBy) {
                $query->orderBy($sortBy, $sortOrder);
            }

            $perPage = $request->input('per_page', 15);
            $stationDailyInfos = $query->paginate($perPage);

            if ($stationDailyInfos->isEmpty()) {
                return $this->error('لا توجد  متاحة للفترة المحددة.', Response::HTTP_NOT_FOUND);
            }

            return $this->paginatedSuccess(
                $stationDailyInfos,
                'تم استعراض  المحطات اليومية بنجاح.',
                Response::HTTP_OK,
                StationDailyInfoReportResource::class
            );
        } catch (\Exception $e) {
            return $this->exceptionError($e, 'فشل في استعراض  المحطات اليومية. يرجى المحاولة لاحقاً.');
        }
    }
}
