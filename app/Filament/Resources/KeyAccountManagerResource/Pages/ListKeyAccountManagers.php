<?php

namespace App\Filament\Resources\KeyAccountManagerResource\Pages;

use App\Filament\Resources\KeyAccountManagerResource;
use App\Models\User;
use Filament\Pages\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKeyAccountManagers extends ListRecords
{
    protected static string $resource = KeyAccountManagerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->after(function ($data) {
               $user = User::whereEmail($data['email'])->first();
               $user->syncRoles(['Key Account Manager']);
            }),
        ];
    }
}
