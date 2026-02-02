<div class="p-2">
    <?php
    $manifest = \App\Models\Manifest::find($getState());
    ?>

    @if(auth()->user()->can('Manifest Remainder'))
        <a  href="{{ route('manifests.sendRemainder', [$manifest->id]) }}"    data-bs-toggle="modal"
            data-bs-target="#add-new-popup" onclick="rightPopup(this.href);return false;"  data-bs-placement="top" title="Send Remainder" class="btn btn-icon rounded-circle btn-gradient-danger "><svg data-v-9a6e255c="" xmlns="http://www.w3.org/2000/svg" width="14px" height="14px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-circle"><path data-v-9a6e255c="" d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline data-v-9a6e255c="" points="22 4 12 14.01 9 11.01"></polyline></svg></a>
    @endif
</div>
