<?php

namespace App\Filament\Pages;

use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Filament\Resources\StockResource;
use App\Helpers\Helper;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\Stock;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\View;
use Filament\Pages\Page;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\Layout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\DB;

class StockHistory extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.stock-history';

    protected static ?string $navigationGroup = 'Stocks';

    protected static ?string $navigationLabel = 'History';

    public function table(Table $table): Table
    {

        $client = false;
        if(auth()->user()->hasRole('Client') || auth()->user()->hasRole('Agent')) {
            $client = true;
        }
        return $table
            ->query(function(){
                $query = Stock::query()->groupBy('stock_id');

                if (auth()->user()->hasRole('Agent')) {
                    $query->whereOriginStationId(Helper::contactListId(auth()->id()));
                }

//        if (auth()->user()->hasRole('Key Account Manager')) {
//            $query->whereIn('client_id', Helper::keyAccClientIds());
//        }

                if (auth()->user()->hasRole('Client')) {
                    $query->where('client_id', Helper::contactListId(auth()->id()));
                }

//        return $query->whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished])
                return $query->whereNotIn('stock_status', ['Unknown JadyStock'])->whereNotIn('stock_id',['79','80','81','88','99','106','110','111',
                    '112','159','192','220','336','337','347','375',
                    '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516'])->orderByDesc('stock_id');

            })
            ->columns([

                TextColumn::make('arrival_date')->searchable()->sortable()->date('d-m-Y')
                    ->label('Arrival Date'),
                TextColumn::make('originStation.station_code')->searchable()->sortable()
                    ->label('Station'),


                TextColumn::make('stock.stock_entry_no')->searchable()->sortable()
                    ->label('Stock ID'),


                TextColumn::make('vessel.vessel_name')->label('Vessel')->searchable()->sortable()->toggleable(),

                TextColumn::make('client.name')->label('Client')->searchable()->sortable()->toggleable()->visible(!auth()->user()->hasRole('Client') && !auth()->user()->hasRole('Agent') ),

                TextColumn::make('stock.vessel_po_no')->label('PO NO.')
                    ->searchable()
//                    ->getStateUsing(function (Stock $record){
//                        $stock_vessel_po = $record->stock->vessel_po_no;
//                        $stock_vessel_po_split = [];
//                        $stock_res_str = array_chunk(explode(",",$stock_vessel_po),2);
//                        foreach( $stock_res_str as $val){
//                            $stock_vessel_po_split[]  = implode(",",$val);
//                        }
//                        $output = implode("<br>",$stock_vessel_po_split);
//                        return $output;
//                    })
                    ->getStateUsing(function (Stock $record) {
                        $stock_vessel_po = $record->stock->vessel_po_no ?? '';
                        if (is_array($stock_vessel_po)) {
                            $stock_vessel_po = implode(",", $stock_vessel_po);
                        }
                        $stock_vessel_po = (string) $stock_vessel_po;
                        $parts = explode(",", $stock_vessel_po);
                        $chunks = array_chunk($parts, 2);
                        $stock_vessel_po_split = [];
                        foreach ($chunks as $val) {
                            $stock_vessel_po_split[] = implode(",", $val);
                        }
                        return implode("<br>", $stock_vessel_po_split);
                    })

                    ->html(),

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
                    if ($record->stock) {
                        return $record->stock->stockDetails->sum('cbm');
                    }
                })->extraAttributes(function (){
                    return [
                        'class' => 'footer-total-cbm',
                    ];
                })->label('CBM')->sortable()->toggleable(),

                TextColumn::make('stock.cargo_value')->suffix(function (Stock $record){
                    $code = $record->stock->currencyName->code ?? ' ';
                    return ' '.$code;
                })->formatStateUsing(function (Stock $record){
                    if ($record->stock) {
                        $cargoValue = number_format((int)$record->stock->cargo_value,'2') ?? ' ';
                        return $cargoValue;
                    }
                })->label('Value')->searchable()->sortable()->default(0)->toggleable(),

                TextColumn::make('transit_no')->label('Transit No')->searchable()->sortable()->toggleable(),

                BadgeColumn::make('stock_status')
                    ->colors([
                        'success',
                        'danger' => fn ($state): bool => $state === StockEntryStatus::SHIPPED,
                        'warning' => fn ($state): bool => $state === [StockEntryStatus::TRANSIT, StockEntryStatus::InProcess, StockStatus::CustomClearance],
                        'primary' => fn ($state): bool => $state === StockEntryStatus::QuoteRequested,
                    ]),
            ])
            ->filters([
                Filter::make('vessel')->label('')->form([
                    Select::make('client_id')
                        ->options(function () {
                            return ContactList::whereIn('group_id', [1])->pluck('name', 'id')->toArray();
                        })
                        ->label('Client')
                        ->searchable()
                        ->columnSpan(1)
                        ->multiple()
                        ->visible(!$client) // Visibility logic
                        ->placeholder('Select')
                        ->reactive()
                        ->afterStateUpdated(function (callable $get, callable $set) {
                            $set('vessel_id', null); // Set vessel_id to null (clear it)
                        }),

                    Select::make('vessel_id')
                        ->reactive()
                        ->options(function (callable $get, callable $set) use($client) {
                            $clientIds = (array)$get('client_id'); // Get the selected client_id
                            if ($client) {
                                return ContactVessel::whereContactListId(Helper::contactListId(auth()->id()))
                                    ->orderBy('vessel_name')
                                    ->pluck('vessel_name', 'id')
                                    ->toArray();
                            }

                            // If client_id is selected, load vessels for the selected client
                            if ($clientIds) {
                                return ContactVessel::whereIn('contact_list_id', $clientIds)
                                    ->get()
                                    ->pluck('vessel_detail', 'id')
                                    ->toArray();
                            } else{
                                return ContactVessel::get()
                                    ->pluck('vessel_detail', 'id')
                                    ->toArray();
                            }

                            // If no client_id is selected, return all vessels
//                        return ContactVessel::all()->pluck('vessel_detail', 'id')->toArray();
                        })
                        ->label('Vessel')
                        ->searchable()
                        ->multiple()
                        ->preload()
                        ->getSearchResultsUsing(function (string $search) {
                            $excludedClientIds = [2233,56,1096,1044,2278,2950,2272,2019,2662,955,1765,2350,2684,2617,2079,1316];
                            $query = ContactVessel::where('vessel_name', 'like', '%' . $search . '%');
                            if (auth()->user()->hasRole('Agent')) {
                                $query->whereNotIn('contact_list_id', $excludedClientIds);
                            }
                            return $query
                                ->get()
                                ->mapWithKeys(function ($vessel) {
                                    return [$vessel->id => $vessel->vessel_detail];
                                })
                                ->toArray();
                        })
                        ->placeholder('Select')
                        ->columnSpan(1),

                    Select::make('origin_station_id')
                        ->options(function (callable $get) {
                            if ($get('vessel_id')) {
                                $stock = Stock::whereIn('vessel_id', $get('vessel_id'))
                                    ->whereNotIn('stock_id', [79, 80, 81, 88, 99, 106, 110, 111, 112, 159, 192, 220, 336, 337, 347, 375, 403, 471, 690, 649, 515, 477, 268, 6, 72, 29, 28, 27, 26, 25, 24, 22, 21, 20, 2, 14, 1516, 1074, 572, 1344, 1267, 845, 844, 694, 686, 484, 472, 460, 459, 372, 356, 345, 334, 333, 332, 331, 330, 267, 200, 189, 187, 177, 165, 145, 144, 143, 142, 141, 5, 1442, 1486, 1515, 1484, 1518, 1423, 1655, 1398, 254, 381, 516, 1221])
                                    ->pluck('origin_station_id')
                                    ->toArray();
                                return ContactList::whereIn('id', array_unique($stock))
                                    ->whereNotNull('station_code')
                                    ->pluck('station_code', 'id')
                                    ->toArray();
                            }
                            return ContactList::whereIn('group_id', [2, 3, 4, 5, 6])
                                ->whereNotNull('station_code')
                                ->pluck('station_code', 'id')
                                ->toArray();
                        })
                        ->label('Station')
                        ->placeholder('Select')
                        ->multiple()
                        ->searchable()
                        ->preload()
                        ->visible(function (){
                            if (auth()->user()->hasRole('Agent')) {
                                return false;
                            }
                            return true;
                        })
                        ->reactive()
                        ->columnSpan(1),
                ])->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when(
                            (array)$data['client_id'],
                            fn (Builder $query): Builder => $query->whereIn('client_id', (array)$data['client_id']),
                        )
                        ->when(
                            $data['vessel_id'],
                            fn (Builder $query): Builder => $query->whereIn('vessel_id',  $data['vessel_id']),
                        )
                        ->when(
                            $data['origin_station_id'],
                            fn (Builder $query): Builder => $query->whereIn('origin_station_id',  $data['origin_station_id']),
                        );
                })->columnSpan(3)->columns(3),
                SelectFilter::make('supplier_id')->options(function () {

                    if (auth()->user()->hasRole('Client')) {
                        $supplier = Stock::whereNotIn('stock_id', [
                            '79','80','81','88','99','106','110','111','112','159','192',
                            '220','336','337','347','375','375','403','407','471','690',
                            '649','515','477','268','6','72','29','28','27','26','25',
                            '24','22','21','20','2','14','1516','1074','572','1344',
                            '1267','845','844','694','686','484','472','460','459','372',
                            '356','345','334','333','332','331','330','267','200','189',
                            '187','177','165','145','144','143','142','141','5','1442',
                            '1486','1515','1484','1518','1423','1655','1398','254','381',
                            '516','1221'
                        ])->whereClientId(Helper::contactListId(auth()->id()))
                            ->pluck('supplier_id')
                            ->toArray();

                        return ContactList::whereGroupId('8')->whereIn('id', $supplier)->pluck('name','id')->toArray();
                    }
                    return ContactList::whereGroupId('8')->pluck('name','id')->toArray();
                })->label('Supplier')->searchable(),
                Filter::make('po_search')
                    ->form([
                        Select::make('vessel_po')
                            ->placeholder('Select')
                            ->options(function () {
                                if (auth()->user()->hasRole('Client')) {
                                    return Stock::whereNotIn('stock_id', [
                                        '79','80','81','88','99','106','110','111','112','159','192',
                                        '220','336','337','347','375','375','403','407','471','690',
                                        '649','515','477','268','6','72','29','28','27','26','25',
                                        '24','22','21','20','2','14','1516','1074','572','1344',
                                        '1267','845','844','694','686','484','472','460','459','372',
                                        '356','345','334','333','332','331','330','267','200','189',
                                        '187','177','165','145','144','143','142','141','5','1442',
                                        '1486','1515','1484','1518','1423','1655','1398','254','381',
                                        '516','1221'
                                    ])->whereClientId(Helper::contactListId(auth()->id()))
                                        ->pluck('vessel_po', 'vessel_po')
                                        ->toArray();
                                }
                                return Stock::whereNotIn('stock_id', [
                                    '79','80','81','88','99','106','110','111','112','159','192',
                                    '220','336','337','347','375','375','403','407','471','690',
                                    '649','515','477','268','6','72','29','28','27','26','25',
                                    '24','22','21','20','2','14','1516','1074','572','1344',
                                    '1267','845','844','694','686','484','472','460','459','372',
                                    '356','345','334','333','332','331','330','267','200','189',
                                    '187','177','165','145','144','143','142','141','5','1442',
                                    '1486','1515','1484','1518','1423','1655','1398','254','381',
                                    '516','1221'
                                ])
                                    ->whereIn('stock_status', [
                                        StockEntryStatus::ONSTOCK,
                                        StockEntryStatus::NEW,
                                        StockEntryStatus::HOLD,
                                        StockEntryStatus::LANDEDGOODS,
                                        StockEntryStatus::TRANSIT,
                                        StockEntryStatus::PENDING,
                                        StockEntryStatus::STORAGE,
                                        StockEntryStatus::InProcess,
                                    ])
                                    ->pluck('vessel_po', 'vessel_po')
                                    ->toArray();
                            })
                            ->label('PO No')
                            ->searchable(),
                    ])
                    ->columnSpan(2)
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['vessel_po'] ?? false, // Check if 'vessel_po' exists and is not empty
                            fn (Builder $query, $vessel_po): Builder => $query->where('vessel_po', 'like', '%' . $vessel_po . '%')
                        );
                    }),
                Filter::make('custom_search_transit')
                    ->form([
                        TextInput::make('transit_no')->label('Transit No'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['transit_no'],
//                            fn (Builder $query, $transit_no): Builder => $query->where('transit_no', 'like', '%'. $transit_no .'%'),
                                function (Builder $query, $transit_no){
                                    $trimmed_transit = preg_replace('/[^0-9]+/', '', $transit_no);
//                                $stock = Stock::where(str_replace('-','','transit_no'),$transit_no)->pluck('id')->toArray();
                                    $stock = DB::table('stocks')->select(DB::Raw("REPLACE(REPLACE(transit_no,' ',''),'-','') as transit"), 'stocks.id')->get();

                                    $stockSearch = collect($stock)->filter(function($value, $key) use($trimmed_transit) {
                                        if (str_contains($value->transit,$trimmed_transit)) {
                                            return true;
                                        }
                                    })->pluck('id')->toArray();

                                    return $query->whereIn('id',$stockSearch);
                                } ,
                            )
                            ;
                    }),
                SelectFilter::make('stock_status')->options(function () {
                    return collect(StockEntryStatus::asSelectArray())->forget([
                        StockEntryStatus::QuoteRequested
                    ]);
                })->label('Status')->multiple(),

//            Filter::make('custom_search')
//                ->form([
////                    TextInput::make('vessel_po')->label('PO No'),
//                    TextInput::make('transit_no')->label('Transit Id'),
//                ])
//                ->query(function (Builder $query, array $data): Builder {
//                    return $query
////                        ->when(
////                            $data['vessel_po'],
////                            fn (Builder $query, $po_no): Builder => $query->where('vessel_po', '=', $po_no),
////                        )
//                        ->when(
//                            $data['transit_no'],
//                            fn (Builder $query, $transit_no): Builder => $query->where('transit_no', '=', $transit_no),
//                        )
//                        ;
//                }),

            ])
            ->filtersLayout(filtersLayout: FiltersLayout::AboveContent)
            ->filtersFormColumns(5)
            ->persistFiltersInSession()
            ->actions([
                \Filament\Tables\Actions\ViewAction::make('view')->slideOver()->form([
                    View::make('livewire.stock.view-stock'),
                ])->size('lg')->modalHeading('Stock History'),
                Action::make('audit')
                    ->label('')
                    ->action(function (Stock $record) {
                        return $this->dispatch('openSlideover', 'audit.stock-audit', [
                            'stock_id' => $record->id, // ✅ Pass stock ID here
                        ]);
                    })
                    ->icon('heroicon-s-book-open')
                    ->button()
                    ->visible(auth()->user()->hasRole('super_admin')),
            ])
            ->headerActions([
                CreateAction::make('create')->label('Create Stock')->url(StockResource::getUrl('create'))->visible(!auth()->user()->hasRole('Client')),
            ]);
    }
}
