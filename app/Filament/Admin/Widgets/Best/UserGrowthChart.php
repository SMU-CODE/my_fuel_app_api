<?php

namespace App\Filament\Admin\Widgets\Best;

use App\Models\User;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Illuminate\Contracts\Support\Htmlable;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;
use Illuminate\Support\Carbon;

class UserGrowthChart extends ApexChartWidget
{
    protected static ?string $heading = 'نمو المستخدمين الجدد';
    protected static ?string $pollingInterval = '60s';

    public ?string $filter = '30_days';

    protected function getHeading(): string|Htmlable|null
    {
        $period = match ($this->filter) {
            '7_days' => 'آخر 7 أيام',
            '30_days' => 'آخر 30 يومًا',
            '6_months' => 'آخر 6 أشهر',
            '1_year' => 'آخر سنة',
            default => 'آخر 30 يومًا'
        };

        return "نمو المستخدمين: {$period}";
    }

    protected function getFilters(): ?array
    {
        return [
            '7_days' => 'آخر 7 أيام',
            '30_days' => 'آخر 30 يومًا',
            '6_months' => 'آخر 6 أشهر',
            '1_year' => 'آخر سنة',
        ];
    }

    protected function getOptions(): array
    {
        $activeFilter = $this->filter ?? '30_days';
        $periodUnit = match ($activeFilter) {
            '7_days', '30_days' => 'perDay',
            '6_months', '1_year' => 'perMonth',
            default => 'perDay',
        };

        $startDate = match ($activeFilter) {
            '7_days' => now()->subDays(7)->startOfDay(),
            '30_days' => now()->subDays(30)->startOfDay(),
            '6_months' => now()->subMonths(6)->startOfDay(),
            '1_year' => now()->subYear()->startOfDay(),
            default => now()->subDays(30)->startOfDay(),
        };
        
        $data = Trend::model(User::class)
            ->between(
                start: $startDate,
                end: now()->endOfDay(),
            )
            ->dateColumn('created_at')
            ->$periodUnit()
            ->count();

        $labels = $data->map(
            fn(TrendValue $value) => $this->formatDateLabel($value->date, $periodUnit)
        );
        $values = $data->map(fn(TrendValue $value) => $value->aggregate);

        return [
            'chart' => [
                'type' => 'area',
                'height' => 300,
                'toolbar' => [
                    'show' => false,
                ],
                'zoom' => [
                    'enabled' => false,
                ],
            ],
            'series' => [
                [
                    'name' => 'مستخدم جديد',
                    'data' => $values->toArray(),
                ],
            ],
            'xaxis' => [
                'categories' => $labels->toArray(),
                'labels' => [
                    'style' => [
                        'fontFamily' => 'Tajawal, sans-serif',
                        'colors' => '#9ca3af',
                    ],
                ],
            ],
            'yaxis' => [
                'labels' => [
                    'style' => [
                        'fontFamily' => 'Tajawal, sans-serif',
                        'colors' => '#9ca3af',
                    ],
                ],
                'title' => [
                    'text' => 'عدد المستخدمين',
                    'style' => [
                        'fontFamily' => 'Tajawal, sans-serif',
                    ],
                ],
            ],
            'grid' => [
                'show' => false,
            ],
            'stroke' => [
                'curve' => 'smooth',
                'width' => 3,
                'colors' => ['#8b5cf6'],
            ],
            'fill' => [
                'type' => 'gradient',
                'gradient' => [
                    'shade' => 'dark',
                    'type' => 'vertical',
                    'shadeIntensity' => 0.5,
                    'gradientToColors' => ['#a78bfa'],
                    'inverseColors' => false,
                    'opacityFrom' => 0.8,
                    'opacityTo' => 0.2,
                    'stops' => [0, 90, 100]
                ]
            ],
            'colors' => ['#8b5cf6'],
            'tooltip' => [
                'x' => [
                    'format' => 'dd/MM/yy',
                ],
            ],
        ];
    }
    
    protected function formatDateLabel($date, $unit): string
    {
        $carbonDate = Carbon::parse($date);
        return match($unit) {
            'perDay' => $carbonDate->translatedFormat('j M'),
            'perMonth' => $carbonDate->translatedFormat('M Y'),
            default => $carbonDate->translatedFormat('j M'),
        };
    }
}
