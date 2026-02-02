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
                    <td style="text-align: left; vertical-align: top">
                        <h4 style="color: #FF0000">PRE-ADVISE DOCUMENTS</h4>
                    </td>


                    <td colspan="3" style="text-align: right; vertical-align: top">
                        <strong>TRACKING NUMBER : </strong><span style="color: #0000FF"> {{ $prealert->pre_alert_number }}</span>
                    </td>

                </tr>
                <tr>
                    <td style="text-align: left; vertical-align: top">
                        <h4>MANIFEST NUMBER</h4>
                    </td>
                    <td style="text-align: left; color: #FF0000">
                        {{ $prealert->manifest->manifest_code }}
                    </td>

                </tr>
                <tr>
                    <td style="background: white">
                        <strong>MODE</strong>
                    </td>
                    <td style="background: white">{{ implode(', ', $prealert->manifest->mode_of_arrival) }}
                    </td>

                </tr>

                <tr>
                    <td style="width: 35%; background: white">
                        <strong>ORIGIN</strong>
                    </td>
                    <td style="background: white">
                        {{ $prealert->quote->originAirport->airport_name ?? ' ' }} <br><span>( {{ $prealert->quote->originAirport->airport_code ?? ' ' }} )</span>
                    </td>
                    <td style="background: white">
                        <strong>DESTINATION</strong>
                    </td>
                    <td style="background: white">{{ $manifest->consignee_details->country }} <br><span>( {{ $manifest->consigneeAirport->airport_code }} )</span>
                    </td>
                </tr>

                <tr>
                    <td style="background: white">
                        <strong>ETD</strong>
                    </td>
                    <td style="background: white">{{ \Carbon\Carbon::parse($prealert->pre_alert_etd)->format('d.m.Y') }}
                    </td>
                    <td style="background: white">
                        <strong>ETA</strong>
                    </td>
                    <td style="background: white">{{ \Carbon\Carbon::parse($prealert->pre_alert_eta)->format('d.m.Y') }}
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
                    </td>
                </tr>
                </tbody>
            </table>

            <table style="width: 100%;  padding: 5px; margin-top: 15px">
                <tbody>
                <tr>
                    <td style="padding: 0">
                        <h4>TRANSIT DETAILS</h4>
                    </td>
                </tr>
                </tbody>
            </table>

            <table style="width: 100%; border: 1px solid #DDDDDD; padding: 5px;">
                <tbody>
                <tr style="text-align: center">
                    <td style="padding: 0">
                        <h4>AWB/BL No: {{ $prealert->pre_alert_number }}</h4>
                    </td>
                </tr>
                </tbody>
            </table>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
{{--                <tr style="color: #ffffff; border: 1px solid #002a7a; font-size: 12px">--}}
{{--                    <td colspan="9" style="text-align: center; vertical-align: top;color: #000000">--}}
{{--                        <h4>AWB/BL No: {{ $prealert->pre_alert_number }}</h4>--}}
{{--                </tr>--}}
                <tr style="background-color: #002a7a; color: #ffffff; border: 1px solid #002a7a; font-size: 12px">
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">Departure</th>
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">Destination</th>
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">Flight No</th>
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">ETD</th>
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">ETA</th>
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">ATA</th>
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">Revised Schedule</th>
                    <th style="text-align: left;text-transform: uppercase;">Shipment Remarks</th>
                </tr>
                </thead>
                <tbody>
                @forelse($preAlertDetails as $preAlertDetail)
                    <?php
                        $departure = '';
                        $departureAirport = $preAlertDetail->departure ? \App\Models\AirportCode::whereId($preAlertDetail->departure)->first() : '';
                        if($departureAirport){
                            $departure = $departureAirport->city_name;
                        }

                        $destination = '';
                        $destinationAirport = $preAlertDetail->destination ? \App\Models\AirportCode::whereId($preAlertDetail->destination)->first() : '';
                        if($destinationAirport){
                            $destination = $destinationAirport->city_name;
                        }
                        ?>
                    <tr style="border: 1px solid #DDDDDD; border-collapse: collapse; font-size: 12px">
                        <td style="border: 1px solid #DDDDDD;">{{ $departure ?? ' ' }}</td>
                        <td style="border: 1px solid #DDDDDD;">{{ $destination ?? ' ' }}</td>
                        <td style="border: 1px solid #DDDDDD;">{{ $preAlertDetail->reference_no }}</td>
                        <td style="border: 1px solid #DDDDDD;">{{ $preAlertDetail->departure_date ? \Carbon\Carbon::parse($preAlertDetail->departure_date)->format('d-m-Y').' '. optional($preAlertDetail)->etd_time : ' ' }}</td>
                        <td style="border: 1px solid #DDDDDD; white-space: nowrap">{{ $preAlertDetail->transit_eta ? \Carbon\Carbon::parse($preAlertDetail->transit_eta)->format('d-m-Y').' '. optional($preAlertDetail)->eta_time : ' ' }}</td>
                        <td style="border: 1px solid #DDDDDD; white-space: nowrap">{{ $preAlertDetail->transit_ata ? \Carbon\Carbon::parse($preAlertDetail->transit_ata)->format('d-m-Y') : ' ' }}</td>
                        <td style="border: 1px solid #DDDDDD;">{{ $preAlertDetail->revised_schedule ? \Carbon\Carbon::parse($preAlertDetail->revised_schedule)->format('d-m-Y') : ' ' }}</td>
                        <td style="border: 1px solid #DDDDDD;">{{ $preAlertDetail->shipment_delay_remark }}</td>
                    </tr>
                @empty
                @endforelse
                </tbody>
            </table>

            <table style="width: 100%; border: 1px solid #DDDDDD; padding: 5px;margin-top: 10px;">
                <tbody>
                <tr style="text-align: center">
                    <td style="padding: 0">
                        <h4>CARGO SPECIFICATION</h4>
                    </td>
                </tr>
                </tbody>
            </table>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                <tr style="background-color: #002a7a; color: #ffffff; border: 1px solid #002a7a; font-size: 12px">
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">Ttl Colli
                        <br> <i>(pieces)</i></th>
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">Ttl Weight
                        <br> <i>(kgs)</i></th>
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">Packed as  <br> <i>(pieces)</i></th>
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">Packed as  <br> <i>(kgs)</i></th>
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">Chargeable Weight<br> <i>(kgs)</i></th>
                    <th style="text-align: left;text-transform: uppercase;">Description of the Goods</th>
                </tr>
                </thead>
                <tbody>
                @forelse($preAlertDetails as $preAlertDetail)

                    <tr style="border: 1px solid #DDDDDD; border-collapse: collapse; font-size: 12px">
                        <td style="border: 1px solid #DDDDDD;">{{ $totalCargoPcs }}</td>
                        <td style="border: 1px solid #DDDDDD;">{{ number_format($totalCargoCW,2) }}</td>
                        <td style="border: 1px solid #DDDDDD;">{{ $totalCargoPcs }}</td>
                        <td style="border: 1px solid #DDDDDD;">-</td>
                        <td style="border: 1px solid #DDDDDD;">{{ $totalCargoCW}}</td>
                        <td style="border: 1px solid #DDDDDD;">In Transit</td>
                    </tr>
                @empty
                @endforelse
                </tbody>
            </table>

            <table style="width: 100%;  padding: 5px; margin-top: 15px">
                <tbody>
                <tr>
                    <td style="padding: 0">
                        <h4>LIST OF ORDERS</h4>
                    </td>
                </tr>
                </tbody>
            </table>

            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                <tr style="background-color: #002a7a; color: #ffffff; border: 1px solid #002a7a; font-size: 12px">
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">VESSEL</th>
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">SUPPLIER</th>
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">PO REF NO.</th>
                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">NO. OF PKGS</th>
                    <th style="text-align: left;text-transform: uppercase;">WEIGHT(KGS)</th>
                </tr>
                </thead>
                <tbody>
                @php($totalCW = 0)
                @php($totalPCs = 0)
                @forelse($manifest_details as $manifest_detail)
                    <?php
                    $stockDetail = \App\Models\StockEntry::whereId($manifest_detail->stock_entry_id)->first();
                    $getTotalCW = \App\Models\StockEntryDetail::whereStockEntryId($manifest_detail->stock_entry_id)->sum('cw_courier');
                    $totalPCs += $stockDetail->no_of_pieces;
                    $totalCW += $getTotalCW;
                    ?>

                    <tr style="border: 1px solid #DDDDDD; border-collapse: collapse; font-size: 12px">
                        <td style="border: 1px solid #DDDDDD;">{{ \App\Helpers\Helper::getVesselName([$stockDetail->vessel], true) ?? "-" }}</td>
                        <td style="border: 1px solid #DDDDDD;">{{ $stockDetail->supplierName->name ?? "-" }}</td>
                        <td style="border: 1px solid #DDDDDD;">{{ $stockDetail->vessel_po_no }}</td>
                        <td style="border: 1px solid #DDDDDD;">{{ $stockDetail->no_of_pieces }}</td>
                        <td style="border: 1px solid #DDDDDD;">{{ $stockDetail->total_weight }}</td>
                    </tr>
                @empty
                @endforelse
                </tbody>
            </table>
            <table style="width: 100%; border: 1px solid #DDDDDD; padding: 5px;margin-top: 10px;">
                <tbody>
                <tr>
                    <td style="width: 30%;background: white">
                        <h5>TOTAL NO OF PACKAGES</h5>
                    </td>
                    <td style="width: 20%;background: white">
                        {{ $totalPCs }}
                    </td>
                    <td style="width: 30%;background: white">
                        <h5>TOTAL WEIGHT</h5>
                    </td>
                    <td style="width: 20%;background: white">
                        {{ number_format($totalWeight,2) }} Kgs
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
