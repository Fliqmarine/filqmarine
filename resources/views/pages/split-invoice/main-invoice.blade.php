<html>
<head>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin:50px auto;
        }

        th {
            background: #2d4e89;
            color: white;
            font-weight: bold;
            border-collapse: collapse;
        }

        td, th {
            padding: 10px;
            border-bottom: 1px solid #ccc;
            text-align: center;
            font-size: 18px;
            border-collapse: collapse;
            /*border-bottom: #ffffff;*/
        }

        .tbl-accordion-header a {
            color: #28c76f !important;
            border-collapse: collapse;
        }

        .tbl-accordion-body {
            display: none;
        }

        .tbl-accordion-body td {
            border-bottom: #ffffff;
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
            FLIQ MARINE PTE LTD
        </th>
    </tr>
    <tr style="height: 20px;">
        <td style="width:50%;text-align: left;border-bottom: #ffffff; vertical-align: top; white-space: pre-line">
            <p style="margin-top: -40px">
                <b style="font-size: 25px;">{!! $main_invoice->recipient !!}</b>
            </p>
            <p style="margin-top: -30px"> {!! $main_invoice->invoice->client->address !!}</p>
        </td>
        <td style="width:70%;text-align: right;border-bottom: #ffffff;">
            <p style="margin-left: 5%">
                1 C'WEALTH LN,<br>
                #06-17.<br>
                Singapore 149544.<br>
                P: (+65)-8106-1822<br>
                Contact Name: Frank<br>
                Website: www.fliqmarine.com<br>
                Mail: operations@fliqmarine.com</p>
        </td>
    </tr>
    </thead>
</table>

<table style="margin-top: -5%;">
    <thead>
    <tr>
        <th style="text-align: left; padding: 5px" colspan="7">Order Detail</th>
    </tr>
    </thead>
    <tbody class="tbl-accordion-header">
    <tr><td style="text-align: left;border-bottom: #ffffff;padding: 5px; width: 60%"></td></tr>
    <tr>
        <td colspan="2" style="text-align: left;border-bottom: #ffffff;padding: 5px; width: 60%"><strong>Client PO No </strong><span >:</span> {{ $main_invoice->customer_ref_no }}</td>
        <td colspan="5" style="text-align: left;border-bottom: #ffffff;padding: 5px;"><strong>Invoice No </strong>: {{ $main_invoice->invoice_no }}</td>
    </tr>
    <tr>
        @php
            $vesselIds = \App\Models\SubInvoice::whereMainInvoiceId($main_invoice->id)->pluck('vessel_id')->toArray();
            $vesselIds = collect($vesselIds)->flatten()->toArray();
            $vesselName = \App\Models\ContactVessel::whereIn('id',$vesselIds)->pluck('vessel_name')->toArray();
            $vesselNames = implode(',',$vesselName);
        @endphp
        <td colspan="2" style="text-align: left;border-bottom: #ffffff;padding: 5px;"><strong>Vessel Name </strong><span>:</span> {{ $vesselNames }}</td>
        <td colspan="5" style="text-align: left;border-bottom: #ffffff;padding: 5px;"><strong>Invoice Date </strong>: {{ \Carbon\Carbon::parse($main_invoice->invoice_date)->format('d/m/Y') }}</td>
    </tr>
    <tr>
        <td colspan="2" style="text-align: left;border-bottom: #ffffff;padding: 5px;"><strong>Remarks </strong><span >:</span> {{ $main_invoice->notes }}</td>
        <td colspan="5" style="text-align: left;border-bottom: #ffffff;padding: 5px;"><strong>Due Date </strong><span >:</span> {{ \Carbon\Carbon::parse($main_invoice->due_date)->format('d/m/Y') }}</td>
    </tr>
    <tr><td style="text-align: left;border-bottom: #ffffff;padding: 5px; width: 60%"></td></tr>
    <tr><td style="text-align: left;border-bottom: #ffffff;padding: 5px; width: 60%"></td></tr>

    </tbody>

</table>

<table style="margin-top: -5%;">
    <thead>
    <tr>
        <th style="text-align: left; padding: 5px" colspan="4">Description</th>
        <th style="text-align: right; padding: 5px">Total USD</th>
    </tr>
    </thead>
    <tbody class="tbl-accordion-header">
    @forelse($sub_invoices as $sub_invoice_id)
        @php($sub_invoice = \App\Models\SubInvoice::find($sub_invoice_id))
    <tr>
        <td style="text-align: left;">{{ $invoice_splitup->invoice_no.'-'.$sub_invoice->vessel->vessel_name.'-S'.$loop->iteration }}</td>
        <td colspan="4" style="text-align: right">{{ number_format($sub_invoice->invoice_amount,2) ?? '' }}</td>
    </tr>
    @empty
    @endforelse
    <tr>
        <td  colspan="4" style="text-align: right;">Amount not subject to GST - Out of scope</td>
        <td style="text-align: right"></td>
    </tr>
    <tr>
        <td  colspan="4" style="text-align: right;border-bottom: #ffffff;">Total</td>
        <td style="text-align: right;border-bottom: #ffffff;">{{ number_format($invoice_splitup->amount,2) ?? '' }}</td>
    </tr>
    </tbody>

</table>
    <br>

<table style="margin-top: -5%;">
    <tbody class="tbl-accordion-header">
    <tr>
        <td colspan="2" style="text-align: left;border-bottom: #ffffff;padding: 5px;"><strong>Account Holder Name </strong><span style="margin-left: 2px">:</span> FLIQ MARINE PTE. LTD.</td>
    </tr>
    <tr>
        <td colspan="5" style="text-align: left;border-bottom: #ffffff;padding: 5px;"><strong>Account no/IBAN </strong><span style="margin-left: 35px">:</span> 601421431201</td>
    </tr>
    <tr>
        <td colspan="2" style="text-align: left;border-bottom: #ffffff;padding: 5px;"><strong>Bank name </strong><span style="margin-left: 89px">:</span> OVERSEA-CHINESE BANKING CORPORATION LIMITED</td>
    </tr>
    <tr>
        <td colspan="5" style="text-align: left;border-bottom: #ffffff;padding: 5px;"><strong>Bank SWIFT/BIC </strong><span style="margin-left: 40px">:</span> OCBCSGSGXXX</td>
    </tr>
    <tr>
        <td colspan="2" style="text-align: left;border-bottom: #ffffff;padding: 5px;"><strong>Bank country </strong><span style="margin-left: 73px">:</span> Singapore</td>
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

    <div>
        <table style="width: 100%;">
            <tfoot>
            <tr style="height: 50px">

            </tr>
            <tr>
                <td style="text-align: left; text-transform: uppercase; width: 40%;border-bottom: #ffffff;">
                    <strong>
                        INVOICE CONDITIONS:
                    </strong>
                </td>
            </tr>
            <tr>

                <td style="font-size: 1em;color: #666666;line-height: 1.2em;border-bottom: #ffffff;">
                    Any objections / queries to this invoice must be notified to FLIQ MARINE within the payment terms.
                </td>
            </tr>
            <tr>

                <td style="font-size: 1em;color: #666666;line-height: 1.2em;border-bottom: #ffffff;">
                    After such time this invoice is considered payable as presented.
                </td>
            </tr>
            </tfoot>
        </table>
    </div>

</body>
</html>
