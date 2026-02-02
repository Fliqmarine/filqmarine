<x-filament-panels::page>
        {{ $this->form }}
    <x-filament::button
        x-data="{}"
        @click.prevent="if (confirm('Are you sure you want to submit?')) { $wire.submit() }"
        style="margin-top: 13px; width:fit-content"
    >
        Submit
    </x-filament::button>
</x-filament-panels::page>
