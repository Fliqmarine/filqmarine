<div style="height: 130vh; overflow:auto; width: 50vw;">
    <style>
        td {
            padding-top: 10px;
        }
    </style>

    <!-- Close Button -->
    <button wire:click="$dispatch('closeSlideover')" tabindex="-1" type="button" class="btn btn-danger absolute top-2 right-2 rtl:right-auto rtl:left-2"
            style="right: 30px; background: red; color: white; font-weight: bolder; font-size: 16px; padding: 2px 6px;">
        X Close
        <span class="sr-only">Close</span>
    </button>

    @php
        $manifest = \App\Models\Manifest::find($this->manifest_id);
        $airportCode = $manifest->quote->originAirport->airport_code ?? ' ';
        $country = $manifest->quote->originAirport->country_name ?? ' ';
        $departure = $airportCode.' ('.$country.')';
        $airportCode1 = $manifest->consigneeAirport->airport_code ?? ' ';
        $country1 = $manifest->consigneeAirport->country_name ?? ' ';
        $destination = $airportCode1.' ('.$country1.')';
        $preAlert = \App\Models\PreAlert::wherePreAlertCode($manifest->manifest_code)->first();
        $status = $manifest->status;
        $manifestRevision = \App\Models\ManifestRevision::whereManifestId($manifest->id)->orderBy('id','desc')->first();
        $manifestDocs = $manifestRevision->getMedia('manifest_revision');

        if($preAlert && $preAlert->stage_status == "Stage 3"){
            $status = "PreAlert Stage 3";
        }
        $invoices = $preAlert ? \App\Models\Invoice::where('temp_invoice_no', $preAlert->temp_inv_no)->first() : '';
        $combinedDocs = $invoices ? $invoices->getMedia('email_confirmation') : '';
        $pods = $preAlert ? $preAlert->getMedia('stage2_pod') : [];
        $awb_bills = $preAlert ? $preAlert->getMedia('awb_bill') : [];

        $stock = \App\Models\Stock::whereManifestId($manifest->id)->pluck('stock_id')->toArray();
        $piece = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $stock)->sum('pieces');
        $weight = \App\Models\StockEntryDetail::whereIn('stock_entry_id', $stock)->sum('weight');
        $vessel = $this->vessel_id ? \App\Models\ContactVessel::whereId($this->vessel_id)->first() : '';
        $stock_entries = \App\Models\StockEntry::whereIn('id', $stock)->get();
    @endphp

    <div class="filament-modal-header px-4 py-2 bg-gray-300">
        <h2 class="filament-modal-heading text-xl font-bold tracking-tight">
            Shipment Details{{ $this->vessel_id ? ' for '. optional($vessel)->vessel_name : '' }}
        </h2>
    </div>

    <div style="padding: 3%;">
        <table style="width: 100%;" id="example">
            <tr>
                <td class="table-cell"><b>Shipment No</b></td>
                <td class="table-cell"><b>Service</b></td>
            </tr>
            <tr>
                <td class="table-cell" style="border-top: #e8eaf6">{{ optional($manifest)->manifest_code }}</td>
                <td class="table-cell">{{ implode(',', $manifest->mode_of_arrival) }}</td>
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
                <td colspan="2" class="table-cell"><b>Consignee</b></td>
            </tr>
            <tr>
                <td colspan="2" class="table-cell">{!! '<p class="text-md tracking-tight text-black-900 dark:text-white">'. $manifest->consignee_details->name .'<br>'.
                mb_convert_encoding(optional($manifest->consignee_details)->address, "HTML-ENTITIES", 'UTF-8').'<br><br><b>Email Address: </b>'. $manifest->consignee_details->email .'<br><b>Phone: </b>'. $manifest->consignee_details->telephone_no .'</p>' !!}</td>
            </tr>
        </table>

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
                @if(empty($awb_bills) && empty($pods) && empty($combinedDocs) && empty($manifestDocs))
                    <p>No documents</p>
                @endif
                @if(empty($preAlert) && $manifestDocs)
                    <td class="table-cell">Manifest</td>
                    <td class="table-cell">
                        @foreach($manifestDocs as $manifestDoc)
                            <a href="{{ $manifestDoc->getUrl() }}" target="_blank" style="float:left"><svg height="36px" width="34px" version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 309.267 309.267"><g><path style="fill:#E2574C;" d="M38.658,0h164.23l87.049,86.711v203.227c0,10.679-8.659,19.329-19.329,19.329H38.658c-10.67,0-19.329-8.65-19.329-19.329V19.329C19.329,8.65,27.989,0,38.658,0z"></path></g></svg></a>
                        @endforeach
                    </td>
                @endif
                @if($awb_bills)
                    <tr>
                        <td class="table-cell">AWB</td>
                        <td class="table-cell">
                            @foreach($awb_bills as $awb_bill)
                                <a href="{{ $awb_bill->getUrl() }}" target="_blank" style="float:left"><svg height="36px" width="34px" version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 309.267 309.267"><g><path style="fill:#E2574C;" d="M38.658,0h164.23l87.049,86.711v203.227c0,10.679-8.659,19.329-19.329,19.329H38.658c-10.67,0-19.329-8.65-19.329-19.329V19.329C19.329,8.65,27.989,0,38.658,0z"></path></g></svg></a>
                            @endforeach
                        </td>
                    </tr>
                @endif
                @if($pods)
                    <tr>
                        <td class="table-cell">POD</td>
                        <td class="table-cell">
                            @foreach($pods as $pod)
                                <a href="{{ $pod->getUrl() }}" target="_blank" style="float:left"><svg height="36px" width="34px" version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 309.267 309.267"><g><path style="fill:#E2574C;" d="M38.658,0h164.23l87.049,86.711v203.227c0,10.679-8.659,19.329-19.329,19.329H38.658c-10.67,0-19.329-8.65-19.329-19.329V19.329C19.329,8.65,27.989,0,38.658,0z"></path></g></svg></a>
                            @endforeach
                        </td>
                    </tr>
                @endif
                @if($combinedDocs)
                    <tr>
                        <td class="table-cell">Documents</td>
                        <td class="table-cell">
                            @foreach($combinedDocs as $document)
                                <a href="{{ $document->getUrl() }}" target="_blank" style="float:left"><svg height="36px" width="34px" version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 309.267 309.267"><g><path style="fill:#E2574C;" d="M38.658,0h164.23l87.049,86.711v203.227c0,10.679-8.659,19.329-19.329,19.329H38.658c-10.67,0-19.329-8.65-19.329-19.329V19.329C19.329,8.65,27.989,0,38.658,0z"></path></g></svg></a>
                            @endforeach
                        </td>
                    </tr>
                @endif
            </table>
        </div>
    </div>
</div>
