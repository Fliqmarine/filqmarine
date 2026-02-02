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
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr></tr>
    <tr></tr>
    <tr></tr>
</table>
<br>

<table>
    <tr>
        <td></td>
        <td><b>Generate Date :</b> </td>
        <td>
            {!! \Carbon\Carbon::now()->format('d-m-Y') !!}
        </td>
    </tr>
</table>
<table>
    <thead>
    <tr>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            INVOICE DATE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            INVOICE NO
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            VENDOR NAME
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            CURRENCY
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            TOTAL AMOUNT
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            GST AMOUNT ACCURED
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            CLIENT NAME
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            INVOICE NUMBER
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            INVOICE DATE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            INVOICE AMOUNT
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            GST BILLED
        </th>
    </tr>
    </thead>

    <tbody>
    @foreach($invoices as $invoice)

        @php
            $purchase_amount = $invoice->purchase_amount ?? 0 ;
            $gst = $invoice->gst ?? 0 ;
            $gst_amount = $purchase_amount * ($gst / 100);
            $client = [];
            $fliqDate = [];
            $fliqInvoice = [];
            $gstBilled = [];

            $subInvoiceVendor = \App\Models\SubInvoiceVendor::whereVendorInvoice($invoice->vendor_invoice);
            $subInvoiceVendorIds = $subInvoiceVendor->pluck('sub_invoice_id')->toArray();
            $subInvoiceVendorIds = array_unique($subInvoiceVendorIds);
            $subInvoices = \App\Models\SubInvoice::whereIn('id',$subInvoiceVendorIds)->get();
            foreach($subInvoices as $subInvoice){
                $client[] = optional($subInvoice->mainInvoice->clientList)->name;
                $fliqDate[] = ($subInvoice->mainInvoice && $subInvoice->mainInvoice->invoice_date) ? Carbon\Carbon::parse($subInvoice->mainInvoice->invoice_date)->format('d-m-Y') : '' ;
            }
            $invoiceAmount = $subInvoiceVendor->sum('vendor_final_amount');
            foreach ($subInvoiceVendor->get() as $subVendor){
                $vendor_purchase_amount = $subVendor['vendor_purchase_amount'] ?? 0;
                $vendor_gst = $subVendor['vendor_gst'] ?? 0;
                $gstBilled[] = $subVendor['vendor_gst_amount'];
            }
        @endphp

        <tr>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $invoice->invoice_date ? \Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y') : '' }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($invoice)->vendor_invoice }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($invoice->vendor)->name }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($invoice)->currency }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($invoice)->purchase_amount }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($invoice)->gst_amount }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode('<br>',$client) !!}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! $invoice->temp_inv_no ?? '' !!}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode('<br>',$fliqDate) !!}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $invoiceAmount }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ array_sum($gstBilled) }}</td>
        </tr>
    @endforeach
    </tbody>

</table>
