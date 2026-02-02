<?php

namespace App\Filament\Resources\KeyAccountManagerResource\Pages;

use App\Filament\Resources\KeyAccountManagerResource;
use Filament\Pages\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKeyAccountManager extends EditRecord
{
    protected static string $resource = KeyAccountManagerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
