<?php

namespace App\Http\Controllers\Station;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\Station;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;

class StationsViewerController extends Controller
{
    use ApiResponse;

    public function indexForDropdown(): JsonResponse
    {
        try {
            $stations = Station::select('id', 'name')->where('is_active', true)->get();

            $stations->each(function ($station) {
                $station->setHidden(['image', 'image_url']);
            });

            if ($stations->isEmpty()) {
                return $this->error('لا توجد محطات متاحة حاليًا.', Response::HTTP_NOT_FOUND);
            }

            return $this->success(
                'تم استعراض قائمة المحطات بنجاح.',
                $stations
            );
        } catch (\Exception $e) {
            return $this->exceptionError($e, 'فشل في استعراض قائمة المحطات. يرجى المحاولة لاحقاً.');
        }
    }

    public function getAllStationsDailyInfoForDate(Request $request): JsonResponse
    {
        try {
            $date = $request->input('date') ? Carbon::parse($request->input('date'))->toDateString() : Carbon::today()->toDateString();

            $stationsWithDailyInfo = Station::whereHas('stationDailyInfos', function ($query) use ($date) {
                $query->whereDate('info_date', $date);
            })
                ->with([
                    'stationDailyInfos' => function ($query) use ($date) {
                        $query->whereDate('info_date', $date)
                            ->with([
                                'fuelType',
                                'bookings' => function ($bookingQuery) {
                                    // نختار الأعمدة الضرورية فقط للحسابات
                                    $bookingQuery->select(
                                        'id',
                                        'station_daily_info_id',
                                        'type',
                                        'status',
                                        'payment_method',
                                        'fuel_amount',
                                        'total_price'
                                    );
                                }
                            ]);
                    }
                ])
                ->select('id', 'name', 'location', 'image', 'is_active')
                ->where('is_active', true)
                ->get();

            if ($stationsWithDailyInfo->isEmpty()) {
                return $this->error('لا توجد محطات متاحة بمعلومات يومية أو حجوزات للتاريخ المحدد.', Response::HTTP_NOT_FOUND);
            }

            $formattedStationsData = $stationsWithDailyInfo->map(function ($station) {
                return $station->stationDailyInfos->map(function ($dailyInfo) use ($station) {
                    // --- حسابات التقارير المباشرة ---

                    // تقارير حالات الحجوزات
                    $pendingBookingsCount = $dailyInfo->bookings->where('status', 'Pending')->count();
                    $confirmedBookingsCount = $dailyInfo->bookings->where('status', 'Confirmed')->count();
                    $completedBookingsCount = $dailyInfo->bookings->where('status', 'Completed')->count();
                    $cancelledBookingsCount = $dailyInfo->bookings->where('status', 'Cancelled')->count();

                    // تقارير أنواع الحجوزات
                    $directBookingsCount = $dailyInfo->bookings->where('type', 'Direct')->count();
                    $forFriendBookingsCount = $dailyInfo->bookings->where('type', 'ForFriend')->count();
                    $otherBookingsCount = $dailyInfo->bookings->where('type', 'Other')->count();

                    // تقارير طرق الدفع
                    $cashBookingsCount = $dailyInfo->bookings->where('payment_method', 'cash')->count();
                    $creditCardBookingsCount = $dailyInfo->bookings->where('payment_method', 'credit_card')->count();
                    $mobilePaymentBookingsCount = $dailyInfo->bookings->where('payment_method', 'mobile_payment')->count();


                    // --- تلخيصات مصفوفة (لم تتغير عن السابق) ---
                    $bookingsByTypeSummary = $dailyInfo->bookings->groupBy('type')->map(function ($group, $type) {
                        return [
                            'booking_type' => $type,
                            'count' => $group->count(),
                            'total_fuel_amount' => (float) $group->sum('fuel_amount'),
                            'total_price' => (float) $group->sum('total_price'),
                        ];
                    })->values()->all();

                    $bookingsByStatusSummary = $dailyInfo->bookings->groupBy('status')->map(function ($group, $status) {
                        return [
                            'status' => $status,
                            'count' => $group->count(),
                            'total_fuel_amount' => (float) $group->sum('fuel_amount'),
                            'total_price' => (float) $group->sum('total_price'),
                        ];
                    })->values()->all();

                    // الهيكل المسطح لكل عنصر
                    return [
                        'station_id' => $station->id,
                        'station_name' => $station->name,
                        'station_location' => $station->location,
                        'station_image_url' => $station->image_url,
                        'station_is_active' => $station->is_active,
                        'daily_info_id' => $dailyInfo->id,
                        'daily_info_fuel_type_name' => $dailyInfo->fuelType ? $dailyInfo->fuelType->name : null,
                        'daily_info_total_bookings_from_db' => $dailyInfo->max_bookings,
                        'daily_info_shipped_amount' => (float) $dailyInfo->shipped_amount,
                        'daily_info_received_amount' => (float) $dailyInfo->received_amount,
                        'daily_info_remaining_amount' => (float) $dailyInfo->remaining_amount,
                        'daily_info_expected_shipment' => (float) $dailyInfo->expected_shipment,
                        'daily_info_status' => $dailyInfo->status,
                        'daily_info_notes' => $dailyInfo->notes,
                        'daily_info_date' => $dailyInfo->info_date->toDateString(),
                        'daily_info_last_updated_at' => $dailyInfo->updated_at,

                        // التقارير المباشرة لحالات الحجوزات
                        'total_bookings_count' => $dailyInfo->bookings->count(),
                        'pending_bookings_count' => $pendingBookingsCount,
                        'confirmed_bookings_count' => $confirmedBookingsCount,
                        'completed_bookings_count' => $completedBookingsCount,
                        'cancelled_bookings_count' => $cancelledBookingsCount,

                        // التقارير المباشرة لأنواع الحجوزات
                        'direct_bookings_count' => $directBookingsCount,
                        'for_friend_bookings_count' => $forFriendBookingsCount,
                        'other_bookings_count' => $otherBookingsCount,

                        // التقارير المباشرة لطرق الدفع
                        'cash_bookings_count' => $cashBookingsCount,
                        'credit_card_bookings_count' => $creditCardBookingsCount,
                        'mobile_payment_bookings_count' => $mobilePaymentBookingsCount,

                        // الملخصات الأخرى (مصفوفات غير متداخلة)
                        'bookings_summary_by_type' => $bookingsByTypeSummary,
                        'bookings_summary_by_status' => $bookingsByStatusSummary,
                    ];
                });
            })->flatten(1);

            return $this->success('تم استعراض معلومات المحطات اليومية مع التقارير المباشرة وملخصات الحجوزات بنجاح.', $formattedStationsData);
        } catch (\Exception $e) {
            return $this->exceptionError($e, 'فشل في استعراض معلومات المحطات اليومية. يرجى المحاولة لاحقاً.');
        }
    }

    public function StationsDailyInfoForUser(): JsonResponse
    {
        try {
            $date = now()->format('Y-m-d');

            $stations = Station::query()
                ->whereHas('stationDailyInfos', fn($q) => $q->whereDate('info_date', $date))
                ->with(['stationDailyInfos' => function ($q) use ($date) {
                    $q->whereDate('info_date', $date)
                        ->with(['fuelType', 'bookings' => fn($bq) => $bq->select(
                            'id',
                            'station_daily_info_id',
                            'type',
                            'status',
                            'payment_method',
                            'fuel_amount',
                            'total_price'
                        )]);
                }])
                ->select('id', 'name', 'location', 'image', 'is_active')
                ->where('is_active', true)
                ->get();

            if ($stations->isEmpty()) {
                return $this->error("لا توجد محطات متاحة لهذا اليوم: $date");
            }

            $responseData = $stations->flatMap(function ($station) {
                return $station->stationDailyInfos->map(function ($dailyInfo) use ($station) {
                    $bookings = $dailyInfo->bookings;

                    $statusCounts = [
                        'pending' => $bookings->where('status', 'Pending')->count(),
                        'confirmed' => $bookings->where('status', 'Confirmed')->count(),
                        'completed' => $bookings->where('status', 'Completed')->count(),
                        'cancelled' => $bookings->where('status', 'Cancelled')->count(),
                    ];

                    return [
                        'station' => [
                            'id' => $station->id,
                            'name' => $station->name,
                            'location' => $station->location,
                            'image_url' => $station->image_url,
                            'is_active' => $station->is_active,
                        ],
                        'daily_info' => [
                            'id' => $dailyInfo->id,
                            'fuel_type' => $dailyInfo->fuelType?->name,
                            'shipped_amount' => (float)$dailyInfo->shipped_amount,
                            'received_amount' => (float)$dailyInfo->received_amount,
                            'remaining_amount' => (float)$dailyInfo->remaining_amount,
                            'expected_shipment' => (float)$dailyInfo->expected_shipment,
                            'status' => $dailyInfo->status,
                            'notes' => $dailyInfo->notes,
                            'date' => $dailyInfo->info_date->toDateString(),
                            'updated_at' => $dailyInfo->updated_at ?? $dailyInfo->info_date,
                            'max_bookings' => $dailyInfo->max_bookings,

                        ],
                        'bookings' => [
                            'total' => $dailyInfo->max_bookings,
                            'count' => $bookings->count(),
                            'status_counts' => $statusCounts,
                        ]
                    ];
                });
            });

            return $this->success('تم استرجاع البيانات بنجاح', $responseData);
        } catch (\Exception $e) {
            return $this->exceptionError($e, 'فشل في استعراض معلومات المحطات اليومية');
        }
    }
}
