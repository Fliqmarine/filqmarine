<?php

namespace App\Filament\Resources\TariffMasterResource\Pages;

use App\Filament\Resources\TariffMasterResource;
use Filament\Pages\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTariffMasters extends ListRecords
{
    protected static string $resource = TariffMasterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
