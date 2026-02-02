    <?php
    $preAlert = $getRecord();

    if (($preAlert->stage_status == \App\Enums\StageStatus::Stage3 and $this->stage == \App\Enums\StageStatus::Stage3) or ($preAlert->stage_status == \App\Enums\StageStatus::Stage4 and $this->stage == \App\Enums\StageStatus::Stage4)){

        if ($preAlert->stage_status == \App\Enums\StageStatus::Stage3) {
            $prealerts = \App\Models\PreAlert::whereTempInvNo($preAlert->temp_inv_no)->whereStageStatus(\App\Enums\StageStatus::Stage3)->get();
        }
        if ($preAlert->stage_status == \App\Enums\StageStatus::Stage4) {
            $prealerts = \App\Models\PreAlert::whereTempInvNo($preAlert->temp_inv_no)->whereStageStatus(\App\Enums\StageStatus::Stage4)->get();
        }

    foreach ($prealerts as $prealert_single){
        ?>
    <div class="filament-tables-actions-container flex items-center gap-1 justify-end">

    <button title="Revised Pre Alert" type="button" class="filament-icon-button flex items-center justify-center rounded-full relative hover:bg-gray-500/5 focus:outline-none text-primary-500 focus:bg-primary-500 w-12 h-12 filament-tables-icon-button-action -my-2" wire:click='$emit("openModal", "pre-alert.revised", {{ json_encode(["preAlertId" => $prealert_single->id]) }})' dusk="filament.tables.action.revised_pre_alert">
                    <span class="sr-only">
                Revised Pre Alert
            </span>

        <svg wire:loading.remove.delay="1" wire:target="mountTableAction('revised_pre_alert', '{{ $prealert_single->id }}')" class="filament-icon-button-icon w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
        </svg>
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="animate-spin filament-icon-button-icon w-6 h-6" wire:loading.delay="wire:loading.delay" wire:target="mountTableAction('revised_pre_alert', '{{ $prealert_single->id }}')">
            <path opacity="0.2" fill-rule="evenodd" clip-rule="evenodd" d="M12 19C15.866 19 19 15.866 19 12C19 8.13401 15.866 5 12 5C8.13401 5 5 8.13401 5 12C5 15.866 8.13401 19 12 19ZM12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" fill="currentColor"></path>
            <path d="M2 12C2 6.47715 6.47715 2 12 2V5C8.13401 5 5 8.13401 5 12H2Z" fill="currentColor"></path>
        </svg>

    </button>
{{--        @if($preAlert->stage_status == \App\Enums\StageStatus::Stage3)--}}
{{--    <button title="Move back to Stage1" type="button" class="filament-icon-button flex items-center justify-center rounded-full relative hover:bg-gray-500/5 focus:outline-none text-danger-500 focus:bg-danger-500/10 w-12 h-12 filament-tables-icon-button-action -my-2" wire:click="mountTableAction('move_back_to_stage1', '{{ $prealert_single->id }}')" dusk="filament.tables.action.move_back_to_stage1">--}}
{{--                    <span class="sr-only">--}}
{{--                Move back to Stage1--}}
{{--            </span>--}}

{{--        <svg wire:loading.remove.delay="1" wire:target="mountTableAction('move_back_to_stage1', '{{ $prealert_single->id }}')" class="filament-icon-button-icon w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">--}}
{{--            <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>--}}
{{--        </svg>--}}
{{--        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="animate-spin filament-icon-button-icon w-6 h-6" wire:loading.delay="wire:loading.delay" wire:target="mountTableAction('move_back_to_stage1', '{{ $prealert_single->id }}')">--}}
{{--            <path opacity="0.2" fill-rule="evenodd" clip-rule="evenodd" d="M12 19C15.866 19 19 15.866 19 12C19 8.13401 15.866 5 12 5C8.13401 5 5 8.13401 5 12C5 15.866 8.13401 19 12 19ZM12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" fill="currentColor"></path>--}}
{{--            <path d="M2 12C2 6.47715 6.47715 2 12 2V5C8.13401 5 5 8.13401 5 12H2Z" fill="currentColor"></path>--}}
{{--        </svg>--}}

{{--    </button>--}}
{{--        @endif--}}
    </div>

    <?php
        echo '<hr>';

    }

    }

    ?>

