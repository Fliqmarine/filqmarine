<?php

namespace App\Filament\Resources\TariffTemplateResource\Pages;

use App\Filament\Resources\TariffTemplateResource;
use Filament\Pages\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTariffTemplate extends EditRecord
{
    protected static string $resource = TariffTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
