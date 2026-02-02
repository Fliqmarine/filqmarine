<?php

namespace App\Exports;

use App\Models\PreAlertVendor;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ApUpdateExport implements FromView, ShouldAutoSize
{
    public $payments;

    public function __construct($paymentIds)
    {
        $this->payments = PreAlertVendor::whereIn('id',$paymentIds)->get();
    }

    public function view(): View
    {
        $data = [
            'payments' => $this->payments,
        ];

        return view('exports.ap-update-export', $data);
    }

}
