<div style="min-height: 400px">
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
                Receipt
            </h2>
        </div>
        <div aria-hidden="true" class="filament-hr border-t"></div>
        <div class="block max-w-md p-6 bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700 " style="margin-left:19px; margin-top: 6px">

            <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                {{ optional($this->client)->name }}</h5>
            <p class="font-normal text-gray-700 dark:text-gray-400">
                {{ optional($this->client)->address }}<br>
                {{ optional($this->client)->telephone_no }} | {{ optional($this->client)->email }}
            </p>
        </div>
        <br>
{{--        @if($this->balance_amount > 0)--}}
{{--            <div style="padding: 20px">--}}
{{--                {{ $this->form }}--}}
{{--            </div>--}}



{{--            <div class=" px-4 py-4">--}}
{{--                <div class="filament-modal-actions flex flex-wrap items-center gap-4">--}}
{{--                    <x-filament::button wire:click="submit">Submit</x-filament::button>--}}


{{--                </div>--}}
{{--            </div>--}}
{{--            <br>--}}
{{--        @endif--}}
        <div class="filament-modal-header px-4 py-2">
            {{ $this->table }}
        </div>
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
    </form>
</div>

