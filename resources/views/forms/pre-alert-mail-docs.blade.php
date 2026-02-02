<div class="p-2" style="display: flex;">
    <?php
    $pre_alert_revision = \App\Models\PreAlertRevision::wherePreAlertId($this->preAlert->id)->orderBy('id','desc')->first();
    $advice_doc = $pre_alert_revision ? $pre_alert_revision->getMedia('pre_alert_advice') : [];
    $shipping_doc = $pre_alert_revision ? $pre_alert_revision->getMedia('pre_alert_shipping') : [];
    $awb_doc = $this->preAlert->getMedia('awb_bill');
    ?>
    <h2 style="margin-right: 20px">Documents: </h2>


    @if(isset($advice_doc[0])  && $advice_doc[0]->getUrl() != "")
        <a href="{{ asset($advice_doc[0]->getUrl()) }}" target="_blank" style="display: flex">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
        Transit Details
        </a>
    @endif

    @if(isset($shipping_doc[0])  && $shipping_doc[0]->getUrl() != "")
        <a href="{{ asset($shipping_doc[0]->getUrl()) }}" target="_blank" style="display: flex; margin-left: 20px">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>

            Shipping Invoice
        </a>
    @endif

    @if(isset($awb_doc[0])  && $awb_doc[0]->getUrl() != "")
        <a href="{{ asset($awb_doc[0]->getUrl()) }}" target="_blank" style="display: flex; margin-left: 20px">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>

            AWB
        </a>
    @endif
</div>
