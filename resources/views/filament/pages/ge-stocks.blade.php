<x-filament-panels::page>
    <div class="space-y-6">
        <div class="bg-white rounded-lg shadow p-4">
            <h2 class="text-lg font-semibold mb-4">SAP CPI Integration - GE Stocks</h2>
            <p class="text-gray-600 mb-4">
                Manage your GE Stock data synchronization with SAP. SAP to Fliqmarine sync will be done automatically. Use bulk actions to delete records or sync selected records back to SAP.
            </p>
        </div>

        {{ $this->table }}
    </div>
</x-filament-panels::page>
