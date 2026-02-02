<?php

namespace App\Filament\Resources\GLCodeParentResource\Pages;

use App\Filament\Resources\GLCodeParentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGLCodeParents extends ListRecords
{
    protected static string $resource = GLCodeParentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Create GL Code Parent'),
        ];
    }


}
