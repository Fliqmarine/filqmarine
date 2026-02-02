<?php

namespace App\Http\Livewire\Client;

use App\Enums\StockEntryStatus;
use App\Helpers\Helper;
use App\Models\Stock;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Relations\Relation;
use Livewire\Component;

class ActivePO extends Component implements HasTable
{
    use InteractsWithTable;

    public $vessel_id, $client_id;

    public function mount($vessel_id)
    {
        $this->vessel_id = $vessel_id;
        $this->client_id = Helper::contactListId(auth()->id());
    }

    protected function getTableQuery()
    {
        return Stock::whereClientId($this->client_id)->whereVesselId($this->vessel_id)->whereNull('manifest_id')->orderByDesc('id');
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('location')->formatStateUsing(function (Stock $record){
                return optional($record->stock->stationName)->country;
            }),
            TextColumn::make('stock.stock_entry_no')->label('Stock Id'),
            TextColumn::make('supplier')->formatStateUsing(function (Stock $record){
                return optional($record->stock->supplierName)->name;
            }),
            TextColumn::make('po')->label('PO')->formatStateUsing(function (Stock $record){
                return optional($record->stock)->vessel_po_no;
            })->action(function (Stock $record){
                return $this->dispatch('openSlideover','p-o-detail',['stock_id' => $record->id]);
            })->wrap(),
            TextColumn::make('pieces')->label('No of Pieces')->formatStateUsing(function (Stock $record){
                return optional($record->stock)->no_of_pieces;
            }),
            TextColumn::make('total_weight')->label('Total Weight')->formatStateUsing(function (Stock $record){
                return optional($record->stock)->total_weight;
            }),
            TextColumn::make('cbm')->label('CBM')->formatStateUsing(function (Stock $record){
                $stock_detail = \App\Models\StockEntryDetail::whereStockEntryId($record->stock_id);
                $cbm = $stock_detail->sum('cbm');
                return $cbm;
            }),
            TextColumn::make('cargo_value')->label('Cargo Value')->formatStateUsing(function (Stock $record){
                $value = str_replace(',','',$record->stock->cargo_value);
                return number_format((int)$value,'2').' '.optional($record->stock->currencyName)->code;
            }),
        ];
    }

    public function render()
    {
        return view('livewire.client.active-p-o');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        // TODO: Implement makeFilamentTranslatableContentDriver() method.
    }
}
