<?php

namespace App\Filament\Resources\FinanceManagerResource\Pages;

use App\Filament\Resources\FinanceManagerResource;
use App\Models\User;
use Filament\Actions;
use Filament\Pages\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFinanceManagers extends ListRecords
{
    protected static string $resource = FinanceManagerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->after(function ($data) {
                $user = User::whereEmail($data['email'])->first();
                $user->syncRoles(['Finance Manager']);
            }),
        ];
    }
}
