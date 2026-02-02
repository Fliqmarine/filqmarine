<?php

namespace App\Filament\Pages;

use App\Enums\ManifestStatus;
use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Exports\StocklistExport;
use App\Filament\Resources\StockResource;
use App\Helpers\Helper;
use App\Models\Audit;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\Manifest;
use App\Models\Stock;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use BezhanSalleh\FilamentShield\Traits\HasFilamentShield;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Carbon\Carbon;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\Layout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use iio\libmergepdf\Merger;
use iio\libmergepdf\Pages;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class StockList extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;


    protected function beforeBooted(): void
    {
        abort_if(!auth()->user()->can('page_StockList'), 403);
    }

    protected function afterBooted(): void
    {

    }

    public static function shouldRegisterNavigation(): bool
    {
        if (auth()->user()->can('page_StockList')) {
            return true;
        }
        return false;
    }

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.stock-list';

    protected static ?string $navigationGroup = 'Stocks';

    protected static ?string $navigationLabel = 'List';

    public $stock90Days, $stockWithoutDocs, $stocks, $isLoading = false;

    public function mount(Request $request)
    {
        $this->stock90Days = $request->get('stock60Days');
        $this->stockWithoutDocs = $request->get('stockWithoutDocs');
        $this->stocks = $request->get('stocks');
    }

    public function table(Table $table): Table
    {
        $client = false;
        $stocks = $this->stocks;
        if(auth()->user()->hasRole('Client') || auth()->user()->hasRole('Agent')) {
            $client = true;
        }
        return $table
            ->query(function () {
                $query = Stock::query();

                if (auth()->user()->hasRole('Agent')) {
                    $query->whereOriginStationId(Helper::contactListId(auth()->id()));
                }

                if (auth()->user()->hasRole('Client')) {
                    $query->whereClientId(Helper::contactListId(auth()->id()))->whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished]);
                }

                if (auth()->user()->hasRole('Client User')) {
                    $query->whereIn('vessel_id', auth()->user()->client_vessel_id)->whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished]);
                }

//        if (auth()->user()->hasRole('Key Account Manager')) {
//            $query->whereIn('client_id', Helper::keyAccClientIds());
//        }

//        if($this->getTableFiltersForm()->getRawState()['stock_status'] === "Shipped" || $this->getTableFiltersForm()->getRawState()['stock_status'] === "Delivered"){
//            dd('test');
//            $query->whereIn('stock_status', [StockEntryStatus::SHIPPED, StockEntryStatus::Finished])->whereNotIn('stock_status', [StockEntryStatus::QuoteRequested]);
//        }else{
//            $query->whereNotIn('stock_status', [StockEntryStatus::QuoteRequested, StockEntryStatus::SHIPPED, StockEntryStatus::Finished]);
//        }

                return $query->whereNotIn('stock_id',['79','80','81','88','99','106','110','111',
                    '112','159','192','220','336','337','347','375',
                    '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])->whereIn('stock_status', [
                    StockEntryStatus::ONSTOCK,
                    StockEntryStatus::NEW,
                    StockEntryStatus::HOLD,
                    StockEntryStatus::LANDEDGOODS,
                    StockEntryStatus::TRANSIT,
                    StockEntryStatus::PENDING,
                    StockEntryStatus::STORAGE,
                    StockEntryStatus::InProcess,
                ])->orderByDesc('origin_station_id');
            })
            ->headerActions([
                CreateAction::make('create')->label('Create Stock')->url(StockResource::getUrl('create'))->visible(!auth()->user()->hasRole('Client')),
            ])
            ->contentFooter(function () {
                $data = [
                    'selectedRec' => $this->getPage()
                ];
                return view('tables.stock-list-footer', $data);
            })
            ->filters([
//            SelectFilter::make('client_id')->options(function () {
//                return ContactList::whereIn('group_id', [1])->pluck('name','id')->toArray();
//            })->label('Client')->searchable()->columnSpan(2)->visible(!$client)
//                ->placeholder('Select'),


                Filter::make('vessel')->label('')->form([
                    Select::make('client_id')
                        ->options(function () {
                            return ContactList::whereIn('group_id', [1])->pluck('name', 'id')->toArray();
                        })
                        ->reactive()
                        ->afterStateUpdated(function (callable $get, callable $set) {
                            $set('vessel_id', null);
//                        dd($get('vessels_id'));
                        })
                        ->label('Client')
                        ->searchable()
                        ->multiple()
                        ->columnSpan(2)
                        ->visible(!$client) // Visibility logic
                        ->placeholder('Select'),

                    Select::make('vessel_id')
                        ->reactive()
                        ->options(function (callable $get, callable $set) use($client) {
                            $activeVessels = Stock::whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished])->groupBy('vessel_id')->whereNotIn('stock_id',['79','80','81','88','99','106','110','111',
                                '112','159','192','220','336','337','347','375',
                                '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])->pluck('vessel_id')->toArray();
                            $clientIds = (array)$get('client_id'); // Get the selected client_id
                            if ($client) {
                                return ContactVessel::whereContactListId(Helper::contactListId(auth()->id()))
                                    ->whereIn('id',$activeVessels)
                                    ->orderBy('vessel_name')
                                    ->pluck('vessel_name', 'id')
                                    ->toArray();
                            }

                            // If client_id is selected, load vessels for the selected client
                            if ($clientIds) {
                                return ContactVessel::whereIn('contact_list_id', $clientIds)
                                    ->whereIn('id',$activeVessels)
                                    ->get()
                                    ->pluck('vessel_detail', 'id')
                                    ->toArray();
                            } else{
                                return ContactVessel::whereIn('id',$activeVessels)
                                    ->get()
                                    ->pluck('vessel_detail', 'id')
                                    ->toArray();
                            }

                            // If no client_id is selected, return all vessels
//                        return ContactVessel::whereIn('id',$activeVessels)->get()->pluck('vessel_detail', 'id')->toArray();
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
                        ->columnSpan(2),

                    Select::make('origin_station_id')
                        ->options(function (callable $get) {
                            if ($get('vessel_id')) {
                                $stock = Stock::whereIn('vessel_id', $get('vessel_id'))
                                    ->whereNotIn('stock_id', [79, 80, 81, 88, 99, 106, 110, 111, 112, 159, 192, 220, 336, 337, 347, 375, 403, 471, 690, 649, 515, 477, 268, 6, 72, 29, 28, 27, 26, 25, 24, 22, 21, 20, 2, 14, 1516, 1074, 572, 1344, 1267, 845, 844, 694, 686, 484, 472, 460, 459, 372, 356, 345, 334, 333, 332, 331, 330, 267, 200, 189, 187, 177, 165, 145, 144, 143, 142, 141, 5, 1442, 1486, 1515, 1484, 1518, 1423, 1655, 1398, 254, 381, 516, 1221])
                                    ->whereNotIn('stock_status', ['Delivered'])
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
                    $stock_id = [];
                    if($data['vessel_id']) {
                        $stock_id = Stock::whereIn('vessel_id', $data['vessel_id'])
                            ->whereNotIn('stock_id',['79','80','81','88','99','106','110','111',
                                '112','159','192','220','336','337','347','375',
                                '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])->whereIn('stock_status', [
                                StockEntryStatus::ONSTOCK,
                                StockEntryStatus::NEW,
                                StockEntryStatus::HOLD,
                                StockEntryStatus::LANDEDGOODS,
                                StockEntryStatus::TRANSIT,
                                StockEntryStatus::PENDING,
                                StockEntryStatus::STORAGE,
                                StockEntryStatus::InProcess,
                            ])
                            ->pluck('id')
                            ->toArray();
                    }
                    return $query
                        ->when(
                            (array)$data['client_id'],
                            fn (Builder $query): Builder => $query->whereIn('client_id', (array)$data['client_id']),
                        )
                        ->when(
                            $data['vessel_id'] ?? null,
                            fn (Builder $query) => $query->whereIn('vessel_id', (array) $data['vessel_id']),
                        )
                        ->when(
                            $stock_id,
                            fn (Builder $query) => $query->whereIn('id', $stock_id),
                        )
                        ->when(
                            $data['origin_station_id'],
                            fn (Builder $query): Builder => $query->whereIn('origin_station_id',  $data['origin_station_id']),
                        );
                })->columnSpan(5)->columns(5),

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
                        ])->whereClientId(Helper::contactListId(auth()->id()))->whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished])
                            ->pluck('supplier_id')
                            ->toArray();

                        return ContactList::whereGroupId('8')->whereIn('id', $supplier)->pluck('name','id')->toArray();
                    }
                    return ContactList::whereGroupId('8')->pluck('name','id')->toArray();
                })->label('Supplier')->multiple()->searchable()->columnSpan(2),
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
                                    ])->whereClientId(Helper::contactListId(auth()->id()))->whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished])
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

                Filter::make('custom_search')
                    ->form([
                        TextInput::make('transit_no')->label('Transit No'),
                    ])->columnSpan(1)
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
//                return collect(StockEntryStatus::asSelectArray())->forget([
//                    StockEntryStatus::QuoteRequested,StockEntryStatus::Finished
//                ])->put('Delivered', 'Delivered');
                    return collect(StockEntryStatus::asSelectArray())->forget([
                        StockEntryStatus::QuoteRequested,
                        StockEntryStatus::Finished,
                        StockEntryStatus::Received,
                    ]);
                })->multiple()->label('Status')->default(function () use($stocks){
                    if($stocks){
                        return [StockEntryStatus::ONSTOCK];
                    }
                    return [];
                })->query(function (Builder $query, array $data): Builder {
                    return $query->when(
                        $data['values'], // Check if 'stock_status' exists and is not empty
                        fn (Builder $query, $stock_status): Builder => $query->whereIn('stock_status', (array)$stock_status)
                    );
                })->columnSpan(2),
                Filter::make('stock_90_days')->label('Stocks 30+ days')->query(function (Builder $query, array $data): Builder {
                    $days90 = Carbon::now()->subDays(30)->format('Y-m-d H:i:s');
                    $stocks90Count = Stock::whereIn('stock_status', [StockEntryStatus::ONSTOCK])
                        ->where('created_at', '<', $days90)->whereNotIn('stock_id',['79','80','81','88','99','106','110','111',
                            '112','159','192','220','336','337','347','375',
                            '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])->groupBy('stock_id')->get()->pluck('stock_id')->toArray();
                    return $query->whereIn('stock_id', $stocks90Count);
                })->default($this->stock90Days),
                Filter::make('cargos_without_docs')->label('Cargos Without Supplier Docs')->query(function (Builder $query, array $data): Builder {
                    $stocksMedia = Media::whereModelType('App\Models\StockEntry')->whereCollectionName('stock_documents')
                        ->groupBy('model_id')->get()->pluck('model_id')->toArray();
                    if((auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin'))) {
                        $stocksMediaCount = Stock::whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished])
                            ->whereIn('stock_id', $stocksMedia)->whereNotIn('stock_status',[StockEntryStatus::QuoteRequested])->whereNotIn('stock_id', ['79','80','81','88','99','106','110','111',
                                '112','159','192','220','336','337','347','375',
                                '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])
                            ->groupBy('stock_id')->get()->pluck('stock_id')->toArray();
                    }else {
                        $stocksMediaCount = Stock::whereClientId(Helper::contactListId(auth()->id()))->whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished])
                            ->whereIn('stock_id', $stocksMedia)->whereNotIn('stock_id', ['79','80','81','88','99','106','110','111',
                                '112','159','192','220','336','337','347','375',
                                '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])->whereNotIn('stock_status',[StockEntryStatus::QuoteRequested])
                            ->groupBy('stock_id')->get()->pluck('stock_id')->toArray();
                    }
                    return $query->whereNotIn('stock_id', $stocksMediaCount);
                })->default($this->stockWithoutDocs),
                Filter::make('dg_search')
                    ->form([
                        Checkbox::make('dg_good')->label('DG')->default(false),
                    ])
                    ->columnSpan(1)
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['dg_good'] ?? false,
                            function (Builder $query) {
                                $dgStockEntryIds = DB::table('stock_entry_details')
                                    ->where('dg', true)
                                    ->pluck('stock_entry_id')
                                    ->toArray();

                                return $query->whereIn('stock_id', $dgStockEntryIds);
                            }
                        );
                    })
        ])
            ->filtersLayout(filtersLayout: FiltersLayout::AboveContent)
            ->filtersFormColumns(9)
            ->bulkActions([
                BulkAction::make('Create Quote')->label('Create Quote')->action(function (Collection $records)  {
                    $isCreate = 0;
                    $alertMsg = '';
                    $selectedRow = $records;
                    $delivered = $records->where('stock_status','Delivered')->pluck('id')->toArray();
                    if(count($delivered) > 0){

                        Notification::make()
                            ->title('Uncheck delivered stocks')
                            ->danger()
                            ->send();
                    }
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

                        Notification::make()
                            ->title($alertMsg)
                            ->danger()
                            ->send();
                    }
                })
                    ->visible(function (){
                        if (auth()->user()->hasRole('Agent')) {
                            return false;
                        }
                        return true;
                    }),
                BulkAction::make('Create Manifest')->label('Create Manifest')->action(function (Collection $records)  {
                    $isCreate = 0;
                    $alertMsg = '';
                    $selectedRow = $records;
                    $delivered = $records->where('stock_status','Delivered')->pluck('id')->toArray();
                    if(count($delivered) > 0){

                        Notification::make()
                            ->title('Uncheck delivered stocks')
                            ->danger()
                            ->send();
                    }
                    if ($records->count() > 0) {
                        $stationCount = $records->groupBy('origin_station_id')->count();
                        if ($stationCount == 1){
                            $stockCheck = $records->whereNotIn('stock_status', [StockEntryStatus::ONSTOCK, StockEntryStatus::PENDING, StockEntryStatus::LANDEDGOODS, StockEntryStatus::STORAGE])->count();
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
                        $this->isLoading = true;
                        $this->dispatch("openModal", "manifest.create", ['selectedStock' => $selectedRow]);
                    } else {

                        Notification::make()
                            ->title($alertMsg)
                            ->danger()
                            ->send();
                    }
                })->visible(Auth::user()->hasRole('super_admin') || Auth::user()->hasRole('Key Account Manager')),
                BulkAction::make('Copy')->action(function (Collection $records)  {

                    $selectedRow = $records;
                    $delivered = $records->where('stock_status','Delivered')->pluck('id')->toArray();
                    if(count($delivered) > 0){

                        Notification::make()
                            ->title('Uncheck delivered stocks')
                            ->danger()
                            ->send();
                    }
                    $stockIds = $records->pluck('stock_id')->toArray();
                    $package = StockEntry::whereIn('id', $stockIds)->sum('no_of_pieces');
                    $weight = StockEntry::whereIn('id', $stockIds)->sum('total_weight');
                    $cbm = StockEntryDetail::whereIn('stock_entry_id', $stockIds)->sum('cbm');
                    $cw_air = StockEntryDetail::whereIn('stock_entry_id', $stockIds)->sum('cw_air');
                    $stock_weight = StockEntryDetail::whereIn('stock_entry_id', $stockIds)->sum('weight');
                    $cargo_value = StockEntry::whereIn('id', $stockIds)->get()->sum(function ($stockEntry) {
                        return (float)$stockEntry->usdValue();
                    });

                    if ($selectedRow->count() > 0) {
                        $header = ["Hub","Vessel", "Supplier", "Po Number","Pieces", "Weight", "Volume Weight", "CBM", "Value","Currency","Dimension","DG"];

                        $html = '<table class="mso-table-dir:bidi filament-tables-table w-full text-left rtl:text-right divide-y table-auto" style="width: fit-content; border-collapse: collapse"><thead>';

                        $html .= '<tr>';
                        foreach ($header as $key => $value) {
                            $html .= '<th class="filament-tables-header-cell p-0" style="font-size: 14px; padding: 5px; text-transform: capitalize; border: 1px solid black; border-collapse: collapse">'.$value.'</th>';
                        }
                        $html .= '</tr>';
                        $html .= '</thead><tbody>';
                        foreach ($selectedRow as $key => $row) {
                            $dimension = [];
                            $stock_entries = StockEntry::find($row->stock_id);
                            $stock_weight = StockEntryDetail::where('stock_entry_id', $row->stock_id)->sum('weight');
                            $stock_cw = StockEntryDetail::where('stock_entry_id', $row->stock_id)->sum('cw_air');
                            $stock_cbm = StockEntryDetail::where('stock_entry_id', $row->stock_id)->sum('cbm');
                            $stock_details = StockEntryDetail::where('stock_entry_id', $row->stock_id)->get();
                            $stock_cargo_value = $stock_entries->usdValue();
                            $dgCount = StockEntryDetail::where('stock_entry_id', $row->stock_id)->where('dg','1')->count();
                            $dg = $dgCount > 0 ? '💀' : 'N';
                            foreach ($stock_details as $stock_detail){
                                $dimension[] = $stock_detail->length.' X '.$stock_detail->width.' X '.$stock_detail->height.' ('.$stock_detail->pieces.')';
                            }
                            $hub =   $row->originStation->station_code ?? '-';
                            $html .= '<tr>';
                            $html .= '<td style="font-size: 14px; padding: 5px; border: 1px solid black; border-collapse: collapse">'.$hub.'</td>';
                            $html .= '<td style="font-size: 14px; padding: 5px; border: 1px solid black; border-collapse: collapse">'.$stock_entries->vesselName->vessel_name.'</td>';
                            $html .= '<td style="font-size: 14px; padding: 5px; border: 1px solid black; border-collapse: collapse">'.$stock_entries->supplierName->name ?? '-' .'</td>';
                            $html .= '<td style="font-size: 14px; padding: 5px; border: 1px solid black; border-collapse: collapse">'.$stock_entries->vessel_po_no.'</td>';
                            $html .= '<td style="font-size: 14px; padding: 5px; border: 1px solid black; border-collapse: collapse">'.$stock_entries->no_of_pieces .'</td>';
                            $html .= '<td style="font-size: 14px; padding: 5px; border: 1px solid black; border-collapse: collapse">'.number_format($stock_weight,2).'</td>';
                            $html .= '<td style="font-size: 14px; padding: 5px; border: 1px solid black; border-collapse: collapse">'.number_format($stock_cw,2).'</td>';
                            $html .= '<td style="font-size: 14px; padding: 5px; border: 1px solid black; border-collapse: collapse">'.number_format($stock_cbm,3).'</td>';
                            $html .= '<td style="font-size: 14px; padding: 5px; border: 1px solid black; border-collapse: collapse">'.number_format((float)$stock_entries->cargo_value,2) ?? '0.00'.'</td>';
//                        $html .= '<td style="font-size: 14px; padding: 5px">'.ucfirst($stock_entries->currencyName->code ?? '-').'</td>';
                            $html .= '<td style="font-size: 14px; padding: 5px; border: 1px solid black; border-collapse: collapse">'.ucfirst($stock_entries->currencyName->code).'</td>';
                            $html .= '<td style="font-size: 14px; padding: 5px; border: 1px solid black; border-collapse: collapse">'.implode('<br>',$dimension).'</td>';
                            $html .= '<td style="font-size: 14px; padding: 5px; border: 1px solid black; border-collapse: collapse">' . $dg . '</td>';

                            $html .= '</tr>';
                        }
                        $html .= '</tbody></table><br>';

                        $html .= '<div style="background: white"><strong style="border: none">Total Packages: </strong> '.number_format($package,2).'</div>';
                        $html .= '<div style="background: white"><strong style="border: none">Total Weight: </strong> '.number_format($weight,2).'</div>';
                        $html .= '<div style="background: white"><strong style="border: none">Total Volume Weight: </strong> '.number_format($cw_air,2).'</div>';
                        $html .= '<div style="background: white"><strong style="border: none">Total CBM: </strong> '.number_format($cbm,3).'</div>';
                        $html .= '<div style="background: white"><strong style="border: none">Total Value: </strong> '.number_format($cargo_value,2).'  USD</div><br>';


                        $this->dispatch('copyClipBoardSelected',['newName' => $html]);
                    }

                })
                    ->visible(function (){
                        if (auth()->user()->hasRole('Agent')) {
                            return false;
                        }
                        return true;
                    }),
                BulkAction::make('export')->action(function (Collection $records){
                    $stockIds = $records->pluck('id')->toArray();
                    return Excel::download(new StocklistExport($stockIds), 'stocklist-export.xlsx',);
                })
                    ->visible(function (){
                        if (auth()->user()->hasRole('Agent')) {
                            return true;
                        }
                        return true;
                    }),
                BulkAction::make('export_pdf')->label('Export pdf')->action(function (Collection $records)  {
                    $isExport = 0;
                    $alertMsg = '';
                    $selectedRow = $records;
                    $clients = $records->pluck('client_id')->toArray();
                    $client = array_unique($clients);
                    if ($records->count() > 0) {
                        if(count($client) == 1){
                            $isExport = 1;
                        } else {
                            $alertMsg = 'Please select same client';
                        }
                    } else {
                        $alertMsg = 'You did not select any stocks';
                    }

                    if ($isExport == 1){
                        return redirect()->route('stocklist-pdf', ['client_id'=> implode(',',$client), 'stockIds' => implode(',',$records->pluck('id')->toArray())]);
                    } else {

                        Notification::make()
                            ->title($alertMsg)
                            ->danger()
                            ->send();
                    }
                })
                    ->visible(function (){
                        if (auth()->user()->hasRole('Agent')) {
                            return false;
                        }
                        return true;
                    }),
                BulkAction::make('download_doc')
                    ->label('Download Doc')
                    ->color('success')
//                    ->action(function (Collection $records) {
//                        try {
//                            $merger = new Merger();
//                            $pdfFound = false;
//                            $skipped = 0;
//                            foreach ($records as $record) {
//                                $stockEntry = StockEntry::where('id', $record->stock_id)->first();
//                                if (! $stockEntry) {
//                                    continue;
//                                }
//                                $mediaItems = $stockEntry->getMedia('stock_documents');
//                                foreach ($mediaItems as $media) {
//                                    if ($media->mime_type !== 'application/pdf') {
//                                        continue;
//                                    }
//                                    $pdfPath = $media->getPath();
//                                    if (! file_exists($pdfPath)) {
//                                        continue;
//                                    }
//                                    try {
//                                        $merger->addFile($pdfPath);
//                                        $pdfFound = true;
//                                    } catch (\Throwable $e) {
//                                        $skipped++;
//                                        logger()->warning('Skipped unreadable PDF', [
//                                            'path'  => $pdfPath,
//                                            'error' => $e->getMessage(),
//                                        ]);
//                                        continue;
//                                    }
//                                }
//                            }
//                            if (! $pdfFound) {
//                                Notification::make()
//                                    ->title('No readable PDF documents found')
//                                    ->warning()
//                                    ->send();
//                                return;
//                            }
//                            $mergedPdf = $merger->merge();
//                            if ($skipped > 0) {
//                                Notification::make()
//                                    ->title('Some PDFs were skipped')
//                                    ->body("{$skipped} document(s) could not be merged because they are protected or unsupported.")
//                                    ->warning()
//                                    ->send();
//                            }
//                            return response()->streamDownload(
//                                fn () => print($mergedPdf),
//                                'combined-documents.pdf',
//                                ['Content-Type' => 'application/pdf']
//                            );
//                        } catch (\Throwable $e) {
//                            logger()->error('PDF merge failed', [
//                                'error' => $e->getMessage(),
//                                'trace' => $e->getTraceAsString(),
//                            ]);
//                            Notification::make()
//                                ->title('Oops! Something went wrong')
//                                ->body('We were unable to generate the document. Please try again or contact support.')
//                                ->danger()
//                                ->send();
//                            return;
//                        }
//                    })
                    ->action(function (Collection $records) {
                        try {
                            $merger = new Merger();

                            $pdfFound = false;
                            $skippedCount = 0;
                            $skippedStockNos = [];

                            foreach ($records as $record) {

                                $stockEntry = StockEntry::where('id', $record->stock_id)->first();
                                if (! $stockEntry) {
                                    continue;
                                }

                                $mediaItems = $stockEntry->getMedia('stock_documents');

                                foreach ($mediaItems as $media) {

                                    if ($media->mime_type !== 'application/pdf') {
                                        continue;
                                    }

                                    $pdfPath = $media->getPath();

                                    if (! file_exists($pdfPath)) {
                                        continue;
                                    }

                                    try {
                                        // Validate & add PDF
                                        $merger->addFile($pdfPath);
                                        $pdfFound = true;

                                    } catch (\Throwable $e) {

                                        $skippedCount++;
                                        $skippedStockNos[] = $stockEntry->stock_entry_no;

                                        logger()->warning('Skipped unreadable PDF', [
                                            'stock_entry_no' => $stockEntry->stock_entry_no,
                                            'path'           => $pdfPath,
                                            'error'          => $e->getMessage(),
                                        ]);

                                        continue;
                                    }
                                }
                            }

                            if (! $pdfFound) {
                                Notification::make()
                                    ->title('No readable PDF documents found')
                                    ->warning()
                                    ->send();
                                return;
                            }

                            // Remove duplicate stock numbers
                            $skippedStockNos = array_unique($skippedStockNos);

                            // Merge PDFs
                            $mergedPdf = $merger->merge();

                            // Save file (Filament-safe)
                            $fileName = 'combined-documents.pdf';
                            $directory = storage_path('app/temp');

                            if (! is_dir($directory)) {
                                mkdir($directory, 0755, true);
                            }

                            $filePath = $directory . '/' . $fileName;
                            file_put_contents($filePath, $mergedPdf);

                            // Show skipped stock entry numbers
                            if ($skippedCount > 0) {
                                Notification::make()
                                    ->title('Some PDFs were skipped')
                                    ->body(
                                        'Corrupted or protected PDFs were skipped for Stock No(s): ' .
                                        implode(', ', $skippedStockNos)
                                    )
                                    ->warning()
                                    ->send();
                            }

                            return response()->download($filePath)->deleteFileAfterSend(true);

                        } catch (\Throwable $e) {

                            logger()->error('PDF merge failed', [
                                'error' => $e->getMessage(),
                                'trace' => $e->getTraceAsString(),
                            ]);

                            Notification::make()
                                ->title('Oops! Something went wrong')
                                ->body('We were unable to generate the document. Please try again or contact support.')
                                ->danger()
                                ->send();

                            return;
                        }
                    })

                    ->visible(function (){
                        if (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager')) {
                            return true;
                        }
                        return false;
                    }),

//                BulkAction::make('export_new_pdf')->label('Export New pdf')->action(function (Collection $records)  {
//                    $isExport = 0;
//                    $alertMsg = '';
//                    $clients = $records->pluck('client_id')->toArray();
//                    $client = array_unique($clients);
//                    if ($records->count() > 0) {
//                        if(count($client) == 1){
//                            $isExport = 1;
//                        } else {
//                            $alertMsg = 'Please select same client';
//                        }
//                    } else {
//                        $alertMsg = 'You did not select any stocks';
//                    }
//
//                    if ($isExport == 1){
//                        return redirect()->route('stocklist-new-pdf', ['client_id'=> implode(',',$client), 'stockIds' => implode(',',$records->pluck('id')->toArray())]);
//                    } else {
//
//                        Notification::make()
//                            ->title($alertMsg)
//                            ->danger()
//                            ->send();
//                    }
//                }),
//            FilamentExportBulkAction::make('export')->disablePreview()->disableAdditionalColumns()
            ])
            ->paginationPageOptions([10, 15, 20])
            ->persistFiltersInSession()
            ->columns([
            TextColumn::make('originStation.station_code')->searchable()
                ->label('Station')->extraAttributes(function (Stock $record){
                    $classStatus = '';
                    $dgSum = ($record->stock->stockDetails)->sum('dg');
                    if($record->stock_status == StockEntryStatus::LANDEDGOODS){
                        $classStatus = 'stock-status-color';
                    }
                    if($dgSum > 0){
                        $classStatus = 'stock-dg-color';
                    }
                    return [
                        'class' => $classStatus,
                    ];
                }),

            ViewColumn::make('charges')->label('')->view('tables.columns.stock-charges')->hidden(auth()->user()->hasRole('Client')),

            TextColumn::make('stock.stock_entry_no')->searchable()
                ->label('Stock ID')
                ->openUrlInNewTab()
                ->action(function (Stock $record) {
                    if(Auth::user()->hasRole('super_admin') || Auth::user()->hasRole('Key Account Manager') || Auth::user()->hasRole('Agent')) {
                        return redirect(StockResource::getUrl('view', [$record->stock_id]));
                    }
//                    if (Auth::user()->hasRole('Agent')) {
//                        return;
//                    }
                    else{
                        return $this->dispatch('openSlideover','client.stock-detail',['stock_id' => $record->id]);
                    }
                }),

//            TextColumn::make('stock.stock_entry_no')->searchable()
//                ->label('Stock ID')
//                ->action(function (Stock $record) {
//                    return $this->dispatch('openSlideover','p-o-detail',['stock_id' => $record->id]);
//                })->visible(Auth::user()->hasRole('Client') || Auth::user()->hasRole('Client User')),


            ViewColumn::make('id')->label('')->view('tables.columns.stock-mode-arrival'),

            TextColumn::make('stock_status')->label('Stock Status')
                ->tooltip(function (Stock $record) {
                    if(($record->stock_status == StockEntryStatus::TRANSIT || $record->stock_status == StockEntryStatus::InProcess || $record->stock_status == 'Received' || $record->stock_status == 'Clearance In Progress') && $record->manifest_id){
                        return optional($record->manifest)->manifest_code;
                    }
                })
                ->getStateUsing(function (Stock $record) {
                    $bgColor = 'bg-green-500';
                    $status = ($record->stock_status == 'Received' || $record->stock_status == 'Clearance In Progress') ? StockEntryStatus::TRANSIT : $record->stock_status;
                    if($record->stock_status == StockEntryStatus::NEW){
                        $bgColor = 'bg-yellow-500';
                    }
                    if($record->stock_status == StockEntryStatus::TRANSIT || $record->stock_status == 'Received' || $record->stock_status == 'Clearance In Progress'){
                        $bgColor = 'bg-orange-500';
                    }
                    if($record->stock_status == StockEntryStatus::PENDING){
                        $bgColor = 'bg-purple-500';
                    }
                    if($record->stock_status == StockEntryStatus::InProcess){
                        $bgColor = 'bg-pink-500';
                    }
                    if($record->stock_status == StockEntryStatus::LANDEDGOODS){
                        $bgColor = 'bg-sky-500';
                    }
                    if($record->stock_status == StockEntryStatus::STORAGE || $record->stock_status == StockEntryStatus::HOLD ){
                        $bgColor = 'bg-brown-500';
                    }
                    $res = '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white '.$bgColor.' whitespace-pre">
            '.$status.'
        </span> ';

                    return $res;
                })->html()->searchable(),
            TextColumn::make('arrival_date')->label('Arrival Date')->date('d-m-Y')
                ->searchable(),

            TextColumn::make('client.name')->label('Client')->searchable()->toggleable()->visible(!auth()->user()->hasRole('Client') && !auth()->user()->hasRole('Agent') )
                ->action(function (Stock $record) {
                    return $this->dispatch('openSlideover','client.stock-detail',['stock_id' => $record->id]);
                }),
            TextColumn::make('vessel.vessel_name')
                ->label('Vessel')
                ->searchable()
                ->toggleable()
                ->sortable(),

            TextColumn::make('shipment')->label('Manifest')->getStateUsing(function (Stock $record) {
                $vesselStr = (string) $record->vessel_id;
                $vesselInt = (int) $record->vessel_id;
                if($record->manifest_id) {
                    $manifests = Manifest::whereStatus(ManifestStatus::ManifestCreated)->whereId($record->manifest_id)->whereJsonContains('vessel_id', $vesselStr)->orWhereJsonContains('vessel_id', $vesselInt)->first();
                    return $manifests->manifest_code ?? '';
                }
                return '';
            })->tooltip(function (Stock $record) {
                $vesselStr = (string) $record->vessel_id;
                $vesselInt = (int) $record->vessel_id;
                if($record->manifest_id) {
                    $manifests = Manifest::whereStatus(ManifestStatus::ManifestCreated)->whereId($record->manifest_id)->whereJsonContains('vessel_id', $vesselStr)->orWhereJsonContains('vessel_id', $vesselInt)->first();
                    return $manifests->manifest_code ?? '';
                }
                return '';
            })->html(),

            TextColumn::make('supplier.name')->label('Supplier')->searchable()->toggleable(),

                TextColumn::make('stock.vessel_po_no')
                    ->label('PO NO.')
                    ->getStateUsing(function (Stock $record) {
                        $stock_vessel_po = $record->stock->vessel_po_no;
                        $stock_vessel_po_split = [];

                        $stock_res_str = array_chunk(explode(",", $stock_vessel_po), 2);
                        foreach ($stock_res_str as $val) {
                            $cleanString = $val ? array_map(function ($item) {
                                return mb_convert_encoding($item, 'UTF-8', 'auto');
                            }, $val) : [];

                            $stock_vessel_po_split[] = implode(",", $cleanString);
                        }

                        return implode("<br>", $stock_vessel_po_split);
                    })
                    ->html()
                    ->searchable()
                    ->wrap(),



        TextColumn::make('stock.no_of_pieces')->label('Pieces')->searchable()->toggleable()
                ->formatStateUsing(function (Stock $record){
                    if ($record->stock) {
                        return $record->stock->stockDetails->sum('pieces');
                    }
                })
            ->extraAttributes(function (){
                return [
                    'class' => 'footer-total-pieces',
                ];
            })
                ->default(0),

            TextColumn::make('stock.total_weight')->label('Weight (KGS)')->toggleable()
                ->formatStateUsing(function (Stock $record){
                    if ($record->stock) {
                        return $record->stock->stockDetails->sum('weight');
                    }
                })
                ->extraAttributes(function (){
                    return [
                        'class' => 'footer-total-weight',
                    ];
                })
                ->searchable()->default(0),

            TextColumn::make('cbm')->getStateUsing(function (Stock $record){
                if ($record->stock) {
                    return $record->stock->stockDetails->sum('cbm');
                }
            })->extraAttributes(function (){
                return [
                    'class' => 'footer-total-cbm',
                ];
            })->label('CBM')->toggleable(),

            TextColumn::make('stock.cargo_value')->suffix(function (Stock $record){
                if ($record->stock) {
                    $code = $record->stock->currencyName->code ?? ' ';
                    return ' ' . $code;
                }
            })->formatStateUsing(function (Stock $record){
                if ($record->stock) {
                    $cargoValue = $record->stock->cargo_value ? number_format((int)$record->stock->cargo_value,2) : '';
                    return $cargoValue;
                }
            })->label('Value')->searchable()->default(0)->toggleable(),

            TextColumn::make('transit_no')->label('Transit No')->searchable()->toggleable(),
            TextColumn::make('manifest_created')->getStateUsing(function (Stock $record) {
                if ($record->manifest_id) {
                    return optional($record->manifest)->manifest_code;
                }
                return '';
            })->action(function (Stock $record) {
                if ($record->manifest_id) {
                    if((auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin'))) {
                        return $this->dispatch('openModal', component: 'manifest.view', arguments: ['manifestId' => $record->manifest_id]);
                    }else{
                        return $this->dispatch('openSlideover', 'client.manifest-detail', ['manifest_id' => $record->manifest_id]);
                    }
                }
                return StockList::getUrl();
            })->extraAttributes(function (Stock $record){
                $classStatus = '';
                if($record->manifest_id and $record->manifest){
                    $classStatus = 'stock-status-yellow';
                }
                return [
                    'class' => $classStatus,
                ];
            }),
            IconColumn::make('stock.pickup_status')
                ->label('Pickup')
                ->boolean(),

//            TextColumn::make('stock.eu_reference')->label('Cust. Ref')->searchable(),

//            TextColumn::make('arrival_date')->searchable()->date('d-m-Y')
//                ->label('Arrival Date'),

            ViewColumn::make('docs')->view('tables.columns.stock-documents'),
            ViewColumn::make('imgs')->view('tables.columns.stock-images'),
        ])
            ->actions([
                Action::make('audit')
                    ->label('')
                    ->action(function (Stock $record) {
                        return $this->dispatch('openSlideover', 'audit.stock-audit', [
                            'stock_id' => $record->id, // ✅ Pass stock ID here
                        ]);
                    })
                    ->icon('heroicon-s-book-open')
                    ->button()
                ->visible(auth()->user()->hasRole('super_admin'))
            ]);
    }
    protected function applySearchToTableQuery(Builder $query): Builder
    {
//        if($this->getTableFiltersForm()->getRawState()['stock_status'] === "Shipped" || $this->getTableFiltersForm()->getRawState()['stock_status'] === "Delivered"){
//            $query->whereIn('stock_status', [StockEntryStatus::SHIPPED, StockEntryStatus::Finished])->whereNotIn('stock_status', [StockEntryStatus::QuoteRequested]);
//        }

        if (filled($searchQuery = $this->getTableSearch())) {
            $query->where(function (Builder $query) use ($searchQuery) {
                $query->whereRelation('originStation','station_code', 'like', '%' . $searchQuery . '%')
                    ->orWhereRelation('stock','stock_entry_no', 'like', '%' . $searchQuery . '%')
                    ->orWhere('stock_status', 'like', '%' . $searchQuery . '%')
                    ->orWhereRelation('client','name', 'like', '%' . $searchQuery . '%')
                    ->orWhereRelation('vessel','vessel_name', 'like', '%' . $searchQuery . '%')
                    ->orWhereRelation('supplier','name', 'like', '%' . $searchQuery . '%')
                    ->orWhereRelation('stock','vessel_po_no', 'like', '%' . $searchQuery . '%')
                    ->orWhereRelation('stock','cargo_value', 'like', '%' . $searchQuery . '%')
                    ->orWhere('transit_no', 'like', '%' . $searchQuery . '%');
            });
        }
        return $query;
    }


//    public function resolvePage()
//    {
//        return request()->query(data_get($this->queryString, 'page.as', 'page'), $this->page);
//    }


    protected function getTableActions(): array
    {
        return [
//            EditAction::make('edit')->url(fn (Stock $record): string => StockResource::getUrl('edit', [$record->stock_id])),
//            Action::make('view')->icon('heroicon-o-eye')->url(fn (Stock $record): string => StockResource::getUrl('view', [$record->stock_id])),
//            Action::make('view')->label(function (Stock $record) {
//                if ($record->stock_status == StockEntryStatus::InProcess) {
//                    return optional($record->manifest)->manifest_code;
//                    }
//                    return '';
//                })->action(function (Stock $record) {
//                if ($record->stock_status == StockEntryStatus::InProcess) {
//                    return $this->dispatch('openModal', component: 'manifest.view', arguments: ['manifestId' => $record->manifest_id]);
//                }
//                return StockList::getUrl();
//            })
//                ->visible(function (Stock $record) {
//                    if ($record->stock_status == StockEntryStatus::InProcess) {
//                        return true;
//                    }
//                    return false;
//                }),

        ];
    }

    protected function paginateTableQuery(Builder $query): Paginator
    {
        return $query->fastPaginate(($this->getTableRecordsPerPage() === 'all') ? $query->count() : $this->getTableRecordsPerPage());
    }
}
