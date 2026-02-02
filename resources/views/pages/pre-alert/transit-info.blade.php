<!DOCTYPE html>
<html lang="en">
<head>
    <title>{{ $page_title }}</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            padding: 0;
            margin: 2rem;
            font-family: sans-serif;
            letter-spacing: 1px;
        }

        table td {
            font-family: sans-serif;
            letter-spacing: 1px;
            font-size: 14px;
            padding: 10px;
        }

        p {
            font-weight: 500;
            letter-spacing: 0.2;
            padding: 0;
            margin: 5px;
            font-size: 14px;
        }

        h1, h2, h3, h4, h5, h6 {
            padding: 0;
            margin: 5px;
        }

        .no-break {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>
<div style="width: 1000px;padding: 15px;border: 1px solid #e7e7e7;margin: 0 auto;background:#fff;height:1320px">
    <div style="float: left;width: 100%; background: #002a7a;">
        <table width="60%" style="float:left;">
            <tbody>
            <tr align="left">
                <th style="width:210px;">
                    <h4 style="color: #fff;font-size: 14px;font-weight: 700;">FLIQ MARINE PTE LTD</h4>
                </th>
                <th>
                    <p style="color: #fff"></p>
                </th>
            </tr>
            </tbody>
        </table>
        <table width="40%" style="float:left;">
            <tbody>
            <tr align="left">
                <th style="width:300px;">
                    <h4 style="color: #fff;font-size: 14px;font-weight: 500;text-align: right;"> DATE ISSUED : {{ \Carbon\Carbon::parse($prealert->created_at)->format('d.m.Y H:i') }}  </h4>
                </th>
            </tr>
            </tbody>
        </table>
    </div>
    <div style=" float: left;width: 99.8%;background: #fbfbfb;margin-top: 20px;border: 1px solid #DDDDDD;border-bottom: none;box-shadow: 1px 2px 2px 0px #efeded;">
        <table width="58%" style="float:left;">
            <tbody>
            <tr align="left">
                <th style="width:210px;padding: 8px 0px 0px 0px;">
                    <h4 style="color: #FF0000;font-size: 16px;font-weight: 700;">PRE-ADVISE DOCUMENTS</h4>
                </th>
            </tr>
            </tbody>
        </table>
        <table width="58%" style="float:left;">
            <tbody>
            <tr align="left">
                <th style="width:210px;">
                    <h4 style="color: #000;font-size: 14px;font-weight: 700;">MANIFEST NUMBER </h4>
                </th>
                <th>
                    <p style="    color: #FF0000;font-weight: 700;font-size: 18px;">{{ $prealert->manifest->manifest_code }}</p>
                </th>
            </tr>
            </tbody>
        </table>

    </div>

    <div style="float: left;width: 100%;background: #FBFBFB;border: 1px solid #DDDDDD; box-sizing: border-box;    border-top: none;">
        <div style="float: left;width: 100%;background: #FBFBFB;box-sizing: border-box;margin-top: 15px;box-shadow: 1px 2px 2px 1px #efeded;">

            <table width="20%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;"><B>MODE</B></h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="30%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="border-left: 1px solid #D9D8D8;color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;    position: relative;left: -18px;">{{ ucfirst($prealert->manifest->mode_of_arrival) }}</h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="20%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;"><b>TRACKING NUMBER</b></h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="30%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="border-left: 1px solid #D9D8D8;color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;    position: relative;left: -18px;">NA</h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="20%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;"><b>ORIGIN</b></h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="30%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="border-left: 1px solid #D9D8D8;color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;    position: relative;left: -18px;">{{ $stock->country }}</h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="20%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;"><b>DESTINATION</b></h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="30%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="border-left: 1px solid #D9D8D8;color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;    position: relative;left: -18px;">{{ $manifest->consignee_details->country }} ( {{ $manifest->consignee_details->airport_code }} )</h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="20%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;"><b>ETD</b></h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="30%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="border-left: 1px solid #D9D8D8;color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;    position: relative;left: -18px;">{{ \Carbon\Carbon::parse($prealert->pre_alert_etd)->format('d.m.Y') }}</h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="20%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;"><b>ETA</b></h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="30%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="border-left: 1px solid #D9D8D8;color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;    position: relative;left: -18px;">{{ \Carbon\Carbon::parse($prealert->pre_alert_eta)->format('d.m.Y') }}</h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="30%" style="float:left;clear:both;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;"><b>CONSIGNEE DETAILS</b><br><br><br><br>
                        </h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="70%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                            <h4 style="border-left: 1px solid #D9D8D8;color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;    position: relative;left: -18px;">{{ $stock->vesselName->vessel_name ?? '-' }}
                                <br> C/O {{ $manifest->consignee_details->name }}
                                <br>{{ $manifest->consignee_details->country }} {{ $manifest->consignee_details->airport_code }}
                                <br>
                                {!! $manifest->consignee_details->address  !!}
                            </h4>
                    </th>
                </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div style=" float: left;width: 100%;background: #fff;margin-top: 20px;">
        <table width="100%" style="float:left;">
            <tbody>
            <tr align="left">
                <th style="width:210px;">
                    <h4 style="color: #000;font-size: 14px;font-weight: 700;">TRANSIT DETAILS</h4>
                </th>
            </tr>
            </tbody>
        </table>
    </div>
    <div style="float: left;width: 100%;background: #FBFBFB;border: 1px solid #DDDDDD; box-sizing: border-box;    border-top: none;    padding: 10px;">
        <div style="float: left;width: 100%;background: #FBFBFB;box-sizing: border-box;box-shadow: 1px 2px 2px 1px #efeded;">
            <table width="100%" border="1" style="padding: 10px; border: 1px solid black;
                  border-collapse: collapse;    text-align: left;" align="left">
                <tbody>

                <tr style="border: 1px solid #002a7a; border-collapse: collapse;font-weight: 500; text-align: center;color: #fff">
                    <th style="text-transform: uppercase;font-size: 13px;padding: 8px;color: black;border-left: none;border-right: none;text-align: center" colspan="8">CMR No: {{ $prealert->pre_alert_number }}</th>
                </tr>
                <tr style="border: 1px solid #002a7a; border-collapse: collapse;font-weight: 500; text-align: center;color: #fff;text-align: center;">
                    <th style="background: #002a7a;text-align: left;text-transform: uppercase;font-size: 13px;padding: 8px;border-right: 1px solid #B8B8B8;">Departure</th>
                    <th style="text-align: left;text-transform: uppercase;font-size: 13px;background: #002a7a;padding: 8px;border-right: 1px solid #B8B8B8;">Destination</th>
                    <th style="text-align: left;text-transform: uppercase;font-size: 13px;background: #002a7a;padding: 8px;border-right: 1px solid #B8B8B8;">Reference No</th>
                    <th style="text-align: left;text-transform: uppercase;font-size: 13px;background: #002a7a;padding: 8px;border-right: 1px solid #B8B8B8;">Departure Date</th>
                    <th style="text-align: left;text-transform: uppercase;font-size: 13px;background: #002a7a;padding: 8px;border-right: 1px solid #B8B8B8;width: 11%;">ETA</th>
                    <th style="text-align: left;text-transform: uppercase;font-size: 13px;background: #002a7a;padding: 8px;border-right: 1px solid #B8B8B8;width: 11%;">ATA</th>
                    <th style="text-align: left;text-transform: uppercase;font-size: 13px;background: #002a7a;padding: 8px;border-right: 1px solid #B8B8B8;">Revised Schedule</th>
                    <th style="text-align: left;text-transform: uppercase;font-size: 13px;background: #002a7a;padding: 8px;border-right: 1px solid #B8B8B8;">Shipment Remarks</th>
                </tr>
                @forelse($preAlertDetails as $preAlertDetail)
                    <tr style="border: 1px solid #B8B8B8;border-collapse: collapse;font-weight: 500;background: #F1F5FC;text-align: center">
                        <td >{{ $preAlertDetail->departure }}</td>
                        <td >{{ $preAlertDetail->destination }}</td>
                        <td >{{ $preAlertDetail->reference_no }}</td>
                        <td >{{ \Carbon\Carbon::parse($preAlertDetail->departure_date)->format('d-m-Y').' '. optional($preAlertDetail)->etd_time }}</td>
                        <td >{{ \Carbon\Carbon::parse($preAlertDetail->transit_eta)->format('d-m-Y').' '. optional($preAlertDetail)->eta_time }}</td>
                        <td >{{ \Carbon\Carbon::parse($preAlertDetail->transit_ata)->format('d-m-Y') }}</td>
                        <td >{{ \Carbon\Carbon::parse($preAlertDetail->revised_schedule)->format('d-m-Y') }}</td>
                        <td >{{ $preAlertDetail->shipment_delay_remark }}</td>
                    </tr>
                @empty
                @endforelse


                </tbody>
            </table>

        </div>
    </div>
    <div style="float: left;width: 100%;background: #FBFBFB;border: 1px solid #DDDDDD; box-sizing: border-box;    border-top: none;    padding: 10px;">
        <div style="float: left;width: 100%;background: #FBFBFB;box-sizing: border-box;box-shadow: 1px 2px 2px 1px #efeded;">
            <table width="100%" border="1" style="padding: 10px; border: 1px solid black;
                  border-collapse: collapse;    text-align: left;" align="left">
                <tbody>

                <tr style="border: 1px solid #002a7a; border-collapse: collapse;font-weight: 500; text-align: center;color: #fff">
                    <th style="text-transform: uppercase;font-size: 13px;padding: 8px;color: black;border-left: none;border-right: none;text-align: center" colspan="7">Cargo Specification</th>
                </tr>
                <tr style="border: 1px solid #002a7a; border-collapse: collapse;font-weight: 500; text-align: center;color: #fff">
                    <th style="background: #002a7a;text-align: left;font-size: 13px;padding: 8px;border-right: 1px solid #B8B8B8;text-transform: uppercase">Ttl Colli
                        <br> <i>(pieces)</i></th>
                    <th style="text-align: left;font-size: 13px;background: #002a7a;padding: 8px;border-right: 1px solid #B8B8B8;text-transform: uppercase">Ttl Weight
                        <br> <i>(kgs)</i></th>
                    <th style="text-align: left;font-size: 13px;background: #002a7a;padding: 8px;border-right: 1px solid #B8B8B8;text-transform: uppercase">Packed as  <br> <i>(pieces)</i></th>
                    <th style="text-align: left;text-transform: uppercase;font-size: 13px;background: #002a7a;padding: 8px;border-right: 1px solid #B8B8B8;">Packed as  <br> <i>(kgs)</i></th>
                    <th style="text-align: left;text-transform: uppercase;font-size: 13px;background: #002a7a;padding: 8px;border-right: 1px solid #B8B8B8;">Chargeable Weight<br> <i>(kgs)</i></th>
                    <th style="text-align: left;text-transform: uppercase;font-size: 13px;background: #002a7a;padding: 8px;border-right: 1px solid #B8B8B8;">Description of the Goods</th>
                </tr>

                    <tr style="border: 1px solid #B8B8B8;border-collapse: collapse;font-weight: 500;background: #F1F5FC;text-align: center;
                   ">
                        <td >{{ $totalCargoPcs }}</td>
                        <td >{{ number_format($totalCargoCW,2) }}</td>
                        <td >{{ $totalCargoPcs }}</td>
                        <td >-</td>
                        <td >{{ $totalCargoCW }}</td>
                        <td >In Transit</td>
                    </tr>
                </tbody>
            </table>

        </div>
    </div>

    <div style=" float: left;width: 100%;background: #fff;margin-top: 20px;">
        <table width="100%" style="float:left;">
            <tbody>
            <tr align="left">
                <th style="width:210px;">
                    <h4 style="color: #000;font-size: 14px;font-weight: 700;">LIST OF ORDERS</h4>
                </th>
            </tr>
            </tbody>
        </table>
    </div>
    <div style="float: left;width: 100%;background: #FBFBFB;border: 1px solid #DDDDDD; box-sizing: border-box;    border-top: none;    padding: 10px;">
        <div style="float: left;width: 100%;background: #FBFBFB;box-sizing: border-box;box-shadow: 1px 2px 2px 1px #efeded;">
            <table width="100%" border="1" style="padding: 10px; border: 1px solid black;
                  border-collapse: collapse;    text-align: left;" align="left">
                <tbody>
                <tr style="border: 1px solid #002a7a; border-collapse: collapse;font-weight: 500; text-align: center;color: #fff">
                    <th style="background: #002a7a;text-align: left;text-transform: uppercase;font-size: 13px;padding: 8px;border-right: 1px solid #B8B8B8;">SUPPLIER</th>
                    <th style="text-align: left;text-transform: uppercase;font-size: 13px;background: #002a7a;padding: 8px;border-right: 1px solid #B8B8B8;">PO REF NO.</th>
                    <th style="text-align: left;text-transform: uppercase;font-size: 13px;background: #002a7a;padding: 8px;border-right: 1px solid #B8B8B8;width: 15%">NO. OF PKGS</th>
                    <th style="text-align: left;text-transform: uppercase;font-size: 13px;background: #002a7a;padding: 8px;border-right: 1px solid #B8B8B8;width: 20%">WEIGHT(KGS)</th>
                </tr>
                @php($totalCW = 0)
                @php($totalPCs = 0)
                @forelse($manifest_details as $manifest_detail)
                    <?php
                    $stockDetail = \App\Models\StockEntry::whereId($manifest_detail->stock_entry_id)->first();
                    $getTotalCW = \App\Models\StockEntryDetail::whereStockEntryId($manifest_detail->stock_entry_id)->sum('cw_courier');
                    $totalPCs += $stockDetail->no_of_pieces;
                    $totalCW += $getTotalCW;
                    ?>
                <tr style="border: 1px solid #B8B8B8;border-collapse: collapse;font-weight: 500;background: #F1F5FC; ">
                    <td >{{ $stockDetail->supplierName->name ?? "-"}}</td>
                    <td >{{ $stockDetail->vessel_po_no }}</td>
                    <td >{{ $stockDetail->no_of_pieces }}</td>
                    <td >{{ $stockDetail->total_weight }}</td>
                </tr>
                @empty
                @endforelse

                </tbody>
            </table>

        </div>
    </div>

    <div style="float: left;width: 100%;background: #FBFBFB;border: 1px solid #DDDDDD; box-sizing: border-box;    border-top: none;">
        <div style="float: left;width: 100%;background: #FBFBFB;box-sizing: border-box;margin-top: 15px;box-shadow: 1px 2px 2px 1px #efeded;">

            <table width="30%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;"><b>TOTAl NO. OF

                            PACKAGES
                            </b></h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="20%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="border-left: 1px solid #D9D8D8;color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;    position: relative;left: -18px;">{{ $totalPCs }}
                            </h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="20%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;"><b>TOTAL WEIGHT</b></h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="30%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="border-left: 1px solid #D9D8D8;color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;    position: relative;left: -18px;">{{ number_format($totalWeight,2) }} Kgs</h4>
                    </th>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div style="float: left;width: 100%;background: #FBFBFB;border: 1px solid #DDDDDD; box-sizing: border-box;border-top: none;margin-top:15px;">
        <div style="float: left;width: 100%;background: #FBFBFB;box-sizing: border-box;box-shadow: 1px 2px 2px 1px #efeded;height: 135px;">
            <hr style="background-color: #ddd;margin: 0 auto;width: 96%;margin-bottom: 15px;">

            <table width="50%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="color: #000;font-size: 14px;font-weight: 500;padding: 10px;margin-top: 25px;">
                            <b>.......................................................</b><br>
                            <b style="text-transform: uppercase">Date / Vessel stamp ({{ $stock->vesselName->vessel_name ?? '-' }})</b>
                            <br>
                        </h4>
                    </th>
                </tr>
                </tbody>
            </table>

            <table width="100%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="color: #000;font-size: 14px;font-weight: 500;text-align: center">
                            <span style="position: relative;top: -15px;color: #868686;text-transform: uppercase">ISSUED BY Admin, <a href="mailto:position@fliqmarine.com">position@fliqmarine.com</a></span>
                        </h4>
                    </th>
                </tr>
                </tbody>
            </table>


        </div>
    </div>
</div>
</body>
</html>
