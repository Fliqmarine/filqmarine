<!DOCTYPE html>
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
                <strong>Invoice No   </strong><span style="margin-left: 13px">: </span>{{ $main_invoice->credit_invoice_no ?? '' }}
                <strong>Invoice Date </strong><span>: </span>{{ \Carbon\Carbon::parse($main_invoice->invoice_date)->format('d/m/Y') }}
                <strong>Due Date     </strong><span style="margin-left: 26px">: </span>{{ \Carbon\Carbon::parse($main_invoice->due_date)->format('d/m/Y') }}

            </span>
            </p>

            </p>
        </td>
        <td style="width:70%;text-align: left;border-bottom: #ffffff;">
            <p style="margin-left: 42%;margin-top: -35%;font-size: 17px">
                1 C'WEALTH LN, <br>
                #06-17. <br>
                Singapore 149544. <br>
                P: (+65)-8836-5549<br>
                Contact Name: Santosh.B<br>
                Website: www.fliqmarine.com<br>
                Mail: accounts@fliqmarine.com</p>
        </td>
    </tr>
    </thead>
</table>
@php

    $vesselIds = \App\Models\SubInvoice::whereMainInvoiceId($main_invoice->id)->pluck('vessel_id')->toArray();
    $vesselIds = collect($vesselIds)->flatten()->toArray();
    $vesselName = \App\Models\ContactVessel::whereIn('id',$vesselIds)->pluck('vessel_name')->toArray();
    $vesselNames = implode(',',$vesselName);
//    dd($vesselNames)
@endphp

<table style="margin-top: -19%;">
    <thead>
    <tr>
        <th style="text-align: left; padding: 5px" colspan="7">Order Detail</th>
    </tr>
    </thead>
    <tbody class="tbl-accordion-header">

    <tr class="border-none">
        <td colspan="7" ></td>
    </tr>
    <tr class="border-none">
        <td style="width: 135px !important;"><span style="float: right">:</span><b>Client PO No</b> </td>
        <td>{{ $main_invoice->customer_ref_no  }}</td>
        <td colspan="3" style="width: 15%"></td>
    </tr>
    <tr class="border-none">
        <td style="width: 135px !important;"><span style="float: right">:</span><b>Vessel Name</b> </td>
        <td>{{ $vesselNames  }}</td>
        <td colspan="3" style="width: 15%"></td>
    </tr>
    <tr class="border-none">
        <td style="width: 135px !important;"><span style="float: right">:</span><b>Remarks</b> </td>
        <td>{{ $main_invoice->notes  }}</td>
        <td colspan="3" style="width: 15%"></td>
    </tr>


    </tbody>

</table>

<table style="margin-top: -5%;">
    <thead>
    <tr>
        <th style="text-align: left; padding: 5px" colspan="4">Sub Invoice Details</th>
        <th style="text-align: right; padding: 5px">Total USD</th>
    </tr>
    </thead>
    <tbody class="tbl-accordion-header">
    @php
        $total_amount = 0;
        $gst = 0;
    @endphp
    @forelse($main_invoice->subInvoices as $sub_invoice)
        @php
            $vessel_name = count($sub_invoice->vessel_id) > 0 ? \App\Helpers\Helper::getVesselName($sub_invoice->vessel_id) : '';
            $vessel_name = str_replace(', ','-',$vessel_name);
            $gst += \App\Models\SubInvoiceDetail::whereSubInvoiceId($sub_invoice->id)->sum('gst');
            $total_amount += $sub_invoice->total_price;
        @endphp
    <tr>
        <td style="text-align: left;">{{ $sub_invoice->sub_invoice_no .'('.$sub_invoice->shipment_no.')' }}</td>
        <td colspan="4" style="text-align: right">{{ number_format($sub_invoice->total_price,2) ?? '' }}</td>
    </tr>
    @empty
    @endforelse
    @if($gst === 0)
    <tr>
        <td  colspan="4" style="text-align: right;">Amount not subject to GST - Out of scope</td>
        <td style="text-align: right"></td>
    </tr>
    @endif
    <tr>
        <td  colspan="4" style="text-align: right;border-bottom: #ffffff;"><b>Total</b></td>
        <td style="text-align: right;border-bottom: #ffffff;"><b>{{ number_format($total_amount,2) ?? '' }} USD </b></td>
    </tr>
    </tbody>

</table>
    <br>

<table style="margin-top: -5%; width: 70%;margin-left: -1%;font-size:1rem">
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
    <tr class="bank-style">
        <td colspan="2" style="text-align: left;width:35%;font-size: 13px;" class="bank-style">Bank IFSC</td>
        <td colspan="3" style="text-align: left;font-size: 13px;" class="bank-style">{{ $main_invoice->clientList->bankDetail ? optional($main_invoice->clientList->bankDetail)->bank_ifsc : 'OCBCSGSGGCF' }}</td>
    </tr>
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

{{--    <div>--}}
{{--        <table style="width: 100%;">--}}
{{--            <tfoot>--}}
{{--            <tr style="height: 50px">--}}

{{--            </tr>--}}
{{--            <tr>--}}
{{--                <td style="text-align: left; text-transform: uppercase; width: 40%;border-bottom: #ffffff;">--}}
{{--                    <strong>--}}
{{--                        INVOICE CONDITIONS:--}}
{{--                    </strong>--}}
{{--                </td>--}}
{{--            </tr>--}}
{{--            <tr>--}}

{{--                <td style="font-size: 1em;color: #666666;line-height: 1.2em;border-bottom: #ffffff;">--}}
{{--                    Any objections / queries to this invoice must be notified to FLIQ MARINE within the payment terms.--}}
{{--                </td>--}}
{{--            </tr>--}}
{{--            <tr>--}}

{{--                <td style="font-size: 1em;color: #666666;line-height: 1.2em;border-bottom: #ffffff;">--}}
{{--                    After such time this invoice is considered payable as presented.--}}
{{--                </td>--}}
{{--            </tr>--}}
{{--            </tfoot>--}}
{{--        </table>--}}
{{--    </div>--}}

</body>
</html>
