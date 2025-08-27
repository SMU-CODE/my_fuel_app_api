<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Http\Requests\Report\BookingReportRequest;
use App\Http\Traits\ApiResponse;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class BookingReportController extends Controller
{
    use ApiResponse;

    public function __invoke(BookingReportRequest $request): JsonResponse|View
    {
        try {
            $query = Booking::query();

            if ($request->has('start_date')) {
                $query->whereDate('booked_at', '>=', $request->input('start_date'));
            }
            if ($request->has('end_date')) {
                $query->whereDate('booked_at', '<=', $request->input('end_date'));
            }

            if ($request->has('station_ids')) {
                $query->whereIn('station_id', $request->input('station_ids'));
            }
            if ($request->has('fuel_type_ids')) {
                $query->whereIn('fuel_type_id', $request->input('fuel_type_ids'));
            }
            if ($request->has('status')) {
                $query->whereIn('status', $request->input('status'));
            }
            if ($request->has('user_id')) {
                $query->where('user_id', $request->input('user_id'));
            }

            $format = $request->input('format');

            // إذا كان الطلب بصيغة HTML، نقوم بجلب تفاصيل الحجوزات الفردية
            if ($format === 'html') {
                // تأكد من تحميل العلاقات إذا كنت تستخدمها في Blade View (مثل user, station, fuelType)
                $bookings = $query->with(['user', 'station', 'fuelType'])->get();
                return view('reports.bookings_web', compact('bookings'));
            }

            // إذا كان الطلب ليس HTML، نتابع بمنطق التجميع لـ JSON
            $groupBy = $request->input('group_by');
            $reportData = [];

            switch ($groupBy) {
                case 'station':
                    $reportData = $query
                        ->select(
                            'stations.name as group_name',
                            DB::raw('COUNT(bookings.id) as max_bookings'),
                            DB::raw('SUM(bookings.fuel_amount) as total_fuel_amount'),
                            DB::raw('SUM(bookings.total_price) as total_revenue')
                        )
                        ->join('stations', 'bookings.station_id', '=', 'stations.id')
                        ->groupBy('stations.name')
                        ->get();
                    break;
                case 'fuel_type':
                    $reportData = $query
                        ->select(
                            'fuel_types.name as group_name',
                            DB::raw('COUNT(bookings.id) as max_bookings'),
                            DB::raw('SUM(bookings.fuel_amount) as total_fuel_amount'),
                            DB::raw('SUM(bookings.total_price) as total_revenue')
                        )
                        ->join('fuel_types', 'bookings.fuel_type_id', '=', 'fuel_types.id')
                        ->groupBy('fuel_types.name')
                        ->get();
                    break;
                case 'status':
                    $reportData = $query
                        ->select(
                            'bookings.status as group_name',
                            DB::raw('COUNT(bookings.id) as max_bookings'),
                            DB::raw('SUM(bookings.fuel_amount) as total_fuel_amount'),
                            DB::raw('SUM(bookings.total_price) as total_revenue')
                        )
                        ->groupBy('bookings.status')
                        ->get();
                    break;
                case 'user':
                    $reportData = $query
                        ->select(
                            'users.name as group_name',
                            DB::raw('COUNT(bookings.id) as max_bookings'),
                            DB::raw('SUM(bookings.fuel_amount) as total_fuel_amount'),
                            DB::raw('SUM(bookings.total_price) as total_revenue')
                        )
                        ->join('users', 'bookings.user_id', '=', 'users.id')
                        ->groupBy('users.name')
                        ->get();
                    break;
                case 'date':
                    $reportData = $query
                        ->select(
                            DB::raw('DATE(booked_at) as group_name'),
                            DB::raw('COUNT(id) as max_bookings'),
                            DB::raw('SUM(fuel_amount) as total_fuel_amount'),
                            DB::raw('SUM(total_price) as total_revenue')
                        )
                        ->groupBy(DB::raw('DATE(booked_at)'))
                        ->orderBy(DB::raw('DATE(booked_at)'))
                        ->get();
                    break;
                default:
                    $reportData = $query
                        ->select(
                            DB::raw('COUNT(id) as max_bookings'),
                            DB::raw('SUM(fuel_amount) as total_fuel_amount'),
                            DB::raw('SUM(total_price) as total_revenue')
                        )
                        ->first();
                    break;
            }

            return $this->success(
                'تم جلب التقرير بنجاح',
                $reportData,
                Response::HTTP_OK
            );
        } catch (Throwable $e) {
            Log::error("Error generating booking report: " . $e->getMessage(), ['exception' => $e, 'request' => $request->all()]);
            return $this->error(
                'حدث خطأ غير متوقع أثناء جلب التقرير.',
                Response::HTTP_INTERNAL_SERVER_ERROR,
                [],
                $e
            );
        }
    }
}
