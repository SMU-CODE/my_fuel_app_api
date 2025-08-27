<?php

namespace App\Filament\Admin\Widgets\Best;

use App\Models\Vehicle;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class VehiclesStatsChart extends ApexChartWidget
{
    protected static ?string $chartId = 'vehiclesStatsChart';
    protected static ?string $heading = 'إحصائيات المركبات';
    protected static ?int $contentHeight = 300;

    protected function getOptions(): array
    {
        $activeVehicles = Vehicle::where('is_active', true)->count();
        $inactiveVehicles = Vehicle::where('is_active', false)->count();
        $series = 0;
        if ($activeVehicles != 0 ||  $inactiveVehicles != 0)
            $series = ($activeVehicles / ($activeVehicles + $inactiveVehicles));



        return [
            'chart' => [
                'type' => 'radialBar',
                'height' => 300,
            ],
            'series' => [$series * 100],
            'labels' => ['المركبات النشطة'],
            'colors' => ['#10B981'],
            'plotOptions' => [
                'radialBar' => [
                    'hollow' => [
                        'size' => '60%',
                    ],
                    'dataLabels' => [
                        'name' => [
                            'fontFamily' => 'Tajawal, sans-serif',
                        ],
                        'value' => [
                            'fontFamily' => 'Tajawal, sans-serif',
                            'fontSize' => '24px',
                            'fontWeight' => '600',
                        ],
                    ],
                ],
            ],
        ];
    }
}
