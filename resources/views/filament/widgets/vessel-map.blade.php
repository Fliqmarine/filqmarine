@php
    $heading = $this->getHeading();
    $footer = $this->getFooter();
    $hasBorder = $this->getHasBorder();
    $rounded = $this->getRounded();
@endphp
<link href="https://unpkg.com/tailwindcss@^2.0/dist/tailwind.min.css" rel="stylesheet">
<x-filament::widget class="filament-maps-widget grid grid-cols-3 gap-4">
    <div @class([
        'bg-white rounded-xl shadow overflow-hidden col-span-2',
        'p-2 space-y-2' => $hasBorder,
        'dark:border-gray-600 dark:bg-gray-800' => config('filament.dark_mode'),
    ])>
        @if ($heading)
            <div @class([
                'px-4 py-2' => $hasBorder,
                'px-6 py-4' => !$hasBorder,
            ])>
                <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                    <x-filament::card.heading>
                        {{ $heading }}
                    </x-filament::card.heading>
                </div>
            </div>
        @endif

        @if ($heading)
            <x-filament::hr />
        @endif

        <div @class(['px-4 py-2' => $hasBorder])>
            <x-filament-maps::map
                :rounded="$rounded && $hasBorder"
                :tile-layer-url="$this->getTileLayerUrl()"
                :tile-layer-options="$this->getTileLayerOptions()"
                :height="$this->getHeight()"
                :options="$this->getMapOptions()"
                :actions="$this->getCachedActions()"
                :extra-attribute-bag="$this->getExtraAttributeBag()"
                :extra-alpine-attribute-bag="$this->getExtraAlpineAttributeBag()" />
        </div>

        @if ($footer)
            <x-filament::hr />
        @endif

        @if ($footer)
            <div @class([
                'px-4 py-2' => $hasBorder,
                'px-6 py-4' => !$hasBorder,
            ])>
                {{ $footer }}
            </div>
        @endif
    </div>


    <div @class([
        'col-span-1',
        'p-2 space-y-2' => $hasBorder,
        'dark:border-gray-600 dark:bg-gray-800' => config('filament.dark_mode'),
    ])>
        <div class="grid grid-cols-1 gap-4 col-span-2 bg-white h-full">
            @php($vessel = $vesselDetail[0])
{{--            @php(dd($vessel))--}}
            <div class="rounded overflow-hidden shadow-lg">
                <div class="px-6  py-4">
                    <img  src="{{ $vessel['image_thumb'] }}" alt="Mountain">
                    <div class="font-bold text-xl mb-2">@if($contactVessel) {{ ucfirst($contactVessel->vessel_name) }} @endif</div>
                    <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-gray-700 mr-2 mb-2">{{ $vessel['ship']->type_name }}</span>
                    <p class="text-gray-700 text-base">
                        <span class="font-medium">VESSEL BUDGET :</span> USD {{ number_format($contactVessel->budget,2) }}
                    </p>
                </div>
                <div class="px-6 py-4">
                    <div class="mb-1 text-base font-medium dark:text-white">
                        <span class="ml-10">
                            {{ $vessel['voyage']->departure_port_info_country_code }} {{ $vessel['voyage']->departure_port_info_port_code }}
                        </span>
                        <span class="ml-80">
                            {{ $vessel['voyage']->arrival_port_info_country_code }} {{ $vessel['voyage']->arrival_port_info_port_code }}
                        </span></div>
                    <div class="mb-1 text-base font-medium dark:text-white"><span>ATD: {{ $vessel['atd'] }}</span> <span class="ml-40">ATD: {{ $vessel['eta'] }}</span></div>
                    <div class="w-full bg-gray-200 rounded-full h-1 mb-6">
                        <div class="bg-blue-600 h-1" style="width: {{ $vessel['voyage']->triangle_pos }}%"></div>
                        <div style="width: {{ $vessel['voyage']->triangle_pos }}%">
                            {{--                            <div style="width: {{ $vessel['voyage']->triangle_pos }}%">--}}
                            {{--                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">--}}
                            {{--  <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />--}}
                            {{--</svg>--}}

                            {{--                            </div>--}}
                        </div>
                    </div>
                    <table class="table-auto">
                        <thead>
                        <tr>
                            <th>Status</th>
                            <th>Speed/Course</th>
                            <th>Draught</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td class="text-sm text-right">{{ $vessel['status'] }}</td>
                            <td class="text-sm text-right">{{ $vessel['speed_course'] }}</td>
                            <td class="text-sm text-right mx-auto"><span class=" ml-10"></span>{!! $vessel['ship']->reported_draught !!}</td>
                        </tr>
                        </tbody>
                    </table>

                </div>


            </div>
        </div>
        </div>
    </div>
</x-filament::widget>

