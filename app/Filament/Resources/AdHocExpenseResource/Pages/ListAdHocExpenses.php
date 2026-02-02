<?php

namespace App\Filament\Resources\AdHocExpenseResource\Pages;

use App\Filament\Pages\APExpense\Create;
use App\Filament\Resources\AdHocExpenseResource;
use App\Models\APExpense;
use Filament\Actions\Action;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdHocExpenses extends ListRecords
{
    protected static string $resource = AdHocExpenseResource::class;

    protected function getHeaderActions(): array
    {
        return [
//            Actions\CreateAction::make(),
            Action::make('ap_expense')->label('Create Expense')->url(Create::getUrl()),
        ];
    }

    protected function shouldPersistTableFiltersInSession(): bool
    {
        return true;
    }
}
