<?php

namespace App\Filament\Admin\Resources\PasswordResetRequestResource\Pages;

use App\Filament\Admin\Resources\PasswordResetRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPasswordResetRequest extends EditRecord
{
    protected static string $resource = PasswordResetRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
