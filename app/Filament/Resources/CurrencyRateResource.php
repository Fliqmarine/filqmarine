<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CurrencyRateResource\Pages;
use App\Filament\Resources\Tables\Actions\EditAction;
use App\Models\CurrencyRate;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;


class CurrencyRateResource extends Resource
{
    protected static ?string $model = CurrencyRate::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $slug = 'currency-rates';

//    protected static ?string $recordTitleAttribute = 'id';

    protected static ?string $navigationGroup = 'Master';

    protected static ?int $navigationSort = 9;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('quote_currency')
                    ->relationship('quoteCurrency', 'name')
                    ->label('Quote Currency')
                    ->preload()
                    ->required()
                    ->searchable(),

                TextInput::make('convertion_rate')
                    ->rules('required')
                    ->validationAttribute('Convertion Rate')
                    ->label(new HtmlString('Convertion Rate <sup class="font-medium text-danger-700">*</sup>')),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('quoteCurrency.name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('convertion_rate'),
            ])
            ->actions([
               \Filament\Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCurrencyRates::route('/'),
//            'create' => Pages\CreateCurrencyRate::route('/create'),
//            'edit' => Pages\EditCurrencyRate::route('/{record}/edit'),
        ];
    }

//    protected static function getGlobalSearchEloquentQuery(): Builder
//    {
//        return parent::getGlobalSearchEloquentQuery()->with(['quoteCurrency']);
//    }
//
//    public static function getGloballySearchableAttributes(): array
//    {
//        return ['quoteCurrency.name'];
//    }
//
//    public static function getGlobalSearchResultDetails(Model $record): array
//    {
//        $details = [];
//
//        if ($record->quoteCurrency) {
//            $details['QuoteCurrency'] = $record->quoteCurrency->name;
//        }
//
//        return $details;
//    }
}
