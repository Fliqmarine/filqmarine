<div style="height: 130vh;overflow:auto;">
    <style>
        td {
            padding-top:10px;
        }
        .slideover-ui-panel{
            width:50vw!important;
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
            $manifest = \App\Models\Manifest::find($this->manifest_id);
                $airportCode = $manifest->quote->originAirport->airport_code ?? ' ';
                $country = $manifest->quote->originAirport->country_name ?? ' ';
                $departure = $airportCode.' ('.$country.')';
                $airportCode1 = $manifest->consigneeAirport->airport_code ?? ' ';
                $country1 = $manifest->consigneeAirport->country_name ?? ' ';
                $destination = $airportCode1.' ('.$country1.')';
                $vessels = \App\Helpers\Helper::getVesselName($manifest->vessel_id);
                $preAlert = \App\Models\PreAlert::wherePreAlertCode($manifest->manifest_code)->first();
                $status = $manifest->status;
                $manifestRevision = \App\Models\ManifestRevision::whereManifestId($manifest->id)->orderBy('id','desc')->first();
                $manifestDocs = $manifestRevision->getMedia('manifest_revision');

                if($preAlert && $preAlert->stage_status == "Stage 3"){
                    $status = "PreAlert Stage 3";
                }
                $invoices = $preAlert ? \App\Models\Invoice::where('temp_invoice_no',$preAlert->temp_inv_no)->first() : '';
                $combinedDocs = $invoices ? $invoices->getFirstMediaUrl('email_confirmation') : '';
//                if(count($invoices) > 0){
//                    foreach($invoices as $invoice){
//                      $getInvoice = \App\Models\Invoice::find($invoice);
//                      $combinedDocs[] = $getInvoice ? $getInvoice->getFirstMediaUrl('combined_docs') : '';
//                    }
//                }
                $awb_bills = $preAlert ? $preAlert->getMedia('awb_bill') : [];
                $pods = $preAlert ? $preAlert->getMedia('stage2_pod') : [];

          $stock = \App\Models\Stock::whereManifestId($manifest->id)->pluck('stock_id')->toArray();
          $piece = \App\Models\StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('pieces');
          $weight = \App\Models\StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('weight');
          $vessel = $this->vessel_id ? \App\Models\ContactVessel::whereId($this->vessel_id)->first() : '';
          $stock_entries = \App\Models\StockEntry::whereIn('id',$stock)->get();

    @endphp
    <div class="filament-modal-header px-4 py-2 bg-gray-300">
        <h2 class="filament-modal-heading text-xl font-bold tracking-tight">
            Shipment Details{{ $this->vessel_id ? ' for '. optional($vessel)->vessel_name : '' }}
        </h2>
    </div>
    <div style="padding: 3%;">

        <table style="width: 100%;"  id="example">
            <tr>
                <td class="table-cell"><b>Shipment No</b></td>
                <td class="table-cell"><b>Service</b></td>
            </tr>
            <tr>
                <td class="table-cell" style="border-top: #e8eaf6">{{ optional($manifest)->manifest_code }}</td>
                <td class="table-cell">{{ implode(',',$manifest->mode_of_arrival) }}</td>
            </tr>
            <tr>
                <td class="table-cell"><b>Manifest No</b></td>
                <td class="table-cell"><b>Freight Reference</b></td>
            </tr>
            <tr>
                <td class="table-cell">{{ optional($manifest)->manifest_code }}</td>
                <td class="table-cell">{{ optional($manifest->prealert)->pre_alert_number }}</td>
            </tr>
            <tr>
                <td class="table-cell"><b>Origin</b></td>
                <td class="table-cell"><b>Destination</b></td>
            </tr>
            <tr>
                <td class="table-cell">{{ $departure }}</td>
                <td class="table-cell">{{ $destination }}</td>
            </tr>
            <tr>
                <td class="table-cell"><b>Pieces</b></td>
                <td class="table-cell"><b>Weight</b></td>
            </tr>
            <tr>
                <td class="table-cell">{{ $piece }}</td>
                <td class="table-cell">{{ $weight . ' Kgs' }}</td>
            </tr>
            <tr>
                <td class="table-cell"><b>ETA</b></td>
                <td class="table-cell"><b>ETD</b></td>
            </tr>
            <tr>
                <td class="table-cell">{{ $preAlert ? \Carbon\Carbon::parse($preAlert->pre_alert_eta)->format('d-m-Y') : \Carbon\Carbon::parse($manifest->activation)->format('d-m-Y') }}</td>
                <td class="table-cell">{{ $preAlert ? \Carbon\Carbon::parse($preAlert->pre_alert_etd)->format('d-m-Y') : \Carbon\Carbon::parse($manifest->deadline)->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <td class="table-cell"><b>Vessel</b></td>
                <td class="table-cell">{{ $vessels }}</td>
            </tr>
            <tr>
                <td colspan="2"  class="table-cell"><b>Consignee</b></td>

            </tr>
            <tr>

                <td colspan="2"  class="table-cell">{!! '<p class="text-md tracking-tight text-black-900 dark:text-white">'. $manifest->consignee_details->name .'<br>'.
                    optional($manifest->consignee_details)->address.'<br><br><b>Email Address: </b>'. $manifest->consignee_details->email .'<br><b>Phone: </b>'. $manifest->consignee_details->telephone_no .'</p>' !!}</td>
            </tr>
        </table>
        <br>
        <div class="space-y-2">
            <div class="filament-modal-header  bg-gray-300">
                <h2 class="filament-modal-heading text-xl font-bold tracking-tight" style="padding: 2px 9px;">
                    Documents
                </h2>
            </div>
            <div aria-hidden="true" class="filament-hr border-t"></div>
            <br>
            <table  id="example">
                @if(empty($awb_bills) && empty($pods) && empty($combinedDocs) && empty($manifestDocs))
                    <p>No documents </p>
                @endif

                @if(empty($preAlert) && $manifestDocs)
                        <td class="table-cell">Manifest</td>
                        <td class="table-cell">
                            @forelse($manifestDocs as $manifestDoc)
                                <a href="{{ $manifestDoc->getUrl() }}" target="_blank" style="float:left"><svg height="36px" width="34px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 309.267 309.267" xml:space="preserve" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <path style="fill:#E2574C;" d="M38.658,0h164.23l87.049,86.711v203.227c0,10.679-8.659,19.329-19.329,19.329H38.658 c-10.67,0-19.329-8.65-19.329-19.329V19.329C19.329,8.65,27.989,0,38.658,0z"></path> <path style="fill:#B53629;" d="M289.658,86.981h-67.372c-10.67,0-19.329-8.659-19.329-19.329V0.193L289.658,86.981z"></path> <path style="fill:#FFFFFF;" d="M217.434,146.544c3.238,0,4.823-2.822,4.823-5.557c0-2.832-1.653-5.567-4.823-5.567h-18.44 c-3.605,0-5.615,2.986-5.615,6.282v45.317c0,4.04,2.3,6.282,5.412,6.282c3.093,0,5.403-2.242,5.403-6.282v-12.438h11.153 c3.46,0,5.19-2.832,5.19-5.644c0-2.754-1.73-5.49-5.19-5.49h-11.153v-16.903C204.194,146.544,217.434,146.544,217.434,146.544z M155.107,135.42h-13.492c-3.663,0-6.263,2.513-6.263,6.243v45.395c0,4.629,3.74,6.079,6.417,6.079h14.159 c16.758,0,27.824-11.027,27.824-28.047C183.743,147.095,173.325,135.42,155.107,135.42z M155.755,181.946h-8.225v-35.334h7.413 c11.221,0,16.101,7.529,16.101,17.918C171.044,174.253,166.25,181.946,155.755,181.946z M106.33,135.42H92.964 c-3.779,0-5.886,2.493-5.886,6.282v45.317c0,4.04,2.416,6.282,5.663,6.282s5.663-2.242,5.663-6.282v-13.231h8.379 c10.341,0,18.875-7.326,18.875-19.107C125.659,143.152,117.425,135.42,106.33,135.42z M106.108,163.158h-7.703v-17.097h7.703 c4.755,0,7.78,3.711,7.78,8.553C113.878,159.447,110.863,163.158,106.108,163.158z"></path> </g> </g></svg></a>
                            @empty
                                <br>
                            @endforelse
                        </td>
                    @endif
                @if($awb_bills)
                <tr>
                    <td class="table-cell">AWB</td>
                    <td class="table-cell">
                        @forelse($awb_bills as $key => $awb_bill)
                            <a href="{{ $awb_bill->getUrl() }}" target="_blank" style="float:left"><svg height="36px" width="34px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 309.267 309.267" xml:space="preserve" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <path style="fill:#E2574C;" d="M38.658,0h164.23l87.049,86.711v203.227c0,10.679-8.659,19.329-19.329,19.329H38.658 c-10.67,0-19.329-8.65-19.329-19.329V19.329C19.329,8.65,27.989,0,38.658,0z"></path> <path style="fill:#B53629;" d="M289.658,86.981h-67.372c-10.67,0-19.329-8.659-19.329-19.329V0.193L289.658,86.981z"></path> <path style="fill:#FFFFFF;" d="M217.434,146.544c3.238,0,4.823-2.822,4.823-5.557c0-2.832-1.653-5.567-4.823-5.567h-18.44 c-3.605,0-5.615,2.986-5.615,6.282v45.317c0,4.04,2.3,6.282,5.412,6.282c3.093,0,5.403-2.242,5.403-6.282v-12.438h11.153 c3.46,0,5.19-2.832,5.19-5.644c0-2.754-1.73-5.49-5.19-5.49h-11.153v-16.903C204.194,146.544,217.434,146.544,217.434,146.544z M155.107,135.42h-13.492c-3.663,0-6.263,2.513-6.263,6.243v45.395c0,4.629,3.74,6.079,6.417,6.079h14.159 c16.758,0,27.824-11.027,27.824-28.047C183.743,147.095,173.325,135.42,155.107,135.42z M155.755,181.946h-8.225v-35.334h7.413 c11.221,0,16.101,7.529,16.101,17.918C171.044,174.253,166.25,181.946,155.755,181.946z M106.33,135.42H92.964 c-3.779,0-5.886,2.493-5.886,6.282v45.317c0,4.04,2.416,6.282,5.663,6.282s5.663-2.242,5.663-6.282v-13.231h8.379 c10.341,0,18.875-7.326,18.875-19.107C125.659,143.152,117.425,135.42,106.33,135.42z M106.108,163.158h-7.703v-17.097h7.703 c4.755,0,7.78,3.711,7.78,8.553C113.878,159.447,110.863,163.158,106.108,163.158z"></path> </g> </g></svg></a>

                        @empty
                            <br>
                        @endforelse
                    </td>
                    @endif

                @if($pods && $preAlert && $preAlert->hasMedia('stage2_pod'))
                    <td class="table-cell">POD</td>
                    <td class="table-cell">
                        @forelse($pods as $pod)
                            <a href="{{ $pod->getUrl() }}" target="_blank" style="float:left"><svg height="36px" width="34px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 309.267 309.267" xml:space="preserve" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <path style="fill:#E2574C;" d="M38.658,0h164.23l87.049,86.711v203.227c0,10.679-8.659,19.329-19.329,19.329H38.658 c-10.67,0-19.329-8.65-19.329-19.329V19.329C19.329,8.65,27.989,0,38.658,0z"></path> <path style="fill:#B53629;" d="M289.658,86.981h-67.372c-10.67,0-19.329-8.659-19.329-19.329V0.193L289.658,86.981z"></path> <path style="fill:#FFFFFF;" d="M217.434,146.544c3.238,0,4.823-2.822,4.823-5.557c0-2.832-1.653-5.567-4.823-5.567h-18.44 c-3.605,0-5.615,2.986-5.615,6.282v45.317c0,4.04,2.3,6.282,5.412,6.282c3.093,0,5.403-2.242,5.403-6.282v-12.438h11.153 c3.46,0,5.19-2.832,5.19-5.644c0-2.754-1.73-5.49-5.19-5.49h-11.153v-16.903C204.194,146.544,217.434,146.544,217.434,146.544z M155.107,135.42h-13.492c-3.663,0-6.263,2.513-6.263,6.243v45.395c0,4.629,3.74,6.079,6.417,6.079h14.159 c16.758,0,27.824-11.027,27.824-28.047C183.743,147.095,173.325,135.42,155.107,135.42z M155.755,181.946h-8.225v-35.334h7.413 c11.221,0,16.101,7.529,16.101,17.918C171.044,174.253,166.25,181.946,155.755,181.946z M106.33,135.42H92.964 c-3.779,0-5.886,2.493-5.886,6.282v45.317c0,4.04,2.416,6.282,5.663,6.282s5.663-2.242,5.663-6.282v-13.231h8.379 c10.341,0,18.875-7.326,18.875-19.107C125.659,143.152,117.425,135.42,106.33,135.42z M106.108,163.158h-7.703v-17.097h7.703 c4.755,0,7.78,3.711,7.78,8.553C113.878,159.447,110.863,163.158,106.108,163.158z"></path> </g> </g></svg></a>
                        @empty
                            <br>
                        @endforelse
                    </td>
                    @endif
                @if($combinedDocs && $invoices && $invoices->temp_invoice_no)
                    <td class="table-cell">Combined Docs</td>
                    <td class="table-cell">
                                <a href="{{ route('combined-docs',[$invoices->temp_invoice_no]) }}" target="_blank" style="float:left"><svg height="36px" width="34px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 309.267 309.267" xml:space="preserve" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <path style="fill:#E2574C;" d="M38.658,0h164.23l87.049,86.711v203.227c0,10.679-8.659,19.329-19.329,19.329H38.658 c-10.67,0-19.329-8.65-19.329-19.329V19.329C19.329,8.65,27.989,0,38.658,0z"></path> <path style="fill:#B53629;" d="M289.658,86.981h-67.372c-10.67,0-19.329-8.659-19.329-19.329V0.193L289.658,86.981z"></path> <path style="fill:#FFFFFF;" d="M217.434,146.544c3.238,0,4.823-2.822,4.823-5.557c0-2.832-1.653-5.567-4.823-5.567h-18.44 c-3.605,0-5.615,2.986-5.615,6.282v45.317c0,4.04,2.3,6.282,5.412,6.282c3.093,0,5.403-2.242,5.403-6.282v-12.438h11.153 c3.46,0,5.19-2.832,5.19-5.644c0-2.754-1.73-5.49-5.19-5.49h-11.153v-16.903C204.194,146.544,217.434,146.544,217.434,146.544z M155.107,135.42h-13.492c-3.663,0-6.263,2.513-6.263,6.243v45.395c0,4.629,3.74,6.079,6.417,6.079h14.159 c16.758,0,27.824-11.027,27.824-28.047C183.743,147.095,173.325,135.42,155.107,135.42z M155.755,181.946h-8.225v-35.334h7.413 c11.221,0,16.101,7.529,16.101,17.918C171.044,174.253,166.25,181.946,155.755,181.946z M106.33,135.42H92.964 c-3.779,0-5.886,2.493-5.886,6.282v45.317c0,4.04,2.416,6.282,5.663,6.282s5.663-2.242,5.663-6.282v-13.231h8.379 c10.341,0,18.875-7.326,18.875-19.107C125.659,143.152,117.425,135.42,106.33,135.42z M106.108,163.158h-7.703v-17.097h7.703 c4.755,0,7.78,3.711,7.78,8.553C113.878,159.447,110.863,163.158,106.108,163.158z"></path> </g> </g></svg></a>
                    </td>
                    @endif
                </tr>
            </table>
        </div>

            @php($stock_entries)
            <br>
            <div class="space-y-2 ">
                <div class="filament-modal-header bg-gray-300">
                    <h2 class="filament-modal-heading text-xl font-bold tracking-tight" style="padding: 2px 9px;">
                        Purchase Orders
                    </h2>
                </div>
                <div aria-hidden="true" class="filament-hr border-t"></div>
                <br>
{{--                <table  style="width: 100%;">--}}
{{--                    @forelse($stock_entries as $stock_entry)--}}

{{--                        <?php--}}
{{--                            $dimension = [];--}}
{{--                            $cbm = \App\Models\StockEntryDetail::whereStockEntryId($stock_entry)->sum('cbm');--}}
{{--                            $value = str_replace(',','',$stock_entry->cargo_value);--}}
{{--                            $cargoValue = number_format((int)$value,'2');--}}
{{--                            foreach($stock_entry->stockDetails as $stockDetail){--}}
{{--                                $dimension[] = $stockDetail->length.' X '.$stockDetail->width.' X '.$stockDetail->height;--}}
{{--                            }--}}

{{--                            ?>--}}
{{--                    <tr>--}}
{{--                        <td><b>Stock Id</b></td>--}}
{{--                        <td><b>Supplier</b></td>--}}
{{--                    </tr>--}}
{{--                    <tr>--}}
{{--                        <td>{{ optional($stock_entry)->stock_entry_no }}</td>--}}
{{--                        <td>{{ optional($stock_entry->supplierName)->name }}</td>--}}
{{--                    </tr>--}}
{{--                    <tr>--}}
{{--                        <td><b>PO No</b></td>--}}
{{--                        <td><b>Cargo Value</b></td>--}}
{{--                    </tr>--}}
{{--                    <tr>--}}
{{--                        <td>{!!  wordwrap($stock_entry->vessel_po,25,"<br>\n",TRUE) !!}</td>--}}
{{--                        <td>{{ $cargoValue.' '. $stock_entry->currencyName->code }}</td>--}}
{{--                    </tr>--}}
{{--                    <tr>--}}
{{--                        <td><b>Pieces</b></td>--}}
{{--                        <td><b>Weight</b></td>--}}
{{--                    </tr>--}}
{{--                    <tr>--}}
{{--                        <td>{{ optional($stock_entry)->no_of_pieces }}</td>--}}
{{--                        <td>{{ optional($stock_entry)->total_weight }}</td>--}}
{{--                    </tr>--}}
{{--                    <tr>--}}
{{--                        <td><b>Dimension (L X W X H)</b></td>--}}
{{--                        <td><b>CBM</b></td>--}}
{{--                    </tr>--}}
{{--                    <tr>--}}
{{--                        <td>{!! implode('<br>',$dimension) !!}</td>--}}
{{--                        <td>{{ $cbm }}</td>--}}
{{--                    </tr>--}}
{{--                        @empty--}}
{{--                    @endforelse--}}
{{--                </table>--}}


                <table id="example" class="display nowrap" style="width:100%">
                    <thead style="background-color: #014bb2; color: white;">
                    <tr>
                        <th class="table-head">Stock Id</th>
                        <th class="table-head">Supplier</th>
                        <th class="table-head">PO No</th>
                        <th class="table-head">Cargo Value</th>
                        <th class="table-head">Pieces</th>
                        <th class="table-head">Weight</th>
                        <th class="table-head">Dimension(l*h*w)</th>
                        <th class="table-head">Cbm</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($stock_entries as $stock_entry)
                            <?php
                            $dimension = [];
                            $cbm = \App\Models\StockEntryDetail::whereStockEntryId($stock_entry->id)->sum('cbm');
                            $value = str_replace(',','',$stock_entry->cargo_value);
                            $cargoValue = number_format((int)$value,'2');
                            foreach($stock_entry->stockDetails as $stockDetail){
                                $dimension[] = $stockDetail->length.' X '.$stockDetail->width.' X '.$stockDetail->height;
                            }
                            ?>
                        <tr>
                            <td class="table-cell">{{ optional($stock_entry)->stock_entry_no }}</td>
                            <td class="table-cell">{{ optional($stock_entry->supplierName)->name }}</td>
                            <td class="table-cell">{!!  wordwrap($stock_entry->vessel_po_no,25,"<br>\n",TRUE) !!}</td>
                            <td class="table-cell">{{ $cargoValue.' '. $stock_entry->currencyName->code }}</td>
                            <td class="table-cell">{{ optional($stock_entry)->no_of_pieces }}</td>
                            <td class="table-cell">{{ optional($stock_entry)->total_weight }}</td>
                            <td class="table-cell">{!! implode('<br>',$dimension) !!}</td>
                            <td class="table-cell">{{ $cbm }}</td>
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
