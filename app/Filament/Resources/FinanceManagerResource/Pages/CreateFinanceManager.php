<?php

namespace App\Filament\Resources\FinanceManagerResource\Pages;

use App\Filament\Resources\FinanceManagerResource;
use App\Models\User;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateFinanceManager extends CreateRecord
{
    protected static string $resource = FinanceManagerResource::class;
    protected function afterCreate(): void
    {
        $user = User::whereEmail($this->record->email)->first();
        $user->syncRoles(['Finance Manager']);
    }
}
