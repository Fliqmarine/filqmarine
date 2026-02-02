<?php

namespace App\Filament\Resources\AdHocQuoteResource\Pages;

use App\Filament\Resources\AdHocQuoteResource;
use Filament\Pages\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAdHocQuote extends EditRecord
{
    protected static string $resource = AdHocQuoteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
