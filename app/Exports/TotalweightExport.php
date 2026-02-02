<?php

namespace App\Exports;

use App\Enums\StockEntryStatus;
use App\Models\Stock;
use App\Models\StockEntryDetail;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class TotalweightExport implements FromView, ShouldAutoSize
{
    public $station_details;

    public function __construct($stationIds)
    {
        $this->station_details = Stock::query()->whereIn('origin_station_id',$stationIds)->whereIn('stock_status', [StockEntryStatus::InProcess, StockEntryStatus::ONSTOCK, StockEntryStatus::LANDEDGOODS, StockEntryStatus::STORAGE])
            ->groupBy('origin_station_id')->get();
    }

    public function view(): View
    {
        $data = [
            'station_details' => $this->station_details,
        ];

        return view('exports.total-weight-export', $data);
    }
}
