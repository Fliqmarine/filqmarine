<?php

namespace App\Filament\Widgets;

use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Enums\UserRole;
use App\Helpers\Helper;
use App\Models\ContactList;
use App\Models\Manifest;
use App\Models\Stock;
use App\Models\StockEntry;
use Closure;
use Filament\Forms\Components\TextInput;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\Layout;
use Filament\Tables\Filters\MultiSelectFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;


class DashboardTable extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected function getTableQuery(): Builder
    {
        $query = Stock::query();

        if (auth()->user()->hasRole('Client')) {
            $query->whereClientId(Helper::contactListId(auth()->id()));
        }

        if (auth()->user()->hasRole('Client User')) {
            $query->whereIn('vessel_id', auth()->user()->client_vessel_id);
        }

        return $query->whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished])
            ->orderByDesc('stock_id');
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('originStation.station_code')->searchable()->sortable()
                ->label('Station'),

            ViewColumn::make('charges')->label('')->view('tables.columns.stock-charges'),

            TextColumn::make('stock.stock_entry_no')->searchable()->sortable()
                ->label('Stock ID'),

            ViewColumn::make('id')->label('')->view('tables.columns.stock-mode-arrival'),

            TextColumn::make('stock.vessel_po_no')->label('PO NO.')
                ->searchable()->sortable(),

            TextColumn::make('supplier.name')->label('Supplier')->searchable()->sortable()->toggleable(),

            TextColumn::make('stock.no_of_pieces')->label('Pieces')->searchable()->sortable()->toggleable()
                ->extraAttributes(function (){
                    return [
                        'class' => 'pka',
                    ];
                })
                ->default(0),

            TextColumn::make('stock.total_weight')->label('Weight (KGS)')->toggleable()
                ->extraAttributes(function (){
                    return [
                        'class' => 'footer-total-weight',
                    ];
                })
                ->searchable()->sortable()->default(0),

            TextColumn::make('cbm')->getStateUsing(function (Stock $record){
                if ($record->stock) {
                    return $record->stock->stockDetails->sum('cbm');
                }
            })->extraAttributes(function (){
                return [
                    'class' => 'footer-total-cbm',
                ];
            })->label('CBM')->searchable()->sortable()->toggleable(),

            TextColumn::make('stock.cargo_value')->suffix(function (Stock $record){
                if ($record->stock) {
                    $code = $record->stock->currencyName->code ?? ' ';
                    return ' ' . $code;
                }
            })->label('Value')->searchable()->sortable()->default(0)->toggleable(),

            TextColumn::make('transit_no')->label('Transit No')->searchable()->sortable()->toggleable(),

            TextColumn::make('stock.eu_reference')->label('Cust. Ref')->searchable()->sortable(),

            TextColumn::make('stock.arrival_date')->searchable()->sortable()->date('d-m-Y')
                ->label('Arrival Date'),

            BadgeColumn::make('stock_status')
                ->colors([
                    'success',
                    'danger' => fn ($state): bool => $state === StockEntryStatus::SHIPPED,
                    'warning' => fn ($state): bool => $state === [StockEntryStatus::TRANSIT, StockEntryStatus::InProcess, StockStatus::CustomClearance],
                    'primary' => fn ($state): bool => $state === StockEntryStatus::QuoteRequested,
                ]),
        ];
    }

        public function getTabs(): array
    {
        return [
            'manifest' => Tab::make()->badge(fn () => MtmReportDetailCap::count()),
            'prealert' => Tab::make('For Review')->modifyQueryUsing(function ($query) {
                return $query->whereApprovalStatus(0)
                    ->whereRelation('comments', 'status', null);
            })->badge(function () {
                return MtmReportDetailCap::whereApprovalStatus(0)
                    ->whereRelation('comments', 'status', null)->count();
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

    protected function getTableFiltersLayout(): ?string
    {
        return \Filament\Tables\Enums\FiltersLayout::AboveContent;
    }

    protected function getTableFilters(): array
    {
        return [
            SelectFilter::make('origin_station_id')
                ->searchable()->options(function () {
                return ContactList::whereIn('group_id', [2,3,4,5,6])->whereNotNull('station_code')->pluck('station_code','id')->toArray();
            })->label('Station'),
            SelectFilter::make('supplier_id')
                ->searchable()->options(function () {
                return ContactList::whereGroupId('8')->pluck('name','id')->toArray();
            })->label('Supplier'),
            Filter::make('custom_search')
                ->form([
                    TextInput::make('transit_no')->label('Transit No'),
                ])
                ->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when(
                            $data['transit_no'],
                            fn (Builder $query, $transit_no): Builder => $query->where('transit_no', 'like', '%'. $transit_no .'%'),
                        )
                        ;
                }),
            SelectFilter::make('stock_status')
                ->searchable()->options(function () {
                return StockEntryStatus::asSelectArray();
            })->label('Status'),
        ];
    }
}
