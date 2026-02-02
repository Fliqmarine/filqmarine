@php
    $heading = $this->getHeading();
    $footer = $this->getFooter();
    $hasBorder = $this->getHasBorder();
    $rounded = $this->getRounded();
@endphp
<x-filament::widget class="filament-maps-widget grid grid-cols-2 gap-4">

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

        <div @class(['px-4 py-2' => $hasBorder]) x-init="setTimeout(() => { $wire.showAllVessel() }, 2000);">
            <x-filament-maps::map
                :rounded="$rounded && $hasBorder"
                :tile-layer-url="$this->getTileLayerUrl()"
                :tile-layer-options="$this->getTileLayerOptions()"
                :height="$this->getHeight()"
                :options="['center' => [0, 0], 'zoom' => 2,
            'maxZoom' => 18,
            'minZoom' => 3,
            'maxBounds' => [[-90, -180], [90, 180]],]"
                :actions="$this->getCachedActions()"
                :extra-attribute-bag="$this->getExtraAttributeBag()"
                :extra-alpine-attribute-bag="$this->getExtraAlpineAttributeBag()"
            />
        </div>


{{--            @if($this->contactVessel)--}}
{{--                <livewire:map-view :map-pick="$this->mapPick" />--}}
{{--            @endif--}}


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


    <link href="https://unpkg.com/tailwindcss@^2.0/dist/tailwind.min.css" rel="stylesheet">
    <div @class([
        'col-span-1',
        'p-2 space-y-2' => $hasBorder,
        'dark:border-gray-600 dark:bg-gray-800' => config('filament.dark_mode'),
    ])>
        <div class="grid grid-cols-1 gap-4 col-span-1 bg-white h-full">
            <div >
                {{ $this->form }}
            </div>
            @if($this->vesselDetail)
            @php($vessel = (array)$this->vesselDetail[0])
            {{--            @php(dd($vessel))--}}
            @if(array_key_exists('voyage',$vessel))
            <div class="rounded overflow-hidden shadow-lg">
                <div class="px-6  py-4">
                    <img style="float: right" src="{{ array_key_exists('image_thumb',$vessel) ? $vessel['image_thumb'] : '' }}" alt="Mountain">
                    <div class="font-bold text-xl mb-2">@if($contactVessel) {{ ucfirst($contactVessel->vessel_name) }} @endif</div>
                    <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-gray-700 mr-2 mb-2">{{ array_key_exists('ship',$vessel) ? $vessel['ship']->type_name : ''}}</span>
                    <p class="text-gray-700 text-base">
                        <span class="font-medium">VESSEL BUDGET :</span> USD {{ number_format($contactVessel->budget,2) }}
                    </p>
                </div>
                <div class="px-6 py-4">
                    <div class="mb-1 text-base font-medium dark:text-white" style="margin: auto">
                        <span >
                            {{ array_key_exists('voyage',$vessel) ? $vessel['voyage']->departure_port_info_country_code : '' }} {{ array_key_exists('voyage',$vessel) ? $vessel['voyage']->departure_port_info_port_code : '' }}
                        </span>
                        <span style="float: right">
                            {{ array_key_exists('voyage',$vessel) ? $vessel['voyage']->arrival_port_info_country_code : '' }} {{ array_key_exists('voyage',$vessel) ? $vessel['voyage']->arrival_port_info_port_code : '' }}
                        </span></div>
                    <div class="mb-1 text-base font-medium dark:text-white" style="margin: auto"><span>ATD: {{ array_key_exists('atd',$vessel) ? $vessel['atd'].' (UTC)' : '' }}</span> <span style="float: right">ATA: {{ array_key_exists('eta',$vessel) ? $vessel['eta'].' (UTC)' : '' }}</span></div>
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
                    <table class="table-auto" style="width: 100%">
                        <thead>
                        <tr>
                            <th class="text-left">Status</th>
                            <th>Speed/Course</th>
                            <th class="text-right" style="width: 33%">Draught</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td class="text-sm text-left">{{ $vessel['status'] }}</td>
                            <td class="text-sm text-centre" style="text-align: center">{{ $vessel['speed_course'] }}</td>
                            <td class="text-sm text-right mx-auto"><span class=" ml-10"></span>{!! $vessel['ship']->reported_draught !!}</td>
                        </tr>
                        </tbody>
                    </table>

                </div>


            </div>
                @endif
                @endif
        </div>
    </div>


    @if($this->contact_vessel)
            <div class="p-2 space-y-2 bg-white col-span-1 rounded-xl shadow">
                <div class="md:flex">
                    <div class="md:shrink-0 p-4">
                        <img class="w-full" src="{{ $this->vessel_image }}" alt="Modern building architecture">
                    </div>
                    <div class="p-8">
                        <div class="uppercase tracking-wide text-sm text-indigo-500 font-semibold">
                            {{ $this->contactVessel->vessel_name }}</div>
                        <a href="#" class="block mt-1 text-lg leading-tight font-medium text-black hover:underline">Person in charge</a>
                        <p class="mt-2 text-slate-500"><span class="text-xl tracking-tight text-black-900 dark:text-white">{{ optional($this->client)->client_pic_name }} <br>Email Address:  {{ optional($this->client)->client_pic_email }} <br>Phone: {{ optional($this->client)->client_pic_telephone }}</span></p>
                        <br>
                        <a href="#" class="block mt-1 text-lg leading-tight font-medium text-black hover:underline">Vessel Manager</a>
                        <p class="mt-2 text-slate-500"><span class="text-xl tracking-tight text-black-900 dark:text-white">{{ optional($this->contactVessel)->supt_name }} <br>Email Address:  {{ optional($this->contactVessel)->supt_email }} <br>Phone: {{ optional($this->contactVessel)->supt_telephone }}</span></p>
                    </div>
                </div>
            </div>




    {{--   Active Po   --}}

        <div class="filament-widget col-span-2 fi-wi-widget fi-wi-table">
            <div ax-load="" ax-load-src="https://demo.filamentphp.com/js/filament/tables/components/table.js?v=3.1.0.0" x-data="table" class="fi-ta" data-has-alpine-state="true" x-ignore="">
                <div class="fi-ta-ctn divide-y divide-gray-200 overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:divide-white/10 dark:bg-gray-900 dark:ring-white/10">
                    <div  class="fi-ta-header-ctn divide-y divide-gray-200 dark:divide-white/10" id="toggleActivePo">
                        <!--[if BLOCK]><![endif]-->                <div class="fi-ta-header flex flex-col gap-3 p-4 sm:px-6 sm:flex-row sm:items-center">
                            <!--[if BLOCK]><![endif]-->        <div class="grid gap-y-1">
                                <!--[if BLOCK]><![endif]-->                <h3 class="fi-ta-header-heading text-base font-semibold leading-6 text-gray-950 dark:text-white">
                                    Active PO's for {{ ' '.$this->contactVessel->vessel_name }}
                                </h3>
                            </div>
                        </div>


                    </div>
                    <div id="showPoTable" style="display: none">
                     <livewire:client.active-p-o :vessel_id="$this->contact_vessel"/>
                    </div>
                </div>
            </div>
        </div>

    {{--   Active Manifest   --}}
        <div  class="filament-widget col-span-2 fi-wi-widget fi-wi-table">
            <div ax-load="" ax-load-src="https://demo.filamentphp.com/js/filament/tables/components/table.js?v=3.1.0.0" x-data="table" class="fi-ta" data-has-alpine-state="true" x-ignore="">
                <div class="fi-ta-ctn divide-y divide-gray-200 overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:divide-white/10 dark:bg-gray-900 dark:ring-white/10">
                    <div  class="fi-ta-header-ctn divide-y divide-gray-200 dark:divide-white/10" id="toggleActiveShipment">
                        <!--[if BLOCK]><![endif]-->                <div class="fi-ta-header flex flex-col gap-3 p-4 sm:px-6 sm:flex-row sm:items-center">
                            <!--[if BLOCK]><![endif]-->        <div class="grid gap-y-1">
                                <!--[if BLOCK]><![endif]-->                <h3 class="fi-ta-header-heading text-base font-semibold leading-6 text-gray-950 dark:text-white">
                                    SHIPMENT IN PROCESS for {{ ' '.$this->contactVessel->vessel_name }}
                                </h3>
                            </div>
                        </div>


                    </div>

                    <div id="showShipmentTable" style="display: none">
                    <?php
                        $activeManifestIds = \App\Models\Stock::whereClientId($this->client_id)->whereVesselId($this->contact_vessel)->whereNull('pre_alert_id')->pluck('manifest_id')->toArray();
                        ?>
                    @if(count($activeManifestIds) > 0 )

                        <livewire:client.active-manifest :vessel_id="$this->contact_vessel"/>
                    @endif
                    </div>

                </div>
            </div>
        </div>


    {{--   Shipment Delievered   --}}

        <div class="filament-widget col-span-2 fi-wi-widget fi-wi-table">
            <div ax-load="" ax-load-src="https://demo.filamentphp.com/js/filament/tables/components/table.js?v=3.1.0.0" x-data="table" class="fi-ta" data-has-alpine-state="true" x-ignore="">
                <div class="fi-ta-ctn divide-y divide-gray-200 overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:divide-white/10 dark:bg-gray-900 dark:ring-white/10">
                    <div  class="fi-ta-header-ctn divide-y divide-gray-200 dark:divide-white/10" id="toggleDeliveredShipment">
                        <!--[if BLOCK]><![endif]-->                <div class="fi-ta-header flex flex-col gap-3 p-4 sm:px-6 sm:flex-row sm:items-center">
                            <!--[if BLOCK]><![endif]-->        <div class="grid gap-y-1">
                                <!--[if BLOCK]><![endif]-->                <h3 class="fi-ta-header-heading text-base font-semibold leading-6 text-gray-950 dark:text-white">
                                    SHIPMENT DELIVERED for {{ ' '.$this->contactVessel->vessel_name }}
                                </h3>
                            </div>
                        </div>


                    </div>
                    <div id="showShipmentDeliveredTable" style="display: none">

                    <?php
                        $deliveredShipmentIds = \App\Models\Stock::whereClientId($this->client_id)->whereVesselId($this->contact_vessel)->whereNotNull('pre_alert_id')->pluck('pre_alert_id')->toArray();
?>

                    @if(count($deliveredShipmentIds) > 0 )

                        <livewire:client.shipment-delivered :vessel_id="$this->contact_vessel"/>
                    @endif


                    </div>


                    <!--[if BLOCK]><![endif]--> <!--[if ENDBLOCK]><![endif]-->
                </div>
            </div>
        </div>

    @endif

{{--        --}}{{--   Active Manifest for all vessel  --}}
{{--        <div class="filament-widget col-span-1">--}}
{{--            <div x-data="{ open: false }" class="bg-white rounded-xl shadow  overflow-hidden">--}}
{{--                <div  @click="open = ! open" class="p-4 w-1/2 rounded flex justify-between items-center">--}}
{{--                    <div class="flex items-center gap-2">--}}
{{--                        <div class="flex items-center justify-between gap-8">--}}
{{--                            <h2 class="text-xl font-semibold tracking-tight filament-card-heading">--}}
{{--                                SHIPMENT IN PROCESS--}}
{{--                            </h2>--}}

{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div x-show="open" @click.outside="open = false"  x-transition:enter="transition ease-out duration-300"--}}
{{--                     x-transition:enter-start="opacity-0 translate-y-0"--}}
{{--                     x-transition:enter-end="opacity-100 translate-y-0"--}}
{{--                     x-transition:leave="transition ease-in duration-300"--}}
{{--                     x-transition:leave-start="opacity-100 translate-y-10"--}}
{{--                     x-transition:leave-end="opacity-0 translate-y-0" class="w-full bg-white p-4 ">--}}
{{--                    <!-- component -->--}}
{{--                    <!-- This is an example component -->--}}
{{--                    <div class="mx-auto">--}}

{{--                        <div class="flex flex-col">--}}
{{--                            <div class="overflow-x-auto shadow-md sm:rounded-lg">--}}
{{--                                <div class="inline-block min-w-full align-middle">--}}
{{--                                    <div class="overflow-hidden ">--}}
{{--                                        <table class="min-w-full divide-y divide-gray-200 table-fixed dark:divide-gray-700">--}}
{{--                                            <thead class="bg-gray-100 dark:bg-gray-700">--}}
{{--                                            <tr>--}}
{{--                                                <th scope="col" class="py-3 px-6 text-xs font-medium tracking-wider text-left text-gray-700 uppercase dark:text-gray-400">--}}
{{--                                                    LOCATION--}}
{{--                                                </th>--}}
{{--                                                <th scope="col" class="py-3 px-6 text-xs font-medium tracking-wider text-left text-gray-700 uppercase dark:text-gray-400">--}}
{{--                                                    MODE--}}
{{--                                                </th>--}}
{{--                                                <th scope="col" class="py-3 px-6 text-xs font-medium tracking-wider text-left text-gray-700 uppercase dark:text-gray-400">--}}
{{--                                                    MANIFEST NUMBER--}}
{{--                                                </th>--}}
{{--                                                <th scope="col" class="py-3 px-6 text-xs font-medium tracking-wider text-left text-gray-700 uppercase dark:text-gray-400">--}}
{{--                                                    NO OF PCS--}}
{{--                                                </th>--}}
{{--                                                <th scope="col" class="py-3 px-6 text-xs font-medium tracking-wider text-left text-gray-700 uppercase dark:text-gray-400">--}}
{{--                                                    WEIGHT--}}
{{--                                                </th>--}}
{{--                                                <th scope="col" class="py-3 px-6 text-xs font-medium tracking-wider text-left text-gray-700 uppercase dark:text-gray-400">--}}
{{--                                                    ORIGIN--}}
{{--                                                </th>--}}
{{--                                                <th scope="col" class="py-3 px-6 text-xs font-medium tracking-wider text-left text-gray-700 uppercase dark:text-gray-400">--}}
{{--                                                    DESTINATION--}}
{{--                                                </th>--}}
{{--                                                <th scope="col" class="py-3 px-6 text-xs font-medium tracking-wider text-left text-gray-700 uppercase dark:text-gray-400">--}}
{{--                                                    ETA--}}
{{--                                                </th>--}}
{{--                                                <th scope="col" class="py-3 px-6 text-xs font-medium tracking-wider text-left text-gray-700 uppercase dark:text-gray-400">--}}
{{--                                                    ETD--}}
{{--                                                </th>--}}
{{--                                            </tr>--}}
{{--                                            </thead>--}}
{{--                                            <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">--}}
{{--                                            <?php--}}
{{--                                                $manifests = \App\Models\Manifest::whereClientId(\App\Helpers\Helper::contactListId(auth()->id()))->whereIn('status',[\App\Enums\ManifestStatus::ManifestSent,\App\Enums\ManifestStatus::ManifestCreated])->get();--}}
{{--                                                ?>--}}
{{--                                            @forelse($manifests as $manifest)--}}
{{--                                                    <?php--}}

{{--                                                    $stock = \App\Models\Stock::whereManifestId($manifest->id)->pluck('stock_id')->toArray();--}}
{{--                                                    $package = \App\Models\StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('pieces');--}}
{{--                                                    $weight = \App\Models\StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('weight');--}}
{{--                                                    ?>--}}
{{--                                                <tr class="hover:bg-gray-100 dark:hover:bg-gray-700">--}}
{{--                                                    <td class="py-4 px-6 text-sm font-medium text-gray-900 whitespace-nowrap dark:text-white">--}}
{{--                                                        {{ optional($manifest->quote->stationName)->country }}</td>--}}
{{--                                                    <td class="py-4 px-6 text-sm font-medium text-gray-500 whitespace-nowrap dark:text-white">{{ implode(',', $manifest->mode_of_arrival) }}</td>--}}
{{--                                                    <td class="py-4 px-6 text-sm font-medium text-gray-900 whitespace-nowrap dark:text-white">{{ optional($manifest)->manifest_code }}</td>--}}
{{--                                                    <td class="py-4 px-6 text-sm font-medium text-gray-900 whitespace-nowrap dark:text-white">{{ $package }}</td>--}}
{{--                                                    <td class="py-4 px-6 text-sm font-medium text-gray-900 whitespace-nowrap dark:text-white">{{ $weight }}</td>--}}
{{--                                                    <td class="py-4 px-6 text-sm font-medium text-gray-900 whitespace-nowrap dark:text-white">--}}
{{--                                                        {{ $manifest->quote ? optional($manifest->quote->originAirport)->airport_name_code : ' '}}</td>--}}
{{--                                                    <td class="py-4 px-6 text-sm font-medium text-gray-900 whitespace-nowrap dark:text-white">{{ $manifest->quote ? optional($manifest->quote->destinationAirport)->airport_name_code : ' ' }}</td>--}}
{{--                                                    <td class="py-4 px-6 text-sm font-medium text-gray-900 whitespace-nowrap dark:text-white">{{ \Carbon\Carbon::parse($manifest->activation)->format('d-m-Y') }}</td>--}}
{{--                                                    <td class="py-4 px-6 text-sm font-medium text-gray-900 whitespace-nowrap dark:text-white">{{ \Carbon\Carbon::parse($manifest->deadline)->format('d-m-Y') }}</td>--}}
{{--                                                </tr>--}}
{{--                                            @empty--}}

{{--                                            @endforelse--}}
{{--                                            </tbody>--}}
{{--                                        </table>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}


{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}



{{--    --}}{{--   Shipment Delievered 30 days  --}}
{{--    <div class="filament-widget col-span-1">--}}
{{--        <div x-data="{ open: false }" class="bg-white rounded-xl shadow  overflow-hidden">--}}
{{--            <div  @click="open = ! open" class="p-4 w-1/2 rounded flex justify-between items-center">--}}
{{--                <div class="flex items-center gap-2">--}}
{{--                    <div class="flex items-center justify-between gap-8">--}}
{{--                        <h2 class="text-xl font-semibold tracking-tight filament-card-heading">--}}
{{--                            RECENTLY DELIVERED--}}
{{--                        </h2>--}}

{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--            <div x-show="open" @click.outside="open = false"  x-transition:enter="transition ease-out duration-300"--}}
{{--                 x-transition:enter-start="opacity-0 translate-y-0"--}}
{{--                 x-transition:enter-end="opacity-100 translate-y-0"--}}
{{--                 x-transition:leave="transition ease-in duration-300"--}}
{{--                 x-transition:leave-start="opacity-100 translate-y-10"--}}
{{--                 x-transition:leave-end="opacity-0 translate-y-0" class="w-full bg-white p-4 ">--}}
{{--                <!-- component -->--}}
{{--                <!-- This is an example component -->--}}
{{--                <div class="mx-auto">--}}

{{--                    <div class="flex flex-col">--}}
{{--                        <div class="overflow-x-auto shadow-md sm:rounded-lg">--}}
{{--                            <div class="inline-block min-w-full align-middle">--}}
{{--                                <div class="overflow-hidden ">--}}
{{--                                    <table class="min-w-full divide-y divide-gray-200 table-fixed dark:divide-gray-700">--}}
{{--                                        <thead class="bg-gray-100 dark:bg-gray-700">--}}
{{--                                        <tr>--}}
{{--                                            <th scope="col" class="py-3 px-6 text-xs font-medium tracking-wider text-left text-gray-700 uppercase dark:text-gray-400">--}}
{{--                                                LOCATION--}}
{{--                                            </th>--}}
{{--                                            <th scope="col" class="py-3 px-6 text-xs font-medium tracking-wider text-left text-gray-700 uppercase dark:text-gray-400">--}}
{{--                                                MODE--}}
{{--                                            </th>--}}
{{--                                            <th scope="col" class="py-3 px-6 text-xs font-medium tracking-wider text-left text-gray-700 uppercase dark:text-gray-400">--}}
{{--                                                MANIFEST NUMBER--}}
{{--                                            </th>--}}
{{--                                            <th scope="col" class="py-3 px-6 text-xs font-medium tracking-wider text-left text-gray-700 uppercase dark:text-gray-400">--}}
{{--                                                NO OF PCS--}}
{{--                                            </th>--}}
{{--                                            <th scope="col" class="py-3 px-6 text-xs font-medium tracking-wider text-left text-gray-700 uppercase dark:text-gray-400">--}}
{{--                                                WEIGHT--}}
{{--                                            </th>--}}
{{--                                            <th scope="col" class="py-3 px-6 text-xs font-medium tracking-wider text-left text-gray-700 uppercase dark:text-gray-400">--}}
{{--                                                ORIGIN--}}
{{--                                            </th>--}}
{{--                                            <th scope="col" class="py-3 px-6 text-xs font-medium tracking-wider text-left text-gray-700 uppercase dark:text-gray-400">--}}
{{--                                                DESTINATION--}}
{{--                                            </th>--}}
{{--                                            <th scope="col" class="py-3 px-6 text-xs font-medium tracking-wider text-left text-gray-700 uppercase dark:text-gray-400">--}}
{{--                                                ETA--}}
{{--                                            </th>--}}
{{--                                            <th scope="col" class="py-3 px-6 text-xs font-medium tracking-wider text-left text-gray-700 uppercase dark:text-gray-400">--}}
{{--                                                ETD--}}
{{--                                            </th>--}}
{{--                                        </tr>--}}
{{--                                        </thead>--}}
{{--                                        <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">--}}
{{--                                        <?php--}}
{{--                                        $prealerts = \App\Models\PreAlert::whereClientId(\App\Helpers\Helper::contactListId(auth()->id()))->get();--}}
{{--                                        ?>--}}
{{--                                        @forelse($prealerts as $prealert)--}}
{{--                                                <?php--}}

{{--                                                $stock = \App\Models\Stock::whereManifestId($prealert->manifest_id)->pluck('stock_id')->toArray();--}}
{{--                                                $package = \App\Models\StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('pieces');--}}
{{--                                                $weight = \App\Models\StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('weight');--}}
{{--                                                ?>--}}
{{--                                            <tr class="hover:bg-gray-100 dark:hover:bg-gray-700">--}}
{{--                                                <td class="py-4 px-6 text-sm font-medium text-gray-900 whitespace-nowrap dark:text-white">--}}
{{--                                                    {{ optional($prealert->quote->stationName)->country }}</td>--}}
{{--                                                <td class="py-4 px-6 text-sm font-medium text-gray-500 whitespace-nowrap dark:text-white">{{ implode(',', $prealert->manifest->mode_of_arrival) }}</td>--}}
{{--                                                <td class="py-4 px-6 text-sm font-medium text-gray-900 whitespace-nowrap dark:text-white">{{ optional($prealert->manifest)->manifest_code }}</td>--}}
{{--                                                <td class="py-4 px-6 text-sm font-medium text-gray-900 whitespace-nowrap dark:text-white">{{ $package }}</td>--}}
{{--                                                <td class="py-4 px-6 text-sm font-medium text-gray-900 whitespace-nowrap dark:text-white">{{ $weight }}</td>--}}
{{--                                                <td class="py-4 px-6 text-sm font-medium text-gray-900 whitespace-nowrap dark:text-white">--}}
{{--                                                    {{ $prealert->quote ? optional($prealert->quote->originAirport)->airport_name_code : ' '}}</td>--}}
{{--                                                <td class="py-4 px-6 text-sm font-medium text-gray-900 whitespace-nowrap dark:text-white">{{ $prealert->quote ? optional($prealert->quote->destinationAirport)->airport_name_code : ' ' }}</td>--}}
{{--                                                <td class="py-4 px-6 text-sm font-medium text-gray-900 whitespace-nowrap dark:text-white">{{ \Carbon\Carbon::parse($prealert->pre_alert_eta)->format('d-m-Y') }}</td>--}}
{{--                                                <td class="py-4 px-6 text-sm font-medium text-gray-900 whitespace-nowrap dark:text-white">{{ \Carbon\Carbon::parse($prealert->pre_alert_etd)->format('d-m-Y') }}</td>--}}
{{--                                            </tr>--}}
{{--                                        @empty--}}

{{--                                        @endforelse--}}
{{--                                        </tbody>--}}
{{--                                    </table>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}


{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
    <script src="{{ asset('js/jquery-3.6.3.min.js') }}"></script>
<script>
    $("#toggleActivePo").click(function() {
        $("#showPoTable").toggle();
    });
    $("#toggleActiveShipment").click(function() {
        $("#showShipmentTable").toggle();
    });
    $("#toggleDeliveredShipment").click(function() {
        $("#showShipmentDeliveredTable").toggle();
    });
</script>

</x-filament::widget>

