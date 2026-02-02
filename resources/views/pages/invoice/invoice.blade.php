<!DOCTYPE html>
<html>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<head>
    <style>
        @page {
            size: A4;
            margin: 10mm 10mm;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.4;
        }

        .page-break {
            page-break-after: always;
        }

        .invoice-page {
            height: 277mm;
            position: relative;
        }

        /* Header styling fixes */
        .invoice-header {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .invoice-header th {
            background-color: #ffffff;
            color: #1a202c;
            font-weight: bold;
            border: none;
            padding: 5px 0;
        }

        .invoice-header td {
            border: none;
            vertical-align: top;
            padding: 10px 0;
        }

        .invoice-to {
            width: 50%;
            text-align: left;
            padding-right: 20px;
        }

        .company-info {
            width: 50%;
            text-align: right;
            padding-left: 20px;
        }

        .invoice-details {
            margin-top: 15px;
            line-height: 1.6;
        }

        .invoice-details strong {
            display: inline-block;
            width: 100px;
            margin-right: 10px;
        }

        /* Table styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            font-size: 14px;
        }

        th {
            background: #2d4e89;
            color: white;
            font-weight: bold;
            padding: 10px;
            text-align: left;
        }

        td {
            padding: 8px 10px;
            border-bottom: 1px solid #ccc;
            text-align: left;
        }

        /* Order details table */
        .order-details th {
            background: #2d4e89;
            color: white;
        }

        .order-details td:first-child {
            font-weight: bold;
            width: 120px;
            text-align: right;
            padding-right: 15px;
        }

        /* Sub invoice table */
        .sub-invoice-table th:last-child {
            text-align: right;
        }

        .sub-invoice-table td:last-child {
            text-align: right;
            font-weight: bold;
        }

        .total-row td {
            font-weight: bold;
            border-top: 2px solid #2d4e89;
            border-bottom: none;
        }

        /* Bank details styling */
        .bank-details {
            page-break-inside: avoid;
            margin-top: 40px;
        }

        .bank-table {
            width: 70%;
            border: 1px solid black;
            border-collapse: collapse;
        }

        .bank-table td {
            border: 1px solid black;
            padding: 8px;
            font-size: 13px;
        }

        .bank-table .label-cell {
            width: 35%;
            background-color: #f5f5f5;
            font-weight: bold;
        }

        /* Invoice conditions */
        .invoice-conditions {
            margin-top: 30px;
            font-size: 12px;
            line-height: 1.5;
        }

        .invoice-conditions h4 {
            margin-bottom: 10px;
            font-size: 14px;
        }

        /* Footer */
        .invoice-footer {
            position: absolute;
            bottom: 20px;
            width: 100%;
            text-align: center;
            font-size: 12px;
            color: #666;
        }

        /* Responsive adjustments */
        @media print {
            .invoice-page {
                height: auto;
                min-height: 277mm;
            }
        }
    </style>
</head>
<body>

<!-- First Page -->
<div class="invoice-page">
    <!-- Invoice Header -->
{{--    <table class="invoice-header">--}}
{{--        <thead>--}}
{{--        <tr>--}}
{{--            <th class="invoice-to">Invoice to</th>--}}
{{--            <th class="company-info"></th>--}}
{{--        </tr>--}}
{{--        </thead>--}}
{{--        <tbody>--}}
{{--        <tr>--}}
{{--            <td class="invoice-to">--}}
{{--                <div style="font-size: 16px; margin-bottom: 10px;">--}}
{{--                    {!! $main_invoice->recipient !!}--}}
{{--                </div>--}}
{{--                <div class="invoice-details">--}}
{{--                    <div><strong>Invoice No</strong>: {{ $main_invoice->main_invoice_no ?? '' }}</div>--}}
{{--                    <div><strong>Invoice Date</strong>: {{ \Carbon\Carbon::parse($main_invoice->invoice_date)->format('d/m/Y') }}</div>--}}
{{--                    <div><strong>Due Date</strong>: {{ \Carbon\Carbon::parse($main_invoice->due_date)->format('d/m/Y') }}</div>--}}
{{--                </div>--}}
{{--            </td>--}}
{{--            <td class="company-info">--}}
{{--                @if($main_invoice->is_tts)--}}
{{--                    <div style="font-size: 16px; line-height: 1.5;">--}}
{{--                        <strong>TTS LOGISTICS CONSULTANCY FZCO</strong><br>--}}
{{--                        PREMISES NUMBER: 39689 - 001<br>--}}
{{--                        BUILDING A1, DUBAI DIGITAL PARK<br>--}}
{{--                        DUBAI SILICON OASIS, DUBAI, UAE<br>--}}
{{--                        TRN: 104336837000003<br>--}}
{{--                        TEL: +971527372661<br>--}}
{{--                        Mail: operations@ttslogistics.ae--}}
{{--                    </div>--}}
{{--                @else--}}
{{--                    <div style="font-size: 16px; line-height: 1.5;">--}}
{{--                        <strong>FLIQ MARINE PTE. LTD.</strong><br>--}}
{{--                        50 Bukit Batok Street 23,<br>--}}
{{--                        #04-07 Midview Building.<br>--}}
{{--                        Singapore 659578.<br>--}}
{{--                        P: (+65)-8836-5549<br>--}}
{{--                        Contact Name: Santosh.B<br>--}}
{{--                        Website: www.fliqmarine.com<br>--}}
{{--                        Mail: accounts@fliqmarine.com--}}
{{--                    </div>--}}
{{--                @endif--}}
{{--            </td>--}}
{{--        </tr>--}}
{{--        </tbody>--}}
{{--    </table>--}}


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
                        1 C'WEALTH LN ,<br>
                        #06-17 .<br>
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
    @endphp

    <table style="margin-top: -10%; width: 100%; border-collapse: collapse;">
        <thead>
        <tr>
            <th colspan="2" style="background-color: #25457A; color: white; text-align: left; padding: 8px;">
                Order Detail
            </th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td style="width: 150px; padding: 6px;"><strong>Client PO No</strong>:</td>
            <td style="padding: 6px;">{{ $main_invoice->customer_ref_no }}</td>
        </tr>
        <tr>
            <td style="width: 150px; padding: 6px;"><strong>Vessel Name</strong>:</td>
            <td style="padding: 6px;">{{ $vesselNames }}</td>
        </tr>
        <tr>
            <td style="width: 150px; padding: 6px;"><strong>Remarks</strong>:</td>
            <td style="padding: 6px;">{{ $main_invoice->notes }}</td>
        </tr>
        </tbody>
    </table>


    <!-- Sub Invoice Details -->
    <table class="sub-invoice-table" style="margin-top: 30px;">
        <thead>
        <tr>
            <th colspan="4">Sub Invoice Details</th>
            <th style="text-align: right;">Total @if($main_invoice->is_tts) AED @else USD @endif</th>
        </tr>
        </thead>
        <tbody>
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
                <td colspan="4">{{ $sub_invoice->sub_invoice_no .'('.$sub_invoice->shipment_no.')' }}</td>
                <td style="text-align: right;">{{ number_format($sub_invoice->total_price,2) ?? '' }}</td>
            </tr>
        @empty
        @endforelse
        @if($gst === 0)
            <tr>
                <td colspan="4" style="text-align: right; font-style: italic;">Amount not subject to GST - Out of scope</td>
                <td style="text-align: right;"></td>
            </tr>
        @endif
        <tr class="total-row">
            <td colspan="4" style="text-align: right;"><strong>Total</strong></td>
            <td style="text-align: right;"><strong>{{ number_format($total_amount,2) ?? '' }} @if($main_invoice->is_tts) AED @else USD @endif</strong></td>
        </tr>
        @if($main_invoice && $main_invoice->billing_currency_total_amount)
            <tr class="total-row">
                <td colspan="4" style="text-align: right;"><strong>Total</strong></td>
                <td style="text-align: right;"><strong>{{ number_format($main_invoice->billing_currency_total_amount,2).' '.$main_invoice->billing_currency ?? '' }}</strong></td>
            </tr>
        @endif
        </tbody>
    </table>
</div>

<!-- Second Page -->
<div class="page-break"></div>
<div class="invoice-page">
    <!-- Bank Details -->
    <div class="bank-details">
        <h3 style="margin-bottom: 15px;">Bank Details</h3>
        <table class="bank-table">
            <tbody>
            <tr>
                <td class="label-cell">Account Holder Name</td>
                <td>{{ $main_invoice->clientList->bankDetail ? $main_invoice->clientList->bankDetail->account_holder_name : 'FLIQ MARINE PTE. LTD.' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Account no/IBAN</td>
                <td>{{ $main_invoice->clientList->bankDetail ? $main_invoice->clientList->bankDetail->account_no : '601421431201' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Currency</td>
                <td>{{ $main_invoice->clientList->bankDetail ? optional($main_invoice->clientList->bankDetail->currency)->name : 'USD' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Bank name</td>
                <td>{{ $main_invoice->clientList->bankDetail ? optional($main_invoice->clientList->bankDetail)->bank_name : 'OVERSEA-CHINESE BANKING CORPORATION LIMITED' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Bank SWIFT/BIC</td>
                <td>{{ $main_invoice->clientList->bankDetail ? optional($main_invoice->clientList->bankDetail)->bank_swift : 'OCBCSGSGXXX' }}</td>
            </tr>
{{--            <tr>--}}
{{--                <td class="label-cell">Bank IFSC</td>--}}
{{--                <td>{{ $main_invoice->clientList->bankDetail ? optional($main_invoice->clientList->bankDetail)->bank_ifsc : 'OCBCSGSGGCF' }}</td>--}}
{{--            </tr>--}}
            <tr>
                <td class="label-cell">Bank country</td>
                <td>{{ $main_invoice->clientList->bankDetail ? optional($main_invoice->clientList->bankDetail)->bank_country : 'Singapore' }}</td>
            </tr>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
