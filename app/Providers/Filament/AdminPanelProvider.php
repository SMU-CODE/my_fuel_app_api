<?php

namespace App\Providers\Filament;


use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Leandrocfe\FilamentApexCharts\FilamentApexChartsPlugin;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->passwordReset()
            ->emailVerification()
            ->profile()
            ->colors([
                'primary' => Color::Amber,
            ])
            ->plugins([
                FilamentApexChartsPlugin::make(),
            ])
            ->discoverResources(
                in: app_path('Filament/Admin/Resources'),
                for: 'App\\Filament\\Admin\\Resources'
            )
            ->discoverPages(
                in: app_path('Filament/Admin/Pages'),
                for: 'App\\Filament\\Admin\\Pages'
            )
            ->pages([
                Pages\Dashboard::class,
                \App\Filament\Admin\Pages\Unauthorized::class,
            ])
            /*   ->discoverWidgets(
            in: app_path('Filament/Admin/Widgets/Best'),
            for: 'App\\Filament\\Admin\\Widgets\\Best'
        )*/

            /*  ->discoverWidgets(
            in: app_path('Filament/Admin/Widgets/T'),
            for: 'App\\Filament\\Admin\\Widgets\\T'
        ) */
            /*    ->discoverWidgets(
                in: app_path('Filament/Admin/Widgets/Home'),
                for: 'App\\Filament\\Admin\\Widgets\\Home'
            ) */

            /*     ->discoverWidgets(
                in: app_path('Filament/Admin/Widgets'),
                for: 'App\\Filament\\Admin\\Widgets'
            )  */

            ->widgets([
                // Stats Overview
                \App\Filament\Admin\Widgets\Best\AdminDashboardBarWidget::class,

                // Main Dashboard Charts
                \App\Filament\Admin\Widgets\Best\AdminDashboardBarWidget::class,
                \App\Filament\Admin\Widgets\Best\UserGrowthChart::class,
                \App\Filament\Admin\Widgets\Best\BookingStatsChart::class,

                // Bookings Charts
                \App\Filament\Admin\Widgets\Best\BookingsPerPeriodChart::class,
                \App\Filament\Admin\Widgets\Best\BookingStatusChart::class,
                \App\Filament\Admin\Widgets\Best\BookingStatusChartWithFilters::class,

                // Vehicle and User Charts
                \App\Filament\Admin\Widgets\Best\VehiclesStatsChart::class,
                \App\Filament\Admin\Widgets\Best\VehicleTypeBookingsChart::class,
                \App\Filament\Admin\Widgets\Best\UserRolesDistributionChart::class,

                // Fuel and Station Charts
                \App\Filament\Admin\Widgets\Best\FuelTypeDistributionChart::class,
                \App\Filament\Admin\Widgets\Best\TopBookedStationsChart::class,
                // \App\Filament\Admin\Widgets\Bars\StationDailyInfoStatsOverview::class,
                \App\Filament\Admin\Widgets\T\StationBookingsChart::class,
            ])

            ->middleware([
                'web',
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                \App\Http\Middleware\VerifyIsAdmin::class,
            ])
            ->authMiddleware([
                \App\Http\Middleware\VerifyIsAdmin::class,
                Authenticate::class,
            ])
            ->navigationGroups([
                'المستخدمون والصلاحيات',
                'المحطات والوقود',
                'الحجوزات والتقارير',
                'إعدادات النظام',
            ])
            ->sidebarCollapsibleOnDesktop()
            ->favicon(asset('images/favicon.ico'));
    }
}
