
<div>
    {{ $this->table }}
    <br>
    <div class=" px-4 py-4">
        <div class="filament-modal-actions flex flex-wrap items-center gap-4">

            <button type="button" wire:click="$dispatch('closeModal')" class="filament-button inline-flex items-center justify-center py-1 gap-1 font-medium rounded-lg border transition-colors focus:outline-none focus:ring-offset-2 focus:ring-2 focus:ring-inset min-h-[2.25rem] px-4 text-sm text-gray-800 bg-white border-gray-300 hover:bg-gray-50 focus:ring-primary-600 focus:text-primary-600 focus:bg-primary-50 focus:border-primary-600 filament-page-modal-button-action" x-on:click="isOpen = false">


        <span class="flex items-center gap-1">
                            <span class="">
                    Close
                </span>
                    </span>

            </button>
        </div>
    </div>
</div>
