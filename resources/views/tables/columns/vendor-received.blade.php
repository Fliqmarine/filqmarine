<div class=" px-4 py-4">
    <a class="filament-button filament-button-size-md inline-flex items-center justify-center py-1 gap-1 font-medium rounded-lg border transition-colors outline-none focus:ring-offset-2 focus:ring-2 focus:ring-inset min-h-[2.25rem]
                px-4 text-sm text-white shadow focus:ring-white border-transparent bg-success-600 hover:bg-success-500 focus:bg-success-700 focus:ring-offset-success-700"
       wire:click.prevent="editVendorPayment({{$getState()}})" onclick="return confirm('Are you sure you want to edit this transaction?');">Edit</a>
        <a class="filament-button filament-button-size-md inline-flex items-center justify-center py-1 gap-1 font-medium rounded-lg border transition-colors outline-none focus:ring-offset-2 focus:ring-2 focus:ring-inset min-h-[2.25rem]
            px-4 text-sm text-white shadow focus:ring-white border-transparent bg-red-500 hover:bg-red-500 focus:bg-red-700 focus:ring-offset-red-700"
           wire:click.prevent="deletePayment({{$getState()}})" onclick="return confirm('Are you sure you want to delete this transaction?');">Delete</a>
</div>
