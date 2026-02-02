<?php

namespace App\Filament\Resources\AdHocExpenseResource\Pages;

use App\Filament\Resources\AdHocExpenseResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAdHocExpense extends EditRecord
{
    protected static string $resource = AdHocExpenseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
