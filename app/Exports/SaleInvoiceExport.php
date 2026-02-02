<?php

namespace App\Exports;

use App\Models\MainInvoice;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;

class SaleInvoiceExport implements FromView, ShouldAutoSize
{
    public $invoices, $services;

    public function __construct($invoiceIds, $mode = null)
    {
        $this->services = $mode;
        $this->invoices = MainInvoice::whereIn('id',$invoiceIds)
            ->orderByDesc('id')->get();
    }

    public function view(): View
    {
        $data = [
            'invoices' => $this->invoices,
            'services' => $this->services,
        ];

        return view('exports.sales-invoice-export', $data);
    }
}
