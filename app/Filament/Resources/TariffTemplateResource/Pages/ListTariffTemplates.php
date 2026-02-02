<?php

namespace App\Filament\Resources\TariffTemplateResource\Pages;

use App\Filament\Resources\TariffTemplateResource;
use Filament\Pages\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTariffTemplates extends ListRecords
{
    protected static string $resource = TariffTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
