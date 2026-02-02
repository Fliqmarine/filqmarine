<?php

namespace App\Exports;

use App\Enums\PaymentStatus;
use App\Models\MainInvoice;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ClientFinancialExport implements FromView, ShouldAutoSize
{
    public $invoices;

    public $date_from, $date_to, $mode;

    public function __construct($invoiceIds, $mode, $from, $to)
    {
        $this->invoices = MainInvoice::whereIn('id',$invoiceIds)->whereIn('status',[PaymentStatus::InvoiceGenerated])->orderByDesc('id')->get();
        $this->date_to = $to ? Carbon::parse($to)->format('d-m-Y') : '';
        $this->date_from = $from ? Carbon::parse($from)->format('d-m-Y') : '';
        $this->mode = $mode ?? '';
    }

    public function view(): View
    {
        $data = [
            'invoices' => $this->invoices,
            'date_from' => $this->date_from,
            'date_to' => $this->date_to,
            'mode' => $this->mode,
        ];

        return view('exports.client-financial-export', $data);
    }
}
