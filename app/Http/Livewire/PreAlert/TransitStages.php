<?php

namespace App\Http\Livewire\PreAlert;

use App\Enums\ModeArrival;
use App\Enums\PreAlertStatus;
use App\Enums\StageStatus;
use App\Exports\JoblistExport;
use App\Models\AirportCode;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\PreAlert;
use App\Models\Stock;
use App\Models\StockEntryDetail;
use App\Models\User;
use Carbon\Carbon;
use Filament\Forms\Components\Select;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TagsColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Layout;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\Relation;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class TransitStages extends Component implements HasTable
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

    protected function getTableQuery(): Builder|Relation
    {
        $query = PreAlert::query();
//        if (auth()->user()->hasRole('Key Account Manager')) {
//            $query->whereIn('client_id', Helper::keyAccClientIds());
//        }
        if ($this->stage) {
            $query->whereStageStatus($this->stage);
        }
        if ($this->stage == StageStatus::Stage3 or $this->stage == StageStatus::Stage4){
            $query->groupBy('temp_inv_no');
        }
        return $query->whereNotIn('status', [PreAlertStatus::InvoiceCreated])->whereNotIn('stage_status',[StageStatus::Stage4,StageStatus::Stage3])->orderByDesc('id');
    }

    protected function getTableColumns(): array
    {
        $stage = true;
        $this->stage = $this->stage ?? '';
        if($this->stage == ''){
            $stage = false;
        }
            return [
                BadgeColumn::make('stage_status')->label('Stage')->colors(['primary'])->hidden($stage),
                BadgeColumn::make('status')->colors(['success']),
                TextColumn::make('created_at')->label('Date')->date('d-m-Y'),
                TextColumn::make('manifest.manifest_code')->label('Manifest')->action(function (PreAlert $record) {
                    return $this->dispatch('openModal', component: 'manifest.view', arguments: ['manifestId' => $record->manifest_id]);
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
                    foreach ($record->vessel_id as $value){
                        $contact_vessel = ContactVessel::find($value);
                        $res .= '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white bg-primary-500 whitespace-pre">
            '.$contact_vessel->vessel_name.'
        </span> ';
                    }

                    return $res;
                })->html(),
                TagsColumn::make('manifest.mode_of_arrival')->label('Mode')->searchable(),
                TextColumn::make('origin')->formatStateUsing(function (PreAlert $record){
                    $airportCode = optional($record->manifest->quote->originAirport)->airport_code;
                    $country = optional($record->manifest->quote->originAirport)->country_name;
                    return $airportCode.' ('.$country.')';
                }),
                TextColumn::make('destination')->suffix(function (PreAlert $record){
                    $airportCode = optional($record->manifest->quote->destinationAirport)->airport_code ?? ' ';
                    $country = optional($record->manifest->quote->destinationAirport)->country_name ?? ' ';
                    return $airportCode.' ('.$country.')';
                })->label('Destination'),
                TextColumn::make('package')->formatStateUsing(function (PreAlert $record){
                    $stock = Stock::whereManifestId($record->manifest->id)->pluck('stock_id')->toArray();
                    $package = StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('pieces');
                    return $package;
                })->label('No of packages'),
                TextColumn::make('weight')->formatStateUsing(function (PreAlert $record){
                    $stock = Stock::whereManifestId($record->manifest->id)->pluck('stock_id')->toArray();
                    $weight = StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('weight');
                    return $weight;
                })->label('Total Weight (KGS)'),
                TextColumn::make('pre_alert_number')->url(function (PreAlert $record) {
                    $mode = null;
                    if ($record->manifest->mode_of_arrival[0] == ModeArrival::Air) {
                        $mode = 'aircargo';
                    }
                    if ($record->manifest->mode_of_arrival[0] == ModeArrival::Sea) {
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
                ViewColumn::make('id')->label('')->view('tables.columns.pre-alert-pdf'),
                ViewColumn::make('awb')->label('AWB')->view('tables.columns.pre-alert-awb-pdf'),
                ViewColumn::make('pod')->label('POD')->view('tables.columns.pre-alert-pod'),
            ];

    }

    protected function getTableFiltersLayout(): ?string
    {
        return \Filament\Tables\Enums\FiltersLayout::AboveContent;
    }

    protected function getTableFilters(): array
    {
        return [

            SelectFilter::make('client_id')->options(function () {
                return ContactList::whereIn('group_id', [1])->pluck('name','id')->toArray();
            })->label('Client')->searchable(),
            SelectFilter::make('vessel')->label('')->form([
                Select::make('vessel_id')->label('Vessel')->multiple()->options(function (callable $get) {
                    return ContactVessel::all()->pluck('vessel_detail','id')->toArray();
                })->reactive()->searchable(),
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
                    return Stock::whereNotNull('pre_alert_id')->pluck('vessel_po','pre_alert_id')->toArray();
                })->reactive()->searchable()->placeholder('All')->columnSpan(1),
            ])->query(function (Builder $query, array $data): Builder {
                $pre_alert_id = $data['vessel_po'];
                return $query
                    ->when(
                        $pre_alert_id,
                        fn (Builder $query): Builder => $query->where('id',  $pre_alert_id),
                    );
            })->columnSpan(1)->columns(1),
            SelectFilter::make('created_by')->label('Key Account Manager')->options(function () {
                return User::role('Key Account Manager')->pluck('name','id')->toArray();
            })->searchable()->placeholder('All')->columnSpan(1),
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
            })->columnSpan(1)->columns(1),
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

            SelectFilter::make('stage_status')->label('Stages')->options(StageStatus::asSelectArray())->searchable(),
            SelectFilter::make('manifest_id')->label('Manifest No')->relationship('manifest','manifest_code')->searchable()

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



    protected function getTableBulkActions(): array
    {
        return [
            BulkAction::make('export')->action(function (Collection $records){
                $jobIds = $records->pluck('id')->toArray();
                return Excel::download(new JoblistExport($jobIds), 'joblist-export.xlsx',);
            })->visible($this->stage == null)
        ];
    }

    public function render()
    {
        return view('livewire.prealert.transit-stages');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        // TODO: Implement makeFilamentTranslatableContentDriver() method.
    }
}
