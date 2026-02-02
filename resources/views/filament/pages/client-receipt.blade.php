<x-filament::page>
    <div class="block max-w-md p-6 bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700 " style="margin-left:4px; margin-top: 6px">

        <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
            {{ optional($client)->name }}</h5>
        <p class="font-normal text-gray-700 dark:text-gray-400">
            {{ optional($client)->address }}<br>
            {{ optional($client)->telephone_no }} | {{ optional($this->client)->email }}
        </p>
    </div>
    {{ $this->form }}

    <x-filament::button wire:click="submit"
                        x-data="{}"
                        @click.prevent="if (confirm('Are you sure you want to submit?')) { $wire.submit() }"
                        style="margin-top: 13px;width: max-content;">Submit</x-filament::button>
</x-filament::page>
