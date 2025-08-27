<?php

namespace App\Filament\Admin\Resources\PersonalAccessTokenResource\Pages;

use App\Filament\Admin\Resources\PersonalAccessTokenResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePersonalAccessToken extends CreateRecord
{
    protected static string $resource = PersonalAccessTokenResource::class;
}
