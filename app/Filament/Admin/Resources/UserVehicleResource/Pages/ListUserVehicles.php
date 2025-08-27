<?php

namespace App\Filament\Admin\Resources\UserVehicleResource\Pages;

use App\Filament\Admin\Resources\UserVehicleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListUserVehicles extends ListRecords
{
    protected static string $resource = UserVehicleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
