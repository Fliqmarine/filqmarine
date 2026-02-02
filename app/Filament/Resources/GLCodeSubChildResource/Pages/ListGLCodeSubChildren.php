<?php

namespace App\Filament\Resources\GLCodeSubChildResource\Pages;

use App\Filament\Resources\GLCodeSubChildResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGLCodeSubChildren extends ListRecords
{
    protected static string $resource = GLCodeSubChildResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Create GL Code Sub Child'),
        ];
    }
}
