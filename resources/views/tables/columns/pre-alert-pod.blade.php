<div class="p-2" style="display: flex">
    <?php
    $preAlert = $getRecord();
    $stage2 = $preAlert->getMedia('stage2_pod');
    $documents = $preAlert->getMedia('stage2_pod');
    ?>
        @if(!$stage2->isEmpty()  && $stage2[0]->getUrl() != "")
            <div class="column-action d-flex align-items-center">
                @foreach($documents as $document)
                <a href="{{ $document->getUrl() }}"  x-tooltip.raw="POD" target="_blank">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                </a>
                @endforeach
            </div>
        @else
            @if($preAlert->stage_status == \App\Enums\StageStatus::Stage2 && (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager')))
                <a x-tooltip.raw="POD" title="Upload POD" wire:click='$emit("openModal", "pre-alert.pod-upload", {{ json_encode(["preAlertId" => $preAlert->id]) }})' style="color: #28c76f !important">

                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-upload font-medium-3 text-danger me-50"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>

                </a>
        @endif
        @endif
</div>
