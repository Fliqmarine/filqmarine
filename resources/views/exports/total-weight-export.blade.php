<table>
    <thead>
    <tr>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; vertical-align: middle; border-collapse: collapse; border: 1px solid black;">
            STATION
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            NAME
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            TOTAL PKGs
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            WEIGHT (Kgs)
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            WEIGHT (TONs)
        </th>
    </tr>
    </thead>

    <tbody>
    @foreach($station_details as $station_detail)

        @php
            $pieces = \App\Models\StockEntry::whereStationCode($station_detail->origin_station_id)->sum('no_of_pieces');
            $weight = round(\App\Models\StockEntry::whereStationCode($station_detail->origin_station_id)->sum('total_weight'), 2);
            $weightTon = round(\App\Models\StockEntry::whereStationCode($station_detail->origin_station_id)->sum('total_weight') / 1000, 2);
        @endphp

        <tr>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($station_detail->originStation)->station_code }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($station_detail->client)->name }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $pieces }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $weight .' Kgs' }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $weightTon.' Tons' }}</td>
        </tr>
    @endforeach
    </tbody>

</table>
