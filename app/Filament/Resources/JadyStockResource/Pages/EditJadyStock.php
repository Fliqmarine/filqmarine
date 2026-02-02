<?php

namespace App\Filament\Resources\JadyStockResource\Pages;

use App\Filament\Resources\JadyStockResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJadyStock extends EditRecord
{
    protected static string $resource = JadyStockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
