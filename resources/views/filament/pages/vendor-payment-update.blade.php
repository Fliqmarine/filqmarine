<x-filament::page>
{{ $this->form }}
    <x-filament::button wire:click="submit"
                        x-data="{}"
                        @click.prevent="if (confirm('Are you sure you want to submit?')) { $wire.submit() }"
                        style="margin-top: 13px;">Submit</x-filament::button>
</x-filament::page>
