<?php

namespace App\Filament\Resources\JadyStockResource\Pages;

use App\Filament\Resources\JadyStockResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJadyStocks extends ListRecords
{
    protected static string $resource = JadyStockResource::class;

    protected function getHeaderActions(): array
    {
        return [
//            Actions\CreateAction::make(),
        ];
    }


}
