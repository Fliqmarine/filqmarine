<?php

namespace App\Exports;

use App\Enums\PaymentStatus;
use App\Models\MainInvoice;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class RebateExport implements FromView, ShouldAutoSize
{
    public $invoices;

    public $client, $date_from, $date_to;

    public function __construct($invoiceIds)
    {
        $this->invoices = MainInvoice::whereIn('id',$invoiceIds)->whereIn('status',[PaymentStatus::InvoiceGenerated])->whereNotNull('special_commission')->orderByDesc('id')->get();
        $lastdate = optional($this->invoices->first())->invoice_date;
        $this->date_to = $lastdate ? Carbon::parse($lastdate)->format('d-m-Y') : '';
        $firstDate = optional($this->invoices->last())->invoice_date;
        $this->date_from = $firstDate ? Carbon::parse($firstDate)->format('d-m-Y') : '';
        $this->client = $this->invoices->first();
    }

    public function view(): View
    {
        $data = [
            'invoices' => $this->invoices,
            'date_from' => $this->date_from,
            'date_to' => $this->date_to,
            'client' => $this->client,
        ];

        return view('exports.rebate-export', $data);
    }
}
