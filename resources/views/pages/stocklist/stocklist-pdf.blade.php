<html>
<head>
    <style>
        thead {
            display: table-header-group; /* Ensures header repeats on new pages */
        }
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
        }

        th {
            /*background: #2d4e89;*/
            color: white;
            font-weight: bold;
            font-size: 18px;
            border-collapse: collapse;
            border: 1px solid black;
        }

        td, th {
            padding: 10px;
            border-bottom: 1px solid #100f0f;
            text-align: center;
            border-collapse: collapse;
            font-family: "Century Schoolbook";
            font-size: 0.7rem;
            /*border-bottom: #ffffff;*/
        }

         .address {
              text-align: left;
              font-family: "Century Schoolbook";
              font-size: larger;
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



        div.b {
            text-align: left;
        }

        div.c {
            text-align: right;
        }
        .page-break {
            page-break-before: always;
        }

        .table-row {
            page-break-inside: avoid;
        }

        tr {
            page-break-inside: avoid; /* Prevent rows from breaking across pages */
        }

        /*.tbl-accordion-body tr:last-child {*/
        /*    border-bottom: 1px solid #ccc;*/
        /*}*/




    </style>
</head>
<body>

<div class="c">
    <p style="font-family: sans-serif">
        <b>STOCK REPORTS</b>
        <br><br>Generated on {{ \Carbon\Carbon::now()->format('d-m-Y H:i') }}</p>
</div>

<div class="b">
    <p style="font-family: sans-serif">
        <b>CLIENT NAME : </b> {{ $client?->name }}
    </p>
</div>

<div class="b">
    <p style="font-family: sans-serif">
        <b>ADDRESS : </b> {!! optional($client)->address !!}
    </p>
</div>

<table style="width: 100%; border-collapse: collapse;">
    <thead style="white-space: nowrap;background-color: #c8dd5e;">
        <tr>
            <th style="text-align: left;font-size: 0.8rem;font-family: 'Helvetica', sans-serif;color: #000;border-bottom: #ffffff;">
                ENTRY DATE
            </th>
            <th style="text-align: left;font-size: 0.8rem;font-family: 'Helvetica', sans-serif;color: #000;border-bottom: #ffffff;">
                PO #
            </th>
            <th style="text-align: left;font-size: 0.8rem;font-family: 'Helvetica', sans-serif;color: #000;border-bottom: #ffffff;">
                SUPPLIER
            </th>
            <th style="text-align: left;font-size: 0.8rem;font-family: 'Helvetica', sans-serif;color: #000;border-bottom: #ffffff;">
                TRANSIT NO
            </th>
            <th style="text-align: left;font-size: 0.8rem;font-family: 'Helvetica', sans-serif;color: #000;border-bottom: #ffffff;">
                TOTAL PKGS
            </th>
            <th style="text-align: left;font-size: 0.8rem;font-family: 'Helvetica', sans-serif;color: #000;border-bottom: #ffffff;">
                WEIGHT<br>(KGS)
            </th>
            <th style="text-align: left;font-size: 0.8rem;font-family: 'Helvetica', sans-serif;color: #000;border-bottom: #ffffff;">
                DIMENSIONS<br>(L X W X H)
            </th>
            <th style="text-align: left;font-size: 0.8rem;font-family: 'Helvetica', sans-serif;color: #000;border-bottom: #ffffff;">
                DG
            </th>
            <th style="text-align: left;font-size: 0.8rem;font-family: 'Helvetica', sans-serif;color: #000;border-bottom: #ffffff;">
                CUST. REF
            </th>
            <th style="text-align: left;font-size: 0.8rem;font-family: 'Helvetica', sans-serif;color: #000;border-bottom: #ffffff;">
                STOCK ID
            </th>
        </tr>
    </thead>
    <tbody>
    @if(count($stocks) > 0)
            <?php
            $vessel_ids = array_unique(collect($stocks)->pluck('vessel_id')->toArray());
            ?>
            @foreach($vessel_ids as $vessel_id)
            <?php
                    $vesselStocks = collect($stocks)->where('vessel_id',$vessel_id);
                    $stock_suppliers = collect($vesselStocks)->groupBy('supplier_id')->count();
                    $getStock_ids = collect($vesselStocks)->pluck('stock_id')->toArray();
                    $stock_weight = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_ids)->sum('weight');
                    $stock_pkg = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_ids)->sum('pieces');
                    $stock_cbm = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_ids)->sum('cbm');
                    $vessel = \App\Models\ContactVessel::find($vessel_id);
                ?>
            <tr class="table-row page-break">
                <td colspan="10" style="background-color: #f4db60">
                    {{ $vessel?->vessel_name }} :  PKGS: {{ $stock_pkg }} WEIGHT: {{ $stock_weight }} KGS CBM: {{ $stock_cbm }} SUPPLIERS: {{ $stock_suppliers }} STOCKS: {{ $vesselStocks->count() }}
                </td>
            </tr>
            <tr  class="table-row page-break">
                <td colspan="10" style="text-align:left"><span style="background-color:limegreen;color: white;padding: 4px 8px;text-align: center;border-radius: 5px;">In Stock</span></td>
            </tr>
                <?php
                    $originStocks = array_unique(collect($vesselStocks)->pluck('origin_station_id')->toArray());
                    ?>
                @if(count($originStocks) > 0)

                    @foreach($originStocks as $originStock)
                            <?php
                            $origin_stocks = collect($vesselStocks)->where('origin_station_id',$originStock);
                            $stock_suppliers = collect($origin_stocks)->groupBy('supplier_id')->count();
                            $getStock_ids = collect($origin_stocks)->pluck('stock_id')->toArray();
                            $stock_weight_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_ids)->sum('weight');
                            $stock_pkg_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_ids)->sum('pieces');
                            $stock_cbm_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_ids)->sum('cbm');
                            $originStation = \App\Models\ContactList::find($originStock);
                            ?>
                            <tr class="table-row page-break">
                                <td colspan="10" style="background-color: #939291">
                                    {{ $originStation?->station_code }} :  PKGS: {{ $stock_pkg_origin }} WEIGHT: {{ $stock_weight_origin }} KGS CBM: {{ $stock_cbm_origin }} SUPPLIERS: {{ $stock_suppliers }} STOCKS: {{ $origin_stocks->count() }}
                                </td>
                            </tr>
                            @if(count($origin_stocks) > 0)
                                @foreach($origin_stocks as $origin_stock)
                                    <?php
                                        $stockEntry = \App\Models\StockEntry::find($origin_stock->stock_id);
                                        $dimensions = [];
                                        $dg = 0;
                                        $stockEntryDetails =  \App\Models\StockEntryDetail::whereStockEntryId($origin_stock->stock_id)->get();
                                        foreach($stockEntryDetails as $stockEntryDetail){
                                            $dimensions[] = $stockEntryDetail->length.' X '.$stockEntryDetail->width.' X '.$stockEntryDetail->height;
                                                $dg+= $stockEntryDetail->dg;
                                        }
                                        ?>
                                <tr style="@if($dg > 0) background-color:lightcoral @endif">
                                    <td style="white-space: nowrap;">{{ \Carbon\Carbon::parse($stockEntry->entry_date)->format('d-m-Y') }}</td>
                                    <td>{!! str_replace(',','<br>',$stockEntry->vessel_po_no) !!}</td>
                                    <td>{{ $stockEntry?->supplierName?->name }}</td>
                                    <td>{{ $stockEntry?->transit_no }}</td>
                                    <td>{{ $stockEntry?->no_of_pieces }}</td>
                                    <td>{{ $stockEntry?->total_weight }}</td>
                                    <td style="white-space: nowrap;">{!! implode('<br>',$dimensions) !!}</td>
                                    <td>{{ $dg > 0 ? 'Y' : 'N' }}</td>
                                    <td>{{ optional($stockEntry)->eu_reference }}</td>
                                    <td>{{ $stockEntry?->stock_entry_no }}</td>
                                </tr>
                                @endforeach
                            @endif
                    @endforeach

                    @endif

            @endforeach

    @endif

    @if(count($newStocks) > 0)
        <?php
        $new_vessel_ids = array_unique(collect($newStocks)->pluck('vessel_id')->toArray());
        ?>
        @foreach($new_vessel_ids as $new_vessel_id)
            <?php
            $vesselNewStocks = collect($newStocks)->where('vessel_id',$new_vessel_id);
            $new_stock_suppliers = collect($vesselNewStocks)->groupBy('supplier_id')->count();
            $getNewStock_ids = collect($vesselNewStocks)->pluck('stock_id')->toArray();
            $stock_new_weight = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getNewStock_ids)->sum('weight');
            $stock_new_pkg = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getNewStock_ids)->sum('pieces');
            $stock_new_cbm = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getNewStock_ids)->sum('cbm');
            $vesselNew = \App\Models\ContactVessel::find($new_vessel_id);
            ?>
        <tr class="table-row page-break">
            <td colspan="10" style="background-color: #f4db60">
                {{ $vesselNew->vessel_name }} :  PKGS: {{ $stock_new_pkg }} WEIGHT: {{ $stock_new_weight }} KGS CBM: {{ $stock_new_cbm }} SUPPLIERS: {{ $new_stock_suppliers }} STOCKS: {{ $vesselNewStocks->count() }}
            </td>
        </tr>
        <tr class="table-row page-break">
            <td colspan="10" style="text-align:left"><span style="background-color:#eab308;color: white;padding: 4px 8px;text-align: center;border-radius: 5px;">New</span></td>
        </tr>
            <?php
            $originNewStocks = array_unique(collect($vesselNewStocks)->pluck('origin_station_id')->toArray());
            ?>
        @if(count($originNewStocks) > 0)

            @foreach($originNewStocks as $originNewStock)
                    <?php
                    $origin_new_stocks = collect($vesselNewStocks)->where('origin_station_id',$originNewStock);
                    $stock_new_suppliers = collect($origin_new_stocks)->groupBy('supplier_id')->count();
                    $getStock_new_ids = collect($origin_new_stocks)->pluck('stock_id')->toArray();
                    $stock_new_weight_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_new_ids)->sum('weight');
                    $stock_new_pkg_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_new_ids)->sum('pieces');
                    $stock_new_cbm_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_new_ids)->sum('cbm');
                    $originStationNew = \App\Models\ContactList::find($originNewStock);
                    ?>
                <tr class="table-row page-break">
                    <td colspan="10" style="background-color: #939291">
                        {{ $originStationNew?->station_code }} :  PKGS: {{ $stock_new_pkg_origin }} WEIGHT: {{ $stock_new_weight_origin }} KGS CBM: {{ $stock_new_cbm_origin }} SUPPLIERS: {{ $stock_new_suppliers }} STOCKS: {{ $origin_new_stocks->count() }}
                    </td>
                </tr>
                @if(count($origin_new_stocks) > 0)
                    @foreach($origin_new_stocks as $origin_new_stock)
                            <?php
                            $stockNewEntry = \App\Models\StockEntry::find($origin_new_stock->stock_id);
                            $newStockDimensions = [];
                            $newdg = 0;
                            $newStockEntryDetails =  \App\Models\StockEntryDetail::whereStockEntryId($origin_new_stock->stock_id)->get();
                            foreach($newStockEntryDetails as $newStockEntryDetail){
                                $newStockDimensions[] = $newStockEntryDetail->length.' X '.$newStockEntryDetail->width.' X '.$newStockEntryDetail->height;
                                $newdg+= $newStockEntryDetail->dg;
                            }
                            ?>
                        <tr style="@if($newdg > 0) background-color:lightcoral @endif">
                            <td style="white-space: nowrap;">{{ \Carbon\Carbon::parse($stockNewEntry->entry_date)->format('d-m-Y') }}</td>
                            <td>{!! str_replace(',','<br>',$stockNewEntry->vessel_po_no) !!}</td>
                            <td>{{ $stockNewEntry?->supplierName?->name }}</td>
                            <td>{{ $stockNewEntry?->transit_no }}</td>
                            <td>{{ $stockNewEntry?->no_of_pieces }}</td>
                            <td>{{ $stockNewEntry?->total_weight }}</td>
                            <td style="white-space: nowrap;">{!! implode('<br>',$newStockDimensions) !!}</td>
                            <td>{{ $newdg > 0 ? 'Y' : 'N' }}</td>
                            <td>{{ optional($stockNewEntry)->eu_reference }}</td>
                            <td>{{ $stockNewEntry?->stock_entry_no }}</td>
                        </tr>
                        @endforeach
                        @endif

                        @endforeach

                        @endif

                        @endforeach

    @endif

    @if(count($holdStocks) > 0)
        <?php
        $hold_vessel_ids = array_unique(collect($holdStocks)->pluck('vessel_id')->toArray());
        ?>
        @foreach($hold_vessel_ids as $hold_vessel_id)
            <?php
            $vesselholdStocks = collect($holdStocks)->where('vessel_id',$hold_vessel_id);
            $hold_stock_suppliers = collect($vesselholdStocks)->groupBy('supplier_id')->count();
            $getholdStock_ids = collect($vesselholdStocks)->pluck('stock_id')->toArray();
            $stock_hold_weight = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getholdStock_ids)->sum('weight');
            $stock_hold_pkg = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getholdStock_ids)->sum('pieces');
            $stock_hold_cbm = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getholdStock_ids)->sum('cbm');
            $vesselhold = \App\Models\ContactVessel::find($hold_vessel_id);
            ?>
        <tr class="table-row page-break">
            <td colspan="10" style="background-color: #f4db60">
                {{ $vesselhold?->vessel_name }} :  PKGS: {{ $stock_hold_pkg }} WEIGHT: {{ $stock_hold_weight }} KGS CBM: {{ $stock_hold_cbm }} SUPPLIERS: {{ $hold_stock_suppliers }} STOCKS: {{ $vesselholdStocks->count() }}
            </td>
        </tr>
        <tr class="table-row page-break">
            <td colspan="10" style="text-align:left"><span style="background-color:#b45309;color: white;padding: 4px 8px;text-align: center;border-radius: 5px;">Hold</span></td>
        </tr>
            <?php
            $originholdStocks = array_unique(collect($vesselholdStocks)->pluck('origin_station_id')->toArray());
            ?>
        @if(count($originholdStocks) > 0)

            @foreach($originholdStocks as $originholdStock)
                    <?php
                    $origin_hold_stocks = collect($vesselholdStocks)->where('origin_station_id',$originholdStock);
                    $stock_hold_suppliers = collect($origin_hold_stocks)->groupBy('supplier_id')->count();
                    $getStock_hold_ids = collect($origin_hold_stocks)->pluck('stock_id')->toArray();
                    $stock_hold_weight_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_hold_ids)->sum('weight');
                    $stock_hold_pkg_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_hold_ids)->sum('pieces');
                    $stock_hold_cbm_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_hold_ids)->sum('cbm');
                    $originStationHold = \App\Models\ContactList::find($originholdStock);
                    ?>
                <tr class="table-row page-break">
                    <td colspan="10" style="background-color: #939291">
                        {{ $originStationHold?->station_code }} :  PKGS: {{ $stock_hold_pkg_origin }} WEIGHT: {{ $stock_hold_weight_origin }} KGS CBM: {{ $stock_hold_cbm_origin }} SUPPLIERS: {{ $stock_hold_suppliers }} STOCKS: {{ $origin_hold_stocks->count() }}
                    </td>
                </tr>
                @if(count($origin_hold_stocks) > 0)
                    @foreach($origin_hold_stocks as $origin_hold_stock)
                            <?php
                            $stockholdEntry = \App\Models\StockEntry::find($origin_hold_stock->stock_id);
                            $holddimensions = [];
                            $holddg = 0;
                            $holdStockEntryDetails =  \App\Models\StockEntryDetail::whereStockEntryId($origin_hold_stock->stock_id)->get();
                            foreach($holdStockEntryDetails as $holdStockEntryDetail){
                                $holddimensions[] = $holdStockEntryDetail->length.' X '.$holdStockEntryDetail->width.' X '.$holdStockEntryDetail->height;
                                $holddg+= $holdStockEntryDetail->dg;
                            }
                            ?>
                        <tr style="@if($holddg > 0) background-color:lightcoral @endif">
                            <td style="white-space: nowrap;">{{ \Carbon\Carbon::parse($stockholdEntry->entry_date)->format('d-m-Y') }}</td>
                            <td>{!! str_replace(',','<br>',$stockholdEntry->vessel_po_no) !!}</td>
                            <td>{{ $stockholdEntry?->supplierName?->name }}</td>
                            <td>{{ $stockholdEntry?->transit_no }}</td>
                            <td>{{ $stockholdEntry?->no_of_pieces }}</td>
                            <td>{{ $stockholdEntry?->total_weight }}</td>
                            <td style="white-space: nowrap;">{!! implode('<br>',$dimensions) !!}</td>
                            <td>{{ $holddg > 0 ? 'Y' : 'N' }}</td>
                            <td>{{ optional($stockholdEntry)->eu_reference }}</td>
                            <td>{{ $stockholdEntry?->stock_entry_no }}</td>
                        </tr>
                        @endforeach
                        @endif

                        @endforeach

                        @endif

                        @endforeach

    @endif

    @if(count($landedStocks) > 0)
        <?php
        $landed_vessel_ids = array_unique(collect($landedStocks)->pluck('vessel_id')->toArray());
        ?>
        @foreach($landed_vessel_ids as $landed_vessel_id)
            <?php
            $vessellandedStocks = collect($landedStocks)->where('vessel_id',$landed_vessel_id);
            $landed_stock_suppliers = collect($vessellandedStocks)->groupBy('supplier_id')->count();
            $getlandedStock_ids = collect($vessellandedStocks)->pluck('stock_id')->toArray();
            $stock_landed_weight = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getlandedStock_ids)->sum('weight');
            $stock_landed_pkg = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getlandedStock_ids)->sum('pieces');
            $stock_landed_cbm = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getlandedStock_ids)->sum('cbm');
            $vessellanded = \App\Models\ContactVessel::find($landed_vessel_id);
            ?>
        <tr class="table-row page-break">
            <td colspan="10" style="background-color: #f4db60">
                {{ $vessellanded?->vessel_name }} :  PKGS: {{ $stock_landed_pkg }} WEIGHT: {{ $stock_landed_weight }} KGS CBM: {{ $stock_landed_cbm }} SUPPLIERS: {{ $landed_stock_suppliers }} STOCKS: {{ $vessellandedStocks->count() }}
            </td>
        </tr>
        <tr class="table-row page-break">
            <td colspan="10" style="text-align:left"><span style="background-color:#0ea5e9;color: white;padding: 4px 8px;text-align: center;border-radius: 5px;">LANDED GOODS</span></td>
        </tr>
            <?php
            $originlandedStocks = array_unique(collect($vessellandedStocks)->pluck('origin_station_id')->toArray());
            ?>
        @if(count($originlandedStocks) > 0)

            @foreach($originlandedStocks as $originlandedStock)
                    <?php
                    $origin_landed_stocks = collect($vessellandedStocks)->where('origin_station_id',$originlandedStock);
                    $stock_landed_suppliers = collect($origin_landed_stocks)->groupBy('supplier_id')->count();
                    $getStock_landed_ids = collect($origin_landed_stocks)->pluck('stock_id')->toArray();
                    $stock_landed_weight_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_landed_ids)->sum('weight');
                    $stock_landed_pkg_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_landed_ids)->sum('pieces');
                    $stock_landed_cbm_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_landed_ids)->sum('cbm');
                    $originStationLanded = \App\Models\ContactList::find($originlandedStock);
                    ?>
                <tr class="table-row page-break">
                    <td colspan="10" style="background-color: #939291">
                        {{ $originStationLanded?->station_code }} :  PKGS: {{ $stock_landed_pkg_origin }} WEIGHT: {{ $stock_landed_weight_origin }} KGS CBM: {{ $stock_landed_cbm_origin }} SUPPLIERS: {{ $stock_landed_suppliers }} STOCKS: {{ $origin_landed_stocks->count() }}
                    </td>
                </tr>
                @if(count($origin_landed_stocks) > 0)
                    @foreach($origin_landed_stocks as $origin_landed_stock)
                            <?php
                            $landedStockEntry = \App\Models\StockEntry::find($origin_landed_stock->stock_id);
                            $landeddimensions = [];
                            $landeddg = 0;
                            $landedstockEntryDetails =  \App\Models\StockEntryDetail::whereStockEntryId($origin_landed_stock->stock_id)->get();
                            foreach($landedstockEntryDetails as $landedstockEntryDetail){
                                $dimensions[] = $landedstockEntryDetail->length.' X '.$landedstockEntryDetail->width.' X '.$landedstockEntryDetail->height;
                                $landeddg+= $landedstockEntryDetail->dg;
                            }
                            ?>
                        <tr style="@if($landeddg > 0) background-color:lightcoral @endif">
                            <td style="white-space: nowrap;">{{ \Carbon\Carbon::parse($landedStockEntry->entry_date)->format('d-m-Y') }}</td>
                            <td>{!! str_replace(',','<br>',$landedStockEntry->vessel_po_no) !!}</td>
                            <td>{{ $landedStockEntry?->supplierName?->name }}</td>
                            <td>{{ $landedStockEntry?->transit_no }}</td>
                            <td>{{ $landedStockEntry?->no_of_pieces }}</td>
                            <td>{{ $landedStockEntry?->total_weight }}</td>
                            <td style="white-space: nowrap;">{!! implode('<br>',$landeddimensions) !!}</td>
                            <td>{{ $landeddg > 0 ? 'Y' : 'N' }}</td>
                            <td>{{ optional($landedStockEntry)->eu_reference }}</td>
                            <td>{{ $landedStockEntry?->stock_entry_no }}</td>
                        </tr>
                        @endforeach
                        @endif

                        @endforeach

                        @endif

                        @endforeach

    @endif

    @if(count($storageStocks) > 0)
        <?php
        $stored_vessel_ids = array_unique(collect($storageStocks)->pluck('vessel_id')->toArray());
        ?>
        @foreach($stored_vessel_ids as $stored_vessel_id)
            <?php
            $vesselstoredStocks = collect($storageStocks)->where('vessel_id',$stored_vessel_id);
            $stored_stock_suppliers = collect($vesselstoredStocks)->groupBy('supplier_id')->count();
            $getstoredStock_ids = collect($vesselstoredStocks)->pluck('stock_id')->toArray();
            $stock_stored_weight = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getstoredStock_ids)->sum('weight');
            $stock_stored_pkg = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getstoredStock_ids)->sum('pieces');
            $stock_stored_cbm = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getstoredStock_ids)->sum('cbm');
            $vesselstored = \App\Models\ContactVessel::find($stored_vessel_id);
            ?>
        <tr class="table-row page-break">
            <td colspan="10" style="background-color: #f4db60">
                {{ $vesselstored?->vessel_name }} :  PKGS: {{ $stock_stored_pkg }} WEIGHT: {{ $stock_stored_weight }} KGS CBM: {{ $stock_stored_cbm }} SUPPLIERS: {{ $stored_stock_suppliers }} STOCKS: {{ $vesselstoredStocks->count() }}
            </td>
        </tr>
        <tr class="table-row page-break">
            <td colspan="10" style="text-align:left"><span style="background-color:#b45309;color: white;padding: 4px 8px;text-align: center;border-radius: 5px;">STORAGE</span></td>
        </tr>
            <?php
            $originstoredStocks = array_unique(collect($vesselstoredStocks)->pluck('origin_station_id')->toArray());
            ?>
        @if(count($originstoredStocks) > 0)

            @foreach($originstoredStocks as $originstoredStock)
                    <?php
                    $origin_stored_stocks = collect($vesselstoredStocks)->where('origin_station_id',$originstoredStock);
                    $stock_stored_suppliers = collect($origin_stored_stocks)->groupBy('supplier_id')->count();
                    $getStock_stored_ids = collect($origin_stored_stocks)->pluck('stock_id')->toArray();
                    $stock_stored_weight_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_stored_ids)->sum('weight');
                    $stock_stored_pkg_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_stored_ids)->sum('pieces');
                    $stock_stored_cbm_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_stored_ids)->sum('cbm');
                    $originStationStored = \App\Models\ContactList::find($originstoredStock);
                    ?>
                <tr class="table-row page-break">
                    <td colspan="10" style="background-color: #939291">
                        {{ $originStationStored?->station_code }} :  PKGS: {{ $stock_stored_pkg_origin }} WEIGHT: {{ $stock_stored_weight_origin }} KGS CBM: {{ $stock_stored_cbm_origin }} SUPPLIERS: {{ $stock_stored_suppliers }} STOCKS: {{ $origin_stored_stocks->count() }}
                    </td>
                </tr>
                @if(count($origin_stored_stocks) > 0)
                    @foreach($origin_stored_stocks as $origin_stored_stock)
                            <?php
                            $storedStockEntry = \App\Models\StockEntry::find($origin_stored_stock->stock_id);
                            $storeddimensions = [];
                            $storeddg = 0;
                            $storedStockEntryDetails =  \App\Models\StockEntryDetail::whereStockEntryId($origin_stored_stock->stock_id)->get();
                            foreach($storedStockEntryDetails as $storedStockEntryDetail){
                                $storeddimensions[] = $storedStockEntryDetail->length.' X '.$storedStockEntryDetail->width.' X '.$storedStockEntryDetail->height;
                                $storeddg+= $storedStockEntryDetail->dg;
                            }
                            ?>
                        <tr style="@if($storeddg > 0) background-color:lightcoral @endif">
                            <td style="white-space: nowrap;">{{ \Carbon\Carbon::parse($storedStockEntry->entry_date)->format('d-m-Y') }}</td>
                            <td>{!! str_replace(',','<br>',$storedStockEntry->vessel_po_no) !!}</td>
                            <td>{{ $storedStockEntry?->supplierName?->name }}</td>
                            <td>{{ $storedStockEntry?->transit_no }}</td>
                            <td>{{ $storedStockEntry?->no_of_pieces }}</td>
                            <td>{{ $storedStockEntry?->total_weight }}</td>
                            <td style="white-space: nowrap;">{!! implode('<br>',$storeddimensions) !!}</td>
                            <td>{{ $storeddg > 0 ? 'Y' : 'N' }}</td>
                            <td>{{ optional($storedStockEntry)->eu_reference }}</td>
                            <td>{{ $storedStockEntry?->stock_entry_no }}</td>
                        </tr>
                        @endforeach
                        @endif

                        @endforeach

                        @endif

                        @endforeach

    @endif

    @if(count($processStocks) > 0)
        <?php
        $process_vessel_ids = array_unique(collect($processStocks)->pluck('vessel_id')->toArray());
        ?>
        @foreach($process_vessel_ids as $process_vessel_id)
            <?php
            $vesselprocessStocks = collect($processStocks)->where('vessel_id',$process_vessel_id);
            $process_stock_suppliers = collect($vesselprocessStocks)->groupBy('supplier_id')->count();
            $getprocessStock_ids = collect($vesselprocessStocks)->pluck('stock_id')->toArray();
            $stock_process_weight = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getprocessStock_ids)->sum('weight');
            $stock_process_pkg = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getprocessStock_ids)->sum('pieces');
            $stock_process_cbm = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getprocessStock_ids)->sum('cbm');
            $vesselprocess = \App\Models\ContactVessel::find($process_vessel_id);
            ?>
        <tr class="table-row page-break">
            <td colspan="10" style="background-color: #f4db60">
                {{ $vesselprocess?->vessel_name }} :  PKGS: {{ $stock_process_pkg }} WEIGHT: {{ $stock_process_weight }} KGS CBM: {{ $stock_process_cbm }} SUPPLIERS: {{ $process_stock_suppliers }} STOCKS: {{ $vesselprocessStocks->count() }}
            </td>
        </tr>
        <tr class="table-row page-break">
            <td colspan="10" style="text-align:left"><span style="background-color:#ec4899;color: white;padding: 4px 8px;text-align: center;border-radius: 5px;">IN PROCESS</span></td>
        </tr>
            <?php
            $originprocessStocks = array_unique(collect($vesselprocessStocks)->pluck('origin_station_id')->toArray());
            ?>
        @if(count($originprocessStocks) > 0)

            @foreach($originprocessStocks as $originprocessStock)
                    <?php
                    $origin_process_stocks = collect($vesselprocessStocks)->where('origin_station_id',$originprocessStock);
                    $stock_process_suppliers = collect($origin_process_stocks)->groupBy('supplier_id')->count();
                    $getStock_process_ids = collect($origin_process_stocks)->pluck('stock_id')->toArray();
                    $stock_process_weight_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_process_ids)->sum('weight');
                    $stock_process_pkg_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_process_ids)->sum('pieces');
                    $stock_process_cbm_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_process_ids)->sum('cbm');
                    $originStationProcess = \App\Models\ContactList::find($originprocessStock);
                    ?>
                <tr class="table-row page-break">
                    <td colspan="10" style="background-color: #939291">
                        {{ $originStationProcess?->station_code }} :  PKGS: {{ $stock_process_pkg_origin }} WEIGHT: {{ $stock_process_weight_origin }} KGS CBM: {{ $stock_process_cbm_origin }} SUPPLIERS: {{ $stock_process_suppliers }} STOCKS: {{ $origin_process_stocks->count() }}
                    </td>
                </tr>
                @if(count($origin_process_stocks) > 0)
                    @foreach($origin_process_stocks as $origin_process_stock)
                            <?php
                            $processStockEntry = \App\Models\StockEntry::find($origin_process_stock->stock_id);
                            $processdimensions = [];
                            $processdg = 0;
                            $processStockEntryDetails =  \App\Models\StockEntryDetail::whereStockEntryId($origin_process_stock->stock_id)->get();
                            foreach($processStockEntryDetails as $processStockEntryDetail){
                                $processdimensions[] = $processStockEntryDetail->length.' X '.$processStockEntryDetail->width.' X '.$processStockEntryDetail->height;
                                $processdg+= $processStockEntryDetail->dg;
                            }
                            ?>
                        <tr style="@if($processdg > 0) background-color:lightcoral @endif">
                            <td style="white-space: nowrap;">{{ \Carbon\Carbon::parse($processStockEntry->entry_date)->format('d-m-Y') }}</td>
                            <td>{!! str_replace(',','<br>',$processStockEntry->vessel_po_no) !!}</td>
                            <td>{{ $processStockEntry?->supplierName?->name }}</td>
                            <td>{{ $processStockEntry?->transit_no }}</td>
                            <td>{{ $processStockEntry?->no_of_pieces }}</td>
                            <td>{{ $processStockEntry?->total_weight }}</td>
                            <td style="white-space: nowrap;">{!! implode('<br>',$processdimensions) !!}</td>
                            <td>{{ $processdg > 0 ? 'Y' : 'N' }}</td>
                            <td>{{ optional($processStockEntry)->eu_reference }}</td>
                            <td>{{ $processStockEntry?->stock_entry_no }}</td>
                        </tr>
                        @endforeach
                        @endif

                        @endforeach

                        @endif

                        @endforeach

    @endif

    @if(count($transitStocks) > 0)
        <?php
        $transit_vessel_ids = array_unique(collect($transitStocks)->pluck('vessel_id')->toArray());
        ?>
        @foreach($transit_vessel_ids as $transit_vessel_id)
            <?php
            $vesseltransitStocks = collect($transitStocks)->where('vessel_id',$transit_vessel_id);
            $transit_stock_suppliers = collect($vesseltransitStocks)->groupBy('supplier_id')->count();
            $gettransitStock_ids = collect($vesseltransitStocks)->pluck('stock_id')->toArray();
            $stock_transit_weight = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $gettransitStock_ids)->sum('weight');
            $stock_transit_pkg = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $gettransitStock_ids)->sum('pieces');
            $stock_transit_cbm = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $gettransitStock_ids)->sum('cbm');
            $vesseltransit = \App\Models\ContactVessel::find($transit_vessel_id);
            ?>
        <tr class="table-row page-break">
            <td colspan="10" style="background-color: #f4db60">
                {{ $vesseltransit?->vessel_name }} :  PKGS: {{ $stock_transit_pkg }} WEIGHT: {{ $stock_transit_weight }} KGS CBM: {{ $stock_transit_cbm }} SUPPLIERS: {{ $transit_stock_suppliers }} STOCKS: {{ $vesseltransitStocks->count() }}
            </td>
        </tr>
        <tr class="table-row page-break">
            <td colspan="10" style="text-align:left"><span style="background-color:#f97316;color: white;padding: 4px 8px;text-align: center;border-radius: 5px;">TRANSIT</span></td>
        </tr>
            <?php
            $origintransitStocks = array_unique(collect($vesseltransitStocks)->pluck('origin_station_id')->toArray());
            ?>
        @if(count($origintransitStocks) > 0)

            @foreach($origintransitStocks as $origintransitStock)
                    <?php
                    $origin_transit_stocks = collect($vesseltransitStocks)->where('origin_station_id',$origintransitStock);
                    $stock_transit_suppliers = collect($origin_transit_stocks)->groupBy('supplier_id')->count();
                    $getStock_transit_ids = collect($origin_transit_stocks)->pluck('stock_id')->toArray();
                    $stock_transit_weight_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_transit_ids)->sum('weight');
                    $stock_transit_pkg_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_transit_ids)->sum('pieces');
                    $stock_transit_cbm_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_transit_ids)->sum('cbm');
                    $originStationTransit = \App\Models\ContactList::find($origintransitStock);
                    ?>
                <tr class="table-row page-break">
                    <td colspan="10" style="background-color: #939291">
                        {{ $originStationTransit?->station_code }} :  PKGS: {{ $stock_transit_pkg_origin }} WEIGHT: {{ $stock_transit_weight_origin }} KGS CBM: {{ $stock_transit_cbm_origin }} SUPPLIERS: {{ $stock_transit_suppliers }} STOCKS: {{ $origin_transit_stocks->count() }}
                    </td>
                </tr>
                @if(count($origin_transit_stocks) > 0)
                    @foreach($origin_transit_stocks as $origin_transit_stock)
                            <?php
                            $transitStockEntry = \App\Models\StockEntry::find($origin_transit_stock->stock_id);
                            $transitdimensions = [];
                            $transitdg = 0;
                            $transitStockEntryDetails =  \App\Models\StockEntryDetail::whereStockEntryId($origin_transit_stock->stock_id)->get();
                            foreach($transitStockEntryDetails as $transitStockEntryDetail){
                                $transitdimensions[] = $transitStockEntryDetail->length.' X '.$transitStockEntryDetail->width.' X '.$transitStockEntryDetail->height;
                                $transitdg+= $transitStockEntryDetail->dg;
                            }
                            ?>
                        <tr style="@if($transitdg > 0) background-color:lightcoral @endif">
                            <td style="white-space: nowrap;">{{ \Carbon\Carbon::parse($transitStockEntry->entry_date)->format('d-m-Y') }}</td>
                            <td>{!! str_replace(',','<br>',$transitStockEntry->vessel_po_no) !!}</td>
                            <td>{{ $transitStockEntry?->supplierName?->name }}</td>
                            <td>{{ $transitStockEntry?->transit_no }}</td>
                            <td>{{ $transitStockEntry?->no_of_pieces }}</td>
                            <td>{{ $transitStockEntry?->total_weight }}</td>
                            <td style="white-space: nowrap;">{!! implode('<br>',$transitdimensions) !!}</td>
                            <td>{{ $transitdg > 0 ? 'Y' : 'N' }}</td>
                            <td>{{ optional($transitStockEntry)->eu_reference }}</td>
                            <td>{{ $transitStockEntry?->stock_entry_no }}</td>
                        </tr>
                        @endforeach
                        @endif

                        @endforeach

                        @endif

                        @endforeach

    @endif

    @if(count($pendingStocks) > 0)
        <?php
        $pending_vessel_ids = array_unique(collect($pendingStocks)->pluck('vessel_id')->toArray());
        ?>
        @foreach($pending_vessel_ids as $pending_vessel_id)
            <?php
            $vesselpendingStocks = collect($pendingStocks)->where('vessel_id',$pending_vessel_id);
            $pending_stock_suppliers = collect($vesselpendingStocks)->groupBy('supplier_id')->count();
            $getpendingStock_ids = collect($vesselpendingStocks)->pluck('stock_id')->toArray();
            $stock_pending_weight = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getpendingStock_ids)->sum('weight');
            $stock_pending_pkg = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getpendingStock_ids)->sum('pieces');
            $stock_pending_cbm = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getpendingStock_ids)->sum('cbm');
            $vesselpending = \App\Models\ContactVessel::find($pending_vessel_id);
            ?>
        <tr class="table-row page-break">
            <td colspan="10" style="background-color: #f4db60">
                {{ $vesselpending?->vessel_name }} :  PKGS: {{ $stock_pending_pkg }} WEIGHT: {{ $stock_pending_weight }} KGS CBM: {{ $stock_pending_cbm }} SUPPLIERS: {{ $pending_stock_suppliers }} STOCKS: {{ $vesselpendingStocks->count() }}
            </td>
        </tr>
        <tr class="table-row page-break">
            <td colspan="10" style="text-align:left"><span style="background-color:#a855f7;color: white;padding: 4px 8px;text-align: center;border-radius: 5px;">PENDING</span></td>
        </tr>
            <?php
            $originpendingStocks = array_unique(collect($vesselpendingStocks)->pluck('origin_station_id')->toArray());
            ?>
        @if(count($originpendingStocks) > 0)

            @foreach($originpendingStocks as $originpendingStock)
                    <?php
                    $origin_pending_stocks = collect($vesselpendingStocks)->where('origin_station_id',$originpendingStock);
                    $stock_pending_suppliers = collect($originpendingStocks)->groupBy('supplier_id')->count();
                    $getStock_pending_ids = collect($originpendingStocks)->pluck('stock_id')->toArray();
                    $stock_pending_weight_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_pending_ids)->sum('weight');
                    $stock_pending_pkg_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_pending_ids)->sum('pieces');
                    $stock_pending_cbm_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_pending_ids)->sum('cbm');
                    $originStationPending = \App\Models\ContactList::find($originpendingStock);
                    ?>
                <tr class="table-row page-break">
                    <td colspan="10" style="background-color: #939291">
                        {{ $originStationPending?->station_code }} :  PKGS: {{ $stock_pending_pkg_origin }} WEIGHT: {{ $stock_pending_weight_origin }} KGS CBM: {{ $stock_pending_cbm_origin }} SUPPLIERS: {{ $stock_pending_suppliers }} STOCKS: {{ $origin_pending_stocks->count() }}
                    </td>
                </tr>
                @if(count($origin_pending_stocks) > 0)
                    @foreach($origin_pending_stocks as $origin_pending_stock)
                            <?php
                            $pendingStockEntry = \App\Models\StockEntry::find($origin_pending_stock->stock_id);
                            $pendingdimensions = [];
                            $pendingdg = 0;
                            $pendingStockEntryDetails =  \App\Models\StockEntryDetail::whereStockEntryId($origin_pending_stock->stock_id)->get();
                            foreach($pendingStockEntryDetails as $pendingStockEntryDetail){
                                $pendingdimensions[] = $pendingStockEntryDetail->length.' X '.$pendingStockEntryDetail->width.' X '.$pendingStockEntryDetail->height;
                                $pendingdg+= $pendingStockEntryDetail->dg;
                            }
                            ?>
                        <tr style="@if($pendingdg > 0) background-color:lightcoral @endif">
                            <td style="white-space: nowrap;">{{ \Carbon\Carbon::parse($pendingStockEntry->entry_date)->format('d-m-Y') }}</td>
                            <td>{!! str_replace(',','<br>',$pendingStockEntry->vessel_po_no) !!}</td>
                            <td>{{ $pendingStockEntry?->supplierName?->name }}</td>
                            <td>{{ $pendingStockEntry?->transit_no }}</td>
                            <td>{{ $pendingStockEntry?->no_of_pieces }}</td>
                            <td>{{ $pendingStockEntry?->total_weight }}</td>
                            <td style="white-space: nowrap;">{!! implode('<br>',$pendingdimensions) !!}</td>
                            <td>{{ $pendingdg > 0 ? 'Y' : 'N' }}</td>
                            <td>{{ optional($pendingStockEntry)->eu_reference }}</td>
                            <td>{{ $pendingStockEntry?->stock_entry_no }}</td>
                        </tr>
                        @endforeach
                        @endif

                        @endforeach

                        @endif

                        @endforeach

    @endif

    @if(count($shippedStocks) > 0)
        <?php
        $shipped_vessel_ids = array_unique(collect($shippedStocks)->pluck('vessel_id')->toArray());
        ?>
        @foreach($shipped_vessel_ids as $shipped_vessel_id)
            <?php
            $vesselshippedStocks = collect($shippedStocks)->where('vessel_id',$shipped_vessel_id);
            $shipped_stock_suppliers = collect($vesselshippedStocks)->groupBy('supplier_id')->count();
            $getshippedStock_ids = collect($vesselshippedStocks)->pluck('stock_id')->toArray();
            $stock_shipped_weight = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getshippedStock_ids)->sum('weight');
            $stock_shipped_pkg = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getshippedStock_ids)->sum('pieces');
            $stock_shipped_cbm = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getshippedStock_ids)->sum('cbm');
            $vesselshipped = \App\Models\ContactVessel::find($shipped_vessel_id);
            ?>
        <tr class="table-row page-break">
            <td colspan="10" style="background-color: #f4db60">
                {{ $vesselshipped?->vessel_name }} :  PKGS: {{ $stock_shipped_pkg }} WEIGHT: {{ $stock_shipped_weight }} KGS CBM: {{ $stock_shipped_cbm }} SUPPLIERS: {{ $shipped_stock_suppliers }} STOCKS: {{ $vesselshippedStocks->count() }}
            </td>
        </tr>
        <tr class="table-row page-break">
            <td colspan="10" style="text-align:left"><span style="background-color:darkseagreen;color: white;padding: 4px 8px;text-align: center;border-radius: 5px;">SHIPPED</span></td>
        </tr>
            <?php
            $originshippedStocks = array_unique(collect($vesselshippedStocks)->pluck('origin_station_id')->toArray());
            ?>
        @if(count($originshippedStocks) > 0)

            @foreach($originshippedStocks as $originshippedStock)
                    <?php
                    $origin_shipped_stocks = collect($vesselshippedStocks)->where('origin_station_id',$originshippedStock);
                    $stock_shipped_suppliers = collect($origin_shipped_stocks)->groupBy('supplier_id')->count();
                    $getStock_shipped_ids = collect($origin_shipped_stocks)->pluck('stock_id')->toArray();
                    $stock_shipped_weight_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_shipped_ids)->sum('weight');
                    $stock_shipped_pkg_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_shipped_ids)->sum('pieces');
                    $stock_shipped_cbm_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_shipped_ids)->sum('cbm');
                    $originStationShipped = \App\Models\ContactList::find($originshippedStock);
                    ?>
                <tr class="table-row page-break">
                    <td colspan="10" style="background-color: #939291">
                        {{ $originStationShipped?->station_code }} :  PKGS: {{ $stock_shipped_pkg_origin }} WEIGHT: {{ $stock_shipped_weight_origin }} KGS CBM: {{ $stock_shipped_cbm_origin }} SUPPLIERS: {{ $stock_shipped_suppliers }} STOCKS: {{ $origin_shipped_stocks->count() }}
                    </td>
                </tr>
                @if(count($origin_shipped_stocks) > 0)
                    @foreach($origin_shipped_stocks as $origin_shipped_stock)
                            <?php
                            $shippedStockEntry = \App\Models\StockEntry::find($origin_shipped_stock->stock_id);
                            $shippeddimensions = [];
                            $shippeddg = 0;
                            $shippedStockEntryDetails =  \App\Models\StockEntryDetail::whereStockEntryId($origin_shipped_stock->stock_id)->get();
                            foreach($shippedStockEntryDetails as $shippedStockEntryDetail){
                                $shippeddimensions[] = $shippedStockEntryDetail->length.' X '.$shippedStockEntryDetail->width.' X '.$shippedStockEntryDetail->height;
                                $shippeddg+= $shippedStockEntryDetail->dg;
                            }
                            ?>
                        <tr style="@if($shippeddg > 0) background-color:lightcoral @endif">
                            <td style="white-space: nowrap;">{{ \Carbon\Carbon::parse($shippedStockEntry->entry_date)->format('d-m-Y') }}</td>
                            <td>{!! str_replace(',','<br>',$shippedStockEntry->vessel_po_no) !!}</td>
                            <td>{{ $shippedStockEntry?->supplierName?->name }}</td>
                            <td>{{ $shippedStockEntry?->transit_no }}</td>
                            <td>{{ $shippedStockEntry?->no_of_pieces }}</td>
                            <td>{{ $shippedStockEntry?->total_weight }}</td>
                            <td style="white-space: nowrap;">{!! implode('<br>',$shippeddimensions) !!}</td>
                            <td>{{ $shippeddg > 0 ? 'Y' : 'N' }}</td>
                            <td>{{ optional($shippedStockEntry)->eu_reference }}</td>
                            <td>{{ $shippedStockEntry?->stock_entry_no }}</td>
                        </tr>
                        @endforeach
                        @endif

                        @endforeach

                        @endif

                        @endforeach

    @endif

    @if(count($deliveredStocks) > 0)
        <?php
        $delivered_vessel_ids = array_unique(collect($deliveredStocks)->pluck('vessel_id')->toArray());
        ?>
        @foreach($delivered_vessel_ids as $delivered_vessel_id)
            <?php
            $vesseldeliveredStocks = collect($deliveredStocks)->where('vessel_id',$delivered_vessel_id);
            $delivered_stock_suppliers = collect($vesseldeliveredStocks)->groupBy('supplier_id')->count();
            $getdeliveredStock_ids = collect($vesseldeliveredStocks)->pluck('stock_id')->toArray();
            $stock_delivered_weight = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getdeliveredStock_ids)->sum('weight');
            $stock_delivered_pkg = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getdeliveredStock_ids)->sum('pieces');
            $stock_delivered_cbm = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getdeliveredStock_ids)->sum('cbm');
            $vesseldelivered = \App\Models\ContactVessel::find($delivered_vessel_id);
            ?>
        <tr class="table-row page-break">
            <td colspan="10" style="background-color: #f4db60">
                {{ $vesseldelivered?->vessel_name }} :  PKGS: {{ $stock_delivered_pkg }} WEIGHT: {{ $stock_delivered_weight }} KGS CBM: {{ $stock_delivered_cbm }} SUPPLIERS: {{ $delivered_stock_suppliers }} STOCKS: {{ $vesseldeliveredStocks->count() }}
            </td>
        </tr>
        <tr class="table-row page-break">
            <td colspan="10" style="text-align:left"><span style="background-color:limegreen;color: white;padding: 4px 8px;text-align: center;border-radius: 5px;">DELIVERED</span></td>
        </tr>
            <?php
            $origindeliveredStocks = array_unique(collect($vesseldeliveredStocks)->pluck('origin_station_id')->toArray());
            ?>
        @if(count($origindeliveredStocks) > 0)

            @foreach($origindeliveredStocks as $origindeliveredStock)
                    <?php
                    $origin_delivered_stocks = collect($vesseldeliveredStocks)->where('origin_station_id',$origindeliveredStock);
                    $stock_delivered_suppliers = collect($origin_delivered_stocks)->groupBy('supplier_id')->count();
                    $getStock_delivered_ids = collect($origin_delivered_stocks)->pluck('stock_id')->toArray();
                    $stock_delivered_weight_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_delivered_ids)->sum('weight');
                    $stock_delivered_pkg_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_delivered_ids)->sum('pieces');
                    $stock_delivered_cbm_origin = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $getStock_delivered_ids)->sum('cbm');
                    $originStationDelivered = \App\Models\ContactList::find($origindeliveredStock);
                    ?>
                <tr class="table-row page-break">
                    <td colspan="10" style="background-color: #939291">
                        {{ $originStationDelivered?->station_code }} :  PKGS: {{ $stock_delivered_pkg_origin }} WEIGHT: {{ $stock_delivered_weight_origin }} KGS CBM: {{ $stock_delivered_cbm_origin }} SUPPLIERS: {{ $stock_delivered_suppliers }} STOCKS: {{ $origin_delivered_stocks->count() }}
                    </td>
                </tr>
                @if(count($origin_delivered_stocks) > 0)
                    @foreach($origin_delivered_stocks as $origin_delivered_stock)
                            <?php
                            $deliveredStockEntry = \App\Models\StockEntry::find($origin_delivered_stock->stock_id);
                            $delivereddimensions = [];
                            $delivereddg = 0;
                            $deliveredStockEntryDetails =  \App\Models\StockEntryDetail::whereStockEntryId($origin_delivered_stock->stock_id)->get();
                            foreach($deliveredStockEntryDetails as $deliveredStockEntryDetail){
                                $delivereddimensions[] = $deliveredStockEntryDetail->length.' X '.$deliveredStockEntryDetail->width.' X '.$deliveredStockEntryDetail->height;
                                $delivereddg+= $deliveredStockEntryDetail->dg;
                            }
                            ?>
                        <tr style="@if($delivereddg > 0) background-color:lightcoral @endif">
                            <td style="white-space: nowrap;">{{ \Carbon\Carbon::parse($deliveredStockEntry->entry_date)->format('d-m-Y') }}</td>
                            <td>{!! str_replace(',','<br>',$deliveredStockEntry->vessel_po_no) !!}</td>
                            <td>{{ $deliveredStockEntry?->supplierName?->name }}</td>
                            <td>{{ $deliveredStockEntry?->transit_no }}</td>
                            <td>{{ $deliveredStockEntry?->no_of_pieces }}</td>
                            <td>{{ $deliveredStockEntry?->total_weight }}</td>
                            <td style="white-space: nowrap;">{!! implode('<br>',$delivereddimensions) !!}</td>
                            <td>{{ $delivereddg > 0 ? 'Y' : 'N' }}</td>
                            <td>{{ optional($deliveredStockEntry)->eu_reference }}</td>
                            <td>{{ $deliveredStockEntry?->stock_entry_no }}</td>
                        </tr>
                        @endforeach
                        @endif

                        @endforeach

                        @endif

                        @endforeach

    @endif
    </tbody>
</table>
<br>

<?php
            $totalValue = collect($totalStock)->pluck('stock_id')->toArray();
            $stock_pkg = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $totalValue)->sum('pieces');
            $stock_weight = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $totalValue)->sum('weight');
            $stock_cbm = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $totalValue)->sum('cbm');
            $stock_courier = \App\Models\Stock::whereIn('stock_id', $totalValue)->whereModeOfArrival('Courier')->pluck('stock_id')->toArray();
            $stock_air = \App\Models\Stock::whereIn('stock_id', $totalValue)->whereModeOfArrival('Air')->pluck('stock_id')->toArray();
            $stockCourierTotal = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $totalValue)->sum('cw_courier');
            $stockAirTotal = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $totalValue)->sum('cw_air');
            $cargoValueTotal = \App\Models\StockEntry::whereIn('id', $totalValue)->get()->sum(function ($stockEntry) {
                return (int)$stockEntry->usdValue();
            });
    ?>
<table style="width: 40%; border-collapse: collapse;">
    <tr>
        <td>Total No. of Packages</td>
        <td>{{ $stock_pkg }}</td>
    </tr>
    <tr>
        <td>Total Actual Weight (KGS)</td>
        <td>{{ $stock_weight ? number_format($stock_weight,'2') : '0.00' }}</td>
    </tr>
    <tr>
        <td>Total Volume Weight of Air (KGS)</td>
        <td>{{ $stockAirTotal ? number_format($stockAirTotal,'2') : '0.00' }}</td>
    </tr>
    <tr>
        <td>Total Volume Weight of Courier (KGS)</td>
        <td>{{ $stockCourierTotal ? number_format($stockCourierTotal,'2') : '0.00' }}</td>
    </tr>
    <tr>
        <td>Total Seafreight (CBM)</td>
        <td>{{ $stock_cbm }}</td>
    </tr>
    <tr>
        <td>Cargo Value</td>
        <td>{{ 'USD '.($cargoValueTotal ? number_format($cargoValueTotal,'2') : '0.00') }}</td>
    </tr>
</table>


<br>
<p class="address">
    <b>Fliqmarine pte ltd</b> <br>
    1 C'WEALTH LN, <br>
    #06-17. <br>
    Singapore 149544. <br>
    P: (+65)-8836-5549
</p>

</body>
</html>
