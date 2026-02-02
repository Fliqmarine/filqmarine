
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

        <div wire:key="ankzk3Bc8NQ9EEzVvXgE.table.selection.indicator" class="filament-tables-selection-indicator bg-primary-500/10 px-4 py-2 whitespace-nowrap text-sm border-t" x-show="selectedRecords.length" style="display: none;">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="animate-spin inline-block w-4 h-4 mr-3 animate-spin text-primary-500" x-show="isLoading" style="display: none;">
                <path opacity="0.2" fill-rule="evenodd" clip-rule="evenodd" d="M12 19C15.866 19 19 15.866 19 12C19 8.13401 15.866 5 12 5C8.13401 5 5 8.13401 5 12C5 15.866 8.13401 19 12 19ZM12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" fill="currentColor"></path>
                <path d="M2 12C2 6.47715 6.47715 2 12 2V5C8.13401 5 5 8.13401 5 12H2Z" fill="currentColor"></path>
            </svg>

            <span class="" x-text="window.pluralize('1 record selected.|:count records selected.', selectedRecords.length, { count: selectedRecords.length })">1 record selected.</span>

            <span x-show="2 !== selectedRecords.length">
        <button x-on:click="selectAllRecords" class="text-sm font-medium text-primary-600" style="color: white !important;">
            Select all 2.
        </button>
    </span>

            <span>
        <button x-on:click="deselectAllRecords" class="text-sm font-medium text-primary-600" style="color: white !important;">
            Deselect all.
        </button>
    </span>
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
            Vessel Name
        </span>

                        </button>
                    </th>
                    <th class="filament-tables-header-cell p-0">
                        <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Client PO Ref No
        </span>

                        </button>
                    </th>
                    <th class="filament-tables-header-cell p-0">
                        <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Manifest No
        </span>

                        </button>
                    </th>
                    <th class="filament-tables-header-cell p-0">
                        <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Fliq Invoice No
        </span>

                        </button>
                    </th>
                    <th class="filament-tables-header-cell p-0">
                        <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Invoice Date
        </span>

                        </button>
                    </th>
                    <th class="filament-tables-header-cell p-0">
                        <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Due Date
        </span>

                        </button>
                    </th>
                    <th class="filament-tables-header-cell p-0">
                        <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Invoice Amt
        </span>

                        </button>
                    </th>
                    <th class="filament-tables-header-cell p-0">
                        <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Received Amt
        </span>

                        </button>
                    </th>
                    <th class="filament-tables-header-cell p-0">
                        <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Outstanding Amt
        </span>

                        </button>
                    </th>
                </tr>
                </thead>

                <tbody wire:sortable="" wire:end.stop="reorderTable($event.target.sortable.toArray())" wire:sortable.options="{ animation: 100 }" class="divide-y whitespace-nowrap">
                @forelse($this->selectedMainInvoices as $selectedMainInvoice)
                    <tr class="filament-tables-row transition" wire:key="ankzk3Bc8NQ9EEzVvXgE.table.records.12" x-bind:class="{
                                        'bg-gray-50 ': isRecordSelected('12'),
                                    }">

                        <td class="filament-tables-cell" wire:loading.remove.delay="wire:loading.remove.delay" wire:target="previousPage,nextPage,gotoPage,sortTable,tableFilters,resetTableFiltersForm,tableSearchQuery,tableColumnSearchQueries,tableRecordsPerPage,$set" style="display: table-cell;">
                            <div class="filament-tables-column-wrapper">
                                <div class="filament-tables-text-column px-4 py-3">

                                    <div class="inline-flex items-center space-x-1 rtl:space-x-reverse">

            <span>
                {{ $selectedMainInvoice['vessel'] }}
            </span>

                                    </div>

                                </div>

                            </div>
                        </td>

                        <td class="filament-tables-cell" wire:loading.remove.delay="wire:loading.remove.delay" wire:target="previousPage,nextPage,gotoPage,sortTable,tableFilters,resetTableFiltersForm,tableSearchQuery,tableColumnSearchQueries,tableRecordsPerPage,$set" style="display: table-cell;">
                            <div class="filament-tables-column-wrapper">
                                <div class="filament-tables-text-column px-4 py-3   whitespace-normal">

                                    <div class="inline-flex items-center space-x-1 rtl:space-x-reverse">

            <span>
                {{ $selectedMainInvoice['client_po'] }}
            </span>

                                    </div>

                                </div>

                            </div>
                        </td>


                        <td class="filament-tables-cell" wire:loading.remove.delay="wire:loading.remove.delay" wire:target="previousPage,nextPage,gotoPage,sortTable,tableFilters,resetTableFiltersForm,tableSearchQuery,tableColumnSearchQueries,tableRecordsPerPage,$set" style="display: table-cell;">
                            <div class="filament-tables-column-wrapper">
                                <div class="filament-tables-text-column px-4 py-3">

                                    <div class="inline-flex items-center space-x-1 rtl:space-x-reverse">

            <span>
                {{ $selectedMainInvoice['manifest'] }}
            </span>

                                    </div>

                                </div>

                            </div>
                        </td>

                        <td class="filament-tables-cell" wire:loading.remove.delay="wire:loading.remove.delay" wire:target="previousPage,nextPage,gotoPage,sortTable,tableFilters,resetTableFiltersForm,tableSearchQuery,tableColumnSearchQueries,tableRecordsPerPage,$set" style="display: table-cell;">
                            <div class="filament-tables-column-wrapper">
                                <a href="http://localhost:8000/view-invoice/1459" target="&quot;_blank&quot;" class="block">
                                    <div class="filament-tables-text-column px-4 py-3 text-primary-600 transition hover:underline hover:text-primary-500 focus:underline focus:text-primary-500">

                                        <div class="inline-flex items-center space-x-1 rtl:space-x-reverse">

            <span>
                {{ $selectedMainInvoice['invoice_no'] }}
            </span>

                                        </div>

                                    </div>

                                </a>
                            </div>
                        </td>

                        <td class="filament-tables-cell" wire:loading.remove.delay="wire:loading.remove.delay" wire:target="previousPage,nextPage,gotoPage,sortTable,tableFilters,resetTableFiltersForm,tableSearchQuery,tableColumnSearchQueries,tableRecordsPerPage,$set" style="display: table-cell;">
                            <div class="filament-tables-column-wrapper">
                                <div class="filament-tables-text-column px-4 py-3">

                                    <div class="inline-flex items-center space-x-1 rtl:space-x-reverse">

            <span>
                {{ $selectedMainInvoice['invoice_date'] }}
            </span>

                                    </div>

                                </div>

                            </div>
                        </td>

                        <td class="filament-tables-cell" wire:loading.remove.delay="wire:loading.remove.delay" wire:target="previousPage,nextPage,gotoPage,sortTable,tableFilters,resetTableFiltersForm,tableSearchQuery,tableColumnSearchQueries,tableRecordsPerPage,$set" style="display: table-cell;">
                            <div class="filament-tables-column-wrapper">
                                <div class="filament-tables-text-column px-4 py-3">

                                    <div class="inline-flex items-center space-x-1 rtl:space-x-reverse">

            <span>
                {{ $selectedMainInvoice['due_date'] }}
            </span>

                                    </div>

                                </div>

                            </div>
                        </td>

                        <td class="filament-tables-cell" wire:loading.remove.delay="wire:loading.remove.delay" wire:target="previousPage,nextPage,gotoPage,sortTable,tableFilters,resetTableFiltersForm,tableSearchQuery,tableColumnSearchQueries,tableRecordsPerPage,$set" style="display: table-cell;">
                            <div class="filament-tables-column-wrapper">
                                <div class="filament-tables-text-column px-4 py-3">

                                    <div class="inline-flex items-center space-x-1 rtl:space-x-reverse">

            <span>
                {{ $selectedMainInvoice['amount'] }}
            </span>

                                    </div>

                                </div>

                            </div>
                        </td>

                        <td class="filament-tables-cell" wire:loading.remove.delay="wire:loading.remove.delay" wire:target="previousPage,nextPage,gotoPage,sortTable,tableFilters,resetTableFiltersForm,tableSearchQuery,tableColumnSearchQueries,tableRecordsPerPage,$set" style="display: table-cell;">
                            <div class="filament-tables-column-wrapper">
                                <div class="filament-tables-text-column px-4 py-3">

                                    <div class="inline-flex items-center space-x-1 rtl:space-x-reverse">

            <span>
                {{ $selectedMainInvoice['received_amount'] }}
            </span>

                                    </div>

                                </div>

                            </div>
                        </td>

                        <td class="filament-tables-cell" wire:loading.remove.delay="wire:loading.remove.delay" wire:target="previousPage,nextPage,gotoPage,sortTable,tableFilters,resetTableFiltersForm,tableSearchQuery,tableColumnSearchQueries,tableRecordsPerPage,$set" style="display: table-cell;">
                            <div class="filament-tables-column-wrapper">
                                <div class="filament-tables-text-column px-4 py-3">

                                    <div class="inline-flex items-center space-x-1 rtl:space-x-reverse">

            <span>
                {{ $selectedMainInvoice['balance_amount'] }}
            </span>

                                    </div>

                                </div>

                            </div>
                        </td>

                    </tr>
                @empty
                    <p>-</p>
                @endforelse
                </tbody>

            </table>


        </div>
    </div>

</div>
