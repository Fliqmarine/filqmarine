<div>
    @php
    $stock_id = $getRecord()->stock_id;
    $stock = \App\Models\Stock::find($getRecord()->id);
    $stock_entry = \App\Models\StockEntry::find($stock_id);
    $manifest = '';
    if($getRecord()->manifest_id){
        $manifest = \App\Models\Manifest::find($getRecord()->manifest_id);
    }
//    $value = str_replace(',','',$stock_entry->cargo_value);
    $value = str_replace(',', '', (optional($stock_entry)->cargo_value ?? 0));

    $documents = $stock_entry->getMedia('stock_documents');
    $images = $stock_entry->getMedia('stock_images');

    $manifestVessel = \App\Models\ManifestDetail::where('stock_entry_id', $stock_entry->id)->first();

    $preAlertMedia = collect();

    if ($manifestVessel && $manifestVessel->manifest_id) {

        $preAlert = \App\Models\PreAlert::where('manifest_id', $manifestVessel->manifest_id)->first();

        if ($preAlert) {
            $preAlertMedia = $preAlert->getMedia('awb_bill');
        }
    }

    @endphp

    <table style="width: 100%;">
        <tr>
            <td><b>PO No</b></td>
            <td><b>Stock No</b></td>
        </tr>
        <tr>
            <td>{!! wordwrap($stock->vessel_po,25,"<br>\n",TRUE) !!}</td>
            <td>{{ optional($stock->stock)->stock_entry_no }}</td>
        </tr>
        <tr>
            <td><b>Supplier</b></td>
            <td><b>Arrival Date</b></td>
        </tr>
        <tr>
            <td>{{ optional($stock->supplier)->name }}</td>
            @php
                $arrivalDate = optional(optional($stock)->stock)->arrival_date;
            @endphp
{{--            <td>{{ \Carbon\Carbon::parse($stock->stock->arrival_date)->format('d-m-Y') }}</td>--}}
            <td>{{ $arrivalDate ? \Carbon\Carbon::parse($arrivalDate)->format('d-m-Y') : '-' }}</td>
        </tr>
        <tr>
            <td><b>Location</b></td>
            <td><b>First Entry</b></td>
        </tr>
        <tr>
            <td>{!! wordwrap(optional($stock->originStation)->station_detail,25,"<br>\n",TRUE) !!}</td>
            <td>{{ optional($stock->originStation)->station_country_detail }}</td>
        </tr>
        <tr>
            <td><b>Cargo Value</b></td>
            <td><b>Current Status</b></td>
        </tr>
        <tr>
            <td>{{ number_format((int)$value,'2').' '.optional($stock_entry->currencyName)->code }}</td>
            @if($stock->pre_alert_id)
                @php
                $stage_status = optional($stock->pre_alert)->stage_status;
                @endphp
                <td>{{ optional($stock)->status.' ( '.$stage_status.' )' }}</td>
            @else
                <td>{{ optional($stock)->status }}</td>
            @endif
        </tr>
        <tr>
            <td><b>No of Packages</b></td>
            <td><b>Total Weight</b></td>
        </tr>
        <tr>
            <td>{{ optional($stock_entry)->no_of_pieces }}</td>
            <td>{{ optional($stock_entry)->total_weight . ' Kgs' }}</td>
        </tr>
    </table>
    <br>
    <div class="space-y-2">
        <div class="filament-modal-header ">
            <h2 class="filament-modal-heading text-xl font-bold tracking-tight">
                Documents
            </h2>
        </div>
        <div aria-hidden="true" class="filament-hr border-t"></div>
        <br>
        <table>
            <tr>
                <td>View Document</td>
                <td>
                    @forelse($documents as $document)
                    <a href="{{ $document->getUrl() }}" target="_blank" style="float: left;"><svg height="36px" width="34px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 309.267 309.267" xml:space="preserve" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <path style="fill:#E2574C;" d="M38.658,0h164.23l87.049,86.711v203.227c0,10.679-8.659,19.329-19.329,19.329H38.658 c-10.67,0-19.329-8.65-19.329-19.329V19.329C19.329,8.65,27.989,0,38.658,0z"></path> <path style="fill:#B53629;" d="M289.658,86.981h-67.372c-10.67,0-19.329-8.659-19.329-19.329V0.193L289.658,86.981z"></path> <path style="fill:#FFFFFF;" d="M217.434,146.544c3.238,0,4.823-2.822,4.823-5.557c0-2.832-1.653-5.567-4.823-5.567h-18.44 c-3.605,0-5.615,2.986-5.615,6.282v45.317c0,4.04,2.3,6.282,5.412,6.282c3.093,0,5.403-2.242,5.403-6.282v-12.438h11.153 c3.46,0,5.19-2.832,5.19-5.644c0-2.754-1.73-5.49-5.19-5.49h-11.153v-16.903C204.194,146.544,217.434,146.544,217.434,146.544z M155.107,135.42h-13.492c-3.663,0-6.263,2.513-6.263,6.243v45.395c0,4.629,3.74,6.079,6.417,6.079h14.159 c16.758,0,27.824-11.027,27.824-28.047C183.743,147.095,173.325,135.42,155.107,135.42z M155.755,181.946h-8.225v-35.334h7.413 c11.221,0,16.101,7.529,16.101,17.918C171.044,174.253,166.25,181.946,155.755,181.946z M106.33,135.42H92.964 c-3.779,0-5.886,2.493-5.886,6.282v45.317c0,4.04,2.416,6.282,5.663,6.282s5.663-2.242,5.663-6.282v-13.231h8.379 c10.341,0,18.875-7.326,18.875-19.107C125.659,143.152,117.425,135.42,106.33,135.42z M106.108,163.158h-7.703v-17.097h7.703 c4.755,0,7.78,3.711,7.78,8.553C113.878,159.447,110.863,163.158,106.108,163.158z"></path> </g> </g></svg></a>
                    @empty
                    @endforelse
                </td>
            </tr><br><br>
            <tr>
                <td>View Image</td>
                <td>
                    @forelse($images as $image)
                    <a href="{{ $image->getUrl() }}" target="_blank" style="float: left;"><svg height="36px" width="34px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 309.267 309.267" xml:space="preserve" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <path style="fill:#E2574C;" d="M38.658,0h164.23l87.049,86.711v203.227c0,10.679-8.659,19.329-19.329,19.329H38.658 c-10.67,0-19.329-8.65-19.329-19.329V19.329C19.329,8.65,27.989,0,38.658,0z"></path> <path style="fill:#B53629;" d="M289.658,86.981h-67.372c-10.67,0-19.329-8.659-19.329-19.329V0.193L289.658,86.981z"></path> <path style="fill:#FFFFFF;" d="M217.434,146.544c3.238,0,4.823-2.822,4.823-5.557c0-2.832-1.653-5.567-4.823-5.567h-18.44 c-3.605,0-5.615,2.986-5.615,6.282v45.317c0,4.04,2.3,6.282,5.412,6.282c3.093,0,5.403-2.242,5.403-6.282v-12.438h11.153 c3.46,0,5.19-2.832,5.19-5.644c0-2.754-1.73-5.49-5.19-5.49h-11.153v-16.903C204.194,146.544,217.434,146.544,217.434,146.544z M155.107,135.42h-13.492c-3.663,0-6.263,2.513-6.263,6.243v45.395c0,4.629,3.74,6.079,6.417,6.079h14.159 c16.758,0,27.824-11.027,27.824-28.047C183.743,147.095,173.325,135.42,155.107,135.42z M155.755,181.946h-8.225v-35.334h7.413 c11.221,0,16.101,7.529,16.101,17.918C171.044,174.253,166.25,181.946,155.755,181.946z M106.33,135.42H92.964 c-3.779,0-5.886,2.493-5.886,6.282v45.317c0,4.04,2.416,6.282,5.663,6.282s5.663-2.242,5.663-6.282v-13.231h8.379 c10.341,0,18.875-7.326,18.875-19.107C125.659,143.152,117.425,135.42,106.33,135.42z M106.108,163.158h-7.703v-17.097h7.703 c4.755,0,7.78,3.711,7.78,8.553C113.878,159.447,110.863,163.158,106.108,163.158z"></path> </g> </g></svg></a>
                    @empty
                    @endforelse
                </td>
            </tr><br><br>
            <tr>
                <td>POD</td>
                <td>
                    @forelse($preAlertMedia as $media)
                    <a href="{{ $media->getUrl() }}" target="_blank" style="float: left;"><svg height="36px" width="34px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 309.267 309.267" xml:space="preserve" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <path style="fill:#E2574C;" d="M38.658,0h164.23l87.049,86.711v203.227c0,10.679-8.659,19.329-19.329,19.329H38.658 c-10.67,0-19.329-8.65-19.329-19.329V19.329C19.329,8.65,27.989,0,38.658,0z"></path> <path style="fill:#B53629;" d="M289.658,86.981h-67.372c-10.67,0-19.329-8.659-19.329-19.329V0.193L289.658,86.981z"></path> <path style="fill:#FFFFFF;" d="M217.434,146.544c3.238,0,4.823-2.822,4.823-5.557c0-2.832-1.653-5.567-4.823-5.567h-18.44 c-3.605,0-5.615,2.986-5.615,6.282v45.317c0,4.04,2.3,6.282,5.412,6.282c3.093,0,5.403-2.242,5.403-6.282v-12.438h11.153 c3.46,0,5.19-2.832,5.19-5.644c0-2.754-1.73-5.49-5.19-5.49h-11.153v-16.903C204.194,146.544,217.434,146.544,217.434,146.544z M155.107,135.42h-13.492c-3.663,0-6.263,2.513-6.263,6.243v45.395c0,4.629,3.74,6.079,6.417,6.079h14.159 c16.758,0,27.824-11.027,27.824-28.047C183.743,147.095,173.325,135.42,155.107,135.42z M155.755,181.946h-8.225v-35.334h7.413 c11.221,0,16.101,7.529,16.101,17.918C171.044,174.253,166.25,181.946,155.755,181.946z M106.33,135.42H92.964 c-3.779,0-5.886,2.493-5.886,6.282v45.317c0,4.04,2.416,6.282,5.663,6.282s5.663-2.242,5.663-6.282v-13.231h8.379 c10.341,0,18.875-7.326,18.875-19.107C125.659,143.152,117.425,135.42,106.33,135.42z M106.108,163.158h-7.703v-17.097h7.703 c4.755,0,7.78,3.711,7.78,8.553C113.878,159.447,110.863,163.158,106.108,163.158z"></path> </g> </g></svg></a>
                    @empty
                    @endforelse
                </td>
            </tr>
        </table>
    </div>
    <br>
    <div class="space-y-2">
        <div class="filament-modal-header ">
            <h2 class="filament-modal-heading text-xl font-bold tracking-tight">
                Location History
            </h2>
        </div>
        <div aria-hidden="true" class="filament-hr border-t"></div>
        <br>
        <table>
            @php
                $stocks = \App\Models\Stock::whereStockId($stock_id)->get();
            @endphp
            @foreach($stocks as $key => $value)
                @php
                    $manifests = $value->manifest_id;
                    $prealerts = $value->pre_alert_id;
                @endphp
            @if($key != 0)

                    <p style="margin-left: 47%;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 20 20"><path fill="currentColor" fill-rule="evenodd" d="M16.707 10.293a1 1 0 0 1 0 1.414l-6 6a1 1 0 0 1-1.414 0l-6-6a1 1 0 1 1 1.414-1.414L9 14.586V3a1 1 0 0 1 2 0v11.586l4.293-4.293a1 1 0 0 1 1.414 0Z" clip-rule="evenodd"/></svg>
                    </p>
                @endif
                <p style="text-align: center">
                    <b>Location: </b> {{ optional($value->originStation)->station_detail }} <br>
                    <b>Arrival Date: </b> {{ \Carbon\Carbon::parse($value->arrival_date)->format('d-m-Y') }} <br>
                    @if($manifests)
                        <b>Shipment No: </b> {{ $value->manifest->manifest_code ?? '' }} <br>
                    @endif
                    @if($prealerts)
                        <b>Freight Reference: </b> {{ $value->pre_alert->pre_alert_number ? $value->pre_alert->pre_alert_number : $value->pre_alert->pre_alert_number_2 }} <br>
                    @endif
                </p>
                @if($loop->last)

                    <p style="margin-left: 47%;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 20 20"><path fill="currentColor" fill-rule="evenodd" d="M16.707 10.293a1 1 0 0 1 0 1.414l-6 6a1 1 0 0 1-1.414 0l-6-6a1 1 0 1 1 1.414-1.414L9 14.586V3a1 1 0 0 1 2 0v11.586l4.293-4.293a1 1 0 0 1 1.414 0Z" clip-rule="evenodd"/></svg>
                    </p>
                    <p style="text-align: center">
                        <b>{{ optional($value)->status }}</b>( {{ optional($value)->status !== 'Stock Created' ? optional($value->destinationStation)->city : optional($value->originStation)->city  }} ) <br>
                    </p>
                @endif
            @endforeach
        </table>
    </div>

    @forelse($stock_entry->stockDetails as $stockDetail)
        @php($stockDetail)
        <br>
        <div class="space-y-2">
            <div class="filament-modal-header ">
                <h2 class="filament-modal-heading text-xl font-bold tracking-tight">
                    Item {{ $loop->iteration }}
                </h2>
            </div>
            <div aria-hidden="true" class="filament-hr border-t"></div>
            <br>
            <table  style="width: 100%;">

                <tr>
                    <td><b>Dimension (L X W X H)</b></td>
                    <td><b>CBM</b></td>
                </tr>
                <tr>
                    <td>{{ $stockDetail->length.' X '.$stockDetail->width.' X '.$stockDetail->height }}</td>
                    <td>{{ $stockDetail->cbm }}</td>
                </tr>

                <tr>
                    <td><b>No of packages</b></td>
                    <td><b>Weight</b></td>
                </tr>
                <tr>
                    <td>{{ $stockDetail->pieces }}</td>
                    <td>{{ $stockDetail->weight.' Kgs' }}</td>
                </tr>
            </table>
        </div>
        @empty
    @endforelse

</div>
