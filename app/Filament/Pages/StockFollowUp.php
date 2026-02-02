<?php

namespace App\Filament\Pages;

use App\Enums\ManifestStatus;
use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Filament\Resources\StockResource;
use App\Helpers\Helper;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\GeStock;
use App\Models\Manifest;
use App\Models\Stock;
use App\Models\StockEntry;
use App\Models\User;
use App\Services\SAPSyncService;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Enums\ActionsPosition;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\Layout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\DB;

class StockFollowUp extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.stock-follow-up';

    protected static ?string $navigationGroup = 'Stocks';

    protected static ?string $navigationLabel = 'Followup';

    public function table(Table $table): Table
    {

        $client = false;
        if(auth()->user()->hasRole('Client') || auth()->user()->hasRole('Agent')) {
            $client = true;
        }
        return $table
            ->query(function(){
                $query = Stock::query()->whereActive(0);

                if (auth()->user()->hasRole('Agent')) {
                    $query->whereOriginStationId(Helper::contactListId(auth()->id()));
                }
                return $query->whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished,'Unknown JadyStock','Transferred'])->whereNotIn('stock_id',['79','80','81','88','99','106','110','111',
                    '112','159','192','220','336','337','347','375',
                    '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516'])
                    ->orderByDesc('stock_id');
            })
            ->columns([
                SelectColumn::make('origin_station_id')->searchable()
                    ->options(function () {
                        if (auth()->user()->hasRole('Agent')) {
                            return ContactList::whereUserId(auth()->id())
                                ->get()
                                ->mapWithKeys(function ($contact) {
                                    return [$contact->id => $contact->station_code];
                                })
                                ->toArray();
                        }
                        return ContactList::whereIn('group_id', [2])
                            ->whereNotNull('station_code')
                            ->get()
                            ->mapWithKeys(function ($contact) {
                                return [$contact->id => $contact->station_code];
                            })
                            ->toArray();
                    })
                    ->afterStateUpdated(function ($state, Stock $record) {
                        $station = ContactList::find($state);
                        if (!$station) {
                            return;
                        }
                        $prefix = $station->station_code;
                        $contact_last_id = StockEntry::whereOriginStationCode($record->origin_station_id)
                            ->whereNotNull('stock_entry_no')
                            ->orderByDesc('id')
                            ->first();

                        $contact_id_tmp = $contact_last_id
                            ? substr($contact_last_id->stock_entry_no, strlen($prefix))
                            : '0000';

                        $unique_code = $prefix . sprintf('%04d', intval($contact_id_tmp) + 1);

                        StockEntry::whereId($record->stock_id)->update([
                            'stock_entry_no' => $unique_code,
                            'station_code' => $record->origin_station_id,
                            'origin_station_code' => $record->origin_station_id,
                        ]);
                    })
                    ->label('Station')
                    ->disabled(fn (?Stock $record) => $record?->origin_station_id !== null)
                    ->visible(fn (?Stock $record) =>
                        auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin')
                    ),
                TextColumn::make('originStation.station_code')->searchable()->sortable()
                    ->label('Station'),

                ViewColumn::make('charges')->label('')->view('tables.columns.stock-charges'),

                TextColumn::make('stock.stock_entry_no')->searchable()->sortable()
                    ->label('Stock ID'),

                ViewColumn::make('id')->label('')->view('tables.columns.stock-mode-arrival'),

                TextColumn::make('vessel.vessel_name')->label('Vessel')->searchable()->sortable()->toggleable(),

                TextColumn::make('shipment')->label('Existing Manifest')->getStateUsing(function (Stock $record) {
                    $vesselStr = (string) $record->vessel_id;
                    $vesselInt = (int) $record->vessel_id;
                    $manifests = Manifest::whereJsonContains('vessel_id', $vesselStr)
//                    ->orWhereJsonContains('vessel_id', $vesselInt)
                        ->whereNotIn('status',[
                            ManifestStatus::PreAlertCreated,
                            ManifestStatus::PreAlertStage2,
                            ManifestStatus::PreAlertStage3,
                            ManifestStatus::PreAlertStage4,
                        ])->pluck('manifest_code')->toArray();
                    if (count($manifests) > 0) {
                        return $manifests[0].' ... ('.count($manifests).')';
                    } else {
                        return '';
                    }
                })->tooltip(function (Stock $record) {
                    $vesselStr = (string) $record->vessel_id;
                    $vesselInt = (int) $record->vessel_id;
                    $manifests = Manifest::whereJsonContains('vessel_id', $vesselStr)
//                    ->orWhereJsonContains('vessel_id', $vesselInt)
                        ->whereNotIn('status',[
                            ManifestStatus::PreAlertCreated,
                            ManifestStatus::PreAlertStage2,
                            ManifestStatus::PreAlertStage3,
                            ManifestStatus::PreAlertStage4,
                        ])->pluck('manifest_code')->toArray();
                    if (count($manifests) > 0) {
                        return implode('
                 ', $manifests);
                    }else{
                        return '';
                    }
                })->html(),

                TextColumn::make('client.name')->label('Client')->searchable()->sortable()->toggleable()
                    ->visible(!auth()->user()->hasRole('Client') && !auth()->user()->hasRole('Agent') ),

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

                TextColumn::make('stock.eu_reference')->label('Cust. Ref')->searchable()->sortable(),

                TextColumn::make('stock.arrival_date')->searchable()->sortable()->date('d-m-Y')
                    ->label('Arrival Date'),

                ViewColumn::make('docs')->view('tables.columns.stock-documents'),
                ViewColumn::make('imgs')->view('tables.columns.stock-images'),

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
                        ->columnSpan(2)
                        ->visible(!$client) // Visibility logic
                        ->placeholder('Select')
                        ->reactive()
                        ->multiple()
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
                        ->columnSpan(2),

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
                        ->visible(function (){
                            if (auth()->user()->hasRole('Agent')) {
                                return false;
                            }
                            return true;
                        })
                        ->preload()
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
                })->columnSpan(5)->columns(5),
//            })->label('Station')->searchable()->columnSpan(1),
                SelectFilter::make('supplier_id')->options(function () {
                    return ContactList::whereGroupId('8')->pluck('name','id')->toArray();
                })->label('Supplier')->searchable()->columnSpan(2),
                Filter::make('po_search')
                    ->form([
                        Select::make('vessel_po')
                            ->placeholder('Select')
                            ->options(function () {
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
                                        StockEntryStatus::NEW,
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
                    return StockEntryStatus::asSelectArray();
                })->label('Status')->searchable()->multiple(),
                SelectFilter::make('key_account')->label('')->form([
                    Select::make('key_account_manager')->options(User::role(['Key Account Manager','super_admin'])->pluck('name','id'))->searchable()->placeholder('All')->multiple()
                ])
                    ->query(function (Builder $query, array $data){
                        $key_account_manager = (array)$data['key_account_manager'];
                        $client_ids = [];
                        $all_clients = [];
                        if(count($key_account_manager) > 0){

//                    $query = ContactList::query();
//
                            foreach ($key_account_manager as $account_manager_id) {
                                $all_clients[] = ContactList::whereJsonContains('opp_manager_id', $account_manager_id)
                                    ->pluck('id')
                                    ->toArray();
                            }
                            $client_ids = array_unique(call_user_func_array('array_merge', $all_clients));
//
//                    $client_ids = $query->pluck('id')->toArray();
//                    $client_ids = ContactList::whereJsonContains('opp_manager_id', $key_account_manager)
//                        ->pluck('id')
//                        ->toArray();
                        }
                        return $query
                            ->when(
                                $client_ids,
                                fn (Builder $query): Builder => $query->whereIn('client_id', $client_ids),
                            );
                    })->columnSpan(2),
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
            ->persistFiltersInSession()
            ->filtersFormColumns(9)
            ->actions([
                Action::make('email')->label('')->icon('heroicon-o-envelope')->tooltip('Send Mail')->size('lg')
                    ->action(function (Stock $record) {
                        $this->dispatch('openModal', component: 'stock.follow-up-mail', arguments: ["stockId" => $record->id]);
                    })
                ->visible(function (){
                    if (auth()->user()->hasRole(['super_admin','Key Account Manager'])){
                        return true;
                    }
                    return false;
                }),
                Action::make('approve')->button()->icon('heroicon-o-check-circle')->label('Approve')
                    ->color('success')->requiresConfirmation()->size('sm')->recordTitle('Approve')
                    ->action(function (Stock $record) {
                        $record->stock_status = StockEntryStatus::ONSTOCK;
                        $record->status = StockStatus::StockCreated;
                        $record->active = 1;
                        $record->save();

                        StockEntry::whereId($record->stock_id)->update([
                            'status' => StockEntryStatus::ONSTOCK,
                            'active' => 1
                        ]);

                        $geStock = GeStock::find($record->ge_stock_id ?? null);
                        if ($geStock) {
                            $geStock->update(['order_status' => "IN_STOCK"]);
                            (new SAPSyncService())->syncRecordsToSAP(collect([$geStock]));
                        }

                        Notification::make()
                            ->title('Status Updated')
                            ->success()
                            ->send();
                    })->visible(function (Stock $record) {
                        if ($record->active == '0' && (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager'))){
                            return true;
                        }
                        return false;
                    }),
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
                ActionGroup::make([
                    EditAction::make('edit')->url(fn (Stock $record): string => StockResource::getUrl('edit', [$record->stock_id]))
                        ->visible(function (){
                        if (auth()->user()->hasRole('Agent')){
                            return true;
                        }
                        return true;
                    }),
                    Action::make('view')->icon('heroicon-o-eye')->url(fn (Stock $record): string => StockResource::getUrl('view', [$record->stock_id]))
                        ->visible(function (){
                            if (auth()->user()->hasRole('Agent')){
                                return false;
                            }
                            return true;
                        }),
                ]),
            ]);
    }
}
