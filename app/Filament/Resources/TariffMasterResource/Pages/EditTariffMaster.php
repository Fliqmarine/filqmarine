<?php

namespace App\Filament\Resources\TariffMasterResource\Pages;

use App\Filament\Resources\TariffMasterResource;
use Filament\Pages\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTariffMaster extends EditRecord
{
    protected static string $resource = TariffMasterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
