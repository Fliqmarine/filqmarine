<?php

namespace App\Http\Livewire\Manifest;

use App\Enums\ManifestStatus;
use App\Enums\ModeArrival;
use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Filament\Pages\ManifestList;
use App\Helpers\Helper;
use App\Models\AirportCode;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\CurrencyRate;
use App\Models\GeStock;
use App\Models\Manifest;
use App\Models\ManifestDetail;
use App\Models\ManifestRevision;
use App\Models\ManifestVessel;
use App\Models\QuoteRequest;
use App\Models\QuoteRequestDetail;
use App\Models\Stock;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use App\Services\SAPSyncService;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Group;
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
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;
use Nnjeim\World\Models\Country;

class Create extends ModalComponent implements HasTable, HasForms
{
    use InteractsWithForms;
    use InteractsWithTable;

    public $linkRef;

    public $client_id, $vessel_id, $station_code, $mode_of_arrival, $activation, $deadline, $notify_party;

    public $consignee_id, $consignee_address, $country, $telephone, $email, $consignee_airport_code;

    public $is_quote_request, $agent_instruction, $customer_po_ref, $origin_airport_code;

    public $selectedStock = [], $stockEntry = [], $selectedStockIds = [];

    public $totalPcs, $totalWeight, $totalCBM, $totalValue, $stockDetail;

    public $isSubmit = true;

    public function render(): \Illuminate\Contracts\View\Factory|\Illuminate\Foundation\Application|\Illuminate\Contracts\View\View|\Illuminate\View\View
    {
        return view('livewire.manifest.create');
    }

    public function mount($selectedStock = null)
    {
        if ($selectedStock){
            $this->selectedStock = $selectedStock;
            $this->client_id = $this->selectedStock[0]['client_id'];
            $this->station_code = $this->selectedStock[0]['origin_station_id'];
            $contactList = ContactList::find($this->selectedStock[0]['origin_station_id']);
            $this->origin_airport_code = $contactList->airport_code ?? '';
            foreach ($this->selectedStock as $stockEntry){
                $this->vessel_id[] = $stockEntry['vessel_id'];
                $this->stockEntry[$stockEntry['stock_id']] =  !empty($stockEntry['stock_id']);
                $this->stockDetail[$stockEntry['stock_id']] = $stockEntry['stock_id'];
            }
        }

        $stockIds = array_values($this->stockEntry);
        $stockDetailIds = array_values($this->stockDetail);

        $this->totalPcs = StockEntry::whereIn('id', $stockDetailIds)->sum('no_of_pieces');
        $this->totalWeight = StockEntry::whereIn('id', $stockDetailIds)->sum('total_weight');
        $this->totalValue = StockEntry::whereIn('id', $stockIds)->get()->sum('usd_amount');
        $this->totalCBM = StockEntryDetail::whereIn('stock_entry_id', $stockIds)->sum('cbm');

        $entries = StockEntry::whereIn('id', $stockIds)->whereNotIn('id',['79','80','81','88','99','106','110','111',
            '112','159','192','220','336','337','347','375',
            '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516'])->get();
        foreach ($entries as $entry){
            $this->totalValue += $entry->usdValue();
        }

    }

    public function updated($value)
    {

        if ($value === 'client_id' or $value === 'vessel_id' or $value === 'station_code') {
            $this->stockEntry = [];
        }
        if ($value === 'linkRef' and $this->linkRef) {
//            $stock = Stock::find($this->linkRef);
//            $quoteId = optional($stock)->quote_id;
//            $quote = QuoteRequest::find($quoteId);
            $quote = QuoteRequest::find($this->linkRef);
//            $this->vessel_id = $quote->vessel_id;
            $this->client_id = $quote->client_id;
//            $this->station_code = $quote->station_id;
        }
        if ($value !== 'mode_of_arrival' or $value !== 'consignee_id') {
//            dd($value);
            $stockIds = array_keys($this->stockEntry);
            $this->selectedStockIds = $stockIds;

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

    protected function getFormModel(): Model|string|null
    {
        return Manifest::class;
    }

    protected function getFormSchema(): array
    {
        return [
            Card::make()->schema([
                Group::make()->schema([
                    Select::make('linkRef')->label('Manifest No')->hint('Select to club invoice')
                        ->preload()
//                        ->options(function(QuoteRequest $query){
//                            return $query->groupBy('link_ref_no')->pluck('link_ref_no','link_ref_no')->toArray();
//                        })

                        ->options(function(Manifest $query){
                            return $query->where('status','!=','PreAlert Stage 4')->pluck('manifest_code','quote_id')->toArray();
                        })
                        ->getSearchResultsUsing(function (string $search) {
                            return Manifest::where('manifest_code', 'like', '%' . $search . '%')->where('status','!=','PreAlert Stage 4')->pluck('manifest_code','quote_id')->toArray();
                        })

//                            ->getSearchResultsUsing(function (string $search) {
//                            $stocks = Stock::whereNotNull('manifest_id')->whereIn('vessel_id', $this->vessel_id)
//                                ->whereRelation('vessel','vessel_name', 'like', "%{$search}%")->limit(50)->get();
//
//                            return $stocks->mapWithKeys(function ($stock) {
//                                return [$stock->getKey() => static::getCleanOptionString($stock)];
//                            })->toArray();
//                        })
//                        ->getOptionLabelUsing(function ($value): string {
//                            $stock = Stock::find($value);
//
//                            return static::getCleanOptionString($stock);
//                        })->allowHtml()
//                        ->afterStateUpdated(function (callable $get, callable $set){
//                            if($get('linkRef')){
//                            $stock = Stock::find($get('linkRef'));
//                            $quoteId = optional($stock)->quote_id;
//                            $set('linkRef',$quoteId);
//                            }else{
//                                $set('linkRef','');
//                            }
//                        })
                        ->searchable()
                        ->placeholder('Select')
                        ->columnSpan(2),
                ])->columns(12),
                Fieldset::make('manifest_details')->label('Manifest Details')->schema([
                    Select::make('client_id')->label('Client')
                        ->reactive()
                        ->preload()
                        ->required()
//                        ->relationship('client','name',function (Builder $query, callable $get) {
//                            if ($get('linkRef')) {
//                                $quote = QuoteRequest::find($get('linkRef'));
//                                return $query->where('id',$quote->client_id);
//                            } else {
//                                return $query->where('group_id','1');
//                            }
//                        })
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
                        ->searchable()
                        ->placeholder('Select')
                        ->columnSpan(3),
                    Select::make('vessel_id')
                        ->label('Vessel')
                        ->reactive()
                        ->multiple()
                        ->required()
                        ->searchable()
                        ->placeholder('Select')
                        ->options(function () {
                            $clientSelected = $this->client_id;
                            if ($clientSelected) {
                                return ContactVessel::whereContactListId($clientSelected)->get()->pluck('vessel_detail','id');
                            }
                            return ContactVessel::all()->pluck('vessel_detail','id');

                        })
                        ->getSearchResultsUsing(function (string $search) {
                            return ContactVessel::where('vessel_name', 'like', '%' . $search . '%')->get()->pluck('vessel_detail','id')->toArray();
                        })->columnSpan(3),
                    Select::make('station_code')
                        ->reactive()
                        ->placeholder('Select')
                        ->preload()
                        ->required()
                        ->searchable()
//                        ->relationship('stationCode', 'station_code',
//                            fn(Builder $query) => $query->whereIn('group_id', [2, 3, 4, 5, 6])->whereNotNull('station_code'))
                        ->options(function () {
                            return ContactList::whereIn('group_id', [2, 3, 4, 5, 6])->whereNotNull('station_code')->pluck('station_code','id')->toArray();
                        })
                        ->getSearchResultsUsing(function (string $search) {
                            return ContactList::where('station_code', 'like', '%' . $search . '%')->whereIn('group_id', [2, 3, 4, 5, 6])->whereNotNull('station_code')->pluck('station_code','id')->toArray();
                        })->columnSpan(2),
                    Select::make('mode_of_arrival')->label('Mode')
                        ->required()
                        ->reactive()
                        ->placeholder('Select')
                        ->options(ModeArrival::asSelectArray())
                        ->searchable()
                        ->columnSpan(3),
                    Group::make()->schema([
                        DatePicker::make('activation')->required()->closeOnDateSelection()->columnSpan(1)
                            ->reactive()
//                            ->native(false)
                            ->afterStateUpdated(function (callable $get, callable $set) {
                                // Update only dependent fields explicitly
                                $activationDate = $get('activation');
                                if ($activationDate) {
                                    $set('activation', $activationDate); // Example of logic
                                }
                            }),
                        DatePicker::make('deadline')->required()->closeOnDateSelection()->columnSpan(1)
                            ->reactive()
//                            ->native(false)
                            ->afterStateUpdated(function (callable $get, callable $set) {
                                // Update only dependent fields explicitly
                                $deadlineDate = $get('deadline');
                                if ($deadlineDate) {
                                    $set('deadline', $deadlineDate); // Example of logic
                                }
                            }),
                    ])->columns(2)->columnSpan(3),
                    Select::make('origin_airport_code')
                        ->reactive()->label(function (callable $get){
                        if($get('mode_of_arrival') == 'Onboard Delivery'){
                            return 'Port Code';
                        }
                        return 'Airport Code (Origin)';
                    })
                        ->relationship('destinationAirport', 'airport_code')->preload()
                        ->searchable()
                        ->placeholder('Select')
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
                                        $set('consignee_airport_code', $contactList->airport_code);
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
//                                ->getOptionLabelFromRecordUsing(function (ContactList $record) {
//                                    $airport_code = '';
//                                    if ($record->airport_code) {
//                                        $airport_code = $record->airPortCodeList?->airport_code ?? ' ';
//                                    }
//                                    $result = $record->name . ' <span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white bg-primary-500 whitespace-pre">'.$record->groupName->name .'</span> - ' . $record->email . ' <span style="float: right">' . $airport_code . '</span>';
//                                    $result .= '<br><small>' . $record->address . '</small>';
//                                    return $result;
//                                })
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
                                })

                                ->allowHtml()
                                ->columnSpan(4),
                            Select::make('country')->searchable()->required()
                                ->reactive()
                                ->placeholder('Select')
                                ->afterStateUpdated(function (callable $set){
                                    $set('consignee_airport_code', null);
                                })
                                ->options(function () {
                                    return AirportCode::groupBy('country_name')->pluck('country_name', 'country_name')->toArray();
                                })->columnSpan(2),
                            Select::make('consignee_airport_code')->label(function (){
                                return 'Airport Code (Destination)';
                            })
                                ->placeholder('Select')
                                ->relationship('destinationAirport', 'airport_code', function (Builder $query, callable $get) {
                                    if ($get('country')) {
                                        return $query->whereCountryName($get('country'));
                                    }
                                    return $query;
                                })->preload()
                                ->searchable()
                                ->getOptionLabelFromRecordUsing(fn(AirportCode $record) => $record->airport_code_name)
                                ->required()->columnSpan(2),

                        ])->columnSpan(8)->columns(8),

                        Group::make()->schema([
                            RichEditor::make('consignee_address')
                        ])->columnSpan(3),

                        Group::make()->schema([
                            TextInput::make('email'),
                            TextInput::make('telephone'),
                        ])->columnSpan(2),

                        Group::make()->schema([
                            RichEditor::make('notify_party')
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
            ])
        ];
    }

    protected function getTableQuery(): Builder|Relation
    {
        return StockEntry::query()->whereIn('status', [StockEntryStatus::ONSTOCK, StockEntryStatus::PENDING, StockEntryStatus::LANDEDGOODS, StockEntryStatus::STORAGE])->whereNotIn('id',['79','80','81','88','99','106','110','111',
            '112','159','192','220','336','337','347','375',
            '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516']);
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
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

    public static function getCleanOptionString(Model $model): string
    {
        return
            view('filament.components.select-vessel')
                ->with('name', optional($model?->vessel)->vessel_name)
                ->with('mode', $model?->mode_of_arrival)
                ->with('origin', optional($model?->originStation)->station_code)
                ->with('destination', optional($model?->destinationStation)->station_code)
                ->render();
    }

    public function submit()
    {
        $data = $this->form->getState();
//        dd($data);
        $data['vessel_id']= StockEntry::whereIn('id', $this->selectedStockIds)->groupBy('vessel')->pluck('vessel')->toArray();
        $data['mode_of_arrival'] = (array)$data['mode_of_arrival'];
        $this->isSubmit = false;
        $quote_no = Helper::getQuoteNumber();
        if ($this->linkRef){
            $link_ref = QuoteRequest::find($this->linkRef)->link_ref_no;
        } else {
            $link_ref = Helper::getTemporaryInvNumber();
        }

        try {
            DB::beginTransaction();
            $stockCheckCount = Stock::whereStockId($this->selectedStockIds[0])->whereStockStatus(StockEntryStatus::ONSTOCK)->count();
            if($stockCheckCount > 0) {

                //Create Quote Request
                $quoteRequestCreate = new QuoteRequest();
                $quoteRequestCreate->quote_ref = $quote_no;
                $quoteRequestCreate->link_ref_no = $link_ref;
                $quoteRequestCreate->client_id = $data['client_id'];
                $quoteRequestCreate->vessel_id = $data['vessel_id'];
                $quoteRequestCreate->station_id = $data['station_code'];
                $quoteRequestCreate->origin_airport_code = $data['origin_airport_code'];
                $quoteRequestCreate->destination_airport_code = $data['consignee_airport_code'];
                $quoteRequestCreate->vessel_eta = $data['activation'];
                $quoteRequestCreate->vessel_etd = $data['deadline'];
                $quoteRequestCreate->request_date = now();
                $quoteRequestCreate->service_required = (array)$data['mode_of_arrival'];
                $quoteRequestCreate->created_by = auth()->id();
                $quoteRequestCreate->status = 10;
                $quoteRequestCreate->save();


                $unique_code = Helper::getManifestNumber();
                $mailToken = Str::random(60);

                $data['manifest_code'] = $unique_code;
                $data['is_quote_request'] = 1;
                $data['status'] = ManifestStatus::ManifestCreated;
                $data['created_by'] = auth()->id();
                $data['quote_id'] = $quoteRequestCreate->id;
                $data['mail_pdf_token'] = $mailToken;

                $manifest = Manifest::create($data);

                if ($manifest) {
                    foreach ($data['vessel_id'] as $vessel) {
                        $manifestVessel = new ManifestVessel();
                        $manifestVessel->temp_invoice_no = $link_ref;
                        $manifestVessel->manifest_id = $manifest->id;
                        $manifestVessel->manifest_no = $manifest->manifest_code;
                        $manifestVessel->vessel_id = $vessel;
                        $manifestVessel->status = 0;
                        $manifestVessel->save();
                    }
                }

                foreach ($this->stockEntry as $key => $val) {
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

                        // Create Quote Request Detail
                        $quote_request_details = new QuoteRequestDetail();
                        $quote_request_details->quote_request_id = $quoteRequestCreate->id;
                        $quote_request_details->stock_entry_id = $key;
                        $quote_request_details->save();

                        $stockExist = Stock::whereStockId($key)->whereStockStatus(StockEntryStatus::ONSTOCK)->first();

                        if ($stockExist) {
                            $stock = Stock::find($stockExist->id);
                            $stock->quote_id = $quoteRequestCreate->id;
                            $stock->manifest_id = $manifest->id;
                            $stock->stock_status = $stock_entry->status;
                            $stock->consignee_id = $manifest->consignee_id;
                            $stock->destination_station_id = $manifest->consignee_details->id;
                            $stock->status = StockStatus::ManifestCreated;
                            $stock->save();
                        }

                        $entry = StockEntry::find($key);
                        if (!$entry || !$entry->ge_stock_id) {continue;}
                        $geStock = GeStock::find($entry->ge_stock_id);
                        if (!$geStock) {continue;}
                        $geStock->order_status = 'IN_TRANSIT';
                        $geStock->save();
                        (new SAPSyncService())->syncRecordsToSAP(collect([$geStock]));
                    }

                }
                $this->storeManifestPdf($manifest->id);


                DB::commit();

                Notification::make()
                    ->title('Manifest Created Successfully')
                    ->success()
                    ->send();


                return redirect(ManifestList::getUrl());
            }

        } catch (\Exception $exception) {
            Log::emergency("Exception while updating Manifest " . $exception->getMessage() . " on line " . $exception->getLine());

            Notification::make()
                ->title($exception->getMessage())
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
        $totalPcs = 0;
        $totalWeight = 0;
        $totalCargoValue = 0;
        foreach ($manifest_details as $manifest_detail) {
            $stocks = StockEntry::whereId($manifest_detail->stock_entry_id)->first();
            $currencyRate = CurrencyRate::whereQuoteCurrency($stocks->currencyName->id)->first();
            $rate =  $currencyRate->convertion_rate ?? 1;
            $totalPcs += $stocks->no_of_pieces;
            $totalWeight += $stocks->total_weight;
            $totalCargoValue += (int)$stocks->cargo_value * $rate;
        }
        $getStockId = ManifestDetail::whereManifestId($id)->pluck('stock_entry_id')->toArray();
        $sD = StockEntryDetail::whereIn('stock_entry_id', $getStockId)->get();
        if (count($sD) > 0 and count($sD) <= 10) {
            $pageSizePackage = 1 * 1200;
        } elseif (count($sD) > 10 and count($sD) <= 25) {
            $pageSizePackage = 2 * 1200;
        } elseif (count($sD) > 25 and count($sD) <= 40) {
            $pageSizePackage = 3 * 1200;
        } else {
            $pageSizePackage = 1 * 1200;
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
            'revised' => null,
            'header_date' => $manifest->updated_at,
        ];
        $fileName = $manifest->manifest_code . '-' . time() . '.pdf';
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


        $manifest_revision = new ManifestRevision();
        $manifest_revision->manifest_id = $id;
        $manifest_revision->revision = 0;
        $manifest_revision->comment = 'Manifest Created';
        $manifest_revision->save();
        $manifest_revision->addMedia($path . $fileName)->toMediaCollection('manifest_revision');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }

    public static function modalMaxWidth(): string
    {
        return "xl";
    }
}
