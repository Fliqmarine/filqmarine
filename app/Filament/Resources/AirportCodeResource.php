<?php

namespace App\Filament\Resources;

use AlperenErsoy\FilamentExport\Actions\FilamentExportBulkAction;
use App\Filament\Resources\AirportCodeResource\Pages;
use App\Models\AirportCode;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class AirportCodeResource extends Resource
{
    protected static ?string $model = AirportCode::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $slug = 'airport-codes';

//    protected static ?string $recordTitleAttribute = 'id';

    protected static ?string $navigationGroup = 'Master';

    protected static ?int $navigationSort = 7;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('city_name')
                    ->rules('required')
                    ->label(new HtmlString('City Name <sup class="font-medium text-danger-700">*</sup>'))
                    ->validationAttribute('City Name'),

                TextInput::make('airport_code')
                    ->rules('required')
                    ->label(new HtmlString('Airport Code <sup class="font-medium text-danger-700">*</sup>'))
                    ->validationAttribute('Airport Code'),

                TextInput::make('airport_name')
                    ->rules('required')
                    ->label(new HtmlString('Airport Name <sup class="font-medium text-danger-700">*</sup>'))
                    ->validationAttribute('Airport Name'),

                TextInput::make('country_name')
                    ->rules('required')
                    ->label(new HtmlString('Country Name <sup class="font-medium text-danger-700">*</sup>'))
                    ->validationAttribute('Country Name'),

//                TextInput::make('country_abbreviation')
//                    ->required()
//                    ->label('Country Abbreviation'),
//
//                TextInput::make('world_area_code')
//                    ->required()
//                    ->label('World Area Code'),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('city_name')
                    ->searchable(),

                TextColumn::make('airport_code')
                    ->searchable(isIndividual: true),

                TextColumn::make('airport_name')
                    ->searchable(isIndividual: true),

                TextColumn::make('country_name')
                    ->searchable(),

//                TextColumn::make('country_abbreviation')
//                    ->searchable(),
//
//                TextColumn::make('world_area_code')
//                    ->searchable(),
            ])
            ->actions([
                EditAction::make(),
            ])->groupedBulkActions([
                DeleteBulkAction::make('delete'),
                FilamentExportBulkAction::make('export')->disablePreview()->disableAdditionalColumns()
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAirportCodes::route('/'),
//            'create' => Pages\CreateAirportCode::route('/create'),
//            'edit' => Pages\EditAirportCode::route('/{record}/edit'),
        ];
    }

//    public static function getGloballySearchableAttributes(): array
//    {
//        return [];
//    }
}
