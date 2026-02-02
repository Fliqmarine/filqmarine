<?php

namespace App\Exports;

use App\Enums\PaymentStatus;
use App\Models\MainInvoice;
use App\Models\PreAlertVendor;
use App\Models\SubInvoice;
use App\Models\SubInvoiceVendor;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Contracts\View\View;

class GSTExport implements FromView, ShouldAutoSize
{
    public $invoices;

    public function __construct($invoiceIds)
    {
        $subInvoiceIds = SubInvoice::whereIn('main_invoice_id',$invoiceIds)->pluck('id')->toArray();
        $subInvoiceVendor = SubInvoiceVendor::whereIn('sub_invoice_id',$subInvoiceIds)->groupBy('vendor_invoice')->pluck('vendor_invoice')->toArray();
        $this->invoices = PreAlertVendor::whereIn('vendor_invoice',$subInvoiceVendor)->orderByDesc('id')->get();
    }

    public function view(): View
    {
        $data = [
            'invoices' => $this->invoices,
        ];

        return view('exports.gst-export', $data);
    }
}
