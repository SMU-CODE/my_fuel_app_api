<?php

namespace App\Filament\Admin\Resources\BookingResource\Pages;

use App\Filament\Admin\Resources\BookingResource;
use App\Filament\Admin\Widgets\BookingStatusOverview;
use App\Filament\Admin\Widgets\DailyBookingsChart;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBookings extends ListRecords
{
    protected static string $resource = BookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
   protected function getFooterWidgets(): array
    {
        return [
                \App\Filament\Admin\Widgets\Best\BookingStatsChart::class,
        ];
    } 
}
