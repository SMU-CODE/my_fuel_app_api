<?php
namespace App\Filament\Admin\Widgets\Best;

use App\Models\Booking;
use App\Models\Station;
use Illuminate\Support\Facades\DB;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class TopBookedStationsChart extends ApexChartWidget
{
    protected static ?string $chartId = 'topBookedStationsChart';
    protected static ?string $heading = 'المحطات الأكثر حجزاً';

    protected function getOptions(): array
    {
        $topStations = Booking::query()
            ->select('station_id', DB::raw('count(*) as bookings_count'))
            ->groupBy('station_id')
            ->orderByDesc('bookings_count')
            ->limit(5)
            ->get();

        if ($topStations->isEmpty()) {
            return [
                'chart' => ['type' => 'bar', 'height' => 300],
                'series' => [['name' => 'عدد الحجوزات', 'data' => [0]]],
                'xaxis' => ['categories' => ['لا توجد بيانات']],
            ];
        }

        $stationIds = $topStations->pluck('station_id')->toArray();

        $stations = Station::whereIn('id', $stationIds)
            ->pluck('name', 'id')
            ->toArray();

        $labels = [];
        $data = [];

        foreach ($topStations as $station) {
            $stationName = $stations[$station->station_id] ?? 'غير معروفة';
            $labels[] = $stationName;
            $data[] = $station->bookings_count;
        }

        return [
            'chart' => [
                'type' => 'bar',
                'height' => 300,
                'toolbar' => ['show' => false],
            ],
            'series' => [
                ['name' => 'عدد الحجوزات', 'data' => $data],
            ],
            'xaxis' => [
                'categories' => $labels,
                'labels' => [
                    'style' => ['fontFamily' => 'Tajawal, sans-serif', 'colors' => '#6b7280'],
                ],
            ],
            'yaxis' => [
                'labels' => [
                    'style' => ['fontFamily' => 'Tajawal, sans-serif', 'colors' => '#6b7280'],
                ],
            ],
            'colors' => ['#4338ca'],
            'dataLabels' => ['enabled' => true],
        ];
    }
}
