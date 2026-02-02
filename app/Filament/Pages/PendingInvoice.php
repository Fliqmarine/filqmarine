<?php

namespace App\Filament\Pages;

use App\Enums\StageStatus;
use App\Models\AirportCode;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\PreAlert;
use App\Models\Stock;
use App\Models\User;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Carbon\Carbon;
use Filament\Forms\Components\Select;
use Filament\Pages\Page;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Layout;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class PendingInvoice extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.pending-invoice';

    protected static bool $shouldRegisterNavigation = false;

    public $stage = StageStatus::Stage3;

    protected function getTableQuery(): Builder|Relation
    {
        $query = PreAlert::query();
        return $query->whereIn('stage_status', [StageStatus::Stage1,StageStatus::Stage2,StageStatus::Stage3])->orderByDesc('id');
    }

    protected function getTableColumns(): array
    {
        return [
            BadgeColumn::make('status')->colors(['success']),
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
                    $data[] = $prealert->manifest->manifest_code;
                }
                return implode('<hr>', $data);
            })->html(),
            TextColumn::make('vessel_id')->label('Vessel')->getStateUsing(function (PreAlert $record) {
                $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage3)->get();
                $data = [];
                foreach ($prealerts as $prealert) {
                    $res = '';
                    foreach ($prealert->vessel_id as $value) {
                        $contact_vessel = ContactVessel::find($value);
                        $res .= '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white bg-primary-500 whitespace-pre">
            ' . $contact_vessel->vessel_name . '
        </span> ';
                    }
                    $data[] = $res;
                }
                $data = array_unique($data);
                return implode('<hr>', $data);
            })->html(),
            TextColumn::make('manifest.mode_of_arrival')->label('Mode')->searchable()->getStateUsing(function (PreAlert $record) {
                $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage3)->get();
                $data = [];
                foreach ($prealerts as $prealert) {
                    $res = '';
                    foreach ($prealert->manifest->mode_of_arrival as $value) {
                        $res .= '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white bg-primary-500 whitespace-pre">
            ' . $value . '
        </span> ';
                    }
                    $data[] = $res;
                }
                return implode('<hr>', $data);
            })->html(),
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
            })->html(),
            BadgeColumn::make('status')->label('Status')->colors(['primary'])->searchable(),
            ViewColumn::make('actions')->view('tables.columns.pre-alert-stage3'),
            ViewColumn::make('id')->label('')->view('tables.columns.pre-alert-pdf'),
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
}
