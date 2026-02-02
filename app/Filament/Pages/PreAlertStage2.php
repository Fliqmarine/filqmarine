<?php

namespace App\Filament\Pages;

use App\Enums\ManifestStatus;
use App\Enums\ModeArrival;
use App\Enums\PaymentStatus;
use App\Enums\PreAlertStatus;
use App\Enums\StageStatus;
use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Exports\JoblistExport;
use App\Helpers\Helper;
use App\Models\AirportCode;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\EmailAlert;
use App\Models\MainInvoice;
use App\Models\Manifest;
use App\Models\ManifestDetail;
use App\Models\PreAlert;
use App\Models\Stock;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use App\Models\User;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\BadgeColumn;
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
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class PreAlertStage2 extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    public static function getNavigationIcon(): ?string
    {
        return false;
    }

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.pre-alert-stage2';

    protected static ?string $navigationLabel = 'Pre Alert - Stage 2';

    protected static ?string $title = 'Pre Alerts - Stage 2';

    protected static ?string $navigationGroup = 'Fliq Jobs';

    protected static ?int $navigationSort = 3;

    public $stage;

    protected $listeners = ['preAlertRefresh' => '$refresh'];

    public function mount()
    {
        $this->stage = 'Stage 2';
    }

    public function table(Table $table): Table
    {
        $stage = true;
        $this->stage = $this->stage ?? '';
        if($this->stage == ''){
            $stage = false;
        }
        return $table->query(function () {
            $query = PreAlert::query();
            if ($this->stage) {
                $query->whereStageStatus($this->stage);
            }
            if (auth()->user()->hasRole('Client')) {
                $query->where('client_id', Helper::contactListId(auth()->id()))->where('stage_status', [StageStatus::Stage2]);
            }
            return $query->whereNotIn('status', [PreAlertStatus::InvoiceCreated])->orderByDesc('id');
        })->columns([
            TextColumn::make('stage_status')->label('Stage')->getStateUsing(function (PreAlert $record) {
                $bgColor = 'bg-green-500';
                if($record->stage_status == StageStatus::Stage2){
                    $bgColor = 'bg-orange-500';
                }
                if($record->stage_status == StageStatus::Stage3){
                    $bgColor = 'bg-red-500';
                }
                if($record->stage_status == StageStatus::Stage1){
                    $bgColor = 'bg-sky-500';
                }
                $res = '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white '.$bgColor.' whitespace-pre">
            '.$record->stage_status.'
        </span> ';

                return $res;
            })->html()->hidden($stage)->visible(auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager'))
                ->extraAttributes(function (PreAlert $record){
                    $classStatus = '';
                    if($record->is_mail > 0  && $record->stage_status == StageStatus::Stage3){
                        $classStatus = 'dg-color';
                    }
                    return [
                        'class' => $classStatus,
                    ];
                }),
//                BadgeColumn::make('status')->colors(['success']),
            TextColumn::make('created_at')->label('Date')->date('d-m-Y'),
            TextColumn::make('pre_alert_code')->label('Manifest')->action(function (PreAlert $record) {
                if((auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin'))) {
                    return $this->dispatch('openModal', component: 'manifest.view', arguments: ['manifestId' => $record->manifest_id]);
                }else{
                    return $this->dispatch('openSlideover', 'client.manifest-detail', ['manifest_id' => $record->manifest_id]);
                }
            })->searchable(query: function (Builder $query, string $search): Builder {
                return $query->orWhere('pre_alert_code',  'like', "%{$search}%");
            }),
            TextColumn::make('temp_inv_no')->label('Inv No.')->visible(function () {
                if ($this->stage == StageStatus::Stage3) {
                    return true;
                }
                return false;
            }),
//                TextColumn::make('pre_alert_code')->label('Pre Alert Code'),
            TextColumn::make('vessel_id')->label('Vessel')->getStateUsing(function (PreAlert $record) {
                $res = '';
                $stageColor = 'bg-sky-500';
                if($record->stage_status == StageStatus::Stage2){
                    $stageColor = 'bg-orange-500';
                }
                if($record->stage_status == StageStatus::Stage3){
                    $stageColor = 'bg-red-500';
                }
                foreach ($record->vessel_id as $value){
                    $contact_vessel = ContactVessel::find($value);
                    $vessel = str_replace('(','<br>(',$contact_vessel->vessel_name);
                    $res .= '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white '.$stageColor.' whitespace-pre">
            '.$vessel.'
        </span> ';
                }

                return $res;
            })->html()
                ->searchable(query: function (Builder $query, string $search): Builder {
                    $prealert = [];
                    $vessels = ContactVessel::where('vessel_name','like', "%".$search."%")->pluck('id')->toArray();
                    foreach($vessels as $vessel){
                        $prealert[] = PreAlert::whereJsonContains('vessel_id', (string)$vessel)->pluck('id')->toArray();
                    }
                    $prealert = array_filter($prealert);
                    $prealerts = call_user_func_array('array_merge', $prealert);
                    return $query->orWhereIn('id', $prealerts);
                }),
            TextColumn::make('manifest.station_code')->label('hub')->getStateUsing(function (PreAlert $record){
                return optional($record->manifest->stationCode)->station_detail;
            })->searchable(query: function (Builder $query, string $search): Builder {

                $contacts = ContactList::where('station_code','like', "%".$search."%")->pluck('id')->toArray();
                $manifest = Manifest::whereIn('station_code',$contacts)->pluck('id')->toArray();
                return $query->where('stage_status','Stage 3')->whereIn('manifest_id', $manifest);
            })->visible(!Auth::user()->hasRole('Client')),
            TextColumn::make('manifest.mode_of_arrival')->label('Mode')->getStateUsing(function (PreAlert $record){
                $res = '';
                $mode = optional($record->manifest)->mode_of_arrival;
                $stageColor = 'bg-sky-500';
                if($record->stage_status == StageStatus::Stage2){
                    $stageColor = 'bg-orange-500';
                }
                if($record->stage_status == StageStatus::Stage3){
                    $stageColor = 'bg-red-500';
                }
                $modes = optional($record->manifest)->mode_of_arrival;
                $mode = implode(',',$modes ?? []);
                $res = '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white '.$stageColor.' whitespace-pre">
                            '.$mode.'
                        </span> ';

                return $res;
            })->html()->searchable(),
            TextColumn::make('origin')->getStateUsing(function (PreAlert $record){
                $airportCode = optional($record->manifest->stationCode)->station_code;
                $country = optional($record->manifest->stationCode)->country;
                return $airportCode.' ('.$country.')';
            })->searchable(query: function (Builder $query, string $search): Builder {
                $airport = AirportCode::where('airport_code','like', "%".$search."%")->pluck('id')->toArray();
                return $query->orWhereRelation('quote', function($q) use($airport){
                    return $q->whereIn('origin_airport_code',$airport);
                });
            }),
            TextColumn::make('destination')->getStateUsing(function (PreAlert $record){
                $airportCode = optional($record->manifest->consigneeAirport)->airport_code ?? ' ';
                $country = optional($record->manifest->consigneeAirport)->country_name ?? ' ';
                return $airportCode.' ('.$country.')';
            })->label('Destination')->searchable(query: function (Builder $query, string $search): Builder {
                $airport = AirportCode::where('airport_code','like', "%".$search."%")->pluck('id')->toArray();
                return $query->orWhereRelation('quote', function($q) use($airport){
                    return $q->whereIn('destination_airport_code',$airport);
                });
            }),
            TextColumn::make('package')->getStateUsing(function (PreAlert $record){
                if(empty($record->manifest)){
                    return '';
                }
                $stock = Stock::whereManifestId($record->manifest->id)->pluck('stock_id')->toArray();
                $package = StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('pieces');
                return $package;
            })->label('No of packages'),
            TextColumn::make('weight')->getStateUsing(function (PreAlert $record){
                if(empty($record->manifest)){
                    return '';
                }
                $stock = Stock::whereManifestId($record->manifest->id)->pluck('stock_id')->toArray();
                $weight = StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('weight');
                return $weight;
            })->label('Total Weight (KGS)'),
            TextColumn::make('pre_alert_number')->url(function (PreAlert $record) {
                $mode = null;
                if($record->manifest){
                    return '';
                }
                if ($record->manifest && $record->manifest->mode_of_arrival[0] == ModeArrival::Air) {
                    $mode = 'aircargo';
                }
                if ($record->manifest && $record->manifest->mode_of_arrival[0] == ModeArrival::Sea) {
                    $mode = 'billoflading';
                }
                if ($mode) {
                    return 'https://connect.track-trace.com/for/noso/'.$mode.'/'.$record->pre_alert_number;
                }
                return false;
            }, true)->label('AWB No.')->searchable(),
            TextColumn::make('pre_alert_name')->label('Carrier/Airline Details')->searchable(),
            TextColumn::make('pre_alert_etd')->label('ETD')->date('d-m-Y')->searchable(),
            TextColumn::make('pre_alert_eta')->label('ETA')->date('d-m-Y')->searchable(),
            ViewColumn::make('id')->label('Prealert Docs')->view('tables.columns.pre-alert-pdf'),
            ViewColumn::make('awb')->label('AWB')->view('tables.columns.pre-alert-awb-pdf'),
            ViewColumn::make('pod')->label('POD')->view('tables.columns.pre-alert-pod'),
            TextColumn::make('distance'),
        ])
            ->actions([
            Action::make('revised_pre_alert')->iconButton()->icon('heroicon-o-clipboard-document-list')->label('Revised Pre Alert')
                ->color('primary')->size('lg')->recordTitle('Revised Pre Alert')->tooltip('Revised Pre Alert')
                ->action(function (PreAlert $record) {
                    $this->dispatch('openModal', component: 'pre-alert.revised', arguments: ["preAlertId" => $record->id]);
                })->visible(function (PreAlert $record) {
                    if ($this->stage != StageStatus::Stage3 and $this->stage != StageStatus::Stage4 and (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager'))){
                        return true;
                    }
                    return false;
                }),
            Action::make('send_mail')->iconButton()->icon('heroicon-o-envelope')->label('Send Mail')
                ->color('primary')->size('lg')->recordTitle('Send Mail')->tooltip('Send Mail')
                ->action(function (PreAlert $record) {
                    $this->dispatch('openModal', component: 'pre-alert.send-mail', arguments: ["preAlertId" => $record->id]);
                })->visible(function (PreAlert $record) {
                    $email_alert = EmailAlert::wherePreAlertId($record->id)->first();
//                    if (!$email_alert and $this->stage == StageStatus::Stage1){
                    if ($this->stage != StageStatus::Stage3 || $this->stage != StageStatus::Stage4 and (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager'))){
                        return true;
                    }
                    return false;
                }),
            Action::make('cancel_transit_new')->iconButton()->icon('heroicon-o-x-circle')->label('Cancel Transit')
                ->color('danger')->requiresConfirmation()->size('lg')->recordTitle('Cancel Transit')->tooltip('Cancel Transit')
                ->action(function (PreAlert $record) {
                    try {
                        DB::beginTransaction();
                        $preAlert = PreAlert::find($record->id);
                        $preAlert->status = ManifestStatus::PreAlertCreated; // From Transit
                        $preAlert->stage_status = StageStatus::Stage1; // From Stage 2
                        $preAlert->save();

                        //update manifest status to prealert created
                        $manifest = Manifest::find($record->manifest_id);
                        $manifest->status = ManifestStatus::PreAlertCreated;  // From Stage 2
                        $manifest->save();

                        $manifestDetails = ManifestDetail::whereManifestId($record->manifest_id)->pluck('stock_entry_id')->toArray();
                        foreach ($manifestDetails as $val) {
                            $oldTransit = Stock::whereStockId($val)->wherePreAlertId($record->id)->first();
                            $stock_entry = StockEntry::find($val);
                            $stock_entry->station_code = $stock_entry->origin_station_code;
                            $stock_entry->status = StockEntryStatus::TRANSIT; // From ONSTOCK
//                        $stock_entry->save();

                            // Stock History update
//                        $stockExist = Stock::whereStockId($stock_entry->id)->whereStatus(StockStatus::CustomClearance)->whereOriginStationId($record->manifest->consignee_details->id)->first();
                            $stockExist = Stock::whereStockId($stock_entry->id)->whereDestinationStationId($record->manifest->consignee_details->id)->first();
                            if ($stockExist) {
                                $stock = Stock::find($stockExist->id);
                                $stock->stock_status = StockStatus::Transit; // From Custom Clearance
                                $stock->status = StockStatus::PreAlertCreated; // From Custom Clearance
                                $stock->save();
//                            $stockChild = Stock::whereChildId($stockExist->id)->first();
//                            $parentStock = Stock::find($stockChild->child_id);
                                $stock_entry->station_code = $stock_entry->origin_station_code;

                                $stock_entry->transit_no = optional($stock)->transit_no;

                                Stock::whereChildId($stockExist->id)->delete();
                            }

                            $stock_entry->save();

//                        // Stock History update
//                        $stockExist = Stock::whereStockId($stock_entry->id)->whereStatus(StockStatus::Received)->first();
//                        if ($stockExist) {
//                            $stock = Stock::find($stockExist->id);
//                            $stock->stock_status = StockStatus::Transit; // From Custom Clearance
//                            $stock->status = StockStatus::PreAlertCreated; // From Custom Clearance
//                            $stock->save();
//                        }
//
//                        // Stock History update
//                        $stockExist = Stock::whereStockId($stock_entry->id)->whereStatus(StockStatus::Completed)->first();
//                        if ($stockExist) {
//                            $stock = Stock::find($stockExist->id);
//                            $stock->stock_status = StockStatus::Transit; // From Custom Clearance
//                            $stock->status = StockStatus::PreAlertCreated; // From Custom Clearance
//                            $stock->save();
//                        }
//
//                        Stock::whereStockId($stock_entry->id)->whereStatus(StockStatus::StockCreated)->delete();
                        }
                        DB::commit();

                        Notification::make()
                            ->title('Transit Cancelled Successfully')
                            ->success()
                            ->send();
                        $this->dispatch('preAlertRefresh');
//                    return redirect(PreAlertList::getUrl());
                    } catch (\Exception $e) {
                        DB::rollBack();
                        Notification::make()
                            ->title('Transit Cancelled Failed')
                            ->danger()
                            ->send();
                    }
                })->visible(function (PreAlert $record) {
                    if ($record->stage_status == StageStatus::Stage2 and (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager'))){
                        if ($record->status == StockEntryStatus::TRANSIT and $this->stage == StageStatus::Stage2 and $record->is_new){
                            return true;
                        }
                    }
                    return false;
                })
                ->modalHeading('Cancel Transit'),


            Action::make('custom_clearance')->iconButton()->icon('heroicon-o-check-circle')->label('Custom Clearance')
                ->color('success')->requiresConfirmation()->size('lg')->recordTitle('Custom Clearance')->tooltip('Custom Clearance')
                ->action(function (PreAlert $record) {

                    $manifestDetails = ManifestDetail::whereManifestId($record->manifest_id)->pluck('stock_entry_id')->toArray();
                    foreach ($manifestDetails as $val) {
                        $stock_entry = StockEntry::find($val);

                        // Stock History update
                        $stockExist = Stock::whereStockId($stock_entry->id)->whereStatus(StockStatus::CustomClearance)->first();
                        if ($stockExist) {
                            $stock = Stock::find($stockExist->id);
                            $stock->stock_status = StockStatus::Received; // From Custom Clearance
                            $stock->status = StockStatus::Received; // From Custom Clearance
                            $stock->save();

                            $stockChild = Stock::whereChildId($stockExist->id)->first();
                            $stockChild->stock_status = StockStatus::Received; // From Custom Clearance
                            $stockChild->status = StockStatus::Received; // From Custom Clearance
                            $stockChild->save();
                        }
                    }

                    Notification::make()
                        ->title('Custom Clearance done Successfully')
                        ->success()
                        ->send();
//                    return redirect(PreAlertList::getUrl());
                    $this->dispatch('preAlertRefresh');
                })->visible(function (PreAlert $record) {
                    $stockPreAlert = Stock::wherePreAlertId($record->id)->first();
                    if ($record->stage_status == StageStatus::Stage2 and (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager'))){
                        if ($stockPreAlert and $stockPreAlert->status == StockStatus::CustomClearance and $this->stage == StageStatus::Stage2){
                            return true;
                        }
                    }
                    return false;
                })
                ->modalHeading('Custom Clearance'),
            Action::make('stock_received')->iconButton()->icon('heroicon-o-check-circle')->label('Stock Received')
                ->color('success')->requiresConfirmation()->size('lg')->recordTitle('Stock Received')->tooltip('Stock Received')
                ->action(function (PreAlert $record) {

                    try {
                        DB::beginTransaction();

                        $manifestDetails = ManifestDetail::whereManifestId($record->manifest_id)->pluck('stock_entry_id')->toArray();
                        foreach ($manifestDetails as $val) {
                            $stock_entry = StockEntry::find($val);
                            $stock_entry->station_code = $record->manifest->consignee_details->id;
                            $stock_entry->status = StockEntryStatus::ONSTOCK; // From Transit
//                            $stock_entry->status = StockEntryStatus::Received; // From Transit
                            $stock_entry->save();

                            // Stock History update
                            $stockExist = Stock::whereStockId($val)->whereStatus(StockStatus::Received)->whereDestinationStationId($record->manifest->consignee_details->id)->first();
                            if ($stockExist) {
//                                $stock = Stock::find($stockExist->id);
//                                $stock->stock_status = StockEntryStatus::ONSTOCK; // From Received
//                                $stock->status = StockStatus::StockCreated; // From Received
//                                $stock->save();

                                $stockChild = Stock::whereChildId($stockExist->id)->whereOriginStationId($record->manifest->consignee_details->id)->first();
//                                dd($record->manifest->consignee_details->id,$stockExist->id,$stockChild);
                                $stockChild->stock_status = StockEntryStatus::ONSTOCK; // From Received
                                $stockChild->status = StockStatus::StockCreated; // From Received
                                $stockChild->save();
                            }
                        }

                        DB::commit();

                        Notification::make()
                            ->title('Stocks Received Successfully')
                            ->success()
                            ->send();
//                        return redirect(PreAlertList::getUrl());
                        $this->dispatch('preAlertRefresh');

                    } catch (\Exception $exception) {
                        Log::emergency("Exception while updating " . $exception->getMessage() . " on line " . $exception->getLine());

                        Notification::make()
                            ->title($exception->getMessage() . " on line " . $exception->getLine())
                            ->warning()
                            ->send();
                    }

                })->visible(function (PreAlert $record) {
                    $stockPreAlert = Stock::wherePreAlertId($record->id)->first();
                    $stockChild = ($stockPreAlert and $stockPreAlert->id) ? Stock::whereChildId($stockPreAlert->id)->first() : '';
                    if ($record->stage_status == StageStatus::Stage2 and (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager'))){
                        if ($stockChild and $stockChild->status == StockStatus::Received and $this->stage == StageStatus::Stage2){
                            return true;
                        }
                    }
                    return false;
                })
                ->modalHeading('Stock Received'),

            Action::make('moveToStage3')->iconButton()->icon('heroicon-o-paper-airplane')->iconPosition('')->label('Move to Stage3')
                ->color('success')->size('lg')->recordTitle('Move to Stage3')->tooltip('Move to Stage3')
                ->action(function (PreAlert $record) {
                    $this->dispatch('openModal', component: 'pre-alert.stage2', arguments: ["preAlertId" => $record->id]);
                })
//                ->visible(function (PreAlert $record) {
//                    $stockPrealert = Stock::wherePreAlertId($record->id)->first();
//                    if ($record->stage_status == StageStatus::Stage2 && ($stockPrealert->status == StockStatus::Received || $stockPrealert->status == StockStatus::Finished) and (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager'))){
//                        if($stockPrealert and $stockPrealert->stock_id) {
//                            $stock = Stock::whereTransitNo($record->pre_alert_number)->whereStockId($stockPrealert->stock_id)->latest()->first();
//                            $stockChild = Stock::whereChildId($stockPrealert->id)->first();
//                            if ($stockChild and $this->stage == StageStatus::Stage2) {
////                        if ($this->stage == StageStatus::Stage2){
//                                return true;
//                            }
//                        }
//                    }
//                    return false;
//                }),
                ->visible(function (PreAlert $record) {
                    $stockPrealert = Stock::wherePreAlertId($record->id)->first();
                    if (!$stockPrealert) {
                        return false;
                    }
                    if ($record->stage_status !== StageStatus::Stage2) {
                        return false;
                    }
                    if (!in_array($stockPrealert->status, [
                        StockStatus::Received,
                        StockStatus::Finished,
                    ])) {
                        return false;
                    }
                    if (!auth()->user()->hasAnyRole(['super_admin', 'Key Account Manager'])) {
                        return false;
                    }
                    if (!$stockPrealert->stock_id) {
                        return false;
                    }
                    $stock = Stock::whereTransitNo($record->pre_alert_number)
                        ->whereStockId($stockPrealert->stock_id)
                        ->latest()
                        ->first();
                    $stockChild = Stock::whereChildId($stockPrealert->id)->first();
                    if ($stockChild && $this->stage === StageStatus::Stage2) {
                        return true;
                    }
                    return false;
                })


            ])
            ->bulkActions([
            BulkAction::make('export')->action(function (Collection $records){
                $jobIds = $records->pluck('id')->toArray();
                $temp_invoices = [];
                return Excel::download(new JoblistExport($jobIds, $this->stage, $temp_invoices), 'joblist-export.xlsx',);
            })->visible((auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager')))
        ])
            ->filters([

            SelectFilter::make('client_id')->options(function () {
                return ContactList::whereIn('group_id', [1])->pluck('name','id')->toArray();
            })->label('Client')->searchable()->visible(auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager')),
            SelectFilter::make('vessel')->label('')->form([
                Select::make('vessel_id')->label('Vessel')->multiple()->options(function (callable $get) {
                    if(auth()->user()->hasRole('Client')){
                        return ContactVessel::whereContactListId(Helper::contactListId(auth()->id()))->orderBy('vessel_name')->pluck('vessel_name', 'id')->toArray();
                    }
                    return ContactVessel::all()->pluck('vessel_detail','id')->toArray();
                })->reactive()->searchable()->getSearchResultsUsing(function (string $search) {
                    $vessels = ContactVessel::all()->pluck('vessel_detail','id')->toArray();

                    if($search){
                        $vessels = ContactVessel::where('vessel_name', 'like', "%{$search}%")->get()->pluck('vessel_detail','id')->toArray();
                    }
                    return $vessels;
                }),
            ])->query(function (Builder $query, array $data): Builder {

                return $query
                    ->when(
                        $data['vessel_id'],
                        fn (Builder $query): Builder => $query->whereJsonContains('vessel_id',  $data['vessel_id']),
                    )
                    ;
            })->columnSpan(1)->columns(1),
            SelectFilter::make('station')->label('')->form([
                Select::make('station_code')->label('Hub')->options(function (callable $get) {
                    return ContactList::whereIn('group_id', [2,3,4,5,6])->whereNotNull('station_code')->get()->pluck('station_detail','id')->toArray();
                })->reactive()->searchable(),
            ])->query(function (Builder $query, array $data): Builder {

                return $query
                    ->when(
                        $data['station_code'],
                        fn (Builder $query): Builder => $query->whereRelation('manifest','station_code',  $data['station_code']),
                    )
                    ;
            })->columnSpan(1)->columns(1),
            SelectFilter::make('status')->options(function () {
                return PreAlert::groupBy('status')->pluck('status','status')->toArray();
            })->label('Status')->searchable(),
            SelectFilter::make('vessel_po')->label('')->form([
                Select::make('vessel_po')->label('Vessel PO')->options(function () {
                    return Stock::whereNotNull('pre_alert_id')->pluck('vessel_po','vessel_po')->toArray();
                })->reactive()->searchable()->placeholder('All')->columnSpan(1),
            ])->query(function (Builder $query, array $data): Builder {
                $pre_alert_id = Stock::whereNotNull('pre_alert_id')->whereVesselPo($data['vessel_po'])->pluck('pre_alert_id')->toArray();
                return $query
                    ->when(
                        $pre_alert_id,
                        fn (Builder $query): Builder => $query->whereIn('id',  $pre_alert_id),
                    );
            })->columnSpan(1)->columns(1),
            SelectFilter::make('key_account_manager_id')->label('Key Account Manager')->options(function () {
                return User::role(['Key Account Manager','super_admin'])->pluck('name','id')->toArray();
            })->searchable()->placeholder('All')->multiple()->columnSpan(1)->visible(auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin')),

            SelectFilter::make('consignee')->label('')->form([
                Select::make('consignee_id')->label('Consignee')->options(function () {
                    return ContactList::pluck('name','id')->toArray();
                })->reactive()->searchable()->placeholder('All')->columnSpan(1),
            ])->query(function (Builder $query, array $data): Builder {
                $consignee_id = $data['consignee_id'];
                return $query
                    ->when(
                        $consignee_id,
                        fn (Builder $query): Builder => $query->whereRelation('stocks','consignee_id',  $consignee_id),
                    );
            })->columnSpan(1)->columns(1)->visible(auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin')),
//            SelectFilter::make('consignee_id')->label('Consignee')->relationship('consignee_details', 'name'),
            SelectFilter::make('destination')->label('')->form([
                Select::make('destination_station_id')->label('Port Of Destination')->options(function () {
                    return AirportCode::pluck('airport_code','id')->toArray();
                })->reactive()->searchable()->placeholder('All')->columnSpan(1),
            ])->query(function (Builder $query, array $data): Builder {
                $destination_station_id = $data['destination_station_id'];
//                dd($manifestIds);
                return $query
                    ->when(
                        $destination_station_id,
                        fn (Builder $query): Builder => $query->whereRelation('quote','destination_airport_code',  $destination_station_id),
                    );
            })->columnSpan(1)->columns(1),

            SelectFilter::make('stage_status')->label('Stages')->options(StageStatus::asSelectArray())->searchable()->visible(auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin')),
            SelectFilter::make('manifest_id')->label('Manifest No')->options(function(){
                return PreAlert::where('stage_status',StageStatus::Stage2)->pluck('pre_alert_code', 'manifest_id')->toArray();
            })->searchable(),
            SelectFilter::make('pre_alert_number')->label('AWB Number')->options(function(){
                return PreAlert::where('stage_status',StageStatus::Stage2)->pluck('pre_alert_number', 'pre_alert_number')->toArray();
            })->searchable(),
            Filter::make('from_date')
                ->form([
                    DatePicker::make('from')->label('Date From')->native(false)->closeOnDateSelection(),
                ])
                ->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when(
                            $data['from'],
                            fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                        );
                }),
            Filter::make('to_date')
                ->form([
                    DatePicker::make('to')->label('Date To')->closeOnDateSelection()->native(false),
                ])
                ->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when(
                            $data['to'],
                            fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                        );
                }),
        ])
            ->filtersLayout(filtersLayout: FiltersLayout::AboveContent)
            ->paginationPageOptions([10, 15, 20])
            ->persistFiltersInSession();
    }
}
