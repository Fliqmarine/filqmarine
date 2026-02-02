<x-filament-panels::page>
{{--    <form class="form" wire:submit.prevent="submit">--}}
    {{ $this->form }}

{{--        <div class="px-4 py-4">--}}
{{--            <x-filament::button type="submit">--}}
{{--                Submit--}}
{{--            </x-filament::button>--}}
{{--        </div>--}}
{{--    </form>--}}

    <x-filament::button
        x-data="{}"
        @click.prevent="if (confirm('Are you sure you want to submit?')) { $wire.submit() }"
        style="margin-top: 13px; width:fit-content"
    >
        Submit
    </x-filament::button>
</x-filament-panels::page>
