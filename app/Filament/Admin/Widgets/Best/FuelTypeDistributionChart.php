<?php

namespace App\Filament\Admin\Widgets\Best;

use App\Models\FuelType;
use App\Models\Booking;
use App\Models\Station;
use Illuminate\Contracts\View\View;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;
use Illuminate\Support\Facades\Cache;
use Filament\Forms\Components\Select;

class FuelTypeDistributionChart extends ApexChartWidget
{
    protected static ?string $chartId = 'fuelTypeDistributionChart';
    protected static ?string $heading = 'توزيع أنواع الوقود في الحجوزات';
    protected static ?int $contentHeight = 350;
    protected static bool $deferLoading = true;

    protected function getFilters(): ?array
    {
        return [
            'today' => 'اليوم',
            'week' => 'الأسبوع',
            'month' => 'الشهر',
            'year' => 'السنة',
        ];
    }

    protected function getStationFilters(): ?array
    {
        $key = 'stations_filter_list_' . Station::max('updated_at');
        return Cache::remember($key, 3600, function () {
            return Station::where('is_active', true)
                ->pluck('name', 'id')
                ->prepend('جميع المحطات', '')
                ->toArray();
        });
    }

    protected function getEmptyDataOptions(): array
    {
        return [
            'chart' => [
                'type' => 'bar',
                'height' => 350,
                'toolbar' => ['show' => false],
            ],
            'series' => [
                [
                    'name' => 'عدد الحجوزات',
                    'data' => [0],
                ]
            ],
            'xaxis' => [
                'categories' => ['لا توجد بيانات'],
                'labels' => [
                    'style' => [
                        'fontFamily' => 'Tajawal, sans-serif',
                        'colors' => ['#9ca3af'],
                    ],
                ],
            ],
            'yaxis' => [
                'labels' => [
                    'style' => [
                        'fontFamily' => 'Tajawal, sans-serif',
                        'colors' => ['#9ca3af'],
                    ],
                ],
            ],
            'colors' => ['#9ca3af'],
            'plotOptions' => [
                'bar' => [
                    'borderRadius' => 4,
                    'horizontal' => false,
                ],
            ],
        ];
    }

    protected function getLoadingIndicator(): null|string|View
    {
        return <<<'HTML'
            <div class="flex flex-col items-center justify-center p-6">
                <svg class="animate-spin h-8 w-8 text-primary-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <p class="mt-2 text-sm text-gray-600">جاري تحميل بيانات أنواع الوقود...</p>
            </div>
        HTML;
    }

    protected function getOptions(): array
    {
        if (!$this->readyToLoad) {
            return [];
        }

        $filter = $this->filterFormData['filter'] ?? 'month';
        $stationId = $this->filterFormData['stationFilter'] ?? null;

        $query = FuelType::query()->where('is_active', true);

        $bookingsQuery = Booking::query();

        match ($filter) {
            'today' => $bookingsQuery->whereDate('created_at', today()),
            'week' => $bookingsQuery->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]),
            'month' => $bookingsQuery->whereMonth('created_at', now()->month),
            'year' => $bookingsQuery->whereYear('created_at', now()->year),
            default => $bookingsQuery->whereMonth('created_at', now()->month),
        };

        if ($stationId) {
            $bookingsQuery->where('station_id', $stationId);
        }

        $fuelTypesWithBookingsCount = $query->withCount([
            'bookings' => fn($q) => $q->whereIn('id', $bookingsQuery->pluck('id'))
        ])->get();

        $categories = $fuelTypesWithBookingsCount->pluck('name')->toArray();
        $data = $fuelTypesWithBookingsCount->pluck('bookings_count')->toArray();

        if (array_sum($data) === 0) {
            return $this->getEmptyDataOptions();
        }

        return [
            'chart' => [
                'type' => 'bar',
                'height' => 350,
                'toolbar' => ['show' => false],
            ],
            'series' => [
                [
                    'name' => 'عدد الحجوزات',
                    'data' => $data,
                ],
            ],
            'xaxis' => [
                'categories' => $categories,
                'labels' => [
                    'style' => [
                        'fontFamily' => 'Tajawal, sans-serif',
                    ],
                ],
            ],
            'yaxis' => [
                'labels' => [
                    'style' => [
                        'fontFamily' => 'Tajawal, sans-serif',
                    ],
                ],
            ],
            'colors' => ['#3B82F6'],
            'plotOptions' => [
                'bar' => [
                    'borderRadius' => 4,
                    'horizontal' => false,
                ],
            ],
        ];
    }
    
    protected function getFormSchema(): array
    {
        return [
            Select::make('filter')
                ->label('الفترة الزمنية')
                ->options($this->getFilters())
                ->default('month')
                ->reactive(),
            Select::make('stationFilter')
                ->label('تصفية حسب المحطة')
                ->options($this->getStationFilters())
                ->searchable()
                ->preload()
                ->reactive(),
        ];
    }
}
