<?php

namespace App\Filament\Resources\FinanceResource\Pages;

use App\Filament\Resources\FinanceResource;
use App\Models\User;
use Filament\Pages\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFinances extends ListRecords
{
    protected static string $resource = FinanceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->after(function ($data) {
                $user = User::whereEmail($data['email'])->first();
                $user->syncRoles(['Finance']);
            }),
        ];
    }
}
