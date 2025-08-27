<?php

namespace App\Filament\Admin\Resources\UserResource\Pages;

use App\Filament\Admin\Resources\UserResource;
use App\Filament\Admin\Widgets\RecentUsers;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    } 
 protected function getFooterWidgets(): array
    {
        return [
                \App\Filament\Admin\Widgets\Best\UserGrowthChart::class,
        ];
    } 
}
