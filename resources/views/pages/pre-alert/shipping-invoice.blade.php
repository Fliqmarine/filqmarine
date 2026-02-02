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
                    <h4 style="color: #fff;font-size: 14px;font-weight: 500;text-align: right;text-transform: uppercase"> CLIENT : {{ $stock->clientName->name ?? '-' }}  </h4>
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
                    <h4 style="color: #FF0000;font-size: 16px;font-weight: 700;">SHIPPING INVOICE</h4>
                </th>
            </tr>
            </tbody>
        </table>
    </div>
    <div style="float: left;width: 100%;background: #FBFBFB;border: 1px solid #DDDDDD; box-sizing: border-box;    border-top: none;">
        <div style="float: left;width: 100%;background: #FBFBFB;box-sizing: border-box;margin-top: 15px;box-shadow: 1px 2px 2px 1px #efeded;">
            <table width="30%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;">MODE</h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="50%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="border-left: 1px solid #D9D8D8;color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;    position: relative;left: -18px;"> {{ ucfirst($prealert->manifest->mode_of_arrival) }}</h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="20%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">

                    </th>
                </tr>
                </tbody>
            </table>
            <table width="30%" style="float:left;clear:both;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;">Vessel Name </h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="50%" style="float:left;">

                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="border-left: 1px solid #D9D8D8;color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;    position: relative;left: -18px;">{{ $stock->vesselName->vessel_name ?? '-' }}</h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="20%" style="float:left;margin-top: -20px;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <img src="data:image/png;base64,{{ \Milon\Barcode\Facades\DNS2DFacade::getBarcodePNG(route('stock.showAllStock',$stock->id), 'QRCODE')}}"
                             alt="image" style="height: 140px;position: absolute;"/>
                    </th>
                </tr>
                </tbody>
            </table>

            <table width="30%" style="float:left;clear:both;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;">Manifest Number </h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="50%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="border-left: 1px solid #D9D8D8;color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;    position: relative;left: -18px;">{{ $manifest->manifest_code }}</h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="20%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">

                    </th>
                </tr>
                </tbody>
            </table>
            <table width="30%" style="float:left;clear:both;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;">CONSIGNEE DETAILS
                            <br><br><br><br>
                        </h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="50%" style="float:left;">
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
                    <h4 style="color: #000;font-size: 14px;font-weight: 700;">SHIPPING DETAILS</h4>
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
                    <th style="background: #002a7a;text-align: left;text-transform: uppercase;font-size: 13px;padding: 8px;border-right: 1px solid #B8B8B8;">COO</th>
                    <th style="text-align: left;text-transform: uppercase;font-size: 13px;background: #002a7a;padding: 8px;border-right: 1px solid #B8B8B8;">PO NO.</th>
                    <th style="text-align: left;text-transform: uppercase;font-size: 13px;background: #002a7a;padding: 8px;border-right: 1px solid #B8B8B8;">HS CODE</th>
                    <th style="text-align: left;text-transform: uppercase;font-size: 13px;background: #002a7a;padding: 8px;border-right: 1px solid #B8B8B8;width: 15%">NO. OF PKGS</th>
                    <th style="text-align: left;text-transform: uppercase;font-size: 13px;background: #002a7a;padding: 8px;border-right: 1px solid #B8B8B8;width: 20%">WEIGHT(KGS)</th>
                    <th style="text-align: left;text-transform: uppercase;font-size: 13px;background: #002a7a;padding: 8px;border-right: 1px solid #B8B8B8;width: 20%">Value</th>
                </tr>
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
                    <tr style="border: 1px solid #B8B8B8;border-collapse: collapse;font-weight: 500;background: #F1F5FC; ">
                        <td>{{ $stockDetail->supplierName->name ?? "-"}}</td>
                        <td>{{ $stocks->country }}</td>
                        <td>{{ $stockDetail->vessel_po_no }}</td>
                        <td>{{ $hs_code->hsn_code ?? '-' }}</td>
                        <td>{{ $stockDetail->no_of_pieces }}</td>
                        <td>{{ $stockDetail->total_weight }}</td>
                        <td>USD {{ $stocks->cargo_value ? number_format($stocks->cargo_value,2) : '0.00' }}</td>
                    </tr>
                @empty
                @endforelse

                </tbody>
            </table>

        </div>
    </div>

    <div style=" float: left;width: 100%;background: #fff;margin-top: 20px;">
        <table width="100%" style="float:left;">
            <tbody>
            <tr align="left">
                <th style="width:210px;">
                    <h4 style="color: #000;font-size: 14px;font-weight: 700;">PACKING LIST</h4>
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
                <tr style="border: 1px solid #002a7a; border-collapse: collapse;    font-weight: 500; text-align: center;">
                    <th style="background: #002a7a;color: #fff;text-align: left;padding: 8px;text-transform: uppercase;font-size: 13px;">Stock No.</th>
{{--                    <th style="background: #002a7a;color: #fff;text-align: left;padding: 8px;text-transform: uppercase;font-size: 13px;">WH Position</th>--}}
                    <th style="background: #002a7a;color: #fff;text-align: left;padding: 8px;text-transform: uppercase;font-size: 13px;">Supplier</th>
                    <th style="background: #002a7a;color: #fff;text-align: left;padding: 8px;text-transform: uppercase;font-size: 13px;">P/o No.</th>
                    <th style="background: #002a7a;color: #fff;text-align: left;padding: 8px;text-transform: uppercase;font-size: 13px;">Vessel</th>
                    <th style="background: #002a7a;color: #fff;text-align: left;padding: 8px;text-transform: uppercase;font-size: 13px;">PCS
                        <span style="position: relative;left: 50px;">WEIGHT (KGS)</span></th>
                </tr>
                @php($sl = 1)
                {{--            @for($i = 1; $i <= $totalPcs ;$i++ )--}}
                @php($manifestPCs=0)
                @forelse($stock_packing_lists as $stock_packing_list)
                    <?php
                    $manifestStock = \App\Models\StockEntry::whereId($stock_packing_list->stock_entry_id)->first();
                    $manifestPCs += $stock_packing_list->pieces;
                    ?>
                    <tr style="border: 1px solid #B8B8B8;border-collapse: collapse;font-weight: 500;background: #F1F5FC;
                        ">
                        <td>{{ $manifestStock->stock_entry_no }}
                            <br>
                            <span style="color:#FF0000;font-weight:700;">Transit id  <span style="text-transform: uppercase">{{ $manifestStock->transit_no }}</span> </span>
                        </td>
{{--                        <td>{{ $stock_packing_list->warehouse_location }}<br></td>--}}
                        <td>{{ $manifestStock->supplierName->name ?? "-"}}</td>
                        <td>{{ $manifestStock->vessel_po_no }}<br></td>

                        <td>{{ $manifestStock->vesselName->vessel_name ?? '-'  }}</td>
                        {{--                           <br>--}}

                        <td>
                            <div style="width: 120px;float: left;">
                                <b>{{ $manifestPCs }} of {{ $manifestStock->no_of_pieces }}</b></div>
                            <div><b>{{ $stock_packing_list->weight }} </b></div>
                            <div style="margin-top:10px;">
                                <b>Dims :</b> {{ $stock_packing_list->length }} / {{ $stock_packing_list->width }} / {{ $stock_packing_list->height }}
                            </div>
                        </td>
                    </tr>

                    @php($sl++)
                    <?php
                    if ($manifestStock->no_of_pieces == $manifestPCs) {
                        $manifestPCs = 0;
                    }
                    ?>

                @empty
                @endforelse

                <tr style="border: 1px solid #002a7a; border-collapse: collapse;    font-weight: 500; text-align: center;">
                    <th colspan="3" style="background: #002a7a;color: #fff;text-align: left;padding: 8px;text-transform: uppercase;font-size: 13px;">PACKED AS : PCS / {{ $totalWeight }} KGS</th>
                    <th colspan="3" style="background: #002a7a;color: #fff;text-align: right;padding: 8px;text-transform: uppercase;font-size: 13px;"> TOTAL PCS {{ $totalPCs }} </th>
                </tr>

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
                        <h4 style="color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;">
                            <B>TOTAL NO. OF ORDERS
                            </B></h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="20%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="border-left: 1px solid #D9D8D8;color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;    position: relative;left: -18px;">{{ $manifest_details->count() }}
                            &nbsp;</h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="30%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;">
                            <b>TOTAl NO. OF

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
                            &nbsp;</h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="30%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;">
                            <b>TOTAL WEIGHT</b></h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="20%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="border-left: 1px solid #D9D8D8;color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;    position: relative;left: -18px;">{{ number_format($totalWeight,2) }}</h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="30%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;">
                            <b>TOTAL VOLUME WEIGHT</b></h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="20%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="border-left: 1px solid #D9D8D8;color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;    position: relative;left: -18px;">{{ number_format($totalCW,2) }}</h4>
                    </th>
                </tr>
                </tbody>
            </table>

            <table width="30%" style="float:left;clear:both;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">

                        <h4 style="color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;">
                            <b>TOTAL CARGO VALUE</b></h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="20%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="border-left: 1px solid #D9D8D8;color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;    position: relative;left: -18px;">USD {{ number_format($totalCargoValue,2) }}</h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="30%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;">
                            <b>RE PACKED AS</b></h4>
                    </th>
                </tr>
                </tbody>
            </table>
            <table width="20%" style="float:left;">
                <tbody>
                <tr align="left">
                    <th style="width:210px;">
                        <h4 style="border-left: 1px solid #D9D8D8;color: #000;font-size: 14px;font-weight: 500;background: #F2F2F2;padding: 10px;    position: relative;left: -18px;">NA</h4>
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
