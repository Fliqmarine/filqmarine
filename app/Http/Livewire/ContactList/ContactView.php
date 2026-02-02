<?php

namespace App\Http\Livewire\ContactList;

use App\Enums\PaymentTerm;
use App\Models\AirportCode;
use App\Models\ContactList;
use App\Models\User;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;
use PragmaRX\Countries\Package\Countries;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;
use Ysfkaya\FilamentPhoneInput\PhoneInputNumberType;


class ContactView extends ModalComponent implements HasForms
{
    use InteractsWithForms;

    public $contactList;
    public $group_id, $name, $station_code, $email, $telephone_no, $fax_no, $eori_no, $country, $city, $airport_code, $address, $postal_code, $vat_number, $notify_party, $client_pic_name, $client_pic_email, $client_pic_telephone, $client_pic_fax_no, $account_pic_name, $account_pic_email, $account_pic_telephone, $account_pic_fax, $account_pic_country, $credit_limit, $payment_terms, $currency_id, $billing_address, $account_pic_instruction, $contact_email, $opp_manager_id;

    public function mount($contactListId)
    {
        $this->contactList = ContactList::find($contactListId);

        $this->group_id = $this->contactList->group_id ?? '';

        $this->name = optional($this->contactList)->name;
        $this->station_code = optional($this->contactList)->station_code;
        $this->email = optional($this->contactList)->email;
        $this->telephone_no = optional($this->contactList)->telephone_no;
        $this->fax_no = optional($this->contactList)->fax_no;
        $this->eori_no = optional($this->contactList)->eori_no;
        $this->country = optional($this->contactList)->country;
        $this->city = optional($this->contactList)->city;
        $this->airport_code = optional($this->contactList)->airport_code;
        $this->address = optional($this->contactList)->address;
        $this->postal_code = optional($this->contactList)->postal_code;
        $this->vat_number = optional($this->contactList)->vat_number;
        $this->notify_party = optional($this->contactList)->notify_party;
        $this->client_pic_name = optional($this->contactList)->client_pic_name;
        $this->client_pic_email = optional($this->contactList)->client_pic_email;
        $this->client_pic_telephone = optional($this->contactList)->client_pic_telephone;
        $this->client_pic_fax_no = optional($this->contactList)->client_pic_fax_no;
        $this->account_pic_name = optional($this->contactList)->account_pic_name;
        $this->account_pic_email = optional($this->contactList)->account_pic_email;
        $this->account_pic_telephone = optional($this->contactList)->account_pic_telephone;
        $this->account_pic_fax = optional($this->contactList)->account_pic_fax;
        $this->account_pic_country = optional($this->contactList)->account_pic_country;
        $this->credit_limit = optional($this->contactList)->credit_limit;
        $this->payment_terms = optional($this->contactList)->payment_terms;
        $this->currency_id = optional($this->contactList)->currencyName->name ?? '';
        $this->billing_address = optional($this->contactList)->billing_address;
        $this->account_pic_instruction = optional($this->contactList)->account_pic_instruction;
        $this->contact_email = optional($this->contactList)->contact_email;
        $this->opp_manager_id = optional($this->contactList)->opp_manager_id;


    }

    protected function getFormModel(): string
    {
        return ContactList::class;
    }

    protected function getFormSchema(): array
    {
        return [
        Group::make()->schema([
            Select::make('group_id')->required()->disabled()
                ->relationship('groupName', 'name', fn (Builder $query) => $query)
                ->preload()->reactive()
                ->searchable()
                ->columnSpan(2),
            TextInput::make('initial')->label('Initial')->columnSpan(1)->required()->disabled()
//                        ->before(function (ContactList $record,callable $set){
//                            $intial = $record->user->initial ?? '';
//                            $set('initial',$intial);
//                        })
                ->visible(function (callable $get){
                    if (in_array($get('group_id'), [1])){
                        return true;
                    }
                    return false;
                })->unique(User::class, 'initial', fn ($record) => isset($record->user_id) ? User::find($record->user_id) : $record),
        ])->columns(12)->columnSpan(12),

        Group::make()->schema([

            Group::make()->schema([
                Card::make()->schema([
//                    Placeholder::make('Personal Info')->columnSpan(10),
                    TextInput::make('name')->label('Company')->columnSpan(10)->required()->disabled(),
                    TextInput::make('station_code')->label('Station Code')->required()->disabled()
                        ->visible(function (callable $get){
                            if (in_array($get('group_id'), [2,3,4,5,6])){
                                return true;
                            }
                            return false;
                        })
                        ->unique(ContactList::class, 'station_code', fn ($record) => $record)->columnSpan(5),
                    TextInput::make('email')->label('Email')->email()->disabled()->columnSpan(5)->required(function (callable $get){
                        if (in_array($get('group_id'), [1,2,3,4,5,6,7])){
                            return true;
                        }
                        return false;
                    })->unique(ContactList::class, 'email', fn ($record) => $record),
                    PhoneInput::make('telephone_no')->label('Telephone')->disabled()->columnSpan(5)->required(function (callable $get){
                        if (in_array($get('group_id'), [1,2,3,4,5,6,7])){
                            return true;
                        }
                        return false;
                    })
                        ->displayNumberFormat(PhoneInputNumberType::INTERNATIONAL),
                    PhoneInput::make('fax_no')->label('Fax No.')->columnSpan(5)->disabled()
                        ->displayNumberFormat(PhoneInputNumberType::INTERNATIONAL),
                    TextInput::make('eori_no')->label('EORI / UISE No.')->disabled()
                        ->visible(function (callable $get){
                            if (in_array($get('group_id'), [2,3,4,5,6,7,8])){
                                return true;
                            }
                            return false;
                        })->columnSpan(5),
                    Select::make('country')->searchable()->disabled()->required(function (callable $get){
                        if (in_array($get('group_id'), [1,2,3,4,5,6,7])){
                            return true;
                        }
                        return false;
                    })
                        ->options(function () {
                            return AirportCode::groupBy('country_name')->pluck('country_name', 'country_name')->toArray();
                        })->reactive()
                        ->afterStateUpdated(fn (callable $set) => $set('city', null))
                        ->columnSpan(5),
                    Select::make('city')->disabled()->required(function (callable $get){
                        if (in_array($get('group_id'), [1,2,3,4,5,6,7])){
                            return true;
                        }
                        return false;
                    })
                        ->options(function (callable $get) {
                            $countrySelected = $get('country');
                            if ($countrySelected) {
                                return AirportCode::whereCountryName($countrySelected)->groupBy('city_name')->pluck('city_name', 'city_name')->toArray();
                            } else {
                                return [];
                            }

                        })->preload()->searchable()->columnSpan(5),
                    Select::make('airport_code')->label('Airport Code')->searchable()->disabled()->required(function (callable $get){
                        if (in_array($get('group_id'), [1,2,3,4,5,6,7])){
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
                            if (in_array($get('group_id'), [2,3,4,5,6,7])){
                                return true;
                            }
                            return false;
                        })
                        ->preload()->columnSpan(5),
                    Textarea::make('address')->label('Address')->columnSpan(10)->disabled()->rows(2)->required(function (callable $get){
                        if (in_array($get('group_id'), [1,2,3,4,5,6,7])){
                            return true;
                        }
                        return false;
                    }),
                    TextInput::make('postal_code')->label('Postal Code')->disabled()->columnSpan(5)->required(function (callable $get){
                        if (in_array($get('group_id'), [1,2,3,4,5,6,7])){
                            return true;
                        }
                        return false;
                    }),
                    TextInput::make('vat_number')->label('Vat No.')->columnSpan(5)->disabled(),
                    Textarea::make('notify_party')->label('Notify Party')->disabled()
                        ->visible(function (callable $get){
                            if (in_array($get('group_id'), [2,3,4,5,6,7,8])){
                                return true;
                            }
                            return false;
                        })->columnSpan(10)->rows(2),
                ])->columnSpan(10)->columns(10),


                Card::make()->schema([
                    Placeholder::make('Person In Charge')->columnSpan(10),
                    TextInput::make('client_pic_name')->label('Name')->columnSpan(5)->disabled()->required(function (callable $get){
                        if (in_array($get('group_id'), [1,2,3,4,5,6,7])){
                            return true;
                        }
                        return false;
                    }),
                    TextInput::make('client_pic_email')->label('Email')->email()->disabled()->columnSpan(5)->required(function (callable $get){
                        if (in_array($get('group_id'), [1,2,3,4,5,6,7])){
                            return true;
                        }
                        return false;
                    }),
                    PhoneInput::make('client_pic_telephone')->label('Telephone')->disabled()->columnSpan(5)->required(function (callable $get){
                        if (in_array($get('group_id'), [1,2,3,4,5,6,7])){
                            return true;
                        }
                        return false;
                    })
                        ->displayNumberFormat(PhoneInputNumberType::INTERNATIONAL),
                    PhoneInput::make('client_pic_fax_no')->label('Fax No.')->disabled()->columnSpan(5)
                        ->displayNumberFormat(PhoneInputNumberType::INTERNATIONAL),
                ])->columnSpan(10)->columns(10),
            ])->columnSpan(4)->columns(10),


//            Group::make()->schema([
//
//                Card::make()->schema([
//                    Placeholder::make('Accounting Details')->columnSpan(10),
//                    TextInput::make('account_pic_name')->label('Name')->disabled()->columnSpan(5)->required(function (callable $get){
//                        if (in_array($get('group_id'), [1,2,3,4,5,6,7])){
//                            return true;
//                        }
//                        return false;
//                    }),
//                    TextInput::make('account_pic_email')->label('Email')->email()->disabled()->columnSpan(5)->required(function (callable $get){
//                        if (in_array($get('group_id'), [1,2,3,4,5,6,7])){
//                            return true;
//                        }
//                        return false;
//                    }),
//                    PhoneInput::make('account_pic_telephone')->label('Telephone')->disabled()->columnSpan(5)->required(function (callable $get){
//                        if (in_array($get('group_id'), [1,2,3,4,5,6,7])){
//                            return true;
//                        }
//                        return false;
//                    })
//                        ->displayNumberFormat(PhoneInputNumberType::INTERNATIONAL),
//                    PhoneInput::make('account_pic_fax')->label('Fax No.')->disabled()->columnSpan(5)
//                        ->displayNumberFormat(PhoneInputNumberType::INTERNATIONAL),
//                    Select::make('account_pic_country')->searchable()->label('Country')->disabled()->required(function (callable $get){
//                        if (in_array($get('group_id'), [1,2,3,4,5,6,7])){
//                            return true;
//                        }
//                        return false;
//                    })
//                        ->options(function () use ($country) {
//                            return $country->all()->pluck('name.common', 'name.common')->toArray();
//                        })->reactive()
////                            ->afterStateUpdated(fn (callable $set) => $set('account_pic_city', null))
//                        ->columnSpan(5),
//                    TextInput::make('credit_limit')->label('Credit Limit')->disabled()->required(function (callable $get){
//                        if (in_array($get('group_id'), [1])){
//                            return true;
//                        }
//                        return false;
//                    })
//                        ->visible(function (callable $get){
//                            if (in_array($get('group_id'), [1])){
//                                return true;
//                            }
//                            return false;
//                        })->disabled(function (callable $get){
//                            if (in_array($get('group_id'), [2])){
//                                return true;
//                            }
//                            return false;
//                        })->columnSpan(3),
////                        Select::make('account_pic_city')->label('City')
////                            ->options(function (callable $get) use ($country) {
////                                $countrySelected = $get('account_pic_country');
////                                if ($countrySelected) {
////                                    return $country->whereNameCommon($countrySelected)->first()->hydrate('cities')
////                                        ->cities->pluck('name','name')->toArray();
////                                } else {
////                                    return [];
////                                }
////
////                            })->preload()->searchable()->columnSpan(5),
//                    Select::make('payment_terms')->options(PaymentTerm::asArray())->columnSpan(5)->required()->disabled(),
//
//                    TextInput::make('currency_id')->label('Currency')->disabled()->columnSpan(5),
////                    Select::make('currency_id')->searchable()->label('Currency')->required()->reactive()->preload()->disabled()
////                        ->relationship('currencyName', 'name', fn (Builder $query) => $query)
////                        ->columnSpan(5),
//                    Textarea::make('billing_address')->label('Billing Address')->columnSpan(5)->disabled()->rows(3)->required(function (callable $get){
//                        if (in_array($get('group_id'), [1])){
//                            return true;
//                        }
//                        return false;
//                    }),
//                    Textarea::make('account_pic_instruction')->label('Special Instructions')->disabled()->columnSpan(5)->rows(3),
//                ])->visible(function (callable $get){
//                    if (in_array($get('group_id'), [1,2,3,4,5,6])){
//                        return true;
//                    }
//                    return false;
//                })->columnSpan(10)->columns(10)->reactive(),
//
//                Card::make()->schema([
//                    Placeholder::make('Multiple Email')->label('Multiple Email')->columnSpan(10),
//                    TagsInput::make('contact_email')->label('Contact Email')
//                        ->placeholder('Enter email')->disabled()
//
//                        ->columnSpan(10),
//                ])->columnSpan(10)->columns(10),
//            ])->columnSpan(4)->columns(10)->reactive(),

            Card::make()->schema([
                Placeholder::make('Key Account Manager')->columnSpan(10),
                Select::make('opp_manager_id')->required()->multiple()->disabled()
                    ->options(User::role('Key Account Manager')->pluck('name', 'id'))
                    ->preload()->label('Opp Manager')
                    ->searchable()
                    ->columnSpan(5),
            ])->visible(function (callable $get){
                if ($get('group_id') == 1){
                    return true;
                }
                return false;
            })->columnSpan(4)->columns(10),


        ])->columns(12)->columnSpan(12)

        ];
    }

    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    public static function closeModalOnClickAway(): bool
    {
        return false;
    }

    public function render()
    {
        return view('livewire.contact-list.contact-view');
    }

    public function copyContact()
    {
        $html = '<h5 class="text-2xl font-bold tracking-tight text-black-900 dark:text-white"><b>CONSIGNEE:</b><br>';
        $html .= '<span class="text-2xl font-bold tracking-tight text-black-900 dark:text-white">'. optional($this->contactList)->name .'<br>'.
            optional($this->contactList)->address.'<br><br><b>Email Address: </b>'. optional($this->contactList)->email .'<br><b>Phone: </b>'. optional($this->contactList)->telephone_no .'</span></h5>';
//        $html .= ' class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">'. optional($this->contactList)->address .'</p>';
//        $html .= '<span class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white"><b>Email Address: </b>'. $this->contactList->email .'</span><br>';
//        $html .= '<span class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white"><b>Phone: </b>'. $this->contactList->telephone_no .'</span>';

        $this->dispatch('copyClipBoardSelected',['newName' => $html]);
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
