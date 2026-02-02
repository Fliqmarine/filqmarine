<table>
    <thead>
    <tr>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; vertical-align: middle; border-collapse: collapse; border: 1px solid black;">
            DATE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            STAGE
        </th>
        @if($stage == 'Stage 4')
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            STATUS
        </th>
        @endif
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            MANIFEST NO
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
            ORIGIN
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            DESTINATION
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            TOTAL PACKAGES
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            TOTAL WEIGHT
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            KEY ACCOUNT MANAGER
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            CONSIGNEE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            AWB NO
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            CARRIER/AIRLINE DETAILS
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            ETD
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            ETA
        </th>

        @if($stage == 'Stage 3')
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            IS MAIL SEND
        </th>
            @endif
    </tr>
    </thead>

    <tbody>
    @foreach($jobs as $job)


        @php
            $stock = \App\Models\Stock::whereManifestId($job->manifest->id)->pluck('stock_id')->toArray();
            $package = \App\Models\StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('pieces');
            $weight = \App\Models\StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('weight');
            $user = \App\Models\User::find($job->created_by);
            $subInvoice = \App\Models\SubInvoice::whereManifestId($job->manifest_id)->first();
        @endphp
        <tr>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($job->stage_status == 'Stage 3' and $job->is_mail > 0) background-color: green;@endif">{{ \Carbon\Carbon::parse(optional($job)->created_at)->format('d/m/Y') }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($job->stage_status == 'Stage 3' and $job->is_mail > 0) background-color: green;@endif">{{ optional($job)->stage_status }}</td>
                @if(optional($job)->stage_status == 'Stage 4')
                    <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $subInvoice ? optional($subInvoice->mainInvoice)->status : 'Pending for Invoice' }}</td>
                @endif
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($job->stage_status == 'Stage 3' and $job->is_mail > 0) background-color: green;@endif">{{ optional($job->manifest)->manifest_code }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($job->stage_status == 'Stage 3' and $job->is_mail > 0) background-color: green;@endif">{{ optional($job->client)->name  }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($job->stage_status == 'Stage 3' and $job->is_mail > 0) background-color: green;@endif">{{ \App\Helpers\Helper::getVesselName($job->manifest->vessel_id) }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($job->stage_status == 'Stage 3' and $job->is_mail > 0) background-color: green;@endif">{{ implode(',',$job->manifest->mode_of_arrival) }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($job->stage_status == 'Stage 3' and $job->is_mail > 0) background-color: green;@endif">{{ optional(optional($job->manifest->quote)->originAirport)->airport_name_code }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($job->stage_status == 'Stage 3' and $job->is_mail > 0) background-color: green;@endif">{{ optional($job->manifest->consigneeAirport)->airport_name_code }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($job->stage_status == 'Stage 3' and $job->is_mail > 0) background-color: green;@endif">{{ $package }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($job->stage_status == 'Stage 3' and $job->is_mail > 0) background-color: green;@endif">{{ $weight }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($job->stage_status == 'Stage 3' and $job->is_mail > 0) background-color: green;@endif">{{ optional($user)->name }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($job->stage_status == 'Stage 3' and $job->is_mail > 0) background-color: green;@endif">{{ optional($job->manifest->consignee_details)->name }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($job->stage_status == 'Stage 3' and $job->is_mail > 0) background-color: green;@endif">{{ optional($job)->pre_alert_number }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($job->stage_status == 'Stage 3' and $job->is_mail > 0) background-color: green;@endif">{{ optional($job)->pre_alert_name }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($job->stage_status == 'Stage 3' and $job->is_mail > 0) background-color: green;@endif">{{ \Carbon\Carbon::parse($job->pre_alert_etd)->format('d-m-Y') }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($job->stage_status == 'Stage 3' and $job->is_mail > 0) background-color: green;@endif">{{ \Carbon\Carbon::parse($job->pre_alert_eta)->format('d-m-Y') }}</td>

            @if(optional($job)->stage_status == 'Stage 3')
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;@if($job->stage_status == 'Stage 3' and $job->is_mail > 0) background-color: green;@endif">{{ $job->is_mail ? 'Y' : 'N' }}</td>
                @endif
        </tr>
    @endforeach
    </tbody>

</table>
