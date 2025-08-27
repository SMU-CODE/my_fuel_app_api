<?php

namespace App\Filament\Admin\Resources\VehicleResource\Pages;

use App\Filament\Admin\Resources\VehicleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListVehicles extends ListRecords
{
    protected static string $resource = VehicleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {

        return [
            \App\Filament\Admin\Widgets\Best\VehiclesStatsChart::class,

        ];
    }
    protected function getFooterWidgets(): array
    {
        return [
            \App\Filament\Admin\Widgets\Best\VehicleTypeBookingsChart::class,
        ];
    }
}
