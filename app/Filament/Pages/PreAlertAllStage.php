<?php

namespace App\Filament\Pages;

use App\Enums\ModeArrival;
use App\Enums\PreAlertStatus;
use App\Enums\StageStatus;
use App\Exports\JoblistExport;
use App\Helpers\Helper;
use App\Models\AirportCode;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\Manifest;
use App\Models\PreAlert;
use App\Models\Stock;
use App\Models\StockEntryDetail;
use App\Models\User;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Forms\ComponentContainer;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkAction;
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
use Maatwebsite\Excel\Facades\Excel;

class PreAlertAllStage extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    public static function getNavigationIcon(): ?string
    {
        return false;
    }
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.pre-alert-all-stage';

    protected static ?string $navigationLabel = 'Pre Alert - All Stages';

    protected static ?string $title = 'Pre Alerts - All Stages';

    protected static ?string $navigationGroup = 'Fliq Jobs';

    protected static ?int $navigationSort = 1;

    public $stage;

    protected $listeners = ['preAlertRefresh' => '$refresh'];

    public function mount()
    {
            $this->stage = null;
    }

    public function table(Table $table): Table
    {
        return $table->query(function () {
            $query = PreAlert::query();
            if (auth()->user()->hasRole('Client')) {
                $query->where('client_id', Helper::contactListId(auth()->id()));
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
            })->html()->visible(auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('Finance') || auth()->user()->hasRole('Client'))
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
            TextColumn::make('pre_alert_etd')->label('ETD')->date('d-m-Y')->searchable()->suffix(function (PreAlert $record){
                return ' '.$record->etd_time;
            }),
            TextColumn::make('pre_alert_eta')->label('ETA')->date('d-m-Y')->searchable()->suffix(function (PreAlert $record){
                return ' '.$record->eta_time;
            }),
            ViewColumn::make('id')->label('Prealert Docs')->view('tables.columns.pre-alert-pdf'),
            ViewColumn::make('awb')->label('AWB')->view('tables.columns.pre-alert-awb-pdf'),
            ViewColumn::make('pod')->label('POD')->view('tables.columns.pre-alert-pod'),
            TextColumn::make('distance'),
        ])
            ->actions([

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
                })->visible(function (PreAlert $record) {
                    $mailSendCount = PreAlert::whereTempInvNo($record->temp_inv_no)->whereIsMail(0)->count();
                    if ($mailSendCount > 0 && ( auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager'))){
                        return true;

                    }
                    return false;
                }),

            Action::make('revised_pre_alert')->iconButton()->icon('heroicon-o-clipboard-document-list')->label('Revised Pre Alert')
                ->color('primary')->size('lg')->recordTitle('Revised Pre Alert')->tooltip('Revised Pre Alert')
                ->action(function (PreAlert $record) {
                    $this->dispatch('openModal', component: 'pre-alert.revised', arguments: ["preAlertId" => $record->id]);
                })->visible(function (PreAlert $record) {
                    if ((auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager'))){
                        return true;
                    }
                    return false;
                }),
        ])
            ->bulkActions([
            BulkAction::make('export')->action(function (Collection $records){
                $jobIds = $records->pluck('id')->toArray();
                $temp_invoices = [];
                return Excel::download(new JoblistExport($jobIds, null, $temp_invoices), 'joblist-export.xlsx',);
            })->visible((auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager')))
        ])
            ->filters([

            SelectFilter::make('client_id')->options(function () {
                return ContactList::whereIn('group_id', [1])->pluck('name','id')->toArray();
            })->label('Client')->searchable()->visible(auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('Finance')),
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

            SelectFilter::make('stage_status')->label('Stages')->options(StageStatus::asSelectArray())->searchable()->visible(auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Finance')),
            SelectFilter::make('manifest_id')->label('Manifest No')->options(function(){
                return PreAlert::pluck('pre_alert_code', 'manifest_id')->toArray();
            })->searchable(),
            SelectFilter::make('pre_alert_number')->label('AWB Number')->options(function(){
                return PreAlert::pluck('pre_alert_number', 'pre_alert_number')->toArray();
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
                    DatePicker::make('to')->label('Date To')->native(false)->closeOnDateSelection(),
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
