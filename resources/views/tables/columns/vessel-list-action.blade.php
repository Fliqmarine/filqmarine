<div class="p-2">
    <?php
    $vessel = \App\Models\ContactVessel::find($getState());
    ?>

        <div class="dropdown">
            <a class="" onclick="Livewire.dispatch('openModal', {component: 'vessel-list.view', arguments: {{ json_encode(["vesselId" => $vessel->id]) }} })">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
            </a>

            @if(auth()->user()->can('Update Vessel List'))
            <a  href="#" wire:click='$emit("openModal", "vessel-list.edit", {{ json_encode(["vesselId" => $vessel->id]) }})'>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>

            </a>
            @endif
        </div>


</div>
