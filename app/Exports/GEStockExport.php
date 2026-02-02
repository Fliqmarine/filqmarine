<?php

namespace App\Exports;

use App\Models\GeStock;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class GEStockExport implements FromView, ShouldAutoSize
{
    public $ge_stocks, $vendor;
    public function __construct($records)
    {
//        dd($records);
        $ids = collect($records)->pluck('id')->toArray();
        $this->ge_stocks = GeStock::whereIn('id',$ids)->get();
    }

    public function view(): View
    {
        $data = [
            'ge_stocks' => $this->ge_stocks,
        ];

        return view('exports.ge-stock-export', $data);
    }
}
