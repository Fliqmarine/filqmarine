<?php

namespace App\Filament\Pages;

use App\Enums\StockEntryStatus;
use App\Exports\TotalweightExport;
use App\Helpers\Helper;
use App\Models\Stock;
use App\Models\StockEntry;
use Filament\Pages\Page;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class DashboardTotalWeight extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.dashboard-total-weight';

    protected static bool $shouldRegisterNavigation = false;

    protected function getTableQuery(): Builder|Relation
    {
        $query = Stock::query();
        if(Auth::user()->hasRole('Client')){
            $client_id = Helper::contactListId(auth()->id());
            $query->whereClientId($client_id);
        }
        return $query->whereIn('stock_status', [StockEntryStatus::InProcess, StockEntryStatus::ONSTOCK, StockEntryStatus::LANDEDGOODS, StockEntryStatus::STORAGE])
            ->groupBy('origin_station_id');
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('originStation.station_code')->label('Station'),
            TextColumn::make('pieces')->getStateUsing(function (Stock $record) {
                if(Auth::user()->hasRole('Client')){
                    $client_id = Helper::contactListId(auth()->id());
                    return StockEntry::whereStationCode($record->origin_station_id)->whereClient($client_id)->sum('no_of_pieces');
                }
                return StockEntry::whereStationCode($record->origin_station_id)->sum('no_of_pieces');
            })->alignRight(),
            TextColumn::make('weight_in_kgs')->label('Weight (KGS)')->getStateUsing(function (Stock $record) {
                if(Auth::user()->hasRole('Client')){
                    $client_id = Helper::contactListId(auth()->id());
                    return round(StockEntry::whereStationCode($record->origin_station_id)->whereClient($client_id)->sum('total_weight'), 2).' KGS';
                }
                return round(StockEntry::whereStationCode($record->origin_station_id)->sum('total_weight'), 2).' KGS';
            })->alignRight(),
            TextColumn::make('weight_in_tons')->label('Weight (TONS)')->getStateUsing(function (Stock $record) {
                if(Auth::user()->hasRole('Client')){
                    $client_id = Helper::contactListId(auth()->id());
                    return round(StockEntry::whereStationCode($record->origin_station_id)->whereClient($client_id)->sum('total_weight') / 1000, 2).' TONS';
                }
                return round(StockEntry::whereStationCode($record->origin_station_id)->sum('total_weight') / 1000, 2).' TONS';
            })->alignRight(),

        ];
    }

    protected function getTableBulkActions(): array
    {
        return [
            BulkAction::make('export')->action(function (Collection $records){
                $stationIds = $records->pluck('origin_station_id')->toArray();
                return Excel::download(new TotalweightExport($stationIds), 'total-weight-export.xlsx',);
                })
        ];
    }


}
