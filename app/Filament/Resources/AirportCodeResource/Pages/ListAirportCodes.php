<?php

namespace App\Filament\Resources\AirportCodeResource\Pages;

use App\Filament\Resources\AirportCodeResource;
use Filament\Pages\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAirportCodes extends ListRecords
{
    protected static string $resource = AirportCodeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
