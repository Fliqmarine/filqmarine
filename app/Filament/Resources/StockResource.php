<?php

namespace App\Filament\Resources;

use App\Enums\EURefference;
use App\Enums\ModeArrival;
use App\Enums\PackageType;
use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Enums\StorageType;
use App\Filament\Pages\StockList;
use App\Filament\Resources\StockResource\Pages;
use App\Filament\Resources\StockResource\RelationManagers\StockChargesRelationManager;
use App\Filament\Resources\StockResource\RelationManagers\StockDetailsRelationManager;
use App\Models\AirportCode;
use App\Models\Cargo;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\Currency;
use App\Models\Stock;
use App\Models\StockEntry;
use App\Models\TariffMaster;
use Awcodes\TableRepeater\Components\TableRepeater;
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
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\HtmlString;
use Livewire\Livewire;
use phpDocumentor\Reflection\Types\Callable_;
use PragmaRX\Countries\Package\Countries;

class StockResource extends Resource
{
    protected static ?string $model = StockEntry::class;

    protected static ?string $slug = 'stocks';

//    protected static ?string $recordTitleAttribute = 'stock_entry_no';

    protected static ?string $navigationGroup = 'Stocks';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $navigationLabel = 'Stocks';

    protected static ?string $label = 'Stocks';

    public static function form(Form $form): Form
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
                            return request()->route()->getName() == 'filament.resources.stocks.edit' || auth()->user()->hasRole('Agent');
                        })->dehydrated()
                        ->preload()
                        ->searchable()
                        ->columnSpan(3),
                    Select::make('vessel')
                        ->placeholder('Select')
                        ->label('Vessel')
                        ->required()
//                        ->options(function () {
//                            return ContactVessel::all()
//                                ->mapWithKeys(function ($vessel) {
//                                    return [$vessel->id => $vessel->vessel_detail];
//                                })
//                                ->toArray();
//                        })
//                        ->getSearchResultsUsing(function (string $search) {
//                            return ContactVessel::where('vessel_name', 'like', '%' . $search . '%')
//                                ->get()
//                                ->mapWithKeys(function ($vessel) {
//                                    return [$vessel->id => $vessel->vessel_detail];
//                                })
//                                ->toArray();
//                        })
                        ->options(function () {
                            $excludedContactListIds = [
                                2233,56,1096,1044,2278,2950,2272,2019,
                                2662,955,1765,2350,2684,2617,2079,1316
                            ];

                            $query = ContactVessel::query();

                            if (auth()->user()->hasRole('Agent')) {
                                $query->whereNotIn('contact_list_id', $excludedContactListIds);
                            }

                            return $query
                                ->get()
                                ->mapWithKeys(function ($vessel) {
                                    return [$vessel->id => $vessel->vessel_detail];
                                })
                                ->toArray();
                        })

                        ->getSearchResultsUsing(function (string $search) {
                            $excludedContactListIds = [
                                2233,56,1096,1044,2278,2950,2272,2019,
                                2662,955,1765,2350,2684,2617,2079,1316
                            ];

                            $query = ContactVessel::where('vessel_name', 'like', "%{$search}%");

                            if (auth()->user()->hasRole('Agent')) {
                                $query->whereNotIn('contact_list_id', $excludedContactListIds);
                            }

                            return $query
                                ->get()
                                ->mapWithKeys(function ($vessel) {
                                    return [$vessel->id => $vessel->vessel_detail];
                                })
                                ->toArray();
                        })

                        //                        ->relationship('vesselName', 'vessel_name',
//                            fn (Builder $query) => $query)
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
                        ->disabled()->columnSpan(3)->visible(function (){
                            if (auth()->user()->hasRole('Agent')) {
                                return false;
                            }
                            return true;
                        }),
                    Select::make('supplier')->label('Supplier')->required()
                        ->placeholder('Select')
                        ->options(function () {
                            return ContactList::whereIn('group_id', [8])->pluck('name', 'id')->where('active','=',1)->toArray();
                        })
                        ->getSearchResultsUsing(function (string $search) {
                            return ContactList::where('name', 'like', '%' . $search . '%')
                                ->whereIn('group_id', [8])
                                ->where('active','=',1)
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
                        ->rules('required')
//                        ->validationAttribute('PO Number')
                        // ->unique(StockEntry::class, 'vessel_po_no', fn ($record) => $record)
                        ->reactive()
//                        ->helperText(function (callable $get){
//                            $po_no = $get('vessel_po_no');
//                            // page should be create page
//                            $base_url = url('/').'/';
//                            $current_url = request()->url();
//                            $urlString = str_replace($base_url,'',$current_url);
//                            if($po_no && $urlString == "livewire/message/app.filament.resources.stock-resource.pages.create-stock"){
//                                $stock_entry = Stock::whereVesselPo($po_no)->first();
//                                if($stock_entry){
////                                $this->dispatch('openSlideover','client.stock-detail',['stock_id' => $record->id]);
//                                $message = 'PO Number already exist';
//                                $buttonText = 'View';
//                                $buttonStyles = 'background-color:#e12171;padding: 2%;margin: 3%;';
//                                $buttonClasses = 'bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-full';
//                                return new HtmlString(
//                                    '<span style="color: red;">' . htmlspecialchars($message) . '</span>' .
//                                    '<button
//                                            wire:click="existingPoNo(' . optional($stock_entry)->id . ')"
//                                            type="button"
//                                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-full"
//                                            style="background-color:#e12171; padding: 2%; margin: 3%;">
//                                            View
//                                        </button>'
//                                );
//                            }
//
//                            }
//                            return null;
//                        })
                            ->live(debounce: 500)
                            ->afterStateUpdated(function ($state, $livewire) {
                                if (! $state) {
                                    return;
                                }
                                if (StockEntry::where('vessel_po_no', $state)->exists()) {
                                    $livewire->mountAction('poExists');
                                }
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
                        ->required()
                        ->columnSpan(2),
                    DatePicker::make('entry_date')->label('Entry Date')->reactive()->disabled()->dehydrated()->columnSpan(2)->native(false),
                    DatePicker::make('arrival_date')->label('Arrival Date')->required()->closeOnDateSelection()
                        ->native(false)
                        ->columnSpan(2),
                    Select::make('status')
                        ->placeholder('Select')
                        ->validationAttribute('Cargo Status')
                        ->label('Cargo Status')->reactive()
                        ->searchable()
                        ->required()
                        ->options(function (callable $get) {
                            if ($get('status') == StockEntryStatus::InProcess) {
                                return collect(StockEntryStatus::asSelectArray());
                            }
//                            if (Carbon::parse($get('arrival_date'))->isFuture()){
//                                return collect(StockEntryStatus::asSelectArray())->forget([
//                                    StockEntryStatus::ONSTOCK,StockEntryStatus::NEW,StockEntryStatus::SHIPPED,StockEntryStatus::InProcess,
//                                    StockEntryStatus::QuoteRequested,StockEntryStatus::Finished,StockEntryStatus::TRANSIT
//                                ]);
//                            }
                            return  collect(StockEntryStatus::asSelectArray())->forget([StockEntryStatus::NEW,StockEntryStatus::SHIPPED,StockEntryStatus::InProcess,
                                StockEntryStatus::QuoteRequested,StockEntryStatus::Finished
                            ]);
                        })->columnSpan(2),
                    Select::make('cargo')->label('Cargo Description')
                        ->placeholder('Select')
                        ->relationship('cargoDesc', 'cargo_name',
                            fn (Builder $query) => $query)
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
                    Select::make('currency')->searchable()->label('Currency')->preload()->required()
                        ->relationship('currencyName', 'name', fn (Builder $query) => $query)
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
                        ->rules('required')
                        ->numeric()->columnSpan(2)->extraAttributes(function () {
                            return [
                                'style' => 'width:190px',
                            ];
                        })
                        ->validationAttribute('Cargo Value')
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
//                        ->mask( fn(TextInput\Mask $mask) => $mask
//                                    ->numeric()
//                            ->padFractionalZeros()
//                        )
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
                    TableRepeater::make('cargo_details')->label('Cargo Details')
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
                                    ->rules('required')
                                    ->hiddenLabel()
                                    ->validationAttribute('Length')
                                    ->label(new HtmlString('Length <sup class="font-medium text-danger-700">*</sup>'))
                                    ->reactive()
                                    ->numeric()
                                    ->live(onBlur: true)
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
                                    ->columnSpan(1),
                                TextInput::make('width')
                                    ->rules('required')
                                    ->hiddenLabel()
                                    ->validationAttribute('Width')
                                    ->label(new HtmlString('Width <sup class="font-medium text-danger-700">*</sup>'))
                                    ->reactive()
                                    ->integer()
                                    ->live(onBlur: true)
//                                    ->extraAttributes(function (){
//                                        return [
//                                            'style' => 'width:105px',
//                                        ];
//                                    })
//                                    ->mask( fn(TextInput\Mask $mask) => $mask
//                                        ->numeric()
//                                    )
                                    ->hintIcon(function (callable $get){
                                        $w = $get('width') ?? 0;
                                        if ($w > 200){
                                            return 'heroicon-s-exclamation-circle';
                                        }
                                        return null;
                                    })
                                    ->columnSpan(1),
                                TextInput::make('height')
                                    ->rules('required')
                                    ->hiddenLabel()
                                    ->validationAttribute('Height')
                                    ->label(new HtmlString('Height <sup class="font-medium text-danger-700">*</sup>'))
                                    ->reactive()
                                    ->integer()
                                    ->live(onBlur: true)
//                                    ->extraAttributes(function (){
//                                        return [
//                                            'style' => 'width:105px',
//                                        ];
//                                    })
//                                    ->mask( fn(TextInput\Mask $mask) => $mask
//                                        ->numeric()
//                                    )
                                    ->hintIcon(function (callable $get){
                                        $h = $get('height') ?? 0;
                                        if ($h > 155){
                                            return 'heroicon-s-exclamation-circle';
                                        }
                                        return null;
                                    })
                                    ->live(onBlur: true)
                                    ->columnSpan(1),
                                TextInput::make('pieces')
                                    ->reactive()
                                    ->hiddenLabel()
                                    ->rules('required')
                                    ->validationAttribute('Pieces')
                                    ->label(new HtmlString('Pieces <sup class="font-medium text-danger-700">*</sup>'))
//                                    ->extraAttributes(function (){
//                                        return [
//                                            'style' => 'width:105px',
//                                        ];
//                                    })
//                                    ->mask( fn(TextInput\Mask $mask) => $mask
//                                        ->numeric()
//                                    )
                                    ->live(onBlur: true)
                                    ->integer()
                                    ->columnSpan(1),
                                TextInput::make('weight')
                                    ->reactive()
                                    ->hiddenLabel()
                                    ->integer()
                                    ->rules('required')
                                    ->validationAttribute('Weight')
                                    ->label(new HtmlString('Weight <sup class="font-medium text-danger-700">*</sup>'))
//                                    ->extraAttributes(function (){
//                                        return [
//                                            'style' => 'width:105px',
//                                        ];
//                                    })
//                                    ->mask( fn(TextInput\Mask $mask) => $mask
//                                        ->numeric()
//                                    )
                                    ->live(onBlur: true)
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
                                ->live(onBlur: true)
                                ->afterStateUpdated(function (callable $get, callable $set) {
                                    $l = $get('length') ?? 0;
                                    $w = $get('width') ?? 0;
                                    $h = $get('height') ?? 0;
                                    $p = $get('pieces') ?? 0;
                                    $weight = $get('weight') ?? 0;
                                    $packageType = $get('package_type');

                                    if ($l > 200) {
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

                                    if ($l && $w && $h && $p && $weight && $packageType) {
                                        self::calculate($get, $set);
                                    }
                                })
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
                    Section::make()->schema([
                        Repeater::make('charges')->label('Charges')
                            ->relationship('stockCharges')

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
                        Select::make('mode_of_arrival')->label('Mode of Arrival')->required()
                            ->placeholder('Select')
                            ->native(false)
                            ->searchable()
                            ->options(collect(ModeArrival::asSelectArray())->mapWithKeys(fn ($label, $key) => [(string) $key => $label])->toArray())
//                            ->options(ModeArrival::asSelectArray())
                            ->columnSpan(6),
                        TextInput::make('transit_no')->columnSpan(6)
                            ->rules('required')
                            ->validationAttribute('Transit ID No')
                            ->label(new HtmlString('Transit ID No <sup class="font-medium text-danger-700">*</sup>')),
                        Select::make('eu_reference')->label('EU Reference')->reactive()
                            ->placeholder('Select')
                            ->searchable()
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
                            ->searchable()
                            ->placeholder('Select')
                            ->options(StorageType::asSelectArray())->columnSpan(6),
                        Checkbox::make('pickup_status')->label('Pickup Status')->columnSpan(6),
                        Checkbox::make('fumigation_status')->label('Fumigation')->columnSpan(6),

                    ])->columnSpan(12)->columns(12),
                    Card::make()->schema([
                        SpatieMediaLibraryFileUpload::make('media')->label('Attach Document')->enableDownload()->collection('stock_documents')
//                            ->acceptedFileTypes([
//                                'application/pdf',                     // PDF
//                                'application/msword',                  // .doc
//                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document', // .docx
//                                'image/jpeg',                          // .jpg, .jpeg
//                                'image/png',                           // .png
//                                'image/gif',                           // .gif
//                                'image/webp',                          // .webp (optional)
//                            ])
                                ->acceptedFileTypes([
                                    'application/pdf',
//                                    'image/jpeg',
//                                    'image/png',
                                ])
                            ->multiple()
                            ->placeholder('Upload')
                            ->columnSpan(12),
                        SpatieMediaLibraryFileUpload::make('img_media')->label('Attach Image')->enableDownload()->collection('stock_images')
                            ->multiple()
                            ->acceptedFileTypes(['image/png', 'image/jpeg'])
                            ->placeholder('Upload')
                            ->columnSpan(12),
                    ])->columnSpan(12)->columns(12),
                ])->columnSpan(3)->columns(12),
            ])->columns(12);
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
//        if ($cw_air > $wgt) {
            $set('cw_air', number_format($cw_air,2));
//        } else {
//            $set('cw_air', number_format($wgt,2));
//        }
        $set('cw_courier', $cw_courier);
//        dd(collect(StockEntryStatus::asSelectArray()));
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('stationName.station_code')->label('Station')
                    ->searchable(),

                TextColumn::make('stock_entry_no')->label('Stock ID'),
                ViewColumn::make('id')->label('')->view('tables.columns.stock-icons'),

                TextColumn::make('vesselName.vessel_name')->label('Vessel')
                    ->searchable(),

                TextColumn::make('clientName.name')->label('Client')
                    ->searchable(),

                TextColumn::make('vessel_po_no')->label('PO NO'),

                TextColumn::make('supplierName.name')->label('Supplier')
                    ->searchable(),

                TextColumn::make('no_of_pieces')->label('PKGS'),

                TextColumn::make('total_weight')->label('Weight (KGS)'),

                TextColumn::make('cbm')->getStateUsing(function (StockEntry $record){
                    return $record->stockDetails->sum('cbm');
                })->label('CBM')->searchable()->toggleable(),

                TextColumn::make('cargo_value')->suffix(function (StockEntry $record){
                    $code = $record->currencyName->code ?? ' ';
                    return ' '.$code;
                })->label('Value')->searchable()->default(0)->toggleable(),

                TextColumn::make('transit_no')->label('Transit No'),

                TextColumn::make('eu_reference')->label('Cust. Ref')->searchable(),

                TextColumn::make('arrival_date')->label('Arrival Date')->date('d-m-Y'),

                BadgeColumn::make('status')->label('Stock Status')
                    ->colors([
                        'success',
                        'danger' => fn ($state): bool => $state === StockEntryStatus::SHIPPED,
                        'warning' => fn ($state): bool => $state === [StockEntryStatus::TRANSIT, StockEntryStatus::InProcess, StockStatus::CustomClearance],
                        'primary' => fn ($state): bool => $state === StockEntryStatus::QuoteRequested,
                    ]),
            ])
            ->groupedBulkActions([
                BulkAction::make('Create Quote')->action(function (Collection $records)  {
                    $isCreate = 0;
                    $alertMsg = '';
                    $selectedRow = $records;
                    if ($records->count() > 0) {
                        $stationCount = $records->groupBy('origin_station_id')->count();
                        if ($stationCount == 1){
                            $stockCheck = $records->whereNotIn('stock_status', ['Stock'])->count();
                            if ($stockCheck == 0){
                                $isCreate = 1;
                            } else {
                                $alertMsg = 'Please select available stocks';
                            }
                        } else {
                            $alertMsg = 'Please select same station stocks';
                        }
                    } else {
                        $alertMsg = 'You did not select any stocks';
                    }

                    if ($isCreate == 1){
//                        $this->dispatch("openModal", "quote.create", ['selectedStock' => $selectedRow]);
                    } else {
//                        $this->alert(
//                            'warning',
//                            $alertMsg,
//                            [
//                                'showConfirmButton' => true,
//                                'timer' => 5000,
//                                'position' => 'center',
//                            ]
//                        );
                    }
                }),
                ])

            ;
    }

//    public static function getRelations(): array
//    {
//        return [
//            StockDetailsRelationManager::class,
//            StockChargesRelationManager::class,
//        ];
//    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStocks::route('/'),
            'create' => Pages\CreateStock::route('/create'),
            'edit' => Pages\EditStock::route('/{record}/edit'),
            'view' => Pages\ViewStock::route('/{record}'),
        ];
    }

//    protected static function getGlobalSearchEloquentQuery(): Builder
//    {
//        return parent::getGlobalSearchEloquentQuery()->with(['clientName', 'currencyName', 'stationName', 'supplierName', 'vesselName']);
//    }
//
//    public static function getGloballySearchableAttributes(): array
//    {
//        return ['clientName.name', 'currencyName.name', 'stationName.name', 'supplierName.name', 'vesselName.email'];
//    }
//
//    public static function getGlobalSearchResultDetails(Model $record): array
//    {
//        $details = [];
//
//        if ($record->clientName) {
//            $details['ClientName'] = $record->clientName->name;
//        }
//
//        if ($record->currencyName) {
//            $details['CurrencyName'] = $record->currencyName->name;
//        }
//
//        if ($record->stationName) {
//            $details['StationName'] = $record->stationName->name;
//        }
//
//        if ($record->supplierName) {
//            $details['SupplierName'] = $record->supplierName->name;
//        }
//
//        if ($record->vesselName) {
//            $details['VesselName'] = $record->vesselName->email;
//        }
//
//        return $details;
//    }

    protected function getActions(): array
    {
        return [
            Action::make('confirmDuplicatePo')
                ->label('Duplicate PO')
                ->modalHeading('PO Number already exists')
                ->modalDescription('Do you want to continue with the same PO number?')
                ->modalSubmitActionLabel('Continue')
                ->modalCancelActionLabel('Cancel')
                ->color('warning')
                ->action(function () {
                    // ✅ Continue → do nothing, stay on page
                })
                ->cancelAction(function () {
                    // ❌ Cancel → go back
                    redirect()->back();
                }),
        ];
    }
}
