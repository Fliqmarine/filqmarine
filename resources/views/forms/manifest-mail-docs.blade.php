<div class="p-2" style="display: flex;">
    <?php
    $manifest_revision = \App\Models\ManifestRevision::whereManifestId($this->manifest->id)->orderBy('id','desc')->first();
    $revision_doc = $manifest_revision->getMedia('manifest_revision');
    ?>
    <h2 style="margin-right: 20px">Documents: </h2>



    @if(!$revision_doc->isEmpty()  && $revision_doc[0]->getUrl() != "")

        <a href="{{ asset($revision_doc[0]->getUrl()) }}" target="_blank" class="form-control" style="display: flex;border: none;">
            <div class="col-md-6">
                <div class="display-field-label"><i class="icon-doc"></i> Manifest
                </div>
            </div>


        </a>
    @else
        -
    @endif
</div>
