<div style="min-height: 800px">
    <button wire:click="$dispatch('closeModal')" tabindex="-1" type="button" class="absolute top-2 right-2 rtl:right-auto rtl:left-2">
        <svg title="__('filament-support::components/modal.actions.close.label')" x-on:click="isOpen = false" tabindex="-1" class="filament-modal-close-button h-4 w-4 cursor-pointer text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
        </svg>
        <span class="sr-only">
                            Close
                        </span>
    </button>

    <div class="filament-modal-header px-4 py-2">
        <h2 class="filament-modal-heading text-xl font-bold tracking-tight">
            Invoice Generation
        </h2>
    </div>
    <div aria-hidden="true" class="filament-hr border-t"></div>

    <div class="grid grid-cols-1      filament-forms-component-container gap-6" style="padding: 20px">
        <div class=" col-span-1     ">
            <div x-data="{

        tab: null,

        init: function () {
            this.tab = this.getTabs()[1 - 1]
        },

        getTabs: function () {
            return JSON.parse(this.$refs.tabsData.value)
        },

    }" class="filament-forms-tabs-component rounded-xl shadow-sm border border-gray-300 bg-white">
                <input type="hidden" value="[&quot;-label-1-tab&quot;,&quot;-label-2-tab&quot;,&quot;-label-3-tab&quot;]" x-ref="tabsData">

                <div aria-label="Heading" role="tablist" class="filament-forms-tabs-component-header rounded-t-xl flex overflow-y-auto bg-gray-100">

                    @forelse($main_invoices as $main_invoice)
                        <button type="button" aria-controls="-label-{{ $main_invoice->id }}-tab" x-bind:aria-selected="tab === '-label-{{ $main_invoice->id }}-tab'" x-on:click="tab = '-label-{{ $main_invoice->id }}-tab'" role="tab" x-bind:tabindex="tab === '-label-{{ $main_invoice->id }}-tab' ? 0 : -1" class="filament-forms-tabs-component-button flex items-center gap-2 shrink-0 p-3 text-sm font-medium filament-forms-tabs-component-button-active bg-white text-primary-600" x-bind:class="{
                    'text-gray-500 ': tab !== '-label-{{ $main_invoice->id }}-tab',
                    'filament-forms-tabs-component-button-active bg-white text-primary-600 ': tab === '-label-{{ $main_invoice->id }}-tab',
                }" aria-selected="true" tabindex="0">

                            @if($main_invoice->getFirstMediaUrl('mainInvoice'))

                                <span style="color: #28c76f">Vessel - ( {{ $main_invoice->vessel->vessel_name }} )</span>

                            @else

                                <span style="color: red">Vessel - ( {{ $main_invoice->vessel->vessel_name }} )</span>

                            @endif

                        </button>
                    @empty
                    @endforelse
                </div>

                @forelse($main_invoices as $main_invoice)

                    <div aria-labelledby="-label-{{ $main_invoice->id }}-tab" id="-label-{{ $main_invoice->id }}-tab" role="tabpanel" tabindex="0" x-bind:class="{ 'invisible h-0 p-0 overflow-y-hidden': tab !== '-label-{{ $main_invoice->id }}-tab', 'p-6': tab === '-label-{{ $main_invoice->id }}-tab' }" x-on:expand-concealing-component.window="
        error = $el.querySelector('[data-validation-error]')

        if (! error) {
            return
        }

        tab = '-label-{{ $main_invoice->id }}-tab'
        if (document.body.querySelector('[data-validation-error]') !== error) {
            return
        }

        setTimeout(() => $el.scrollIntoView({ behavior: 'smooth', block: 'start', inline: 'start' }), 200)
    " class="filament-forms-tabs-component-tab focus:outline-none p-6">
                        <div class="grid grid-cols-1      filament-forms-component-container gap-6">
                            <div  class=" col-span-1     ">
                                <div class="filament-forms-field-wrapper">

                                    <div class="space-y-2">
                                        <livewire:invoice.main-invoice :main-invoice-id="$main_invoice->id" :wire:key="$main_invoice->id" />
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                @empty
                @endforelse


            </div>

        </div>
    </div>




    <div aria-hidden="true" class="filament-hr border-t"></div>
    <br><br><br>

    <div class=" px-4 py-4" style="position: fixed; bottom: 0; right: 0">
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
