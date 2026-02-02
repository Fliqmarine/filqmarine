<?php

namespace App\Filament\Resources\StockResource\RelationManagers;

use App\Models\StockCharge;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StockChargesRelationManager extends RelationManager
{
    protected static string $relationship = 'stockCharges';

//    protected static ?string $recordTitleAttribute = 'id';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('description'),

                Select::make('agent')
                    ->relationship('agentName', 'name')
                    ->searchable(),

                TextInput::make('invoice'),

                TextInput::make('charges'),

                Select::make('currency')
                    ->relationship('currencyName', 'name')
                    ->searchable(),

                Placeholder::make('created_at')
                    ->label('Created Date')
                    ->content(fn(?StockCharge $record): string => $record?->created_at?->diffForHumans() ?? '-'),

                Placeholder::make('updated_at')
                    ->label('Last Modified Date')
                    ->content(fn(?StockCharge $record): string => $record?->updated_at?->diffForHumans() ?? '-'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('description'),

                TextColumn::make('agentName.name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('invoice'),

                TextColumn::make('charges'),

                TextColumn::make('currencyName.name')
                    ->searchable()
                    ->sortable(),
            ]);
    }
}
