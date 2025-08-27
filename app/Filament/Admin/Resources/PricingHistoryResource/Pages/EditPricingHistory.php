<?php

namespace App\Filament\Admin\Resources\PricingHistoryResource\Pages;

use App\Filament\Admin\Resources\PricingHistoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPricingHistory extends EditRecord
{
    protected static string $resource = PricingHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            
        ];
    }
}
