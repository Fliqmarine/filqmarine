<div style="min-height: 500px">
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
            {{ $contactList->name }} Tariff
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

                    @forelse($stationCodeList as $stationCode)
                        <button type="button" aria-controls="-label-{{ $stationCode->id }}-tab" x-bind:aria-selected="tab === '-label-{{ $stationCode->id }}-tab'" x-on:click="tab = '-label-{{ $stationCode->id }}-tab'" role="tab" x-bind:tabindex="tab === '-label-{{ $stationCode->id }}-tab' ? 0 : -1" class="filament-forms-tabs-component-button flex items-center gap-2 shrink-0 p-3 text-sm font-medium filament-forms-tabs-component-button-active bg-white text-primary-600" x-bind:class="{
                    'text-gray-500 ': tab !== '-label-{{ $stationCode->id }}-tab',
                    'filament-forms-tabs-component-button-active bg-white text-primary-600 ': tab === '-label-{{ $stationCode->id }}-tab',
                }" aria-selected="true" tabindex="0">

                            <span>{{ $stationCode->name }} - ({{ $stationCode->station_code }})</span>

                        </button>
                    @empty
                    @endforelse
                </div>

                @forelse($stationCodeList as $stationCode)

                    <div aria-labelledby="-label-{{ $stationCode->id }}-tab" id="-label-{{ $stationCode->id }}-tab" role="tabpanel" tabindex="0" x-bind:class="{ 'invisible h-0 p-0 overflow-y-hidden': tab !== '-label-{{ $stationCode->id }}-tab', 'p-6': tab === '-label-{{ $stationCode->id }}-tab' }" x-on:expand-concealing-component.window="
        error = $el.querySelector('[data-validation-error]')

        if (! error) {
            return
        }

        tab = '-label-{{ $stationCode->id }}-tab'
        if (document.body.querySelector('[data-validation-error]') !== error) {
            return
        }

        setTimeout(() => $el.scrollIntoView({ behavior: 'smooth', block: 'start', inline: 'start' }), 200)
    " class="filament-forms-tabs-component-tab focus:outline-none p-6">
                        <div class="grid grid-cols-1      filament-forms-component-container gap-6">
                            <div wire:key="hZhWt43N7BND5nGsiZ1S.one.Filament\Forms\Components\TextInput" class=" col-span-1     ">
                                <div class="filament-forms-field-wrapper">

                                    <div class="space-y-2">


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

                                                        @forelse($tariffTemplateList as $tariffTemplate)
                                                            <button type="button" aria-controls="-label-{{ $tariffTemplate->id }}-{{ $tariffTemplate->name }}-tab" x-bind:aria-selected="tab === '-label-{{ $tariffTemplate->id }}-{{ $tariffTemplate->name }}-tab'" x-on:click="tab = '-label-{{ $tariffTemplate->id }}-{{ $tariffTemplate->name }}-tab'" role="tab" x-bind:tabindex="tab === '-label-{{ $tariffTemplate->id }}-{{ $tariffTemplate->name }}-tab' ? 0 : -1" class="filament-forms-tabs-component-button flex items-center gap-2 shrink-0 p-3 text-sm font-medium filament-forms-tabs-component-button-active bg-white text-primary-600" x-bind:class="{
                    'text-gray-500 ': tab !== '-label-{{ $tariffTemplate->id }}-{{ $tariffTemplate->name }}-tab',
                    'filament-forms-tabs-component-button-active bg-white text-primary-600 ': tab === '-label-{{ $tariffTemplate->id }}-{{ $tariffTemplate->name }}-tab',
                }" aria-selected="true" tabindex="0">

                                                                <span>{{ $tariffTemplate->name }} - ({{ $tariffTemplate->mode_of_transport }})</span>

                                                            </button>
                                                        @empty
                                                        @endforelse
                                                    </div>

                                                    @forelse($tariffTemplateList as $tariffTemplate)

                                                        <div aria-labelledby="-label-{{ $tariffTemplate->id }}-{{ $tariffTemplate->name }}-tab" id="-label-{{ $tariffTemplate->id }}-{{ $tariffTemplate->name }}-tab" role="tabpanel" tabindex="0" x-bind:class="{ 'invisible h-0 p-0 overflow-y-hidden': tab !== '-label-{{ $tariffTemplate->id }}-{{ $tariffTemplate->name }}-tab', 'p-6': tab === '-label-{{ $tariffTemplate->id }}-{{ $tariffTemplate->name }}-tab' }" x-on:expand-concealing-component.window="
        error = $el.querySelector('[data-validation-error]')

        if (! error) {
            return
        }

        tab = '-label-{{ $tariffTemplate->id }}-{{ $tariffTemplate->name }}-tab'
        if (document.body.querySelector('[data-validation-error]') !== error) {
            return
        }

        setTimeout(() => $el.scrollIntoView({ behavior: 'smooth', block: 'start', inline: 'start' }), 200)
    " class="filament-forms-tabs-component-tab focus:outline-none p-6">
                                                            <div class="grid grid-cols-1      filament-forms-component-container gap-6">
                                                                <div wire:key="hZhWt43N7BND5nGsiZ1S.one.Filament\Forms\Components\TextInput" class=" col-span-1     ">
                                                                    <div class="filament-forms-field-wrapper">

                                                                        <div class="space-y-2">


                                                                            <div class="filament-tables-table-container overflow-x-auto relative rounded-t-xl" x-bind:class="{
                'rounded-t-xl': ! hasHeader,
                'border-t': hasHeader,
            }">

                                                                                <table class="filament-tables-table w-full text-left rtl:text-right divide-y table-auto">
                                                                                    <thead>
                                                                                    <tr class="bg-gray-500/5">
                                                                                        <th class="filament-tables-header-cell p-0">
                                                                                            <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            #
        </span>

                                                                                            </button>
                                                                                        </th>
                                                                                        <th class="filament-tables-header-cell p-0">
                                                                                            <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Tariff Name
        </span>

                                                                                            </button>
                                                                                        </th>
                                                                                        <th class="filament-tables-header-cell p-0">
                                                                                            <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Rate
        </span>

                                                                                            </button>
                                                                                        </th>
                                                                                        <th class="filament-tables-header-cell p-0">
                                                                                            <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Amount
        </span>

                                                                                            </button>
                                                                                        </th>
                                                                                    </tr>
                                                                                    </thead>

                                                                                    <tbody wire:sortable="" wire:end.stop="reorderTable($event.target.sortable.toArray())" wire:sortable.options="{ animation: 100 }" class="divide-y whitespace-nowrap">


                                                                                    @forelse($tariffTemplate->template_detail as $index => $tariff_template_detail)
                                                                                        <tr class="filament-tables-row transition" wire:key="MHeQB0eF0Zrut9raXbT4.table.records.1" x-bind:class="{
                                    'bg-gray-50 ': isRecordSelected('1'),
                                }">
                                                                                            <td class="filament-tables-reorder-cell w-4 px-4 whitespace-nowrap hidden">
                                                                                                <button type="button" class="filament-tables-reorder-handle text-gray-500 cursor-move transition group-hover:text-primary-500">
                                                                                                    <svg class="block h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                                                        <path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                                                                                                    </svg></button>
                                                                                            </td>

                                                                                            <td class="filament-tables-cell" wire:loading.remove.delay="wire:loading.remove.delay" wire:target="previousPage,nextPage,gotoPage,sortTable,tableFilters,resetTableFiltersForm,tableSearchQuery,tableColumnSearchQueries,tableRecordsPerPage,$set">
                                                                                                <div class="filament-tables-column-wrapper">
                                                                                                    <div class="filament-tables-text-column px-4 py-3">

                                                                                                        <div class="inline-flex items-center space-x-1 rtl:space-x-reverse">

        <span>
            {{ $loop->iteration }}
        </span>

                                                                                                        </div>

                                                                                                    </div>

                                                                                                </div>
                                                                                            </td>





                                                                                            <td class="filament-tables-cell" wire:loading.remove.delay="wire:loading.remove.delay" wire:target="previousPage,nextPage,gotoPage,sortTable,tableFilters,resetTableFiltersForm,tableSearchQuery,tableColumnSearchQueries,tableRecordsPerPage,$set">
                                                                                                <div class="filament-tables-column-wrapper">
                                                                                                    <div class="filament-tables-text-column px-4 py-3">

                                                                                                        <div class="inline-flex items-center space-x-1 rtl:space-x-reverse">

        <span>
            {{ $tariff_template_detail->tariff->name }}
        </span>

                                                                                                        </div>

                                                                                                    </div>

                                                                                                </div>
                                                                                            </td>

                                                                                            <td class="filament-tables-cell" wire:loading.remove.delay="wire:loading.remove.delay" wire:target="previousPage,nextPage,gotoPage,sortTable,tableFilters,resetTableFiltersForm,tableSearchQuery,tableColumnSearchQueries,tableRecordsPerPage,$set">
                                                                                                <div class="filament-tables-column-wrapper">
                                                                                                    <div x-data="{ error: undefined }" class="filament-tables-text-input-column">
                                                                                                        <input type="number" wire:keyup="updateTariffRate({{ $stationCode->id }}, {{ $tariffTemplate->id }}, {{ $tariff_template_detail->tariff_id }})"
                                                                                                               wire:model.defer="tariff_rate.{{ $stationCode->id }}.{{ $tariffTemplate->id }}.{{ $tariff_template_detail->tariff_id }}"
                                                                                                               name="tariff_rate[{{ $stationCode->id }}][{{ $tariffTemplate->id }}][{{ $tariff_template_detail->tariff_id }}]" class="ml-0.5 text-gray-900 block transition duration-75 rounded-lg shadow-sm focus:ring-primary-500 focus:ring-1 focus:ring-inset focus:border-primary-500 disabled:opacity-70 border-gray-300" x-bind:class="{
            'border-gray-300': ! error,
            'dark:border-gray-600': (! error) &amp;&amp; false,
            'border-danger-600 ring-1 ring-inset ring-danger-600': error,
        }">
                                                                                                    </div>

                                                                                                </div>
                                                                                            </td>

                                                                                            <td class="filament-tables-cell" wire:loading.remove.delay="wire:loading.remove.delay" wire:target="previousPage,nextPage,gotoPage,sortTable,tableFilters,resetTableFiltersForm,tableSearchQuery,tableColumnSearchQueries,tableRecordsPerPage,$set">
                                                                                                <div class="filament-tables-column-wrapper">
                                                                                                    <div x-data="{ error: undefined }" class="filament-tables-text-input-column">
                                                                                                        <input type="number"  wire:keyup="updateTariffAmount({{ $stationCode->id }}, {{ $tariffTemplate->id }}, {{ $tariff_template_detail->tariff_id }})"
                                                                                                               wire:model.defer="tariff_amount.{{ $stationCode->id }}.{{ $tariffTemplate->id }}.{{ $tariff_template_detail->tariff_id }}"
                                                                                                               name="tariff_amount[{{ $stationCode->id }}][{{ $tariffTemplate->id }}][{{ $tariff_template_detail->tariff_id }}]" class="ml-0.5 text-gray-900 block transition duration-75 rounded-lg shadow-sm focus:ring-primary-500 focus:ring-1 focus:ring-inset focus:border-primary-500 disabled:opacity-70 border-gray-300" x-bind:class="{
            'border-gray-300': ! error,
            'dark:border-gray-600': (! error) &amp;&amp; false,
            'border-danger-600 ring-1 ring-inset ring-danger-600': error,
        }">
                                                                                                    </div>

                                                                                                </div>
                                                                                            </td>


                                                                                            <td class="w-full px-4 py-4 animate-pulse hidden" colspan="3" wire:loading.class.remove.delay="hidden" wire:key="MHeQB0eF0Zrut9raXbT4.table.records.1.loading-cell" wire:target="previousPage,nextPage,gotoPage,sortTable,tableFilters,resetTableFiltersForm,tableSearchQuery,tableColumnSearchQueries,tableRecordsPerPage,$set">
                                                                                                <div class="h-4 bg-gray-300 rounded-md"></div>
                                                                                            </td>
                                                                                        </tr>

                                                                                    @empty
                                                                                    @endforelse


                                                                                    </tbody>

                                                                                </table>
                                                                            </div>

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

    <div class=" px-4 py-4" >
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
