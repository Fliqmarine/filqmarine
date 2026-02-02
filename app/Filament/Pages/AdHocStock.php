<?php

namespace App\Filament\Pages;

use App\Enums\EURefference;
use App\Enums\ModeArrival;
use App\Enums\PackageType;
use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Enums\StorageType;
use App\Models\AdHocQuoteDetail;
use App\Models\Cargo;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\Currency;
use App\Models\Stock;
use App\Models\StockCharge;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use App\Models\TariffMaster;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PragmaRX\Countries\Package\Countries;

class AdHocStock extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    protected static ?string $model = StockEntry::class;

    protected static ?string $slug = 'create-adHoc-stock';

    protected static ?string $navigationGroup = 'Stocks';

    protected static ?string $navigationIcon = 'heroicon-o-plus-circle';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Create Ad HOC';

    protected static ?string $title = 'Create Ad HOC Stock';

    protected static string $view = 'filament.pages.ad-hoc-stock';

    public $cargo_details = [], $charges = [];

    public $station_code, $vessel, $supplier, $country, $entry_date, $arrival_date, $cargo, $currency, $media, $client_id, $client;

    public $vessel_po_no, $status, $cargo_hsn, $cargo_value, $comments, $mode_of_arrival, $transit_no, $eu_reference;

    public $t1_validity_date, $storage_type, $pickup_status, $fumigation_status, $ad_hoc_detail_id;

    public function mount()
    {
        $this->entry_date = now();
        $this->cargo_details[] = [
            'length' => null,
            'width' => null,
            'height' => null,
            'weight' => null,
            'pieces' => null,
            'dg' => null,
            'medicine' => null,
            'package_type' => null,
            'repacking_status' => null,
            'cw_air' => null,
            'cw_courier' => null,
            'cbm' => null,
            'ad_hoc_detail_id' => null,
        ];

        $this->charges[] = [
            'description' => null,
            'agent' => null,
            'invoice' => null,
            'charge_currency' => null,
            'charges' => null,
        ];


    }

    public function updated($value)
    {

        if (($value === 'vessel' || $value === 'station_code') && $this->station_code && $this->vessel) {
            $this->cargo_details = [];
            $adHocQuoteDetails = AdHocQuoteDetail::whereRelation('ad_hoc_quote','station_id',$this->station_code)->where('vessel_id',$this->vessel)
                ->where('status',0)->get();
            if(count($adHocQuoteDetails) == 0){
                $this->cargo_details = [];
            }
            foreach ($adHocQuoteDetails as $adHocQuoteDetail){
                $this->cargo_details[] = [
                    'length' => $adHocQuoteDetail->length,
                    'width' => $adHocQuoteDetail->width,
                    'height' => $adHocQuoteDetail->height,
                    'weight' => $adHocQuoteDetail->weight,
                    'pieces' => $adHocQuoteDetail->pieces,
                    'dg' => $adHocQuoteDetail->dg == 1,
                    'medicine' => $adHocQuoteDetail->medicine == 1,
                    'package_type' => $adHocQuoteDetail->package_type,
                    'repacking_status' => $adHocQuoteDetail->repacking_status == 1,
                    'cw_air' => $adHocQuoteDetail->cw_air,
                    'cw_courier' => $adHocQuoteDetail->cw_courier,
                    'cbm' => $adHocQuoteDetail->cbm,
                    'ad_hoc_detail_id' => $adHocQuoteDetail->id,
                ];
            }
        }


    }

    public static function calculate($get, $set)
    {
        $l = $get('length') > 0 ? $get('length') : 0;
        $w = $get('width') > 0 ? $get('width') : 0;
        $h = $get('height') > 0 ? $get('height') : 0;
        $p = $get('pieces') > 0 ? $get('pieces') : 0;
        $cbm = $l * $w * $h * $p / 1000000;
        $cw_air = $l * $w * $h * $p / 6000;
        $cw_courier = $l * $w * $h * $p / 5000;
        $set('cbm', $cbm);
        $set('cw_air', number_format($cw_air,2));
        $set('cw_courier', $cw_courier);
    }

    protected function getFormModel(): Model|string|null
    {
        return StockEntry::class;
    }

    protected function getFormSchema(): array
    {
        $country = new Countries();

        return [
            Card::make()->schema([

            Card::make()->schema([

                Placeholder::make('Stock Entry Details')->columnSpan(12),
                Select::make('station_code')->label('Station')->required()
                    ->relationship('stationName', 'station_code',
                        fn (Builder $query) => $query->whereIn('group_id', [2,3,4,5,6])->whereNotNull('station_code'))
                    ->preload()
                    ->reactive()
                    ->searchable()
                    ->getOptionLabelFromRecordUsing(fn (ContactList $record) => $record->station_detail)
                    ->columnSpan(2),
                Select::make('vessel')->label('Vessel')->required()
                    ->relationship('vesselName', 'vessel_name',
                        fn (Builder $query) => $query)
                    ->getOptionLabelFromRecordUsing(fn (ContactVessel $record) => $record->vessel_detail)
                    ->preload()->reactive()
                    ->afterStateUpdated(function ($state, callable $set) {
                        $set('client', ContactVessel::find($state)?->clientName->id ?? 0);
                        $set('client_id', ContactVessel::find($state)?->clientName->name ?? 0);
                    })
                    ->afterStateHydrated(function ($state, callable $set) {
                        $set('client', ContactVessel::find($state)?->clientName->id ?? 0);
                        $set('client_id', ContactVessel::find($state)?->clientName->name ?? 0);
                    })
                    ->searchable()
                    ->columnSpan(2),
                Hidden::make('client'),
                TextInput::make('client_id')->label('Client')->required()
                    ->disabled()->columnSpan(2),
                Select::make('supplier')->label('Supplier')->required()
                    ->relationship('supplierName', 'name',
                        fn (Builder $query) => $query->whereIn('group_id', [8]))
                    ->preload()
                    ->searchable()
                    ->columnSpan(2),
                TextInput::make('vessel_po_no')->label('PO Number')->columnSpan(2)->required(),
                Select::make('country')->searchable()->label('Country of Origin')
                    ->options(function () use ($country) {
                        return $country->all()->pluck('name.common', 'name.common')->toArray();
                    })->reactive()
                    ->columnSpan(2),
                DatePicker::make('entry_date')->label('Entry Date')->default(now())->disabled()->columnSpan(2),
                DatePicker::make('arrival_date')->label('Arrival Date')->required()
                    ->columnSpan(2),
                Select::make('status')->label('Cargo Status')->required()
                    ->options(StockEntryStatus::asSelectArray())->columnSpan(2),
                Select::make('cargo')->label('Cargo Description')
                    ->relationship('cargoDesc', 'cargo_name',
                        fn (Builder $query) => $query)
                    ->preload()
                    ->reactive()
                    ->afterStateUpdated(fn ($state, callable $set) => $set('cargo_hsn', Cargo::find($state)?->hsn_code ?? null))
                    ->searchable()
                    ->columnSpan(2),
                TextInput::make('cargo_hsn')->label('HS Code')
                    ->disabled()->columnSpan(1),
                Select::make('currency')->searchable()->label('Currency')->preload()->required()
                    ->relationship('currencyName', 'name', fn (Builder $query) => $query)
                    ->getOptionLabelFromRecordUsing(fn (Currency $record) => $record->currency_detail)
                    ->placeholder('Select')
                    ->columnSpan(2),
                TextInput::make('cargo_value')->label('Cargo Value')->columnSpan(1)->required()
                ->reactive()
                ->afterStateUpdated(function (\Filament\Forms\Set $set, $state) {
                    $set('cargo_value', str_replace( ',', '', $state ));
                }),

            ])->columnSpan(12)->columns(12),

            Card::make()->schema([
                Repeater::make('cargo_details')->label('Cargo Details')
                    ->relationship('stockDetails')
                    ->schema([
                        Group::make()->schema([
                            TextInput::make('length')->label('Length')->required()
                                ->reactive()
                                ->hintIcon(function (callable $get){
                                    $l = $get('length') ?? 0;
                                    if ($l > 200){
                                        return 'heroicon-s-exclamation-circle';
                                    }
                                    return null;
                                })
                                ->afterStateUpdated(function (callable $get, callable $set){
                                    self::calculate($get, $set);
                                    $l = $get('length') ?? 0;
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
                                })
                                ->columnSpan(2),
                            TextInput::make('width')->label('Width')->required()
                                ->reactive()
                                ->hintIcon(function (callable $get){
                                    $w = $get('width') ?? 0;
                                    if ($w > 200){
                                        return 'heroicon-s-exclamation-circle';
                                    }
                                    return null;
                                })
                                ->afterStateUpdated(function (callable $get, callable $set){
                                    self::calculate($get, $set);
                                    $w = $get('width') ?? 0;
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
                                })
                                ->columnSpan(2),
                            TextInput::make('height')->label('Height')->required()
                                ->reactive()
                                ->hintIcon(function (callable $get){
                                    $h = $get('height') ?? 0;
                                    if ($h > 155){
                                        return 'heroicon-s-exclamation-circle';
                                    }
                                    return null;
                                })
                                ->afterStateUpdated(function (callable $get, callable $set){
                                    self::calculate($get, $set);
                                    $h = $get('height') ?? 0;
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
                                })
                                ->columnSpan(2),
                            TextInput::make('pieces')->label('Pieces')->required()
                                ->reactive()
                                ->afterStateUpdated(fn (callable $get, callable $set) => self::calculate($get, $set))
                                ->columnSpan(2),
                            TextInput::make('weight')->label('Weight')->required()
                                ->columnSpan(2),
                        ])->columnSpan(4)->columns(10),
                        Group::make()->schema([
                            Checkbox::make('dg')->label('DG')->columnSpan(1),
                            Checkbox::make('repacking_status')->label('Repacking Status')->columnSpan(1),
                            Checkbox::make('medicine')->label('Medicine')->columnSpan(2),
                        ])->columnSpan(2)->columns(2),
                        Group::make()->schema([
                            Select::make('package_type')->label('Package Type')
//                                    ->required(function () {
//                                    if (auth()->user()->hasRole('Agent')){
//                                        return true;
//                                    }
//                                    return false;
//                                })
                                ->options(PackageType::asSelectArray())->columnSpan(2),
                            TextInput::make('cbm')->label('CBM')->disabled()->columnSpan(1),
                            TextInput::make('cw_air')->label('CWT AIR')->disabled()->columnSpan(1),
                            TextInput::make('cw_courier')->label('CWT COURIER')->disabled()->columnSpan(1),
                            TextInput::make('warehouse_location')->label('WHL')->columnSpan(2),
                            Hidden::make('ad_hoc_detail_id'),
                        ])->columnSpan(6)->columns(7),

                    ])
                    ->createItemButtonLabel('+ Add Cargo Detail')
//                        ->dehydrated()
//                        ->disableLabel()
                    ->columnSpan(12)
                    ->columns(12),
            ])->columnSpan(12)->columns(12),

            Group::make()->schema([
                Card::make()->schema([
                    Repeater::make('charges')->label('Charges')
                        ->relationship('stockCharges')
                        ->schema([
                            Select::make('description')->label('Description')
                                ->options(TariffMaster::pluck('name','name'))
                                ->reactive()
                                ->afterStateUpdated(function(Callable $get,Callable $set){

                                    if($get('../../station_code')){
                                        return $set('agent',$get('../../station_code'));
                                    }
                                })
                                ->columnSpan(2),
                            Select::make('agent')->label('Agent')->preload()->reactive()
                                ->relationship('agentName', 'name', fn (Builder $query) => $query->whereIn('group_id', [2,3,4,5,6]))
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
                            TextInput::make('charges')->label('Charges')->columnSpan(2),

                        ])
                        ->createItemButtonLabel('+ Add Charge')
//                        ->dehydrated()
//                        ->disableLabel()
                        ->columnSpan(12)
                        ->columns(10),
                ])->columnSpan(12)->columns(12),
                Textarea::make('comments')->label('Comments / Remarks')->rows(3)->columnSpan(12),
            ])->columnSpan(8)->columns(12),

            Group::make()->schema([
                Card::make()->schema([
                    Select::make('mode_of_arrival')->label('Mode of Arrival')->required()
                        ->options(ModeArrival::asSelectArray())->columnSpan(5),
                    TextInput::make('transit_no')->label('Transit ID No')->columnSpan(5)->required(),
                    Select::make('eu_reference')->label('EU Reference')->reactive()
                        ->options(EURefference::asSelectArray())->columnSpan(5),
//                        Placeholder::make('Test')->label('')
//                            ->visible(fn (callable $get) => $get('eu_reference') == null or $get('eu_reference') == '')
//                            ->columnSpan(5),
                    DatePicker::make('t1_validity_date')->label('T1 Validity Date')
                        ->visible(fn (callable $get) => $get('eu_reference') == EURefference::T1)
                        ->columnSpan(3),
                    DatePicker::make('exa_validity_date')->label('EXA Validity Date')
                        ->visible(fn (callable $get) => $get('eu_reference') == EURefference::EXA)
                        ->columnSpan(3),
                    Select::make('storage_type')->label('Storage Type')->reactive()->required()
                        ->options(StorageType::asSelectArray())->columnSpan(4),
                    Checkbox::make('pickup_status')->label('Pickup Status')->columnSpan(4),
                    Checkbox::make('fumigation_status')->label('Fumigation')->columnSpan(2),

                ])->columnSpan(12)->columns(12),
                Card::make()->schema([
                    SpatieMediaLibraryFileUpload::make('media')->label('Attach Document')->collection('stock_documents')
                        ->multiple()
                        ->placeholder('Upload')
                        ->columnSpan(12)
                ])->columnSpan(12)->columns(12),
            ])->columnSpan(4)->columns(12),
                        ])->columns(12)
        ];
    }

    public function submit()
    {
        $data = $this->form->getState();
        $data['created_by'] = auth()->user()->id;
        $data['user_id'] = auth()->id();
        if (auth()->user()->hasRole('super_admin')){
            $data['is_approved'] = 1;
        }
        try{

            DB::beginTransaction();

            $stockEntry = StockEntry::create($data);
            $this->form->model($stockEntry)->saveRelationships();

            foreach ($this->cargo_details as $cargo_detail) {
                if (isset($cargo_detail['ad_hoc_detail_id'])){
                    AdHocQuoteDetail::whereId($cargo_detail['ad_hoc_detail_id'])->update([
                        'status' => 1,
                    ]);
                }
            }

            $prefix = $stockEntry->stationName->station_code;
            $contact_last_id = StockEntry::where('stock_entry_no', 'like', '%'.$prefix.'%')->orderByDesc('id')->first();
//            $contact_last_id = StockEntry::whereStationCode($stockEntry->station_code)->orderByDesc('id')->whereNotNull('stock_entry_no')->first();
            $contact_id_tmp = $contact_last_id ? substr($contact_last_id->stock_entry_no,
                strlen($prefix)) : "0000";
            $unique_code = $prefix . sprintf('%04d', intval($contact_id_tmp) + 1);

            //update extra charge
            $totalExtraCharge = StockCharge::whereStockEntryId($stockEntry->id)->sum('charges');
            $totalNoOfPcs = StockEntryDetail::whereStockEntryId($stockEntry->id)->sum('pieces');
            $totalWeight = StockEntryDetail::whereStockEntryId($stockEntry->id)->sum('weight');
            $charge = StockEntry::find($stockEntry->id);
            $charge->cargo_charges = $totalExtraCharge;
            $charge->stock_entry_no = $unique_code;
            $charge->no_of_pieces = $totalNoOfPcs;
            $charge->total_weight = $totalWeight;

            if (!auth()->user()->hasRole('super_admin')){
                $charge->status = StockEntryStatus::NEW;
                $charge->active = 0;
            }
            $charge->save();

            // stock history update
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
            if (!auth()->user()->hasRole('super_admin')){
                $stock->stock_status = StockEntryStatus::NEW;
            }else{
                $stock->stock_status = $stockEntry->status;
            }
            $stock->status = StockStatus::StockCreated;
            if (auth()->user()->hasRole('super_admin')){
                $stock->active = 1;
            }
            $stock->save();

            DB::commit();

            Notification::make()
                ->title('Ad HOC Stock Created Successfully')
                ->success()
                ->send();

            $this->redirect(StockList::getUrl());


        } catch (\Exception $exception) {
            Log::emergency("Exception while creating ad hoc stock " . $exception->getMessage() . " on line " . $exception->getLine());

            Notification::make()
                ->title($exception->getMessage())
                ->warning()
                ->send();
        }
    }
}
