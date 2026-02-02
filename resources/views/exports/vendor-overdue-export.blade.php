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
{{--        <td colspan="2" rowspan="5" style="text-transform: uppercase;">--}}
{{--            {!! strtoupper('<b>'.$vendor ? optional($vendor->vendor)->name : '' .'</b><br>') !!}--}}
{{--        </td>--}}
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
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            SERVICE MONTH
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; vertical-align: middle; border-collapse: collapse; border: 1px solid black;">
            VENDOR NAME
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            INVOICE NO
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            INVOICE DATE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            OVERDUE DATE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            FLIQ INVOICE NO
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            MANIFEST NO
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            VESSEL
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            MODE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            CURRENCY
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            PURCHASE AMOUNT
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            GST AMOUNT
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            AMOUNT PAID
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            PAYMENT DATE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            PAYMENT REF DETAILS
        </th>
    </tr>
    </thead>

    <tbody>
    @php
    $vendorTotalAmount = 0;
    $vendorTotalBalanceAmount = 0;
    @endphp
    @foreach($pre_alert_vendors as $pre_alert_vendor)
        @php
        $payDate = [];
        $payRef = [];
        $subInvoiceVendor = \App\Models\SubInvoiceVendor::whereVendorInvoice($pre_alert_vendor->vendor_invoice)->where('vendor_purchase_amount','!=',0)->first();
        if($subInvoiceVendor && $subInvoiceVendor->sub_invoice_id ){
            $subInvoice = \App\Models\SubInvoice::find($subInvoiceVendor->sub_invoice_id);
            if($subInvoice && $subInvoice->manifest_id){
            $manifest_id = $subInvoice->manifest_id;}
        }else{
            $manifest_id = \App\Models\PreAlert::whereId($pre_alert_vendor->pre_alert_id)->pluck('manifest_id')->first();
        }
        $manifest = \App\Models\Manifest::find($manifest_id);
        $manifest_number = $manifest->manifest_code ?? '';
        $mode_of_arrival = $manifest->mode_of_arrival ?? [];
        $serviceMonth = optional($manifest)->created_at?->format('M-y');
        $vendorPayment = \App\Models\VendorPayment::whereVendorId($pre_alert_vendor->id)->get();
        $total_amount = $pre_alert_vendor->final_amount ?? 0;
        $paid_amount = $vendorPayment->sum('amount');
        $balance_amount = $total_amount - $paid_amount;
        $vendorTotalAmount += $total_amount;
        $vendorTotalBalanceAmount += $balance_amount;
        foreach($vendorPayment as $vendorPay){
            $payDate[] = \Carbon\Carbon::parse($vendorPay->payment_date)->format('d-m-Y');
            $payRef[] = $vendorPay->bank_ref_no ?? '';
        }
        $payRef = array_filter($payRef);

        $mainInvoice = \App\Models\MainInvoice::where('invoice_no',$pre_alert_vendor->temp_inv_no)->first();

        @endphp

        @if($pre_alert_vendor->pre_alert_id)
            @php($vessel_id = \App\Models\PreAlert::whereId($pre_alert_vendor->pre_alert_id)->pluck('vessel_id')->first())
{{--            @php($vessel = \App\Models\ContactVessel::whereIn('id',$vessel_id)->pluck('vessel_name'))--}}
            @php($vessel = \App\Models\ContactVessel::whereIn('id', $vessel_id ?? [])->pluck('vessel_name'))

        @endif

        <tr>

            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $serviceMonth }}</td>
            @if(is_numeric($pre_alert_vendor->vendor_name))
                @php($vendor_name = \App\Models\ContactList::whereId($pre_alert_vendor->vendor_name)->pluck('name')->first())
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $vendor_name }}</td>
            @else
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $pre_alert_vendor->vendor_name }}</td>
            @endif
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $pre_alert_vendor->vendor_invoice }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $pre_alert_vendor->invoice_date ? \Carbon\Carbon::parse($pre_alert_vendor->invoice_date)->format('d-m-Y') : '' }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $pre_alert_vendor->overdue_date ? \Carbon\Carbon::parse($pre_alert_vendor->overdue_date)->format('d-m-Y') : '' }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($mainInvoice)->main_invoice_no }}</td>
{{--            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $manifest_number }}</td>--}}
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $pre_alert_vendor?->preAlert?->pre_alert_code ?? '-' }}</td>
            @if($vessel)
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ preg_replace('/[^A-Za-z0-9\-,]/', '', $vessel) }}</td>
            @else
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;"></td>
            @endif
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ implode(',', $mode_of_arrival) }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $pre_alert_vendor->currency }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ number_format($pre_alert_vendor->purchase_amount,'2') }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $pre_alert_vendor->gst_amount ?? '-' }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ number_format($paid_amount,'2') }}</td>

            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ implode(',',$payDate) }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ implode(',',$payRef) }}</td>
        </tr>
    @endforeach
    </tbody>

</table>
<table>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td colspan="2" style="background-color: #FBF719;color: red ;font-weight: bold; border-collapse: collapse; border: 1px solid black;">OUTSTANDING AMOUNT
        </td>
        <td style="background-color: #FBF719;color: red ;font-weight: bold; border-collapse: collapse; border: 1px solid black;">USD</td>
        <td style="background-color: #FBF719;color: red ;font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            {{ $vendorTotalAmount - $vendorTotalBalanceAmount }}</td>
    </tr>
</table>
