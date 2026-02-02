<html lang="en">
<head>

    <title></title>
    <style>
        h3, h4, h5, p {
            margin: 0;
        }
        th, td {
            padding: 5px;
        }

        body, td, th {
            font-family: sans-serif;
        }

    </style>
    <meta charset="UTF-8">

</head>
<body>
<table style="width: 100%; border-collapse: collapse">
    <tbody>
    <tr>
        <td colspan="2">
            <table style="width: 100%; border: 1px solid #DDDDDD; padding: 5px">
                <tbody>
                <tr>
                    <td colspan="2" style="text-align: left; vertical-align: top">
                        <h4 style="color: #FF0000">SHIPPING INVOICE</h4>
                    </td>
                    <td style="text-align: right; color: #FF0000">
                        @if($revised)
                            <h2>REVISED {{ $revised }}</h2>
                        @endif
                    </td>

                </tr>
                <tr>
                    <td style="background: white">
                        <strong>MODE</strong>
                    </td>
                    <td style="background: white">{{ implode(', ', $prealert->manifest->mode_of_arrival) }}
                    </td>
                    <td style="text-align: right" rowspan="5">
                        <img src="data:image/png;base64,{{ \Milon\Barcode\Facades\DNS2DFacade::getBarcodePNG(route('stock.showAllStock',$stock->id), 'QRCODE')}}"
                             alt="image" style="height: 140px;"/><br>
                    </td>

                </tr>

                <tr>
                    <td style="width: 35%; background: white">
                        <strong>VESSEL NAME</strong>
                    </td>
                    <td style="background: white">
                        {{ \App\Helpers\Helper::getVesselName($manifest->vessel_id, true) ?? '-' }}
                    </td>
                </tr>

                <tr>
                    <td style="background: white">
                        <strong>MANIFEST NUMBER</strong>
                    </td>
                    <td style="background: white">{{ $manifest->manifest_code }}
                    </td>

                </tr>
                <tr>
                    <td style="vertical-align: top; background: white">
                        <strong>CONSIGNEE DETAILS</strong>
                    </td>
                    <td style="background: white">
                        {{ \App\Helpers\Helper::getVesselName($manifest->vessel_id, true) ?? '-' }}<br>
                        C/O {{ $manifest->consignee_details->name }}<br>
                        {{ $manifest->consignee_details->country }} ({{ $manifest->consigneeAirport->airport_code }})<br>
                        {!! $manifest->consignee_address ?? $manifest->consignee_details->address  !!}<br>
                        {{ $manifest->consignee_details->email }}<br>
                        {{ $manifest->consignee_details->phone }}<br>
                    </td>
                </tr>
                </tbody>
            </table>

            <table style="width: 100%; border: 1px solid #DDDDDD; padding: 5px; margin-top: 10px">
                <tbody>
                <tr>
                    <td style="padding: 0">
                        <h4>SHIPPING DETAILS:</h4>
                    </td>
                </tr>
                </tbody>
            </table>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                <tr style="background-color: #002a7a; color: #ffffff; border: 1px solid #002a7a; font-size: 12px">
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">VESSEL</th>
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">SUPPLIER</th>
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">COO</th>
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">PO NO.</th>
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">HS CODE</th>
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">PKGS</th>
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">WEIGHT(KGS)</th>
                    <th style="text-align: left;text-transform: uppercase;">Value</th>
                </tr>
                </thead>
                <tbody>
                @php($totalCW = 0)
                @php($totalPCs = 0)
                @php($totalCargoValue = 0)
                @forelse($manifest_details as $manifest_detail)
                    <?php
                    $stocks = \App\Models\StockEntry::find($manifest_detail->stock_entry_id);
                    $hs_code = \App\Models\Cargo::find($stocks->cargo);
                    $stockDetail = \App\Models\StockEntry::whereId($manifest_detail->stock_entry_id)->first();
                    $getTotalCW = \App\Models\StockEntryDetail::whereStockEntryId($manifest_detail->stock_entry_id)->sum('cw_courier');
                    $totalPCs += $stockDetail->no_of_pieces;
                    $totalCW += $getTotalCW;
                    $totalCargoValue += (int)$stocks->cargo_value;
                    ?>
                    <tr style="border: 1px solid #DDDDDD; border-collapse: collapse; font-size: 12px">
                        <td style="border: 1px solid #DDDDDD;">{{ \App\Helpers\Helper::getVesselName([$stockDetail->vessel], true) ?? "-" }}</td>
                        <td style="border: 1px solid #DDDDDD;">{{ $stockDetail->supplierName->name ?? "-"}}</td>
                        <td style="border: 1px solid #DDDDDD;">{{ $stocks->country }}</td>
                        <td style="border: 1px solid #DDDDDD;">{{ $stocks->vessel_po_no }}</td>
                        <td style="border: 1px solid #DDDDDD;">{{ $hs_code->hsn_code ?? '-'  }}</td>
                        <td style="border: 1px solid #DDDDDD; text-align: right">{{ $stockDetail->no_of_pieces }}</td>
                        <td style="border: 1px solid #DDDDDD; text-align: right">{{ $stockDetail->total_weight }}</td>
                        <td style="border: 1px solid #DDDDDD; text-align: right">
                            {{ $stocks->cargo_value ? number_format((int)$stocks->cargo_value,2) : '0.00' }}   {{ $stocks->currencyName->code ?? ' ' }}
                        </td>
                    </tr>
                @empty
                @endforelse
                </tbody>
            </table>
        </td>
    </tr>
    </tbody>
</table>

<table style="width: 100%; border-collapse: collapse; ">
    <tbody>
    <tr>
        <td colspan="2">
            <table style="width: 100%; border: 1px solid #DDDDDD; padding: 5px; margin-top: 10px">
                <tbody>
                <tr>
                    <td style="padding: 0">
                        <h4>PACKING LIST:</h4>
                    </td>
                </tr>
                </tbody>
            </table>
            <table style="width: 100%;   border-collapse: collapse;">
                <thead>
                <tr style="background-color: #002a7a; color: #ffffff; border: 1px solid #002a7a; font-size: 12px">
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">Stock No.</th>
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">SUPPLIER</th>
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">P/O NO. </th>
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">VESSEL </th>
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">PCS </th>
                    <th style="text-align: left;text-transform: uppercase;padding: 10px 10px">WEIGHT (KGS)</th>
                </tr>
                </thead>
                <tbody>
                @php($sl = 1)
                {{--            @for($i = 1; $i <= $totalPcs ;$i++ )--}}
                @php($manifestPCs=1)
                @forelse($stock_packing_lists as $stock_packing_list)
                    @for($i = 0; $i < $stock_packing_list->pieces; $i++)
                    <?php
                    $manifestStock = \App\Models\StockEntry::whereId($stock_packing_list->stock_entry_id)->first();
//                    $manifestPCs += $stock_packing_list->pieces;
                    ?>
                        <tr style="border: 1px solid #DDDDDD; border-collapse: collapse; font-size: 12px">
                            <td style="border: 1px solid #DDDDDD;" >{{ $manifestStock->stock_entry_no }}
{{--                                @if($manifestStock->transit_no and $manifestStock->transit_no != 'NA')--}}
{{--                                    <br>--}}
{{--                                    <span style="color:#FF0000;font-weight:700;"><span style="text-transform: uppercase">{{ $manifestStock->transit_no }}</span> </span>--}}
{{--                                @endif--}}
                            </td>
                            <td style="border: 1px solid #DDDDDD;" >{{ $manifestStock->supplierName->name ?? "-"}}</td>
                            <td style="border: 1px solid #DDDDDD;" >{{ $manifestStock->vessel_po_no }}</td>
                            <td style="border: 1px solid #DDDDDD;">{{ $manifestStock->vesselName->vessel_name ?? '-'  }}</td>
                            <td style="border: 1px solid #DDDDDD;">
                                <b>{{ $manifestPCs }} of {{ $manifestStock->no_of_pieces }}</b><br>
                                <b>Dims :</b> {{ $stock_packing_list->length }} / {{ $stock_packing_list->width }} / {{ $stock_packing_list->height }}
                            </td>
                            <td style="border: 1px solid #DDDDDD;">
                                <b>{{ $stock_packing_list->weight }} </b>
                            </td>
                        </tr>
                    @php($manifestPCs++)
                    @endfor
                    <?php
                    if ($manifestStock->no_of_pieces < $manifestPCs) {
                        $manifestPCs = 1;
                    }
                    ?>

                @empty
                @endforelse
                </tbody>
            </table>
            <table style="width: 100%; border: 1px solid #DDDDDD; padding: 5px;">
                <tbody>
                <tr>
                    <td style="width: 30%;">
                        <h5>TOTAL NO OF ORDERS</h5>
                    </td>
                    <td style="width: 20%;">
                        {{ $manifest_details->count() }}
                    </td>
                    <td style="width: 30%;">
                        <h5>TOTAL NO OF PACKAGES</h5>
                    </td>
                    <td style="width: 20%;">
                        {{ $totalPCs }}
                    </td>
                </tr>
                <tr>
                    <td style="width: 30%;">
                        <h5>TOTAL WEIGHT</h5>
                    </td>
                    <td style="width: 20%;">
                        {{ $totalWeight }} kgs
                    </td>
                    <td style="width: 30%;">
                        <h5>TOTAL CHARGABLE WEIGHT</h5>
                    </td>
                    <td style="width: 20%;">
                        {{ number_format($totalCW,2) }}
                    </td>
                </tr>
                <tr>
                    <td style="width: 30%;">
                        <h5>TOTAL CARGO VALUE</h5>
                    </td>
                    <td style="width: 20%;">
                        USD {{ number_format($totalCargoValue,2) }}
                    </td>
                    <td style="width: 30%;">
                        <h5>RE PACKED AS</h5>
                    </td>
                    <td style="width: 20%;">
                        NA
                    </td>
                </tr>

                </tbody>
            </table>
        </td>
    </tr>
    </tbody>
</table>
</body>
</html>
