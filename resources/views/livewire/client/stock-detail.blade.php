<div>
    <div style="height: 130vh;width: 50vw;overflow:auto;">
        <style>
            td {
                padding-top:10px;
            }
        </style>
        <button wire:click="$dispatch('closeSlideover')" tabindex="-1" type="button" class="btn btn-danger absolute top-2 right-2 rtl:right-auto rtl:left-2"
                style="right: 30px;
    background: red;
    color: white; font-weight: bolder; font-size: 16px;
    padding: 2px 6px;">
            X Close
            <span class="sr-only">
                            Close
                        </span>
        </button>

        @php
            $stock_id = $this->stock_id;
            $stock = \App\Models\Stock::find($stock_id);
            $stock_entry = \App\Models\StockEntry::find($stock->stock_id);
            $cbm = \App\Models\StockEntryDetail::where('stock_entry_id', $stock->stock_id)->sum('cbm');
            $dg_value = \App\Models\StockEntryDetail::whereStockEntryId($stock->stock_id)->whereDg('1')->first();
            $manifest = '';
            if($stock->manifest_id){
                $manifest = \App\Models\Manifest::find($stock->manifest_id);
            }

            $value = str_replace(',','',$stock_entry->cargo_value);
            $documents = $stock_entry ? $stock_entry->getMedia('stock_documents') : '';
        @endphp
        <div class="filament-modal-header px-4 py-2 bg-gray-300">
            <h2 class="filament-modal-heading text-xl font-bold tracking-tight">
                PO Details for {{ optional($stock->vessel)->vessel_name }}
            </h2>
        </div>
        <div style="padding: 3%">

            <table id="example" style="width: 100%;">
                <tr>
                    <td class="table-cell"><b>Arrival Date</b></td>
                    <td class="table-cell"><b>Location</b></td>
                </tr>
                <tr>
                    <td class="table-cell">{{ \Carbon\Carbon::parse($stock->stock->arrival_date)->format('d-m-Y') }}</td>
                    <td class="table-cell">{!! wordwrap(optional($stock->originStation)->station_detail,25,"<br>\n",TRUE) !!}</td>
                </tr>
                <tr>
                    <td class="table-cell"><b>Stock No</b></td>
                    <td class="table-cell"><b>Supplier</b></td>
                </tr>
                <tr>
                    <td class="table-cell">{{ optional($stock->stock)->stock_entry_no }}</td>
                    <td class="table-cell">{{ optional($stock->supplier)->name }}</td>
                </tr>
                <tr>
                    <td class="table-cell"><b>PO No</b></td>
                    <td class="table-cell"><b>Status</b></td>
                </tr>
                <tr>
                    <td class="table-cell">{!!  wordwrap($stock->vessel_po,25,"<br>\n",TRUE) !!}</td>
                    @if($stock->pre_alert_id)
                        @php
                            $stage_status = optional($stock->pre_alert)->stage_status;
                        @endphp
                        <td class="table-cell">{{ optional($stock)->status.' ( '.$stage_status.' )' }}</td>
                    @else
                        <td class="table-cell">{{ optional($stock)->status }}</td>
                    @endif
                </tr>
                <tr>
                    <td class="table-cell"><b>Pieces</b></td>
                    <td class="table-cell"><b>Weight</b></td>
                </tr>
                <tr>
                    <td class="table-cell">{{ optional($stock_entry)->no_of_pieces }}</td>
                    <td class="table-cell">{{ optional($stock_entry)->total_weight . ' Kgs' }}</td>
                </tr>
                <tr>
                    <td class="table-cell"><b>CBM</b></td>
                    <td class="table-cell"><b>Cargo Value</b></td>
                </tr>
                <tr>
                    <td class="table-cell">{{ $cbm }}</td>
                    <td class="table-cell">{{ $stock_entry ? number_format((int)$value,'2').' '.optional($stock_entry->currencyName)->code : '0.00' }}</td>
                </tr>
                <tr>
                    <td class="table-cell"><b>DG</b></td>

                    <td class="table-cell">@if($dg_value)
                            <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/ico/danger.svg'))) }}" class="bg-danger"
                                 style="width: 20px; padding: 5px; border-radius: 4px; margin-right: 5px">
                        @endif</td>
                </tr>
            </table>
            @if($documents)
                <br>
                <div class="space-y-2">
                    <div class="filament-modal-header bg-gray-300">
                        <h2 class="filament-modal-heading text-xl font-bold tracking-tight" style="padding: 2px 9px;">
                            Documents
                        </h2>
                    </div>
                    <div aria-hidden="true" class="filament-hr border-t"></div>
                    <br>
                    <table id="example">

                        @if(empty($documents))
                            <p>No documents </p>
                        @endif
                        @if($documents)
                            <tr>
                                <td class="table-cell">View Document</td>
                                <td class="table-cell">
                                    @forelse($documents as $document)
                                        <a href="{{ $document->getUrl() }}" target="_blank" style="float:left"><svg height="36px" width="34px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 309.267 309.267" xml:space="preserve" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <path style="fill:#E2574C;" d="M38.658,0h164.23l87.049,86.711v203.227c0,10.679-8.659,19.329-19.329,19.329H38.658 c-10.67,0-19.329-8.65-19.329-19.329V19.329C19.329,8.65,27.989,0,38.658,0z"></path> <path style="fill:#B53629;" d="M289.658,86.981h-67.372c-10.67,0-19.329-8.659-19.329-19.329V0.193L289.658,86.981z"></path> <path style="fill:#FFFFFF;" d="M217.434,146.544c3.238,0,4.823-2.822,4.823-5.557c0-2.832-1.653-5.567-4.823-5.567h-18.44 c-3.605,0-5.615,2.986-5.615,6.282v45.317c0,4.04,2.3,6.282,5.412,6.282c3.093,0,5.403-2.242,5.403-6.282v-12.438h11.153 c3.46,0,5.19-2.832,5.19-5.644c0-2.754-1.73-5.49-5.19-5.49h-11.153v-16.903C204.194,146.544,217.434,146.544,217.434,146.544z M155.107,135.42h-13.492c-3.663,0-6.263,2.513-6.263,6.243v45.395c0,4.629,3.74,6.079,6.417,6.079h14.159 c16.758,0,27.824-11.027,27.824-28.047C183.743,147.095,173.325,135.42,155.107,135.42z M155.755,181.946h-8.225v-35.334h7.413 c11.221,0,16.101,7.529,16.101,17.918C171.044,174.253,166.25,181.946,155.755,181.946z M106.33,135.42H92.964 c-3.779,0-5.886,2.493-5.886,6.282v45.317c0,4.04,2.416,6.282,5.663,6.282s5.663-2.242,5.663-6.282v-13.231h8.379 c10.341,0,18.875-7.326,18.875-19.107C125.659,143.152,117.425,135.42,106.33,135.42z M106.108,163.158h-7.703v-17.097h7.703 c4.755,0,7.78,3.711,7.78,8.553C113.878,159.447,110.863,163.158,106.108,163.158z"></path> </g> </g></svg></a>
                                    @empty
                                    @endforelse
                                </td>
                            </tr>
                        @endif
                    </table>
                </div>
            @endif
            <br>
            <div class="space-y-2">
                <div class="filament-modal-header  bg-gray-300">
                    <h2 class="filament-modal-heading text-xl font-bold tracking-tight" style="padding: 2px 9px;">
                        Location History
                    </h2>
                </div>
                <div aria-hidden="true" class="filament-hr border-t"></div>
                <br>
                <table>
                    @php
                        $stocks = \App\Models\Stock::whereId($stock_id)->get();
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
                    @endforeach
                </table>
            </div>
            <div class="space-y-2">
                <div class="filament-modal-header bg-gray-300">
                    <h2 class="filament-modal-heading text-xl font-bold tracking-tight" style="padding: 2px 9px;">
                        Stock Details
                    </h2>
                </div>
                <div aria-hidden="true" class="filament-hr border-t"></div>
                <br>
                <table id="example" class="display nowrap" style="width:100%">
                    <thead style="background-color: #014bb2; color: white;">

                    <tr>
                        <th class="table-head">Dimension (L X W X H)</th>
                        <th class="table-head">CBM</th>
                        <th class="table-head">No of packages</th>
                        <th class="table-head">Weight</th>
                    </tr>
                    </thead>

                    <tbody>

                    @forelse($stock_entry->stockDetails as $stockDetail)
                        <tr>
                            <td class="table-cell">{{ $stockDetail->length.' X '.$stockDetail->width.' X '.$stockDetail->height }}</td>
                            <td class="table-cell">{{ $stockDetail->cbm }}</td>
                            <td class="table-cell">{{ $stockDetail->pieces }}</td>
                            <td class="table-cell">{{ $stockDetail->weight.' Kgs' }}</td>
                        </tr>

                    @empty
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <style>
        #example {
            border-collapse: collapse;
            width: 100%;
        }

        .table-head, .table-cell {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .table-head {
            background-color: #014bb2;
            color: white;
        }
    </style>

</div>
