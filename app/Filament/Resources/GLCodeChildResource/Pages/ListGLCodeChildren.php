<?php

namespace App\Filament\Resources\GLCodeChildResource\Pages;

use App\Filament\Resources\GLCodeChildResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGLCodeChildren extends ListRecords
{
    protected static string $resource = GLCodeChildResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Create GL Code Child'),
        ];
    }
}
