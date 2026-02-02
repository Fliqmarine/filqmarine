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

@if($manifest_revisions->count() > 1)


    <table style="width: 100%; border-collapse: collapse">

        <tbody>

        <tr>

            <td colspan="2">

                <table style="width: 100%; border: 1px solid #DDDDDD; padding: 5px">

                    <tbody>

                    <tr>

                        <td colspan="2" style="text-align: left; vertical-align: top">

                            <h4 style="color: #FF0000">MANIFEST / SHIPPING INSTRUCTIONS
                                <br>
                                <br>
                                <span style="color:black">MODE</span>
                                <span style="color:blue;margin-left: 39%">  {{ strtoupper(implode(',',$manifest->mode_of_arrival)) }}</span>
                            </h4>

                        </td>

                        <td style="text-align: right">
                            <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/tohub.png'))) }}"
                         alt="" style="height: 75px">
{{--                                    <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/tohub.png'))) }}" style="height: 85px;">--}}
{{--                                    <img src="https://portal.fliqmarine.com/images/tohub.png" style="height: 85px;">--}}
{{--                            <h3><img src="https://portal.fliqmarine.com/images/tohub.png"></h3>--}}

                            <p>

                                <strong>{{ $manifest->consignee_details->country }} ( {{ $manifest->consigneeAirport->airport_code }} )</strong>

                            </p>

                        </td>

                    </tr>

                    <tr>

                        <td>

                            <strong>MANIFEST NUMBER</strong>

                        </td>

                        <td style="color: #FF0000">

                            <strong>{{ $manifest->manifest_code }}</strong>

                        </td>

                        <td style="text-align: right; color: #FF0000">

                            @if($revised)

                                <h2>REVISED {{ $revised }}</h2>

                            @endif

                        </td>

                    </tr>

                    <tr>

                    </tr>

                    <tr>

                        <td style="width: 35%; background: white">

                            <strong>HUB</strong>

                        </td>

                        <td style="background: white">

                            {{ $stock->stationName->name }}

                        </td>

                        <td style="text-align: right" rowspan="7">

                            <img src="data:image/png;base64,{{ \Milon\Barcode\Facades\DNS2DFacade::getBarcodePNG(route('stock.showAllStock',$stock->id), 'QRCODE')}}"

                                 alt="image" style="height: 140px;"/><br><br>

                            <strong>{{ $manifest->manifest_code }}</strong>

                        </td>

                    </tr>

                    <tr>

                        <td style="background: white">

                            <strong>VESSEL NAME</strong>

                        </td>

                        <td style="background: white">

                            {{ \App\Helpers\Helper::getVesselName($manifest->vessel_id, true) ?? '-' }}

                        </td>

                    </tr>

                    <tr>

                        <td style="background: white">

                            <strong>WAREHOUSE LOCATION</strong>

                        </td>

                        <td style="background: white">

                            {{ $stock->stationName->name }} ( {{ $stock->stationName->station_code }} )

                        </td>

                    </tr>

                    <tr>

                        <td style="background: white">

                            <strong>ORIGIN</strong>

                        </td>

                        <td style="background: white">

                            {{ $manifest->quote->originAirport->city_name }} ( {{ $manifest->quote->originAirport->airport_code }} )

                        </td>

                    </tr>

                    <tr>

                        <td style="background: white">

                            <strong>DESTINATION</strong>

                        </td>

                        <td style="background: white">

                            {{ $manifest->consignee_details->country }} ( {{ $manifest->consigneeAirport->airport_code }} )

                        </td>

                    </tr>

                    <tr>

                        <td style="background: white">

                            <strong>ETD</strong>

                        </td>

                        <td style="background: white">

                            {{ \Carbon\Carbon::parse($manifest->activation)->format('d.m.Y') }}

                        </td>

                    </tr>

                    <tr>

                        <td style="background: white">

                            <strong>ETA</strong>

                        </td>

                        <td style="background: white">

                            {{ \Carbon\Carbon::parse($manifest->deadline)->format('d.m.Y') }}

                        </td>

                    </tr>

                    <tr>

                        <td style="vertical-align: top; background: white">

                            <strong>CONSIGNEE DETAILS</strong>

                        </td>

                        <td style="background: white">

                            {{ \App\Helpers\Helper::getVesselName($manifest->vessel_id, true) ?? '-' }}<br>

                            C/O {{ $manifest->consignee_details->name }}<br>

                            {!! $manifest->consignee_address ?? $manifest->consignee_details->address !!}<br>

                            {{ $manifest->consignee_details->email }}<br>

                            {{ $manifest->consignee_details->phone }}<br>

                        </td>

                    </tr>
                    @if($manifest->notify_party)
                        <tr>

                            <td style="vertical-align: top; background: white">

                                <strong>NOTIFY PARTY</strong>

                            </td>

                            <td style="background: white">

                                {!! $manifest->notify_party !!}

                            </td>

                        </tr>
                    @endif

                        <?php
                        $repacking_count = collect($stock_details)->where('repacking_status', 1)->count();
                    if ($repacking_count > 0) {
                        ?>
                    <tr>
                        <td colspan="3" style="color: red; font-weight: bold;">** Repacking Required</td>
                    </tr>
                    <?php } ?>

                    </tbody>

                </table>

                <table style="width: 100%; border: 1px solid #DDDDDD; padding: 5px; margin-top: 10px">

                    <tbody>

                    <tr>

                        <td style="width: 35%;">

                            <h4 style="color: #FF0000">INSTRUCTIONS FROM OPERATOR</h4>

                        </td>

                        <td style="background-color: yellow;">
                            <b>{!! $manifest->agent_instruction ?? "-" !!}</b>
                        </td>

                    </tr>

                    </tbody>

                </table>

                <table style="width: 100%; border: 1px solid #DDDDDD; padding: 5px; margin-top: 10px">

                    <tbody>

                    <tr>

                        <td style="padding: 0">

                            <h4>Revised Comments:</h4>

                        </td>

                    </tr>

                    </tbody>

                </table>

                <table style="width: 100%; border-collapse: collapse;">

                    <thead>

                    <tr style="background-color: #002a7a; color: #ffffff; border: 1px solid #002a7a">

                        <th style="width: 25%; text-align: left; border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none">DATE</th>

                        <th style="text-align: left; padding-left: 10px">COMMENTS</th>

                    </tr>

                    </thead>

                    <tbody>

                    @forelse($manifest_revisions as $manifest_revision)

                        <tr style="border: 1px solid #B8B8B8; border-collapse: collapse">

                            <td style="border: 1px solid #B8B8B8;">{{ \Carbon\Carbon::parse($manifest_revision->created_at)->format('d-m-Y H:i') }}</td>

                            <td style="border: 1px solid #B8B8B8;">{{ $manifest_revision->comment }}</td>

                        </tr>

                    @empty

                    @endforelse

                    </tbody>

                </table>

            </td>

        </tr>

        </tbody>

    </table>


    <p style="page-break-after: always;"></p>

@endif


<table style="width: 100%; border-collapse: collapse;">

    <tbody>

    <tr>


            @if($manifest_revisions->count() <= 1)

                <table style="width: 100%; border: 1px solid #DDDDDD; padding: 5px">

                    <tbody>

                    <tr>

                        <td colspan="2" style="text-align: left; vertical-align: top">

                            <h4 style="color: #FF0000">MANIFEST / SHIPPING INSTRUCTIONS
                                <br>
                                <br>
                                <span style="color:black">MODE</span>
                                <span style="color:blue;margin-left: 36%">{{ strtoupper(implode(',',$manifest->mode_of_arrival)) }}</span>
                            </h4>

                        </td>

                        <td style="text-align: right">

                            <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/tohub.png'))) }}"
                         alt="" style="height: 75px">

{{--                            <img src="{{ asset('images/tohub.png') }}" style="height: 85px;">--}}
{{--                            <img src="https://portal.fliqmarine.com/images/tohub.png">--}}

                            <p>

                                <strong>{{ $manifest->consignee_details->country }} ( {{ $manifest->consigneeAirport->airport_code }} )</strong>

                            </p>

                        </td>

                    </tr>

                    <tr>

                        <td>

                            <strong>MANIFEST NUMBER</strong>

                        </td>

                        <td style="color: #FF0000">

                            <strong>{{ $manifest->manifest_code }}</strong>

                        </td>

                        <td style="text-align: right; color: #FF0000">

                            @if($revised)

                                <h2>REVISED {{ $revised }}</h2>

                            @endif

                        </td>

                    </tr>

                    <tr>

                    </tr>

                    <tr>

                        <td style="width: 35%; background: white">

                            <strong>HUB</strong>

                        </td>

                        <td style="background: white">

                            {{ $stock->stationName->name }}

                        </td>

                        <td style="text-align: right" rowspan="7">

                            <img src="data:image/png;base64,{{ \Milon\Barcode\Facades\DNS2DFacade::getBarcodePNG(route('stock.showAllStock',$stock->id), 'QRCODE')}}"

                                 alt="image" style="height: 140px;"/><br><br>

                            <strong>{{ $manifest->manifest_code }}</strong>

                        </td>

                    </tr>

                    <tr>

                        <td style="background: white">

                            <strong>VESSEL NAME</strong>

                        </td>

                        <td style="background: white">

                            @php

                                $vessel_ids = (gettype($manifest->vessel_id) == 'array') ? $manifest->vessel_id : (array)$manifest->vessel_id;

                            @endphp

                            {{ \App\Helpers\Helper::getVesselName($vessel_ids, true) ?? '-' }}

                        </td>

                    </tr>

                    <tr>

                        <td style="background: white">

                            <strong>WAREHOUSE LOCATION</strong>

                        </td>

                        <td style="background: white">

                            {{ $stock->stationName->name }} ( {{ $stock->stationName->station_code }} )

                        </td>

                    </tr>

                    <tr>

                        <td style="background: white">

                            <strong>ORIGIN</strong>

                        </td>

                        <td style="background: white">

                            {{ $manifest->quote->originAirport->city_name }} ( {{ $manifest->quote->originAirport->airport_code }} )

                        </td>

                    </tr>

                    <tr>

                        <td style="background: white">

                            <strong>DESTINATION</strong>

                        </td>

                        <td style="background: white">

                            {{ $manifest->consignee_details->country }} ( {{ $manifest->consigneeAirport->airport_code }} )

                        </td>

                    </tr>

                    <tr>

                        <td style="background: white">

                            <strong>ETD</strong>

                        </td>

                        <td style="background: white">

                            {{ \Carbon\Carbon::parse($manifest->activation)->format('d.m.Y') }}

                        </td>

                    </tr>

                    <tr>

                        <td style="background: white">

                            <strong>ETA</strong>

                        </td>

                        <td style="background: white">

                            {{ \Carbon\Carbon::parse($manifest->deadline)->format('d.m.Y') }}

                        </td>

                    </tr>

                    <tr>

                        <td style="vertical-align: top; background: white">

                            <strong>CONSIGNEE DETAILS</strong>

                        </td>

                        <td style="background: white">

                            {{ \App\Helpers\Helper::getVesselName($manifest->vessel_id, true) ?? '-' }}<br>

                            C/O {{ $manifest->consignee_details->name }}<br>


                            {!! $manifest->consignee_address ?? $manifest->consignee_details->address !!}<br>

                            {{ $manifest->consignee_details->email }}<br>

                            {{ $manifest->consignee_details->phone }}<br>

                        </td>

                    </tr>

                    @if($manifest->notify_party)
                        <tr>

                            <td style="vertical-align: top; background: white">

                                <strong>NOTIFY PARTY</strong>

                            </td>

                            <td style="background: white">

                                {!! $manifest->notify_party !!}

                            </td>

                        </tr>
                    @endif

                        <?php
                        $repacking_count = collect($stock_details)->where('repacking_status', 1)->count();
                    if ($repacking_count > 0) {
                        ?>
                    <tr>
                        <td colspan="3" style="color: red; font-weight: bold;">** Repacking Required</td>
                    </tr>
                    <?php } ?>


                    </tbody>

                </table>

                <table style="width: 100%; border: 1px solid #DDDDDD; padding: 5px; margin-top: 10px">

                    <tbody>

                    <tr>

                        <td style="width: 35%;">

                            <h4 style="color: #FF0000">INSTRUCTIONS FROM OPERATOR</h4>

                        </td>

                        <td style="background-color: yellow;">
                            <b>{!! $manifest->agent_instruction ?? "-" !!}</b>
                        </td>

                    </tr>

                    </tbody>

                </table>


                <p style="page-break-after: always;"></p>

            @endif
                <p style="page-break-after: always;">
            <table style="width: 100%; border-collapse: collapse; ">

                <tbody>

                <tr>

                    <td colspan="2">
                        <table style="width: 100%; border: 1px solid #DDDDDD; padding: 5px">

                            <tbody>

                            <tr>

                                <td>

                                    <strong>MANIFEST NUMBER</strong>

                                </td>

                                <td style="color: #FF0000">

                                    <strong>{{ $manifest->manifest_code }}</strong>

                                </td>

                                <td style="text-align: right; color: #FF0000">

                                    @if($revised)

                                        <h2>REVISED {{ $revised }}</h2>

                                    @endif

                                </td>

                            </tr>

                            <tr>

                            </tr>

                            <tr>

                                <td style="width: 35%; background: white">

                                    <strong>HUB</strong>

                                </td>

                                <td style="background: white">

                                    {{ $stock->stationName->name }}

                                </td>

                                <td style="text-align: right" rowspan="7">

                                    <img src="data:image/png;base64,{{ \Milon\Barcode\Facades\DNS2DFacade::getBarcodePNG(route('stock.showAllStock',$stock->id), 'QRCODE')}}"

                                         alt="image" style="height: 140px;"/><br><br>

                                    <strong>{{ $manifest->manifest_code }}</strong>

                                </td>

                            </tr>

                            <tr>

                                <td style="background: white">

                                    <strong>VESSEL NAME</strong>

                                </td>

                                <td style="background: white">

                                    {{ \App\Helpers\Helper::getVesselName($manifest->vessel_id, true) ?? '-' }}

                                </td>

                            </tr>

                            <tr>

                                <td style="background: white">

                                    <strong>WAREHOUSE LOCATION</strong>

                                </td>

                                <td style="background: white">

                                    {{ $stock->stationName->name }} ( {{ $stock->stationName->station_code }} )

                                </td>

                            </tr>

                            <tr>

                                <td style="background: white">

                                    <strong>ORIGIN</strong>

                                </td>

                                <td style="background: white">

                                    {{ $manifest->quote->originAirport->city_name }} ( {{ $manifest->quote->originAirport->airport_code }} )

                                </td>

                            </tr>

                            <tr>

                                <td style="background: white">

                                    <strong>DESTINATION</strong>

                                </td>

                                <td style="background: white">

                                    {{ $manifest->consignee_details->country }} ( {{ $manifest->consigneeAirport->airport_code }} )

                                </td>

                            </tr>

                            <tr>

                                <td style="vertical-align: top; background: white">

                                    <strong>CONSIGNEE DETAILS</strong>

                                </td>

                                <td style="background: white">

                                    {{ \App\Helpers\Helper::getVesselName($manifest->vessel_id, true) ?? '-' }}<br>

                                    C/O {{ $manifest->consignee_details->name }}<br>


                                    {!! $manifest->consignee_address ?? $manifest->consignee_details->address !!}<br>

                                    {{ $manifest->consignee_details->email }}<br>

                                    {{ $manifest->consignee_details->phone }}<br>

                                </td>

                            </tr>

                            </tbody>

                        </table>


                    </td>

                </tr>

                </tbody>

            </table>
            <table style="width: 100%; border: 1px solid #DDDDDD; padding: 5px; margin-top: 10px">

                <tbody>

                <tr>

                    <td style="padding: 0">

                        <h4>MANIFEST / INVOICE</h4>

                    </td>

                </tr>

                </tbody>

            </table>
            <table style="width: 100%; border-collapse: collapse;zoom: 90%;table-layout: fixed;">

{{--                <thead style="display: table-header-group;">--}}

{{--                <tr style="background-color: #002a7a; color: #ffffff; border: 1px solid #002a7a; font-size: 12px; white-space: nowrap;">--}}

{{--                    <th style="width: 15%;text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">SUPPLIER</th>--}}

{{--                    <th style="width: 14%;text-align: left;text-transform: uppercase;">Stock No.</th>--}}

{{--                    <th style="width: 18%;text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">P/O NO.</th>--}}

{{--                    <th style="width: 14%;text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">Description</th>--}}

{{--                    <th style="width: 5%;text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">PCS</th>--}}

{{--                    <th style="width: 13%;text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">WEIGHT (KGS)</th>--}}

{{--                    <th style="width: 8%;text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">CBM</th>--}}

{{--                    <th style="width: 13%;text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">Cargo Value</th>--}}

{{--                </tr>--}}

{{--                </thead>--}}

                <thead style="display: table-header-group;">
                <tr style="background-color: #002a7a; color: #ffffff; border: 1px solid #002a7a; font-size: 12px;">
                    <th style="width: 15%; text-align: left; text-transform: uppercase; border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px; white-space: normal; word-wrap: break-word; overflow-wrap: anywhere;">SUPPLIER</th>

                    <th style="width: 14%; text-align: left; text-transform: uppercase; white-space: normal; word-wrap: break-word; overflow-wrap: anywhere;">Stock No.</th>

                    <th style="width: 18%; text-align: left; text-transform: uppercase; border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px; white-space: normal; word-wrap: break-word; overflow-wrap: anywhere;">P/O NO.</th>

                    <th style="width: 14%; text-align: left; text-transform: uppercase; border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px; white-space: normal; word-wrap: break-word; overflow-wrap: anywhere;">Description</th>

                    <th style="width: 5%; text-align: left; text-transform: uppercase; border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px; white-space: normal; word-wrap: break-word; overflow-wrap: anywhere;">PCS</th>

                    <th style="width: 13%; text-align: left; text-transform: uppercase; border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px; white-space: normal; word-wrap: break-word; overflow-wrap: anywhere;">WEIGHT (KGS)</th>

                    <th style="width: 8%; text-align: left; text-transform: uppercase; border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px; white-space: normal; word-wrap: break-word; overflow-wrap: anywhere;">CBM</th>

                    <th style="width: 13%; text-align: left; text-transform: uppercase; border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px; white-space: normal; word-wrap: break-word; overflow-wrap: anywhere;">Cargo Value</th>
                </tr>
                </thead>


                <tbody style="display: table-row-group;">

                @php($totalCW = 0)

                @php($totalCBM = 0)

                @php($totalPCs = 0)

                @forelse($manifest_details as $manifest_detail)

                        <?php

                        $stockDetail = \App\Models\StockEntry::whereId($manifest_detail->stock_entry_id)->first();

                        $getTotalCW = (in_array('Air',$manifest_detail->manifest->mode_of_arrival)) ? \App\Models\StockEntryDetail::whereStockEntryId($manifest_detail->stock_entry_id)->sum('cw_air') : \App\Models\StockEntryDetail::whereStockEntryId($manifest_detail->stock_entry_id)->sum('cw_courier');

                        $getTotalCMB = \App\Models\StockEntryDetail::whereStockEntryId($manifest_detail->stock_entry_id)->sum('cbm');

                        $cargoUsdValue = (int)$stockDetail->usdValue() ?? 0;

                        $totalPCs += $stockDetail->no_of_pieces;

                        $totalCW += $getTotalCW;

                        $totalCBM += $getTotalCMB;

                        ?>

                        <?php

                        $dg_value = \App\Models\StockEntryDetail::whereStockEntryId($manifest_detail->stock_entry_id)->whereDg('1')->first();

                        $medicine_good = \App\Models\StockEntryDetail::whereStockEntryId($manifest_detail->stock_entry_id)->whereMedicine('1')->first();

                        $height_check = \App\Models\StockEntryDetail::whereStockEntryId($manifest_detail->stock_entry_id)->max('height');

                        $length_check = \App\Models\StockEntryDetail::whereStockEntryId($manifest_detail->stock_entry_id)->max('length');

                        $width_check = \App\Models\StockEntryDetail::whereStockEntryId($manifest_detail->stock_entry_id)->max('width');

                        $stock_vessel_po = $stockDetail->vessel_po_no;
                        $stock_vessel_po_split = [];
                        $stock_res_str = array_chunk(explode(",",$stock_vessel_po),2);
                        foreach( $stock_res_str as $val){
                            $stock_vessel_po_split[]  = implode(",",$val);
                        }
                        $stock_vessel_po_split = array_filter($stock_vessel_po_split);
//                        if($stockDetail->stock_entry_no == 'CAI10005') {
//                            dd($stock_vessel_po_split);
//                        }
                        $output = implode(",",$stock_vessel_po_split);

//                        $pattern = '#([^[])/me([^\n\r$]*)([\n\r$])#';
//                        $replacement = ',<br>';
//                        $stock_vessel_po_split = [];
//                        $test = '';
//                        $stock_res_str = array_chunk(explode(",",$stock_vessel_po),2);
//
//                        foreach( $stock_res_str as $val){
//                            $po_no_string = implode(',',$val);
//                            $test = preg_replace($pattern,$replacement,$po_no_string);
//                            $stock_vessel_po_split[]  = $test;
//                        }
//                        $stock_vessel_po_split = array_filter($stock_vessel_po_split);
//                        if($stockDetail->stock_entry_no == 'CAI10005') {
//                            dd($stock_vessel_po_split);
//                        }
//                        $output = implode(",<br>",$stock_vessel_po_split);

                        ?>

{{--                    <tr style="border: 1px solid #DDDDDD; border-collapse: collapse; font-size: 12px;page-break-inside: avoid">--}}

{{--                        <td style="border: 1px solid #DDDDDD;" >--}}


{{--                            {{ $stockDetail->supplierName->name ?? "-"}}--}}


{{--                            @if($medicine_good)--}}


{{--                                <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/ico/medicine.png'))) }}"--}}

{{--                                     style="width: 20px; border-radius: 4px; margin-right: 5px">--}}

{{--                            @endif--}}

{{--                            @if($dg_value)--}}

{{--                                <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/ico/danger-icon.png'))) }}"--}}

{{--                                     style="width: 20px; border-radius: 4px; margin-right: 5px; ">--}}

{{--                            @endif--}}

{{--                        </td>--}}

{{--                        <td style="border: 1px solid #DDDDDD;">{{ $stockDetail->stock_entry_no }}--}}

{{--                            @if($stockDetail->transit_no and $stockDetail->transit_no != 'NA')--}}

{{--                                <br>--}}

{{--                                <span style="color:#FF0000;font-weight:700;word-wrap: break-word"> <span style="text-transform: uppercase">{{ $stockDetail->transit_no }}</span> </span>--}}

{{--                            @endif--}}

{{--                        </td>--}}

{{--                        <td style="border: 1px solid #DDDDDD; white-space: nowrap">--}}
{{--                            {!! str_replace(',', '<br>', $output) !!}--}}
{{--                            {!! preg_replace('/[\/,]/', '<br>', $output) !!}--}}

{{--                        </td>--}}

{{--                        <td style="border: 1px solid #DDDDDD;">{!! $stockDetail->cargoDesc->description ?? '-' !!}</td>--}}

{{--                        <td style="border: 1px solid #DDDDDD; text-align: right">{{ $stockDetail->no_of_pieces }}</td>--}}

{{--                        <td style="border: 1px solid #DDDDDD; text-align: right">{{ $stockDetail->total_weight }}</td>--}}

{{--                        <td style="border: 1px solid #DDDDDD; text-align: right">{{ $getTotalCMB }}</td>--}}

{{--                        <td style="border: 1px solid #DDDDDD; text-align: right">{{ $cargoUsdValue.' USD' }}</td>--}}

{{--                    </tr>--}}

                        <tr style="border: 1px solid #DDDDDD; border-collapse: collapse; font-size: 12px; page-break-inside: avoid">
                            <td style="border: 1px solid #DDDDDD; white-space: normal; word-wrap: break-word; overflow-wrap: anywhere;">
                                {{ $stockDetail->supplierName->name ?? "-" }}
                                @if($medicine_good)
                                    <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/ico/medicine.png'))) }}" style="width: 20px; border-radius: 4px; margin-right: 5px">
                                @endif
                                @if($dg_value)
                                    <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/ico/danger-icon.png'))) }}" style="width: 20px; border-radius: 4px; margin-right: 5px;">
                                @endif
                            </td>

                            <td style="border: 1px solid #DDDDDD; white-space: normal; word-wrap: break-word; overflow-wrap: anywhere;">
                                {{ $stockDetail->stock_entry_no }}
                                @if($stockDetail->transit_no and $stockDetail->transit_no != 'NA')
                                    <br>
                                    <span style="color:#FF0000;font-weight:700;word-wrap: break-word; overflow-wrap: anywhere;">
                <span style="text-transform: uppercase">{{ $stockDetail->transit_no }}</span>
            </span>
                                @endif
                            </td>

                            <td style="border: 1px solid #DDDDDD; white-space: normal; word-wrap: break-word; overflow-wrap: anywhere;">
                                {!! preg_replace('/[\/,]/', '<br>', $output) !!}
                            </td>

                            <td style="border: 1px solid #DDDDDD; white-space: normal; word-wrap: break-word; overflow-wrap: anywhere;">
                                {!! $stockDetail->cargoDesc->description ?? '-' !!}
                            </td>

                            <td style="border: 1px solid #DDDDDD; text-align: right; white-space: normal; word-wrap: break-word; overflow-wrap: anywhere;">
                                {{ $stockDetail->no_of_pieces }}
                            </td>

                            <td style="border: 1px solid #DDDDDD; text-align: right; white-space: normal; word-wrap: break-word; overflow-wrap: anywhere;">
                                {{ $stockDetail->total_weight }}
                            </td>

                            <td style="border: 1px solid #DDDDDD; text-align: right; white-space: normal; word-wrap: break-word; overflow-wrap: anywhere;">
                                {{ $getTotalCMB }}
                            </td>

                            <td style="border: 1px solid #DDDDDD; text-align: right; white-space: normal; word-wrap: break-word; overflow-wrap: anywhere;">
                                {{ $cargoUsdValue.' USD' }}
                            </td>
                        </tr>

                @empty

                @endforelse

                </tbody>

            </table>

            <table style="width: 100%; border: 1px solid #DDDDDD; padding: 5px;">

                <tbody>

                <tr style="page-break-inside: avoid">

                    <td style="width: 30%;">

                        <h5>TOTAL NO OF PACKAGES</h5>

                    </td>

                    <td style="width: 20%;">

                        {{ $totalPcs }} pcs

                    </td>

                    <td style="width: 30%;">

                        <h5>TOTAL WEIGHT</h5>

                    </td>

                    <td style="width: 20%;">

                        {{ $totalWeight }} kgs

                    </td>

                </tr>

                <tr>

                    <td style="width: 30%;">

                        <h5>TOTAL CHARGABLE WEIGHT</h5>

                    </td>

                    <td style="width: 20%;">

                        {{ number_format($totalCW,2) }}

                    </td>

                    <td style="width: 30%;">

                        <h5>CBM</h5>

                    </td>

                    <td style="width: 20%;">

                        {{ $totalCBM }}

                    </td>

                </tr>

                <tr>

                    <td style="width: 30%;">

                        <h5>CARGO VALUE</h5>

                    </td>

                    <td style="width: 20%;">

                        {{ number_format($totalCargoValue,2) }} USD

                    </td>

                    <td style="width: 30%;">


                    </td>

                    <td style="width: 20%;">


                    </td>

                </tr>

                </tbody>

            </table>


        </p>
        </td>

    </tr>

    </tbody>

</table>

<p style="page-break-after: always;"></p>


<table style="width: 100%; border-collapse: collapse; zoom: 90%">

    <tbody>

    <tr>

        <td colspan="2">

            <table style="width: 100%; border: 1px solid #DDDDDD; padding: 5px">

                <tbody>

                <tr>

                    <td colspan="2" style="text-align: left; vertical-align: top">

                        <h4 style="color: #FF0000">PACKING LIST</h4>

                    </td>

                </tr>

                <tr>

                    <td>

                        <strong>MANIFEST NUMBER</strong>

                    </td>

                    <td style="color: #FF0000">

                        <strong>{{ $manifest->manifest_code }}</strong>

                    </td>

                    <td style="text-align: right; color: #FF0000">

                        @if($revised)

                            <h2>REVISED {{ $revised }}</h2>

                        @endif

                    </td>

                </tr>

                <tr>

                </tr>

                <tr>

                    <td style="background: white">

                        <strong>VESSEL NAME</strong>

                    </td>

                    <td style="background: white">

                        {{ \App\Helpers\Helper::getVesselName($manifest->vessel_id, true) ?? '-' }}

                    </td>

                    <td style="text-align: right" rowspan="3">

                        <img src="data:image/png;base64,{{ \Milon\Barcode\Facades\DNS2DFacade::getBarcodePNG(route('stock.showAllStock',$stock->id), 'QRCODE')}}"

                             alt="image" style="height: 140px;"/><br><br>

                        <strong>{{ $manifest->manifest_code }}</strong>

                    </td>

                </tr>

                <tr>

                    <td style="background: white">

                        <strong>MODE</strong>

                    </td>

                    <td style="background: white">

                        {{ implode(', ', $manifest->mode_of_arrival) }}

                    </td>

                </tr>

                <tr>

                    <td style="vertical-align: top; background: white">

                        <strong>CONSIGNEE DETAILS</strong>

                    </td>

                    <td style="background: white">

                        {{ \App\Helpers\Helper::getVesselName($manifest->vessel_id, true) ?? '-' }}<br>

                        C/O {{ $manifest->consignee_details->name }}<br>


                        {!! $manifest->consignee_address ?? $manifest->consignee_details->address !!}<br>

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

                        <h4>PACKING LIST:</h4>

                    </td>

                </tr>

                </tbody>

            </table>

            <table style="width: 100%; border-collapse: collapse;">

                <thead style="display: table-header-group">

                <tr style="background-color: #002a7a; color: #ffffff; border: 1px solid #002a7a; font-size: 12px; white-space: nowrap">

                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">Vessel</th>

                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">Stock No.</th>

                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">Wh position</th>

                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">SUPPLIER</th>

                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">P/O NO. </th>

                    <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">PCS

                        / <small style="text-align: right; font-size: 10px">WEIGHT (KGS)</small>

                    </th>

                    {{-- <th style="text-align: left;text-transform: uppercase;border: 1px solid #fff; border-bottom: none; border-top: none; border-left: none; padding: 10px 10px">WEIGHT (KGS) </th>--}}

                    <th style="text-align: left;text-transform: uppercase;padding: 10px 10px">Packing Type</th>

                </tr>

                </thead>

                <tbody style="display: table-row-group;">

                @php($sl = 1)

                @php($manifestPCs=1)

                @forelse($sDs as $sD)

                    @for($i = 0; $i < $sD->pieces; $i++)

                            <?php

                            $manifestStock = \App\Models\StockEntry::whereId($sD->stock_entry_id)->first();
                            $manifest_vessel_po = $manifestStock->vessel_po_no;
                            $manifest_vessel_po_split = [];
                            $manifest_res_str = array_chunk(explode(",",$manifest_vessel_po),2);
                            foreach( $manifest_res_str as $vals){
                                $manifest_vessel_po_split[]  = implode(",",$vals);
                            }
                            $manifest_output = implode(",<br>",$manifest_vessel_po_split);

                            ?>

                        <tr style="border: 1px solid #DDDDDD; border-collapse: collapse; font-size: 12px;page-break-inside: avoid">

                            <td style="border: 1px solid #DDDDDD;" >{{ $manifestStock->vesselName->vessel_type == 2 ? 'M/T' : 'M/V' }} {{ $manifestStock->vesselName->vessel_name ?? '-' }}</td>

                            <td style="border: 1px solid #DDDDDD;" >{{ $manifestStock->stock_entry_no }}

                                @if($manifestStock->transit_no and $manifestStock->transit_no != 'NA')

                                    <br>

                                    <span style="color:#FF0000;font-weight:700;white-space: nowrap"> <span style="text-transform: uppercase">{{ $manifestStock->transit_no }}</span> </span>

                                @endif

                            </td>

                            <td style="border: 1px solid #DDDDDD;" >{{ $sD->warehouse_location }}<br>

                            </td>

                            <td style="border: 1px solid #DDDDDD;" >{{ $manifestStock->supplierName->name ?? "-"}}</td>

                            <td style="border: 1px solid #DDDDDD; white-space: nowrap" >{!! $manifest_output !!}</td>

                            <td style="border: 1px solid #DDDDDD; white-space: nowrap">

                                <b>{{ $manifestPCs }} of {{ $manifestStock->no_of_pieces }}</b>

                                <b style="float: right">{{ number_format($sD->weight,1) }} </b><br>

                                <b>Dims :</b> {{ $sD->length }} / {{ $sD->width }} / {{ $sD->height }}

                            </td>

                            {{-- <td style="border: 1px solid #DDDDDD; text-align: right">--}}

                            {{-- <b>{{ number_format($sD->weight,1) }} </b>--}}

                            {{-- </td>--}}

                            <td style="border: 1px solid #DDDDDD;">

                                {{ $sD->package_type }}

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

                        <h5>TOTAL NO OF PACKAGES</h5>

                    </td>

                    <td style="width: 20%;">

                        {{ $totalPcs }} pcs

                    </td>

                    <td style="width: 30%;">

                        <h5>TOTAL WEIGHT</h5>

                    </td>

                    <td style="width: 20%;">

                        {{ $totalWeight }} kgs

                    </td>

                </tr>

                <tr>

                    <td style="width: 30%;">

                        <h5>TOTAL CHARGABLE WEIGHT</h5>

                    </td>

                    <td style="width: 20%;">

                        {{ number_format($totalCW,2) }}

                    </td>

                    <td style="width: 30%;">

                        <h5>CBM</h5>

                    </td>

                    <td style="width: 20%;">

                        {{ $totalCBM }}

                    </td>

                </tr>

                <tr>

                    <td style="width: 30%;">

                        <h5>CARGO VALUE</h5>

                    </td>

                    <td style="width: 20%;">

                        {{ number_format($totalCargoValue,2) }} USD

                    </td>

                    <td style="width: 30%;">


                    </td>

                    <td style="width: 20%;">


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
