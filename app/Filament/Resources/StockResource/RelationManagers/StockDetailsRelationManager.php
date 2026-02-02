<?php

namespace App\Filament\Resources\StockResource\RelationManagers;

use App\Models\StockEntryDetail;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\BooleanColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StockDetailsRelationManager extends RelationManager
{
    protected static string $relationship = 'stockDetails';

//    protected static ?string $recordTitleAttribute = 'id';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('length'),

                TextInput::make('width'),

                TextInput::make('height'),

                TextInput::make('weight'),

                TextInput::make('pieces'),

                TextInput::make('dg'),

                TextInput::make('medicine'),

                TextInput::make('package_type'),

                TextInput::make('repacking_status'),

                TextInput::make('cw_air'),

                TextInput::make('cw_courier'),

                TextInput::make('cbm'),

                TextInput::make('chargeable_weight'),

                TextInput::make('cargo_type'),

                TextInput::make('warehouse_location'),

                Placeholder::make('created_at')
                    ->label('Created Date')
                    ->content(fn(?StockEntryDetail $record): string => $record?->created_at?->diffForHumans() ?? '-'),

                Placeholder::make('updated_at')
                    ->label('Last Modified Date')
                    ->content(fn(?StockEntryDetail $record): string => $record?->updated_at?->diffForHumans() ?? '-'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('length'),

                TextColumn::make('width'),

                TextColumn::make('height'),

                TextColumn::make('weight'),

                TextColumn::make('pieces'),

                BooleanColumn::make('dg'),

                BooleanColumn::make('medicine'),

                BooleanColumn::make('repacking_status'),

                TextColumn::make('package_type'),

                TextColumn::make('cbm'),

                TextColumn::make('cw_air'),

                TextColumn::make('cw_courier'),

                TextColumn::make('warehouse_location'),
            ]);
    }
}
