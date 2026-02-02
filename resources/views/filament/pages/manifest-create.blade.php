<x-filament::page>

    <form class="form" wire:submit.prevent="submit">

        <div>
        {{ $this->form }}

    <br>

            @if($this->getTableRecords()->count() > 0)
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


                        <div class="filament-tables-table-container overflow-x-auto relative rounded-t-xl">

                            <table class="filament-tables-table w-full text-left rtl:text-right divide-y table-auto">
                                <thead>
                                <tr class="bg-gray-500/5">


                                    <th class="filament-tables-header-cell p-0">
                                        <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Vessel
        </span>

                                        </button>
                                    </th>
                                    <th class="filament-tables-header-cell p-0">
                                        <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Stock ID
        </span>

                                        </button>
                                    </th>
                                    <th class="filament-tables-header-cell p-0">
                                        <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Station
        </span>

                                        </button>
                                    </th>
                                    <th class="filament-tables-header-cell p-0">
                                        <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Date
        </span>

                                        </button>
                                    </th>
                                    <th class="filament-tables-header-cell p-0">
                                        <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Supplier
        </span>

                                        </button>
                                    </th>
                                    <th class="filament-tables-header-cell p-0">
                                        <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            PO NO
        </span>

                                        </button>
                                    </th>
                                    <th class="filament-tables-header-cell p-0">
                                        <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            PKGS
        </span>

                                        </button>
                                    </th>
                                    <th class="filament-tables-header-cell p-0">
                                        <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Weight (KGS)
        </span>

                                        </button>
                                    </th>
                                    <th class="filament-tables-header-cell p-0">
                                        <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Value
        </span>

                                        </button>
                                    </th>
                                    <th class="filament-tables-header-cell p-0">
                                        <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Stock Status
        </span>

                                        </button>
                                    </th>
                                    <th class="filament-tables-header-cell p-0">
                                        <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>

        </span>

                                        </button>
                                    </th>
                                </tr>
                                </thead>

                                <tbody wire:sortable="" wire:end.stop="reorderTable($event.target.sortable.toArray())" wire:sortable.options="{ animation: 100 }" class="divide-y whitespace-nowrap">

                                @forelse($this->getTableRecords() as $stock_entry)

                                    <tr class="filament-tables-row transition" wire:key="YLfliC0fJwDZO4AAuFuC.table.records.{{ $stock_entry->id }}" x-bind:class="{
{{--                                    'bg-gray-50 ': isRecordSelected('1'),--}}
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
            {{ $stock_entry->vesselName->vessel_name }}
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
            {{ $stock_entry->stock_entry_no }}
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
            {{ $stock_entry->stationName?->station_code ?? 'N/A' }}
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
            {{ \Carbon\Carbon::parse($stock_entry->arrival_date)->format('d-m-Y') }}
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
            {{ $stock_entry->supplierName->name }}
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
            {{ $stock_entry->vessel_po_no }}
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
            {{ $stock_entry->no_of_pieces }}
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
            {{ $stock_entry->total_weight }}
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
            {{ $stock_entry->cargo_value ? number_format((int)$stock_entry->cargo_value,'2') : '0.00' }} {{ $stock_entry->currencyName->code ?? ' ' }}
        </span>

                                                    </div>

                                                </div>

                                            </div>
                                        </td>

                                        <td class="filament-tables-cell" wire:loading.remove.delay="wire:loading.remove.delay" wire:target="previousPage,nextPage,gotoPage,sortTable,tableFilters,resetTableFiltersForm,tableSearchQuery,tableColumnSearchQueries,tableRecordsPerPage,$set">
                                            <div class="filament-tables-column-wrapper">
                                                <div class="filament-tables-badge-column flex px-4 py-3">
                                                    <div class="inline-flex items-center justify-center space-x-1 rtl:space-x-reverse min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl whitespace-nowrap text-success-700 bg-success-500/10">

            <span>
            {{ $stock_entry->status }}
            </span>

                                                    </div>
                                                </div>

                                            </div>
                                        </td>

                                        <td class="filament-tables-cell" wire:loading.remove.delay="wire:loading.remove.delay" wire:target="previousPage,nextPage,gotoPage,sortTable,tableFilters,resetTableFiltersForm,tableSearchQuery,tableColumnSearchQueries,tableRecordsPerPage,$set">
                                            <div class="filament-tables-column-wrapper">
                                                <div x-data="{ error: undefined }" class="filament-tables-checkbox-column">
                                                    <input type="checkbox" wire:model="stockEntry.{{ $stock_entry->id }}" value="{{ $stock_entry->id }}" x-tooltip="error" class="ml-4 text-primary-600 transition duration-75 rounded shadow-sm focus:border-primary-500 focus:ring-2 focus:ring-primary-500 disabled:opacity-70 border-gray-300" x-bind:class="{
            'border-gray-300': ! error,
            'dark:border-gray-600': (! error) &amp;&amp; false,
            'border-danger-600 ring-1 ring-inset ring-danger-600': error,
        }">
                                                </div>

                                            </div>
                                        </td>


                                        <td class="w-full px-4 py-4 animate-pulse hidden" colspan="11" wire:loading.class.remove.delay="hidden" wire:key="YLfliC0fJwDZO4AAuFuC.table.records.{{ $stock_entry->id }}.loading-cell" wire:target="previousPage,nextPage,gotoPage,sortTable,tableFilters,resetTableFiltersForm,tableSearchQuery,tableColumnSearchQueries,tableRecordsPerPage,$set">
                                            <div class="h-4 bg-gray-300 rounded-md"></div>
                                        </td>
                                    </tr>
                                @empty

                                @endforelse
                                </tbody>

                                <tfoot>
                                <tr class="bg-gray-50">
                                </tr><tr>
                                    <td class="filament-tables-cell" colspan="1">
                                        <div class="px-4 py-3 filament-tables-text-column text-right font-bold">
                                            Total Packages
                                        </div>
                                    </td>
                                    <td class="filament-tables-cell">
                                        <div class="px-4 py-3 filament-tables-text-column">
                                            {{ $this->totalPcs }} Pcs
                                        </div>
                                    </td>
                                    <td class="filament-tables-cell" colspan="1">
                                        <div class="px-4 py-3 filament-tables-text-column text-right font-bold">
                                            Total Weight
                                        </div>
                                    </td>
                                    <td class="filament-tables-cell">
                                        <div class="px-4 py-3 filament-tables-text-column">
                                            {{ $this->totalWeight }} kg
                                        </div>
                                    </td>
                                    <td class="filament-tables-cell"></td>
                                    <td class="filament-tables-cell" colspan="1">
                                        <div class="px-4 py-3 filament-tables-text-column text-right font-bold">
                                            Total CBM
                                        </div>
                                    </td>
                                    <td class="filament-tables-cell">
                                        <div class="px-4 py-3 filament-tables-text-column">
                                            {{ $this->totalCBM }}
                                        </div>
                                    </td>
                                    <td class="filament-tables-cell"></td>
                                    <td class="filament-tables-cell" colspan="1">
                                        <div class="px-4 py-3 filament-tables-text-column text-right font-bold">
                                            Total Value
                                        </div>
                                    </td>
                                    <td class="filament-tables-cell">
                                        <div class="px-4 py-3 filament-tables-text-column">
                                            {{ number_format($this->totalValue,'2') }} USD
                                        </div>
                                    </td>
                                    <td class="filament-tables-cell"></td>






                                </tr>

                                </tfoot>
                            </table>

                        </div>
                    </div>


                </div>
            @else
                <div class="border border-gray-300 shadow-sm bg-white rounded-xl filament-tables-container">
                    <div class="filament-tables-table-container overflow-x-auto relative rounded-t-xl" x-bind:class="{
{{--                'rounded-t-xl': ! hasHeader,--}}
{{--                'border-t': hasHeader,--}}
            }">
                        <div class="flex items-center justify-center p-4">
                            <div class="filament-tables-empty-state flex flex-1 flex-col items-center justify-center p-6 mx-auto space-y-6 text-center bg-white">
                                <div class="flex items-center justify-center w-16 h-16 text-primary-500 rounded-full bg-primary-50">
                                    <svg wire:loading.remove.delay="1" wire:target="previousPage,nextPage,gotoPage,sortTable,tableFilters,resetTableFiltersForm,tableSearchQuery,tableColumnSearchQueries,tableRecordsPerPage,$set" class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="animate-spin w-6 h-6" wire:loading.delay="wire:loading.delay" wire:target="previousPage,nextPage,gotoPage,sortTable,tableFilters,resetTableFiltersForm,tableSearchQuery,tableColumnSearchQueries,tableRecordsPerPage,$set">
                                        <path opacity="0.2" fill-rule="evenodd" clip-rule="evenodd" d="M12 19C15.866 19 19 15.866 19 12C19 8.13401 15.866 5 12 5C8.13401 5 5 8.13401 5 12C5 15.866 8.13401 19 12 19ZM12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" fill="currentColor"></path>
                                        <path d="M2 12C2 6.47715 6.47715 2 12 2V5C8.13401 5 5 8.13401 5 12H2Z" fill="currentColor"></path>
                                    </svg>
                                </div>

                                <div class="max-w-md space-y-1">
                                    <h2 class="filament-tables-empty-state-heading text-xl font-bold tracking-tight">
                                        No records found
                                    </h2>

                                    <p class="filament-tables-empty-state-description whitespace-normal text-sm font-medium text-gray-500">

                                    </p>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
        <div aria-hidden="true" class="filament-hr border-t"></div>

        <div class=" px-4 py-4">
            <div class="filament-modal-actions flex flex-wrap items-center gap-4">
                <button type="submit" wire:loading.attr="disabled" wire:loading.class.delay="opacity-70 cursor-wait" wire:target="callMountedAction" x-data="{
            form: null,
            isUploadingFile: false,
        }" x-bind:class="{ 'opacity-70 cursor-wait': isUploadingFile }" x-bind:disabled="isUploadingFile" x-init="
            form = $el.closest('form')

            form?.addEventListener('file-upload-started', () => {
                isUploadingFile = true
            })

            form?.addEventListener('file-upload-finished', () => {
                isUploadingFile = false
            })
        " class="filament-button inline-flex items-center justify-center py-1 gap-1 font-medium rounded-lg border transition-colors focus:outline-none focus:ring-offset-2 focus:ring-2 focus:ring-inset min-h-[2.25rem] px-4 text-sm text-white shadow focus:ring-white border-transparent bg-primary-600 hover:bg-primary-500 focus:bg-primary-700 focus:ring-offset-primary-700 filament-page-modal-button-action">

                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="animate-spin filament-button-icon w-5 h-5 mr-1 -ml-2 rtl:ml-1 rtl:-mr-2" wire:loading.delay="wire:loading.delay" wire:target="callMountedAction">
                        <path opacity="0.2" fill-rule="evenodd" clip-rule="evenodd" d="M12 19C15.866 19 19 15.866 19 12C19 8.13401 15.866 5 12 5C8.13401 5 5 8.13401 5 12C5 15.866 8.13401 19 12 19ZM12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" fill="currentColor"></path>
                        <path d="M2 12C2 6.47715 6.47715 2 12 2V5C8.13401 5 5 8.13401 5 12H2Z" fill="currentColor"></path>
                    </svg>

                    <span class="flex items-center gap-1">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="animate-spin filament-button-icon w-5 h-5 mr-1 -ml-2 rtl:ml-1 rtl:-mr-2" x-show="isUploadingFile" style="display: none;">
    <path opacity="0.2" fill-rule="evenodd" clip-rule="evenodd" d="M12 19C15.866 19 19 15.866 19 12C19 8.13401 15.866 5 12 5C8.13401 5 5 8.13401 5 12C5 15.866 8.13401 19 12 19ZM12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" fill="currentColor"></path>
    <path d="M2 12C2 6.47715 6.47715 2 12 2V5C8.13401 5 5 8.13401 5 12H2Z" fill="currentColor"></path>
</svg>

                <span x-show="isUploadingFile" style="display: none;">
                    Uploading file...
                </span>

                <span x-show="! isUploadingFile" class="" @click.prevent="if (confirm('Are you sure you want to submit?')) { $wire.submit() }">
                    Submit
                </span>
                    </span>

                </button>

            </div>
        </div>

    </form>
</x-filament::page>
