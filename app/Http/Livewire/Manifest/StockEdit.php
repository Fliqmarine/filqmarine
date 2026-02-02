<?php

namespace App\Http\Livewire\Manifest;

use App\Enums\EURefference;
use App\Enums\ModeArrival;
use App\Enums\PackageType;
use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Enums\StorageType;
use App\Filament\Pages\ManifestList;
use App\Models\AirportCode;
use App\Models\Cargo;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\Currency;
use App\Models\EmailAlert;
use App\Models\Manifest;
use App\Models\ManifestDetail;
use App\Models\ManifestRevision;
use App\Models\Stock;
use App\Models\StockCharge;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use App\Models\TariffMaster;
use Awcodes\FilamentTableRepeater\Components\TableRepeater;
use Awcodes\TableRepeater\Header;
use Carbon\Carbon;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\HtmlString;
use LivewireUI\Modal\ModalComponent;
use PragmaRX\Countries\Package\Countries;

class StockEdit extends ModalComponent implements HasForms
{
    use InteractsWithForms;

    public Manifest $manifest;

    public StockEntry $stockEntry;

    public $stock_entry_no, $station_code, $vessel, $client, $client_id, $supplier, $vessel_po_no, $revisionText = [], $revision_count, $revision_no;
    public $country, $entry_date, $arrival_date, $status, $cargo, $cargo_hsn, $currency, $cargo_value, $cargo_details, $charges, $comments, $mode_of_arrival, $transit_no, $eu_reference, $t1_validity_date, $exa_validity_date, $storage_type, $pickup_status, $fumigation_status;

    public function mount($manifestId, $stockEntryId)
    {
        $this->stockEntry = StockEntry::find($stockEntryId);
        $this->manifest = Manifest::find($manifestId);
        $this->stockEntry->setRelation('cargo_details', $this->stockEntry->stockDetails);
        $this->stockEntry->setRelation('charges', $this->stockEntry->stockCharges);
        $stockEntryArr = $this->stockEntry->toArray();
        unset($stockEntryArr['id']);
        $this->form->fill($stockEntryArr);
    }

    protected function getFormModel(): Model|string|null
    {
        return StockEntry::class;
    }

    protected function getFormSchema(): array
    {
        return [
            Group::make()->schema([

                Card::make()->schema([

                    Placeholder::make('Stock Entry Details')->columnSpan(12),
                    TextInput::make('stock_entry_no')->visibleOn('view')->label('Stock Id')->columnSpan(2),
                    Select::make('station_code')->label('Station')->required()->disabled()
                        ->reactive()
                        ->relationship('stationName', 'station_code',
                            function (Builder $query) {
                                if (auth()->user()->hasRole('Agent')) {
                                    return $query->whereUserId(auth()->id());
                                }
                                return $query->whereIn('group_id', [2,3,4,5,6])->whereNotNull('station_code');
                            }
                        )
                        ->getOptionLabelFromRecordUsing(fn (ContactList $record) => $record->station_detail)
                        ->default(function() {
                            if (auth()->user()->hasRole('Agent')) {
                                return ContactList::whereUserId(auth()->id())->first()->id;
                            }
                        })
                        ->preload()
                        ->searchable()
                        ->columnSpan(3),
                    Select::make('vessel')->label('Vessel')->required()->disabled()
                        ->relationship('vesselName', 'vessel_name',
                            fn (Builder $query) => $query)
                        ->getOptionLabelFromRecordUsing(fn (ContactVessel $record) => $record->vessel_detail)
                        ->preload()->reactive()
                        ->afterStateUpdated(function ($state, callable $set) {
                            $set('client', ContactVessel::find($state)?->clientName->id ?? '');
                            $set('client_id', ContactVessel::find($state)?->clientName->name ?? '');
                        })
                        ->afterStateHydrated(function ($state, callable $set) {
                            $set('client', ContactVessel::find($state)?->clientName->id ?? 0);
                            $set('client_id', ContactVessel::find($state)?->clientName->name ?? 0);
                        })
                        ->searchable()
                        ->columnSpan(3),
                    Hidden::make('client'),
                    TextInput::make('client_id')->label('Client')->required()
                        ->disabled()->columnSpan(3),
                    Select::make('supplier')->label('Supplier')->required()
                        ->relationship('supplierName', 'name',
                            fn (Builder $query) => $query->whereIn('group_id', [8]))
                        ->preload()
                        ->searchable()
                        ->columnSpan(3),
                    TextInput::make('vessel_po_no')
                        ->required()
                        ->validationAttribute('PO Number')
//                        ->unique(StockEntry::class, 'vessel_po_no', fn ($record) => $record)
                        ->reactive()
                        ->afterStateUpdated(function (callable $get, callable $set){
                            $po_no = $get('vessel_po_no');
                            if($po_no) {
                                $stock_entry = StockEntry::whereVesselPoNo($po_no)->count();
                                if ($stock_entry > 0) {
                                    Notification::make()
                                        ->title('PO Number already exist')
                                        ->actions([
                                            Action::make('close')
                                                ->button()
                                                ->close(),
                                        ])
                                        ->warning()
                                        ->send();
                                }}
                        })
                        ->label(new HtmlString('PO Number <sup class="font-medium text-danger-700">*</sup>'))->columnSpan(2),
                    Select::make('country')->searchable()->label('Country of Origin')->disabled()
                        ->options(function (){
                            return AirportCode::groupBy('country_name')->pluck('country_name', 'country_name')->toArray();
                        })->reactive()
                        ->required()
                        ->columnSpan(2),
                    DatePicker::make('entry_date')->label('Entry Date')->default(now())->disabled()->columnSpan(2),
                    DatePicker::make('arrival_date')->label('Arrival Date')->required()->closeOnDateSelection()->disabled()
                        ->columnSpan(2)->reactive(),
                    Select::make('status')
                        ->validationAttribute('Cargo Status')->disabled()
                        ->label('Cargo Status')->reactive()
                        ->required()
                        ->options(function (callable $get) {
                            if ($get('status') == StockEntryStatus::InProcess) {
                                return collect(StockEntryStatus::asSelectArray());
                            }
                            if (Carbon::parse($get('arrival_date'))->isFuture()){
                                return collect(StockEntryStatus::asSelectArray())->forget([
                                    StockEntryStatus::ONSTOCK,StockEntryStatus::NEW,StockEntryStatus::SHIPPED,StockEntryStatus::InProcess,
                                    StockEntryStatus::QuoteRequested,StockEntryStatus::Finished,StockEntryStatus::TRANSIT
                                ]);
                            }
                            return  collect(StockEntryStatus::asSelectArray())->forget([StockEntryStatus::NEW,StockEntryStatus::SHIPPED,StockEntryStatus::InProcess,
                                StockEntryStatus::QuoteRequested,StockEntryStatus::Finished,StockEntryStatus::TRANSIT
                            ]);
                        })->columnSpan(2),
                    Select::make('cargo')->label('Cargo Description')
                        ->relationship('cargoDesc', 'cargo_name',
                            fn (Builder $query) => $query)
                        ->preload()
                        ->reactive()
                        ->afterStateUpdated(fn ($state, callable $set) => $set('cargo_hsn', Cargo::find($state)?->hsn_code ?? null))
                        ->searchable()
                        ->columnSpan(2),
                    TextInput::make('cargo_hsn')->label('HS Code')
                        ->disabled()->columnSpan(2),
                    Select::make('currency')->searchable()->label('Currency')->preload()->required()
                        ->relationship('currencyName', 'name', fn (Builder $query) => $query)
                        ->getOptionLabelFromRecordUsing(fn (Currency $record) => $record->name)
                        ->placeholder('Select')
                        ->columnSpan(2),
                    TextInput::make('cargo_value')
                        ->columnSpan(2)
                        ->required()
                        ->validationAttribute('Cargo Value')
                        ->numeric()
//                        ->afterStateUpdated(function (\Closure $set, $state) {
//                            if (preg_match('/^[0-9.\-]*$/', $state)) {
//                                $set('cargo_value', str_replace('-', '', $state));
//
//                            } else {
//                                $set('cargo_value', preg_replace('/[^0-9.]+/', '', $state));
//                            }
//                        })
//                        ->afterStateHydrated(function (\Closure $set,$state) {
//                            $set('cargo_value',number_format((int)$state,'2'));
//                        })
                        ->label(new HtmlString('Cargo Value <sup class="font-medium text-danger-700">*</sup>'))
                        ->reactive()
//                    ->afterStateUpdated(function (Closure $set, $state) {
//                        if(preg_match('/^[0-9]+(\.[0-9]{2})?$/', $state)){
//                            $set('cargo_value', str_replace( ',', '', $state ));
//                        }else {
//                            $set('cargo_value', preg_replace('/[^0-9.]+/','', $state ));
//                        }
//                    }),

                ])->columnSpan(12)->columns(12),

                Section::make()->schema([
                    \Awcodes\TableRepeater\Components\TableRepeater::make('cargo_details')->label('Cargo Details')
                        ->relationship('stockDetails')
                        ->columnSpan('full')
                        ->headers([
                            Header::make('Length')->width('150px')->markAsRequired(),
                            Header::make('Width')->width('150px')->markAsRequired(),
                            Header::make('Height')->width('150px')->markAsRequired(),
                            Header::make('Pieces')->width('150px')->markAsRequired(),
                            Header::make('Weight')->width('150px')->markAsRequired(),
                            Header::make('DG')->width('5px'),
                            Header::make('Repacking Required')->width('5px'),
                            Header::make('Medicine')->width('5px'),
                            Header::make('Package Type')->width('180px')->markAsRequired(),
                            Header::make('CBM')->width('150px')->label('CBM'),
                            Header::make('CWT AIR')->width('150px')->label('CWT AIR'),
                            Header::make('CWT COURIER')->width('150px')->label('CWT COURIER'),
                            Header::make('WHL')->width('150px')->label('WHL'),
                        ])
                        ->schema([
                            TextInput::make('length')
                                ->required()
                                ->hiddenLabel()
                                ->validationAttribute('Length')
                                ->label(new HtmlString('Length <sup class="font-medium text-danger-700">*</sup>'))
                                ->reactive()
                                ->numeric()
//                                    ->extraAttributes(function (){
//                                        return [
//                                            'style' => 'width:105px',
//                                        ];
//                                    })
                                ->hintIcon(function (callable $get){
                                    $l = $get('length') ?? 0;
                                    if ($l > 200){
                                        return 'heroicon-s-exclamation-circle';
                                    }
                                    return null;
                                })
                                ->afterStateUpdated(function (callable $get, callable $set){
                                    $l = $get('length') ?? 0;
                                    $w = $get('width') ?? 0;
                                    $h = $get('height') ?? 0;
                                    $p = $get('pieces') ?? 0;
                                    $weight = $get('weight') ?? 0;
                                    if ($l > 200){
                                        Notification::make()
                                            ->title('Length exceeded 200cms')
                                            ->actions([
                                                Action::make('close')
                                                    ->button()
                                                    ->close(),
                                            ])
                                            ->warning()
                                            ->send();
                                    }
                                    if($l && $w && $h && $p && $weight){
                                        self::calculate($get, $set);
                                    }
                                })
                                ->columnSpan(1),
                            TextInput::make('width')
                                ->required()
                                ->hiddenLabel()
                                ->validationAttribute('Width')
                                ->label(new HtmlString('Width <sup class="font-medium text-danger-700">*</sup>'))
                                ->reactive()
                                ->integer()
                                ->hintIcon(function (callable $get){
                                    $w = $get('width') ?? 0;
                                    if ($w > 200){
                                        return 'heroicon-s-exclamation-circle';
                                    }
                                    return null;
                                })
                                ->afterStateUpdated(function (callable $get, callable $set){
                                    $l = $get('length') ?? 0;
                                    $w = $get('width') ?? 0;
                                    $h = $get('height') ?? 0;
                                    $p = $get('pieces') ?? 0;
                                    $weight = $get('weight') ?? 0;
                                    if ($w > 200){
                                        Notification::make()
                                            ->title('Width exceeded 200cms')
                                            ->actions([
                                                Action::make('close')
                                                    ->button()
                                                    ->close(),
                                            ])
                                            ->warning()
                                            ->send();
                                    }
                                    if($l && $w && $h && $p && $weight){
                                        self::calculate($get, $set);
                                    }
                                })
                                ->columnSpan(1),
                            TextInput::make('height')
                                ->required()
                                ->hiddenLabel()
                                ->validationAttribute('Height')
                                ->label(new HtmlString('Height <sup class="font-medium text-danger-700">*</sup>'))
                                ->reactive()
                                ->integer()
                                ->hintIcon(function (callable $get){
                                    $h = $get('height') ?? 0;
                                    if ($h > 155){
                                        return 'heroicon-s-exclamation-circle';
                                    }
                                    return null;
                                })
                                ->afterStateUpdated(function (callable $get, callable $set){
                                    $l = $get('length') ?? 0;
                                    $w = $get('width') ?? 0;
                                    $h = $get('height') ?? 0;
                                    $p = $get('pieces') ?? 0;
                                    $weight = $get('weight') ?? 0;
                                    if ($h > 155){
                                        Notification::make()
                                            ->title('Height exceeded 155cms')
                                            ->actions([
                                                Action::make('close')
                                                    ->button()
                                                    ->close(),
                                            ])
                                            ->warning()
                                            ->send();
                                    }
                                    if($l && $w && $h && $p && $weight){
                                        self::calculate($get, $set);
                                    }
                                })
                                ->columnSpan(1),
                            TextInput::make('pieces')
                                ->reactive()
                                ->hiddenLabel()
                                ->required()
                                ->validationAttribute('Pieces')
                                ->label(new HtmlString('Pieces <sup class="font-medium text-danger-700">*</sup>'))
                                ->afterStateUpdated(function (callable $get, callable $set){
                                    $l = $get('length') ?? 0;
                                    $w = $get('width') ?? 0;
                                    $h = $get('height') ?? 0;
                                    $p = $get('pieces') ?? 0;
                                    $weight = $get('weight') ?? 0;
                                    if($l && $w && $h && $p && $weight){
                                        self::calculate($get, $set);
                                    }
                                })
                                ->integer()
                                ->columnSpan(1),
                            TextInput::make('weight')
                                ->reactive()
                                ->hiddenLabel()
                                ->integer()
                                ->live(onBlur: true)
                                ->required()
                                ->validationAttribute('Weight')
                                ->label(new HtmlString('Weight <sup class="font-medium text-danger-700">*</sup>'))
                                ->afterStateUpdated(function (callable $get, callable $set){
                                    $l = $get('length') ?? 0;
                                    $w = $get('width') ?? 0;
                                    $h = $get('height') ?? 0;
                                    $p = $get('pieces') ?? 0;
                                    $weight = $get('weight') ?? 0;
                                    if($l && $w && $h && $p && $weight){
                                        self::calculate($get, $set);
                                    }
                                })
                                ->columnSpan(1),
                            Checkbox::make('dg')->label('DG')->columnSpan(1)
                                ->hiddenLabel(),
                            Checkbox::make('repacking_status')->label('Repacking Required')->columnSpan(1)
                                ->hiddenLabel(),
                            Checkbox::make('medicine')->label('Medicine')->columnSpan(1)
                                ->hiddenLabel(),
                            Select::make('package_type')
                                ->placeholder('Select')
                                ->label('Package Type')
                                ->searchable()
                                ->required()
//                                    ->required(function () {
//                                    if (auth()->user()->hasRole('Agent')){
//                                        return true;
//                                    }
//                                    return false;
//                                })
                                ->options(PackageType::asSelectArray())->columnSpan(2)
                                ->hiddenLabel(),
                            TextInput::make('cbm')->label('CBM')->disabled()->dehydrated()->columnSpan(2)
                                ->hiddenLabel(),
                            TextInput::make('cw_air')->label('CWT AIR')->disabled()->dehydrated()->columnSpan(2)
                                ->hiddenLabel(),
                            TextInput::make('cw_courier')->label('CWT COURIER')->disabled()->dehydrated()->columnSpan(2)
                                ->hiddenLabel(),
                            TextInput::make('warehouse_location')->label('WHL')->columnSpan(2)
                                ->hiddenLabel(),

                        ])
                        ->addActionLabel('+ Add Cargo Detail')
                        ->extraAttributes(function () {
                            return [
                                'class' => 'bg-button',
                            ];
                        })
//                        ->dehydrated()
//                        ->hiddenLabel()
                        ->columnSpan(12)
                        ->columns(12),
                ])->columnSpan(12)->columns(12),

                Group::make()->schema([
                    Card::make()->schema([
                        Repeater::make('charges')->label('Charges')
                            ->relationship('stockCharges')

                            ->defaultItems(0)
                            ->schema([
                                Select::make('description')->label('Description')
                                    ->options(TariffMaster::pluck('name','name'))
                                    ->searchable()
                                    ->reactive()
                                    ->afterStateUpdated(function(Callable $get,Callable $set){

                                        if($get('../../station_code')){
                                            return $set('agent',$get('../../station_code'));
                                        }
                                    })
                                    ->columnSpan(3),
//                                Textarea::make('description')->label('Description')->rows(2),
                                Select::make('agent')->label('Agent')->preload()->reactive()
                                    ->relationship('agentName', 'name',
                                        function (Builder $query) {
                                            if (auth()->user()->hasRole('Agent')) {
                                                return $query->whereUserId(auth()->id());
                                            }
                                            return $query->whereIn('group_id', [2,3,4,5,6]);
                                        }
                                    )->default(function() {
                                        if (auth()->user()->hasRole('Agent')) {
                                            return ContactList::whereUserId(auth()->id())->first()->id;
                                        }
                                    })
//                                    ->getOptionLabelFromRecordUsing(fn (Currency $record) => $record->currency_detail)
                                    ->placeholder('Select')->searchable()
                                    ->columnSpan(2),
                                TextInput::make('invoice')->label('Invoice No')->columnSpan(2),
                                Select::make('charge_currency')->label('Currency')->preload()->reactive()
                                    ->relationship('currencyName', 'name', fn (Builder $query) => $query)
                                    ->afterStateUpdated(fn ($state, callable $set) => $set('currency', $state))
                                    ->getOptionLabelFromRecordUsing(fn (Currency $record) => $record->currency_detail)
                                    ->placeholder('Select')->searchable()
                                    ->columnSpan(2),
//                                TextInput::make('currency1'),
                                TextInput::make('charges')->label('Charges')->columnSpan(2)
                                        ->numeric(),

                            ])
                            ->createItemButtonLabel('+ Add Charge')
//                        ->dehydrated()
//                        ->disableLabel()
                            ->columnSpan(12)
                            ->columns(12),
                    ])->columnSpan(12)->columns(12),
                    Textarea::make('comments')->label('Comments / Remarks')->rows(3)->columnSpan(12),
                ])->columnSpan(9)->columns(12),

                Group::make()->schema([
                    Card::make()->schema([
                        Select::make('mode_of_arrival')->label('Mode of Arrival')->required()
                            ->options(ModeArrival::asSelectArray())->columnSpan(6),
                        TextInput::make('transit_no')->columnSpan(6)
                            ->required()
                            ->validationAttribute('Transit ID No')
                            ->label(new HtmlString('Transit ID No <sup class="font-medium text-danger-700">*</sup>')),
                        Select::make('eu_reference')->label('EU Reference')->reactive()
                            ->options(EURefference::asSelectArray())->columnSpan(6),
//                        Placeholder::make('Test')->label('')
//                            ->visible(fn (callable $get) => $get('eu_reference') == null or $get('eu_reference') == '')
//                            ->columnSpan(5),
                        DatePicker::make('t1_validity_date')->label('T1 Validity Date')
                            ->visible(fn (callable $get) => $get('eu_reference') == EURefference::T1)
                            ->columnSpan(6),
                        DatePicker::make('exa_validity_date')->label('EXA Validity Date')
                            ->visible(fn (callable $get) => $get('eu_reference') == EURefference::EXA)
                            ->columnSpan(6),
                        Select::make('storage_type')->label('Storage Type')->reactive()->required()
                            ->options(StorageType::asSelectArray())->columnSpan(6),
                        Checkbox::make('pickup_status')->label('Pickup Status')->columnSpan(6),
                        Checkbox::make('fumigation_status')->label('Fumigation')->columnSpan(6),

                    ])->columnSpan(12)->columns(12),
                ])->columnSpan(3)->columns(12),
            ])->columns(12)
        ];
    }

    public static function calculate($get, $set)
    {
        $l = $get('length') > 0 ? $get('length') : 0;
        $w = $get('width') > 0 ? $get('width') : 0;
        $h = $get('height') > 0 ? $get('height') : 0;
        $p = $get('pieces') > 0 ? $get('pieces') : 0;
        $wgt = $get('weight') > 0 ? $get('weight') : 0;

        $cbm = $l * $w * $h * $p / 1000000;
        $cw_air = $l * $w * $h * $p / 6000;
        $cw_courier = $l * $w * $h * $p / 5000;
        $set('cbm', $cbm);
        if ($cw_air > $wgt) {
            $set('cw_air', number_format($cw_air,2));
        } else {
            $set('cw_air', number_format($wgt,2));
        }
        $set('cw_courier', $cw_courier);
//        dd(collect(StockEntryStatus::asSelectArray()));
    }

    public function render()
    {
        return view('livewire.manifest.stock-edit');
    }


    public function submit()
    {
        $data = $this->form->getState();
        try {
            DB::beginTransaction();


            $data['updated_by'] = auth()->id();

            $this->stockEntry->update($data);
            $stockEntry = $this->stockEntry->find($this->stockEntry->id);

            StockEntryDetail::whereStockEntryId($this->stockEntry->id)->delete();
            StockCharge::whereStockEntryId($this->stockEntry->id)->delete();

            $this->form->model($stockEntry)->saveRelationships();


            //update extra charge
            $totalExtraCharge = StockCharge::whereStockEntryId($stockEntry->id)->sum('charges');
            $totalNoOfPcs = StockEntryDetail::whereStockEntryId($stockEntry->id)->sum('pieces');
            $totalWeight = StockEntryDetail::whereStockEntryId($stockEntry->id)->sum('weight');
            $charge = StockEntry::find($stockEntry->id);
            $charge->cargo_charges = $totalExtraCharge;
            $charge->no_of_pieces = $totalNoOfPcs;
            $charge->total_weight = $totalWeight;
//        if (!auth()->user()->hasRole('super_admin')){
//            $charge->status = StockEntryStatus::NEW;
//            $charge->active = 0;
//        }
            $charge->save();

            // stock history update
            $existStock = Stock::whereStockId($stockEntry->id)->orderByDesc('id')->first();
            if ($existStock){
                $stock = Stock::find($existStock->id);
                $stock->client_id = $stockEntry->client;
                $stock->vessel_id = $stockEntry->vessel;
                $stock->supplier_id = $stockEntry->supplier;
                $stock->vessel_po = $stockEntry->vessel_po_no;
                $stock->origin_station_id = $stockEntry->station_code;
                $stock->mode_of_arrival = $stockEntry->mode_of_arrival;
                $stock->arrival_date = $stockEntry->entry_date;
//            if (!auth()->user()->hasRole('super_admin')){
//                $stock->stock_status = StockEntryStatus::NEW;
//            }else{
                $stock->stock_status = $this->stockEntry->status;
//            }
                $stock->transit_no = $stockEntry->transit_no;
                $stock->save();
            } else {
                $stock = new Stock();
                $stock->stock_id = $stockEntry->id;
                $stock->client_id = $stockEntry->client;
                $stock->vessel_id = $stockEntry->vessel;
                $stock->supplier_id = $stockEntry->supplier;
                $stock->vessel_po = $stockEntry->vessel_po_no;
                $stock->origin_station_id = $stockEntry->station_code;
                $stock->mode_of_arrival = $stockEntry->mode_of_arrival;
                $stock->arrival_date = $stockEntry->entry_date;
                $stock->transit_no = $stockEntry->transit_no;
//            if (!auth()->user()->hasRole('super_admin')){
//                $stock->stock_status = StockEntryStatus::NEW;
//            }else{
                $stock->stock_status = $this->stockEntry->status;
//            }
                $stock->status = StockStatus::StockCreated;
                $stock->save();
            }


            $this->revisionText[] = 'Stock '.$this->stockEntry->stock_entry_no.' details updated';

            if (count($this->revisionText) > 0){
                $revisionText = implode('<br>', $this->revisionText);

                $manifest_revision = ManifestRevision::whereManifestId($this->manifest->id)->orderByDesc('id')->first();
                $this->revision_count = $manifest_revision->revision+1;
                $this->revision_no = 'Revised ' . $this->revision_count;

                $manifest_revision = new ManifestRevision();
                $manifest_revision->manifest_id = $this->manifest->id;
                $manifest_revision->revision = $this->revision_count;
                $manifest_revision->comment = $revisionText;
                $manifest_revision->save();

                EmailAlert::whereManifestId($this->manifest->id)->delete();

            }

            $this->storeManifestPdf($this->manifest->id);

            DB::commit();

            Notification::make()
                ->title('Stock Updated Successfully')
                ->success()
                ->send();
            $this->closeModal();
            return redirect(ManifestList::getUrl());

        } catch (\Exception $exception) {
            Log::emergency("Exception while updating stock " . $exception->getMessage() . " on line " . $exception->getLine());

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
            $totalPcs += $stocks->no_of_pieces;
            $totalWeight += $stocks->total_weight;
            $totalCargoValue += (int)$stocks->cargo_value;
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

        $revised = $revision_table->revision;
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
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->setOption('footer-html', $footer)
            ->save($path . $fileName);


        $manifest_revision = ManifestRevision::find($revision_table->id);
        $manifest_revision->addMedia($path . $fileName)->toMediaCollection('manifest_revision');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
