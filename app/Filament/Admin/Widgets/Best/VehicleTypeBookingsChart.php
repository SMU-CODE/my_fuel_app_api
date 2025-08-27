<?php

namespace App\Filament\Admin\Widgets\Best;

use App\Models\Booking;
use App\Models\Vehicle;
use App\Models\FuelType;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class VehicleTypeBookingsChart extends ChartWidget
{
    protected static ?string $heading = 'أنواع السيارات الأكثر حجزاً مع نوع الوقود';
    protected static ?string $pollingInterval = '600s';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $topVehicles = Booking::select('vehicle_id', DB::raw('count(*) as bookings_count'))
            ->groupBy('vehicle_id')
            ->orderByDesc('bookings_count')
            ->limit(5)
            ->get();

        if ($topVehicles->isEmpty()) {
            return [
                'datasets' => [
                    [
                        'label' => 'عدد الحجوزات',
                        'data' => [0],
                    ],
                ],
                'labels' => ['لا توجد حجوزات للسيارات'],
            ];
        }

        $vehicleIds = $topVehicles->pluck('vehicle_id')->toArray();
        $vehicles = Vehicle::whereIn('id', $vehicleIds)->with('fuelType')->get()->keyBy('id');

        $labels = $topVehicles->map(function ($item) use ($vehicles) {
            $vehicle = $vehicles->get($item->vehicle_id);
            if ($vehicle && $vehicle->fuelType) {
                return $vehicle->type . ' - ' . $vehicle->fuelType->name;
            }
            return 'سيارة غير معروفة';
        });

        $data = $topVehicles->pluck('bookings_count');

        return [
            'datasets' => [
                [
                    'label' => 'عدد الحجوزات',
                    'data' => $data,
                    'backgroundColor' => [
                        '#FF9F40',
                        '#FFCD56',
                        '#4BC0C0',
                        '#9966FF',
                        '#C9CBCF',
                    ],
                ],
            ],
            'labels' => $labels,
            'options' => [
                'scales' => [
                    'y' => [
                        'beginAtZero' => true,
                    ],
                ],
            ],
        ];
    }
}
