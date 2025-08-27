<?php

namespace App\Filament\Admin\Resources\UserPermissionResource\Pages;

use App\Filament\Admin\Resources\UserPermissionResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateUserPermission extends CreateRecord
{
    protected static string $resource = UserPermissionResource::class;
}
