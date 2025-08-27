<?php

namespace App\Filament\Admin\Widgets\Best;

use App\Models\Booking;
use App\Models\Station;
use Illuminate\Support\Carbon;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Contracts\Support\Htmlable;

class BookingStatusChart extends ApexChartWidget
{
    protected static ?string $chartId = 'bookingStatusChart';
    protected static ?string $heading = 'نظرة عامة على حالة الحجوزات';
    protected static ?string $pollingInterval = '30s';
    public ?string $filter = 'today';

    protected function getFilters(): ?array
    {
        return [
            'today' => 'اليوم',
            'last_week' => 'آخر أسبوع',
            'last_month' => 'آخر شهر',
            'last_6_months' => 'آخر 6 أشهر',
        ];
    }

    protected function getHeading(): string|Htmlable|null
    {
        $period = match ($this->filter) {
            'today' => 'لليوم',
            'last_week' => 'لآخر أسبوع',
            'last_month' => 'لآخر شهر',
            'last_6_months' => 'لآخر 6 أشهر',
            default => 'لليوم'
        };

        // Fetch station name from cache to avoid redundant queries
        $stations = Cache::get('active_stations', collect());
        $stationToDisplay = $stations->first(fn($station) => $station->id === $this->getStationToDisplayId());

        if (!$stationToDisplay) {
            return "نظرة عامة على حالة الحجوزات";
        }

        return "توزيع حالة الحجوزات لمحطة: {$stationToDisplay->name} {$period}";
    }

    protected function getStationToDisplayId(): ?int
    {
        $stations = Cache::remember('active_stations', 600, function () {
            return Station::active()->get();
        });

        if ($stations->isEmpty()) {
            return null;
        }

        // Dynamically select a station to display every minute
        $stationIndex = now()->minute % $stations->count();
        return $stations[$stationIndex]->id;
    }

    protected function getOptions(): array
    {
        $stationId = $this->getStationToDisplayId();

        if (is_null($stationId)) {
            return $this->noDataChartOptions('لا توجد محطات نشطة');
        }

        $startDate = match ($this->filter) {
            'last_week' => Carbon::now()->subWeek(),
            'last_month' => Carbon::now()->subMonth(),
            'last_6_months' => Carbon::now()->subMonths(6),
            default => Carbon::today(),
        };

        $cacheKey = "station_bookings_by_status.{$stationId}.{$this->filter}";
        $bookings = Cache::remember($cacheKey, 300, function () use ($stationId, $startDate) {
            return Booking::where('station_id', $stationId)
                ->where('created_at', '>=', $startDate)
                ->select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->get();
        });

        $totalBookings = $bookings->sum('count');

        if ($totalBookings === 0) {
            return $this->noDataChartOptions('لا توجد حجوزات');
        }

        $seriesData = [
            $bookings->firstWhere('status', 'Pending')['count'] ?? 0,
            $bookings->firstWhere('status', 'Confirmed')['count'] ?? 0,
            $bookings->firstWhere('status', 'Completed')['count'] ?? 0,
            $bookings->firstWhere('status', 'Cancelled')['count'] ?? 0,
        ];

        $labels = [
            'معلقة',
            'مؤكدة',
            'مكتملة',
            'ملغاة',
        ];

        return [
            'chart' => [
                'type' => 'donut',
                'height' => 350,
            ],
            'series' => $seriesData,
            'labels' => $labels,
            'colors' => ['#FBBF24', '#10B981', '#3B82F6', '#EF4444'], // Yellow, Green, Blue, Red
            'dataLabels' => [
                'enabled' => true,
                'style' => [
                    'fontFamily' => 'Tajawal, sans-serif',
                ],
                'formatter' => 'function (val, opts) {
                    return opts.w.config.labels[opts.seriesIndex] + ": " + opts.w.config.series[opts.seriesIndex];
                }',
            ],
            'tooltip' => [
                'enabled' => true,
                'y' => [
                    'formatter' => 'function(val) { return val + " حجز" }',
                ],
                'style' => [
                    'fontFamily' => 'Tajawal, sans-serif',
                ],
            ],
            'stroke' => [
                'width' => 0,
            ],
            'legend' => [
                'show' => false, // Hide default legend to use custom total label
            ],
            'plotOptions' => [
                'pie' => [
                    'donut' => [
                        'size' => '65%',
                        'labels' => [
                            'show' => true,
                            'name' => [
                                'show' => true,
                                'fontFamily' => 'Tajawal, sans-serif',
                                'fontSize' => '16px',
                            ],
                            'value' => [
                                'show' => true,
                                'fontFamily' => 'Tajawal, sans-serif',
                                'fontSize' => '24px',
                            ],
                            'total' => [
                                'show' => true,
                                'label' => 'الإجمالي',
                                'formatter' => 'function (w) {
                                    return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                }',
                                'fontFamily' => 'Tajawal, sans-serif',
                                'fontSize' => '16px',
                            ]
                        ]
                    ]
                ]
            ],
        ];
    }

    private function noDataChartOptions(string $message): array
    {
        return [
            'chart' => [
                'type' => 'donut',
                'height' => 350,
            ],
            'series' => [1],
            'labels' => [$message],
            'colors' => ['#9ca3af'],
            'plotOptions' => [
                'pie' => [
                    'donut' => [
                        'labels' => [
                            'show' => true,
                            'total' => [
                                'show' => true,
                                'label' => $message,
                                'formatter' => 'function (w) { return "0" }',
                                'fontFamily' => 'Tajawal, sans-serif',
                            ]
                        ]
                    ]
                ]
            ],
        ];
    }
}
