<div>
        <form class="form" >
        {{ $this->form }}

            <br>

            {{ $this->table }}

            <div class=" py-4">
                <div class="filament-modal-actions flex flex-wrap items-center gap-4">

                    <x-filament::button wire:click="submit">Update Main Invoice</x-filament::button>

                    @if($main_invoice->getFirstMediaUrl('mainInvoice'))
                        <x-filament::button >
                            <a href="{{ route('invoice-pdf', [$main_invoice->id]) }}" target="_blank">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                    <polyline points="10 9 9 9 8 9"></polyline>
                                </svg>
                            </a>
                        </x-filament::button>
                    @endif

                </div>
            </div>
        </form>

    <br>
    <hr>

    <div class="filament-modal-header px-4 py-2">
        <h2 class="filament-modal-heading text-xl font-bold tracking-tight">
            Sub Invoices
        </h2>
    </div>
    <div aria-hidden="true" class="filament-hr border-t"></div>
    <br>
    <div class="grid grid-cols-1      filament-forms-component-container gap-6" >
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
                <input type="hidden" value="[&quot;-label_sub-1-tab&quot;,&quot;-label_sub-2-tab&quot;,&quot;-label_sub-3-tab&quot;]" x-ref="tabsData">

                <div aria-label="Heading" role="tablist" class="filament-forms-tabs-component-header rounded-t-xl flex overflow-y-auto bg-gray-100">

                    @forelse($sub_invoices as $sub_invoice)
                        <button type="button" aria-controls="-label_sub-{{ $sub_invoice->id }}-tab" x-bind:aria-selected="tab === '-label_sub-{{ $sub_invoice->id }}-tab'"
                                x-on:click="tab = '-label_sub-{{ $sub_invoice->id }}-tab'" role="tab" x-bind:tabindex="tab === '-label_sub-{{ $sub_invoice->id }}-tab' ? 0 : -1"
                                class="filament-forms-tabs-component-button flex items-center gap-2 shrink-0 p-3 text-sm font-medium filament-forms-tabs-component-button-active bg-white text-primary-600" x-bind:class="{
                    'text-gray-500 ': tab !== '-label_sub-{{ $sub_invoice->id }}-tab',
                    'filament-forms-tabs-component-button-active bg-white text-primary-600 ': tab === '-label_sub-{{ $sub_invoice->id }}-tab',
                }" aria-selected="true" tabindex="0">

                            @if($sub_invoice->getFirstMediaUrl('subInvoice'))

                                <span style="color: #28c76f">Sub Invoice - ( {{ $sub_invoice->shipment_no }} )</span>

                            @else

                                <span style="color: red">Sub Invoice - ( {{ $sub_invoice->shipment_no }} )</span>

                            @endif

                        </button>
                    @empty
                    @endforelse
                </div>

                @forelse($sub_invoices as $sub_invoice)

                    <div aria-labelledby="-label_sub-{{ $sub_invoice->id }}-tab" id="-label_sub-{{ $sub_invoice->id }}-tab" role="tabpanel" tabindex="0" x-bind:class="{ 'invisible h-0 p-0 overflow-y-hidden': tab !== '-label_sub-{{ $sub_invoice->id }}-tab', 'p-6': tab === '-label_sub-{{ $sub_invoice->id }}-tab' }" x-on:expand-concealing-component.window="
        error = $el.querySelector('[data-validation-error]')

        if (! error) {
            return
        }

        tab = '-label_sub-{{ $sub_invoice->id }}-tab'
        if (document.body.querySelector('[data-validation-error]') !== error) {
            return
        }

        setTimeout(() => $el.scrollIntoView({ behavior: 'smooth', block: 'start', inline: 'start' }), 200)
    " class="filament-forms-tabs-component-tab focus:outline-none p-6">
                        <div class="grid grid-cols-1    filament-forms-component-container gap-6">
                            <div class=" col-span-1     ">
                                <div class="filament-forms-field-wrapper">

                                    <div class="space-y-2">
                                        <livewire:invoice.sub-invoice :sub-invoice-id="$sub_invoice->id"  :wire:key="$sub_invoice->id" />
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
</div>

