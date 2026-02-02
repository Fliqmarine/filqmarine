<?php

namespace App\Http\Livewire\PreAlert;

use App\Enums\InvoiceStatus;
use App\Enums\ManifestStatus;
use App\Enums\ModeArrival;
use App\Enums\PaymentStatus;
use App\Enums\PreAlertStatus;
use App\Enums\StageStatus;
use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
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
use App\Models\ManifestDetail;
use App\Models\ManifestVessel;
use App\Models\PreAlert;
use App\Models\PreAlertDetail;
use App\Models\PreAlertRevision;
use App\Models\QuoteRequest;
use App\Models\Stock;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use App\Models\User;
use Carbon\Carbon;
use Filament\Forms\ComponentContainer;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\Layout;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class Index extends Component implements HasTable
{
    use InteractsWithTable;

    public $stage;

    protected $listeners = ['preAlertRefresh' => '$refresh'];

    public function mount($stage)
    {
        if ($stage == 'All') {
            $this->stage = null;
        } else {
            $this->stage = $stage;
        }
    }

    public function render()
    {
        return view('livewire.pre-alert.index');
    }

    protected function getTableQuery(): Builder|Relation
    {
        $query = PreAlert::query();
        if (auth()->user()->hasRole('Client')) {
            $query->where('client_id', Helper::contactListId(auth()->id()))->whereNotIn('stage_status', [StageStatus::Stage4]);
        }
        if ($this->stage) {
            $query->whereStageStatus($this->stage);
        }
        if ($this->stage == StageStatus::Stage3 or $this->stage == StageStatus::Stage4){
            $query->groupBy('temp_inv_no');
        }
        return $query->whereNotIn('status', [PreAlertStatus::InvoiceCreated])->orderByDesc('id');
    }

    protected function getTableRecordsPerPageSelectOptions(): array
    {
        return [10, 15, 20];
    }

    protected function paginateTableQuery(Builder $query): Paginator
    {
        return $query->fastPaginate(($this->getTableRecordsPerPage() === 'all') ? $query->count() : $this->getTableRecordsPerPage());
    }

    protected function applySearchToTableQuery(Builder $query): Builder
    {
        if (filled($searchQuery = $this->getTableSearch())) {

//            $vessel = ContactVessel::where('vessel_name','like', "%".$searchQuery."%")->pluck('id')->toArray();
//            $manifestCode = Manifest::where('manifest_code','like', "%".$searchQuery."%")->pluck('id')->toArray();
//            $hub = ContactList::whereIn('group_id', [2,3,4,5,6])->where('station_code','like', "%".$searchQuery."%")->get()->pluck('id')->toArray();
//            $airport = AirportCode::where('airport_code','like', "%".$searchQuery."%")->pluck('id')->toArray();
            $stock = Stock::whereNotNull('pre_alert_id')
                ->where('vessel_po','like', "%".$searchQuery."%")
//                ->orWhere('transit_no','like', "%".$searchQuery."%")
                ->orWhereRelation('stock','stock_entry_no','like', "%".$searchQuery."%")
                ->pluck('manifest_id')->toArray();
//            $consignee = ContactList::where('name','like', "%".$searchQuery."%")->pluck('id')->toArray();
//            $user = User::where('name','like', "%".$searchQuery."%")->pluck('id')->toArray();
//            if(count($user) > 0){
//                $query->orWhereIn('created_by', $user);
//            }
//            if(count($consignee) > 0){
//                $manifestIds = Manifest::whereIn('consignee_id',$consignee)->pluck('id')->toArray();
//                $query->orWhereIn('manifest_id', $manifestIds)->orWhereIn('client_id',$consignee);
//            }
//            if(count($hub) > 0){
//                $query->orWhereRelation('manifest', function($q) use($hub){
//                    return $q->whereIn('station_code', $hub);
//                });
//            }
            if(count($stock) > 0){
                $query->whereIn('manifest_id', $stock);
            }
//            $query->orWhere('status', 'like', '%' . $searchQuery . '%');
//            $query->orWhere('stage_status', 'like', '%' . $searchQuery . '%');

//            $query->dd();
        }

        return $query;
    }


    protected function getTableColumns(): array
    {
        $stage = true;
        $this->stage = $this->stage ?? '';
        if($this->stage == ''){
            $stage = false;
        }
        if ($this->stage == StageStatus::Stage3) {
            return [
                BadgeColumn::make('stage_status')->label('Stage')->colors(['primary'])->hidden($stage),
//                BadgeColumn::make('status')->colors(['success']),
                TextColumn::make('created_at')->label('Date')->date('d-m-Y')->getStateUsing(function (PreAlert $record) {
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
                TextColumn::make('manifest.manifest_code')->label('Manifest No')->searchable()->getStateUsing(function (PreAlert $record) {
                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage3)->get();
                    $data = [];
                    foreach ($prealerts as $prealert) {
                        $data[] = optional($prealert->manifest)->manifest_code;
                    }
                    return implode('<hr>', $data);
                })->html()->searchable(query: function (Builder $query, string $search): Builder {
//                    $manifest = Manifest::where('manifest_code', 'like', "%{$search}%")->pluck('id')->toArray();
//                    return $query->orWhereIn('manifest_id', $manifest);
                    return $query->whereStageStatus(StageStatus::Stage3)->orWhere('pre_alert_code', 'like', "%{$search}%");
                }),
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
                })->html()->searchable(query: function (Builder $query, string $search): Builder {
                            $prealert = [];
                            $vessels = ContactVessel::where('vessel_name','like', "%".$search."%")->pluck('id')->toArray();
                            foreach($vessels as $vessel){
                                $prealert[] = PreAlert::whereJsonContains('vessel_id', (string)$vessel)->whereStageStatus(StageStatus::Stage3)->pluck('id')->toArray();
                            }
                            $prealert = array_filter($prealert);
                            $prealerts = call_user_func_array('array_merge', $prealert);
                            return $query->orWhereIn('id', $prealerts);
                })->wrap(),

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
                })->html()->searchable(query: function (Builder $query, string $search): Builder {
                    $contacts = ContactList::where('station_code','like', "%".$search."%")->pluck('id')->toArray();
                        $manifest = Manifest::whereIn('station_code',$contacts)->pluck('id')->toArray();
                    return $query->where('stage_status','Stage 3')->whereIn('manifest_id', $manifest);
                }),
                TextColumn::make('manifest.mode_of_arrival')->label('Mode')->searchable()->getStateUsing(function (PreAlert $record) {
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
                                $airportCode = optional($prealert->manifest->quote->originAirport)->airport_code;
                                $country = optional($prealert->manifest->quote->originAirport)->country_name;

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
                TextColumn::make('pre_alert_number')->label('AWB No.')->searchable()->getStateUsing(function (PreAlert $record) {
                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage3)->get();
                    $data = [];
                    foreach ($prealerts as $prealert) {
                        $data[] = $prealert->pre_alert_number;
                    }
                    return implode('<hr>', $data);
                })->html(),
                TextColumn::make('pre_alert_name')->label('Carrier/Airline Details')->searchable()->getStateUsing(function (PreAlert $record) {
                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage3)->get();
                    $data = [];
                    foreach ($prealerts as $prealert) {
                        $data[] = $prealert->pre_alert_name;
                    }
                    return implode('<hr>', $data);
                })->html(),
                TextColumn::make('package')->formatStateUsing(function (PreAlert $record){
                    $manifests = PreAlert::whereTempInvNo($record->temp_inv_no)->pluck('manifest_id')->toArray();
                    $stock = Stock::whereIn('manifest_id',$manifests)->pluck('stock_id')->toArray();
                    $package = StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('pieces');
                    return $package;
                })->label('No of packages'),
                TextColumn::make('weight')->formatStateUsing(function (PreAlert $record){
                    $manifests = PreAlert::whereTempInvNo($record->temp_inv_no)->pluck('manifest_id')->toArray();
                    $stock = Stock::whereIn('manifest_id',$manifests)->pluck('stock_id')->toArray();
                    $weight = StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('weight');
                    return $weight;
                })->label('Total Weight (KGS)'),

                TextColumn::make('pre_alert_etd')->label('ETD')->date('d-m-Y')->searchable()->getStateUsing(function (PreAlert $record) {
                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage3)->get();
                    $data = [];
                    foreach ($prealerts as $prealert) {
                        $data[] = Carbon::parse($prealert->pre_alert_etd)->format('d-m-Y');
                    }
                    return implode('<hr>', $data);
                })->html(),
                TextColumn::make('pre_alert_eta')->label('ETA')->date('d-m-Y')->searchable()->getStateUsing(function (PreAlert $record) {
                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage3)->get();
                    $data = [];
                    foreach ($prealerts as $prealert) {
                        $data[] = Carbon::parse($prealert->pre_alert_eta)->format('d-m-Y');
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
                IconColumn::make('is_mail')->boolean()->label('Is Mail Send'),
//                CheckboxColumn::make('is_mail')->action(function(PreAlert $record){
//                    PreAlert::whereStageStatus('Stage 3')->whereTempInvNo($record->temp_inv_no)->update(['is_mail' => 1]);
//                })->alignment('center')->label('Is Mail Send')
            ];
        }
        elseif ($this->stage == StageStatus::Stage4) {
            return [
                BadgeColumn::make('stage_status')->label('Stage')->colors(['primary'])->hidden($stage),
//                BadgeColumn::make('status')->label('Status')->colors(['success'])->searchable(),
                TextColumn::make('created_at')->label('Date')->date('d-m-Y')->getStateUsing(function (PreAlert $record) {
                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage4)->get();
                    $data = [];
                    foreach ($prealerts as $prealert) {
                        $data[] = Carbon::parse($prealert->created_at)->format('d-m-Y');
                    }
                    return implode('<hr>', $data);
                })->html(),
                TextColumn::make('manifest.manifest_code')->label('Manifest No')->searchable()->getStateUsing(function (PreAlert $record) {
                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage4)->get();
                    $data = [];
                    foreach ($prealerts as $prealert) {
                        $data[] = $prealert->manifest->manifest_code;
                    }
                    return implode('<hr>', $data);
                })->html()->searchable(query: function (Builder $query, string $search): Builder {
//                    $manifest = Manifest::where('manifest_code', 'like', "%{$search}%")->pluck('id')->toArray();
                    return $query->whereStageStatus(StageStatus::Stage4)->orWhere('pre_alert_code', 'like', "%{$search}%");
                }),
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
                })->html()->searchable(query: function (Builder $query, string $search): Builder {
                    $prealert = [];
                    $vessels = ContactVessel::where('vessel_name','like', "%".$search."%")->pluck('id')->toArray();
                    foreach($vessels as $vessel){
                        $prealert[] = PreAlert::whereJsonContains('vessel_id', (string)$vessel)->pluck('id')->toArray();
                    }
                    $prealert = array_filter($prealert);
                    $prealerts = call_user_func_array('array_merge', $prealert);
                    return $query->whereStageStatus(StageStatus::Stage4)->orWhereIn('id', $prealerts);
                }),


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
                })->html()->searchable(query: function (Builder $query, string $search): Builder {
                    $contacts = ContactList::where('station_code','like', "%".$search."%")->pluck('id')->toArray();
                    $manifest = Manifest::whereIn('station_code',$contacts)->pluck('id')->toArray();
                    return $query->where('stage_status','Stage 3')->whereIn('manifest_id', $manifest);
                }),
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
                TextColumn::make('manifest.mode_of_arrival')->label('Mode')->searchable()->getStateUsing(function (PreAlert $record) {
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
                TextColumn::make('pre_alert_number')->label('AWB No.')->searchable()->getStateUsing(function (PreAlert $record) {
                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage4)->get();
                    $data = [];
                    foreach ($prealerts as $prealert) {
                        $data[] = $prealert->pre_alert_number;
                    }
                    return implode('<hr>', $data);
                })->html(),
                TextColumn::make('pre_alert_name')->label('Carrier/Airline Details')->searchable()->getStateUsing(function (PreAlert $record) {
                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage4)->get();
                    $data = [];
                    foreach ($prealerts as $prealert) {
                        $data[] = $prealert->pre_alert_name;
                    }
                    return implode('<hr>', $data);
                })->html(),
                TextColumn::make('package')->formatStateUsing(function (PreAlert $record){
                    $manifests = PreAlert::whereTempInvNo($record->temp_inv_no)->pluck('manifest_id')->toArray();
                    $stock = Stock::whereIn('manifest_id',$manifests)->pluck('stock_id')->toArray();
                    $package = StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('pieces');
                    return $package;
                })->label('No of packages'),
                TextColumn::make('weight')->formatStateUsing(function (PreAlert $record){
                    $manifests = PreAlert::whereTempInvNo($record->temp_inv_no)->pluck('manifest_id')->toArray();
                    $stock = Stock::whereIn('manifest_id',$manifests)->pluck('stock_id')->toArray();
                    $weight = StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('weight');
                    return $weight;
                })->label('Total Weight (KGS)'),
                TextColumn::make('pre_alert_etd')->label('ETD')->date('d-m-Y')->searchable()->getStateUsing(function (PreAlert $record) {
                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage4)->get();
                    $data = [];
                    foreach ($prealerts as $prealert) {
                        $data[] = Carbon::parse($prealert->pre_alert_etd)->format('d-m-Y');
                    }
                    return implode('<hr>', $data);
                })->html(),
                TextColumn::make('pre_alert_eta')->label('ETA')->date('d-m-Y')->searchable()->getStateUsing(function (PreAlert $record) {
                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage4)->get();
                    $data = [];
                    foreach ($prealerts as $prealert) {
                        $data[] = Carbon::parse($prealert->pre_alert_eta)->format('d-m-Y');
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
            ];
        }
        else {
            return [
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
                TextColumn::make('manifest.station_code')->label('hub')->formatStateUsing(function (PreAlert $record){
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
                TextColumn::make('origin')->formatStateUsing(function (PreAlert $record){
                    if(empty($record->manifest->quote)){
                        return '';
                    }
                    $airportCode = optional($record->manifest->quote->originAirport)->airport_code;
                    $country = optional($record->manifest->quote->originAirport)->country_name;
                    return $airportCode.' ('.$country.')';
                })->searchable(query: function (Builder $query, string $search): Builder {
                    $airport = AirportCode::where('airport_code','like', "%".$search."%")->pluck('id')->toArray();
                    return $query->orWhereRelation('quote', function($q) use($airport){
                        return $q->whereIn('origin_airport_code',$airport);
                    });
                }),
                TextColumn::make('destination')->suffix(function (PreAlert $record){
                    if(empty($record->manifest->quote)){
                        return '';
                    }
                    $airportCode = optional($record->manifest->consigneeAirport)->airport_code ?? ' ';
                    $country = optional($record->manifest->consigneeAirport)->country_name ?? ' ';
                    return $airportCode.' ('.$country.')';
                })->label('Destination')->searchable(query: function (Builder $query, string $search): Builder {
                    $airport = AirportCode::where('airport_code','like', "%".$search."%")->pluck('id')->toArray();
                    return $query->orWhereRelation('quote', function($q) use($airport){
                        return $q->whereIn('destination_airport_code',$airport);
                    });
                }),
                TextColumn::make('package')->formatStateUsing(function (PreAlert $record){
                    if(empty($record->manifest)){
                        return '';
                    }
                    $stock = Stock::whereManifestId($record->manifest->id)->pluck('stock_id')->toArray();
                    $package = StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('pieces');
                    return $package;
                })->label('No of packages'),
                TextColumn::make('weight')->formatStateUsing(function (PreAlert $record){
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
            ];
        }
    }

    protected function getTableActions(): array
    {

        return [
            Action::make('mail_send')->button()->label('Mail Send')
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
                })->visible(function (PreAlert $record) {
                    if ($record->stage_status == StageStatus::Stage3 && ( auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager'))){
                            return true;

                    }
                    return false;
                }),

            Action::make('club_manifest')->label('Club Manifest')
                ->button()
                ->color('success')
                ->form([
                    Select::make('job_no')->multiple()->searchable()->preload()->placeholder('Select')->options(function(){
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
                })->visible(function (PreAlert $record) {
                    if ($record->stage_status == StageStatus::Stage3 && ( auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager'))){
                        return true;

                    }
                    return false;
                }),
            Action::make('distance')->label('Distance')->button()
                ->color(function (PreAlert $record){
                    if($record and $record->distance){
                        return 'success';
                    }
                    return 'danger';
                })->form(function (PreAlert $record) {
                return [
                    Group::make()->schema([
                        TextInput::make('distance')->required()->numeric()->default(function (PreAlert $record){
                            return optional($record)->distance;
                        })
                            ->columnSpan(2)
                    ])->columns(2)
                ];
            })->action(function (PreAlert $record, array $data) {
                $stock = Stock::whereManifestId($record->manifest->id)->pluck('stock_id')->toArray();
                $pieces = StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('pieces');
                $weight = StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('weight');
                $freight = 'Air';
                $co2_emission = 0;
                $weightInTon = round($weight/1000,2);
                if($record->manifest->mode_of_arrival[0] == ModeArrival::Air || $record->manifest->mode_of_arrival[0] == ModeArrival::Courier){
                    $freight = 'Air';
                    $co2_emission = 602 * $data['distance'] * $weightInTon;
                }
                if(in_array(ModeArrival::Sea,$record->manifest->mode_of_arrival)){
                    $freight = 'Sea';
                    $co2_emission = 8 * $data['distance'] * $weightInTon;
                }
                if($record->manifest->mode_of_arrival[0] == ModeArrival::Truck || $record->manifest->mode_of_arrival[0] == ModeArrival::OnboardDelivery || $record->manifest->mode_of_arrival[0] == ModeArrival::InternalRelease){
                    $freight = 'Road';
                    $co2_emission = 62 * $data['distance'] * $weightInTon;
                }
                PreAlert::whereId($record->id)->update([
                    'distance' => $data['distance'],
                    'weight' => $weightInTon,
                    'pieces' => $pieces,
                    'freight' => $freight,
                    'co2_emission' => $co2_emission,
                ]);

                Notification::make()
                    ->title('Distance Updated Successfully')
                    ->success()
                    ->send();
                $this->dispatch('preAlertRefresh');
            })->visible($this->stage == null && (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager')))
                ->modalWidth('sm')
                ->modalHeading('Edit Distance'),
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
            Action::make('view')->color('warning')->button()->action(function (PreAlert $record) {
                $this->dispatch('openModal', component: 'pre-alert.view-prealert', arguments: ["preAlertId" => $record->id]);
            })->visible(function (PreAlert $record) {
                if ($record->stage_status == StageStatus::Stage1){
                    if ($record->status != StockEntryStatus::TRANSIT and $this->stage == StageStatus::Stage1){
                        return true;
                    }
                }
                return false;
            }),
            EditAction::make('edit')->button()->action(function (PreAlert $record) {
                $this->dispatch('openModal', component: 'pre-alert.edit', arguments: ["preAlertId" => $record->id]);
            })->visible(function (PreAlert $record) {
                if ($record->stage_status == StageStatus::Stage1){
                    if ($record->status != StockEntryStatus::TRANSIT and $this->stage == StageStatus::Stage1){
                        return true;
                    }
                }
                return false;
            }),
            Action::make('cancel')->iconButton()->icon('heroicon-o-x-circle')->label('Cancel Pre Alert')
                ->color('danger')->requiresConfirmation()->size('lg')->recordTitle('Cancel Pre Alert')->tooltip('Cancel Pre Alert')
                ->action(function (PreAlert $record) {
                    PreAlertDetail::wherePreAlertId($record->id)->delete();

                    $manifest = Manifest::find($record->manifest_id);
                    $manifest->status = ManifestStatus::ManifestSent;
                    $manifest->save();

                    $manifestDetails = ManifestDetail::whereManifestId($record->manifest_id)->get();
                    foreach ($manifestDetails as $manifestDetail) {
                        // status update
                        $stock_entry = StockEntry::find($manifestDetail->stock_entry_id);
                        $stock_entry->status = StockEntryStatus::InProcess;
                        $stock_entry->save();

                        // Stock History update
                        $stockExist = Stock::whereStockId($stock_entry->id)->whereStatus(StockStatus::PreAlertCreated)->first();
                        if ($stockExist) {
                            $stock = Stock::find($stockExist->id);
                            $stock->pre_alert_id = null;
                            $stock->stock_status = $stock_entry->status;
                            $stock->status = StockStatus::ManifestCreated;
                            $stock->save();
                        }

                        Helper::stage2LogicReverse($stock_entry->id);
                    }
                    PreAlertRevision::wherePreAlertId($record->id)->delete();

                    $record->delete();

                    $prealertCount = Stock::whereStockId($manifestDetails[0]->stock_entry_id)->count();

                    $prealertLastId = Stock::whereStockId($manifestDetails[0]->stock_entry_id)->whereNotNull('pre_alert_id')->orderBy('id', 'desc')->first('pre_alert_id');

                    if ($prealertLastId){
                        PreAlert::whereId($prealertLastId->pre_alert_id)->update(['parent_id' => null]);
                    }
                    if ($prealertCount > 1) {
                        $prealertArr = Stock::whereStockId($manifestDetails[0]->stock_entry_id)->where('pre_alert_id', '!=', $prealertLastId->pre_alert_id)->orderByDesc('id')->pluck('pre_alert_id')->toArray();
                        PreAlert::whereIn('id', $prealertArr)->update(['parent_id' => $prealertLastId->pre_alert_id]);
                    }

                    Notification::make()
                        ->title('PreAlert Cancelled Successfully')
                        ->success()
                        ->send();
                    $this->dispatch('preAlertRefresh');
                })->visible(function (PreAlert $record) {
                    if ($record->stage_status == StageStatus::Stage1){
                        if ($record->status != StockEntryStatus::TRANSIT and $this->stage == StageStatus::Stage1){
                            return true;
                        }
                    }
                    return false;
                })
                ->modalHeading('Cancel Pre Alert'),
            Action::make('cancel_stage3')->iconButton()->icon('heroicon-o-x-circle')->label('Move to Stage 2')
                ->color('danger')->requiresConfirmation()->size('lg')->recordTitle('Move to Stage 2')->tooltip('Move to Stage 2')
                ->action(function (PreAlert $record) {
                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage3)->get();
                    foreach ($prealerts as $prealert) {
                        $prealert = PreAlert::whereId($prealert->id)->first();
                        $manifest = Manifest::find($prealert->manifest_id);
                        $manifest->status = ManifestStatus::PreAlertStage2;
                        $manifest->save();

                        $prealert->update([ 'stage_status' => StageStatus::Stage2]);

                        Stock::wherePreAlertId($record->id)->update(['status' => StockStatus::CustomClearance, 'stock_status' => StockStatus::CustomClearance]);
                    }

                    Notification::make()
                        ->title('PreAlert Cancelled Successfully')
                        ->success()
                        ->send();
                    $this->dispatch('preAlertRefresh');
                })->visible(function (PreAlert $record) {
//                    if ($record->stage_status == StageStatus::Stage3){
//                        if ($record->status == StockEntryStatus::TRANSIT and $this->stage == StageStatus::Stage3){
//                            return true;
//                        }
//                    }
                    return false;
                })
                ->modalHeading('Move back to Stage 2'),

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
                    if($prealert->previous_stage == 'Stage 2'){

                        $prealert->stage_status = StageStatus::Stage2; // From Stage 3
                        $prealert->previous_stage = ''; // From Stage 3
                        $prealert->save();


                        $manifest = Manifest::find($data['manifest_id']);
                        $manifest->status = ManifestStatus::PreAlertStage2; // From PreAlert Cancelled
                        $manifest->save();

                        $existingStocks = Stock::wherePreAlertId($record->id)->get();
                        foreach ($existingStocks as $existingStock){
                            $stock = Stock::find($existingStock->id);
                            $stock->status = StockStatus::CustomClearance; // From Custom Clearance
                            $stock->stock_status = StockStatus::CustomClearance; // From Custom Clearance
                            $stock->save();

                            $stockChild = Stock::whereChildId($existingStock->id)->first();
                            if($stockChild) {
                                $stockChild->status = StockStatus::CustomClearance; // From Custom Clearance
                                $stockChild->stock_status = StockStatus::CustomClearance; // From Custom Clearance
                                $stockChild->save();
                            }

                            StockEntry::whereId($existingStock->stock_id)->update(['status' => StockStatus::Transit]);

                        }


                    }else{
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

                    Notification::make()
                        ->title('PreAlert Cancelled Successfully')
                        ->success()
                        ->send();
                    $this->dispatch('preAlertRefresh');
                })->visible(function (PreAlert $record) {
                    if ($record->stage_status == StageStatus::Stage3 and $record->is_new and (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager'))){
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
            Action::make('transit')->iconButton()->icon('heroicon-o-truck')->label('Transit')
                ->color('danger')->size('lg')->recordTitle('Transit')->tooltip('Transit')
                ->action(function (PreAlert $record) {
                    $manifestConsigneeId = Manifest::find($record->manifest_id)->consignee_id;
                    $contact_group = ContactList::whereId($manifestConsigneeId)->first();
                    if($contact_group and $contact_group->station_code) {
                        $this->dispatch('openModal', component: 'pre-alert.transit', arguments: ["preAlertId" => $record->id]);
                    }else{
                        Notification::make()
                            ->title('Consignee for '.optional($contact_group)->name.' Station Code not found')
                            ->warning()
                            ->persistent()
                            ->send();
                    }
            })->visible(function (PreAlert $record) {
                    if ($record->stage_status == StageStatus::Stage1){
                        if ($record->status != StockEntryStatus::TRANSIT and $this->stage == StageStatus::Stage1){
                            return true;
                        }
                    }
                    return false;
                }),
            Action::make('move_to_stage3')->iconButton()->icon('heroicon-o-check-circle')->label('Complete')
                ->color('success')->size('lg')->recordTitle('Complete')->tooltip('Complete')
                ->action(function (PreAlert $record) {
                $this->dispatch('openModal', component: 'pre-alert.stage1', arguments: ["preAlertId" => $record->id]);
            })->visible(function (PreAlert $record) {
                    if ($record->stage_status == StageStatus::Stage1){
                        if ($record->status != StockEntryStatus::TRANSIT and $this->stage == StageStatus::Stage1){
                            return true;
                        }
                    }
                    return false;
                }),
            Action::make('cancel_transit')->iconButton()->icon('heroicon-o-x-circle')->label('Cancel Transit')
                ->color('danger')->requiresConfirmation()->size('lg')->recordTitle('Cancel Transit')->tooltip('Cancel Transit')
                ->action(function (PreAlert $record) {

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
                        $stock_entry = StockEntry::find($val);
                        $stock_entry->station_code = $record->manifest->station_code;
                        $stock_entry->status = StockEntryStatus::TRANSIT; // From ONSTOCK
                        $stock_entry->save();

                        // Stock History update
                        $stockExist = Stock::whereStockId($stock_entry->id)->whereStatus(StockStatus::CustomClearance)->first();
                        if ($stockExist) {
                            $stock = Stock::find($stockExist->id);
                            $stock->stock_status = StockStatus::Transit; // From Custom Clearance
                            $stock->status = StockStatus::PreAlertCreated; // From Custom Clearance
                            $stock->save();
                        }

                        // Stock History update
                        $stockExist = Stock::whereStockId($stock_entry->id)->whereStatus(StockStatus::Received)->first();
                        if ($stockExist) {
                            $stock = Stock::find($stockExist->id);
                            $stock->stock_status = StockStatus::Transit; // From Custom Clearance
                            $stock->status = StockStatus::PreAlertCreated; // From Custom Clearance
                            $stock->save();
                        }

                        // Stock History update
                        $stockExist = Stock::whereStockId($stock_entry->id)->whereStatus(StockStatus::Completed)->first();
                        if ($stockExist) {
                            $stock = Stock::find($stockExist->id);
                            $stock->stock_status = StockStatus::Transit; // From Custom Clearance
                            $stock->status = StockStatus::PreAlertCreated; // From Custom Clearance
                            $stock->save();
                        }

                        Stock::whereStockId($stock_entry->id)->whereStatus(StockStatus::StockCreated)->delete();
                    }

                    Notification::make()
                        ->title('Transit Cancelled Successfully')
                        ->success()
                        ->send();
                    $this->dispatch('preAlertRefresh');
//                    return redirect(PreAlertList::getUrl());
                })->visible(function (PreAlert $record) {
//                    if ($record->stage_status == StageStatus::Stage2){
//                        if ($record->status == StockEntryStatus::TRANSIT and $this->stage == StageStatus::Stage2){
//                            return true;
//                        }
//                    }
                    return false;
                })
                ->modalHeading('Cancel Transit'),
            Action::make('cancel_transit_new')->iconButton()->icon('heroicon-o-x-circle')->label('Cancel Transit')
                ->color('danger')->requiresConfirmation()->size('lg')->recordTitle('Cancel Transit')->tooltip('Cancel Transit')
                ->action(function (PreAlert $record) {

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

                    Notification::make()
                        ->title('Transit Cancelled Successfully')
                        ->success()
                        ->send();
                    $this->dispatch('preAlertRefresh');
//                    return redirect(PreAlertList::getUrl());
                })->visible(function (PreAlert $record) {
                    if ($record->stage_status == StageStatus::Stage2){
                        if ($record->status == StockEntryStatus::TRANSIT and $this->stage == StageStatus::Stage2 and $record->is_new){
                            return true;
                        }
                    }
                    return false;
                })
                ->modalHeading('Cancel Transit'),
            Action::make('move_back_to_stage1')->iconButton()->icon('heroicon-o-x-circle')->label('Move back to Stage1')
                ->color('danger')->requiresConfirmation()->size('lg')->recordTitle('Move back to Stage1')->tooltip('Move back to Stage1')
                ->action(function (PreAlert $record) {

                    $preAlert = PreAlert::find($record->id);
                    $preAlert->stage_status = StageStatus::Stage1; // From Stage 3
                    $preAlert->save();

                    //update manifest status to preAlert created
                    $manifest = Manifest::find($record->manifest_id);
                    $manifest->status = ManifestStatus::PreAlertCreated;  // From Stage 3
                    $manifest->save();

                    $manifestDetails = ManifestDetail::whereManifestId($record->manifest_id)->pluck('stock_entry_id')->toArray();
                    foreach ($manifestDetails as $val) {
                        $stock_entry = StockEntry::find($val);
                        $stock_entry->status = StockEntryStatus::TRANSIT; // From Finished
                        $stock_entry->save();

                        // Stock History update
                        $stockExist = Stock::whereStockId($stock_entry->id)->whereStatus(StockStatus::Finished)->first();
                        if ($stockExist) {
                            $stock = Stock::find($stockExist->id);
                            $stock->stock_status = StockStatus::Transit; // From Finished
                            $stock->status = StockStatus::PreAlertCreated; // From Finished
                            $stock->save();
                        }
                    }

                    Notification::make()
                        ->title('Moved to Stage1')
                        ->success()
                        ->send();
//                    return redirect(PreAlertList::getUrl());
                    $this->dispatch('preAlertRefresh');
                })->visible(function (PreAlert $record) {
//                    if ($record->stage_status == StageStatus::Stage3){
//                        if ($record->status == ManifestStatus::PreAlertCreated and $this->stage == StageStatus::Stage3){
//                            return true;
//                        }
//                    }
                    return false;
                })
                ->modalHeading('Move back to Stage1'),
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
                    if ($record->stage_status == StageStatus::Stage2){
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
                    if ($record->stage_status == StageStatus::Stage2){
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
                })->visible(function (PreAlert $record) {
                    $stockPrealert = Stock::wherePreAlertId($record->id)->first();
                    if ($record->stage_status == StageStatus::Stage2){
                        if($stockPrealert and $stockPrealert->stock_id) {
                            $stock = Stock::whereTransitNo($record->pre_alert_number)->whereStockId($stockPrealert->stock_id)->latest()->first();
                            $stockChild = Stock::whereChildId($stockPrealert->id)->first();
                            if ($stockChild and $this->stage == StageStatus::Stage2) {
//                        if ($this->stage == StageStatus::Stage2){
                                return true;
                            }
                        }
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
                    if ($record->stage_status == StageStatus::Stage3){
//                        if ($record->status != StockEntryStatus::TRANSIT and $this->stage == StageStatus::Stage3){
                        if ($this->stage == StageStatus::Stage3){
                            return true;
                        }
                    }
                    return false;
                }),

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
                        return redirect(InvoiceResource::getUrl());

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
        ];
    }

    protected function getTableBulkActions(): array
    {
        return [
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
        ];
    }

    protected function shouldPersistTableFiltersInSession(): bool
    {
        return true;
    }

    protected function getTableFiltersLayout(): ?string
    {
        return \Filament\Tables\Enums\FiltersLayout::AboveContent;
    }

    protected function getTableFilters(): array
    {

        $this->stage = $this->stage ?? '';
        return [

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
                    return User::role('Key Account Manager')->pluck('name','id')->toArray();
                })->searchable()->placeholder('All')->columnSpan(1)->visible(auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin')),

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
                if($this->stage == StageStatus::Stage1) {
                    return PreAlert::where('stage_status',StageStatus::Stage1)->pluck('pre_alert_code', 'manifest_id')->toArray();
                }elseif ($this->stage == StageStatus::Stage2){
                    return PreAlert::where('stage_status',StageStatus::Stage2)->pluck('pre_alert_code', 'manifest_id')->toArray();
                }elseif ($this->stage == StageStatus::Stage3){
                    return PreAlert::where('stage_status',StageStatus::Stage3)->pluck('pre_alert_code', 'manifest_id')->toArray();
                }elseif ($this->stage == StageStatus::Stage4){
                    return PreAlert::where('stage_status',StageStatus::Stage4)->pluck('pre_alert_code', 'manifest_id')->toArray();
                }else{
                    return PreAlert::pluck('pre_alert_code', 'manifest_id')->toArray();
                }
            })->searchable(),
            SelectFilter::make('pre_alert_number')->label('AWB Number')->options(function(){
                if($this->stage == StageStatus::Stage1) {
                    return PreAlert::where('stage_status',StageStatus::Stage1)->pluck('pre_alert_number', 'pre_alert_number')->toArray();
                }elseif ($this->stage == StageStatus::Stage2){
                    return PreAlert::where('stage_status',StageStatus::Stage2)->pluck('pre_alert_number', 'pre_alert_number')->toArray();
                }elseif ($this->stage == StageStatus::Stage3){
                    return PreAlert::where('stage_status',StageStatus::Stage3)->pluck('pre_alert_number', 'pre_alert_number')->toArray();
                }elseif ($this->stage == StageStatus::Stage4){
                    return PreAlert::where('stage_status',StageStatus::Stage4)->pluck('pre_alert_number', 'pre_alert_number')->toArray();
                }else{
                    return PreAlert::pluck('pre_alert_number', 'pre_alert_number')->toArray();
                }
            })->searchable(),
            Filter::make('from_date')
                ->form([
                    DatePicker::make('from')->label('Date From')->closeOnDateSelection(),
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
                    DatePicker::make('to')->label('Date To')->closeOnDateSelection(),
                ])
                ->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when(
                            $data['to'],
                            fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                        );
                }),

//            SelectFilter::make('origin_country')->options(function (){
//                return Manifest::whereRelation('country', 'station_code')->pluck('station_code','id')->toArray();
//            })
//            SelectFilter::make('origin')->label('')->form([
//                Select::make('origin_country')->label('Origin Country')->options(function () {
//                    return AirportCode::pluck('airport_code','id')->toArray();
//                })->searchable()->placeholder('All')->columnSpan(1)->preload(false),
//            ])->query(function (Builder $query, array $data): Builder {
//                return $query
//                    ->when(
//                        $data['origin_country'],
//                        fn (Builder $query): Builder => $query->whereRelation('quote','origin_airport_code',  $data['origin_country']),
//                    );
//            }),
//            SelectFilter::make('destination')->label('')->form([
//                Select::make('destination_country')->label('Destination Country')->options(function () {
//                    return AirportCode::pluck('airport_code','id')->toArray();
//                })->searchable()->placeholder('All')->columnSpan(1)->preload(false),
//            ])->query(function (Builder $query, array $data): Builder {
//                return $query
//                    ->when(
//                        $data['destination_country'],
//                        fn (Builder $query): Builder => $query->whereRelation('quote','destination_airport_code',  $data['destination_country']),
//                    );
//            })
        ];
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        // TODO: Implement makeFilamentTranslatableContentDriver() method.
    }
}
