<?php

namespace App\Filament\Pages\Client;

use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Filament\Admin\Widgets\MapWidget;
use App\Filament\Admin\Widgets\VesselMap;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\Stock;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use BezhanSalleh\FilamentShield\Traits\HasFilamentShield;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\Layout;
use Filament\Tables\Filters\MultiSelectFilter;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class Vessel extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    public $slugs,$vessel_id;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.client.vessel';

    protected static ?string $slug = 'client/vessel';

    protected static bool $shouldRegisterNavigation = false;

    public function mount($slugs)
    {
        $this->slugs = $slugs;
        $this->vessel_id = ContactVessel::whereSlug($this->slugs)->first();
    }

    protected function getTableQuery(): Builder
    {
         return Stock::query()->whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished])
                    ->whereVesselId($this->vessel_id->id)->orderByDesc('stock_id');


    }

    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    protected function getTableFiltersLayout(): ?string
    {
        return \Filament\Tables\Enums\FiltersLayout::AboveContent;
    }

    protected function getTableFilters(): array
    {

        $client = false;
        if(auth()->user()->hasRole('Client')){
            $client = true;
        }
        return [
            MultiSelectFilter::make('origin_station_id')->options(function () {
                return ContactList::whereIn('group_id', [2,3,4,5,6])->whereNotNull('station_code')->pluck('station_code','id')->toArray();
            })->label('Station'),
            MultiSelectFilter::make('supplier_id')->options(function () {
                return ContactList::whereGroupId('8')->pluck('name','id')->toArray();
            })->label('Supplier'),
            MultiSelectFilter::make('vessel_po')->options(function () {
                return Stock::whereVesselId($this->vessel_id->id)->get()->pluck('vessel_po','vessel_po')->toArray();
            })->label('PO No'),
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
            MultiSelectFilter::make('stock_status')->options(function () {
                return StockEntryStatus::asSelectArray();
            })->label('Status'),

        ];
    }


    protected function getTableBulkActions(): array
    {
        return [
            BulkAction::make('Create Quote')->action(function (Collection $records)  {
                $isCreate = 0;
                $alertMsg = '';
                $selectedRow = $records;
                if ($records->count() > 0) {
                    $stationCount = $records->groupBy('origin_station_id')->count();
                    if ($stationCount == 1){
                        $stockCheck = $records->whereNotIn('stock_status', ['Stock'])->count();
                        if ($stockCheck == 0){
                            $isCreate = 1;
                        } else {
                            $alertMsg = 'Please select available stocks';
                        }
                    } else {
                        $alertMsg = 'Please select same station stocks';
                    }
                } else {
                    $alertMsg = 'You did not select any stocks';
                }

                if ($isCreate == 1){
                    $this->dispatch("openModal", "quote.create", ['selectedStock' => $selectedRow]);
                } else {
                    $this->alert(
                        'warning',
                        $alertMsg,
                        [
                            'showConfirmButton' => true,
                            'timer' => 5000,
                            'position' => 'center',
                        ]
                    );
                }
            }),
            BulkAction::make('Create Manifest')->action(function (Collection $records)  {
                $isCreate = 0;
                $alertMsg = '';
                $selectedRow = $records;
                if ($selectedRow->count() > 0) {
                    $stationCount = $selectedRow->groupBy('origin_station_id')->count();
                    if ($stationCount == 1){
                        $stockCheck = $selectedRow->whereNotIn('stock_status', ['Stock'])->count();
                        if ($stockCheck == 0){
                            $isCreate = 1;
                        } else {
                            $alertMsg = 'Please select available stocks';
                        }
                    } else {
                        $alertMsg = 'Please select same station stocks';
                    }
                } else {
                    $alertMsg = 'You did not select any stocks';
                }

                if ($isCreate == 1){
                    $this->dispatch("openModal", "manifest.create", ['selectedStock' => $selectedRow]);
                } else {
                    $this->alert(
                        'warning',
                        $alertMsg,
                        [
                            'showConfirmButton' => true,
                            'timer' => 5000,
                            'position' => 'center',
                        ]
                    );
                }
            })
                ->visible(function (){
                    if (auth()->user()->role == 'Admin'){
                        return true;
                    }
                    return false;
                }),
            BulkAction::make('Copy')->action(function (Collection $records)  {
                $isCreate = 0;
                $alertMsg = '';
                $selectedRow = $records;
                $stockIds = $records->pluck('stock_id')->toArray();
                $package = StockEntry::whereIn('id', $stockIds)->sum('no_of_pieces');
                $weight = StockEntry::whereIn('id', $stockIds)->sum('total_weight');
                $cbm = StockEntryDetail::whereIn('stock_entry_id', $stockIds)->sum('cbm');
                $cargo_value = StockEntry::whereIn('id', $stockIds)->get()->sum(function ($stockEntry) {
                    return $stockEntry->usdValue();
                });
                if ($selectedRow->count() > 0) {
                    $header = ["Hub","Vessel", "Supplier", "Po Number","Pieces", "Weight", "Chargable Weight", "CBM", "Value","Currency"];

                    $html = '<table class="table table-bordered" style="width: fit-content;"><thead>';

                    $html .= '<tr>';
                    foreach ($header as $key => $value) {
                        $html .= '<th style="font-size: 14px; padding: 5px; text-transform: capitalize">'.$value.'</th>';
                    }
                    $html .= '</tr>';
                    $html .= '</thead><tbody>';
                    foreach ($selectedRow as $key => $row) {
                        $stock_entries = StockEntry::find($row->stock_id);
                        $hub =   $row->originStation->station_code ?? '-';
                        $html .= '<tr>';
                        $html .= '<td style="font-size: 14px; padding: 5px">'.$hub.'</td>';
                        $html .= '<td style="font-size: 14px; padding: 5px">'.$stock_entries->vesselName->vessel_name.'</td>';
                        $html .= '<td style="font-size: 14px; padding: 5px">'.$stock_entries->supplierName->name ?? '-' .'</td>';
                        $html .= '<td style="font-size: 14px; padding: 5px">'.$stock_entries->stock_entry_no.'</td>';
                        $html .= '<td style="font-size: 14px; padding: 5px">'.$stock_entries->no_of_pieces .'</td>';
                        $html .= '<td style="font-size: 14px; padding: 5px">'.number_format($stock_entries->total_weight,2).'</td>';
                        $html .= '<td style="font-size: 14px; padding: 5px">'.number_format("100",2).'</td>';
                        $html .= '<td style="font-size: 14px; padding: 5px">'.number_format($stock_entries->stockDetails->sum('cbm') ?? '',2).'</td>';
                        $html .= '<td style="font-size: 14px; padding: 5px">'.$stock_entries->cargo_value ? number_format((int)$stock_entries->cargo_value,2) : '0.00'.'</td>';
                        $html .= '<td style="font-size: 14px; padding: 5px">'.ucfirst($stock_entries->currencyName->code ?? '-').'</td>';
                        $html .= '</tr>';
                    }
                    $html .= '</tbody></table><br>';

                    $html .= '<div style="background: white"><strong style="border: none">Total Packages: </strong> '.number_format($package,2).'</div>';
                    $html .= '<div style="background: white"><strong style="border: none">Total Weight: </strong> '.number_format($weight,2).'</div>';
                    $html .= '<div style="background: white"><strong style="border: none">Total Chargable Weight: </strong> '.number_format($weight,2).'</div>';
                    $html .= '<div style="background: white"><strong style="border: none">Total CBM: </strong> '.number_format($cbm,2).'</div>';
                    $html .= '<div style="background: white"><strong style="border: none">Total Value: </strong> '.number_format((int)$cargo_value,2).'  USD</div><br>';


                    $this->dispatchBrowserEvent('copyClipBoardSelected',['newName' => $html]);
                    $this->alert(
                        'success',
                        'Copied to Clipboard!'
                    );
                }
                else{
                    $this->alert(
                        'warning',
                        'You did not select any stocks',
                        [
                            'showConfirmButton' => true,
                            'timer' => 5000,
                            'position' => 'center',
                        ]
                    );
                }
            })
                ->visible(function (){
                    if (auth()->user()->role == 'Admin'){
                        return true;
                    }
                    return false;
                })
        ];

    }

    protected function getTableFiltersFormColumns(): int
    {
        return 6;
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

            TextColumn::make('stock.no_of_pieces')->label('PKGS')->searchable()->sortable()->toggleable()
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
                return $record->stock->stockDetails->sum('cbm');
            })->extraAttributes(function (){
                return [
                    'class' => 'footer-total-cbm',
                ];
            })->label('CBM')->searchable()->sortable()->toggleable(),

            TextColumn::make('stock.cargo_value')->suffix(function (Stock $record){
                $code = $record->stock->currencyName->code ?? ' ';
                return ' '.$code;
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

    protected function getTableContentFooter(): ?View
    {

        $data = [
            'selectedRec' => $this->page
        ];
        return view('tables.stock-list-footer', $data);
    }


    protected function getTableActions(): array
    {
        return [
            Action::make('view')->icon('heroicon-o-eye')->action(function (Stock $record) {
                $this->dispatch('openModal', component: 'dashboard.view', arguments: ["stockEntryId" => $record->id]);
            }),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        $widgets = [VesselMap::class];
        return $widgets;
    }
}
