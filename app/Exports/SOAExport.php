<?php

namespace App\Exports;

use App\Enums\PaymentStatus;
use App\Helpers\Helper;
use App\Models\MainInvoice;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class SOAExport implements FromView, ShouldAutoSize
{
    public $invoices;

    public $client, $date_from, $date_to;

    public $vessel, $invoice_no, $mode, $status;

    public function __construct($invoiceIds, $client_id, $vessel_id, $status, $invoice_no, $mode, $from, $to)
    {
        $this->invoices = MainInvoice::whereIn('id',$invoiceIds)->whereIn('status',[PaymentStatus::InvoiceGenerated])->orderByDesc('id')->get();
        $this->date_to = $to ? Carbon::parse($to)->format('d-m-Y') : '';
        $this->date_from = $from ? Carbon::parse($from)->format('d-m-Y') : '';
        $this->client = $this->invoices->first();
        $this->vessel = $vessel_id ? Helper::getVesselName($vessel_id) : '';
        $this->status = $status ? implode(',', $status) : '';
        $this->invoice_no = $invoice_no ?? '';
        $this->mode = $mode ?? '';
    }

    public function view(): View
    {
        $data = [
            'invoices' => $this->invoices,
            'date_from' => $this->date_from,
            'date_to' => $this->date_to,
            'client' => $this->client,
            'vessel' => $this->vessel,
            'status' => $this->status,
            'invoice_no' => $this->invoice_no,
            'mode' => $this->mode,
        ];

        return view('exports.soa-export', $data);
    }
}
