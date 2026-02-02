<?php

namespace App\Filament\Pages\Client;

use App\Helpers\Helper;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\Manifest;
use BezhanSalleh\FilamentShield\Traits\HasFilamentShield;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Forms\Components\Select;
use Filament\Pages\Page;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Layout;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class OnGoingShipment extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $slug = 'client/on-going-shipments';

    protected static string $view = 'filament.pages.client.on-going-shipment';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $title = 'On Going Shipment';

    protected function getTableQuery(): Builder|Relation
    {
        $contactlistId = ContactList::whereUserId(auth()->id())->first()->id;
        return Manifest::Query()->whereClientId($contactlistId);
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('vessel_id')
                ->label('Vessel Name')
                ->formatStateUsing(function ($state){
                    $vessel = (array)$state;
                    return Helper::getVesselName((array)$state) ?? '-';
                })
                ->sortable(),

            TextColumn::make('manifest_code')
                ->label('Manifest No')
                ->searchable()
                ->sortable(),

            TextColumn::make('mode_of_arrival')
                ->label('Mode')
                ->searchable()
                ->sortable(),
            ViewColumn::make('id')->label('PDF')->view('tables.columns.manifest-pdf'),

            TextColumn::make('created_at')
                ->label('Date')
                ->date('d-m-Y')
                ->searchable()
                ->sortable(),

            TextColumn::make('country.country')
                ->label('Origin')
                ->searchable()
                ->sortable(),

            TextColumn::make('consignee_details.country')
                ->label('Destination')
                ->searchable()
                ->sortable(),

            TextColumn::make('activation')
                ->label('Activation')
                ->date('d-m-Y')
                ->searchable()
                ->sortable(),

            TextColumn::make('deadline')
                ->label('Deadline')
                ->date('d-m-Y')
                ->searchable()
                ->sortable(),

            BadgeColumn::make('status')
                ->label('Status')
                ->searchable()
                ->color('success'),
        ];
    }

    protected function getTableFiltersLayout(): ?string
    {
        return \Filament\Tables\Enums\FiltersLayout::AboveContent;
    }

    protected function getTableFilters(): array
    {
        $contactlistId = ContactList::whereUserId(auth()->id())->first()->id;
        return [

            SelectFilter::make('client')->label('')->form([
                Select::make('vessel_id')->label('Vessel')->options(function (callable $get) use($contactlistId) {
                    return ContactVessel::whereContactListId($contactlistId)->get()->pluck('vessel_detail','id')->toArray();
                })->reactive()->searchable(),
            ])->query(function (Builder $query, array $data): Builder {
                return $query
                    ->when(
                        $data['vessel_id'],
                        fn (Builder $query): Builder => $query->whereJsonContains('vessel_id',  $data['vessel_id']),
                    )
                    ;
            })->columnSpan(2)->columns(2)
        ];
    }
}
