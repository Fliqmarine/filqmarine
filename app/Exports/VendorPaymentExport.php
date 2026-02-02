<?php

namespace App\Exports;

use App\Models\PreAlertVendor;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class VendorPaymentExport implements FromView, ShouldAutoSize
{
    public $pre_alert_vendors, $vendor;
    public function __construct($vendorIds)
    {
        $this->pre_alert_vendors = PreAlertVendor::whereIn('id',$vendorIds)->whereNotNull('temp_inv_no')->orderByDesc('id')->get();
        $this->vendor = $this->pre_alert_vendors->first();
    }

    public function view(): View
    {
        $data = [
            'pre_alert_vendors' => $this->pre_alert_vendors,
            'vendor' => $this->vendor,
        ];

        return view('exports.vendor-payment-export', $data);
    }
}
