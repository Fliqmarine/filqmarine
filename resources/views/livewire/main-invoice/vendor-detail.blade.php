<div style="min-height: 500px">
    <button wire:click="$dispatch('closeModal')" tabindex="-1" type="button"
            class="absolute top-2 right-2 rtl:right-auto rtl:left-2">
        <svg title="__('filament-support::components/modal.actions.close.label')" x-on:click="isOpen = false"
             tabindex="-1" class="filament-modal-close-button h-4 w-4 cursor-pointer text-gray-400"
             xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd"
                  d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                  clip-rule="evenodd"></path>
        </svg>
        <span class="sr-only">
                            Close
                        </span>
    </button>

    <div class="filament-modal-header px-4 py-2">
        <h2 class="filament-modal-heading text-xl font-bold tracking-tight">
            Invoice Vendor Detail - {{ $this->main_invoice_no }}
        </h2>
    </div>
    <div aria-hidden="true" class="filament-hr border-t"></div>

    <div style="padding: 20px">
        {{ $this->table }}
    </div>
    <div class="flex flex-col float-right" style="margin-left: 77%">
        <div class="overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 sm:px-6 lg:px-8">
                <div class="overflow-hidden">
                    <table class="min-w-full border text-center text-sm font-light dark:border-neutral-500">
                        <tbody>
                        <tr class="border-b dark:border-neutral-500">
                            <td class="whitespace-nowrap px-6 py-4 font-medium">
                                Total Price
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">{{ number_format($this->price,'2') }} USD</td>
                        </tr>
                        @if($this->creditAmount > 0 )
                        <tr class="border-b dark:border-neutral-500">
                            <td class="whitespace-nowrap px-6 py-4 font-medium">
                                Total Credit
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">{{ number_format($this->creditAmount,'2') }} USD</td>
                        </tr>
                        @endif
                        <tr class="border-b dark:border-neutral-500">
                            <td class="whitespace-nowrap px-6 py-4 font-medium">
                                Total Cost
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">{{ number_format($this->cost,'2') }} USD</td>
                        </tr>
                        <tr class="border-b dark:border-neutral-500">
                            <td class="whitespace-nowrap px-6 py-4 font-medium">
                                Total Profit
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">{{ number_format($this->profit,'2') }} USD</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
