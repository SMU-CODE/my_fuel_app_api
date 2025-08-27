<?php

namespace App\Filament\Admin\Resources\UserPermissionResource\Pages;

use App\Filament\Admin\Resources\UserPermissionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditUserPermission extends EditRecord
{
    protected static string $resource = UserPermissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
