<?php

namespace App\Http\Livewire\Manifest;

use App\Enums\ModeArrival;
use App\Enums\QuoteRequestStatus;
use App\Enums\StockEntryStatus;
use App\Models\AirportCode;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\Manifest;
use App\Models\ManifestDetail;
use App\Models\QuoteRequest;
use App\Models\QuoteTariff;
use App\Models\QuoteTariffCharge;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use App\Models\TariffTemplate;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Icetalker\FilamentTableRepeater\Forms\Components\TableRepeater;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class View extends ModalComponent implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public Manifest $manifest;

    public $quoteRequest;

    public $client_id, $vessel_id, $station_code, $mode_of_arrival, $activation, $deadline, $notify_party;

    public $consignee_id, $address, $country, $telephone, $email, $consignee_airport_code;

    public $is_quote_request, $agent_instruction, $customer_po_ref;

    public $stockEntry = [], $stockEntryTransit, $manifest_details, $revisionText = [];

    public $totalPcs, $totalWeight, $totalCBM, $totalValue, $is_for_revision, $origin_airport_code;

    public $tariff_details = [];

    public $tariff_template, $total_kg, $total_orders, $total_hub_price, $total_hub_rate, $quoteCharge, $total_client_rate, $total_client_price, $quote_tariff_profit;

    public $isShowHubPrice = true, $isShowClientPrice = true, $isHubPriceDisabled = true, $isClientPriceDisabled = true, $isTariffNameDisabled = true;

    public function mount($manifestId)
    {
        $this->manifest = Manifest::find($manifestId);
        $this->client_id = $this->manifest->client_id;
        $this->vessel_id = $this->manifest->vessel_id;
        $this->station_code = $this->manifest->station_code;
        $this->mode_of_arrival = $this->manifest->mode_of_arrival;
        $this->activation = $this->manifest->activation ? Carbon::parse($this->manifest->activation)->format('Y-m-d') : null;
        $this->deadline = $this->manifest->deadline ? Carbon::parse($this->manifest->deadline)->format('Y-m-d') : null;
        $this->consignee_id = $this->manifest->consignee_id;
        $this->email = $this->manifest->consignee_details->email;
        $this->telephone = $this->manifest->consignee_details->telephone_no;
        $this->address = $this->manifest->consignee_details->address;
        $this->country = $this->manifest->consignee_details->country;
        $this->notify_party = $this->manifest->notify_party;
        $this->consignee_airport_code = $this->manifest->consignee_airport_code;
        $this->is_quote_request = $this->manifest->is_quote_request ?? '1';
        $this->agent_instruction = $this->manifest->agent_instruction;
        $this->customer_po_ref = $this->manifest->customer_po_ref;

        $this->quoteRequest = QuoteRequest::find($this->manifest->quote_id);
        $this->tariff_template = $this->quoteRequest->tariff_template_id ?? '';
        $this->origin_airport_code = $this->quoteRequest->origin_airport_code ?? '';
//        $quoteTariffs = QuoteTariff::whereQuoteId($this->quoteRequest->id)->get();
        $quoteTariffs = QuoteTariff::whereQuoteId($this->quoteRequest?->id)->get();

        $this->quoteCharge = QuoteTariffCharge::whereQuoteId($this->quoteRequest?->id)->first();
        $this->total_kg = $this->quoteCharge->hub_total_kg ?? null;
        $this->total_orders = $this->quoteCharge->hub_no_of_orders ?? null;

        $this->manifest_details = ManifestDetail::whereManifestId($this->manifest->id)->get();

        foreach ($this->manifest_details as $index => $stockEntryTransit){
            $this->stockEntryTransit[] = $stockEntryTransit->stock_entry_id;
        }

//        $stockTransitIds = array_values($this->stockEntryTransit);
        $stockTransitIds = array_values($this->stockEntryTransit ?? []);
        $stockIds = array_values($this->stockEntry);
        $stockIds = array_merge($stockIds, $stockTransitIds);

        $this->totalPcs = StockEntry::whereIn('id', $stockIds)->sum('no_of_pieces');
        $this->totalWeight = StockEntry::whereIn('id', $stockIds)->sum('total_weight');
        $this->totalValue = StockEntry::whereIn('id', $stockIds)->get()->sum('usd_amount');
        $this->totalCBM = StockEntryDetail::whereIn('stock_entry_id', $stockIds)->sum('cbm');

        $entries = StockEntry::whereIn('id', $stockIds)->get();
        foreach ($entries as $entry){
            $this->totalValue += $entry->usdValue();
        }

        if ($this->quoteRequest && $this->quoteRequest->status != QuoteRequestStatus::HubPending) {
            foreach ($quoteTariffs as $quoteTariff) {
//            $this->quoteTariffId[] = $quoteTariff->id;
//            $this->tariffList[] =  $quoteTariff->id;

                $this->tariff_details[] = [
                    'quote_tariff_id' => $quoteTariff->id,
                    'tariff_id' => $quoteTariff->tariff_id,
                    'calculation_rule' => $quoteTariff->tariff->calculation_rule ?? null,
                    'tariff_name' => $quoteTariff->tariff_name,
                    'hub_rate' => $quoteTariff->hub_rate,
                    'hub_price' => $quoteTariff->hub_amount,
                    'client_rate' => $quoteTariff->client_rate,
                    'client_price' => $quoteTariff->client_amount
                ];
            }
        }

        $this->total_hub_price = $this->quoteCharge->total_hub_price ?? 0;
        $this->total_client_price = $this->quoteCharge->total_client_price ?? 0;
        $profit = $this->total_client_price - $this->total_hub_price;
        if ($this->total_hub_price > 0) {
            $this->quote_tariff_profit = number_format(($profit * 100) / $this->total_hub_price, 2) . ' %';
        }
        $this->isTariffNameDisabled = true;

    }

    public function updated($value)
    {

        if ($value === 'client_id' or $value === 'vessel_id' or $value === 'station_code') {
            $this->stockEntry = [];
        }
        $stockTransitIds = array_values($this->stockEntryTransit);
        $stockIds = array_values($this->stockEntry);
        $stockIds = array_merge($stockIds, $stockTransitIds);

        $this->totalPcs = StockEntry::whereIn('id', $stockIds)->sum('no_of_pieces');
        $this->totalWeight = StockEntry::whereIn('id', $stockIds)->sum('total_weight');
        $this->totalValue = StockEntry::whereIn('id', $stockIds)->get()->sum('usd_amount');
        $this->totalCBM = StockEntryDetail::whereIn('stock_entry_id', $stockIds)->sum('cbm');

        $entries = StockEntry::whereIn('id', $stockIds)->get();
        foreach ($entries as $entry){
            $this->totalValue += $entry->usdValue();
        }


    }

    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    protected function getFormModel(): string
    {
        return Manifest::class;
    }

    protected function getFormSchema(): array
    {
        return [

            Fieldset::make('manifest_details')->label('Manifest Details')->schema([
                Select::make('client_id')->label('Client')
                    ->required()
                    ->disabled()
                    ->relationship('client','name',fn(Builder $query) => $query->where('group_id','1'))
                    ->searchable()
                    ->columnSpan(2),
                Select::make('vessel_id')
                    ->label('Vessel')
                    ->disabled()
                    ->multiple()
                    ->required()
                    ->disabled()
                    ->searchable()
                    ->options(ContactVessel::all()->pluck('vessel_detail', 'id'))->searchable()->columnSpan(2)
                    ->columnSpan(2),
                Select::make('station_code')
                    ->required()
                    ->disabled()
                    ->searchable()
                    ->relationship('stationCode', 'station_code',
                        fn(Builder $query) => $query->whereIn('group_id', [2, 3, 4, 5, 6])->whereNotNull('station_code'))
                    ->columnSpan(1),
                Select::make('mode_of_arrival')
                    ->required()
                    ->options(ModeArrival::asSelectArray())
                    ->searchable()
                    ->disabled()
                    ->columnSpan(2),
                Group::make()->schema([
                    DatePicker::make('activation')->required()->closeOnDateSelection()->columnSpan(1)
                        ->disabled(),
                    DatePicker::make('deadline')->required()->closeOnDateSelection()->columnSpan(1)
                        ->disabled(),
                ])->columns(2)->columnSpan(3),
                Select::make('origin_airport_code')
                    ->reactive()
                    ->disabled()
                    ->label(function (callable $get){
                        if($get('mode_of_arrival') == 'Onboard Delivery'){
                            return 'Port Code';
                        }
                        return 'Airport Code(Origin)';
                    })
                    ->relationship('destinationAirport', 'airport_code')->preload()
                    ->searchable()
                    ->getOptionLabelFromRecordUsing(fn(AirportCode $record) => $record->airport_code_name)
                    ->required()->columnSpan(2)
            ])->columns(12),
            Group::make()->schema([
                Fieldset::make('consignee_details')->label('Consignee Details')->schema([

                    Group::make()->schema([
                        Select::make('consignee_id')->label('Consignee')->required()->reactive()
                            ->relationship('consignee_details', 'name', fn(Builder $query) => $query)
                            ->preload()->placeholder('Select')
                            ->searchable()
                            ->disabled()
                            ->afterStateUpdated(function (callable $get, callable $set) {
                                $consignee = $get('consignee_id');
                                if ($consignee) {
                                    $contactList = ContactList::find($consignee);
                                    $set('country', $contactList->country);
                                    $set('consignee_airport_code', $contactList->airPortCodeList->airport_code);
                                    $set('address', $contactList->address);
                                    $set('email', $contactList->email);
                                    $set('telephone', $contactList->telephone_no);
                                    $set('notify_party', $contactList->notify_party);
                                } else {
                                    $set('country', null);
                                    $set('consignee_airport_code', null);
                                    $set('address', null);
                                    $set('email', null);
                                    $set('telephone', null);
                                    $set('notify_party', null);
                                }
                            })
                            ->getOptionLabelFromRecordUsing(function (ContactList $record) {
                                $airportCode = $record->airPortCodeList?->airport_code ?? '';
                                $groupName = $record->groupName?->name ?? 'No Group';
                                $result  = e($record->name) . ' ';
                                $result .= '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white bg-primary-500 whitespace-pre">'
                                    . e($groupName) .
                                    '</span> - ';
                                $result .= e($record->email ?? '');
                                if ($airportCode) {
                                    $result .= '<span style="float:right">' . e($airportCode) . '</span>';
                                }
                                if ($record->address) {
                                    $result .= '<br><small>' . e($record->address) . '</small>';
                                }
                                return $result;
                            })->allowHtml()
                            ->columnSpan(4),
                        TextInput::make('country')->disabled()->columnSpan(2)
                            ->disabled(),
                        Select::make('consignee_airport_code')->label('Airport Code (Destination)')
                            ->relationship('consigneeAirport', 'airport_code', function (Builder $query, callable $get) {
                                if ($get('country')) {
                                    return $query->whereCountryName($get('country'));
                                }
                                return $query;
                            })->preload()
                            ->disabled()
                            ->searchable()
                            ->getOptionLabelFromRecordUsing(fn(AirportCode $record) => $record->airport_code_name)
                            ->required()->columnSpan(2),

                    ])->columnSpan(8)->columns(8),

                    Group::make()->schema([
                        Textarea::make('address')->rows(5)
                            ->disabled()
                    ])->columnSpan(3),

                    Group::make()->schema([
                        TextInput::make('email')
                            ->disabled(),
                        TextInput::make('telephone')
                            ->disabled(),
                    ])->columnSpan(2),

                    Group::make()->schema([
                        Textarea::make('notify_party')->rows(5)
                            ->disabled()
                    ])->columnSpan(3),


                ])->columnSpan(8)->columns(8),


                Fieldset::make('instructions')->label('Instructions')->schema([
                    Radio::make('is_quote_request')->label('Do you want to ship the items now or receive a quote?')
                        ->options([
                            '0' => 'Proceed with quote ref number',
                            '1' => 'Proceed without quote'
                        ])->columnSpan(6)
                        ->disabled(),
                    Textarea::make('agent_instruction')->label('Instructions to Origin Agent')->rows(2)->columnSpan(4)
                        ->disabled(),
                    TextInput::make('customer_po_ref')->columnSpan(2)
                        ->disabled(),
                ])->columnSpan(4)->columns(6),


            ])->columns(12),
        ];
    }

    protected function getTariffFormSchema(): array
    {
        return [
            Group::make()->schema([
                Fieldset::make('quote_tariff_details')->label('Quote Tariff Details')->schema([
                    Select::make('tariff_template')->label('Tariff Template')->searchable()->reactive()
                        ->options(TariffTemplate::whereIn('mode_of_transport', $this->mode_of_arrival)->pluck('name', 'id'))
                        ->columnSpan(2)->disabled(function () {
//                            if ($this->quoteRequest->status == QuoteRequestStatus::HubPending) {
                                if ($this->quoteRequest && $this->quoteRequest->status == QuoteRequestStatus::HubPending) {
                                return false;
                            }
                            return true;
                        })
                        ->disabled(),
                    TextInput::make('total_kg')->columnSpan(2)->reactive()->disabled(true),
                    TextInput::make('total_orders')->columnSpan(2)->reactive()->disabled(true),
                    TableRepeater::make('tariff_details')->schema([
                        Hidden::make('quote_tariff_id'),
                        Hidden::make('tariff_id'),
                        Hidden::make('calculation_rule'),
                        TextInput::make('tariff_name')->label('Tariff')->disabled($this->isTariffNameDisabled),
                        TextInput::make('hub_rate')->label('Hub Rate')->disabled($this->isHubPriceDisabled),
                        TextInput::make('hub_price')->label('Hub Price')->disabled($this->isHubPriceDisabled),
                        TextInput::make('client_rate')->label('Client Rate')->disabled($this->isClientPriceDisabled),
                        TextInput::make('client_price')->label('Client Price')->disabled($this->isClientPriceDisabled),
                    ])->orderable(false)->columnSpan(6)->reactive()->disableItemCreation(function () {
//                        if ($this->quoteRequest->status == QuoteRequestStatus::HubPending) {
                            if ($this->quoteRequest && $this->quoteRequest->status == QuoteRequestStatus::HubPending) {
                            return false;
                        }
                        return true;
                    })->disableItemDeletion(function () {
//                        if ($this->quoteRequest->status == QuoteRequestStatus::HubPending) {
                            if ($this->quoteRequest && $this->quoteRequest->status == QuoteRequestStatus::HubPending) {
                            return false;
                        }
                        return true;
                    }),
                    Group::make()->schema([
                        Group::make()->columnSpan(3),
                        TextInput::make('total_hub_price')->label('Total Hub Price')->visible($this->isShowHubPrice)
                            ->inlineLabel()->disabled()->columnSpan(3),
                        Group::make()->columnSpan(3),
                        TextInput::make('total_client_price')->label('Total Client Price')->visible($this->isShowClientPrice)
                            ->inlineLabel()->disabled()->columnSpan(3),
                        Group::make()->columnSpan(3),
                        TextInput::make('quote_tariff_profit')->label('Profit (%)')->visible($this->isShowHubPrice)
                            ->inlineLabel()->disabled()->columnSpan(3),
                    ])->columnSpan(6)->columns(6)
                ])->columns(6)->columnSpan(6),
            ])->columns(12)
        ];
    }

    protected function getForms(): array
    {
        return [
            'manifestForm' => $this->makeForm()
                ->schema($this->getFormSchema())
                ->model($this->manifest),
            'tariffForm' => $this->makeForm()
                ->schema($this->getTariffFormSchema())
                ->model($this->quoteRequest),
        ];
    }

    protected function getTableQuery(): Builder|Relation
    {
        return StockEntry::query()->whereStatus(StockEntryStatus::InProcess);
    }

    protected function applySearchToTableQuery(Builder $query): Builder
    {
        if ($this->client_id){
            $query->where('client', $this->client_id);
        }
        if ($this->vessel_id){
            $query->whereIn('vessel', $this->vessel_id);
        }
        if ($this->station_code){
            $query->where('station_code', $this->station_code);
        }
        return $query;
    }


    public function render()
    {
        return view('livewire.manifest.view');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        // TODO: Implement makeFilamentTranslatableContentDriver() method.
    }
}
