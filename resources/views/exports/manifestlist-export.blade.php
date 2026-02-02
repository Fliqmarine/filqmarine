<table>
    <thead>
    <tr>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; vertical-align: middle; border-collapse: collapse; border: 1px solid black;">
            DATE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            QUOTE NO
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            MANIFEST NO
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            STATUS
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            CLIENT
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            VESSEL
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            MODE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            AWB
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            ORIGIN
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            DESTINATION
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            TOTAL PKGs
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            WEIGHT (Kgs)
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            KEY ACCOUNT MANAGER
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            SHIPPER DETAILS
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            CONSIGNEE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            ACTIVATION
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            DEADLINE
        </th>
    </tr>
    </thead>

    <tbody>
    @foreach($manifests as $manifest)

        @php
                    $adHocQuote = '';
                    $stock = \App\Models\Stock::whereManifestId($manifest->id)->pluck('stock_id')->toArray();
                    $stock_ids = \App\Models\ManifestDetail::whereManifestId($manifest->id)->pluck('stock_entry_id')->toArray();
                    $stocks = array_unique($stock_ids);
                    $package = \App\Models\StockEntryDetail::whereIn('stock_entry_id',$stocks)->sum('pieces');
                    $weight = \App\Models\StockEntryDetail::whereIn('stock_entry_id',$stocks)->sum('weight');
                    $user = \App\Models\User::find($manifest->created_by);
                    if($manifest->quote && $manifest->quote->quote_ref){
                        $adHocQuote = \App\Models\AdHocQuote::whereLinkRefNo($manifest->quote->quote_ref)->first();
                    }

                    $status = optional($manifest)->status;
                    $preAlert = \App\Models\PreAlert::wherePreAlertCode($manifest->manifest_code)->first();
                    if($preAlert && $preAlert->stage_status == "Stage 3"){
                      $status = "PreAlert Stage 3";
                    }

                    $stationCode = \App\Models\ContactList::whereId($manifest->station_code)->first();

        @endphp

        <tr>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($manifest->status == \App\Enums\ManifestStatus::PreAlertStage3 and $preAlert->is_mail > 0) background-color: green;@endif">{{ \Carbon\Carbon::parse(optional($manifest)->created_at)->format('d/m/Y') }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($manifest->status == \App\Enums\ManifestStatus::PreAlertStage3 and $preAlert->is_mail > 0) background-color: green;@endif">{{ $adHocQuote ? optional($adHocQuote)->quote_ref : optional($manifest->quote)->quote_ref }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($manifest->status == \App\Enums\ManifestStatus::PreAlertStage3 and $preAlert->is_mail > 0) background-color: green;@endif">{{ optional($manifest)->manifest_code }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($manifest->status == \App\Enums\ManifestStatus::PreAlertStage3 and $preAlert->is_mail > 0) background-color: green;@endif">{{ $status }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($manifest->status == \App\Enums\ManifestStatus::PreAlertStage3 and $preAlert->is_mail > 0) background-color: green;@endif">{{ optional($manifest->client)->name  }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($manifest->status == \App\Enums\ManifestStatus::PreAlertStage3 and $preAlert->is_mail > 0) background-color: green;@endif">{{ \App\Helpers\Helper::getVesselName($manifest->vessel_id) }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($manifest->status == \App\Enums\ManifestStatus::PreAlertStage3 and $preAlert->is_mail > 0) background-color: green;@endif">{{ implode(',',$manifest->mode_of_arrival) }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($manifest->status == \App\Enums\ManifestStatus::PreAlertStage3 and $preAlert->is_mail > 0) background-color: green;@endif">{{ $preAlert?->pre_alert_number ?? '-' }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($manifest->status == \App\Enums\ManifestStatus::PreAlertStage3 and $preAlert->is_mail > 0) background-color: green;@endif">{{ $manifest->quote ? optional($manifest->quote->originAirport)->airport_name_code : ' ' }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($manifest->status == \App\Enums\ManifestStatus::PreAlertStage3 and $preAlert->is_mail > 0) background-color: green;@endif">{{ optional($manifest->consigneeAirport)->airport_name_code  }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($manifest->status == \App\Enums\ManifestStatus::PreAlertStage3 and $preAlert->is_mail > 0) background-color: green;@endif">{{ $package }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($manifest->status == \App\Enums\ManifestStatus::PreAlertStage3 and $preAlert->is_mail > 0) background-color: green;@endif">{{ $weight }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($manifest->status == \App\Enums\ManifestStatus::PreAlertStage3 and $preAlert->is_mail > 0) background-color: green;@endif">{{ optional($user)->name }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($manifest->status == \App\Enums\ManifestStatus::PreAlertStage3 and $preAlert->is_mail > 0) background-color: green;@endif">{{ $stationCode->name ?? '-' }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($manifest->status == \App\Enums\ManifestStatus::PreAlertStage3 and $preAlert->is_mail > 0) background-color: green;@endif">{{ optional($manifest->consignee_details)->name }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($manifest->status == \App\Enums\ManifestStatus::PreAlertStage3 and $preAlert->is_mail > 0) background-color: green;@endif">{{ \Carbon\Carbon::parse($manifest->activation)->format('d-m-Y') }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($manifest->status == \App\Enums\ManifestStatus::PreAlertStage3 and $preAlert->is_mail > 0) background-color: green;@endif">{{ \Carbon\Carbon::parse($manifest->deadline)->format('d-m-Y') }}</td>
        </tr>
    @endforeach
    </tbody>

</table>
