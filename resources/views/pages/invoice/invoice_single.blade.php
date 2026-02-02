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
<body >



<table style="width: 100%; border-collapse: collapse;">
    <thead>
    <tr style="color: black;">
        <th style="text-align: left; padding: 5px 20px;background-color: #ffffff;color: #1a202c">
            <span style="margin-left: -17px">Invoice to</span>
        </th>
        <th style="text-align: right; padding: 5px 20px;width:100%;background-color: #ffffff;color: #1a202c">

        </th>
    </tr>
    <tr style="height: 20px;">
        <td style="width:50%;text-align: left;border-bottom: #ffffff; vertical-align: top; white-space: pre-line">
            <p style="margin-top: -40px">
            {{--            <b style="font-size: 20px;">{!! optional($main_invoice->clientList)->name !!}</b>--}}
            <p style="margin-top: -30px;font-size: 17px">
                {!! $main_invoice->recipient !!}
                <span>
                <strong>Invoice No   </strong><span style="margin-left: 13px">: </span>{{ $main_invoice->main_invoice_no ?? '' }}
                <strong>Invoice Date </strong><span>: </span>{{ \Carbon\Carbon::parse($main_invoice->invoice_date)->format('d/m/Y') }}
                <strong>Due Date     </strong><span style="margin-left: 26px">: </span>{{ \Carbon\Carbon::parse($main_invoice->due_date)->format('d/m/Y') }}

            </span>
            </p>

            </p>
        </td>
        <td style="width:70%;text-align: left;border-bottom: #ffffff;">
            @if($main_invoice->is_tts)
                <p style="margin-left: 23%;margin-top: -30%;font-size: 17px">
                    <span> <b> TTS LOGISTICS CONSULTANCY FZCO </b></span><br>
                    PREMISES NUMBER: 39689 - 001<br>
                    BUILDING A1, DUBAI DIGITAL PARK<br>
                    DUBAI SILICON OASIS, DUBAI, UAE<br>
                    TRN: 104336837000003<br>
                    TEL: +971527372661<br>
                    Mail: operations@ttslogistics.ae</p>
            @else
            <p style="margin-left: 42%;margin-top: -30%;font-size: 17px">
                1 C'WEALTH LN,<br>
                #06-17.<br>
                Singapore 149544.<br>
                P: (+65)-8836-5549<br>
                Contact Name: Santosh.B<br>
                Website: www.fliqmarine.com<br>
                Mail: accounts@fliqmarine.com</p>
            @endif
        </td>
    </tr>
    </thead>
</table>
@php

    $vesselIds = \App\Models\SubInvoice::whereMainInvoiceId($main_invoice->id)->pluck('vessel_id')->toArray();
    $vesselIds = collect($vesselIds)->flatten()->toArray();
    $vesselName = \App\Models\ContactVessel::whereIn('id',$vesselIds)->pluck('vessel_name')->toArray();
    $vesselNames = implode(',',$vesselName);
    $subInvoice = \App\Models\SubInvoice::whereMainInvoiceId($main_invoice->id)->first();
//    dd($vesselNames)
@endphp
<table style="margin-top: -19%;">
    <thead>
    <tr>
        <th style="text-align: left; padding: 5px" colspan="7">Shipment Detail</th>
    </tr>
    </thead>
    <tbody class="tbl-accordion-header">


    @php
        $quote = \App\Models\QuoteRequest::whereLinkRefNo($main_invoice->invoice_no)->first();
        $preAlert = \App\Models\PreAlert::whereTempInvNo($main_invoice->invoice_no)->whereManifestId($subInvoice->manifest_id)->first();
    @endphp
<tr class="border-none">
    <td colspan="7" ></td>
</tr>
    <tr class="border-none">
        <td style="width: 135px !important;"><span style="float: right">:</span><b>Client PO No</b> </td>
        <td>{{ $main_invoice->customer_ref_no  ?? $subInvoice->customer_ref_no }}</td>
        <td colspan="3" style="width: 15%"></td>
        <td style="width: 145px !important;"><span style="float: right">:</span><b>Vessel Name</b></td>
        <td>{{ $vesselNames }}</td>
    </tr>
<tr class="border-none">
    <td><span style="float: right">:</span><b>Manifest No</b> </td>
    <td>{{ $subInvoice->shipment_no }}</td>
    <td colspan="3"></td>
    <td><span style="float: right">:</span><b>Mode Of Transport</b></td>
    <td>{{ $subInvoice->services }}</td>
</tr>
<tr class="border-none">
    <td><span style="float: right">:</span><b>AWB NO</b> </td>
{{--    <td>{{ $preAlert->pre_alert_number ?? $preAlert->pre_alert_number_2 }}</td>--}}
    <td>{{ $preAlert?->pre_alert_number ?? $preAlert?->pre_alert_number_2 ?? '-' }}</td>
    <td colspan="3"></td>
    <td><span style="float: right">:</span><b>Packages/Weight</b></td>
    <td>{{ optional($subInvoice)->packages }} / {{ optional($subInvoice)->total_weight. " Kgs" }}</td>
</tr>
    <tr class="border-none">
        <td><span style="float: right">:</span><b>Origin</b> </td>
{{--        <td>{{ $quote->originAirport->city_name }}</td>--}}
        <td>{{ $quote?->originAirport?->city_name ?? '-' }}</td>
        <td colspan="3"></td>
        <td><span style="float: right">:</span><b>Destination</b></td>
{{--        <td>{{ $quote->destinationAirport->city_name }}</td>--}}
        <td>{{ $quote?->destinationAirport?->city_name ?? '-' }}</td>
    </tr>
    <tr class="border-none">
        <td><span style="float: right">:</span><b>Departure Date</b> </td>
        <td>{{ \Carbon\Carbon::parse($subInvoice->etd)->format('d-m-Y') }}</td>
        <td colspan="3"></td>
        <td><span style="float: right">:</span><b>Arrival Date</b></td>
        <td>{{ \Carbon\Carbon::parse($subInvoice->eta)->format('d-m-Y') }}</td>
    </tr>
{{--    <tr><td style="text-align: left;border-bottom: #ffffff;padding: 5px; width: 60%"></td></tr>--}}
{{--    <tr><td style="text-align: left;border-bottom: #ffffff;padding: 5px; width: 60%"></td></tr>--}}

    </tbody>

</table>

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
    @forelse($sub_invoice->subInvoiceDetails as $sub_invoice_detail)
        <tr>
            @php
                $description = \App\Models\TariffMaster::whereId($sub_invoice_detail->description)->pluck('name')->first();
            @endphp
            <td style="text-align: left;"> {!! $description ?? '' !!}  <br> <span style="font-size:14px;">{!! $sub_invoice_detail->additional_description !!}</span></td>
            <td style="text-align: right;">{{ $sub_invoice_detail->quantity ?? '' }}</td>
            <td style="text-align: right;">{{ number_format($sub_invoice_detail->unit_price,2) ?? '' }}</td>
            <td style="text-align: right;">{{ $sub_invoice_detail->gst ?? '' }} </td>
            <td style="text-align: right;"> {{ number_format($sub_invoice_detail->total_price,2) ?? '' }}</td>
            <td style="text-align: right;">{{ number_format($sub_invoice_detail->total_amount,2) ?? '' }}</td>
        </tr>
    @empty
    @endforelse
    {{--    <tr>--}}
    {{--        <td  colspan="4" style="text-align: right;">Amount not subject to GST - Out of scope</td>--}}
    {{--        <td style="text-align: right"></td>--}}
    {{--    </tr>--}}
    <tr>
        <td  colspan="5" style="text-align: right;border-bottom: #ffffff;"><b>Total</b></td>
        <td style="text-align: right;border-bottom: #ffffff;"><b>{{ number_format($sub_invoice->total_price,2) ?? '' }} @if($main_invoice->is_tts) AED @else USD @endif</b></td>
    </tr>
    @if($main_invoice && $main_invoice->billing_currency_total_amount)
    <tr>
        <td  colspan="5" style="text-align: right;border-bottom: #ffffff;"><b>Total</b></td>
        <td style="text-align: right;border-bottom: #ffffff;"><b>{{ number_format($main_invoice->billing_currency_total_amount,2).' '.$main_invoice->billing_currency ?? '' }} </b></td>
    </tr>
    @endif
    </tbody>

</table>


<table style="margin-top: -5%; width: 70%;margin-left: -1%;font-size:1rem;page-break-inside: avoid">
    <tbody>
    <tr>
        <td colspan="5" style="text-align: left; padding: 5px;border-bottom: 1px solid black;" > <b>Bank Details</b></td>
    </tr>
    <tr class="bank-style">
        <td colspan="2" style="text-align: left;width:35%;font-size: 13px;" class="bank-style">Account Holder Name </td>
        <td colspan="3" style="text-align: left;font-size: 13px;" class="bank-style">{{ $main_invoice->clientList->bankDetail ? $main_invoice->clientList->bankDetail->account_holder_name : 'FLIQ MARINE PTE. LTD.' }}</td>
    </tr>
    <tr class="bank-style">
        <td colspan="2" style="text-align: left;width:35%;font-size: 13px;" class="bank-style">Account no/IBAN </td>
        <td colspan="3" style="text-align: left;font-size: 13px;" class="bank-style">{{ $main_invoice->clientList->bankDetail ? $main_invoice->clientList->bankDetail->account_no : '601421431201' }}</td>
    </tr>
    <tr class="bank-style">
        <td colspan="2" style="text-align: left;width:35%;font-size: 13px;" class="bank-style">Currency </td>
        <td colspan="3" style="text-align: left;font-size: 13px;" class="bank-style">{{ $main_invoice->clientList->bankDetail ? optional($main_invoice->clientList->bankDetail->currency)->name : 'USD' }}</td>
    </tr>
    <tr class="bank-style">
        <td colspan="2" style="text-align: left;width:35%;font-size: 13px;" class="bank-style">Bank name </td>
        <td colspan="3" style="text-align: left;font-size: 13px;" class="bank-style">{{ $main_invoice->clientList->bankDetail ? optional($main_invoice->clientList->bankDetail)->bank_name : 'OVERSEA-CHINESE BANKING CORPORATION LIMITED' }}</td>
    </tr>
    <tr class="bank-style">
        <td colspan="2" style="text-align: left;width:35%;font-size: 13px;" class="bank-style">Bank SWIFT/BIC</td>
        <td colspan="3" style="text-align: left;font-size: 13px;" class="bank-style">{{ $main_invoice->clientList->bankDetail ? optional($main_invoice->clientList->bankDetail)->bank_swift : 'OCBCSGSGXXX' }}</td>
    </tr>
{{--    <tr class="bank-style">--}}
{{--        <td colspan="2" style="text-align: left;width:35%;font-size: 13px;" class="bank-style">Bank IFSC</td>--}}
{{--        <td colspan="3" style="text-align: left;font-size: 13px;" class="bank-style">{{ $main_invoice->clientList->bankDetail ? optional($main_invoice->clientList->bankDetail)->bank_ifsc : 'OCBCSGSGGCF' }}</td>--}}
{{--    </tr>--}}
    <tr class="bank-style">
        <td colspan="2" style="text-align: left;width:35%;font-size: 13px;" class="bank-style">Bank country </td>
        <td colspan="3" style="text-align: left;font-size: 13px;" class="bank-style">{{ $main_invoice->clientList->bankDetail ? optional($main_invoice->clientList->bankDetail)->bank_country : 'Singapore' }}</td>
    </tr>

    </tbody>

</table>

{{--<tr>--}}
{{--    <td colspan="5" style="text-align: left;border-bottom: #ffffff;"><strong>Account Holder Name </strong>: FLIQ MARINE PTE. LTD.</td>--}}
{{--    <td colspan="5" style="text-align: left;border-bottom: #ffffff;"><strong>Account no/IBAN </strong>: 601421431201</td>--}}
{{--    <td colspan="5" style="text-align: left;border-bottom: #ffffff;"><strong>Bank name </strong>: OVERSEA-CHINESE BANKING CORPORATION LIMITED</td>--}}
{{--    <td colspan="5" style="border-bottom: #ffffff;text-align: left;"><strong>Bank SWIFT/BIC </strong>: OCBCSGSGXXX</td>--}}
{{--</tr>--}}
{{--<tr>--}}
{{--    <td colspan="4" style="border-bottom: #ffffff;text-align: left;"><strong>Bank country </strong>: Singapore</td>--}}
{{--</tr>--}}
{{--<tr>--}}
{{--    <td colspan="4" style="border-bottom: #ffffff;text-align: right;"></td>--}}
{{--</tr>--}}

    {{--            <form action="https://www.paypal.com/cgi-bin/webscr" method="post" target="_top">--}}
    {{--                <input type="hidden" name="cmd" value="_s-xclick">--}}
    {{--                <input type="hidden" name="hosted_button_id" value="QRZ7QTM9XRPJ6">--}}
    {{--                <input type="image" src="http://michaeltruong.ca/images/paypal.png" border="0" name="submit" alt="PayPal - The safer, easier way to pay online!">--}}
    {{--            </form>--}}



</body>
</html>
