<?php

namespace App\Filament\Admin\Resources\PricingHistoryResource\Pages;

use App\Filament\Admin\Resources\PricingHistoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPricingHistories extends ListRecords
{
    protected static string $resource = PricingHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
