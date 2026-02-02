<table>
    <tr>
        <td colspan="4" rowspan="5" style="text-transform: uppercase;">
{{--            {!!  strtoupper('<b>Fliqmarine pte ltd</b> <br>--}}
{{--            50 Bukit Batok Street 23, <br>--}}
{{--            #04-07 Midview Building. <br>--}}
{{--            Singapore 659578. <br>--}}
{{--            P: (+65)-8836-5549') !!}--}}
            {!! strtoupper('<b>Fliq Marine Pte. Ltd.</b> <br>
                1 C\'Wealth Ln <br>
                #06-17 <br>
                Singapore 149544.
                P: (+65)-8836-5549') !!}
        </td>
        <td colspan="2" rowspan="5" style="text-transform: uppercase;">
            {!! strtoupper('<b>'.$vendor ? optional($vendor->vendor)->name : '' .'</b><br>') !!}
        </td>
    </tr>
    <tr></tr>
    <tr></tr>
    <tr></tr>
</table>
<br>
<table>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td><b>GENERATE DATE :</b> </td>
        <td>
            {!! \Carbon\Carbon::now()->format('d-m-Y') !!}
        </td>
    </tr>
</table>
<table>
    <thead>
    <tr>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; vertical-align: middle; border-collapse: collapse; border: 1px solid black;">
            VENDOR NAME
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            VESSEL
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            FLIQ INVOICE NO
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            MANIFEST NO
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            INVOICE NO
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            INVOICE DATE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            PAYMENT OVERDUE DATE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            CURRENCY
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            AMOUNT IN LC
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            GST AMOUNT
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            AMOUNT IN USD
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            STATUS
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            DATE OF PAYMENT
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            BANK REFERENCE NO
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            AMOUNT PAID
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            BANK CHARGES
        </th>
    </tr>
    </thead>

{{--    <tbody>--}}
{{--    @php--}}
{{--        $vendorTotalAmount = 0;--}}
{{--        $vendorTotalBalanceAmount = 0;--}}
{{--    @endphp--}}
{{--    @foreach($pre_alert_vendors as $pre_alert_vendor)--}}
{{--        @php--}}
{{--            $payDate = [];--}}
{{--            $payRef = [];--}}
{{--            $subInvoiceVendor = \App\Models\SubInvoiceVendor::whereVendorInvoice($pre_alert_vendor->vendor_invoice)->where('vendor_purchase_amount','!=',0)->first();--}}
{{--            if($subInvoiceVendor && $subInvoiceVendor->sub_invoice_id ){--}}
{{--                $subInvoice = \App\Models\SubInvoice::find($subInvoiceVendor->sub_invoice_id);--}}
{{--                if($subInvoice && $subInvoice->manifest_id){--}}
{{--                $manifest_id = $subInvoice->manifest_id;}--}}
{{--            }else{--}}
{{--                $manifest_id = \App\Models\PreAlert::whereId($pre_alert_vendor->pre_alert_id)->pluck('manifest_id')->first();--}}
{{--            }--}}
{{--            $manifest = \App\Models\Manifest::find($manifest_id);--}}
{{--            $manifest_number = $manifest->manifest_code ?? '';--}}
{{--            $mode_of_arrival = $manifest->mode_of_arrival ?? '';--}}
{{--            $serviceMonth = \Carbon\Carbon::parse($manifest->created_at)->format('M-y');--}}
{{--            $vendorPayment = \App\Models\VendorPayment::whereVendorId($pre_alert_vendor->id)->get();--}}
{{--            $total_amount = $pre_alert_vendor->final_amount;--}}
{{--            $paid_amount = $vendorPayment->sum('amount');--}}
{{--            $balance_amount = $total_amount - $paid_amount;--}}
{{--            $vendorTotalAmount += $total_amount;--}}
{{--            $vendorTotalBalanceAmount += $balance_amount;--}}
{{--            $lastVendorPayment = $vendorPayment->last();--}}
{{--            foreach($vendorPayment as $vendorPay){--}}
{{--                $payDate[] = \Carbon\Carbon::parse($vendorPay->payment_date)->format('d-m-Y');--}}
{{--                $payRef[] = $vendorPay->bank_ref_no ?? '';--}}
{{--            }--}}
{{--            $payRef = array_filter($payRef);--}}
{{--//        @endphp--}}

{{--        <!----><?php--}}
{{--//            if(empty($subInvoiceVendor->subInvoice->mainInvoice)){--}}
{{--//                dd(optional($subInvoiceVendor));--}}
{{--//            }--}}
{{--//            ?><!---->--}}

{{--        @if($pre_alert_vendor && $pre_alert_vendor->pre_alert_id)--}}
{{--            @php($vessel_id = \App\Models\PreAlert::whereId($pre_alert_vendor->pre_alert_id)->pluck('vessel_id')->first())--}}
{{--            @php($vessel = \App\Models\ContactVessel::whereIn('id',$vessel_id)->pluck('vessel_name'))--}}
{{--        @else--}}
{{--            @php($vessel_id = \App\Models\PreAlert::where('temp_inv_no',$pre_alert_vendor->temp_inv_no)->pluck('vessel_id')->first())--}}
{{--            @php($vessel = \App\Models\ContactVessel::whereIn('id',$vessel_id)->pluck('vessel_name'))--}}
{{--        @endif--}}

{{--        <tr>--}}
{{--            @if(is_numeric($pre_alert_vendor->vendor_name))--}}
{{--                @php($vendor_name = \App\Models\ContactList::whereId($pre_alert_vendor->vendor_name)->pluck('name')->first())--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $vendor_name }}</td>--}}
{{--            @else--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $pre_alert_vendor->vendor_name }}</td>--}}
{{--            @endif--}}
{{--            @if($vessel)--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ preg_replace('/[^A-Za-z0-9\-,]/', '', $vessel) }}</td>--}}
{{--            @else--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;"></td>--}}
{{--            @endif--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">--}}
{{--                    {{ optional($subInvoiceVendor->subInvoice->mainInvoice)->main_invoice_no }}--}}
{{--                    {{ optional(optional(optional($subInvoiceVendor)->subInvoice)->mainInvoice)->main_invoice_no }}--}}

{{--                </td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $manifest_number }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $pre_alert_vendor->vendor_invoice }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $pre_alert_vendor->invoice_date ? \Carbon\Carbon::parse($pre_alert_vendor->invoice_date)->format('d-m-Y') : '' }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $pre_alert_vendor->overdue_date ? \Carbon\Carbon::parse($pre_alert_vendor->overdue_date)->format('d-m-Y') : '' }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $pre_alert_vendor->currency }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $pre_alert_vendor->purchase_amount && is_numeric($pre_alert_vendor->purchase_amount) ? number_format($pre_alert_vendor->purchase_amount,'2') : 0 }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $pre_alert_vendor->gst_amount && is_numeric($pre_alert_vendor->gst_amount) ? number_format($pre_alert_vendor->gst_amount,'2') : 0 }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ number_format($pre_alert_vendor->final_amount,'2') }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($pre_alert_vendor)->status }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $lastVendorPayment && $lastVendorPayment->received_date ? \Carbon\Carbon::parse($lastVendorPayment->received_date)->format('d-m-Y') : '' }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $lastVendorPayment  ? optional($lastVendorPayment)->bank_ref_no : '' }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $lastVendorPayment && $lastVendorPayment->amount  ? number_format($lastVendorPayment->amount,'2') : '' }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $lastVendorPayment && is_numeric($lastVendorPayment->bank_charges) ? number_format($lastVendorPayment->bank_charges,'2') : '' }}</td>--}}
{{--        </tr>--}}
{{--    @endforeach--}}
{{--    </tbody>--}}


    <tbody>
    <?php
        $vendorTotalAmount = 0;
        $vendorTotalBalanceAmount = 0;
    ?>

    @foreach($pre_alert_vendors as $pre_alert_vendor)
        <?php

            $payDate = [];
            $payRef = [];

            $subInvoiceVendor = \App\Models\SubInvoiceVendor::whereVendorInvoice($pre_alert_vendor->vendor_invoice ?? '')
                ->where('vendor_purchase_amount', '!=', 0)
                ->first();

            $subInvoice = $subInvoiceVendor && $subInvoiceVendor->sub_invoice_id
                ? \App\Models\SubInvoice::find($subInvoiceVendor->sub_invoice_id)
                : null;

            $manifest_id = $subInvoice && $subInvoice->manifest_id
                ? $subInvoice->manifest_id
                : \App\Models\PreAlert::whereId($pre_alert_vendor->pre_alert_id ?? 0)->value('manifest_id');

            $manifest = $manifest_id ? \App\Models\Manifest::find($manifest_id) : null;
            $manifest_number = $manifest->manifest_code ?? '';
            $mode_of_arrival = $manifest->mode_of_arrival ?? '';
            $serviceMonth = $manifest && $manifest->created_at ? \Carbon\Carbon::parse($manifest->created_at)->format('M-y') : '';

            $vendorPayment = \App\Models\VendorPayment::whereVendorId($pre_alert_vendor->id ?? 0)->get();
            $total_amount = $pre_alert_vendor->final_amount ?? 0;
            $paid_amount = $vendorPayment->sum('amount') ?? 0;
            $balance_amount = $total_amount - $paid_amount;
            $vendorTotalAmount += $total_amount;
            $vendorTotalBalanceAmount += $balance_amount;
            $lastVendorPayment = $vendorPayment->last();

            foreach ($vendorPayment as $vendorPay) {
                if ($vendorPay->payment_date) {
                    $payDate[] = \Carbon\Carbon::parse($vendorPay->payment_date)->format('d-m-Y');
                }
                if (!empty($vendorPay->bank_ref_no)) {
                    $payRef[] = $vendorPay->bank_ref_no;
                }
            }

            $payRef = array_filter($payRef);

            // Get vessel name
            $vessel_id = $pre_alert_vendor->pre_alert_id
                ? \App\Models\PreAlert::whereId($pre_alert_vendor->pre_alert_id)->value('vessel_id')
                : \App\Models\PreAlert::where('temp_inv_no', $pre_alert_vendor->temp_inv_no ?? '')->value('vessel_id');

            $vessel_name = $vessel_id
                ? \App\Models\ContactVessel::where('id', $vessel_id)->value('vessel_name')
                : '';

            // Clean vendor name
            $vendor_name = is_numeric($pre_alert_vendor->vendor_name ?? null)
                ? \App\Models\ContactList::where('id', $pre_alert_vendor->vendor_name)->value('name')
                : $pre_alert_vendor->vendor_name;
        ?>

        <tr>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $vendor_name ?? '' }}</td>

            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ $vessel_name ? preg_replace('/[^A-Za-z0-9\-,]/', '', $vessel_name) : '' }}
            </td>

            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ optional(optional(optional($subInvoiceVendor)->subInvoice)->mainInvoice)->main_invoice_no ?? '' }}
            </td>

            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ $manifest_number }}
            </td>

            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ $pre_alert_vendor->vendor_invoice ?? '' }}
            </td>

            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ $pre_alert_vendor->invoice_date ? \Carbon\Carbon::parse($pre_alert_vendor->invoice_date)->format('d-m-Y') : '' }}
            </td>

            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ $pre_alert_vendor->overdue_date ? \Carbon\Carbon::parse($pre_alert_vendor->overdue_date)->format('d-m-Y') : '' }}
            </td>

            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ $pre_alert_vendor->currency ?? '' }}
            </td>

            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ is_numeric($pre_alert_vendor->purchase_amount ?? null) ? number_format($pre_alert_vendor->purchase_amount, 2) : '0.00' }}
            </td>

            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ is_numeric($pre_alert_vendor->gst_amount ?? null) ? number_format($pre_alert_vendor->gst_amount, 2) : '0.00' }}
            </td>

            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ number_format($pre_alert_vendor->final_amount ?? 0, 2) }}
            </td>

            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ $pre_alert_vendor->status ?? '' }}
            </td>

{{--            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">--}}
{{--                {{ optional($lastVendorPayment)->received_date ? Carbon::parse($lastVendorPayment->received_date)->format('d-m-Y') : '' }}--}}
{{--            </td>--}}

            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{$pre_alert_vendor->vendorPayments->pluck('received_date')->filter()->map(fn($date) => \Carbon\Carbon::parse($date)->format('d-m-Y'))->join(', ') ?: 'NA' }}</td>


            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ optional($lastVendorPayment)->bank_ref_no ?? '' }}
            </td>

            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ optional($lastVendorPayment)->amount ? number_format($lastVendorPayment->amount, 2) : '' }}
            </td>

            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ is_numeric(optional($lastVendorPayment)->bank_charges) ? number_format($lastVendorPayment->bank_charges, 2) : '' }}
            </td>
        </tr>
    @endforeach
    </tbody>

</table>
