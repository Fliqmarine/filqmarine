<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FinanceManagerResource\Pages;
use App\Filament\Resources\FinanceManagerResource\RelationManagers;
use App\Models\FinanceManager;
use App\Models\FinanceUser;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\HtmlString;

class FinanceManagerResource extends Resource
{
    protected static ?string $model = FinanceManager::class;

    protected static ?string $slug = 'finance-managers';

    protected static ?string $navigationLabel = 'Finance Manager';

    protected static ?string $navigationGroup = 'Master';

    protected static ?string $label = 'Finance Manager';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function shouldRegisterNavigation(): bool
    {
        if (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Finance') || auth()->user()->hasRole('Finance Manager')) {
            return true;
        }
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        return User::role('Finance Manager');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()->schema([
                    TextInput::make('name')
                        ->rules('required')
                        ->label(new HtmlString('Name <sup class="font-medium text-danger-700">*</sup>'))
                        ->validationAttribute('Name'),

                    TextInput::make('email')
                        ->rules('required')
                        ->label(new HtmlString('Email <sup class="font-medium text-danger-700">*</sup>'))
                        ->validationAttribute('Email')
                        ->regex('/^.+@.+$/i'),

                    TextInput::make('password')
                        ->password()
                        ->dehydrateStateUsing(fn ($state) => ! empty($state) ? Hash::make($state) : "")
                        ->hiddenOn('edit')
                        ->rules('required')
                        ->label(new HtmlString('Password <sup class="font-medium text-danger-700">*</sup>'))
                        ->validationAttribute('Password'),

                    TextInput::make('confirm_password')
                        ->password()
                        ->same('password')
                        ->dehydrated(false)
                        ->hiddenOn('edit')
                        ->rules('required')
                        ->label(new HtmlString('Confirm Password <sup class="font-medium text-danger-700">*</sup>'))
                        ->validationAttribute('Confirm Password'),
                ])->columns(2),
            ]);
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
            'index' => Pages\ListFinanceManagers::route('/'),
            'create' => Pages\CreateFinanceManager::route('/create'),
//            'edit' => Pages\EditFinanceManager::route('/{record}/edit'),
        ];
    }
}
