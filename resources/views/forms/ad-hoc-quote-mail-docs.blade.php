<div class="p-2" style="display: flex;">
    <?php
        $adHocQuote =\App\Models\AdHocQuote::find($this->adHocQuote->id);
        $adHocQuote_doc = $adHocQuote->getMedia('adHocQuoteMedia');
    ?>
    <h2 style="margin-right: 20px">Documents: </h2>



    @if(!$adHocQuote_doc->isEmpty()  && $adHocQuote_doc[0]->getUrl() != "")

        <a href="{{ asset($adHocQuote_doc[0]->getUrl()) }}" target="_blank" class="form-control" style="display: flex;border: none;">
            <div class="col-md-6">
                <div class="display-field-label"><i class="icon-doc"></i> Ad Hoc Quote
                </div>
            </div>


        </a>
    @else
        -
    @endif
</div>
