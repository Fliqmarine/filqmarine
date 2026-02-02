<?php

namespace App\Exports;

use App\Models\Stock;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class StocklistExport implements  FromView, ShouldAutoSize
{
    public $stocks;

    public function __construct($stockIds)
    {
        $this->stocks = Stock::whereIn('id',$stockIds)->orderByDesc('origin_station_id')->pluck('id')->toArray();
    }

    public function view(): View
    {
        $data = [
            'stocks' => $this->stocks,
        ];

        return view('exports.stocklist-export', $data);
    }
}
