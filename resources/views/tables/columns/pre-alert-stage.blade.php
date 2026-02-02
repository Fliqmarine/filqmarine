<div class="p-2">
    <?php
    $preAlert = \App\Models\PreAlert::find($getState());
    $stage2 = $preAlert->getMedia('stage2_pod');
    $emailAlert = \App\Models\EmailAlert::wherePreAlertId($preAlert->id)->first();
    ?>
        @if($preAlert->stage_status == \App\Enums\StageStatus::Stage1)
            @if($emailAlert and $preAlert->status != \App\Enums\StockEntryStatus::TRANSIT)

                <div class="avatar bg-light-success -p-50 m-0">
                    <div class="avatar-content">
                        <a data-bs-toggle="tooltip" data-bs-placement="top" title="Complete" wire:click='$emit("openModal", "pre-alert.stage1", {{ json_encode(["preAlertId" => $preAlert->id]) }})' style="color: #28c76f !important">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check font-medium-5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        </a>
                    </div>
                </div>
                <div class="avatar bg-light-danger -p-50 mb-0">
                    <div class="avatar-content">
                        <a data-bs-toggle="tooltip" data-bs-placement="top" title="Transfer"
                           wire:click='$emit("openModal", "pre-alert.transit", {{ json_encode(["preAlertId" => $preAlert->id]) }})' style="color: #ea5455 !important">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-truck font-medium-5"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                        </a>

                    </div>
                </div>
            @endif
        @endif
        @if($preAlert->stage_status == \App\Enums\StageStatus::Stage3)
            <div class="avatar bg-light-success -p-50 m-0">
                <div class="avatar-content">
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Move to Stage 4" wire:click='$emit("openModal", "pre-alert.stage3", {{ json_encode(["preAlertId" => $preAlert->id]) }})' style="color: #28c76f !important">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check font-medium-5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    </a>
                </div>
            </div>
        @endif
</div>
