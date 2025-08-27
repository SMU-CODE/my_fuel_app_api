<?php

namespace App\Filament\Admin\Widgets\Best;

use App\Models\Booking;
use App\Models\Station;
use Illuminate\Contracts\View\View;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;
use Illuminate\Support\Facades\Cache;

class BookingStatsChart extends ApexChartWidget
{
    protected static ?string $chartId = 'bookingStatsChart';
    protected static ?string $heading = 'إحصائيات الحجوزات';
    protected static ?int $contentHeight = 300;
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
                ->get()
                ->mapWithKeys(fn($station) => [(string)$station->id => $station->name])
                ->prepend('جميع المحطات', '')
                ->toArray();
        });
    }

    protected function getEmptyDataOptions(): array
    {
        return [
            'chart' => [
                'type' => 'donut',
                'height' => 300,
                'fontFamily' => 'Tajawal, sans-serif',
            ],
            'series' => [0],
            'labels' => ['لا توجد بيانات'],
            'colors' => ['#95A5A6'],
            'legend' => ['show' => false],
            'plotOptions' => [
                'pie' => [
                    'donut' => [
                        'labels' => [
                            'show' => true,
                            'total' => [
                                'show' => true,
                                'label' => 'لا توجد بيانات',
                                'fontFamily' => 'Tajawal, sans-serif',
                            ]
                        ]
                    ]
                ]
            ]
        ];
    }

   protected function getOptions(): array
{
    if (!$this->readyToLoad) {
        return [];
    }

    $filter = $this->filterFormData['filter'] ?? 'month';
    $stationId = $this->filterFormData['stationFilter'] ?? null;

    $query = Booking::query();

    match ($filter) {
        'today' => $query->whereDate('created_at', today()),
        'week' => $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]),
        'month' => $query->whereMonth('created_at', now()->month),
        'year' => $query->whereYear('created_at', now()->year),
        default => $query->whereMonth('created_at', now()->month),
    };

    if ($stationId) {
        $query->where('station_id', $stationId);
    }

    $statusCounts = $query->selectRaw('status, count(*) as count')
        ->groupBy('status')
        ->pluck('count', 'status')
        ->toArray();

    if (empty($statusCounts)) {
        return $this->getEmptyDataOptions();
    }

    $labels = collect(array_keys($statusCounts))->map(fn($status) => match ($status) {
        'Pending' => 'معلقة',
        'Confirmed' => 'مؤكدة',
        'Completed' => 'مكتملة',
        'Cancelled' => 'ملغاة',
        default => $status,
    })->toArray();

    $colors = [];
    foreach (array_keys($statusCounts) as $status) {
        $colors[] = match ($status) {
            'Pending' => '#FFA500',
            'Confirmed' => '#3498DB',
            'Completed' => '#2ECC71',
            'Cancelled' => '#E74C3C',
            default => '#95A5A6',
        };
    }

    return [
        'chart' => [
            'type' => 'donut',
            'height' => 300,
            'fontFamily' => 'Tajawal, sans-serif',
        ],
        'series' => array_values($statusCounts),
        'labels' => $labels,
        'colors' => $colors,
        'legend' => [
            'labels' => [
                'fontFamily' => 'Tajawal, sans-serif',
                'fontSize' => '14px',
            ],
            'position' => 'bottom',
        ],
        'plotOptions' => [
            'pie' => [
                'donut' => [
                    'labels' => [
                        'show' => true,
                        'total' => [
                            'show' => true,
                            'label' => 'إجمالي الحجوزات',
                            'fontFamily' => 'Tajawal, sans-serif',
                        ]
                    ]
                ]
            ]
        ],
    ];
}


    protected function getFormSchema(): array
    {
        return [
            \Filament\Forms\Components\Select::make('filter')
                ->label('الفترة الزمنية')
                ->options($this->getFilters())
                ->default('month')
                ->reactive(),

            \Filament\Forms\Components\Select::make('stationFilter')
                ->label('تصفية حسب المحطة')
                ->options($this->getStationFilters())
                ->searchable()
                ->preload()
                ->reactive(),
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
                <p class="mt-2 text-sm text-gray-600">جاري تحميل بيانات الحجوزات...</p>
            </div>
        HTML;
    } 
}
