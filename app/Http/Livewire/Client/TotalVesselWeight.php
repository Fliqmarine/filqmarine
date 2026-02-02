<?php

namespace App\Http\Livewire\Client;

use App\Enums\StockEntryStatus;
use App\Exports\TotalweightExport;
use App\Helpers\Helper;
use App\Models\ContactVessel;
use App\Models\Stock;
use App\Models\StockEntry;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\Layout;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class TotalVesselWeight extends Component implements HasTable
{
    use InteractsWithTable;

    public $vessel_id;

    protected function getTableQuery()
    {
        $client_id = Helper::contactListId(auth()->id());
        return Stock::whereClientId($client_id)->whereIn('stock_status', [StockEntryStatus::InProcess, StockEntryStatus::ONSTOCK, StockEntryStatus::LANDEDGOODS, StockEntryStatus::STORAGE])
            ->groupBy('origin_station_id');
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('originStation.station_code')->label('Station'),
            TextColumn::make('pieces')->getStateUsing(function (Stock $record) {
                    $client_id = Helper::contactListId(auth()->id());
                    return StockEntry::whereStationCode($record->origin_station_id)->whereClient($client_id)->sum('no_of_pieces');
            })->alignRight(),
            TextColumn::make('weight_in_kgs')->label('Weight (KGS)')->getStateUsing(function (Stock $record) {
                    $client_id = Helper::contactListId(auth()->id());
                    return round(StockEntry::whereStationCode($record->origin_station_id)->whereClient($client_id)->sum('total_weight'), 2).' KGS';
            })->alignRight(),
            TextColumn::make('weight_in_tons')->label('Weight (TONS)')->getStateUsing(function (Stock $record) {
                    $client_id = Helper::contactListId(auth()->id());
                    return round(StockEntry::whereStationCode($record->origin_station_id)->whereClient($client_id)->sum('total_weight') / 1000, 2).' TONS';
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


    protected function getTableFiltersLayout(): ?string
    {
        return \Filament\Tables\Enums\FiltersLayout::AboveContent;
    }

//    protected function getTableFilters(): array
//    {
//        return [
//            SelectFilter::make('vessel')
//                ->form([
//                    Select::make('vessel_id')->options(function () {
//                $client_id = Helper::contactListId(auth()->id());
//                $vessel_id = Stock::whereClientId($client_id)->groupBy('vessel_id')->pluck('vessel_id')->toArray();
//                return ContactVessel::whereIn('id', $vessel_id)->orderBy('vessel_name')->pluck('vessel_name','id')->toArray();
//            })->label('Vessel')->searchable()
//                    ]),
//
//        ];
//    }



    protected function getFormSchema(): array
    {
        return [
            Card::make()->schema([
                Select::make('vessel_id')->options(function () {
                    $client_id = Helper::contactListId(auth()->id());
                    $vessel_id = Stock::whereClientId($client_id)->groupBy('vessel_id')->pluck('vessel_id')->toArray();
                    return ContactVessel::whereIn('id', $vessel_id)->orderBy('vessel_name')->pluck('vessel_name','id')->toArray();
                })->label('Vessel')->searchable()->columnSpan(2)->reactive()->columnSpan(1)

            ])->columns(4)->columnSpan(2)
        ];
    }

    protected function applySearchToTableQuery(Builder $query): Builder
    {
        if ($this->vessel_id){
            $query->where('vessel_id', $this->vessel_id);
        }
        return $query;
    }

    public function render()
    {
        return view('livewire.client.total-vessel-weight');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        // TODO: Implement makeFilamentTranslatableContentDriver() method.
    }
}
