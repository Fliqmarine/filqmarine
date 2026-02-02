<table>
    <thead>
    <tr>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; vertical-align: middle; border-collapse: collapse; border: 1px solid black;">
            ARRIVAL DATE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            DAYS
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            LOCATION
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            WAREHOUSE CODE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            STATUS
        </th>
        @if(!auth()->user()->hasRole('Agent'))
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            CLIENT
        </th>
        @endif
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            VESSEL
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            SUPPLIER
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            PO
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            TOTAL PKGs
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            WEIGHT (Kgs)
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            VOLUME WEIGHT FOR AIR (Kgs)
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            VOLUME WEIGHT FOR COURIER (Kgs)
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            SEAFREIGHT (CBM)
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            DIMENSION (L X W X H)
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            TRANSIT ID
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            DG
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            Currency
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            CARGO VALUE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            STOCK ID
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            MANIFEST NUMBER
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            PICKUP STATUS
        </th>
    </tr>
    </thead>

    <tbody>
    @foreach($stocks as $stock)

        @php
            $stockFind = \App\Models\Stock::find($stock);
            $stockEntry = \App\Models\StockEntry::find($stockFind->stock_id);
            $currentDate = \Carbon\Carbon::now();
            $arrivalDate = \Carbon\Carbon::parse($stockEntry->arrival_date);
            $countDays = $arrivalDate->diffInDays($currentDate);
            $manifest = '';
            if($stockFind && $stockFind->id){
                $stock_entry = \App\Models\Stock::whereId(optional($stockFind)->id)->whereStockStatus(\App\Enums\StockEntryStatus::InProcess)->whereNotNull('manifest_id')->first();
                $manifest = $stock_entry ? optional($stock_entry->manifest)->manifest_code : '';
            }
            $stock_detail = \App\Models\StockEntryDetail::whereStockEntryId($stockFind->stock_id);
            $cw_air = $stock_detail->sum('cw_air');
            $cw_courier = $stock_detail->sum('cw_courier');
            $cbm = $stock_detail->sum('cbm');
            $dimension = [];
            $dg = [];
            foreach ($stock_detail->get() as $stockDetail){
                $dimension[] = optional($stockDetail)->length.' X '.optional($stockDetail)->width.' X '.optional($stockDetail)->height;
                $dg[] = optional($stockDetail)->dg ? 'Y' : 'N';
            }
        @endphp

        <tr>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ \Carbon\Carbon::parse(optional($stockEntry)->arrival_date)->format('d/m/Y') }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ round($countDays) }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($stockEntry->stationName)->country }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($stockEntry->stationName)->station_code }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($stockFind)->stock_status == 'Quote Requested' ? 'Stock' : $stockFind->stock_status }}</td>
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($stockEntry->clientName)->name }}</td>--}}
                @if(!auth()->user()->hasRole('Agent'))
                    <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                        {{ optional($stockEntry->clientName)->name }}
                    </td>
                @endif
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($stockEntry->vesselName)->vessel_name }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($stockEntry->supplierName)->name }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($stockEntry)->vessel_po_no }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($stockEntry)->no_of_pieces }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($stockEntry)->total_weight }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $cw_air }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $cw_courier }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $cbm }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ implode(',',$dimension) }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($stockEntry)->transit_no }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ implode(',',$dg) }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($stockEntry->currencyName)->code }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ number_format((int)optional($stockEntry)->cargo_value,'2') }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($stockEntry)->stock_entry_no }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $manifest }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($stockEntry)->pickup_status ? 'Yes' : 'No' }}</td>
        </tr>
    @endforeach
    </tbody>

</table>
