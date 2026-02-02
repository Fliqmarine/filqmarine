<?php

namespace App\Filament\Pages;

use App\Enums\EURefference;
use App\Enums\ModeArrival;
use App\Enums\PackageType;
use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Enums\StorageType;
use App\Http\Livewire\Client\StockDetail;
use App\Models\AirportCode;
use App\Models\Cargo;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\Currency;
use App\Models\GeStock;
use App\Models\GeStockDetail;
use App\Models\Stock;
use App\Models\StockCharge;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use App\Models\TariffMaster;
use Awcodes\TableRepeater\Components\TableRepeater;
use Awcodes\TableRepeater\Header;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\HtmlString;
use PhpParser\Builder;
use PragmaRX\Countries\Package\Countries;


class StockEdit extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $model = StockEntry::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.stock-edit';

    protected static ?string $title = 'Move to Stock';

    protected static bool $shouldRegisterNavigation = false;

    public  $ge_stock_id, $geStock, $geStockDetails;

    public $cargo_details = [], $charges = [];

    public $station_code, $vessel,$client, $client_id, $supplier, $vessel_po_no, $country, $entry_date, $arrival_date,$status, $currency, $cargo_value, $comments, $mode_of_arrival;

    public $transit_no, $eu_reference, $storage_type, $pickup_status, $fumigation_status, $media = [], $package_type, $cargo, $cargo_hsn, $exa_validity_date;

    public $sap_gesco_no, $sap_priority, $sap_external_ref_no, $sap_description, $sap_packing_status, $sap_current_location, $sap_stock_date;

    public function mount(Request $request): void
    {
        $this->ge_stock_id = $request->get('ge_stock_id');
        $this->geStock = GeStock::find($this->ge_stock_id);
        $this->geStockDetails = GeStockDetail::where('ge_stock_id',$this->ge_stock_id)->get();

//        dd($this->geStock->transport_mode);
        $vesselRaw = $this->geStock->vessel;
        if (is_string($vesselRaw)) {
            $vesselData = json_decode($vesselRaw, true);
        }
        else {
            $vesselData = $vesselRaw;
        }
        $vesselName = $vesselData[0]['NAME'] ?? null;
        if ($vesselName) {
            $name = ContactVessel::whereRaw('LOWER(REPLACE(vessel_name, " ", "")) = ?', [strtolower(str_replace(' ', '', $vesselName))])->first();
            if ($name){
                $this->vessel = $name->id;
            $this->client_id = $name->clientName->name ?? '';
            $this->client = $name->clientName->id ?? '';
            }
        }
        else{
            $this->vessel = '';
            $this->client = '';
            $this->client_id = '';
        }

        $supplierRaw = $this->geStock->supplier;
        if (is_string($supplierRaw)) {
            $supplierData = json_decode($supplierRaw, true);
        }
        else {
            $supplierData = $supplierRaw;
        }
        $supplierName = $supplierData[0]['NAME'] ?? null;

        if ($supplierName) {
//            dd($supplierName);
            $name = ContactList::where('name', 'like', '%' . $supplierName . '%')->first();
//            $name = ContactList::whereRaw('LOWER(REPLACE(name, " ", "")) = ?', [strtolower(str_replace(' ', '', $supplierName))])->first();
            if ($name){
                $this->supplier = $name->id;
            }else{
                $this->supplier = '';
            }
        }

        $currency = Currency::whereName($this->geStock->currency)->first();

        $this->station_code = $this->geStock->station_code ?? '';
        $this->vessel_po_no = $this->geStock->purchase_order_number ?? null;
        $this->arrival_date = $this->geStock->expected_delivery_date ?? null;
        $this->status = $this->geStock->order_status ?? null;
        $this->currency = $currency->id ?? null;
        $this->cargo_value = $this->geStock->customs_value ?? null;
//        $this->mode_of_arrival = $this->geStock->transport_mode ?? null;
        $this->mode_of_arrival = $this->geStock->transport_mode
            ? ucwords(strtolower($this->geStock->transport_mode))
            : null;
        $this->fumigation_status = '0';
        $this->pickup_status = '0';
        $this->media = [];

        //sap details
        $this->sap_gesco_no = $this->geStock->gesco_order_no ?? null;
        if ($this->geStock->priority){
            if ($this->geStock->priority == 'H'){
                $this->sap_priority = 'High';
            }
            $this->sap_priority = 'Normal';
        }
        $this->sap_external_ref_no = $this->geStock->external_reference ?? null;
        $this->sap_description = $this->geStock->description ?? null;
        $this->sap_packing_status = $this->geStock->pack_status ?? null;
        $this->sap_current_location = $this->geStock->current_location ?? null;
        $this->sap_stock_date = $this->geStock->stock_date ?? null;



        foreach ($this->geStockDetails as $geStockDetail) {
            $l = (int)$geStockDetail->length ?? 0;
            $w = (int)$geStockDetail->width ?? 0;
            $h = (int)$geStockDetail->height ?? 0;
            $p = 1;

            $cbm = $l * $w * $h * $p / 1000000;
            $cw_air = $l * $w * $h * $p / 6000;
            $cw_courier = $l * $w * $h * $p / 5000;

            $this->cargo_details[] = [
                'length' => (int)$geStockDetail->length ?? '',
                'width' => (int)$geStockDetail->width ?? '',
                'height' => (int)$geStockDetail->height ?? '',
                'weight' => (int)$geStockDetail->weight ?? '',
                'dg' => $geStockDetail->is_dangerous_goods ?? 0,
                'pieces' => (int)1 ?? '',
                'cbm' => number_format($cbm,3) ?? 0,
                'cw_air' => number_format($cw_air,2) ?? 0,
                'cw_courier' => $cw_courier ?? 0,
            ];
        }

    }

    protected function getFormModel(): Model|string|null
    {
        return StockEntry::class;
    }

    public function form(Form $form): Form
    {
        $country = new Countries();
        return $form
            ->schema([
                Section::make()->schema([
                    Group::make()->schema([
                        Placeholder::make('Stock Entry Details')->columnSpan(12),
                        TextInput::make('stock_entry_no')->visibleOn('view')->label('Stock Id')->columnSpan(2),
                        Select::make('station_code')
                            ->placeholder('Select')
                            ->label('Station')
                            ->required()
                            ->reactive()
                            ->options(function () {
                                if (auth()->user()->hasRole('Agent')) {
                                    return ContactList::whereUserId(auth()->id())
                                        ->get()
                                        ->mapWithKeys(function ($contact) {
                                            return [$contact->id => $contact->station_detail];
                                        })
                                        ->toArray();
                                }

                                return ContactList::whereIn('group_id', [2, 3, 4, 5, 6])
                                    ->whereNotNull('station_code')
                                    ->get()
                                    ->mapWithKeys(function ($contact) {
                                        return [$contact->id => $contact->station_detail];
                                    })
                                    ->toArray();
                            })
                            ->getOptionLabelFromRecordUsing(fn (ContactList $record) => $record->station_detail)
                            ->getSearchResultsUsing(function (string $search) {
                                return ContactList::where('station_code', 'like', '%' . $search . '%')
                                    ->whereNotNull('station_code')
                                    ->get()
                                    ->mapWithKeys(function ($contact) {
                                        return [$contact->id => $contact->station_detail];
                                    })
                                    ->toArray();
                            })
                            ->default(function () {
                                if (auth()->user()->hasRole('Agent')) {
                                    $contact = ContactList::whereUserId(auth()->id())->first();
                                    return $contact ? $contact->id : null;
                                }
                            })
                            ->disabled(function () {
                                return request()->route()->getName() == 'filament.resources.stocks.edit';
                            })
                            ->preload()
                            ->searchable()
                            ->columnSpan(3),
                        Select::make('vessel')
                            ->placeholder('Select')
                            ->label('Vessel')
//                            ->required()
                            ->options(function () {
                                return ContactVessel::all()
                                    ->mapWithKeys(function ($vessel) {
                                        return [$vessel->id => $vessel->vessel_detail];
                                    })
                                    ->toArray();
                            })
                            ->getSearchResultsUsing(function (string $search) {
                                return ContactVessel::where('vessel_name', 'like', '%' . $search . '%')
                                    ->get()
                                    ->mapWithKeys(function ($vessel) {
                                        return [$vessel->id => $vessel->vessel_detail];
                                    })
                                    ->toArray();
                            })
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
                        TextInput::make('client_id')->label('Client')
//                            ->required()
                            ->disabled()->columnSpan(3),
                        Select::make('supplier')->label('Supplier')
//                            ->required()
                            ->placeholder('Select')
                            ->options(function () {
                                return ContactList::whereIn('group_id', [8])->pluck('name', 'id')->toArray();
                            })
                            ->getSearchResultsUsing(function (string $search) {
                                return ContactList::where('name', 'like', '%' . $search . '%')
                                    ->whereIn('group_id', [8])
                                    ->get()
                                    ->mapWithKeys(function ($contact) {
                                        return [$contact->id => $contact->name];
                                    })
                                    ->toArray();
                            })
                            ->searchable()
                            ->columnSpan(3),
                    ])
                        ->columns(12)
                        ->columnSpan(12),

                    Group::make()->schema([
                        TextInput::make('vessel_po_no')
//                            ->rules('required')
                            ->reactive()
                            ->helperText(function (callable $get){
                                $po_no = $get('vessel_po_no');
                                $base_url = url('/').'/';
                                $current_url = request()->url();
                                $urlString = str_replace($base_url,'',$current_url);
                                if($po_no && $urlString == "livewire/message/app.filament.resources.stock-resource.pages.create-stock"){
                                    $stock_entry = Stock::whereVesselPo($po_no)->first();
                                    if($stock_entry){
                                        $message = 'PO Number already exist';
                                        $buttonText = 'View';
                                        $buttonStyles = 'background-color:#e12171;padding: 2%;margin: 3%;';
                                        $buttonClasses = 'bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-full';
                                        return new HtmlString(
                                            '<span style="color: red;">' . htmlspecialchars($message) . '</span>' .
                                            '<button
                                            wire:click="existingPoNo(' . optional($stock_entry)->id . ')"
                                            type="button"
                                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-full"
                                            style="background-color:#e12171; padding: 2%; margin: 3%;">
                                            View
                                        </button>'
                                        );
                                    }

                                }
                                return null;
                            })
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
                        Select::make('country')
                            ->placeholder('Select')
                            ->searchable()
                            ->label('Country of Origin')
                            ->options(function () use ($country) {
                                return AirportCode::groupBy('country_name')->pluck('country_name', 'country_name')->toArray();
                            })
                            ->getSearchResultsUsing(function (string $search) {
                                return AirportCode::where('country_name', 'like', '%' . $search . '%')
                                    ->groupBy('country_name')
                                    ->pluck('country_name', 'country_name')
                                    ->toArray();
                            })
                            ->afterStateUpdated(function (callable $get, callable $set) {
                                $country = $get('country') ?? '';
                                if($country) {
                                    $airport = AirportCode::whereCountryName($country)->first();
                                    $countryCode = $airport->country_abbreviation ?? '';

                                    if ($countryCode) {
                                        // Get the list of timezones for the selected country
                                        $timezones = \DateTimeZone::listIdentifiers(\DateTimeZone::PER_COUNTRY, $countryCode);

                                        // If the country has a timezone, use the first one (or customize if multiple timezones exist)
                                        if (!empty($timezones)) {
                                            $timezone = $timezones[0];
                                            // Set the entry date to the current date in the selected timezone
                                            $set('entry_date', now()->timezone($timezone)->toDateString());
                                        } else {
                                            // Default to server's timezone if no timezone is found
                                            $set('entry_date', now()->toDateString());
                                        }
                                    } else {
                                        // Default to server's timezone if the country code is not found
                                        $set('entry_date', now()->toDateString());
                                    }
                                } else {
                                    // Default to server's timezone if the country code is not found
                                    $set('entry_date', now()->toDateString());
                                }
                            })
                            ->reactive()
//                            ->required()
                            ->columnSpan(2),
                        DatePicker::make('entry_date')->label('Entry Date')->reactive()->disabled()->dehydrated()->columnSpan(2)->native(false),
                        DatePicker::make('arrival_date')->label('Arrival Date')
//                            ->required()
                                ->native(false)
                            ->closeOnDateSelection()
                            ->columnSpan(2),
                        Select::make('status')
                            ->placeholder('Select')
                            ->validationAttribute('Cargo Status')
                            ->label('Cargo Status')->reactive()
                            ->searchable()
//                            ->required()
                            ->options(function (callable $get) {
                                if ($get('status') == StockEntryStatus::InProcess) {
                                    return collect(StockEntryStatus::asSelectArray());
                                }
                                return  collect(StockEntryStatus::asSelectArray())->forget([StockEntryStatus::NEW,StockEntryStatus::SHIPPED,StockEntryStatus::InProcess,
                                    StockEntryStatus::QuoteRequested,StockEntryStatus::Finished
                                ]);
                            })->columnSpan(2),
                        Select::make('cargo')->label('Cargo Description')
                            ->placeholder('Select')
//                            ->relationship('cargoDesc', 'cargo_name',
//                                fn (Builder $query) => $query)

                            ->options(Cargo::pluck('cargo_name', 'id'))
                            ->preload()
                            ->reactive()
                            ->afterStateUpdated(fn ($state, callable $set) => $set('cargo_hsn', Cargo::find($state)?->hsn_code ?? null))
                            ->searchable()->columnSpan(2)
                            ->columnSpan(2),
                    ])
                        ->columns(12)
                        ->columnSpan(12),
                    TextInput::make('cargo_hsn')->label('HS Code')->columnSpan(2)->extraAttributes(function () {
                        return [
                            'style' => 'width:160px',
                        ];
                    })
                        ->disabled()->dehydrated(),
                    Select::make('currency')->searchable()->label('Currency')->preload()
//                        ->required()
//                        ->relationship('currencyName', 'name', fn (Builder $query) => $query)
                            ->options(Currency::pluck('name', 'id')->toArray())
                        ->getOptionLabelFromRecordUsing(fn (Currency $record) => $record->name)
                        ->getSearchResultsUsing(function (string $search) {
                            return Currency::where('name', 'like', '%' . $search . '%')
                                ->get()
                                ->mapWithKeys(function ($currency) {
                                    return [$currency->id => $currency->name];
                                })
                                ->toArray();
                        })
                        ->placeholder('Select')
                        ->columnSpan(1),
                    TextInput::make('cargo_value')
                        ->columnSpan(2)
//                        ->rules('required')
                        ->numeric()->columnSpan(2)->extraAttributes(function () {
                            return [
                                'style' => 'width:190px',
                            ];
                        })
                        ->validationAttribute('Cargo Value')
                        ->label(new HtmlString('Cargo Value <sup class="font-medium text-danger-700">*</sup>'))
                        ->reactive()
                ])->columnSpan(12)->columns(12),
                Section::make()->schema([
                    Group::make()->schema([
                        Placeholder::make('Sap Details')->columnSpan(12),
                        TextInput::make('sap_gesco_no')->label('Gesco No')->columnSpan(2),
                        Select::make('sap_packing_status')->label('Packing Status')
                            ->options([
                            'PARTIAL' => 'PARTIAL',
                            'FULL' => 'FULL',
                        ])->columnSpan(2),
                        TextInput::make('sap_priority')->label('Priority')->columnSpan(2),
                        TextInput::make('sap_external_ref_no')->label('External Ref No')->columnSpan(2),
                        TextInput::make('sap_description')->label('Description')->columnSpan(2),
                        TextInput::make('sap_current_location')->label('Current Location')->columnSpan(2),
                        DatePicker::make('sap_stock_date')->label('Stock Date')->columnSpan(2)->native(false)->closeOnDateSelection(),
                    ])
                        ->columns(12)
                        ->columnSpan(12),
                ])->columnSpan(12)->columns(12),
                Section::make()->schema([
                    TableRepeater::make('cargo_details')->label('Cargo Details')
//                        ->relationship('stockDetails')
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
                        // inside your form schema
                        ->schema([
                            TextInput::make('length')
                                ->rules('required')
                                ->hiddenLabel()
                                ->validationAttribute('Length')
                                ->label(new HtmlString('Length <sup class="font-medium text-danger-700">*</sup>'))
                                ->reactive()
                                ->numeric()
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn (callable $get, callable $set) => self::calculate($get, $set))
                                ->hintIcon(function (callable $get){
                                    $l = $get('length') ?? 0;
                                    return $l > 200 ? 'heroicon-s-exclamation-circle' : null;
                                })
                                ->columnSpan(1),

                            TextInput::make('width')
                                ->rules('required')
                                ->hiddenLabel()
                                ->validationAttribute('Width')
                                ->label(new HtmlString('Width <sup class="font-medium text-danger-700">*</sup>'))
                                ->reactive()
                                ->numeric()
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn (callable $get, callable $set) => self::calculate($get, $set))
                                ->hintIcon(function (callable $get){
                                    $w = $get('width') ?? 0;
                                    return $w > 200 ? 'heroicon-s-exclamation-circle' : null;
                                })
                                ->columnSpan(1),

                            TextInput::make('height')
                                ->rules('required')
                                ->hiddenLabel()
                                ->validationAttribute('Height')
                                ->label(new HtmlString('Height <sup class="font-medium text-danger-700">*</sup>'))
                                ->reactive()
                                ->numeric()
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn (callable $get, callable $set) => self::calculate($get, $set))
                                ->hintIcon(function (callable $get){
                                    $h = $get('height') ?? 0;
                                    return $h > 155 ? 'heroicon-s-exclamation-circle' : null;
                                })
                                ->columnSpan(1),

                            TextInput::make('pieces')
                                ->reactive()
                                ->hiddenLabel()
                                ->rules('required')
                                ->validationAttribute('Pieces')
                                ->label(new HtmlString('Pieces <sup class="font-medium text-danger-700">*</sup>'))
                                ->live(onBlur: true)
                                ->numeric()
                                ->afterStateUpdated(fn (callable $get, callable $set) => self::calculate($get, $set))
                                ->columnSpan(1),

                            TextInput::make('weight')
                                ->reactive()
                                ->hiddenLabel()
                                ->numeric()
                                ->rules('required')
                                ->validationAttribute('Weight')
                                ->label(new HtmlString('Weight <sup class="font-medium text-danger-700">*</sup>'))
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn (callable $get, callable $set) => self::calculate($get, $set))
                                ->columnSpan(1),

                            Checkbox::make('dg')->label('DG')->columnSpan(1)->hiddenLabel(),
                            Checkbox::make('repacking_status')->label('Repacking Required')->columnSpan(1)->hiddenLabel(),
                            Checkbox::make('medicine')->label('Medicine')->columnSpan(1)->hiddenLabel(),

                            Select::make('package_type')
                                ->placeholder('Select')
                                ->label('Package Type')
                                ->searchable()
                                ->reactive()
//                                ->required()
                                ->afterStateUpdated(function (callable $get, callable $set){
                                    if ($get('length') > 200) {
                                        Notification::make()
                                            ->title('Length exceeded 200cms')
                                            ->actions([ Action::make('close')->button()->close() ])
                                            ->warning()
                                            ->send();
                                    }
                                    if ($get('height') > 155) {
                                        Notification::make()
                                            ->title('Height exceeded 155cms')
                                            ->actions([ Action::make('close')->button()->close() ])
                                            ->warning()
                                            ->send();
                                    }
                                    if ($get('width') > 200) {
                                        Notification::make()
                                            ->title('Width exceeded 200cms')
                                            ->actions([ Action::make('close')->button()->close() ])
                                            ->warning()
                                            ->send();
                                    }
                                    self::calculate($get, $set);
                                })
                                ->options(PackageType::asSelectArray())
                                ->columnSpan(2)
                                ->hiddenLabel(),

                            TextInput::make('cbm')
                                ->label('CBM')
                                ->disabled()
                                ->dehydrated()
                                ->dehydrateStateUsing(fn ($state) => $state !== null ? (float) $state : null)
                                ->columnSpan(2)
                                ->hiddenLabel(),

                            TextInput::make('cw_air')
                                ->label('CWT AIR')
                                ->disabled()
                                ->dehydrated()
                                ->dehydrateStateUsing(fn ($state) => $state !== null ? (float) $state : null)
                                ->columnSpan(2)
                                ->hiddenLabel(),

                            TextInput::make('cw_courier')
                                ->label('CWT COURIER')
                                ->disabled()
                                ->dehydrated()
                                ->dehydrateStateUsing(fn ($state) => $state !== null ? (float) $state : null)
                                ->columnSpan(2)
                                ->hiddenLabel(),

                            TextInput::make('warehouse_location')->label('WHL')->columnSpan(2)->hiddenLabel(),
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
                    Section::make()->schema([
                        Repeater::make('charges')->label('Charges')
//                            ->relationship('stockCharges')

                            ->defaultItems(0)
                            ->schema([
                                Select::make('description')->label('Description')
                                    ->placeholder('Select')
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
                                    ->options(function () {
                                        if (auth()->user()->hasRole('Agent')) {
                                            return ContactList::whereUserId(auth()->id())
                                                ->get()
                                                ->mapWithKeys(function ($contact) {
                                                    return [$contact->id => $contact->name];
                                                })
                                                ->toArray();
                                        }
                                        return ContactList::whereIn('group_id', [2, 3, 4, 5, 6])
                                            ->get()
                                            ->mapWithKeys(function ($contact) {
                                                return [$contact->id => $contact->name];
                                            })
                                            ->toArray();
                                    })
//                                    ->relationship('agentName', 'name',
//                                        function (Builder $query) {
//                                            if (auth()->user()->hasRole('Agent')) {
//                                                return $query->whereUserId(auth()->id());
//                                            }
//                                            return $query->whereIn('group_id', [2,3,4,5,6]);
//                                        }
//                                    )
                                    ->default(function() {
                                        if (auth()->user()->hasRole('Agent')) {
                                            return ContactList::whereUserId(auth()->id())->first()->id;
                                        }
                                    })
                                    ->getSearchResultsUsing(function (string $search) {
                                        return ContactList::where('name', 'like', '%' . $search . '%')
                                            ->whereIn('group_id', [2,3,4,5,6])
                                            ->get()
                                            ->mapWithKeys(function ($contact) {
                                                return [$contact->id => $contact->name];
                                            })
                                            ->toArray();
                                    })
//                                    ->getOptionLabelFromRecordUsing(fn (Currency $record) => $record->currency_detail)
                                    ->placeholder('Select')->searchable()
                                    ->columnSpan(2),
                                TextInput::make('invoice')->label('Invoice No')->columnSpan(2),
                                Select::make('currency')->label('Currency')->preload()->reactive()
//                                    ->relationship('currencyName', 'name', fn (Builder $query) => $query)
                                    ->options(function () {
                                        return Currency::all()
                                            ->mapWithKeys(function ($currency) {
                                                return [$currency->id => $currency->currency_detail];
                                            })
                                            ->toArray();
                                    })
                                    ->afterStateUpdated(fn ($state, callable $set) => $set('currency', $state))
                                    ->getSearchResultsUsing(function (string $search) {
                                        return Currency::where('name', 'like', '%' . $search . '%')
                                            ->get()
                                            ->mapWithKeys(function ($currency) {
                                                return [$currency->id => $currency->currency_detail];
                                            })
                                            ->toArray();
                                    })
//                                    ->getOptionLabelFromRecordUsing(fn (Currency $record) => $record->currency_detail)
                                    ->placeholder('Select')->searchable()
                                    ->columnSpan(2),
//                                TextInput::make('currency1'),
                                TextInput::make('charges')->label('Charges')->columnSpan(2)->numeric()
//                                    ->mask( fn(TextInput\Mask $mask)  => $mask
//                                        ->numeric()
//                                        ->padFractionalZeros()
//                                    )
                                ,

                            ])
                            ->addActionLabel('+ Add Charge')
//                        ->dehydrated()
//                        ->hiddenLabel()
                            ->columnSpan(12)
                            ->columns(12),
                    ])->columnSpan(12)->columns(12),
                    Textarea::make('comments')->label('Comments / Remarks')->rows(3)->columnSpan(12),
                ])->columnSpan(9)->columns(12)->visible(!auth()->user()->hasRole('Client')),
                Group::make()->schema([
                    Card::make()->schema([
                        Select::make('mode_of_arrival')->label('Mode of Arrival')
//                            ->required()
                            ->placeholder('Select')
                            ->native(false)
                            ->searchable()
                            ->options(collect(ModeArrival::asSelectArray())->mapWithKeys(fn ($label, $key) => [(string) $key => $label])->toArray())
                            ->columnSpan(6),
                        TextInput::make('transit_no')->columnSpan(6)
//                            ->rules('required')
                            ->validationAttribute('Transit ID No')
                            ->label(new HtmlString('Transit ID No <sup class="font-medium text-danger-700">*</sup>')),
                        Select::make('eu_reference')->label('EU Reference')->reactive()
                            ->placeholder('Select')
                            ->searchable()
                            ->options(EURefference::asSelectArray())->columnSpan(6),
                        DatePicker::make('t1_validity_date')->label('T1 Validity Date')
                            ->visible(fn (callable $get) => $get('eu_reference') == EURefference::T1)
                            ->columnSpan(6),
                        DatePicker::make('exa_validity_date')->label('EXA Validity Date')
                            ->visible(fn (callable $get) => $get('eu_reference') == EURefference::EXA)
                            ->columnSpan(6),
                        Select::make('storage_type')->label('Storage Type')->reactive()
//                            ->required()
                            ->searchable()
                            ->placeholder('Select')
                            ->options(StorageType::asSelectArray())->columnSpan(6),
                        Checkbox::make('pickup_status')->label('Pickup Status')->columnSpan(6)->default(0),
                        Checkbox::make('fumigation_status')->label('Fumigation')->columnSpan(6)->default(0),

                    ])->columnSpan(12)->columns(12),
                    Card::make()->schema([
                        FileUpload::make('media')->label('Attach Document')
//                            ->enableDownload()->collection('stock_documents')
                            ->multiple()
                            ->placeholder('Upload')
                            ->columnSpan(12)
                    ])->columnSpan(12)->columns(12),
                ])->columnSpan(3)->columns(12),
            ])->columns(12);
    }

    public static function calculate(callable $get, callable $set): void
    {
        $l = floatval($get('length') ?? 0);
        $w = floatval($get('width') ?? 0);
        $h = floatval($get('height') ?? 0);
        $p = floatval($get('pieces') ?? 0);

        if ($l > 0 && $w > 0 && $h > 0 && $p > 0) {
            $cbm = $l * $w * $h * $p / 1000000;
            $cw_air = $l * $w * $h * $p / 6000;
            $cw_courier = $l * $w * $h * $p / 5000;

            $set('cbm', $cbm);
            $set('cw_air', number_format($cw_air,3));
            $set('cw_courier', $cw_courier);
        } else {
            $set('cbm', null);
            $set('cw_air', null);
            $set('cw_courier', null);
        }
    }

    public function submit()
    {
//        $this->validate();
//        dd('true');
        $data = $this->form->getState();
        $data['created_by'] = auth()->user()->id;
        $data['origin_station_code'] = $data['station_code'];
        $data['status'] = StockEntryStatus::PENDING;

        try {
            DB::beginTransaction();

            $stockEntry = StockEntry::create($data);

            $GeStock = GeStock::whereId($this->ge_stock_id)->update(['stock_status' => 'Stock Moved']);

            $this->form->model($stockEntry)->saveRelationships();



            $prefix = $stockEntry->stationName->station_code;
            $contact_last_id = StockEntry::whereOriginStationCode($stockEntry->station_code)->orderByDesc('id')->whereNotNull('stock_entry_no')->first();
            $contact_id_tmp = $contact_last_id ? substr($contact_last_id->stock_entry_no,
                strlen($prefix)) : "0000";
            $unique_code = $prefix . sprintf('%04d', intval($contact_id_tmp) + 1);


            if($data['media']){
                foreach ($data['media'] as $document) {
                    $stockEntry->addMedia(storage_path('app/public/' . $document))->toMediaCollection('stock_documents');
                }
            }

            $stock = new Stock();
            $stock->stock_id = $stockEntry->id;
            $stock->client_id = $stockEntry->client;
            $stock->vessel_id = $stockEntry->vessel;
            $stock->supplier_id = $stockEntry->supplier;
            $stock->vessel_po = $stockEntry->vessel_po_no;
            $stock->mode_of_arrival = $stockEntry->mode_of_arrival;
            $stock->arrival_date = $stockEntry->arrival_date;
            $stock->transit_no = $stockEntry->transit_no;
            $stock->origin_station_id = $stockEntry->station_code;
            $stock->ge_stock_id = $this->ge_stock_id;
            $stock->stock_status = StockEntryStatus::PENDING;
            $stock->status = StockStatus::StockCreated;
            $stock->save();

            if ($data['cargo_details']) {
                foreach ($data['cargo_details'] as $cargoDetail) {

//                    dd($cargoDetail);

                    $stockDetail = new StockEntryDetail();
                    $stockDetail->stock_entry_id = $stockEntry->id;
                    $stockDetail->length = $cargoDetail['length'];
                    $stockDetail->width = $cargoDetail['width'];
                    $stockDetail->height = $cargoDetail['height'];
                    $stockDetail->weight = $cargoDetail['weight'];
                    $stockDetail->pieces = $cargoDetail['pieces'];
                    $stockDetail->dg = $cargoDetail['dg'];
                    $stockDetail->medicine = $cargoDetail['medicine'];
                    $stockDetail->package_type = $cargoDetail['package_type'];
                    $stockDetail->repacking_status = $cargoDetail['repacking_status'];
                    $stockDetail->cbm = $cargoDetail['cbm'];
                    $stockDetail->cw_air = $cargoDetail['cw_air'];
                    $stockDetail->cw_courier = $cargoDetail['cw_courier'];
                    $stockDetail->warehouse_location = $cargoDetail['warehouse_location'];
                    $stockDetail->save();
                }
            }

            if ($data['charges']) {
                foreach ($data['charges'] as $chargeDetail) {

                    $charge = new StockCharge();
                    $charge->stock_entry_id = $stockEntry->id;
                    $charge->description = $chargeDetail['description'];
                    $charge->agent = $chargeDetail['agent'];
                    $charge->invoice = $chargeDetail['invoice'];
                    $charge->currency = $chargeDetail['currency'];
                    $charge->charges = $chargeDetail['charges'];
                    $charge->save();
                }
            }


            $totalExtraCharge = StockCharge::whereStockEntryId($stockEntry->id)->sum('charges');
            $totalNoOfPcs = StockEntryDetail::whereStockEntryId($stockEntry->id)->sum('pieces');
            $totalWeight = StockEntryDetail::whereStockEntryId($stockEntry->id)->sum('weight');

            $stockEntry->stock_entry_no = $unique_code;
            $stockEntry->cargo_charges = $totalExtraCharge;
            $stockEntry->total_weight = $totalWeight;
            $stockEntry->no_of_pieces = $totalNoOfPcs;
            $stockEntry->ge_stocks = (array)$this->ge_stock_id;
            $stockEntry->ge_stock_id = $this->ge_stock_id;
            $stockEntry->save();

            DB::commit();


            Notification::make()
                ->title('Stock Moved Successfully')
                ->success()
                ->send();

            return redirect(GeStocks::getUrl());

        }
        catch (\Exception $exception) {
            Log::emergency("Exception while moving to stock " . $exception->getMessage() . " on line " . $exception->getLine());

            Notification::make()
                ->title($exception->getMessage() . " on line " . $exception->getLine())
                ->warning()
                ->send();
        }


    }

}
