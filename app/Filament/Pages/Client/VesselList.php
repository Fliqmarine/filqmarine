<?php

namespace App\Filament\Pages\Client;

use App\Models\ContactList;
use App\Models\StockEntry;
use BezhanSalleh\FilamentShield\Traits\HasFilamentShield;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Pages\Page;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Layout;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class VesselList extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.client.vessel-list';

    protected static ?string $slug = 'client/vessel';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $title = 'Vessels';

    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    protected function getTableQuery(): Builder|Relation
    {
        $contactlistId = ContactList::whereUserId(auth()->id())->first()->id;
        return StockEntry::query()->whereClient($contactlistId)->groupBy('vessel');
    }

    public static function getTableColumns(): array
    {
        return [
                TextColumn::make('vesselName.vessel_name'),
            TextColumn::make('stock_entry_no')
                ->searchable()
                ->sortable(),

                TextColumn::make('clientName.name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('vesselName.vessel_code')
                    ->searchable(),


                TextColumn::make('vesselName.client_pic_name')
                    ->label('PIC Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('vesselName.client_pic_email')
                    ->label('PIC Email')
                    ->searchable()
                    ->sortable(),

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
            SelectFilter::make('vessel_name')
                ->label('Vessel')
                ->searchable()
                ->relationship('vesselName','vessel_name',function (Builder $query) use($contactlistId){
                    return $query->whereContactListId($contactlistId);
                }),
        ];
    }

    protected function getTableActions(): array
    {
        return [
            Action::make('view')->label('View')->icon('heroicon-o-eye')->action(function (StockEntry $record) {
                $this->dispatch('openModal', component: 'dashboard.view', arguments: ["stockEntryId" => $record->id]);
            }),
        ];
    }
}
