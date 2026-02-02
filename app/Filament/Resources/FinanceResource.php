<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FinanceResource\Pages;
use App\Models\FinanceUser;
use App\Models\User;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\HtmlString;

class FinanceResource extends Resource
{
    protected static ?string $model = FinanceUser::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $slug = 'finances';

//    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationLabel = 'Finance';

    protected static ?string $navigationGroup = 'Master';

    protected static ?string $label = 'Finance';

    protected static ?int $navigationSort = 4;

    public static function getEloquentQuery(): Builder
    {
        return User::role('Finance');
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFinances::route('/'),
            'create' => Pages\CreateFinance::route('/create'),
//            'edit' => Pages\EditFinance::route('/{record}/edit'),
        ];
    }

//    public static function getGloballySearchableAttributes(): array
//    {
//        return ['name', 'email'];
//    }
}
