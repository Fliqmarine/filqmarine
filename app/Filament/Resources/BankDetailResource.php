<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BankDetailResource\Pages\ListBankDetails;
use App\Filament\Resources\BankDetailResource\RelationManagers;
use App\Helpers\Helper;
use App\Models\AirportCode;
use App\Models\BankDetail;
use App\Models\ContactList;
use App\Models\Currency;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use PragmaRX\Countries\Package\Countries;

class BankDetailResource extends Resource
{
    protected static ?string $model = BankDetail::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Master';

    protected static ?int $navigationSort = 10;

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        if(Auth::user()->hasRole('Client')){
            $contact = Helper::contactListId(auth()->id());
            $contactList = ContactList::find($contact);
            if($contactList and $contactList->bank_detail_id) {
                $query->whereId($contactList->bank_detail_id);
            }
        }
        return $query;
    }

    /**
     * @return bool
     */
    public static function shouldRegisterNavigation(): bool
    {
        if(Auth::user()->hasRole('super_admin') || Auth::user()->hasRole('Key Account Manager') || auth()->user()->hasRole('Finance')){
            return true;
        }
        return false;
    }

    public static function form(Form $form): Form
    {
        $country = new Countries();
        return $form
            ->schema([
                Forms\Components\TextInput::make('account_holder_name')
                    ->required(),
                Forms\Components\TextInput::make('account_no')
                    ->unique(ignoreRecord: true)
                    ->required(),
                Forms\Components\TextInput::make('bank_name')
                    ->required(),
                Forms\Components\Select::make('currency_id')->label('Currency')->searchable()->options(Currency::pluck('name','id'))->required(),
                Forms\Components\TextInput::make('bank_swift')
                    ->required(),
                Forms\Components\TextInput::make('bank_ifsc')
                    ->required(),
                Forms\Components\Select::make('bank_country')

                    ->options(function () {
                        return AirportCode::groupBy('country_name')->pluck('country_name', 'country_name')->toArray();
                    })->reactive()
                    ->searchable()
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('account_holder_name')->searchable(),
                Tables\Columns\TextColumn::make('account_no')->searchable(),
                Tables\Columns\TextColumn::make('bank_name')->searchable(),
                Tables\Columns\TextColumn::make('currency.name')->searchable(),
                Tables\Columns\TextColumn::make('bank_swift')->searchable(),
                Tables\Columns\TextColumn::make('bank_ifsc')->searchable(),
                Tables\Columns\TextColumn::make('bank_country')->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()->after(function ($data) {
                    $bank = BankDetail::whereAccountNo($data['account_no'])->first();
                    $bank->updated_by = auth()->id();
                    $bank->save();
                })->visible(auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager')),
                Tables\Actions\DeleteAction::make()->visible(auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager'))
            ])
            ->groupedBulkActions([

            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' =>  ListBankDetails::route('/'),
//            'create' => Pages\CreateBankDetail::route('/create'),
//            'edit' => Pages\EditBankDetail::route('/{record}/edit'),
        ];
    }
}
