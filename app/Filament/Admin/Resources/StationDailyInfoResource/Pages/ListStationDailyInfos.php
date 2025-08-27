<?php

namespace App\Filament\Admin\Resources\StationDailyInfoResource\Pages;

use App\Filament\Admin\Resources\StationDailyInfoResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStationDailyInfos extends ListRecords
{
    protected static string $resource = StationDailyInfoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
