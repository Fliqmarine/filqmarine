<?php
$manifest = \App\Models\Manifest::find($getState());
$client = \App\Models\ContactList::whereId($manifest->client_id)->first();
$manifest_revision = \App\Models\ManifestRevision::whereManifestId($manifest->id)->orderBy('id','desc')->first();
$revision_doc = $manifest_revision ? $manifest_revision->getMedia('manifest_revision') : [];
$mail_status = \App\Models\EmailAlert::whereManifestId($manifest->id)->first();
?>
<div class="p-2">
    @if($manifest->status != \App\Enums\ManifestStatus::PreAlertCreated)

        @if(auth()->user()->can('Update Manifest'))
        <a class=""  data-bs-placement="top" title="Edit Manifest"
           wire:click='$emit("openModal", "manifest.edit", {{ json_encode(["manifestId" => $manifest->id]) }})'>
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

            @if(auth()->user()->can('Cancel Manifest'))
        <a class=""  data-bs-placement="top" title="Cancel Manifest"
           wire:click="$dispatch('openModal', { component: 'manifest.delete', arguments: {{ json_encode(["manifestId" => $manifest->id]) }} })">
            <div class="avatar avatar-status bg-light-primary">
                                    <span class="avatar-content">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                                    </span>
            </div>
        </a>
            @endif
    @endif

    <a class=""  data-bs-toggle="modal"
       data-bs-target="#add-new-popup" onclick="rightPopup(this.href);return false;"  data-bs-placement="top" title="Revised Manifest"
       href="{{ route('manifests.showRevisedDetail', [$manifest->id]) }}" >
        <div class="avatar avatar-status bg-light-primary">
                                    <span class="avatar-content">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"></line><line x1="8" y1="12" x2="21" y2="12"></line><line x1="8" y1="18" x2="21" y2="18"></line><line x1="3" y1="6" x2="3.01" y2="6"></line><line x1="3" y1="12" x2="3.01" y2="12"></line><line x1="3" y1="18" x2="3.01" y2="18"></line></svg>                                    </span>
        </div>
    </a>
    <?php
    $preAlert = \App\Models\PreAlert::whereManifestId($manifest->id)->first();
    ?>

    @if(!$preAlert and $mail_status)
            @if(auth()->user()->can('Create PreAlert'))
        <a     onclick="Livewire.dispatch('openModal', {component: 'pre-alert.create', arguments: {{ json_encode(["manifestId" => $manifest->id]) }} })"  data-bs-placement="top" title="Create PreAlert" class="btn btn-sm btn-primary btn-icon  waves-effect waves-float waves-light ">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-info"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
        </a>
            @endif
    @elseif(!$mail_status)

            @if(auth()->user()->can('Manifest Email'))
        <a class="me-1" href="{{ route('manifests.manifestSendMail', [$manifest->id]) }}"    data-bs-toggle="modal"
           data-bs-target="#add-new-popup" onclick="rightPopup(this.href);return false;"  data-bs-placement="top" title="Send Mail" >
            <div class="avatar avatar-status bg-light-primary">
                                    <span class="avatar-content">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-send avatar-icon"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                                    </span>
            </div>
        </a>
            @endif
    @else
    @endif
</div>
