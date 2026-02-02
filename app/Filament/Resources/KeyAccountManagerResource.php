<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KeyAccountManagerResource\Pages;
use App\Models\ContactList;
use App\Models\KeyAccountManager;
use App\Models\User;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\HtmlString;

class KeyAccountManagerResource extends Resource
{
    protected static ?string $model = KeyAccountManager::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $slug = 'key-account-managers';

//    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationLabel = 'Key Account Manager';

    protected static ?string $navigationGroup = 'Master';

    protected static ?string $label = 'Key Account Manager';

    protected static ?int $navigationSort = 3;

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        return User::role('Key Account Manager');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->rules('required')
                    ->label(new HtmlString('Name <sup class="font-medium text-danger-700">*</sup>'))
                    ->validationAttribute('Name')->columnSpan(5),

                TextInput::make('initial')->unique(User::class, 'initial', fn ($record) => $record)
                    ->rules('required')
                    ->label(new HtmlString('Initial <sup class="font-medium text-danger-700">*</sup>'))
                    ->validationAttribute('Initial')->columnSpan(2),

                TextInput::make('email')->unique(User::class, 'email', fn ($record) => $record)
                    ->regex('/^.+@.+$/i')
                    ->rules('required')
                    ->label(new HtmlString('Email <sup class="font-medium text-danger-700">*</sup>'))
                    ->validationAttribute('Email')->columnSpan(5),

                TextInput::make('password')
                    ->password()
                    ->rules('required')
                    ->label(new HtmlString('Password <sup class="font-medium text-danger-700">*</sup>'))
                    ->validationAttribute('Password')
                    ->dehydrateStateUsing(fn ($state) => ! empty($state) ? Hash::make($state) : "")
                    ->hiddenOn('edit')
                    ->columnSpan(6),

                TextInput::make('confirm_password')
                    ->password()
                    ->same('password')
                    ->dehydrated(false)
                    ->hiddenOn('edit')
                    ->rules('required')
                    ->label(new HtmlString('Confirm Password <sup class="font-medium text-danger-700">*</sup>'))
                    ->validationAttribute('Confirm Password')->columnSpan(6),
            ])->columns(12);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->searchable()
                    ->sortable(),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make()->requiresConfirmation()
                                ->action(function (User $record){
                                    $user_id = (string)$record->id;
                                        $keyAccountCheck = ContactList::whereGroupId(1)->whereJsonContains('opp_manager_id',$user_id)->get();
                                        if(count($keyAccountCheck)){

                                            Notification::make()
                                                ->title('Account Manager in client contact list')
                                                ->warning()
                                                ->send();
                                        }else{
                                            $record->delete();
                                            Notification::make()
                                                ->title('Account Manager deleted')
                                                ->success()
                                                ->send();
                                        }
                                })
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKeyAccountManagers::route('/'),
//            'create' => Pages\CreateKeyAccountManager::route('/create'),
//            'edit' => Pages\EditKeyAccountManager::route('/{record}/edit'),
        ];
    }

//    public static function getGloballySearchableAttributes(): array
//    {
//        return ['name', 'email'];
//    }
}
