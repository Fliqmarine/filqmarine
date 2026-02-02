<?php

namespace App\Filament\Resources\GLCodeSubChildResource\Pages;

use App\Filament\Resources\GLCodeSubChildResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGLCodeSubChild extends EditRecord
{
    protected static string $resource = GLCodeSubChildResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
