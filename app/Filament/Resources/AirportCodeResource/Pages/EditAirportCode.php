<?php

namespace App\Filament\Resources\AirportCodeResource\Pages;

use App\Filament\Resources\AirportCodeResource;
use Filament\Pages\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAirportCode extends EditRecord
{
    protected static string $resource = AirportCodeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
