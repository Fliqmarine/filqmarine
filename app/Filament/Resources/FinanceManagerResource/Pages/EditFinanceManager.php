<?php

namespace App\Filament\Resources\FinanceManagerResource\Pages;

use App\Filament\Resources\FinanceManagerResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFinanceManager extends EditRecord
{
    protected static string $resource = FinanceManagerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
