<?php

namespace App\Filament\Admin\Widgets\Bars;

use App\Models\StationDailyInfo;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class StationDailyInfoStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $total = StationDailyInfo::count();
        $today = StationDailyInfo::whereDate('created_at', now())->count();
        $yesterday = StationDailyInfo::whereDate('created_at', now()->subDay())->count();
        $last7Days = StationDailyInfo::where('created_at', '>=', now()->subDays(7))->count();

        return [
            Stat::make('إجمالي السجلات', $total)
                ->description('إجمالي عدد سجلات المعلومات اليومية')
                ->color('primary')
                ->icon('heroicon-o-document-duplicate'),
            Stat::make('اليوم', $today)
                ->description($today > 0 ? 'سجلات جديدة لليوم' : 'لا توجد سجلات جديدة لليوم')
                ->color($today > 0 ? 'success' : 'gray')
                ->icon('heroicon-o-calendar'),
            Stat::make('أمس', $yesterday)
                ->description('إجمالي سجلات أمس')
                ->color('info')
                ->icon('heroicon-o-calendar-days'),
            Stat::make('آخر 7 أيام', $last7Days)
                ->description('إجمالي سجلات الأسبوع الماضي')
                ->color('warning')
                ->icon('heroicon-o-chart-bar'),
        ];
    }
}
