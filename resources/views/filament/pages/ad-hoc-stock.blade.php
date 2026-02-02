<x-filament::page>
    <form class="form" wire:submit.prevent="submit">

        {{ $this->form }}

        <div class=" px-4 py-4">
            <div class="filament-modal-actions flex flex-wrap items-center gap-4">
                <x-filament::button wire:click="submit">Submit</x-filament::button>

            </div>
        </div>

    </form>
</x-filament::page>
