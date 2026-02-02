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
            <span style="margin-left: -17px">Deliver to</span>
        </th>
        <th style="text-align: right; padding: 5px 20px;width:100%;background-color: #ffffff;color: #1a202c">
            FLIQ MARINE PTE LTD
        </th>
    </tr>
    <tr style="height: 20px;">
        <td style="width:50%;text-align: left;border-bottom: #ffffff; vertical-align: top; white-space: pre-line">
            {!! $quoteRequest->clientName->name !!} <br> {!! $quoteRequest->clientName->address !!}<br>
            <b>Departure : </b> {{ $quoteRequest->destinationAirport->airport_code }} {{ $quoteRequest->destinationAirport->airport_name }}<br>
            <b>Deadline  <span style="margin-left: 10px">:</span> </b>  {{ \Carbon\Carbon::parse($quoteRequest->vessel_etd)->format('d/m/Y') }}

        </td>
        <td style="width:70%;text-align: right;border-bottom: #ffffff;">
            <p style="margin-left: 5%">
                1 C'WEALTH LN, <br>
                #06-17. <br>
                Singapore 149544. <br>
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
        <th style="text-align: left; padding: 5px" colspan="7">Totals</th>
    </tr>
    </thead>
    <tbody class="tbl-accordion-header">
    @php
        $CBM = \App\Models\StockEntryDetail::whereIn('stock_entry_id',$quoteStock)->sum('cbm');
        $no_of_pieces = \App\Models\StockEntryDetail::whereIn('stock_entry_id',$quoteStock)->sum('pieces');
        $total_weight = \App\Models\StockEntryDetail::whereIn('stock_entry_id',$quoteStock)->sum('weight');
//        dd($CBM,$no_of_pieces,$total_weight,);
    @endphp
    <tr><td style="text-align: left;border-bottom: #ffffff;padding: 5px; width: 60%"></td></tr>
    <tr>
        <td colspan="7" style="text-align: left;border-bottom: #ffffff;padding: 5px; width: 60%"><strong>Total No of Pieces </strong><span >:</span> {{ $no_of_pieces }} pcs</td>
    </tr>
    <tr>
        <td colspan="7" style="text-align: left;border-bottom: #ffffff;padding: 5px;"><strong>Total CBM </strong><span style="margin-left: 55px;">:</span> {{ $CBM }} CBM</td>
    </tr>
    <tr>
        <td colspan="7" style="text-align: left;border-bottom: #ffffff;padding: 5px;"><strong>Total Weight </strong><span style="margin-left: 42px;">:</span> {{ $total_weight }} Kg</td>
    </tr>
    <tr><td style="text-align: left;border-bottom: #ffffff;padding: 5px; width: 60%"></td></tr>
    <tr><td style="text-align: left;border-bottom: #ffffff;padding: 5px; width: 60%"></td></tr>

    </tbody>

</table>

<table style="margin-top: -5%;">
    <thead>
    <tr>
        <th colspan="2" style="text-align: left; padding: 5px">Cost</th>
        <th style="text-align: right; padding: 5px"></th>
        <th style="text-align: right; padding: 5px">USD</th>
        <th colspan="3" style="text-align: right; padding: 5px">Stock No</th>
    </tr>
    </thead>
    <tbody class="tbl-accordion-header">
    @forelse($stockCharges as $stockCharge)
        <tr>
            <td colspan="2" style="text-align: left;"> {{ $stockCharge->description ?? '' }}</td>
            <td style="text-align: right;">{{ number_format($stockCharge->charges,2) ?? '' }} {{ $stockCharge->currencyName->code ?? '' }}</td>
            <td style="text-align: right;">{{ ($stockCharge->charges) ? number_format($stockCharge->usdValue(),2) : 0 }} USD</td>
            <td colspan="3" style="text-align: right;">{{ $stockCharge->stockEntry->stock_entry_no ?? '' }}</td>
        </tr>
    @empty
    @endforelse
    <tr>
        <td  colspan="3" style="text-align: right;border-bottom: #ffffff;">Total</td>
        <td style="text-align: right;border-bottom: #ffffff;">{{ number_format($totalValue,2) ?? '' }} USD</td>
        <td style="text-align: right;border-bottom: #ffffff;"></td>
    </tr>

    </tbody>

</table>
<br>

</body>
</html>
