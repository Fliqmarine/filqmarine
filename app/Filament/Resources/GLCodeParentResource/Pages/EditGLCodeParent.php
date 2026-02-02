<?php

namespace App\Filament\Resources\GLCodeParentResource\Pages;

use App\Filament\Resources\GLCodeParentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGLCodeParent extends EditRecord
{
    protected static string $resource = GLCodeParentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
