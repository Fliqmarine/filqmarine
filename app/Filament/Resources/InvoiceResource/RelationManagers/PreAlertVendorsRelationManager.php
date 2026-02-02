<?php

namespace App\Filament\Resources\InvoiceResource\RelationManagers;

use App\Models\PreAlertVendor;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PreAlertVendorsRelationManager extends RelationManager
{
    protected static string $relationship = 'preAlertVendors';

//    protected static ?string $recordTitleAttribute = 'id';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('temp_inv_no'),

                TextInput::make('pre_alert_id')
                    ->integer(),

                TextInput::make('vendor_name'),

                TextInput::make('currency'),

                TextInput::make('purchase_amount'),

                TextInput::make('usd_amount'),

                TextInput::make('final_amount'),

                TextInput::make('vendor_po'),

                Placeholder::make('created_at')
                    ->label('Created Date')
                    ->content(fn(?PreAlertVendor $record): string => $record?->created_at?->diffForHumans() ?? '-'),

                Placeholder::make('updated_at')
                    ->label('Last Modified Date')
                    ->content(fn(?PreAlertVendor $record): string => $record?->updated_at?->diffForHumans() ?? '-'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('temp_inv_no'),

                TextColumn::make('pre_alert_id'),

                TextColumn::make('vendor_name'),

                TextColumn::make('currency'),

                TextColumn::make('purchase_amount'),

                TextColumn::make('usd_amount'),

                TextColumn::make('final_amount'),

                TextColumn::make('vendor_po'),
            ]);
    }
}
