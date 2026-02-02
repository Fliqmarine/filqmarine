<?php

namespace App\Http\Livewire\Client;

use App\Enums\StageStatus;
use App\Helpers\Helper;
use App\Models\Stock;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Livewire\Component;

class ShipmentDelivered extends Component implements HasTable
{
    use InteractsWithTable;

    public $vessel_id, $client_id, $activeManifestIds;

    public function mount($vessel_id)
    {
        $this->vessel_id = $vessel_id;
        $this->client_id = Helper::contactListId(auth()->id());
    }

    protected function getTableQuery()
    {
        $activeManifestIds = Stock::whereClientId($this->client_id)->whereVesselId($this->vessel_id)->whereNotNull('pre_alert_id')->pluck('pre_alert_id')->toArray();
        $this->activeManifestIds = array_filter($activeManifestIds);
        return \App\Models\PreAlert::whereIn('id', $this->activeManifestIds)->where('stage_status',StageStatus::Stage4)->orderByDesc('id');
    }


    protected function getTableColumns(): array
    {
        $vessel_id = $this->vessel_id;
        return [
            TextColumn::make('location')->formatStateUsing(function (\App\Models\PreAlert $record) {
                return optional($record->quote->stationName)->country;
            }),
            TextColumn::make('mode')->formatStateUsing(function (\App\Models\PreAlert $record) {
                return implode(',', $record->manifest->mode_of_arrival);
            }),
            TextColumn::make('manifest_no')->formatStateUsing(function (\App\Models\PreAlert $record) {
                return optional($record->manifest)->manifest_code;
            })->action(function (\App\Models\PreAlert $record) use($vessel_id) {
                return $this->dispatch('openSlideover', 'manifest-detail', ['manifest_id' => $record->manifest_id, 'vessel_id' => $vessel_id]);
            }),
            TextColumn::make('pieces')->label('NO OF PCS')->formatStateUsing(function (\App\Models\PreAlert $record) {
                $stock = \App\Models\Stock::whereManifestId($record->manifest_id)->pluck('stock_id')->toArray();
                $package = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $stock)->sum('pieces');
                return $package;
            }),
            TextColumn::make('total_weight')->formatStateUsing(function (\App\Models\PreAlert $record) {
                $stock = \App\Models\Stock::whereManifestId($record->manifest_id)->pluck('stock_id')->toArray();
                $weight = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $stock)->sum('weight');
                return $weight;
            }),
            TextColumn::make('origin')->formatStateUsing(function (\App\Models\PreAlert $record) {
                return $record->quote ? optional($record->quote->originAirport)->airport_name_code : ' ';
            }),
            TextColumn::make('destination')->formatStateUsing(function (\App\Models\PreAlert $record) {
                return $record->quote ? optional($record->quote->destinationAirport)->airport_name_code : ' ';
            }),
            TextColumn::make('pre_alert_eta')->label('ETA')->date('d-m-Y'),
            TextColumn::make('pre_alert_etd')->label('ETD')->date('d-m-Y'),
        ];
    }

    public function render()
    {
        return view('livewire.client.shipment-delivered');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        // TODO: Implement makeFilamentTranslatableContentDriver() method.
    }
}
