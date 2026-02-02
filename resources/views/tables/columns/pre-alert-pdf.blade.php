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
        echo '<div class="p-2" style="display: flex">';

        $pre_alert_revision = \App\Models\PreAlertRevision::wherePreAlertId($prealert_single->id)->orderBy('id', 'desc')->first();
        $advice_doc = $pre_alert_revision ? $pre_alert_revision->getMedia('pre_alert_advice') : [];
        $shipping_doc = $pre_alert_revision ? $pre_alert_revision->getMedia('pre_alert_shipping') : [];
        ?>
    @if(isset($advice_doc[0])  && $advice_doc[0]->getUrl() != "")
        <a href="{{ asset($advice_doc[0]->getUrl()) }}" target="_blank" x-tooltip.raw="Pre Advise Document">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 class="feather feather-file-text">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
                <polyline points="10 9 9 9 8 9"></polyline>
            </svg>
        </a>
        <br>
    @endif

    @if(isset($shipping_doc[0])  && $shipping_doc[0]->getUrl() != "")
        <a href="{{ asset($shipping_doc[0]->getUrl()) }}" target="_blank" x-tooltip.raw="Shipping Invoice">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 class="feather feather-file-text">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
                <polyline points="10 9 9 9 8 9"></polyline>
            </svg>
        </a>
        <br>
    @endif
        <?php
        echo '</div>';
            echo '<hr>';
    }

    } else {
        echo '<div class="p-2" style="display: flex">';

        $pre_alert_revision = \App\Models\PreAlertRevision::wherePreAlertId($preAlert->id)->orderBy('id', 'desc')->first();
        $advice_doc = $pre_alert_revision ? $pre_alert_revision->getMedia('pre_alert_advice') : [];
        $shipping_doc = $pre_alert_revision ? $pre_alert_revision->getMedia('pre_alert_shipping') : [];
        ?>
    @if(isset($advice_doc[0])  && $advice_doc[0]->getUrl() != "")
        <a href="{{ asset($advice_doc[0]->getUrl()) }}" target="_blank" x-tooltip.raw="Pre Advise Document">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 class="feather feather-file-text">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
                <polyline points="10 9 9 9 8 9"></polyline>
            </svg>
        </a>
        <br>
    @endif

    @if(isset($shipping_doc[0])  && $shipping_doc[0]->getUrl() != "")
        <a href="{{ asset($shipping_doc[0]->getUrl()) }}" target="_blank" x-tooltip.raw="Shipping Invoice">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 class="feather feather-file-text">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
                <polyline points="10 9 9 9 8 9"></polyline>
            </svg>
        </a>
        <br>
    @endif
        <?php
            echo '</div>';
    }
    ?>

