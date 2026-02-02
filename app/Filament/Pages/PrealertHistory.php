<?php

namespace App\Filament\Pages;

use App\Enums\PreAlertStatus;
use App\Enums\StageStatus;
use App\Helpers\Helper;
use App\Models\ContactVessel;
use App\Models\PreAlert;
use Carbon\Carbon;
use Filament\Pages\Page;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class PrealertHistory extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string $view = 'filament.pages.prealert-history';

    protected static ?string $navigationLabel = 'Pre Alert History';

    protected static ?string $navigationGroup = 'Fliq Jobs';

    protected static bool $shouldRegisterNavigation = false;

    protected function getTableQuery(): Builder|Relation
{
    $query = PreAlert::query()->whereStageStatus(StageStatus::Stage4);
    if (auth()->user()->hasRole('Key Account Manager')) {
        $query->whereIn('client_id', Helper::keyAccClientIds());
    }
    return $query->where('status', [PreAlertStatus::InvoiceCreated])->orderByDesc('id');
}

    protected function getTableColumns(): array
    {
            return [
                TextColumn::make('temp_inv_no')->label('Inv No.')->searchable(),
//                ViewColumn::make('id')->label('')->view('tables.columns.pre-alert-pdf'),
                TextColumn::make('created_at')->label('Date')->date('d-m-Y')->getStateUsing(function (PreAlert $record) {
                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage4)->get();
                    $data = [];
                    foreach ($prealerts as $prealert) {
                        $data[] = Carbon::parse($prealert->created_at)->format('d-m-Y');
                    }
                    return implode('<hr>', $data);
                })->html(),
                TextColumn::make('vessel_id')->label('Vessel')->getStateUsing(function (PreAlert $record) {
                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage4)->get();
                    $data = [];
                    foreach ($prealerts as $prealert) {
                        $res = '';
                        foreach ($prealert->vessel_id as $value){
                            $contact_vessel = ContactVessel::find($value);
                            $res .= '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl bg-primary-500 text-white whitespace-normal">
            '.optional($contact_vessel)->vessel_name.'
        </span> ';
                        }
                        $data[] = $res;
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
                })->html(),
                TextColumn::make('manifest.mode_of_arrival')->label('Mode')->searchable()->getStateUsing(function (PreAlert $record) {
                    $prealerts = PreAlert::whereTempInvNo($record->temp_inv_no)->whereStageStatus(StageStatus::Stage4)->get();
                    $data = [];
                    foreach ($prealerts as $prealert) {
                        $res = '';
                        foreach ($prealert->manifest->mode_of_arrival as $value){
                            $res .= '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white bg-primary-500 whitespace-normal">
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
                BadgeColumn::make('status')->label('Status')->colors(['primary'])->searchable(),
//                ViewColumn::make('awb')->label('AWB')->view('tables.columns.pre-alert-awb-pdf'),
            ];

    }
}
