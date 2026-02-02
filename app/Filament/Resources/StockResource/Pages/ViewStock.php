<?php

namespace App\Filament\Resources\StockResource\Pages;

use App\Enums\StockEntryStatus;
use App\Filament\Resources\StockResource;
use App\Models\Stock;
use App\Models\StockEntry;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewStock extends ViewRecord
{
    protected static string $resource = StockResource::class;


    public function getTitle(): string
    {
        $record = $this->getRecord();

        return $record ? 'Stock - ' . $record?->stock_entry_no : 'Stock View';
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('Edit')->visible(function (StockEntry $record){
                $stock = Stock::whereStockId($record->id)->orderByDesc('id')->first();
                if($record && in_array($stock->stock_status, [StockEntryStatus::ONSTOCK, StockEntryStatus::PENDING,
                        StockEntryStatus::LANDEDGOODS, StockEntryStatus::STORAGE, StockEntryStatus::HOLD, StockEntryStatus::NEW])){
                    return true;
                }
                return false;
            }),
        ];
    }
}
