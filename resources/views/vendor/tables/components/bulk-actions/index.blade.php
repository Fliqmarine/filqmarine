@props([
    'actions',
])

<div
    x-data="{
        isOpen: false,
    }"
    x-cloak
    {{ $attributes->class(['relative filament-tables-bulk-actions']) }}
>
    <ul @class([
            ' space-y-1 overflow-hidden bg-white  flex mb-0 pl-0 custom-bulk-bg',
            'dark:border-gray-600 dark:bg-gray-700' => config('tables.dark_mode'),
        ])>
        @foreach ($actions as $action)
            {{ $action }}
        @endforeach
    </ul>
    {{--    <x-tables::bulk-actions.trigger />--}}

    <div
        x-show="isOpen"
        x-on:click.away="isOpen = false"
        x-transition:enter="transition"
        x-transition:enter-start="-translate-y-1 opacity-0"
        x-transition:enter-end="translate-y-0 opacity-100"
        x-transition:leave="transition"
        x-transition:leave-start="translate-y-0 opacity-100"
        x-transition:leave-end="-translate-y-1 opacity-0"
        class="absolute z-10 mt-2 shadow-xl rounded-xl w-52 top-full"
    >
        <ul @class([
            'py-1 space-y-1 overflow-hidden bg-white shadow rounded-xl',
            'dark:border-gray-600 dark:bg-gray-700' => config('tables.dark_mode'),
        ])>
            @foreach ($actions as $action)
                {{ $action }}
            @endforeach
        </ul>
    </div>
</div>

{{--<x-tables::dropdown--}}
{{--    {{ $attributes->class(['filament-tables-bulk-actions']) }}--}}
{{--    placement="bottom-start"--}}
{{-->--}}
{{--    <x-slot name="trigger">--}}
{{--        <x-tables::bulk-actions.trigger />--}}
{{--    </x-slot>--}}

{{--    <x-tables::dropdown.list>--}}
{{--        @foreach ($actions as $action)--}}
{{--            {{ $action }}--}}
{{--        @endforeach--}}
{{--    </x-tables::dropdown.list>--}}
{{--</x-tables::dropdown>--}}
