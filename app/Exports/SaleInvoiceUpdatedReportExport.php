<?php

namespace App\Exports;

use App\Http\Livewire\Invoice\MainInvoice;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;

class SaleInvoiceUpdatedReportExport implements FromView, ShouldAutoSize, WithColumnFormatting
{
    public $invoices;

    public function __construct($invoiceIds)
    {
        $this->invoices = \App\Models\MainInvoice::whereIn('id', $invoiceIds)->orderByDesc('id')->get();
    }

    public function view(): View
    {
        $data = [
            'invoices' => $this->invoices,
        ];

        return view('exports.sales-payment-export', $data);
    }

    public function columnFormats(): array
    {
        return [
            'F:H' => '#,##0.00',
        ];
    }
}
