<?php

namespace App\Http\Livewire\Manifest;

use App\Enums\ModeArrival;
use App\Enums\QuoteRequestStatus;
use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Filament\Pages\ManifestList;
use App\Helpers\Helper;
use App\Models\AirportCode;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\CurrencyRate;
use App\Models\EmailAlert;
use App\Models\Manifest;
use App\Models\ManifestDetail;
use App\Models\ManifestRevision;
use App\Models\ManifestVessel;
use App\Models\QuoteRequest;
use App\Models\QuoteTariff;
use App\Models\QuoteTariffCharge;
use App\Models\Stock;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use App\Models\TariffTemplate;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Icetalker\FilamentTableRepeater\Forms\Components\TableRepeater;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use LivewireUI\Modal\ModalComponent;
use PragmaRX\Countries\Package\Countries;

class Edit extends ModalComponent implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public Manifest $manifest;

    public $quoteRequest;

    public $client_id, $vessel_id, $station_code, $mode_of_arrival, $activation, $deadline, $notify_party;

    public $consignee_id, $consignee_address, $country, $telephone, $email, $consignee_airport_code;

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
        $address = $this->manifest->consignee_address ?? $this->manifest->consignee_details->address;

        $this->consignee_address = str_replace(
            [
                'â€“', 'â€™', 'â€œ', 'â€˜', 'â€', 'â€¡', 'â„¢', 'â€œ', 'â€˜', 'â€Ÿ',
                '“', '”', '‘', '’', '–', '—', // Add more as necessary
            ],
            [
                '-', "'", '"', "'", '€', '©', '™', '"', "'", '"', // Correct versions
            ],
            $address
        );
        $this->country = $this->manifest->consignee_details->country;
        $this->notify_party = $this->manifest->notify_party;
        $this->consignee_airport_code = $this->manifest->consignee_airport_code;
        $this->is_quote_request = $this->manifest->is_quote_request ?? '1';
        $this->agent_instruction = $this->manifest->agent_instruction;
        $this->customer_po_ref = $this->manifest->customer_po_ref;

        $this->quoteRequest = QuoteRequest::find($this->manifest->quote_id);
        $this->tariff_template = $this->quoteRequest->tariff_template_id;
        $this->origin_airport_code = $this->quoteRequest->origin_airport_code;
        $quoteTariffs = QuoteTariff::whereQuoteId($this->quoteRequest->id)->get();
        $this->quoteCharge = QuoteTariffCharge::whereQuoteId($this->quoteRequest->id)->first();
        $this->total_kg = $this->quoteCharge->hub_total_kg ?? null;
        $this->total_orders = $this->quoteCharge->hub_no_of_orders ?? null;

        $this->manifest_details = ManifestDetail::whereManifestId($this->manifest->id)->get();

        foreach ($this->manifest_details as $index => $stockEntryTransit){
            $this->stockEntryTransit[$stockEntryTransit->stock_entry_id] = !empty($stockEntryTransit->stock_entry_id);
        }

        $stockTransitIds = array_keys($this->stockEntryTransit);
        $stockIds = array_values($this->stockEntry);
        $stockIds = array_merge($stockIds, $stockTransitIds);

        $this->totalPcs = StockEntry::whereIn('id', $stockIds)->sum('no_of_pieces');
        $this->totalWeight = StockEntry::whereIn('id', $stockIds)->sum('total_weight');
        $this->totalValue = StockEntry::whereIn('id', $stockIds)->get()->sum('usd_amount');
        $this->totalCBM = StockEntryDetail::whereIn('stock_entry_id', $stockIds)->sum('cbm');

        $entries = StockEntry::whereIn('id', $stockIds)->whereNotIn('id',['79','80','81','88','99','106','110','111',
            '112','159','192','220','336','337','347','375',
            '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516'])->get();
        foreach ($entries as $entry){
            $this->totalValue += $entry->usdValue();
        }

        if ($this->quoteRequest->status != QuoteRequestStatus::HubPending) {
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

        if ($value !== 'mode_of_arrival' or $value !== 'consignee_id' or $value !== 'origin_airport_code' or $value !== 'consignee_id' or $value !== 'consignee_airport_code' or $value !== 'country') {
            $stockTransitIds = array_keys($this->stockEntryTransit);
            $stockIds = array_values($this->stockEntry);
            $stockIds = array_merge($stockIds, $stockTransitIds);

            $this->totalPcs = StockEntry::whereIn('id', $stockIds)->sum('no_of_pieces');
            $this->totalWeight = StockEntry::whereIn('id', $stockIds)->sum('total_weight');
            $this->totalValue = StockEntry::whereIn('id', $stockIds)->get()->sum('usd_amount');
            $this->totalCBM = StockEntryDetail::whereIn('stock_entry_id', $stockIds)->sum('cbm');

            $entries = StockEntry::whereIn('id', $stockIds)->get();
            foreach ($entries as $entry) {
                $this->totalValue += $entry->usdValue();
            }

        }


    }

    public function goToEdit($stockEntryId)
    {
        return $this->dispatch('openModal', component: 'manifest.stock-edit', arguments: ['manifestId' => $this->manifest->id, 'stockEntryId' => $stockEntryId]);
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
//                ->relationship('client','name',fn(Builder $query) => $query->where('group_id','1'))
                ->searchable()
                ->options(function (callable $get) {
                    if ($get('linkRef')) {
                        $quote = QuoteRequest::find($get('linkRef'));
                        return ContactList::where('id',$quote->client_id)->where('active','=',1)->pluck('name','id')->toArray();
                    }
                    return ContactList::where('group_id','1')->where('active','=',1)->pluck('name','id')->toArray();
                })
                ->getSearchResultsUsing(function (string $search) {
                    return ContactList::where('name', 'like', '%' . $search . '%')->where('group_id','1')->pluck('name','id')->toArray();
                })
                ->placeholder('Select')
                ->columnSpan(2),
            Select::make('vessel_id')
                ->label('Vessel')
                ->multiple()
                ->required()
//                ->disabled()
                ->searchable()
                ->placeholder('Select')
                ->options(ContactVessel::all()->pluck('vessel_detail', 'id'))
                ->getSearchResultsUsing(function (string $search) {
                    return ContactVessel::where('vessel_name', 'like', '%' . $search . '%')->get()->pluck('vessel_detail','id')->toArray();
                })
                ->columnSpan(2),
            Select::make('station_code')
                ->required()
                ->searchable()->options(function () {
                    return ContactList::whereIn('group_id', [2, 3, 4, 5, 6])->whereNotNull('station_code')->pluck('station_code','id')->toArray();
                })
                ->getSearchResultsUsing(function (string $search) {
                    return ContactList::where('station_code', 'like', '%' . $search . '%')->whereIn('group_id', [2, 3, 4, 5, 6])->whereNotNull('station_code')->pluck('station_code','id')->toArray();
                })
                ->placeholder('Select')
//                ->relationship('stationCode', 'station_code',
//                    fn(Builder $query) => $query->whereIn('group_id', [2, 3, 4, 5, 6])->whereNotNull('station_code'))
                ->columnSpan(1),
            Select::make('mode_of_arrival')
                ->required()
                ->placeholder('Select')
                ->options(ModeArrival::asSelectArray())
                ->searchable()
                ->columnSpan(2),
                Group::make()->schema([
                    DatePicker::make('activation')->required()->closeOnDateSelection()->columnSpan(1)
                        ->reactive()
                        ->afterStateUpdated(function (callable $get, callable $set) {
                            // Update only dependent fields explicitly
                            $activationDate = $get('activation');
                            if ($activationDate) {
                                $set('activation', $activationDate); // Example of logic
                            }
                        }),
                    DatePicker::make('deadline')->required()->closeOnDateSelection()->columnSpan(1)
                        ->reactive()
                        ->afterStateUpdated(function (callable $get, callable $set) {
                            // Update only dependent fields explicitly
                            $deadlineDate = $get('deadline');
                            if ($deadlineDate) {
                                $set('deadline', $deadlineDate); // Example of logic
                            }
                        }),
                ])->columns(2)->columnSpan(3),
                Select::make('origin_airport_code')
                    ->reactive()
                    ->placeholder('Select')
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
                             ->afterStateUpdated(function (callable $get, callable $set) {
                                 $consignee = $get('consignee_id');
                                 if ($consignee) {
                                     $contactList = ContactList::find($consignee);
                                     $set('country', $contactList->country);
                                     if($contactList->airport_code){
                                        $airportCode = AirportCode::find($contactList->airport_code);
                                         $set('consignee_airport_code', $airportCode->id);
                                     }else{
                                         $set('consignee_airport_code', null);
                                     }
//                                     optional($contactList->airPortCodeList)->airport_code ? $set('consignee_airport_code', $contactList->airPortCodeList->airport_code)
//                                         : $set('consignee_airport_code', null);
                                     $address = $contactList->address;
                                     $address = str_replace(
                                         [
                                             'â€“', 'â€™', 'â€œ', 'â€˜', 'â€', 'â€¡', 'â„¢', 'â€œ', 'â€˜', 'â€Ÿ',
                                             '“', '”', '‘', '’', '–', '—', // Add more as necessary
                                         ],
                                         [
                                             '-', "'", '"', "'", '€', '©', '™', '"', "'", '"', // Correct versions
                                         ],
                                         $address
                                     );

                                     $set('consignee_address', $address);
                                     $set('email', $contactList->email);
                                     $set('telephone', $contactList->telephone_no);
                                     $set('notify_party', $contactList->notify_party);
                                 } else {
                                     $set('country', null);
                                     $set('consignee_airport_code', null);
                                     $set('consignee_address', null);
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
                         Select::make('country')->searchable()->required()
                             ->reactive()
                             ->placeholder('Select')
                             ->afterStateUpdated(function (callable $set){
                                 $set('consignee_airport_code', null);
                             })
                             ->options(function () {
                                 return AirportCode::groupBy('country_name')->pluck('country_name', 'country_name')->toArray();
                             })
                             ->columnSpan(2),
                         Select::make('consignee_airport_code')->label('Airport Code (Destination)')
                             ->relationship('consigneeAirport', 'airport_code', function (Builder $query, callable $get) {
                                 if ($get('country')) {
                                     return $query->whereCountryName($get('country'));
                                 }
                                 return $query;
                             })->preload()
                             ->searchable()
                             ->placeholder('Select')
                             ->required()->columnSpan(2),

                     ])->columnSpan(8)->columns(8),

                     Group::make()->schema([
                         RichEditor::make('consignee_address')->disableAllToolbarButtons()
                     ])->columnSpan(3),

                     Group::make()->schema([
                         TextInput::make('email'),
                         TextInput::make('telephone'),
                     ])->columnSpan(2),

                     Group::make()->schema([
                         RichEditor::make('notify_party')->disableAllToolbarButtons()
                     ])->columnSpan(3),


                 ])->columnSpan(8)->columns(8),


                 Fieldset::make('instructions')->label('Instructions')->schema([
                     Radio::make('is_quote_request')->label('Do you want to ship the items now or receive a quote?')
                         ->options([
                             '0' => 'Proceed with quote ref number',
                             '1' => 'Proceed without quote'
                         ])->columnSpan(6),
                     Textarea::make('agent_instruction')->label('Instructions to Origin Agent')->columnSpan(4),
                     TextInput::make('customer_po_ref')->columnSpan(2),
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
                        ->options(TariffTemplate::whereIn('mode_of_transport', (array)$this->mode_of_arrival)->pluck('name', 'id'))
                        ->columnSpan(2)->disabled(function () {
                            if ($this->quoteRequest->status == QuoteRequestStatus::HubPending) {
                                return false;
                            }
                            return true;
                        }),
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
                        if ($this->quoteRequest->status == QuoteRequestStatus::HubPending) {
                            return false;
                        }
                        return true;
                    })->disableItemDeletion(function () {
                        if ($this->quoteRequest->status == QuoteRequestStatus::HubPending) {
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
        $stock_ids = collect($this->manifest_details)->pluck('stock_entry_id')->toArray();
        return StockEntry::query()->whereNotIn('id',$stock_ids)->whereStatus(StockEntryStatus::ONSTOCK)->whereNotIn('id',['79','80','81','88','99','106','110','111',
            '112','159','192','220','336','337','347','375',
            '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516']);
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
        return view('livewire.manifest.edit');
    }

    public function submit()
    {

        try {
            DB::beginTransaction();

            $manifest = Manifest::find($this->manifest->id);
//            $manifest->client_id = $this->client[0] ?? null;
            $manifest->vessel_id = $this->vessel_id ?? null;
            $this->quoteRequest->update(['origin_airport_code' => $this->origin_airport_code]);
//            $manifest->station_code = $this->station_code[0] ?? null;
            if ($manifest->consignee_id != $this->consignee_id){
                $this->revisionText[] = "Consignee Changed from '".Helper::consigneeDetail($manifest->consignee_id)->name."' to '".Helper::consigneeDetail($this->consignee_id)->name."'";
            }
            if($manifest->client_id != $this->client_id){
                $this->revisionText[] = "Client Changed from '".$manifest->client->name."' to '".Helper::consigneeDetail($this->client)->name."'";
            }
            if(count($this->vessel_id) != count($manifest->vessel_id)){
                $newvesselNames = ContactVessel::whereIn('id',$this->vessel_id)->pluck('vessel_name')->toArray();
                $oldvesselNames = ContactVessel::whereIn('id',$manifest->vessel_id)->pluck('vessel_name')->toArray();
                $this->revisionText[] = "Vessel Changed from '".implode(',',$oldvesselNames)."' to '".implode(',',$newvesselNames)."'";
            }
            if($manifest->station_code != $this->station_code){
                $this->revisionText[] = "Station Code Changed from '".Helper::consigneeDetail($manifest->station_code)->station_code."' to '".Helper::consigneeDetail($this->station_code)->station_code."'";
            }
            if(gettype($this->mode_of_arrival) != gettype($manifest->mode_of_arrival)){
                $this->mode_of_arrival = (array)$this->mode_of_arrival;
            }
            if(implode(',',$this->mode_of_arrival) != implode(',',$manifest->mode_of_arrival)){
                $this->revisionText[] = "Mode of Arrival Changed from '".implode(',',$manifest->mode_of_arrival)."' to '".implode(',',$this->mode_of_arrival)."'";
            }

            if($manifest->activation != $this->activation){
                $this->revisionText[] = "Activation Date Changed from '".Carbon::parse($manifest->activation)->format('Y-m-d')."' to '".Carbon::parse($this->activation)->format('Y-m-d')."'";
            }

            if($manifest->deadline != $this->deadline){
                $this->revisionText[] = "Deadline Changed from '".Carbon::parse($manifest->deadline)->format('Y-m-d')."' to '".Carbon::parse($this->deadline)->format('Y-m-d')."'";
            }

            if($manifest->consignee_airport_code != $this->consignee_airport_code){

                $this->revisionText[] = "Consignee Airport Code Changed from '".Helper::airportDetail($manifest->consignee_airport_code)->city_name."' to '".Helper::airportDetail($this->consignee_airport_code)->city_name."'";
            }

            $manifest->consignee_id = $this->consignee_id ?? null;
            $manifest->consignee_airport_code = $this->consignee_airport_code ?? null;
            $manifest->activation = $this->activation ? Carbon::parse($this->activation)->format('Y-m-d') : null;
            $manifest->deadline = $this->deadline ? Carbon::parse($this->deadline)->format('Y-m-d') : null;
            $manifest->mode_of_arrival = (array)$this->mode_of_arrival ?? null;
            $manifest->is_quote_request = $this->is_quote_request ?? '1';
            $manifest->agent_instruction = $this->agent_instruction;
            $manifest->consignee_address = $this->consignee_address;
            $manifest->customer_po_ref = $this->customer_po_ref;
            $manifest->notify_party = $this->notify_party;
            $manifest->save();

            if($manifest && $this->vessel_id){
                ManifestVessel::whereManifestId($this->manifest->id)->delete();
                foreach ($this->vessel_id as $vessel){
                    $maifestVessel = new ManifestVessel();
                    $maifestVessel->temp_invoice_no = $this->quoteRequest->link_ref_no;
                    $maifestVessel->manifest_id = $manifest->id;
                    $maifestVessel->manifest_no = $manifest->manifest_code;
                    $maifestVessel->vessel_id = $vessel;
                    $maifestVessel->status = 0;
                    $maifestVessel->save();
                }
            }

            // Deleting manifest details
            $manifestDetails = ManifestDetail::whereManifestId($manifest->id)->get();
            $stockAlreadyExist = Stock::whereManifestId($manifest->id)->pluck('stock_id')->toArray();
            foreach ($manifestDetails as $manifestDetail) {
                // status update
                $stock_entry = StockEntry::find($manifestDetail->stock_entry_id);
                $stock_entry->status = StockEntryStatus::ONSTOCK;
                $stock_entry->save();

                ManifestDetail::find($manifestDetail->id)->delete();

                // Stock History update
                $stockExist = Stock::whereStockId($stock_entry->id)->whereStatus(StockStatus::ManifestCreated)->first();
                if ($stockExist) {
                    $stock = Stock::find($stockExist->id);
                    $stock->manifest_id = null;
                    $stock->stock_status = $stock_entry->status;
                    $stock->consignee_id = null;
                    $stock->destination_station_id = null;
                    $stock->status = StockStatus::StockCreated;
                    $stock->save();
                }
            }
            foreach ($this->stockEntryTransit as $key => $val) {
                if ($val != false) {
                    $vessel = StockEntry::find($key);

                    $manifest_details = new ManifestDetail();
                    $manifest_details->manifest_id = $manifest->id;
                    $manifest_details->contact_vessel_id = $vessel->vessel ?? null;
                    $manifest_details->contact_list_id = $this->client_id ?? null;
                    $manifest_details->stock_entry_id = $key;
                    $manifest_details->save();

                    // status update
                    $stock_entry = StockEntry::find($key);
                    $stock_entry->status = StockEntryStatus::InProcess;
                    $stock_entry->save();

                    // Stock History update
                    $stockExist = Stock::whereStockId($key)->whereStatus(StockStatus::StockCreated)->first();
                    if ($stockExist) {
                        $stock = Stock::find($stockExist->id);
                        $stock->manifest_id = $manifest->id;
                        $stock->quote_id = $manifest->quote_id;
                        $stock->stock_status = $stock_entry->status;
                        $stock->consignee_id = $manifest->consignee_id;
                        $stock->destination_station_id = $manifest->consignee_details->id;
                        $stock->status = StockStatus::ManifestCreated;
                        $stock->save();
                    }
                    if(!in_array($key,$stockAlreadyExist)){
                        $this->revisionText[] = 'Stock '.$stock_entry->stock_entry_no.' added';
                    }

                }else{
                    $stock_entry = StockEntry::find($key);
                    $stock = Stock::whereStockId($key)->first();
                    $stock->quote_id = null;
                    $stock->save();
                    $this->revisionText[] = 'Stock '.$stock_entry->stock_entry_no.' removed';
                }

            }

            if (count($this->revisionText) > 0){
                $revisionText = implode('<br>', $this->revisionText);

                $manifest_revision = ManifestRevision::whereManifestId($this->manifest->id)->orderByDesc('id')->first();
                $this->revision_count = $manifest_revision->revision+1;
                $this->revision_no = 'Revised ' . $this->revision_count;

                $manifest_revision = new ManifestRevision();
                $manifest_revision->manifest_id = $manifest->id;
                $manifest_revision->revision = $this->revision_count;
                $manifest_revision->comment = $revisionText;
                $manifest_revision->save();

                EmailAlert::whereManifestId($manifest->id)->delete();

            }

            $this->storeManifestPdf($manifest->id);


            DB::commit();

            Notification::make()
                ->title('Manifest Updated Successfully')
                ->success()
                ->send();
//            $this->closeModal();
                return back();


        } catch (\Exception $exception) {
            Log::emergency("Exception while updating manifest " . $exception->getMessage() . " on line " . $exception->getLine());

            Notification::make()
                ->title($exception->getMessage() . " on line " . $exception->getLine())
                ->warning()
                ->send();
        }
    }

    function storeManifestPdf($id)
    {
        $manifest = Manifest::find($id);
        $manifest_details = ManifestDetail::whereManifestId($id)->get();
        $manifest_detail_stock = ManifestDetail::whereManifestId($id)->first();
        $stock = StockEntry::whereId($manifest_detail_stock->stock_entry_id)->first();
        $stock_details = StockEntryDetail::whereStockEntryId($stock->id)->get();
        $totalPcs= 0;
        $totalWeight= 0;
        $totalCargoValue = 0;
        foreach ($manifest_details as $manifest_detail){
            $stocks = StockEntry::whereId($manifest_detail->stock_entry_id)->first();
            $currencyRate = CurrencyRate::whereQuoteCurrency($stocks->currencyName->id)->first();
            $rate =  $currencyRate->convertion_rate ?? 1;
            $totalPcs += $stocks->no_of_pieces;
            $totalWeight += $stocks->total_weight;
            $totalCargoValue += (int)$stocks->cargo_value * $rate;
        }
        $getStockId = ManifestDetail::whereManifestId($id)->pluck('stock_entry_id')->toArray();
        $sD = StockEntryDetail::whereIn('stock_entry_id',$getStockId)->get();
        if(count($sD) > 0 and count($sD) <= 10){
            $pageSizePackage = 1 * 1340;
        } elseif (count($sD) > 10 and count($sD) <= 25){
            $pageSizePackage = 2 * 1340;
        } elseif (count($sD) > 25 and count($sD) <= 40){
            $pageSizePackage = 3 * 1340;
        } else{
            $pageSizePackage = 1 * 1340;
        }
        $revision_table = ManifestRevision::whereManifestId($id)->orderBy('id','desc')->first();
        if ($this->is_for_revision == true ) {
            $revised = $this->revision_count;
        }
        else{
            $revised = optional($revision_table)->revision;
        }
        $manifest_revisions = ManifestRevision::whereManifestId($id)->get();
        $data = [
            'page_tile' => 'Manifest',
            'manifest' => $manifest,
            'manifest_details' => $manifest_details,
            'stock' => $stock,
            'stock_details' => $stock_details,
            'totalPcs' => $totalPcs,
            'totalWeight' => $totalWeight,
            'totalCargoValue' => $totalCargoValue,
            'sDs' => $sD,
            'pageSizePackage' => $pageSizePackage,
            'manifest_revisions' => $manifest_revisions,
            'revised' => $revised,
            'header_date' => $manifest->updated_at,
        ];
        $fileName = $manifest->manifest_code.'-'.time().'.pdf';
        $path = public_path('uploads/manifest');


        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.manifest.pdf-footer', $data);
        $header = view('pages.manifest.pdf-header', $data);
        $pdf->loadView('pages.manifest.pdf-sample', $data)
            ->setOption('margin-top', '50mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->setOption('footer-html', $footer)
            ->save($path . $fileName);


        if ($this->is_for_revision == true ) {
            $manifest_revision = new ManifestRevision();
            $manifest_revision->manifest_id = $id;
            $manifest_revision->revision = $this->revision_count;
            $manifest_revision->comment = $this->revision_comment;
            $manifest_revision->save();
        }
        else{
            $manifest_revision = ManifestRevision::find($revision_table->id);
        }
        $manifest_revision->addMedia($path . $fileName)->toMediaCollection('manifest_revision');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
