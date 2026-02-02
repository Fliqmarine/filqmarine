<div style="min-height: 50vh">
    <button wire:click="$dispatch('closeModal')" tabindex="-1" type="button" class="absolute top-2 right-2 rtl:right-auto rtl:left-2">
        <svg title="__('filament-support::components/modal.actions.close.label')" x-on:click="isOpen = false" tabindex="-1" class="filament-modal-close-button h-4 w-4 cursor-pointer text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
        </svg>
        <span class="sr-only">
                            Close
                        </span>
    </button>
    <form class="form" wire:submit.prevent="submit" >

        <div class="filament-modal-header px-4 py-2">
            <h2 class="filament-modal-heading text-xl font-bold tracking-tight">
                Invoice # {{ $this->vendorInvoice->vendor_invoice }}
            </h2>
        </div>
        <div aria-hidden="true" class="filament-hr border-t"></div>
        <br>
        @if($this->balance_amount > 0)
            <div style="padding: 20px">
                {{ $this->form }}
            </div>


            <div class=" px-4 py-4">
                <div class="filament-modal-actions flex flex-wrap items-center gap-4">
                    @if(!$editSubmit)
                        <x-filament::button wire:click="submit">Submit</x-filament::button>
                    @endif
                    @if($editSubmit)
                        <x-filament::button wire:click="submitEdit">Update</x-filament::button>
                    @endif
                </div>
            </div>
        @endif
        <br>

{{--        <div class="filament-modal-header px-4 py-2">--}}
{{--            {{ $this->table }}--}}
{{--        </div>--}}
        <div class=" px-4 py-4">
        </div>
    </form>
</div>

