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
        <th style="text-align: right; padding: 5px 20px;width:100%;background-color: #ffffff;color: #1a202c">
            FLIQ MARINE PTE LTD
        </th>
    </tr>
    </thead>
</table>
@forelse($stockEntry as $stock)
    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="text-align: left;font-size: 1rem;font-family: 'Nunito', sans-serif;color: #000;border-bottom: #ffffff;">
                {{ $stock->vesselName->vessel_name }}
            </td>
        </tr>
    </table>



<table style="margin-top: -5%;">
    <thead>
        <tr style="background-color: #2d4e89">
            <th style="text-align: left; padding: 5px" colspan="7">Hub: {{ $stock->stationName->station_code }} {{ $stock->stock_entry_no }}       PO No: {{ $stock->vessel_po_no }} Supplier: {{ $stock->supplierName->name }}</th>
        </tr>
    </thead>
    <tbody class="tbl-accordion-header">
    <tr style="background-color:#2d4e8973;">
        <td style="text-align: left;"><strong>Label Number </strong></td>
        <td style="text-align: right;"><strong>Weight </strong></td>
        <td style="text-align: right;"><strong>CBM </strong></td>
        <td style="text-align: right;"><strong>DIMS L/W/H </strong></td>
    </tr>

        @forelse($stock->stockDetails as $stockDetail)

    <tr>
        <td style="text-align: left;">{{ $stockDetail->stockEntry->stock_entry_no }}</td>
        <td style="text-align: right;">{{ $stockDetail->weight }} </td>
        <td style="text-align: right;">{{ $stockDetail->cbm }} </td>
        <td style="text-align: right;">{{ $stockDetail->length }} / {{ $stockDetail->width }} / {{ $stockDetail->height }} </td>
    </tr>
        @empty
        @endforelse

    </tbody>

</table>
@empty
@endforelse

</body>
</html>
