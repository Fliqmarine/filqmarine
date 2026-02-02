<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ClientUserResource\Pages;
use App\Helpers\Helper;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\HtmlString;

class ClientUserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $slug = 'client-users';

    protected static ?string $navigationLabel = 'User';

    protected static ?string $navigationGroup = 'Master';

    protected static ?string $label = 'User';

    protected static ?int $navigationSort = 4;

    public static function getEloquentQuery(): Builder
    {
        if (auth()->user()->hasRole('Client')) {
            return User::role('Client User')->whereClientId(Helper::contactListId(auth()->id()));
        }
        return User::role('Client User');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('client_id')->label('Client')->options(function () {
                    if (auth()->user()->hasRole('Client')) {
                        return ContactList::whereIn('group_id', [1])->whereUserId(auth()->id())->pluck('name','id')->toArray();
                    }
                    return ContactList::whereIn('group_id', [1])->pluck('name','id')->toArray();
                })->default(function() {
                    if (auth()->user()->hasRole('Client')) {
                        return Helper::contactListId(auth()->id());
                    }
                })->afterStateUpdated(fn ($state, callable $set) => $set('client_vessel_id', null))
                    ->reactive()->searchable()->columnSpan(6)->required(),

                TextInput::make('name')
                    ->rules('required')
                    ->label(new HtmlString('Name <sup class="font-medium text-danger-700">*</sup>'))
                    ->validationAttribute('Name')->columnSpan(6),

                TextInput::make('email')
                    ->regex('/^.+@.+$/i')->unique(User::class, 'email', fn ($record) => $record)
                    ->rules('required')
                    ->label(new HtmlString('Email <sup class="font-medium text-danger-700">*</sup>'))
                    ->validationAttribute('Email')->columnSpan(6),

                TextInput::make('password')
                    ->password()
                    ->dehydrateStateUsing(fn ($state) => ! empty($state) ? Hash::make($state) : "")
                    ->hiddenOn('edit')
                    ->rules('required')
                    ->label(new HtmlString('Password <sup class="font-medium text-danger-700">*</sup>'))
                    ->validationAttribute('Password')->columnSpan(6),

                TextInput::make('confirm_password')
                    ->password()
                    ->same('password')
                    ->dehydrated(false)
                    ->hiddenOn('edit')
                    ->rules('required')
                    ->label(new HtmlString('Confirm Password <sup class="font-medium text-danger-700">*</sup>'))
                    ->validationAttribute('Confirm Password')->columnSpan(6),

                Select::make('client_vessel_id')->required()->multiple()->reactive()
                    ->options(function (callable $get) {
                        if ($get('client_id')) {
                            return ContactVessel::whereContactListId($get('client_id'))->pluck('vessel_name', 'id');
                        }
                        return null;
                    })
                    ->preload()->label('Vessels')
                    ->searchable()
                    ->columnSpan(6),
            ])->columns(12);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('client_id')->label('Client')->getStateUsing(function (User $record) {
                    return ContactList::find($record->client_id)->name ?? '';
                })->visible(auth()->user()->hasRole('super_admin'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('client_vessel_id')->label('Vessels')->getStateUsing(function (User $record) {
                    $res = '';
                    if($record->client_vessel_id) {
                        foreach ($record->client_vessel_id as $value) {
                            $contact_vessel = ContactVessel::find($value);
                            $res .= '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white bg-primary-500 whitespace-normal">
            ' . optional($contact_vessel)->vessel_name . '
        </span> ';
                        }
                    }

                    return $res;
                })->html(),
            ])->actions([
                EditAction::make('edit')->visible(auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('Client'))
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClientUsers::route('/'),
//            'create' => Pages\CreateClientUser::route('/create'),
//            'edit' => Pages\EditClientUser::route('/{record}/edit'),
        ];
    }

//    public static function getGloballySearchableAttributes(): array
//    {
//        return ['name', 'email'];
//    }
}
