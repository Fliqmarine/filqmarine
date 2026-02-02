<div class="p-2">
    <?php
    $pre_alert = \App\Models\PreAlert::find($getState());
    $emailAlert = \App\Models\EmailAlert::wherePreAlertId($pre_alert->id)->first();
    $stockPreAlert = \App\Models\Stock::wherePreAlertId($pre_alert->id)->first();
    ?>

            @if($pre_alert->stage_status == \App\Enums\StageStatus::Stage1)

                @if($pre_alert->status != \App\Enums\StockEntryStatus::TRANSIT)

            @if(auth()->user()->can('Update PreAlert'))
                    <a class="" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit PreAlert"
                       wire:click='$emit("openModal", "pre-alert.edit", {{ json_encode(["preAlertId" => $pre_alert->id]) }})'>
                        <div class="avatar avatar-status bg-light-primary">
                                    <span class="avatar-content">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                    </span>
                        </div>
                    </a>
            @endif

                @if(auth()->user()->can('Cancel PreAlert'))
                    <a class="" data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel PreAlert"
                       wire:click="$dispatch('openModal', { component: 'pre-alert.delete', arguments: {{ json_encode(["preAlertId" => $pre_alert->id]) }} })">
                        <div class="avatar avatar-status bg-light-primary">
                                    <span class="avatar-content">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                                    </span>
                        </div>
                    </a>
                @endif

                    @if(!$emailAlert)
                    @if(auth()->user()->can('PreAlert Email'))
                        <a class="me-1" href="{{ route('pre-alerts.preAlertSendMail', [$pre_alert->id]) }}"    data-bs-toggle="modal"
                           data-bs-target="#add-new-popup" onclick="rightPopup(this.href);return false;"  data-bs-placement="top" title="Send Mail" >
                            <div class="avatar avatar-status bg-light-primary">
                                    <span class="avatar-content">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-send avatar-icon"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                                    </span>
                            </div>
                        </a>
                    @endif
                    @endif
                @endif

                @if($pre_alert->status == \App\Enums\StockEntryStatus::TRANSIT)

                    <a class="" data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel Transit"
                       wire:click="$dispatch('openModal', { component: 'pre-alert.transit-cancel', arguments: {{ json_encode(["preAlertId" => $pre_alert->id]) }} })">
                        <div class="avatar avatar-status bg-light-primary">
                                    <span class="avatar-content">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                                    </span>
                        </div>
                    </a>

                @endif

            @endif
            @if($pre_alert->stage_status == \App\Enums\StageStatus::Stage2)


                @if($pre_alert->status == \App\Enums\StockEntryStatus::TRANSIT)

                    <a class="" data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel Transit"
                       wire:click="$dispatch('openModal', { component: 'pre-alert.transit-cancel', arguments: {{ json_encode(["preAlertId" => $pre_alert->id]) }} })">
                        <div class="avatar avatar-status bg-light-primary">
                                    <span class="avatar-content">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                                    </span>
                        </div>
                    </a>

                @endif

                @if($stockPreAlert->status == \App\Enums\StockStatus::CustomClearance)

                    <a class="" data-bs-toggle="tooltip" data-bs-placement="top" title="Custom Clearance"
                       wire:click="$dispatch('openModal', { component: 'pre-alert.custom-clearance-status', arguments: {{ json_encode(["preAlertId" => $pre_alert->id]) }} })">
                        <div class="avatar avatar-status bg-light-primary">
                                    <span class="avatar-content">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check font-medium-5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    </span>
                        </div>
                    </a>

                @endif

                @if($stockPreAlert->status == \App\Enums\StockStatus::Received)

                    <a class="" data-bs-toggle="tooltip" data-bs-placement="top" title="Stock Received"
                       wire:click="$dispatch('openModal', { component: 'pre-alert.received-status', arguments: {{ json_encode(["preAlertId" => $pre_alert->id]) }} })">
                        <div class="avatar avatar-status bg-light-primary">
                                    <span class="avatar-content">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check font-medium-5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    </span>
                        </div>
                    </a>

                @endif
            @endif
            @if($pre_alert->stage_status == \App\Enums\StageStatus::Stage4)
                <a class=""
                   data-bs-toggle="modal"
                   data-bs-target="#add-new-popup" onclick="rightPopup(this.href);return false;"  data-bs-placement="top" title="View Vendor Details"
                   href="{{ route('pre-alerts.showVendorDetail', [$pre_alert->id]) }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                </a>
            @endif


            <a class=""  data-bs-toggle="modal"
               data-bs-target="#add-new-popup" onclick="rightPopup(this.href);return false;"  data-bs-placement="top" title="Revised Manifest"
               href="{{ route('pre-alerts.showRevisedDetail', [$pre_alert->id]) }}" >
                <div class="avatar avatar-status bg-light-primary">
                                    <span class="avatar-content">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"></line><line x1="8" y1="12" x2="21" y2="12"></line><line x1="8" y1="18" x2="21" y2="18"></line><line x1="3" y1="6" x2="3.01" y2="6"></line><line x1="3" y1="12" x2="3.01" y2="12"></line><line x1="3" y1="18" x2="3.01" y2="18"></line></svg>                                    </span>
                </div>
            </a>



</div>
