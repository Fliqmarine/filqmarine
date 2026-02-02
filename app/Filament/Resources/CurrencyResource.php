<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CurrencyResource\Pages;
use App\Models\Currency;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\BooleanColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class CurrencyResource extends Resource
{
    protected static ?string $model = Currency::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $slug = 'currencies';

//    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationLabel = 'Currency';

    protected static ?string $navigationGroup = 'Master';

    protected static ?int $navigationSort = 8;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->rules('required')
                    ->label(new HtmlString('Name <sup class="font-medium text-danger-700">*</sup>'))
                    ->validationAttribute('Name'),

                TextInput::make('code')
                    ->rules('required')
                    ->label(new HtmlString('Code <sup class="font-medium text-danger-700">*</sup>'))
                    ->validationAttribute('Code'),

                TextInput::make('country')
                    ->rules('required')
                    ->label(new HtmlString('Country <sup class="font-medium text-danger-700">*</sup>'))
                    ->validationAttribute('Country'),

                TextInput::make('currency')
                    ->rules('required')
                    ->label(new HtmlString('Currency <sup class="font-medium text-danger-700">*</sup>'))
                    ->validationAttribute('Currency'),

                TextInput::make('symbol')
                    ->rules('required')
                    ->validationAttribute('Symbol')
                    ->label(new HtmlString('Symbol <sup class="font-medium text-danger-700">*</sup>')),

                Toggle::make('active')
                    ->default(1)
                    ->hiddenOn('create')
                    ->columnSpan(2),

            ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('code'),

                TextColumn::make('country'),

                TextColumn::make('currency'),

                TextColumn::make('symbol'),

                BooleanColumn::make('active'),
            ])
            ->actions([
               EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCurrencies::route('/'),
//            'create' => Pages\CreateCurrency::route('/create'),
//            'edit' => Pages\EditCurrency::route('/{record}/edit'),
        ];
    }

//    public static function getGloballySearchableAttributes(): array
//    {
//        return ['name'];
//    }
}
