<?php

namespace App\Filament\Admin\Widgets\Best;

use App\Models\Role;
use App\Models\User;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class UserRolesDistributionChart extends ApexChartWidget
{
    protected static ?string $chartId = 'userRolesDistributionChart';
    protected static ?string $heading = 'توزيع المستخدمين حسب الأدوار';
    protected static ?int $contentHeight = 300;

    protected function getOptions(): array
    {
        $roles = Role::withCount('users')->get();

        return [
            'chart' => [
                'type' => 'pie',
                'height' => 300,
            ],
            'series' => $roles->pluck('users_count')->toArray(),
            'labels' => $roles->pluck('name')->toArray(),
            'colors' => ['#6366F1', '#EC4899', '#F59E0B', '#10B981'],
            'legend' => [
                'labels' => [
                    'fontFamily' => 'Tajawal, sans-serif',
                ],
            ],
            'responsive' => [
                [
                    'breakpoint' => 480,
                    'options' => [
                        'chart' => [
                            'width' => 200,
                        ],
                        'legend' => [
                            'position' => 'bottom',
                        ],
                    ],
                ],
            ],
        ];
    }
}
