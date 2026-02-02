<?php

namespace App\Filament\Resources\GLCodeChildResource\Pages;

use App\Filament\Resources\GLCodeChildResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGLCodeChild extends EditRecord
{
    protected static string $resource = GLCodeChildResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
