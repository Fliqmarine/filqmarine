<?php

namespace App\Filament\Resources;

use AlperenErsoy\FilamentExport\Actions\FilamentExportBulkAction;
use App\Enums\StockStatus;
use App\Filament\Resources\VesselResource\Pages;
use App\Helpers\Helper;
use App\Models\AirportCode;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\Stock;
use App\Models\User;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\Layout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use PragmaRX\Countries\Package\Countries;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;
use Ysfkaya\FilamentPhoneInput\PhoneInputNumberType;

class VesselResource extends Resource
{
    protected static ?string $model = ContactVessel::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $slug = 'vessels';

    protected static ?string $navigationGroup = 'Master';

    protected static ?string $navigationLabel = 'Vessels';

    protected static ?int $navigationSort = 2;

    public static function canDeleteAny(): bool
    {
        return false;
    }

//    protected static ?string $recordTitleAttribute = 'email';


    public static function getEloquentQuery(): Builder
    {
        $query = ContactVessel::query();
        if(auth()->user()->hasRole('Client')) {
            $contactListId = ContactList::whereUserId(auth()->id())->first();
            $query->whereContactListId($contactListId->id);
        }

        if(auth()->user()->hasRole('Client User')) {
            $query->whereIn('id', auth()->user()->client_vessel_id);
        }
        return $query->orderBy('vessel_name');
    }



    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('contact_list_id')
                    ->relationship('clientName', 'name', fn (Builder $query) => $query->where('group_id', 1))
                    ->searchable()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if($state) {
                            $address = ContactList::find($state)->billing_address;
                            $set('billing_address', $address);
                            $set('same_as_address', true);
                        }else{
                            $set('billing_address', '');
                            $set('same_as_address', false);
                        }
                    })->reactive()
                    ->validationAttribute('Client Name')
                    ->preload()
                    ->rules(['required'])
                    ->required()
                ->columns(1),

            Card::make()->schema([


                TextInput::make('vessel_name')
                    ->rules('required')
                    ->label(new HtmlString('Vessel Name <sup class="font-medium text-danger-700">*</sup>'))
                    ->validationAttribute('Vessel Name')
                    ->reactive()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Callable $set, $state, $context) {

                        $set('slug', Str::slug($state));
                    }),

                Hidden::make('slug'),

                TextInput::make('imo_no')
                    ->label(new HtmlString('Imo No <sup class="font-medium text-danger-700">*</sup>'))
                    ->rules('required')
                    ->validationAttribute('IMO No'),

                TextInput::make('ship_id')
                    ->rules('required')
                    ->label(new HtmlString('Ship Id <sup class="font-medium text-danger-700">*</sup>'))
                    ->validationAttribute('Ship Id'),

                Select::make('vessel_flag')->searchable()
                    ->options(function () {
                        return AirportCode::groupBy('country_name')->pluck('country_name', 'country_name')->toArray();
                    }),

                TextInput::make('built_year')
                    ->rules('required')
                    ->label(new HtmlString('Built Year <sup class="font-medium text-danger-700">*</sup>'))
                    ->validationAttribute('Built Year'),

                TextInput::make('budget')
                    ->rules('required')
                    ->label(new HtmlString('Budget <sup class="font-medium text-danger-700">*</sup>'))
                    ->validationAttribute('Budget'),

                Select::make('currency_id')->searchable()->label('Currency')->reactive()->preload()
                    ->rules('required')
                    ->label('Currency')
                    ->validationAttribute('Currency')
                    ->relationship('currency', 'name', fn (Builder $query) => $query),

                TextInput::make('email')
                    ->regex('/^.+@.+$/i'),


                PhoneInput::make('telephone')
                    ->displayNumberFormat(PhoneInputNumberType::INTERNATIONAL),

                Select::make('vessel_type')
                    ->rules('required')
                    ->validationAttribute('Vessel Type')
                    ->searchable()
                    ->options([
                        '1' => 'M/V',
                        '2' => 'M/T',
                    ]),

                Select::make('key_account_manager_id')->label('Key Account Manager')->options(function (callable $get){
                    if($get('contact_list_id')){
                        $clientMangers = ContactList::find($get('contact_list_id'));
                        if($clientMangers && $clientMangers->opp_manager_id){
                            return User::whereIn('id',$clientMangers->opp_manager_id)->pluck('name', 'id')->toArray();
                        }
                    }

                    return User::role('Key Account Manager')->pluck('name', 'id')->toArray();
                })->reactive()->searchable()->required()

            ])->columns(6),

            Card::make()->schema([
            Group::make()->schema([

                Group::make()->schema([

            Card::make()->schema([
                Placeholder::make('Vessel Documents')->label('Vessel Documents'),
                SpatieMediaLibraryFileUpload::make('load_line_certificate detail')
                    ->collection('load_line_certificate')
                    ->multiple()
                    ->placeholder('Upload')
                    ->columnSpan(1)
                    ->label('Load Line Certificate'),

                SpatieMediaLibraryFileUpload::make('vessel_registry')
                    ->collection('vessel_registry')
                    ->multiple()
                    ->placeholder('Upload')
                    ->label('Vessel Registry'),

                ])->columns(1),
                ]),

                Group::make()->schema([
                    Card::make()->schema([
                        Placeholder::make('Vessel person incharge')->label('Vessel Person Incharge'),

                    TextInput::make('client_pic_name')
                        ->rules('required')
                        ->label(new HtmlString('Client Pic Name <sup class="font-medium text-danger-700">*</sup>'))
                        ->validationAttribute('Client Pic Name'),

                    TextInput::make('client_pic_email')
                        ->rules('required')
                        ->label(new HtmlString('Client Pic Email <sup class="font-medium text-danger-700">*</sup>'))
                        ->validationAttribute('Client Pic Email')
//                        ->regex('/^[a-zA-Z0-9+_.-]+@[a-zA-Z0-9.-]+$/')
                        ->regex('/^.+@.+$/i'),

                        PhoneInput::make('client_pic_telephone')
                            ->rules('required')
                            ->label(new HtmlString('Client Pic Telephone <sup class="font-medium text-danger-700">*</sup>'))
                            ->validationAttribute('Client Pic Telephone')
                        ->displayNumberFormat(PhoneInputNumberType::INTERNATIONAL),

                ])->columns(1),
                ]),

                Group::make()->schema([
                    Card::make()->schema([
                        Placeholder::make('Vessel manager info')->label('Finance Manager Info'),

                    TextInput::make('supt_name')
                        ->rules('required')
                        ->label(new HtmlString('Name <sup class="font-medium text-danger-700">*</sup>'))
                        ->validationAttribute('Name'),

                    TextInput::make('supt_email')
                        ->regex('/^.+@.+$/i')
                        ->rules('required')
                        ->label(new HtmlString('Email <sup class="font-medium text-danger-700">*</sup>'))
                        ->validationAttribute('Email'),

                    PhoneInput::make('supt_telephone')
                        ->rules('required')
                        ->label(new HtmlString('Telephone <sup class="font-medium text-danger-700">*</sup>'))
                        ->validationAttribute('Telephone')
                        ->displayNumberFormat(PhoneInputNumberType::INTERNATIONAL),

                ])->columns(1),
                ]),

                Group::make()->schema([
                    Card::make()->schema([
                        Placeholder::make('invoice info')->label('Invoice Info'),
                   Checkbox::make('same_as_address')->afterStateUpdated(function ($state, callable $get, callable $set) {
                       if ($state) {
                           $address = ContactList::find($get('contact_list_id'))->billing_address ?? null;
                           $set('billing_address', $address);
                       } else {
                           $set('billing_address', null);
                       }
                   })->reactive(),
                   Textarea::make('billing_address')
                       ->rules('required')
                       ->label(new HtmlString('Billing address <sup class="font-medium text-danger-700">*</sup>'))
                       ->validationAttribute('Billing address')->reactive(),


                ])->columns(1),
                    ]),
])->columns(4),
            ])
        ])->columns(6);

    }


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('vessel_name')->searchable(),

                TextColumn::make('clientName.name')
                    ->searchable()
                    ->sortable()->visible(auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin')),

                TextColumn::make('vessel_code')
                    ->searchable(),
                TextColumn::make('imo_no')
                    ->searchable(),


                TextColumn::make('client_pic_name')
                    ->label('PIC Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('client_pic_email')
                    ->label('PIC Email')
                    ->searchable()
                    ->sortable(),

            ])
            ->filters([

                Filter::make('is_active')->label('Active Vessels')->query(function (Builder $query, array $data): Builder {

                    if(auth()->user()->hasRole('Client')) {
                        $contactListId = ContactList::whereUserId(auth()->id())->first();
                        $query->whereContactListId($contactListId->id);
                        $activeVesselsId = Stock::whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished])->whereNotIn('stock_id',['79','80','81','88','99','106','110','111',
                            '112','159','192','220','336','337','347','375',
                            '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])->groupBy('vessel_id')->get()->pluck('vessel_id')->toArray();
                    }else {
                        $activeVesselsId = Stock::whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished])->whereNotIn('stock_id',['79','80','81','88','99','106','110','111',
                            '112','159','192','220','336','337','347','375',
                            '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])->groupBy('vessel_id')->get()->pluck('vessel_id')->toArray();
                    }
                    return $query->whereIn('id', $activeVesselsId);
                }),
                SelectFilter::make('client_id')
                    ->label('Client')
                    ->searchable()->visible(function (ContactVessel $record){
                        if(Auth::user()->hasRole('Client')){
                            return false;
                        }
                        return true;
                    })
                    ->relationship('clientName','name', fn (Builder $query) => $query->where('group_id', 1)),
                SelectFilter::make('vessel_name')->searchable()->visible(function (ContactVessel $record){
                    if(Auth::user()->hasRole('Client') || Auth::user()->hasRole('Client User')){
                        return true;
                    }
                    return false;
                })->options(ContactVessel::whereContactListId(Helper::contactListId(auth()->id()))->orderBy('vessel_name')->pluck('vessel_name','vessel_name')),
                SelectFilter::make('pic')->form([
                    Select::make('client_pic_name')->label('PIC')->options(ContactVessel::whereContactListId(Helper::contactListId(auth()->id()))->groupBy('client_pic_name')->orderBy('client_pic_name')->pluck('client_pic_name','client_pic_name'))->searchable(),
                ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['client_pic_name'],
                                fn (Builder $query, $pic): Builder => $query->where('client_pic_name',  $pic),
                            );
                    })->visible(function (ContactVessel $record){
                        if(Auth::user()->hasRole('Client') || Auth::user()->hasRole('Client User')){
                            return true;
                        }
                        return false;
                    })
//                    ->getSearchResultsUsing(function (string $search) {
//
//                    $contactListId = ContactList::whereUserId(auth()->id())->first();
//                    $vessels = ContactVessel::whereContactListId($contactListId)->pluck('vessel_detail','id')->toArray();
//
//                    if($search){
//                        $vessels = ContactVessel::whereContactListId($contactListId)->where('vessel_name', 'like', "%{$search}%")->get()->pluck('vessel_detail','id')->toArray();
//                    }
//                    return $vessels;
//                })
            ],layout:\Filament\Tables\Enums\FiltersLayout::AboveContent)
            ->actions([
                EditAction::make('edit')->modalWidth('full')->visible(Auth::user()->hasRole('super_admin') || Auth::user()->hasRole('Key Account Manager') || Auth::user()->hasRole('Finance')),
                DeleteAction::make()->action(function (ContactVessel $record){
                    $stockCheck = Stock::whereVesselId($record->id)->get();
                    if(count($stockCheck) > 0){
                        Notification::make()
                            ->title('Vessel has stock')
                            ->warning()
                            ->send();
                    }else{
                        $record->delete();
                        Notification::make()
                            ->title('Vessel deleted')
                            ->success()
                            ->send();
                    }
                })
            ])
            ->groupedBulkActions([
                FilamentExportBulkAction::make('export')->disablePreview()->disableAdditionalColumns(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVessels::route('/'),
//            'create' => Pages\CreateVessel::route('/create'),
//            'edit' => Pages\EditVessel::route('/{record}/edit'),
        ];
    }

//    protected static function getGlobalSearchEloquentQuery(): Builder
//    {
//        return parent::getGlobalSearchEloquentQuery()->with(['clientName', 'currency']);
//    }
//
//    public static function getGloballySearchableAttributes(): array
//    {
//        return ['slug', 'email', 'clientName.name', 'currency.name'];
//    }

//    public static function getGlobalSearchResultDetails(Model $record): array
//    {
//        $details = [];
//
//        if ($record->clientName) {
//            $details['ClientName'] = $record->clientName->name;
//        }
//
//        if ($record->currency) {
//            $details['Currency'] = $record->currency->name;
//        }
//
//        return $details;
//    }
}
