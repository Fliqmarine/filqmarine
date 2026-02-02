<?php

namespace App\Filament\Resources\ClientUserResource\Pages;

use App\Filament\Resources\ClientUserResource;
use App\Models\User;
use Filament\Pages\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListClientUsers extends ListRecords
{
    protected static string $resource = ClientUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->after(function ($data) {
                $user = User::whereEmail($data['email'])->first();
                $user->syncRoles(['Client User']);
            })->visible(auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('Client')),
        ];
    }
}
