<html>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<head>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin:50px auto;
            font-size: 15px;
        }

        th {
            background: #2d4e89;
            color: white;
            font-weight: bold;
            border-collapse: collapse;
            font-size: 15px;
        }

        td, th {
            padding: 10px;
            border-bottom: 1px solid #ccc;
            text-align: center;
            font-size: 18px;
            border-collapse: collapse;
            font-size: 15px;
            /*border-bottom: #ffffff;*/
        }

        .tbl-accordion-header a {
            color: #28c76f !important;
            border-collapse: collapse;
            font-size: 15px;
        }

        .tbl-accordion-body {
            display: none;
        }

        .tbl-accordion-body td {
            border-bottom: #ffffff;
        }

        .tbl-accordion-header td {
            text-align: left;
            padding: 5px;
        }

        .tbl-accordion-header .border-none td {
            border-bottom: none;
        }

        .bank-style{
            border: 1px solid black;
            border-collapse: collapse;
        }

        /*.tbl-accordion-body tr:last-child {*/
        /*    border-bottom: 1px solid #ccc;*/
        /*}*/




    </style>
</head>
<body>

<hr>

<table style="width: 100%; border-collapse: collapse;margin-top: -10px">
    <tr>
        <td style="text-align: left;font-size: 1.3rem;font-family: 'Nunito', sans-serif;color: #002a7a;border-bottom: #dddddd">
            Customer : <span style="text-align: left;font-size: 1.1rem;font-family: 'Nunito', sans-serif;color: #000000;">{{ $main_invoice->clientList->name ?? '' }}</span>
        </td>
        <td style="text-align: right;font-size: 1.2rem;font-family: 'Nunito', sans-serif;color: #002a7a;border-bottom: #dddddd">
            Vessel : <span style="text-align: left;font-size: 1.1rem;font-family: 'Nunito', sans-serif;color: #000000;">{{ \App\Helpers\Helper::getVesselName($sub_invoice->vessel_id) ?? '' }}</span>
        </td>
    </tr>
</table>
<table style="margin-top: -5%;">
    <thead>
    <tr>
        <th style="text-align: left; padding: 5px" colspan="7">Shipment Detail</th>
    </tr>
    </thead>
    <tbody class="tbl-accordion-header">

    <tr class="border-none">
        <td colspan="7" ></td>
    </tr>
    <tr class="border-none">
        <td style="width: 135px !important;"><span style="float: right">:</span><b>Client PO No</b> </td>
        <td>{{ $sub_invoice->customer_ref_no ?? $sub_invoice->mainInvoice->customer_ref_no }}</td>
        <td colspan="3" style="width: 15%"></td>
        <td style="width: 145px !important;"><span style="float: right">:</span><b>Sub invoice No</b></td>
        <td>{{ $sub_invoice->sub_invoice_no ?? '' }}</td>
    </tr>
    <tr class="border-none">
        <td><span style="float: right">:</span><b>Manifest No</b> </td>
        <td>{{ $sub_invoice->shipment_no ?? '' }}</td>
        <td colspan="3"></td>
        <td><span style="float: right">:</span><b>Departure Date</b></td>
        <td>{{ \Carbon\Carbon::parse($sub_invoice->etd)->format('d/m/Y') }}</td>
    </tr>
    @php
        $mainInvoice = \App\Models\MainInvoice::find($sub_invoice->main_invoice_id);
        $manifest = \App\Models\Manifest::whereManifestCode($sub_invoice->shipment_no)->first();
        $preAlert = \App\Models\PreAlert::whereTempInvNo($mainInvoice->invoice_no)->whereManifestId($manifest->id)->first();
    @endphp
    <tr class="border-none">
        <td><span style="float: right">:</span><b>Packages</b> </td>
        <td>{{ $sub_invoice->packages ?? '' }}</td>
        <td colspan="3"></td>
        <td><span style="float: right">:</span><b>AWB No</b></td>
        <td>{{ $preAlert->pre_alert_number ? $preAlert->pre_alert_number : $preAlert->pre_alert_number_2 }}</td>
    </tr>
            @php
                $quote = \App\Models\QuoteRequest::whereLinkRefNo($main_invoice->invoice_no)->first();
            @endphp
    <tr class="border-none">
        <td><span style="float: right">:</span><b>Weight</b> </td>
        <td>{{ $sub_invoice->total_weight ?? '' }} {{ ($sub_invoice->total_weight)? 'kg': '' }}</td>
        <td colspan="3"></td>
        <td><span style="float: right">:</span><b>Arrival Date</b></td>
        <td>{{ \Carbon\Carbon::parse($sub_invoice->eta)->format('d/m/Y') }}</td>
    </tr>
{{--    <tr class="border-none">--}}
{{--        <td><span style="float: right">:</span><b>Origin</b> </td>--}}
{{--        <td>{{ optional($quote->originAirport)->city_name }}</td>--}}
{{--        <td colspan="3"></td>--}}
{{--        <td><span style="float: right">:</span><b>Destination</b></td>--}}
{{--        <td>{{ optional($quote->destinationAirport)->city_name }}</td>--}}
{{--    </tr>--}}
{{--    <tr class="border-none">--}}
{{--        <td><span style="float: right">:</span><b>Origin</b> </td>--}}
{{--        <td>{{ $sub_invoice->manifest->quote->originAirport->city_name ?? '-' }}</td>--}}
{{--        <td colspan="3"></td>--}}
{{--        <td><span style="float: right">:</span><b>Destination</b></td>--}}
{{--        <td>{{ $sub_invoice->manifest->quote->destinationAirport->city_name ?? '-' }}</td>--}}
{{--    </tr>--}}
    <tr class="border-none">
        <td><span style="float: right">:</span><b>Origin</b> </td>
        <td>{{ isset($sub_invoice->origin_port) ? preg_replace('/\s*\(.*?\)/', '', $sub_invoice->origin_port) : '-' }}</td>

        <td colspan="3"></td>
        <td><span style="float: right">:</span><b>Destination</b></td>
        <td>{{ isset($sub_invoice->destination_port) ? preg_replace('/\s*\(.*?\)/', '', $sub_invoice->destination_port) : '-' }}
        </td>
    </tr>

    </tbody>

</table>
 <br>

<table style="margin-top: -5%;">
    <thead>
    <tr>
        <th style="text-align: left; padding: 5px">Description</th>
        <th style="text-align: right; padding: 5px">Quantity</th>
        <th style="text-align: right; padding: 5px">Unit Price</th>
        <th style="text-align: right; padding: 5px">@if($main_invoice->is_tts) VAT @else GST @endif %</th>
        <th style="text-align: right; padding: 5px">Total Price</th>
        <th style="text-align: right; padding: 5px">Total @if($main_invoice->is_tts) AED @else USD @endif</th>
    </tr>
    </thead>
    <tbody class="tbl-accordion-header">
    @php
        $gstAmount = 0;
    @endphp
    @forelse($sub_invoice->subInvoiceDetails as $sub_invoice_detail)
        <tr>
            @php
                $totalPrice = 0;
                $finalPrice = 0;
                $totalAmount = 0;
                $description = \App\Models\TariffMaster::whereId($sub_invoice_detail->description)->pluck('name')->first();
                $price = (float)$sub_invoice_detail->unit_price * (float)$sub_invoice_detail->quantity;
                $gst = (float)$sub_invoice_detail->gst ?? 0;
                $totalPrice = $gst > 0 ? $price + (($price * $gst)/100) : $price;
                $totalAmount = \App\Helpers\Helper::getConvertedValue($price, $sub_invoice_detail->currency);
                $gstAmount += ($totalAmount * $gst)/100;
        @endphp
        <td style="text-align: left;"> {!! $description ?? '' !!}  <br> <span style="font-size:14px;">{!! $sub_invoice_detail->additional_description !!}</span></td>
        <td style="text-align: right;">{{ $sub_invoice_detail->quantity ?? '' }}</td>
        <td style="text-align: right;">{{ number_format($sub_invoice_detail->unit_price,2) ?? '' }}</td>
        <td style="text-align: right;">{{ $sub_invoice_detail->gst ?? '' }} </td>
        <td style="text-align: right;"> {{ number_format($totalPrice,2) ?? '' }}</td>
        <td style="text-align: right;">{{ number_format($totalAmount,2) ?? '' }}</td>
    </tr>
    @empty
    @endforelse
{{--    <tr>--}}
{{--        <td  colspan="4" style="text-align: right;">Amount not subject to GST - Out of scope</td>--}}
{{--        <td style="text-align: right"></td>--}}
{{--    </tr>--}}
    <tr>
        <td  colspan="5" style="text-align: right;border-bottom: #ffffff;">@if($main_invoice->is_tts) VAT @else GST @endif @if($main_invoice->is_tts) AED @else USD @endif</td>
        <td style="text-align: right;border-bottom: #ffffff;">{{ number_format($gstAmount,2) ?? '' }}</td>
    </tr>
    <tr>
        <td  colspan="5" style="text-align: right;border-bottom: #ffffff;">Total Amount @if($main_invoice->is_tts) AED @else USD @endif</td>
        <td style="text-align: right;border-bottom: #ffffff;">{{ number_format($sub_invoice->total_price,2) ?? '' }}</td>
    </tr>

    </tbody>

</table>



    {{--            <form action="https://www.paypal.com/cgi-bin/webscr" method="post" target="_top">--}}
    {{--                <input type="hidden" name="cmd" value="_s-xclick">--}}
    {{--                <input type="hidden" name="hosted_button_id" value="QRZ7QTM9XRPJ6">--}}
    {{--                <input type="image" src="http://michaeltruong.ca/images/paypal.png" border="0" name="submit" alt="PayPal - The safer, easier way to pay online!">--}}
    {{--            </form>--}}


</body>
</html>
