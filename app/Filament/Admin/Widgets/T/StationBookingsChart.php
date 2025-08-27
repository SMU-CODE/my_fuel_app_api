<?php

namespace App\Filament\Admin\Widgets\T;

use App\Models\Booking;
use App\Models\Station;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;
use Illuminate\Support\Facades\DB;
use Filament\Forms\Components\Select;

class StationBookingsChart extends ApexChartWidget
{
    /**
     * Chart Id
     *
     * @var string
     */
    protected static ?string $chartId = 'stationBookingsChart';

    /**
     * Widget Title
     *
     * @var string|null
     */
    protected static ?string $heading = 'تقرير الحجوزات حسب المحطة';

    /**
     * Set a default filter value
     */
    public ?string $filter = null;

    protected function getFormSchema(): array
    {
        $stations = Station::pluck('name', 'id')->toArray();
        return [
            Select::make('station_id')
                ->label('اختر المحطة')
                ->options($stations)
                ->default(array_key_first($stations)), // Set the first station as default
        ];
    }

    /**
     * Chart options (series, labels, types, size, animations...)
     * https://apexcharts.com/docs/options
     *
     * @return array
     */
    protected function getOptions(): array
    {
        $stationId = $this->filterFormData['station_id'] ?? null;

        if (!$stationId) {
            return [];
        }

        $bookings = Booking::query()
            ->where('station_id', $stationId)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        $labels = $bookings->pluck('status');
        $data = $bookings->pluck('count');

        // Translate status labels for better readability
        $translatedLabels = $labels->map(function ($status) {
            return match ($status) {
                'Pending' => 'معلقة',
                'Confirmed' => 'مؤكدة',
                'Completed' => 'مكتملة',
                'Cancelled' => 'ملغاة',
                default => $status,
            };
        });

        return [
            'chart' => [
                'type' => 'pie',
                'height' => 300,
            ],
            'series' => $data->toArray(),
            'labels' => $translatedLabels->toArray(),
            'legend' => [
                'position' => 'bottom',
                'labels' => [
                    'colors' => '#9ca3af',
                    'fontFamily' => 'inherit',
                ],
            ],
            'colors' => ['#FBBF24', '#22C55E', '#1D4ED8', '#EF4444'], // Yellow, Green, Blue, Red
            'tooltip' => [
                'y' => [
                    'formatter' => 'function(val) { return val + " حجز" }',
                ],
            ],
        ];
    }
}
