<?php

namespace App\Http\Livewire\Client;

use App\Enums\ManifestStatus;
use App\Enums\StockEntryStatus;
use App\Helpers\Helper;
use App\Models\Stock;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Livewire\Component;

class ActiveManifest extends Component implements HasTable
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
        $activeManifestIds = Stock::whereClientId($this->client_id)->whereVesselId($this->vessel_id)->whereNull('pre_alert_id')->pluck('manifest_id')->toArray();
        $this->activeManifestIds = array_filter($activeManifestIds);
            return \App\Models\Manifest::whereIn('id', $this->activeManifestIds)->whereIn('status',[ManifestStatus::ManifestSent, ManifestStatus::ManifestCreated])->orderByDesc('id');
    }


    protected function getTableColumns(): array
    {
        $vessel_id = $this->vessel_id;
            return [
                TextColumn::make('location')->formatStateUsing(function (\App\Models\Manifest $record) {
                    return optional($record->quote->stationName)->country;
                }),
                TextColumn::make('mode')->formatStateUsing(function (\App\Models\Manifest $record) {
                    return implode(',', $record->mode_of_arrival);
                }),
                TextColumn::make('manifest_no')->formatStateUsing(function (\App\Models\Manifest $record) {
                    return optional($record)->manifest_code;
                })->action(function (\App\Models\Manifest $record) use($vessel_id) {
                    return $this->dispatch('openSlideover', 'manifest-detail', ['manifest_id' => $record->id,'vessel_id' => $vessel_id]);
                }),
                TextColumn::make('pieces')->label('NO OF PCS')->formatStateUsing(function (\App\Models\Manifest $record) {
                    $stock = \App\Models\Stock::whereManifestId($record->id)->pluck('stock_id')->toArray();
                    $package = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $stock)->sum('pieces');
                    return $package;
                }),
                TextColumn::make('total_weight')->formatStateUsing(function (\App\Models\Manifest $record) {
                    $stock = \App\Models\Stock::whereManifestId($record->id)->pluck('stock_id')->toArray();
                    $weight = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $stock)->sum('weight');
                    return $weight;
                }),
                TextColumn::make('origin')->formatStateUsing(function (\App\Models\Manifest $record) {
                    return $record->quote ? optional($record->quote->originAirport)->airport_name_code : ' ';
                }),
                TextColumn::make('destination')->formatStateUsing(function (\App\Models\Manifest $record) {
                    return $record->quote ? optional($record->quote->destinationAirport)->airport_name_code : ' ';
                }),
                TextColumn::make('activation')->label('ETA')->date('d-m-Y'),
                TextColumn::make('deadline')->label('ETD')->date('d-m-Y'),
            ];
    }

    public function render()
    {
        return view('livewire.client.active-manifest');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        // TODO: Implement makeFilamentTranslatableContentDriver() method.
    }
}
