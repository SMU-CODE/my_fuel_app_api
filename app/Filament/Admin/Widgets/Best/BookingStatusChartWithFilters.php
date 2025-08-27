<?php

namespace App\Filament\Admin\Widgets\Best;

use App\Models\Booking;
use App\Models\Station;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class BookingStatusChartWithFilters extends ApexChartWidget
{
    protected static ?string $heading = 'نظرة عامة على الحجوزات';
    protected static ?string $pollingInterval = '600s';
    
    public ?string $filter = 'all_stations';

    protected function getOptions(): array
    {
        $query = Booking::query();

        if ($this->filter !== 'all_stations') {
            $query->where('station_id', $this->filter);
        }

        // Cache the result of the single, optimized query
        $cacheKey = 'booking_stats_chart_' . $this->filter;
        $statusCounts = Cache::remember($cacheKey, 600, function () use ($query) {
            return $query->select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->pluck('count', 'status');
        });

        $stats = [
            'pending' => $statusCounts->get('Pending', 0),
            'confirmed' => $statusCounts->get('Confirmed', 0),
            'cancelled' => $statusCounts->get('Cancelled', 0),
        ];

        $series = array_values($stats);
        $labels = [
            'الحجوزات المعلقة',
            'الحجوزات المؤكدة',
            'الحجوزات الملغاة',
        ];

        $totalBookings = array_sum($series);

        if ($totalBookings === 0) {
            return [
                'chart' => [
                    'type' => 'donut',
                    'height' => 350,
                ],
                'series' => [1],
                'labels' => ['لا توجد حجوزات'],
                'colors' => ['#9ca3af'],
                'plotOptions' => [
                    'pie' => [
                        'donut' => [
                            'labels' => [
                                'show' => true,
                                'total' => [
                                    'show' => true,
                                    'label' => 'لا توجد حجوزات',
                                    'formatter' => 'function (w) { return "0" }',
                                ]
                            ]
                        ]
                    ]
                ],
            ];
        }

        return [
            'chart' => [
                'type' => 'donut',
                'height' => 350,
            ],
            'series' => $series,
            'labels' => $labels,
            'colors' => ['#FBBF24', '#10B981', '#EF4444'],
            'plotOptions' => [
                'pie' => [
                    'donut' => [
                        'labels' => [
                            'show' => true,
                            'name' => [
                                'show' => true,
                                'fontSize' => '16px',
                                'fontFamily' => 'Tajawal, sans-serif',
                                'offsetY' => -10,
                            ],
                            'value' => [
                                'show' => true,
                                'fontSize' => '24px',
                                'fontFamily' => 'Tajawal, sans-serif',
                                'offsetY' => 5,
                                'formatter' => 'function (val) { return val }',
                            ],
                            'total' => [
                                'show' => true,
                                'label' => 'الإجمالي',
                                'fontFamily' => 'Tajawal, sans-serif',
                                'formatter' => 'function (w) {
                                    return w.globals.seriesTotals.reduce((a, b) => {
                                        return a + b
                                    }, 0);
                                }',
                            ],
                        ],
                    ],
                ],
            ],
            'legend' => [
                'show' => true,
                'position' => 'bottom',
                'fontFamily' => 'Tajawal, sans-serif',
            ],
            'tooltip' => [
                'enabled' => true,
                'y' => [
                    'formatter' => 'function(val) {
                        return val + " حجز";
                    }',
                ],
            ],
        ];
    }
    
    protected function getFilters(): ?array
    {
        $stations = Cache::remember('all_stations_filter', 3600, function () {
            return Station::pluck('name', 'id')->toArray();
        });

        return ['all_stations' => 'جميع المحطات'] + $stations;
    }
}
