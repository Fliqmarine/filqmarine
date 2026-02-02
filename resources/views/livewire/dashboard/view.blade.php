<div style="min-height: 500px ;padding: 1%">
    <button wire:click="$dispatch('closeModal')" tabindex="-1" type="button" class="absolute top-2 right-2 rtl:right-auto rtl:left-2">
        <svg title="__('filament-support::components/modal.actions.close.label')" x-on:click="isOpen = false" tabindex="-1" class="filament-modal-close-button h-4 w-4 cursor-pointer text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
        </svg>
        <span class="sr-only">
                            Close
                        </span>
    </button>
    <br><br>
    <div class="filament-modal-header px-4 py-2">
        <h2 class="filament-modal-heading text-xl font-bold tracking-tight">
            {{ $stockEntry->stock_entry_no }}
        </h2>
    </div>
    <div class="filament-modal-header px-4 py-2">
        {{ $this->form }}

    </div>
    <br>
    <div class="filament-modal-header px-4 py-2">
        <h2 class="filament-modal-heading text-xl font-bold tracking-tight">
            Stock Details
        </h2>
    </div>
    <div class="filament-modal-header px-4 py-2">
        {{ $this->table }}

    </div>


    <div class="filament-modal-header px-4 py-2">
        <h2 class="filament-modal-heading text-xl font-bold tracking-tight">
            Stock Charges
        </h2>
    </div>


    <div class="filament-modal-header px-4 py-2">
        <div x-data="{

        hasHeader: true,

        isLoading: false,

        selectedRecords: [],

        shouldCheckUniqueSelection: true,

        init: function () {
            $wire.on('deselectAllTableRecords', () => this.deselectAllRecords())

            $watch('selectedRecords', () => {
                if (! this.shouldCheckUniqueSelection) {
                    this.shouldCheckUniqueSelection = true

                    return
                }

                this.selectedRecords = [...new Set(this.selectedRecords)]

                this.shouldCheckUniqueSelection = false
            })
        },

        mountBulkAction: function (name) {
            $wire.mountTableBulkAction(name, this.selectedRecords)
        },

        toggleSelectRecordsOnPage: function () {
            let keys = this.getRecordsOnPage()

            if (this.areRecordsSelected(keys)) {
                this.deselectRecords(keys)

                return
            }

            this.selectRecords(keys)
        },

        getRecordsOnPage: function () {
            let keys = []

            for (checkbox of $el.getElementsByClassName('filament-tables-record-checkbox')) {
                keys.push(checkbox.value)
            }

            return keys
        },

        selectRecords: function (keys) {
            for (key of keys) {
                if (this.isRecordSelected(key)) {
                    continue
                }

                this.selectedRecords.push(key)
            }
        },

        deselectRecords: function (keys) {
            for (key of keys) {
                let index = this.selectedRecords.indexOf(key)

                if (index === -1) {
                    continue
                }

                this.selectedRecords.splice(index, 1)
            }
        },

        selectAllRecords: async function () {
            this.isLoading = true

            this.selectedRecords = await $wire.getAllTableRecordKeys()

            this.isLoading = false
        },

        deselectAllRecords: function () {
            this.selectedRecords = []
        },

        isRecordSelected: function (key) {
            return this.selectedRecords.includes(key)
        },

        areRecordsSelected: function (keys) {
            return keys.every(key => this.isRecordSelected(key))
        },

    }" class="filament-tables-component">
            <div class="border border-gray-300 shadow-sm bg-white rounded-xl filament-tables-container">
                <div class="filament-tables-header-container" x-show="hasHeader = (false || selectedRecords.length)" style="display: none;">


                    <div x-show="false || selectedRecords.length" class="flex items-center justify-between p-2 h-14" x-bind:class="{
                    'gap-2': false || selectedRecords.length,
                }" style="display: none;">
                        <div class="flex items-center gap-2">

                            <div x-data="{
        isOpen: false,
    }" class="relative filament-tables-bulk-actions" x-show="selectedRecords.length" style="display: none;">
                                <ul class=" space-y-1 overflow-hidden bg-white  flex mb-0 pl-0">
                                </ul>


                                <div x-show="isOpen" x-on:click.away="isOpen = false" x-transition:enter="transition" x-transition:enter-start="-translate-y-1 opacity-0" x-transition:enter-end="translate-y-0 opacity-100" x-transition:leave="transition" x-transition:leave-start="translate-y-0 opacity-100" x-transition:leave-end="-translate-y-1 opacity-0" class="absolute z-10 mt-2 shadow-xl rounded-xl w-52 top-full" style="display: none;">
                                    <ul class="py-1 space-y-1 overflow-hidden bg-white shadow rounded-xl">
                                    </ul>
                                </div>
                            </div>















                        </div>

                    </div>
                </div>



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
            Description
        </span>

                                </button>
                            </th>
                            <th class="filament-tables-header-cell p-0">
                                <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Agent Name
        </span>

                                </button>
                            </th>
                            <th class="filament-tables-header-cell p-0">
                                <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Invoice
        </span>

                                </button>
                            </th>
                            <th class="filament-tables-header-cell p-0">
                                <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Charges
        </span>

                                </button>
                            </th>
                            <th class="filament-tables-header-cell p-0">
                                <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Currency Name
        </span>

                                </button>

                            </th>
                        </tr>
                        </thead>

                        <tbody wire:sortable="" wire:end.stop="reorderTable($event.target.sortable.toArray())" wire:sortable.options="{ animation: 100 }" class="divide-y whitespace-nowrap">
                        @forelse($stockCharge as $stock_charge)
                        <tr class="filament-tables-row transition" wire:key="ywSshYRTLt07CWJtwLRV.table.records.6" x-bind:class="{
                                    'bg-gray-50 ': isRecordSelected('6'),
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
            {{ $stock_charge->description ?? '' }}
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
            {{ $stock_charge->agentName->name ?? '' }}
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
            {{ $stock_charge->invoice ?? '' }}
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
            {{ $stock_charge->charges ?? '' }}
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
            {{ $stock_charge->currencyName->name ?? '' }}
        </span>

                                        </div>

                                    </div>

                                </div>
                            </td>



                        </tr>
                        @empty
                        @endforelse
                        </tbody>

                    </table>

                </div>
            </div>

            <form wire:submit.prevent="callMountedTableAction">

                <div x-data="{ isOpen: false }" x-trap.noscroll="isOpen" x-on:close-modal.window="if ($event.detail.id === 'ywSshYRTLt07CWJtwLRV-table-action') isOpen = false" x-on:open-modal.window="if ($event.detail.id === 'ywSshYRTLt07CWJtwLRV-table-action') isOpen = true" role="dialog" aria-modal="true" class="filament-modal block">


                    <div x-show="isOpen" x-transition:enter="ease duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 z-40 flex items-center min-h-screen overflow-y-auto overflow-x-hidden transition" style="display: none;">
                        <div x-on:click="$dispatch('close-modal', { id: 'ywSshYRTLt07CWJtwLRV-table-action' })" aria-hidden="true" class="filament-modal-close-overlay fixed inset-0 w-full h-full bg-black/50 cursor-pointer"></div>

                        <div x-show="isOpen" x-on:keydown.window.escape="$dispatch('close-modal', { id: 'ywSshYRTLt07CWJtwLRV-table-action' })" x-transition:enter="ease duration-300" x-transition:leave="ease duration-300" x-transition:enter-start="translate-y-8" x-transition:enter-end="translate-y-0" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-8" class="relative w-full cursor-pointer pointer-events-none my-auto p-4" style="display: none;">
                            <div class="filament-modal-window w-full p-2 bg-white cursor-default pointer-events-auto relative rounded-xl mx-auto hidden max-w-sm">
                                <button tabindex="-1" type="button" class="absolute top-2 right-2 rtl:right-auto rtl:left-2">
                                    <svg title="__('filament-support::components/modal.actions.close.label')" x-on:click="isOpen = false" tabindex="-1" class="filament-modal-close-button h-4 w-4 cursor-pointer text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="sr-only">
                            Close
                        </span>
                                </button>

                                <div class="space-y-2">


                                    <div class="filament-modal-content space-y-2">



                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <form wire:submit.prevent="callMountedTableBulkAction">

                <div x-data="{ isOpen: false }" x-trap.noscroll="isOpen" x-on:close-modal.window="if ($event.detail.id === 'ywSshYRTLt07CWJtwLRV-table-bulk-action') isOpen = false" x-on:open-modal.window="if ($event.detail.id === 'ywSshYRTLt07CWJtwLRV-table-bulk-action') isOpen = true" role="dialog" aria-modal="true" class="filament-modal block">


                    <div x-show="isOpen" x-transition:enter="ease duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 z-40 flex items-center min-h-screen overflow-y-auto overflow-x-hidden transition" style="display: none;">
                        <div x-on:click="$dispatch('close-modal', { id: 'ywSshYRTLt07CWJtwLRV-table-bulk-action' })" aria-hidden="true" class="filament-modal-close-overlay fixed inset-0 w-full h-full bg-black/50 cursor-pointer"></div>

                        <div x-show="isOpen" x-on:keydown.window.escape="$dispatch('close-modal', { id: 'ywSshYRTLt07CWJtwLRV-table-bulk-action' })" x-transition:enter="ease duration-300" x-transition:leave="ease duration-300" x-transition:enter-start="translate-y-8" x-transition:enter-end="translate-y-0" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-8" class="relative w-full cursor-pointer pointer-events-none my-auto p-4" style="display: none;">
                            <div class="filament-modal-window w-full p-2 bg-white cursor-default pointer-events-auto relative rounded-xl mx-auto hidden max-w-sm">
                                <button tabindex="-1" type="button" class="absolute top-2 right-2 rtl:right-auto rtl:left-2">
                                    <svg title="__('filament-support::components/modal.actions.close.label')" x-on:click="isOpen = false" tabindex="-1" class="filament-modal-close-button h-4 w-4 cursor-pointer text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="sr-only">
                            Close
                        </span>
                                </button>

                                <div class="space-y-2">


                                    <div class="filament-modal-content space-y-2">



                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <form wire:submit.prevent="callMountedFormComponentAction">
                <div x-data="{ isOpen: false }" x-trap.noscroll="isOpen" x-on:close-modal.window="if ($event.detail.id === 'ywSshYRTLt07CWJtwLRV-form-component-action') isOpen = false" x-on:open-modal.window="if ($event.detail.id === 'ywSshYRTLt07CWJtwLRV-form-component-action') isOpen = true" role="dialog" aria-modal="true" class="filament-modal block">


                    <div x-show="isOpen" x-transition:enter="ease duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 z-40 flex items-center min-h-screen overflow-y-auto overflow-x-hidden transition" style="display: none;">
                        <div x-on:click="$dispatch('close-modal', { id: 'ywSshYRTLt07CWJtwLRV-form-component-action' })" aria-hidden="true" class="filament-modal-close-overlay fixed inset-0 w-full h-full bg-black/50 cursor-pointer"></div>

                        <div x-show="isOpen" x-on:keydown.window.escape="$dispatch('close-modal', { id: 'ywSshYRTLt07CWJtwLRV-form-component-action' })" x-transition:enter="ease duration-300" x-transition:leave="ease duration-300" x-transition:enter-start="translate-y-8" x-transition:enter-end="translate-y-0" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-8" class="relative w-full cursor-pointer pointer-events-none my-auto p-4" style="display: none;">
                            <div class="filament-modal-window w-full p-2 bg-white cursor-default pointer-events-auto relative rounded-xl mx-auto hidden max-w-sm">
                                <button tabindex="-1" type="button" class="absolute top-2 right-2 rtl:right-auto rtl:left-2">
                                    <svg title="__('filament-support::components/modal.actions.close.label')" x-on:click="isOpen = false" tabindex="-1" class="filament-modal-close-button h-4 w-4 cursor-pointer text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="sr-only">
                            Close
                        </span>
                                </button>

                                <div class="space-y-2">


                                    <div class="filament-modal-content space-y-2">



                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

        </div>


    </div>

    <div class="filament-modal-header px-4 py-2">
    <h2 class="filament-modal-heading text-xl font-bold tracking-tight">
    </h2>
    </div>



        <div aria-hidden="true" class="filament-hr border-t"></div>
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
{{--    </form>--}}
</div>
