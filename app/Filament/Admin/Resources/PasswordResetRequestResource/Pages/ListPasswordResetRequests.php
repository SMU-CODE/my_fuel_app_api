<?php

namespace App\Filament\Admin\Resources\PasswordResetRequestResource\Pages;

use App\Filament\Admin\Resources\PasswordResetRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPasswordResetRequests extends ListRecords
{
    protected static string $resource = PasswordResetRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
