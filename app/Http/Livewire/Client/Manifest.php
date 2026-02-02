<?php

namespace App\Http\Livewire\Client;

use App\Enums\ManifestStatus;
use App\Models\AdHocQuote;
use App\Models\ContactVessel;
use App\Models\Stock;
use App\Models\StockEntryDetail;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Livewire\Component;

class Manifest extends Component implements HasTable, HasForms
{
    use InteractsWithTable, InteractsWithForms;

    protected function getTableQuery()
    {
        return \App\Models\Manifest::query()->whereNotIn('status',['PreAlert Stage 4'])->whereClientId(\App\Helpers\Helper::contactListId(auth()->id()))->orderByDesc('id');
    }

    public function isTableSearchable(): bool
    {
        return true;
    }

    protected function applySearchToTableQuery(Builder $query): Builder
    {
        if (filled($searchQuery = $this->getTableSearch())) {

            $vessel = ContactVessel::where('vessel_name','like', "%".$searchQuery."%")->pluck('id')->toArray();
            if(count($vessel) > 0){
                $query->where(function ($query) use ($vessel) {
                    foreach ($vessel as $id) {
                        $query->orWhereJsonContains('vessel_id', (string)$id);
                    }

                });
            }else{
                $query->where('manifest_code','like', "%".$searchQuery."%");
            }

//            $query->dd();
        }

        return $query;
    }

    public function getTableColumns(): array
    {

        return [
//            TextColumn::make('location')->getStateUsing(function (\App\Models\Manifest $record){
//                return optional($record->quote->stationName)->country;
//            }),
            TextColumn::make('location')->getStateUsing(function (\App\Models\Manifest $record) {
                return optional(optional($record->quote)->stationName)->country;
            }),
            TextColumn::make('mode')->getStateUsing(function (\App\Models\Manifest $record){
                return implode(',', $record->mode_of_arrival);
            }),
            TextColumn::make('vessel_id')->label('Vessel Name')->getStateUsing(function (\App\Models\Manifest $record) {
                $vessalName = \App\Helpers\Helper::getVesselName($record->vessel_id) ?? '-';
                return $vessalName;
            })->searchable(),
            TextColumn::make('manifest_code')->label('Manifest No')->getStateUsing(function (\App\Models\Manifest $record){
                return optional($record)->manifest_code;
            })->action(function (\App\Models\Manifest $record) {

                    return $this->dispatch('openSlideover', 'manifest-detail', ['manifest_id' => $record->id,'vessel_id' => '']);

            })->searchable(),
            TextColumn::make('pieces')->label('NO OF PCS')->getStateUsing(function (\App\Models\Manifest $record){
                $stock = \App\Models\Stock::whereManifestId($record->id)->pluck('stock_id')->toArray();
                $package = \App\Models\StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('pieces');
                return $package;
            }),
            TextColumn::make('total_weight')->getStateUsing(function (\App\Models\Manifest $record){
                $stock = \App\Models\Stock::whereManifestId($record->id)->pluck('stock_id')->toArray();
                $weight = \App\Models\StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('weight');
                return $weight;
            }),
            TextColumn::make('origin')->getStateUsing(function (\App\Models\Manifest $record){
                return $record->quote ? optional($record->quote->originAirport)->airport_name_code : ' ';
            }),
            TextColumn::make('destination')->getStateUsing(function (\App\Models\Manifest $record){
                return $record->quote ? optional($record->consigneeAirport)->airport_name_code : ' ';
            }),
            TextColumn::make('activation')->label('ETA')->date('d-m-Y'),
            TextColumn::make('deadline')->label('ETD')->date('d-m-Y'),
        ];
    }

    public function render()
    {
        return view('livewire.client.manifest');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
