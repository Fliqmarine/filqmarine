<?php

namespace App\Filament\Pages;

use App\Enums\InvoiceStatus;
use App\Enums\ManifestStatus;
use App\Enums\PaymentStatus;
use App\Enums\PreAlertStatus;
use App\Enums\StageStatus;
use App\Exports\JoblistExport;
use App\Filament\Resources\InvoiceResource;
use App\Helpers\Helper;
use App\Models\AirportCode;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\EmailAlert;
use App\Models\Invoice;
use App\Models\MainInvoice;
use App\Models\Manifest;
use App\Models\ManifestVessel;
use App\Models\PreAlert;
use App\Models\Stock;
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

class PreAlertStage4 extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    public static function getNavigationIcon(): ?string
    {
        return false;
    }

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.pre-alert-stage4';

    protected static ?string $navigationLabel = 'Pre Alert - Stage 4';

    protected static ?string $title = 'Pre Alerts - Stage 4';

    protected static ?string $navigationGroup = 'Fliq Jobs';

    protected static ?int $navigationSort = 5;

    public $stage;

    protected $listeners = ['preAlertRefresh' => '$refresh'];

    public function mount()
    {
        $this->stage = 'Stage 4';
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
//                BadgeColumn::make('status')->label('Status')->colors(['success'])->searchable(),
                TextColumn::make('created_at')->label('Date')->getStateUsing(function (PreAlert $record) {
                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage4)->get();
                    $data = [];
                    foreach ($prealerts as $prealert) {
                        $data[] = Carbon::parse($prealert->created_at)->format('d-m-Y');
                    }
                    return implode('<hr>', $data);
                })->html(),
                TextColumn::make('manifest.manifest_code')->label('Manifest No')->getStateUsing(function (PreAlert $record) {
                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage4)->get();
                    $data = [];
                    foreach ($prealerts as $prealert) {
                        $data[] = $prealert->manifest->manifest_code;
                    }
                    return implode('<hr>', $data);
                })->html(),
                TextColumn::make('vessel_id')->label('Vessel')->getStateUsing(function (PreAlert $record) {
                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage4)->get();
                    $mainInvoice = MainInvoice::whereInvoiceNo($record->temp_inv_no)->first();
                    $data = [];
                    foreach ($prealerts as $prealert) {
                        $res = '';
                        $stageColor = 'bg-green-500';
                        if($prealert->payment_status == PaymentStatus::Draft && $mainInvoice){

                            $stageColor = 'bg-pink-500';
                        }
                        foreach ($prealert->vessel_id as $value){
                            $contact_vessel = ContactVessel::find($value);
                            $vessel = str_replace('(','<br>(',$contact_vessel->vessel_name);
                            $res .= '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl '.$stageColor.' text-white whitespace-pre">
            '.$vessel.'
        </span> ';
                        }
                        $data[] = $res;
                    }
                    $data = array_unique($data);
                    return implode('<hr>', $data);
                })->html(),


                TextColumn::make('hub')->label('Hub')->getStateUsing(function (PreAlert $record) {
                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage3)->get();
                    $data = [];
                    foreach ($prealerts as $prealert) {
                        $res = '';
                        $manifest = Manifest::find($prealert->manifest_id);
                        $res .= '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white bg-green-500 whitespace-pre">
            '.optional($manifest->stationCode)->station_detail.'
        </span> ';

                        $data[] = $res;
                    }
                    $data = array_unique($data);
                    return implode('<hr>', $data);
                })->html(),
//                TextColumn::make('temp_inv_no')->label('Inv No.')->visible(function () {
//                    if ($this->stage == StageStatus::Stage4) {
//                        return true;
//                    }
//                    return false;
//                })->searchable(),
//                TextColumn::make('pre_alert_code')->label('Pre Alert Code')->getStateUsing(function (PreAlert $record) {
//                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage4)->get();
//                    $data = [];
//                    foreach ($prealerts as $prealert) {
//                        $data[] = $prealert->pre_alert_code;
//                    }
//                    return implode('<hr>', $data);
//                })->html(),
                TextColumn::make('manifest.mode_of_arrival')->label('Mode')->getStateUsing(function (PreAlert $record) {
                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage4)->get();
                    $mainInvoice = MainInvoice::whereInvoiceNo($record->temp_inv_no)->first();
                    $data = [];
                    foreach ($prealerts as $prealert) {
                        $res = '';
                        $stageColor = 'bg-green-500';
                        if($prealert->payment_status == PaymentStatus::Draft && $mainInvoice){

                            $stageColor = 'bg-pink-500';
                        }
                        foreach ($prealert->manifest->mode_of_arrival as $value){
                            $res .= '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white '.$stageColor.' whitespace-pre">
            '.$value.'
        </span> ';
                        }
                        $data[] = $res;
                    }
                    return implode('<hr>', $data);
                })->html(),
                TextColumn::make('pre_alert_number')->label('AWB No.')->getStateUsing(function (PreAlert $record) {
                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage4)->get();
                    $data = [];
                    foreach ($prealerts as $prealert) {
                        $data[] = $prealert->pre_alert_number;
                    }
                    return implode('<hr>', $data);
                })->html(),
                TextColumn::make('pre_alert_name')->label('Carrier/Airline Details')->getStateUsing(function (PreAlert $record) {
                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage4)->get();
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
                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage4)->get();
                    $data = [];
                    foreach ($prealerts as $prealert) {
                        $data[] = Carbon::parse($prealert->pre_alert_etd)->format('d-m-Y').' '.$prealert->etd_time;
                    }
                    return implode('<hr>', $data);
                })->html(),
                TextColumn::make('pre_alert_eta')->label('ETA')->getStateUsing(function (PreAlert $record) {
                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage4)->get();
                    $data = [];
                    foreach ($prealerts as $prealert) {
                        $data[] = Carbon::parse($prealert->pre_alert_eta)->format('d-m-Y').' '.$prealert->eta_time;
                    }
                    return implode('<hr>', $data);
                })->html(),
                ViewColumn::make('id')->label('')->view('tables.columns.pre-alert-pdf'),
                ViewColumn::make('awb')->label('AWB')->view('tables.columns.pre-alert-awb-pdf'),
                ViewColumn::make('pod')->label('POD')->view('tables.columns.pre-alert-pod'),
                ViewColumn::make('proof_of_delivery')->label('Stage 3 POD')
                    ->view('tables.columns.pre-alert-stage3-pod'),
                ViewColumn::make('client_po')->label('Client PO')
                    ->view('tables.columns.pre-alert-client-po'),
                ViewColumn::make('email_confirmation')->label('Email Confirmation')
                    ->view('tables.columns.pre-alert-email-confirmation'),
//                ViewColumn::make('combined_doc')->label('Combined Docs')
//                    ->view('tables.columns.pre-alert-combined-doc'),
                ViewColumn::make('actions')->view('tables.columns.pre-alert-stage3')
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
                })->searchable()->multiple()->placeholder('All')->columnSpan(1)->visible(auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin')),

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
                    return PreAlert::where('stage_status',StageStatus::Stage4)->pluck('pre_alert_code', 'manifest_id')->toArray();
                })->searchable(),
                SelectFilter::make('pre_alert_number')->label('AWB Number')->options(function(){
                    return PreAlert::where('stage_status',StageStatus::Stage4)->pluck('pre_alert_number', 'pre_alert_number')->toArray();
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


            ])
            ->filtersLayout(filtersLayout: FiltersLayout::AboveContent)
            ->paginationPageOptions([10, 15, 20])
            ->persistFiltersInSession()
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

                Action::make('combined_docs')->icon('heroicon-o-check')->label('Combined Docs')
                    ->color('success')->recordTitle('Combined Docs')->visible(function (PreAlert $record) {
                        if ($record->stage_status == StageStatus::Stage4){
                            if ($this->stage == StageStatus::Stage4){
                                return true;
                            }
                        }
                        return false;
                    })->url(function (PreAlert $record) {
                        return route('combined-docs', [$record->temp_inv_no]);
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

                Action::make('move_back_to_stage3')->iconButton()->icon('heroicon-o-x-circle')->label('Move back to Stage3')
                    ->color('danger')->requiresConfirmation()->size('lg')->recordTitle('Move back to Stage3')->tooltip('Move back to Stage3')
                    ->action(function (PreAlert $record) {

                        $preAlert = PreAlert::find($record->id);
                        $preAlert->stage_status = StageStatus::Stage3; // From Stage 4
                        $preAlert->save();

                        //update manifest status to preAlert created
                        $manifest = Manifest::find($record->manifest_id);
                        $manifest->status = ManifestStatus::PreAlertStage3;  // From Stage 4
                        $manifest->save();

//                    $invoice = Invoice::whereTempInvoiceNo($record->temp_inv_no)->first();
//                    $main_invoices = MainInvoice::whereInvoiceId($invoice->id)->get();
//
//                    foreach ($main_invoices as $main_invoice) {
//                        SubInvoice::whereMainInvoiceId($main_invoice->id)->delete();
//
//                        $main_invoice->delete();
//                    }
//                    PreAlertVendor::whereInvoiceId($invoice->id)->delete();
//
//                    $invoice->delete();

                        Notification::make()
                            ->title('Moved to Stage3')
                            ->success()
                            ->send();
//                    return redirect(PreAlertList::getUrl());
                        $this->dispatch('preAlertRefresh');
                    })->visible(function (PreAlert $record) {
                        if ($record->stage_status == StageStatus::Stage4){
                            if ($record->status == ManifestStatus::PreAlertCreated and $this->stage == StageStatus::Stage4){
                                return true;
                            }
                        }
                        return false;
                    })
                    ->modalHeading('Move back to Stage3'),



                Action::make('view_invoice')->button()->label('View Invoice')
                    ->color('warning')->size('sm')->recordTitle('View Invoice')->tooltip('View Invoice')
                    ->action(function (PreAlert $record) {
                        $this->dispatch('openModal', component: 'pre-alert.view', arguments: ["preAlertId" => $record->id]);
                    })->visible(function (PreAlert $record) {
                        $mainInvoiceCount = MainInvoice::whereInvoiceNo($record->temp_inv_no)->whereInvoiceType('main')->count();
                        if ($this->stage == StageStatus::Stage4 and $mainInvoiceCount > 0){
                            return true;
                        }
                        return false;
                    }),
                Action::make('create_invoice')->button()->icon('heroicon-o-plus')->label('Update Invoice Details')
                    ->color('success')->size('sm')->recordTitle('Create Invoice')
                    ->action(function (PreAlert $record) {
                        $this->dispatch('openModal', component: 'invoice.create', arguments: ["tempInvNo" => $record->temp_inv_no]);
                    })->visible(function (PreAlert $record) {
                        if ($record->stage_status == StageStatus::Stage4){
//                        if ($record->status != StockEntryStatus::TRANSIT and $this->stage == StageStatus::Stage4){
                            if ($this->stage == StageStatus::Stage4){
                                return false;
                            }
                        }
                        return false;
                    }),
                Action::make('edit_vendor')->button()->icon('heroicon-o-pencil')->label('Edit Vendor Details')
                    ->color('gray')->size('sm')->recordTitle('Edit Vendor Details')
                    ->action(function (PreAlert $record) {
                        $this->dispatch('openModal', component: 'pre-alert.edit-vendor', arguments: ["tempInvNo" => $record->temp_inv_no,"client_id" => $record->client_id]);
                    })->visible(function (PreAlert $record) {
                        if ($record->stage_status == StageStatus::Stage4){
//                        if ($record->status != StockEntryStatus::TRANSIT and $this->stage == StageStatus::Stage4){
                            if ($this->stage == StageStatus::Stage4 ){
                                return true;
                            }
                        }
                        return false;
                    }),
                Action::make('create_split_invoice')->button()->icon('heroicon-o-plus')->label('Create Main Invoice')
                    ->color('success')->size('sm')->recordTitle('Create Main Invoice')
                    ->action(function (PreAlert $record) {
                        $this->dispatch('openModal', component: 'main-invoice.create', arguments: ["tempInvNo" => $record->temp_inv_no]);
                    })->visible(function (PreAlert $record) {
                        if ($record->stage_status == StageStatus::Stage4){
                            $manifestVesselCount = ManifestVessel::whereTempInvoiceNo($record->temp_inv_no)
//                            ->whereManifestId($record->manifest_id)
                                ->whereStatus(0)->count();
                            if ($this->stage == StageStatus::Stage4 and $manifestVesselCount > 0){
                                return true;
                            }
                        }
                        return false;
                    }),

                Action::make('view_extra_invoice')->button()->label('View Extra Invoice')
                    ->color('warning')->size('sm')->recordTitle('View Extra Invoice')->tooltip('View Extra Invoice')
                    ->action(function (PreAlert $record) {
                        $this->dispatch('openModal', component: 'extra-invoice.view-invoice', arguments: ["preAlertId" => $record->id]);
                    })->visible(function (PreAlert $record) {
                        $mainInvoiceCount = MainInvoice::whereInvoiceNo($record->temp_inv_no)->whereInvoiceType('extra')->count();
                        if ($this->stage == StageStatus::Stage4 and $mainInvoiceCount > 0){
                            return true;
                        }
                        return false;
                    }),
                Action::make('create_extra_invoice')->button()->icon('heroicon-o-plus')->label('Create Extra Invoice')
                    ->color('danger')->size('sm')->recordTitle('Create Extra Invoice')
                    ->action(function (PreAlert $record) {
                        $this->dispatch('openModal', component: 'extra-invoice.create-invoice', arguments: ["tempInvNo" => $record->temp_inv_no]);
                    })->visible(function (PreAlert $record) {
                        if ($record->stage_status == StageStatus::Stage4){
                            if ($this->stage == StageStatus::Stage4){
                                return true;
                            }
                        }
                        return false;
                    }),
                Action::make('generate_invoice')->button()->icon('heroicon-o-check')->label('Generate Invoice')
                    ->color('success')->requiresConfirmation()->recordTitle('Generate Invoice')
                    ->action(function (PreAlert $record) {
                        try {
                            DB::beginTransaction();

                            $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage4)->get();
                            foreach ($prealerts as $prealert) {
                                $prealert->status = PreAlertStatus::InvoiceCreated;
                                $prealert->save();

                                //update manifest status to preAlert stage 4
                                $manifest = Manifest::find($prealert->manifest_id);
                                $manifest->status = ManifestStatus::Completed;  // From Stage 3
                                $manifest->save();

                                $invoice = Invoice::whereTempInvoiceNo($record->temp_inv_no)->first();
                                $invoice->status = InvoiceStatus::Created;
                                $invoice->save();

                            }

                            DB::commit();

                            Notification::make()
                                ->title('Invoice Generated Successfully')
                                ->success()
                                ->send();
                            $this->dispatch('preAlertRefresh');
                            return redirect(SaleInvoice::getUrl());

                        } catch (\Exception $exception) {
                            Log::emergency("Exception while updating " . $exception->getMessage() . " on line " . $exception->getLine());

                            Notification::make()
                                ->title($exception->getMessage() . " on line " . $exception->getLine())
                                ->warning()
                                ->send();
                        }
                    })
                    ->modalHeading('Generate Invoice')
                    ->visible(function (PreAlert $record) {
//                    $invoice = Invoice::whereTempInvoiceNo($record->temp_inv_no)->first();
//                    if ($invoice) {
//                        $main_invoices = MainInvoice::whereInvoiceId($invoice->id)->get();
//                        foreach ($main_invoices as $main_invoice) {
//                            $sub_invoices = SubInvoice::whereMainInvoiceId($main_invoice->id)->get();
//                            foreach ($sub_invoices as $sub_invoice) {
//                                if($sub_invoice->getFirstMediaUrl('subInvoice')) {
//
//                                } else {
//                                    return false;
//                                }
//                            }
//                        }
//                    }
//
//                    if ($record->stage_status == StageStatus::Stage4){
////                        if ($record->status != StockEntryStatus::TRANSIT and $this->stage == StageStatus::Stage4){
//                        if ($this->stage == StageStatus::Stage4){
//                            return true;
//                        }
//                    }
                        return false;
                    })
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
                })->visible($this->stage != StageStatus::Stage4 || $this->stage != StageStatus::Stage3 and (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager')))
            ]);
    }
}
