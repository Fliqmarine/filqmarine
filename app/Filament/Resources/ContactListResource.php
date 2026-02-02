<?php

namespace App\Filament\Resources;

use App\Enums\PaymentTerm;
use App\Exports\ContactlistExport;
use App\Filament\Resources\ContactListResource\Pages;
use App\Models\AirportCode;
use App\Models\BankDetail;
use App\Models\ContactGroup;
use App\Models\ContactList;
use App\Models\Stock;
use App\Models\User;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\BooleanColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\Layout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\HtmlString;
use Maatwebsite\Excel\Facades\Excel;
use PragmaRX\Countries\Package\Countries;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;
use Ysfkaya\FilamentPhoneInput\PhoneInputNumberType;

class ContactListResource extends Resource
{
    protected static ?string $model = ContactList::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $slug = 'contact-lists';

    protected static ?string $navigationGroup = 'Master';

    protected static ?int $navigationSort = 1;

    public $initial;

//    protected static ?string $recordTitleAttribute = 'name';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->orderBy('group_id')->orderByRaw('ISNULL(country), country ASC');
//        if (auth()->user()->hasRole('Key Account Manager')) {
//            $query->whereJsonContains('opp_manager_id', (string)auth()->id());
//        }
        if(Auth::user()->hasRole('Agent')){
            $query->where('group_id', 2);

        }
        return $query;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    protected function shouldPersistTableFiltersInSession(): bool
    {
        return true;
    }

    public static function form(Form $form): Form

    {
        return $form
            ->schema([
                Group::make()->schema([
                    Select::make('group_id')->required()
//                        ->relationship('groupName', 'name', fn (Builder $query) => $query)
                        ->options(function (){

                            if(Auth::user()->hasRole('Agent')){
                                return ContactGroup::where('id', 2)->pluck('name','id')->toArray();
                            }
                            return ContactGroup::pluck('name','id')->toArray();
                        })
                        ->preload()->reactive()
                        ->searchable()
                        ->validationAttribute('Group Name')
                        ->default(function (){
                            if(Auth::user()->hasRole('Agent')){
                                return 2;

                            }
                        })
                        ->columnSpan(2),
                    TextInput::make('initial')
                        ->label(new HtmlString('Initial <sup class="font-medium text-danger-700">*</sup>'))->columnSpan(1)
                        ->validationAttribute('Initial')
                        ->reactive()
                        ->visible(function (callable $get){
                        if (in_array($get('group_id'), [1])){
                            return true;
                        }
                        return false;
                    })->unique(User::class, 'initial', fn ($record) => isset($record->user_id) ? User::find($record->user_id) : $record)

                        ->rules('required'),
                    TextInput::make('description')->label('Description')->columnSpan(2),
                ])->columns(12)->columnSpan(12),

                Group::make()->schema([

                    Group::make()->schema([
                        Card::make()->schema([
//                    Placeholder::make('Personal Info')->columnSpan(10),
                            TextInput::make('name')->label('Company')->columnSpan(10)
                                ->rules('required')
                                ->label(new HtmlString('Company <sup class="font-medium text-danger-700">*</sup>'))
                                ->validationAttribute('Company'),
                            TextInput::make('station_code')->label('Station Code')->required()
                                ->visible(function (callable $get){
                                    if (in_array($get('group_id'), [2,3,4,5,6,9,10])){
                                        return true;
                                    }
                                    return false;
                                })
                                ->unique(ContactList::class, 'station_code', fn ($record) => $record)->columnSpan(5),
                            TextInput::make('email')->label('Email')->columnSpan(5)->required(function (callable $get){
                                if (in_array($get('group_id'), [1,2,3,4,5,6,7,9,10])){
                                    return true;
                                }
                                return false;
                            })
                                ->required(function (callable $get){
                                    if($get('group_id') == 8){
                                        return false;
                                    }
                                    return true;
                                })
                                ->regex('/^.+@.+$/i')
                                ->validationAttribute('email')
                                ->label(new HtmlString('Email')),
//                                ->unique(ContactList::class, 'email', fn ($record) => $record),
                            PhoneInput::make('telephone_no')->label('Telephone')->columnSpan(5)->required(function (callable $get){
                                if (in_array($get('group_id'), [1,2,3,4,5,6,7,9,10])){
                                    return true;
                                }
                                return false;
                            })
                                ->displayNumberFormat(PhoneInputNumberType::INTERNATIONAL),
                            PhoneInput::make('fax_no')
                                ->displayNumberFormat(PhoneInputNumberType::INTERNATIONAL)->label('Fax No.')->columnSpan(5),
                            TextInput::make('eori_no')->label('EORI / UISE No.')
                                ->visible(function (callable $get){
                                    if (in_array($get('group_id'), [2,3,4,5,6,7,8,9,10])){
                                        return true;
                                    }
                                    return false;
                                })->columnSpan(5),

                            Select::make('country')->searchable()->required(function (callable $get){
                                if (in_array($get('group_id'), [1,2,3,4,5,6,7,9,10])){
                                    return true;
                                }
                                return false;
                            })
                                ->options(function () {
                                    return AirportCode::groupBy('country_name')->pluck('country_name', 'country_name')->toArray();
                                })->reactive()
                                ->afterStateUpdated(fn (callable $set) => $set('city', null))
                                ->columnSpan(5),
                            Select::make('city')->required(function (callable $get){
                                if (in_array($get('group_id'), [1,2,3,4,5,6,7,9,10])){
                                    return true;
                                }
                                return false;
                            })
                                ->options(function (callable $get)  {
                                    $countrySelected = $get('country');
                                    if ($countrySelected) {
                                        return AirportCode::whereCountryName($countrySelected)->groupBy('city_name')->pluck('city_name', 'city_name')->toArray();
                                    } else {
                                        return [];
                                    }

                                })->preload()->searchable()->columnSpan(5),
                            Select::make('airport_code')->label('Airport Code')->searchable()->required(function (callable $get){
                                if (in_array($get('group_id'), [1,2,3,4,5,6,7,9,10])){
                                    return true;
                                }
                                return false;
                            })
                                ->relationship('airPortCodeList', 'airport_code', function (Builder $query, callable $get) {
                                    if ($get('country')) {
                                        return $query->whereCountryName($get('country'));
                                    }else{
                                        return $query;
                                    }
                                })
                                ->getOptionLabelFromRecordUsing(fn(AirportCode $record) => $record->airport_code_name)
                                ->visible(function (callable $get){
                                    if (in_array($get('group_id'), [3,4,5,6,7,9,10])){
                                        return true;
                                    }
                                    return false;
                                })
                                ->preload()->columnSpan(5),
                            Textarea::make('address')->label('Address')->columnSpan(10)->rows(2)->required(function (callable $get){
                                if (in_array($get('group_id'), [1,2,3,4,5,6,7,9,10])){
                                    return true;
                                }
                                return false;
                            }),
                            TextInput::make('postal_code')->label('Postal Code')->columnSpan(5),
//                                ->required(function (callable $get){
//                                if (in_array($get('group_id'), [1,2,3,4,5,6,7,9,10])){
//                                    return true;
//                                }
//                                return false;
//                            }),
                            TextInput::make('vat_number')->label('Vat No.')->columnSpan(5),
                            Textarea::make('notify_party')->label('Notify Party')
                                ->visible(function (callable $get){
                                    if (in_array($get('group_id'), [2,3,4,5,6,7,8,9,10])){
                                        return true;
                                    }
                                    return false;
                                })->columnSpan(10)->rows(2),

                            SpatieMediaLibraryFileUpload::make('media')->label('Attach Documents')->enableDownload()->collection('contact_list_documents')
                                ->acceptedFileTypes(['application/pdf'])
                                ->multiple()
                                ->placeholder('Upload')
                                ->visible(function (callable $get){
                                    if (in_array($get('group_id'), [1,2,3,8])){
                                        return true;
                                    }
                                    return false;
                                })
                                ->columnSpan(10)
                        ])->columnSpan(10)->columns(10),
                        Card::make()->schema([
                            Placeholder::make('Person In Charge')->columnSpan(10),
                            TextInput::make('client_pic_name')->label('Name')->columnSpan(5)->required(function (callable $get){
                                if (in_array($get('group_id'), [1,2,3,4,5,6,7,9,10])){
                                    return true;
                                }
                                return false;
                            }),
                            TextInput::make('client_pic_email')->label('Email')->columnSpan(5)->required(function (callable $get){
                                if (in_array($get('group_id'), [1,2,3,4,5,6,7,9,10])){
                                    return true;
                                }
                                return false;
                            })
                                ->regex('/^.+@.+$/i'),
                            PhoneInput::make('client_pic_telephone')->label('Telephone')->columnSpan(5)->required(function (callable $get){
                                if (in_array($get('group_id'), [1,2,3,4,5,6,7,9,10])){
                                    return true;
                                }
                                return false;
                            })
                                ->displayNumberFormat(PhoneInputNumberType::INTERNATIONAL),
                            PhoneInput::make('client_pic_fax_no')->label('Fax No.')->columnSpan(5)
                                ->displayNumberFormat(PhoneInputNumberType::INTERNATIONAL),
                        ])->columnSpan(10)->columns(10),
                    ])->columnSpan(4)->columns(10),


                    Group::make()->schema([

                        Card::make()->schema([
                            Placeholder::make('Accounting Details')->columnSpan(10),
                            TextInput::make('account_pic_name')->label('Name')->columnSpan(5)->required(function (callable $get){
                                if (in_array($get('group_id'), [1,2,3,4,5,6,7,9,10])){
                                    return true;
                                }
                                return false;
                            }),
                            TextInput::make('account_pic_email')->label('Email')->columnSpan(5)->required(function (callable $get){
                                if (in_array($get('group_id'), [1,2,3,4,5,6,7,9,10])){
                                    return true;
                                }
                                return false;
                            })
                                ->regex('/^.+@.+$/i'),
                            PhoneInput::make('account_pic_telephone')->label('Telephone')->columnSpan(5)->required(function (callable $get){
                                if (in_array($get('group_id'), [1,2,3,4,5,6,7,9,10])){
                                    return true;
                                }
                                return false;
                            })
                                ->displayNumberFormat(PhoneInputNumberType::INTERNATIONAL),
                            PhoneInput::make('account_pic_fax')->label('Fax No.')->columnSpan(5)->displayNumberFormat(PhoneInputNumberType::INTERNATIONAL),
                            Select::make('account_pic_country')->searchable()->label('Country')
                                ->options(function () {
                                    return AirportCode::groupBy('country_name')->pluck('country_name', 'country_name')->toArray();
                                })->reactive()
//                            ->afterStateUpdated(fn (callable $set) => $set('account_pic_city', null))
                                ->columnSpan(5),
                            TextInput::make('credit_limit')->label('Credit Limit')->required(function (callable $get){
                                if (in_array($get('group_id'), [1])){
                                    return true;
                                }
                                return false;
                            })
                                ->visible(function (callable $get){
                                    if (in_array($get('group_id'), [1])){
                                        return true;
                                    }
                                    return false;
                                })->disabled(function (callable $get){
                                    if (in_array($get('group_id'), [2])){
                                        return true;
                                    }
                                    return false;
                                })->columnSpan(3),
                            Checkbox::make('use_billing_currency')
                                ->visible(function (callable $get){
                                    if (in_array($get('group_id'), [1])){
                                        return true;
                                    }
                                    return false;
                                })->columnSpan(2)->inline(),
//                        Select::make('account_pic_city')->label('City')
//                            ->options(function (callable $get) use ($country) {
//                                $countrySelected = $get('account_pic_country');
//                                if ($countrySelected) {
//                                    return $country->whereNameCommon($countrySelected)->first()->hydrate('cities')
//                                        ->cities->pluck('name','name')->toArray();
//                                } else {
//                                    return [];
//                                }
//
//                            })->preload()->searchable()->columnSpan(5),
                            Select::make('payment_terms')->options(PaymentTerm::asArray())->columnSpan(5)->required(),
                            Select::make('currency_id')->searchable()->label('Currency')->required()->reactive()->preload()
                                ->relationship('currencyName', 'name', fn (Builder $query) => $query)
                                ->columnSpan(5),
                            Textarea::make('billing_address')->label('Billing Address')->columnSpan(5)->rows(3)->required(function (callable $get){
                                if (in_array($get('group_id'), [1])){
                                    return true;
                                }
                                return false;
                            }),
                            Textarea::make('account_pic_instruction')->label('Special Instructions')->columnSpan(5)->rows(3),
                        ])->visible(function (callable $get){
                            if (in_array($get('group_id'), [1,2,3,4,5,6,9,10])){
                                return true;
                            }
                            return false;
                        })->columnSpan(10)->columns(10)->reactive(),

                        Card::make()->schema([
                            Placeholder::make('Multiple Email')->label('Multiple Email')->columnSpan(10),
                            TagsInput::make('contact_email')->label('Contact Email')
                                ->placeholder('Enter email')

                                ->columnSpan(10),
                        ])->columnSpan(10)->columns(10),
                    ])->columnSpan(4)->columns(10)->reactive(),

                    Group::make()->schema([
                        Card::make()->schema([
                            Placeholder::make('Key Account Manager')->columnSpan(10),
                            Select::make('opp_manager_id')->required()->multiple()
                                ->options(User::role('Key Account Manager')->pluck('name', 'id'))
                                ->preload()->label('Opp Manager')
                                ->searchable()
                                ->columnSpan(5),

                            Placeholder::make('Bank Detail')->columnSpan(10),
                            Select::make('bank_detail_id')->required()
                                ->options(BankDetail::pluck('account_holder_name', 'id'))
                                ->preload()->label('Bank Detail')
                                ->searchable()
                                ->columnSpan(5),
                        ])->visible(function (callable $get){
                            if ($get('group_id') == 1){
                                return true;
                            }
                            return false;
                        }),

                        Card::make()->schema([
                            Placeholder::make('Client Hubs')->columnSpan(10),
                            Select::make('hub_id')->required()->multiple()
                                ->label('Hub')
                                ->options(ContactList::where('group_id', 2)->pluck('name', 'id'))
                                ->preload()
                                ->searchable()
                                ->columnSpan(5),
                        ])->visible(function (callable $get){
                            if ($get('group_id') == 1){
                                return true;
                            }
                            return false;
                        })
                        ])->columns(10)->columnSpan(4)


                ])->columns(12)->columnSpan(12)
            ])->columns(12);
    }



    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('groupName.name')->color('primary')->badge()
                    ->searchable()->label('Category')
                    ->sortable(),

                TextColumn::make('unique_id')->label('Contact Code'),

                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('description')->label('Description')->searchable(),
                TextColumn::make('station_code')->searchable(),

                TextColumn::make('email')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('telephone_no'),

                TextColumn::make('country'),

                TextColumn::make('key_account_manager')->getStateUsing(function (ContactList $record){
                    $keyManagerIds = (array)optional($record)->opp_manager_id;
                    $managerName = [];
                    if(count($keyManagerIds) > 0){
                        foreach($keyManagerIds as $keyManagerId){
                            $user = User::find($keyManagerId);
                            if($user && $user->name) {
                                $managerName[] = $user->name;
                            }
                        }
                        return implode(',',$managerName);
                    }
                    return '';
                })
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        $user = User::role('Key Account Manager')->where('name','like',"%".$search."%")->first();
                        if($user && $user->id) {
                            return $query->orWhereJsonContains('opp_manager_id', (string)$user->id);
                        }
                        return $query;
                    })
                    ->sortable(),
//                IconColumn::make('active')->boolean(),
                ToggleColumn::make('active'),
            ])
            ->defaultSort('id','desc')
            ->actions([
                Action::make('copy_consignee')->label('Copy Contact')
                    ->action(function (ContactList $record, $livewire) {
                        $contact_mail = (array)$record->contact_email;
                        array_push($contact_mail, optional($record)->email, optional($record)->client_pic_email, optional($record)->account_pic_email);
                        $email = implode(',', array_unique($contact_mail));

                        $html = '<h5 class="text-2xl font-bold tracking-tight text-black-900 dark:text-white"><b>CONTACT:</b><br>';
                        $html .= '<span class="text-2xl font-bold tracking-tight text-black-900 dark:text-white">'. $record->name .'<br>'.
                            optional($record)->address.'<br><br><b>Email Address: </b>'. $email .'<br><b>Phone: </b>'. $record->telephone_no .'</span></h5>';

                        $livewire->dispatch('copyClipBoardSelected',['newName' => $html]);
                    })
                    ->icon('heroicon-o-document-duplicate')->iconButton()->tooltip('Copy')->size('lg')->color('warning'),
                EditAction::make()->modalWidth('full')->after(function (ContactList $record, $data) {
                    if($data['group_id'] == 1) {
                        $name = $record->name;
                        $firstFour = substr($name, 0, 4);
                        $jumbled = strtolower(str_shuffle($firstFour));
                        $characters = collect(str_split('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*'));
                        $code = $characters->random(4)->implode('');
                        $password = $jumbled . $code;

                        $user = User::find($record->user_id);
                        $user->initial = $data['initial'];
                        $user->email = $data['email'];
                        $user->password = Hash::make($password);
                        $user->save();
                    }
                })->beforeFormFilled(function (ContactList $record) {
                    $record->intial = $record->user->initial ?? '';
                }),
//                ViewAction::make()->modalWidth('full'),
                Action::make('view')->button()->action(function(ContactList $record, $livewire){
                    $livewire->dispatch('openModal', component: 'contact-list.contact-view', arguments: ['contactListId' => $record->id]);
                }),
                Action::make('password')->icon('heroicon-o-key')->requiresConfirmation()->iconButton()->tooltip('Password Reset')->size('lg')->color('warning')->action(function (ContactList $record) {
                    $name = $record->name;
                    $firstFour = substr($name, 0, 4);
                    $jumbled = strtolower(str_shuffle($firstFour));
                    $characters = collect(str_split('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*'));
                    $code = $characters->random(4)->implode('');
                    $password = $jumbled . $code;

                    try {
                        // update password
                        $user = User::whereEmail($record->email)->first();
                        if($user){
                            $user->password = Hash::make($password);
                            $user->save();
                        }
                        Notification::make()
                            ->title('Password changed successfully')
                            ->success()
                            ->send();

                        // send email
                        $data = [
                            'send_to' => [$record->email],
                            'subject' => 'Password Change',
                            'password' => $password,
                            'name' => $record->name,
                        ];
                        \Mail::send('pages.email.password-reset', $data, function ($message) use ($data) {
                            $message->to($data["send_to"], config('app.name'))
                                ->subject($data["subject"]);
                        });
                    } catch (\Exception $exception) {
                        Notification::make()
                            ->title($exception->getMessage())
                            ->warning()
                            ->send();
                    }
                }),
//                Action::make('export')->label('Export Stocks')->button()->url(function (ContactList $record){
//
//                    return route('stocklist-pdf', $record->id);
//                })->openUrlInNewTab()->visible(function (ContactList $record) {
//                    if($record->group_id == 1) {
//                        return true;
//                    }
//                    return false;
//                }),
                Action::make('tariff')->button()->action('emitTariffModal'),
                DeleteAction::make()->action(function(ContactList $record){

                    $stockCheck = Stock::whereVesselId($record->id)->first();
                    if($stockCheck){

                        Notification::make()
                            ->title('Client has stock')
                            ->warning()
                            ->send();
                    }else{
                        $record->delete();
                        Notification::make()
                            ->title('Client deleted')
                            ->success()
                            ->send();
                    }
                })
            ])
            ->filters([
//                SelectFilter::make('group_id')
//                    ->label('Category')
//                    ->searchable()
//                    ->relationship('groupName','name'),
//                SelectFilter::make('name')
//                    ->label('Name')
//                    ->options(ContactList::pluck('name','id'))
//                    ->searchable(),
                Filter::make('client')->label('')
                    ->form([
                    Select::make('group_id')->label('Category')
                        ->searchable()
                        ->multiple()
                        ->options(function () {
                            return ContactGroup::pluck('name','id')->toArray();
                        })->reactive()
                        ->placeholder('All')->columnSpan(1)->preload(),
                    Select::make('name')->label('Name')->options(function (callable $get) {
                        if($get('group_id')){
                            return ContactList::whereIn('group_id',$get('group_id'))->orderBy('name')->get()->pluck('name','id')->toArray();
                        }
                        return ContactList::orderBy('name')->pluck('name','id')->toArray();
                    })->reactive()->searchable()->placeholder('Select'),
                    Select::make('country')->label('Country')
                        ->searchable()->placeholder('Select')
                        ->options(ContactList::orderBy('country')->groupBy('country')->where('country','!=',null)->pluck('country','country')),
                    Select::make('key_account_manager')->label('Key Account Manager')
                        ->searchable()
                        ->reactive()->placeholder('Select')
                        ->options(function (callable $get) {
                            if(in_array('1',$get('group_id')) && $get('name')){
                                $contactlist = ContactList::find($get('name'));
                                return User::whereIn('id',(array)$contactlist->opp_manager_id)->orderBy('name')->pluck('name','id')->toArray();
                            }
                            return User::role('Key Account Manager')->orderBy('name')->pluck('name','id')->toArray();
                        })

                ])->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when(
                            $data['group_id'],
                            fn (Builder $query): Builder => $query->whereIn('group_id',  $data['group_id']),
                        )
                        ->when(
                            $data['name'],
                            fn (Builder $query): Builder => $query->where('id',  $data['name']),
                        )
                        ->when(
                            $data['country'],
                            fn(Builder $query): Builder => $query->where('country',$data['country']),
                        )
                        ->when(
                            $data['key_account_manager'],
                            fn(Builder $query): Builder => $query->whereJsonContains('opp_manager_id',$data['key_account_manager']),
                        )
                        ;
                })->columnSpan(4)->columns(4)
            ],\Filament\Tables\Enums\FiltersLayout::AboveContent)
            ->groupedBulkActions([
                BulkAction::make('export')->action(function (Collection $records){
                    $contactIds = $records->pluck('id')->toArray();
                    return Excel::download(new ContactlistExport($contactIds), 'contactlist-export.xlsx',);
                })->visible(function (){
                    if (auth()->user()->hasRole('super_admin')) {
                        return true;
                    }
                    return false;
                })
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContactLists::route('/'),
//            'create' => Pages\CreateContactList::route('/create'),
//            'edit' => Pages\EditContactList::route('/{record}/edit'),
        ];
    }

//    protected static function getGlobalSearchEloquentQuery(): Builder
//    {
//        return parent::getGlobalSearchEloquentQuery()->with(['currencyName', 'groupName', 'oppManager']);
//    }
//
//    public static function getGloballySearchableAttributes(): array
//    {
//        return ['name', 'email', 'currencyName.name', 'groupName.name', 'oppManager.name'];
//    }
//
//    public static function getGlobalSearchResultDetails(Model $record): array
//    {
//        $details = [];
//
//        if ($record->currencyName) {
//            $details['CurrencyName'] = $record->currencyName->name;
//        }
//
//        if ($record->groupName) {
//            $details['GroupName'] = $record->groupName->name;
//        }
//
//        if ($record->oppManager) {
//            $details['OppManager'] = $record->oppManager->name;
//        }
//
//        return $details;
//    }


}


