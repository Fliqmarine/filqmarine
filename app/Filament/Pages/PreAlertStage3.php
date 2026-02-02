<?php

namespace App\Filament\Pages;

use App\Enums\ManifestStatus;
use App\Enums\PreAlertStatus;
use App\Enums\StageStatus;
use App\Enums\StockStatus;
use App\Exports\JoblistExport;
use App\Helpers\Helper;
use App\Models\AirportCode;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\EmailAlert;
use App\Models\Manifest;
use App\Models\ManifestVessel;
use App\Models\PreAlert;
use App\Models\QuoteRequest;
use App\Models\Stock;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use App\Models\User;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Carbon\Carbon;
use Filament\Forms\ComponentContainer;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class PreAlertStage3 extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    public static function getNavigationIcon(): ?string
    {
        return false;
    }
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.pre-alert-stage3';

    protected static ?string $navigationLabel = 'Pre Alert - Stage 3';

    protected static ?string $title = 'Pre Alerts - Stage 3';

    protected static ?string $navigationGroup = 'Fliq Jobs';

    protected static ?int $navigationSort = 4;

    public $stage;

    protected $listeners = ['preAlertRefresh' => '$refresh'];

    public function mount()
    {
        $this->stage = 'Stage 3';
    }

    public function table(Table $table): Table
    {
        $stage = true;
        $this->stage = $this->stage ?? '';
        if($this->stage == ''){
            $stage = false;
        }
        return $table
            ->query(function () {
            $query = PreAlert::query();
            if (auth()->user()->hasRole('Client')) {
                $query->where('client_id', Helper::contactListId(auth()->id()))->whereNotIn('stage_status', [StageStatus::Stage4]);
            }
            return $query->whereStageStatus($this->stage)->whereNotIn('status', [PreAlertStatus::InvoiceCreated])->orderByDesc('id')->groupBy('temp_inv_no');
        })
            ->columns([
            BadgeColumn::make('stage_status')->label('Stage')->colors(['primary'])->hidden($stage),
//                BadgeColumn::make('status')->colors(['success']),
            TextColumn::make('created_at')->label('Date')->getStateUsing(function (PreAlert $record) {
                $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage3)->get();
                $data = [];
                foreach ($prealerts as $prealert) {
                    $data[] = Carbon::parse($prealert->created_at)->format('d-m-Y');
                }
                return implode('<hr>', $data);
            })->html(),
//                TextColumn::make('pre_alert_code')->label('Pre Alert Code')->getStateUsing(function (PreAlert $record) {
//                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage3)->get();
//                    $data = [];
//                    foreach ($prealerts as $prealert) {
//                        $data[] = $prealert->pre_alert_code;
//                    }
//                    return implode('<hr>', $data);
//                })->html(),
            TextColumn::make('manifest.manifest_code')->label('Manifest No')->getStateUsing(function (PreAlert $record) {
                $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage3)->get();
                $data = [];
                foreach ($prealerts as $prealert) {
                    $data[] = optional($prealert->manifest)->manifest_code;
                }
                return implode('<hr>', $data);
            })->html(),
            TextColumn::make('vessel_id')->label('Vessel')->getStateUsing(function (PreAlert $record) {
                $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage3)->get();
                $data = [];
                foreach ($prealerts as $prealert) {
                    $res = '';
                    foreach ($prealert->vessel_id as $value){
                        $contact_vessel = ContactVessel::find($value);
                        $vessel = str_replace('(','<br>(',$contact_vessel->vessel_name);
                        $res .= '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white bg-red-500 whitespace-pre">
            '.$vessel.'
        </span> ';
                    }
                    $data[] = $res;
                }
                $data = array_unique($data);
                return implode('<hr>', $data);
            })->html()->wrap(),

            TextColumn::make('hub')->label('Hub')->getStateUsing(function (PreAlert $record) {
                $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage3)->get();
                $data = [];
                foreach ($prealerts as $prealert) {
                    $res = '';
                    $manifest = Manifest::find($prealert->manifest_id);
                    $res .= '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white bg-red-500 whitespace-pre">
            '.optional($manifest->stationCode)->station_detail.'
        </span> ';

                    $data[] = $res;
                }
//                    $data = array_unique($data);
                return implode('<hr>', $data);
            })->html(),
            TextColumn::make('manifest.mode_of_arrival')->label('Mode')->getStateUsing(function (PreAlert $record) {
                $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage3)->get();
                $data = [];
                foreach ($prealerts as $prealert) {
                    $res = '';
                    if($prealert->manifest) {
                        foreach ($prealert->manifest->mode_of_arrival as $value) {
                            $res .= '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white bg-red-500 whitespace-pre">
            ' . $value . '
        </span> ';
                        }
                        $data[] = $res;
                    }
                }
                return implode('<hr>', $data);
            })->html(),

            TextColumn::make('origin')->getStateUsing(function (PreAlert $record){
                $data = [];

                $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage3)->get();
                foreach ($prealerts as $prealert) {
                    $airportCode = optional($prealert->manifest->stationCode)->station_code;
                    $country = optional($prealert->manifest->stationCode)->country;

                    $data[] = $airportCode.' ('.$country.')';

                }
                return implode('<hr>', $data);
            })->html(),
            TextColumn::make('destination')->getStateUsing(function (PreAlert $record){
                $data = [];

                $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage3)->get();
                foreach ($prealerts as $prealert) {
                    $res = '';
                    $airportCode = optional($prealert->manifest->consigneeAirport)->airport_code ?? ' ';
                    $country = optional($prealert->manifest->consigneeAirport)->country_name ?? ' ';
                    $data[] = $airportCode.' ('.$country.')';
                }
                return implode('<hr>', $data);
            })->label('Destination')->html(),
            TextColumn::make('pre_alert_number')->label('AWB No.')->getStateUsing(function (PreAlert $record) {
                $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage3)->get();
                $data = [];
                foreach ($prealerts as $prealert) {
                    $data[] = $prealert->pre_alert_number;
                }
                return implode('<hr>', $data);
            })->html(),
            TextColumn::make('pre_alert_name')->label('Carrier/Airline Details')->getStateUsing(function (PreAlert $record) {
                $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage3)->get();
                $data = [];
                foreach ($prealerts as $prealert) {
                    $data[] = $prealert->pre_alert_name;
                }
                return implode('<hr>', $data);
            })->html(),
            TextColumn::make('package')->getStateUsing(function (PreAlert $record){
                $manifests = PreAlert::whereTempInvNo($record->temp_inv_no)->pluck('manifest_id')->toArray();
                $stock = Stock::whereIn('manifest_id',$manifests)->pluck('stock_id')->toArray();
                $package = StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('pieces');
                return $package;
            })->label('No of packages'),
            TextColumn::make('weight')->getStateUsing(function (PreAlert $record){
                $manifests = PreAlert::whereTempInvNo($record->temp_inv_no)->pluck('manifest_id')->toArray();
                $stock = Stock::whereIn('manifest_id',$manifests)->pluck('stock_id')->toArray();
                $weight = StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('weight');
                return $weight;
            })->label('Total Weight (KGS)'),

            TextColumn::make('pre_alert_etd')->label('ETD')->getStateUsing(function (PreAlert $record) {
                $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage3)->get();
                $data = [];
                foreach ($prealerts as $prealert) {
                    $data[] = Carbon::parse($prealert->pre_alert_etd)->format('d-m-Y').' '.$prealert->etd_time;
                }
                return implode('<hr>', $data);
            })->html(),
            TextColumn::make('pre_alert_eta')->label('ETA')->getStateUsing(function (PreAlert $record) {
                $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage3)->get();
                $data = [];
                foreach ($prealerts as $prealert) {
                    $data[] = Carbon::parse($prealert->pre_alert_eta)->format('d-m-Y').' '.$prealert->eta_time;
                }
                return implode('<hr>', $data);
            })->html()->extraAttributes(function (PreAlert $record){
                $classStatus = '';
                if($record->is_mail > 0){
                    $classStatus = 'dg-color';
                }
                return [
                    'class' => $classStatus,
                ];
            }),
            BadgeColumn::make('status')->label('Status')->colors(['primary']),
            ViewColumn::make('actions')->view('tables.columns.pre-alert-stage3'),
            ViewColumn::make('id')->label('')->view('tables.columns.pre-alert-pdf'),
            IconColumn::make('is_mail')->boolean()->label('Is Mail Send')->visible( auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager')),
//                CheckboxColumn::make('is_mail')->action(function(PreAlert $record){
//                    PreAlert::whereStageStatus('Stage 3')->whereTempInvNo($record->temp_inv_no)->update(['is_mail' => 1]);
//                })->alignment('center')->label('Is Mail Send')
        ])
            ->actions([
            Action::make('mail_send')->button()->label('Mail Sent')
                ->color('success')
                ->form([
                    Radio::make('is_mail')->options([
                        1 => 'Yes',
                        0 => 'No'
                    ])
                        ->label('Is Send Mail')
                        ->required(),
                ])
                ->mountUsing(function (ComponentContainer $form,PreAlert $record) {
                    $form->fill([
                        'is_mail' => $record->is_mail
                    ]);
                })
                ->modalWidth('sm')
                ->action(function (PreAlert $record, array $data) {
                    PreAlert::whereTempInvNo($record->temp_inv_no)->update([
                        'is_mail' => $data['is_mail']
                    ]);
                    Notification::make()
                        ->title('Mail Send updated Successfully')
                        ->success()
                        ->send();
                    $this->dispatch('preAlertRefresh');
                })
                ->visible(function () {
                    if ( auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('Finance')){
                        return true;

                    }
                    return false;
                }),

            Action::make('club_manifest')->label('Club Manifest')
                ->button()
                ->color('success')
                ->form([
                    Select::make('job_no')->multiple()->preload()->placeholder('Select')->options(function(){
                        $prealerts = PreAlert::where('stage_status','Stage 3')->pluck('pre_alert_code','id')->toArray();
                        return $prealerts;
                    })
                        ->label('Job No')
                        ->required(),
                ])
                ->modalWidth('sm')
                ->action(function (PreAlert $record, array $data) {
                    foreach ($data['job_no'] as $club_job){
                        $preAlertUpdate = PreAlert::find($club_job);
                        $preAlertUpdate->temp_inv_no = $record->temp_inv_no;
                        $preAlertUpdate->save();

                        $manifestVesselUpdate = ManifestVessel::whereManifestId($preAlertUpdate->manifest_id)->update([
                            'temp_invoice_no' => $record->temp_inv_no
                        ]);

                        $quoteUpdate = QuoteRequest::whereId($preAlertUpdate->quote_id)->update([
                            'link_ref_no' => $record->temp_inv_no
                        ]);
                    }
                    $this->dispatch('preAlertRefresh');
                    Notification::make()
                        ->title('Job Clubbed Successfully')
                        ->success()
                        ->send();
                })
                ->visible(function (PreAlert $record) {
                    if ($record->stage_status == StageStatus::Stage3 && ( auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('Finance'))){
                        return true;

                    }
                    return false;
                }),

            Action::make('split_manifest')->label('Split Manifest')
                ->button()
                ->color('warning')
                ->mountUsing(function (PreAlert $record,$form){
                    $form->fill([
                        'job_no' => $record->id,
                        'temp_inv_no' => $record->temp_inv_no,
                    ]);
                })
                ->form([
                    Hidden::make( 'temp_inv_no'),
                    Select::make('job_no')->multiple()->preload()->placeholder('Select')->options(function(callable $get){
                        $prealerts = PreAlert::where('stage_status','Stage 3')->where('temp_inv_no', $get('temp_inv_no'))->pluck('pre_alert_code','id')->toArray();
                        return $prealerts;
                    })
                        ->label('Job No')
                        ->required(),
                ])
                ->modalWidth('sm')
                ->action(function (PreAlert $record, array $data) {
                    $quote_request = QuoteRequest::orderByDesc('link_ref_no')->first();
                    $quote_ref = $quote_request->link_ref_no;
                    $quote_ref_arr = explode('-', $quote_ref);
                    $quote_ref_arr[5] = (int)($quote_ref_arr[5]) + 1;
                    $quote_no = implode('-', $quote_ref_arr);

                    foreach ($data['job_no'] as $club_job){
                        $preAlertUpdate = PreAlert::find($club_job);
                        $preAlertUpdate->temp_inv_no = $quote_no;
                        $preAlertUpdate->save();

                        $manifestVesselUpdate = ManifestVessel::whereManifestId($preAlertUpdate->manifest_id)->update([
                            'temp_invoice_no' => $quote_no
                        ]);

                        $quoteUpdate = QuoteRequest::whereId($preAlertUpdate->quote_id)->update([
                            'link_ref_no' => $quote_no
                        ]);
                    }
                    $this->dispatch('preAlertRefresh');
                    Notification::make()
                        ->title('Job Splitted Successfully')
                        ->success()
                        ->send();
                })->visible(function (PreAlert $record) {
                    $temp_inv_no = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage3)->count();
                    if ($record->stage_status == StageStatus::Stage3 && ( auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('Finance')) && $temp_inv_no > 1){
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
                    if ($this->stage != StageStatus::Stage3 || $this->stage != StageStatus::Stage4 and (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('Finance'))){
                        return true;
                    }
                    return false;
                }),

            Action::make('cancel_prealert')->iconButton()->icon('heroicon-o-x-circle')->label('Cancel Prealert')
                ->color('danger')->requiresConfirmation()->size('lg')->recordTitle('Cancel Prealert')->tooltip('Cancel Prealert')
                ->mountUsing(fn (ComponentContainer $form, PreAlert $record) => $form->fill([
                    'temp_inv_no' => $record->temp_inv_no,
                ]))
                ->form([
                    Hidden::make('temp_inv_no')->reactive(),
                    Select::make('manifest_id')
                        ->label('Manifest')
                        ->options(function(callable $get){
                            return PreAlert::whereStageStatus(StageStatus::Stage3)->whereTempInvNo($get('temp_inv_no'))
                                ->pluck('pre_alert_code', 'manifest_id')->toArray();
                        })
                        ->required()
                        ->searchable()
                        ->preload()
                ])
                ->action(function (PreAlert $record, array $data) {
                    $prealert = PreAlert::whereManifestId($data['manifest_id'])->first();
                    try {
                        DB::beginTransaction();
                        if ($prealert->previous_stage == 'Stage 2') {

                            $prealert->stage_status = StageStatus::Stage2; // From Stage 3
                            $prealert->previous_stage = ''; // From Stage 3
                            $prealert->save();


                            $manifest = Manifest::find($data['manifest_id']);
                            $manifest->status = ManifestStatus::PreAlertStage2; // From PreAlert Cancelled
                            $manifest->save();

                            $existingStocks = Stock::wherePreAlertId($record->id)->get();
                            foreach ($existingStocks as $existingStock) {
                                $stock = Stock::find($existingStock->id);
                                $stock->status = StockStatus::CustomClearance; // From Custom Clearance
                                $stock->stock_status = StockStatus::CustomClearance; // From Custom Clearance
                                $stock->save();

                                $stockChild = Stock::whereChildId($existingStock->id)->first();
                                if ($stockChild) {
                                    $stockChild->status = StockStatus::CustomClearance; // From Custom Clearance
                                    $stockChild->stock_status = StockStatus::CustomClearance; // From Custom Clearance
                                    $stockChild->save();
                                }

                                StockEntry::whereId($existingStock->stock_id)->update(['status' => StockStatus::Transit]);

                            }


                        } else {
                            $prealert->stage_status = StageStatus::Stage1; // From Stage 3
                            $prealert->previous_stage = ''; // From Stage 3
                            $prealert->save();

                            $manifest = Manifest::find($data['manifest_id']);
                            $manifest->status = ManifestStatus::PreAlertCreated; // From PreAlert Cancelled
                            $manifest->save();

                            $existingStocks = Stock::wherePreAlertId($record->id)->get();
                            foreach ($existingStocks as $existingStock) {
                                $stock = Stock::find($existingStock->id);
                                $stock->status = StockStatus::PreAlertCreated; // From Custom Clearance
                                $stock->stock_status = StockStatus::Transit; // From Custom Clearance
                                $stock->save();

//                            $stockChild = Stock::whereChildId($existingStock->id)->first();
//                            if ($stockChild) {
//                                $stockChild->status = StockStatus::PreAlertCreated; // From Custom Clearance
//                                $stockChild->stock_status = StockStatus::PreAlertCreated; // From Custom Clearance
//                                $stockChild->save();
//                            }

                                StockEntry::whereId($existingStock->stock_id)->update(['status' => StockStatus::Transit]);
                            }
                        }
                        DB::commit();

                        Notification::make()
                            ->title('PreAlert Cancelled Successfully')
                            ->success()
                            ->send();
                        $this->dispatch('preAlertRefresh');
                    }catch (\Exception $exception){
                        DB::rollBack();
                        Log::emergency("Exception while updating " . $exception->getMessage() . " on line " . $exception->getLine());

                        Notification::make()
                            ->title($exception->getMessage() . " on line " . $exception->getLine())
                            ->warning()
                            ->send();
                    }
                })->visible(function (PreAlert $record) {
                    if ($record->stage_status == StageStatus::Stage3 and $record->is_new and (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('Finance'))){
                        return true;
                    }
                    return false;
                }),

            Action::make('move_to_stage4')->iconButton()->icon('heroicon-o-check-circle')->label('Move to Stage4')
                ->color('success')->size('lg')->recordTitle('Move to Stage4')->tooltip('Move to Stage4')
                ->action(function (PreAlert $record) {
                    $stage3PreAlertCount = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage3)->count();
                    $manifestCount = Manifest::whereRelation('quote','link_ref_no',$record->temp_inv_no)->count();
                    if($stage3PreAlertCount == $manifestCount){
                        $this->dispatch('openModal', component: 'pre-alert.stage3', arguments: ["tempInvNo" => $record->temp_inv_no]);
                    }else {
                        $newPrealertCount = $manifestCount - $stage3PreAlertCount;
                        Notification::make()
                            ->title('All Clubbed manifest not in Stage 3')
                            ->warning()
                            ->persistent()
                            ->send();

                    }
                })->visible(function (PreAlert $record) {
                    $mailSendCount = PreAlert::whereTempInvNo($record->temp_inv_no)->whereIsMail(0)->count();
                    if ($record->stage_status == StageStatus::Stage3 and (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('Finance'))){
//                        if ($record->status != StockEntryStatus::TRANSIT and $this->stage == StageStatus::Stage3){
                        if ($this->stage == StageStatus::Stage3 and $mailSendCount == 0){
                            return true;
                        }
                    }
                    return false;
                }),


        ])
            ->bulkActions([
            BulkAction::make('export')->action(function (Collection $records){
                $jobIds = $records->pluck('id')->toArray();
                $temp_invoices = [];
                if($this->stage == StageStatus::Stage4 || $this->stage == StageStatus::Stage3){
                    $temp_invoices = $records->pluck('temp_inv_no')->toArray();
                    //unique temp invoice no
                    $temp_invoices = array_unique($temp_invoices);
                }
                return Excel::download(new JoblistExport($jobIds, $this->stage, $temp_invoices), 'joblist-export.xlsx',);
            })->visible($this->stage != StageStatus::Stage4 || $this->stage != StageStatus::Stage3 and (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('Finance')))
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
//                    ->when(
//                        $data['vessel_id'],
//                        fn (Builder $query): Builder => $query->whereJsonContains('vessel_id',  $data['vessel_id']),
//                    )
                    ->when($data['vessel_id'], function (Builder $query) use ($data) {
                        foreach ($data['vessel_id'] as $id) {
                            $query->orWhereJsonContains('vessel_id', $id);
                        }
                    })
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
                return PreAlert::where('stage_status',StageStatus::Stage3)->pluck('pre_alert_code', 'manifest_id')->toArray();
            })->searchable(),
            SelectFilter::make('pre_alert_number')->label('AWB Number')->options(function(){
                return PreAlert::where('stage_status',StageStatus::Stage3)->pluck('pre_alert_number', 'pre_alert_number')->toArray();
            })->searchable(),
            Filter::make('from_date')
                ->form([
                    DatePicker::make('from')->label('Date From')->closeOnDateSelection()->native(false),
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
                Filter::make('no_of_jobs')
                    ->form([
                        Placeholder::make('total_jobs')->label('')
                            ->content(function () {
                                $jobs = PreAlert::where('stage_status', 'Stage 3')->count();
                                return 'Total Clubbed Jobs : '.$jobs;
                            })
//                            ->content('Total Jobs : '.number_format($this->vendor_total_cost,2).' USD'),
                    ->inlineLabel(),
                    ])->visible(function (){
                        if (auth()->user()->hasRole('Client')){
                            return false;
                        }else{
                            return true;
                        }
                    }),
                Filter::make('no_of_club_jobs')
                    ->form([
                        Placeholder::make('total_clubbed_jobs')->label('')
                            ->content(function () {
                                $jobs = PreAlert::where('stage_status', 'Stage 3')
                                    ->groupBy('temp_inv_no') // Group by the 'invoice_no' column
                                    ->havingRaw('COUNT(temp_inv_no) > 1') // Ensure the count of 'invoice_no' is greater than 1
                                    ->count();
                                return 'Total Clubbed Jobs : '.$jobs;
                            })->columnSpan(4)
//                            ->content('Total Jobs : '.number_format($this->vendor_total_cost,2).' USD'),
                    ->inlineLabel()->visible(function (){
                                if (auth()->user()->hasRole('Client')){
                                    return false;
                                }else{
                                    return true;
                                }
                            }),
                    ]),
        ])
            ->filtersLayout(filtersLayout: FiltersLayout::AboveContent)
            ->paginationPageOptions([10, 15, 20])
            ->persistFiltersInSession();
    }


}
