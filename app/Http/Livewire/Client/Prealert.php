<?php

namespace App\Http\Livewire\Client;

use App\Models\ContactVessel;
use Carbon\Carbon;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class Prealert extends Component implements HasTable, HasForms
{
    use InteractsWithTable, InteractsWithForms;

    protected function getTableQuery()
    {
        $today = Carbon::now()->format('Y-m-d');
        $endDate = Carbon::now()->subDays(90)->format('Y-m-d');
        return \App\Models\PreAlert::query()->whereClientId(\App\Helpers\Helper::contactListId(auth()->id()))->where('pre_alert_eta','<=',$today)->where('pre_alert_eta','>=',$endDate)->orderByDesc('id');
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
                $query->where('pre_alert_code','like', "%".$searchQuery."%");
            }

//            $query->dd();
        }

        return $query;
    }

    public function getTableColumns(): array
    {

        return [
            TextColumn::make('location')->getStateUsing(function (\App\Models\PreAlert $record){
                return optional($record->quote->stationName)->country;
            }),
            TextColumn::make('mode')->getStateUsing(function (\App\Models\PreAlert $record){
                return implode(',', $record->manifest->mode_of_arrival);
            }),
            TextColumn::make('vessel_id')->label('Vessel Name')->getStateUsing(function (\App\Models\PreAlert $record) {
                $vessalName = \App\Helpers\Helper::getVesselName($record->manifest->vessel_id) ?? '-';
                return $vessalName;
            }),
            TextColumn::make('pre_alert_code')->label('Manifest No')->getStateUsing(function (\App\Models\PreAlert $record){
                return optional($record->manifest)->manifest_code;
            })->action(function (\App\Models\PreAlert $record) {

                return $this->dispatch('openSlideover', 'manifest-detail', ['manifest_id' => $record->manifest_id,'vessel_id' => '']);

            })->searchable(),
            TextColumn::make('pieces')->label('NO OF PCS')->getStateUsing(function (\App\Models\PreAlert $record){
                $stock = \App\Models\Stock::whereManifestId($record->manifest_id)->pluck('stock_id')->toArray();
                $package = \App\Models\StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('pieces');
                return $package;
            }),
            TextColumn::make('total_weight')->getStateUsing(function (\App\Models\PreAlert $record){
                $stock = \App\Models\Stock::whereManifestId($record->manifest_id)->pluck('stock_id')->toArray();
                $weight = \App\Models\StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('weight');
                return $weight;
            }),
            TextColumn::make('origin')->getStateUsing(function (\App\Models\PreAlert $record){
                return $record->quote ? optional($record->quote->originAirport)->airport_name_code : ' ';
            }),
            TextColumn::make('destination')->getStateUsing(function (\App\Models\PreAlert $record){
                return $record->quote ? optional($record->manifest->consigneeAirport)->airport_name_code : ' ';
            }),
            TextColumn::make('pre_alert_eta')->label('ETA')->date('d-m-Y'),
            TextColumn::make('pre_alert_etd')->label('ETD')->date('d-m-Y'),
        ];
    }

    public function render()
    {
        return view('livewire.client.prealert');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
