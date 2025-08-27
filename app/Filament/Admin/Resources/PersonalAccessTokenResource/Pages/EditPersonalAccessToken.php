<?php

namespace App\Filament\Admin\Resources\PersonalAccessTokenResource\Pages;

use App\Filament\Admin\Resources\PersonalAccessTokenResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPersonalAccessToken extends EditRecord
{
    protected static string $resource = PersonalAccessTokenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
