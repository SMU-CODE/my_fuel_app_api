<?php

namespace App\Filament\Admin\Widgets\Best;

use App\Models\Booking;
use App\Models\Period;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class BookingsPerPeriodChart extends ApexChartWidget
{
    protected static ?string $heading = 'توزيع الحجوزات حسب الفترة الزمنية';
    protected static ?string $pollingInterval = '600s';
    protected static ?int $contentHeight = 350;

    protected function getOptions(): array
    {
        $data = Cache::remember('bookings_per_period_chart', 3600, function () {
            $results = DB::table('periods')
                ->leftJoin('bookings', 'periods.id', '=', 'bookings.period_id')
                ->select('periods.name', 'periods.id', DB::raw('count(bookings.id) as count'))
                ->groupBy('periods.name', 'periods.id')
                ->orderBy('periods.id')
                ->get();
            
            return [
                'data' => $results->pluck('count')->toArray(),
                'labels' => $results->pluck('name')->toArray(),
            ];
        });

        $series = $data['data'];

        return [
            'chart' => [
                'type' => 'donut',
                'height' => 350,
            ],
            'series' => $series,
            'labels' => $data['labels'],
            'colors' => ['#60A5FA', '#34D399', '#FBBF24', '#F87171'],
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
                                'formatter' => 'function (val) {
                                    return val
                                }',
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
}
