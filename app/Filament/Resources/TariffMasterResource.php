<?php

namespace App\Filament\Resources;

use App\Enums\TariffCalculation;
use App\Filament\Resources\TariffMasterResource\Pages;
use App\Models\TariffMaster;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class TariffMasterResource extends Resource
{
    protected static ?string $model = TariffMaster::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $slug = 'tariff-masters';

//    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationGroup = 'Master';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->rules('required')
                    ->label(new HtmlString('Name <sup class="font-medium text-danger-700">*</sup>'))
                    ->validationAttribute('Name'),

                Radio::make('calculation_rule')
                    ->options(TariffCalculation::asSelectArray())
                    ->required(),
            ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('calculation_rule')
                    ->getStateUsing(function (TariffMaster $record){
                    return TariffCalculation::getKey((int)$record->calculation_rule);
                })->searchable()->sortable(),

            ])
            ->actions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTariffMasters::route('/'),
//            'create' => Pages\CreateTariffMaster::route('/create'),
//            'edit' => Pages\EditTariffMaster::route('/{record}/edit'),
        ];
    }

//    public static function getGloballySearchableAttributes(): array
//    {
//        return ['name'];
//    }
}
