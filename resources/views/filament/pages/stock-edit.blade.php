{{--<x-filament-panels::page>--}}
{{--    {{ $this->form }}--}}
{{--    <div class=" px-4 py-4">--}}
{{--        <div class="filament-modal-actions flex flex-wrap items-center gap-4">--}}

{{--                <x-filament::button wire:click="submit">Submit</x-filament::button>--}}

{{--        </div>--}}
{{--    </div>--}}
{{--</x-filament-panels::page>--}}
<x-filament::page>
{{--    <form wire:submit.prevent="submit">--}}
        {{ $this->form }}

        <x-filament::button
            x-data="{}"
            @click.prevent="if (confirm('Are you sure you want to submit?')) { $wire.submit() }"
            style="margin-top: 13px; width:fit-content"
        >
            Submit
        </x-filament::button>
{{--    </form>--}}
</x-filament::page>

