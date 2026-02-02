<?php

namespace App\Filament\Resources\FinanceResource\Pages;

use App\Filament\Resources\FinanceResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;

class CreateFinance extends CreateRecord
{
    protected static string $resource = FinanceResource::class;

    protected function afterCreate(): void
    {
        $user = User::whereEmail($this->record->email)->first();
        $user->syncRoles(['Finance']);
    }
}
