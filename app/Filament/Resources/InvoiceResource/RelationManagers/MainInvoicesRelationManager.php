<?php

namespace App\Filament\Resources\InvoiceResource\RelationManagers;

use App\Models\MainInvoice;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class MainInvoicesRelationManager extends RelationManager
{
    protected static string $relationship = 'mainInvoices';

//    protected static ?string $recordTitleAttribute = 'id';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('client_id')
                    ->relationship('clientList', 'name')
                    ->searchable(),

                Select::make('vessel_id')
                    ->relationship('vessel', 'email')
                    ->searchable(),

                TextInput::make('invoice_no'),

                TextInput::make('customer_ref_no'),

                TextInput::make('payment_terms'),

                TextInput::make('invoice_date'),

                TextInput::make('due_date'),

                TextInput::make('recipient'),

                TextInput::make('notes'),

                TextInput::make('hub_amount'),

                TextInput::make('client_amount'),

                TextInput::make('invoice_amount'),

                TextInput::make('invoice_currency'),

                TextInput::make('status'),

                Placeholder::make('created_at')
                    ->label('Created Date')
                    ->content(fn(?MainInvoice $record): string => $record?->created_at?->diffForHumans() ?? '-'),

                Placeholder::make('updated_at')
                    ->label('Last Modified Date')
                    ->content(fn(?MainInvoice $record): string => $record?->updated_at?->diffForHumans() ?? '-'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('clientList.name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('vessel.email')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('invoice_no'),

                TextColumn::make('customer_ref_no'),

                TextColumn::make('payment_terms'),

                TextColumn::make('invoice_date'),

                TextColumn::make('due_date'),

                TextColumn::make('recipient'),

                TextColumn::make('notes'),

                TextColumn::make('hub_amount'),

                TextColumn::make('client_amount'),

                TextColumn::make('invoice_amount'),

                TextColumn::make('invoice_currency'),

                TextColumn::make('status'),
            ]);
    }
}
