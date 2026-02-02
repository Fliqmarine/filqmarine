<?php

namespace App\Exports;

use App\Models\MainInvoice;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;

class SalePaymentExport implements FromView, ShouldAutoSize, WithColumnFormatting
{
    public $invoices;

    public function __construct($invoiceIds)
    {
        $this->invoices = MainInvoice::whereIn('id', $invoiceIds)->orderByDesc('id')->get();
    }

    public function view(): View
    {
        $data = [
            'invoices' => $this->invoices,
        ];

        return view('exports.client-receipt-export', $data);
    }

    public function columnFormats(): array
    {
        return [
            'F:H' => '#,##0.00',
        ];
    }

}
