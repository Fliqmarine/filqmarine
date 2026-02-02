<?php

namespace App\Filament\Pages\Client;

use App\Models\ContactList;
use App\Models\QuoteRequest;
use BezhanSalleh\FilamentShield\Traits\HasFilamentShield;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Layout;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class PendingQuotes extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.client.pending-quotes';

    protected static bool $shouldRegisterNavigation = false;

    protected function getTableQuery(): Builder|Relation
    {
        $contactlistId = ContactList::whereUserId(auth()->id())->first()->id;
        return QuoteRequest::Query()->whereClientId($contactlistId);
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('quote_ref')
                ->label('QUOTE REF')
                ->searchable()
                ->sortable(),

            TextColumn::make('request_date')
                ->label('DATE')
                ->date('d-m-Y')
                ->searchable()
                ->sortable(),

            TextColumn::make('originAirport.airport_code')
                ->label('ORIGIN')
                ->searchable()
                ->sortable(),

            TextColumn::make('destinationAirport.airport_code')
                ->label('DESTINATION')
                ->searchable()
                ->sortable(),

            TextColumn::make('vessel_eta')
                ->label('VESSEL ETA')
                ->date('d-m-Y')
                ->searchable()
                ->sortable(),

            TextColumn::make('vessel_etd')
                ->label('VESSEL ETD')
                ->date('d-m-Y')
                ->searchable()
                ->sortable(),

            TextColumn::make('service_required')
                ->label('SERVICE REQUIRED')
                ->searchable()
                ->sortable(),
        ];
    }

    protected function getTableFiltersLayout(): ?string
    {
        return \Filament\Tables\Enums\FiltersLayout::AboveContent;
    }
}
