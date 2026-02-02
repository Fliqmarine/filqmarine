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
            Vendor Name
        </span>

                        </button>
                    </th>


                    <th class="filament-tables-header-cell p-0">
                        <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Invoice No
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
            Purchase Amount
        </span>

                        </button>
                    </th>
                    <th class="filament-tables-header-cell p-0">
                        <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Currency
        </span>

                        </button>
                    </th>
                    <th class="filament-tables-header-cell p-0">
                        <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Gst
        </span>

                        </button>
                    </th>
                    <th class="filament-tables-header-cell p-0">
                        <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            GST Amount
        </span>

                        </button>
                    </th>
                    <th class="filament-tables-header-cell p-0">
                        <button type="button" class="flex items-center w-full px-4 py-2 whitespace-nowrap space-x-1 rtl:space-x-reverse font-medium text-sm text-gray-600 cursor-default ">
        <span>
            Total Amount
        </span>

                        </button>
                    </th>
                </tr>
                </thead>

                <tbody wire:sortable="" wire:end.stop="reorderTable($event.target.sortable.toArray())" wire:sortable.options="{ animation: 100 }" class="divide-y whitespace-nowrap">
@php

@endphp
                @forelse($this->vendor_detail as $index => $vendorDetail)

                    <tr class="filament-tables-row transition" wire:key="YLfliC0fJwDZO4AAuFuC.table.records.1" x-bind:class="{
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
            {{ optional($vendorDetail->vendor)->name }}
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
            {{ $vendorDetail->vendor_invoice ?? '' }}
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
            {{ Carbon\Carbon::parse($vendorDetail->invoice_date)->format('d-m-Y') ?? '' }}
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
            {{ Carbon\Carbon::parse($vendorDetail->overdue_date)->format('d-m-Y') ?? '' }}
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
            {{ $vendorDetail->purchase_amount ? number_format((float)$vendorDetail->purchase_amount,'2') : 0.00 }}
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
            {{ $vendorDetail->currency ?? ''}}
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
            {{ $vendorDetail->gst ?? '' }}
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
            {{ $vendorDetail->gst_amount ? number_format((float)$vendorDetail->gst_amount,'2') : 0.00 }}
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
            {{ $vendorDetail->final_amount ? number_format((float)$vendorDetail->final_amount,'2') : 0.00 }}  USD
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


</div>
