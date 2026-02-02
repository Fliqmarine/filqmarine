<?php

namespace App\Http\Livewire\Dashboard;

use App\Enums\ModeArrival;
use App\Models\AirportCode;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\Manifest;
use App\Models\ManifestDetail;
use App\Models\StockCharge;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use Carbon\Carbon;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class View extends ModalComponent implements HasTable
{
    use InteractsWithTable;

    public StockEntry $stockEntry;

    public $stockCharge ;

    public $station_code, $arrival_date, $entry_date, $vessel_po_no, $cargo_hsn, $country, $transit_no, $status, $fumigation_status;

    public $no_of_pieces, $total_weight, $cargo_value, $mode_of_arrival, $pickup_status, $comments, $vesselName, $clientName, $supplierName, $cargoDesc;

    public $currencyName;

    public function render()
    {
        return view('livewire.dashboard.view');
    }

    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    protected function getTableQuery(): Builder
    {
        return StockEntryDetail::Query()->whereStockEntryId($this->stockEntry->id);
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    public function isTableSearchable(): bool
    {
        return false;
    }

    protected function getTableColumns(): array
    {
        return[
          TextColumn::make('length')->label('Length'),
          TextColumn::make('width')->label('Width'),
          TextColumn::make('height')->label('Height'),
          TextColumn::make('pieces')->label('PCS'),
          TextColumn::make('weight')->label('Weight'),
          IconColumn::make('dg')->label('DG')->boolean(),
          IconColumn::make('medicine')->label('MEDICINE')->boolean(),
          TextColumn::make('package_type')->label('PACKAGE TYPE'),
          IconColumn::make('repacking_status')->label('REPACKING STATUS')->boolean(),
          TextColumn::make('cbm')->label('CBM'),
          TextColumn::make('cw_air')->label('CWT AIR'),
          TextColumn::make('cw_courier')->label('CWT Courier'),
          TextColumn::make('warehouse_location')->label('WHL'),
        ];
    }

    public function mount($stockEntryId)
    {
            $this->stockCharge = StockCharge::whereStockEntryId($stockEntryId)->get();
            $this->stockEntry = StockEntry::find($stockEntryId);
            $this->station_code = $this->stockEntry->stationName->station_code ?? '';
            $this->arrival_date = Carbon::parse($this->stockEntry->arrival_date)->format('d.m.Y') ?? '';
            $this->entry_date = Carbon::parse($this->stockEntry->entry_date)->format('d.m.Y') ?? '';
            $this->vesselName = $this->stockEntry->vesselName->vessel_name ?? '';
            $this->clientName = $this->stockEntry->clientName->name ?? '';
            $this->supplierName = $this->stockEntry->supplierName->name ?? '';
            $this->vessel_po_no = $this->stockEntry->vessel_po_no ?? '';
            $this->cargoDesc = $this->stockEntry->cargoDesc->description ?? '';
            $this->cargo_hsn = $this->stockEntry->cargo_hsn ?? '';
            $this->country = $this->stockEntry->country ?? '';
            $this->transit_no = $this->stockEntry->transit_no ?? '';
            $this->status = ucfirst($this->stockEntry->status) ?? '';
            $this->fumigation_status = $this->stockEntry->fumigation_status ?? '';
            $this->no_of_pieces = $this->stockEntry->no_of_pieces ?? '';
            $this->total_weight = $this->stockEntry->total_weight ?? '';
            $this->currencyName = $this->stockEntry->currencyName->code ?? '';
            $this->cargo_value = number_format($this->stockEntry->cargo_value) ?? '';
            $this->mode_of_arrival = $this->stockEntry->mode_of_arrival ?? '';
            $this->comments = $this->stockEntry->comments ?? '';
    }

    protected function getFormModel(): string
    {
        return StockEntry::class;
    }

    protected function getFormSchema(): array
    {
        $comment = $this->comments ? true : false;
        return [

            Fieldset::make('general_info')->label('General Info')->schema([
                TextInput::make('station_code')->label('Station Code')
                    ->disabled()
                    ->columnSpan(2),
                TextInput::make('arrival_date')->label('Arrival Date')
                    ->disabled()
                    ->columnSpan(2),
                TextInput::make('entry_date')->label('Entry Date')
                    ->disabled()
                    ->columnSpan(2),
                TextInput::make('vesselName')->label('Vessel Name')
                    ->disabled()
                    ->columnSpan(2),
                TextInput::make('clientName')->label('Client')
                    ->disabled()
                    ->columnSpan(2),
                TextInput::make('supplierName')->label('Supplier')
                    ->disabled()
                    ->columnSpan(2),
                TextInput::make('vessel_po_no')->label('Vessel PO Number')
                    ->disabled()
                    ->columnSpan(2),
                TextInput::make('cargoDesc')->label('Cargo')
                    ->disabled()
                    ->columnSpan(2),
                TextInput::make('cargo_hsn')->label('Cargo HSN Code')
                    ->disabled()
                    ->columnSpan(2),
                TextInput::make('country')->label('Country')
                    ->disabled()
                    ->columnSpan(2),
                TextInput::make('transit_no')->label('Transit Number')
                    ->disabled()
                    ->columnSpan(2),
                TextInput::make('status')->label('Status')
                    ->disabled()
                    ->columnSpan(2),
                TextInput::make('fumigation_status')->label('Fumigation Status')
                    ->disabled()
                    ->columnSpan(2),
                TextInput::make('no_of_pieces')->label('Number of Pieces')
                    ->disabled()
                    ->columnSpan(2),
                TextInput::make('total_weight')->label('Total Weight')
                    ->disabled()
                    ->columnSpan(2),
                TextInput::make('currencyName')->label('Currency')
                    ->disabled()
                    ->columnSpan(2),
                TextInput::make('cargo_value')->label('Cargo Value')
                    ->disabled()
                    ->columnSpan(2),
                TextInput::make('mode_of_arrival')->label('Mode of Arrival')
                    ->disabled()
                    ->columnSpan(2),
                TextInput::make('pickup_status')->label('Pickup Status')
                    ->disabled()
                    ->columnSpan(2),
                RichEditor::make('comments')
                    ->disabled()
                    ->visible($comment)
                    ->columnSpan(2),
                ])->columns(12),
        ];
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        // TODO: Implement makeFilamentTranslatableContentDriver() method.
    }
}
