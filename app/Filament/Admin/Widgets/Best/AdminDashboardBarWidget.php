<?php

namespace App\Filament\Admin\Widgets\Best;

use App\Models\Booking;
use App\Models\Station;
use App\Models\User;
use App\Models\Vehicle;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Illuminate\Support\Facades\Cache;

class AdminDashboardBarWidget extends BaseWidget
{
    protected function getStats(): array
    {
        // Fetch all dashboard statistics and trends in a single, cached operation.
        $statsData = Cache::remember('dashboard.all_stats_combined', 300, function () {
            // Fetch users, vehicles, and stations stats with optimized queries.
            $userStats = User::query()
                ->selectRaw('count(*) as total')
                ->selectRaw('count(case when is_active = true then 1 end) as active')
                ->first();

            $vehicleStats = Vehicle::query()
                ->selectRaw('count(*) as total')
                ->selectRaw('count(case when is_active = true then 1 end) as active')
                ->first();

            $stationStats = Station::query()
                ->selectRaw('count(*) as total')
                ->selectRaw('count(case when is_active = true then 1 end) as active')
                ->first();

            // Fetch booking stats using a single query to avoid N+1 issues.
            $bookingAggregates = Booking::query()
                ->selectRaw('count(*) as total_bookings')
                ->selectRaw('count(case when status = "Confirmed" then 1 end) as confirmed_bookings')
                ->selectRaw('count(case when DATE(created_at) = CURDATE() then 1 end) as today_bookings')
                ->selectRaw('avg(fuel_amount) as avg_fuel')
                ->first();

            // Fetch the booking trend data.
            $bookingTrend = Trend::model(Booking::class)
                ->between(
                    start: now()->subDays(30),
                    end: now(),
                )
                ->perDay()
                ->count();

            return [
                'users' => ['total' => $userStats->total, 'active' => $userStats->active],
                'vehicles' => ['total' => $vehicleStats->total, 'active' => $vehicleStats->active],
                'stations' => ['total' => $stationStats->total, 'active' => $stationStats->active],
                'bookings' => [
                    'total' => $bookingAggregates->total_bookings,
                    'confirmed' => $bookingAggregates->confirmed_bookings,
                    'today' => $bookingAggregates->today_bookings,
                    'avg_fuel' => $bookingAggregates->avg_fuel,
                ],
                'bookingTrend' => $bookingTrend,
            ];
        });

        // Use the cached data to create the Stat widgets.
        return [
            Stat::make('المستخدمون', $statsData['users']['active'])
                ->description("إجمالي: {$statsData['users']['total']} | غير نشط: " . ($statsData['users']['total'] - $statsData['users']['active']))
                ->descriptionIcon('heroicon-s-user-group')
                ->color($statsData['users']['total'] > 0 && ($statsData['users']['active'] / $statsData['users']['total']) > 0.5 ? 'success' : 'danger'),

            Stat::make('المركبات', $statsData['vehicles']['active'])
                ->description("إجمالي: {$statsData['vehicles']['total']} | غير نشط: " . ($statsData['vehicles']['total'] - $statsData['vehicles']['active']))
                ->descriptionIcon('heroicon-s-truck')
                ->color($statsData['vehicles']['total'] > 0 && ($statsData['vehicles']['active'] / $statsData['vehicles']['total']) > 0.5 ? 'success' : 'danger'),

            Stat::make('المحطات', $statsData['stations']['active'])
                ->description("إجمالي: {$statsData['stations']['total']} | غير نشط: " . ($statsData['stations']['total'] - $statsData['stations']['active']))
                ->descriptionIcon('heroicon-s-building-storefront')
                ->color($statsData['stations']['total'] > 0 && ($statsData['stations']['active'] / $statsData['stations']['total']) > 0.5 ? 'success' : 'danger'),

            Stat::make('إجمالي الحجوزات', $statsData['bookings']['total'])
                ->description('الحجوزات خلال آخر 30 يومًا')
                ->descriptionIcon('heroicon-s-chart-bar')
                ->chart(
                    $statsData['bookingTrend']
                        ->map(fn(TrendValue $value) => $value->aggregate)
                        ->toArray()
                ),

            Stat::make('حجوزات اليوم', $statsData['bookings']['today'])
                ->description('الحجوزات المسجلة اليوم')
                ->descriptionIcon('heroicon-s-calendar')
                ->color('primary'),

            Stat::make('متوسط الوقود', round($statsData['bookings']['avg_fuel'], 2) . ' لتر')
                ->description('متوسط كمية الوقود في الحجوزات')
                ->descriptionIcon('heroicon-s-fire')
                ->color('info'),
        ];
    }
}
