<x-filament-widgets::widget>
    <style>
        .filament-widgets-container {
            margin-top: 0;
        }

        .filament-widget-custom {
            background: #305899;
            padding: 10px 20px 20px;
            border-radius: 1rem;
            margin-bottom: 20px;
        }

        .filament-widget-custom h1 {
            color: white;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .filament-widget-custom .text-right {
            flex: auto;
        }

        .filament-widget-custom .text-center {
            /*background: #305899;*/
            /*border-radius: 50%;*/
            /*padding: 5px;*/
        }
    </style>
    <x-filament::card>
        {{-- Main Heading --}}
        <x-slot name="heading">
            Weight & CO2 Emission (Last 1 Year) (Tons)
        </x-slot>

{{--        {{ $this->form }}--}}

        <div class="my-10">
{{--            @if ($heading || $filters)--}}
{{--                <div class="flex items-center justify-between gap-8">--}}
{{--                    @if ($heading)--}}
{{--                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">--}}
{{--                            {{ $heading }}--}}
{{--                        </h2>--}}
{{--                    @endif--}}

{{--                    @if ($filters)--}}
{{--                        <select wire:model="filter"--}}
{{--                                @class([--}}
{{--                                    'text-gray-900 border-gray-300 block h-10 transition duration-75 rounded-lg shadow-sm focus:border-primary-500 focus:ring-1 focus:ring-inset focus:ring-primary-500',--}}
{{--                                    'dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200 dark:focus:border-primary-500' => config('filament.dark_mode'),--}}
{{--                                ])--}}
{{--                                wire:loading.class="animate-pulse"--}}
{{--                        >--}}
{{--                            @foreach ($filters as $value => $label)--}}
{{--                                <option value="{{ $value }}">--}}
{{--                                    {{ $label }}--}}
{{--                                </option>--}}
{{--                            @endforeach--}}
{{--                        </select>--}}
{{--                    @endif--}}
{{--                </div>--}}
{{--            @endif--}}

{{--            <div--}}
{{--                @if ($pollingInterval = $this->getPollingInterval())--}}
{{--                    wire:poll.{{ $pollingInterval }}="updateChartOptions"--}}
{{--                @endif--}}
{{--            >--}}
{{--                @if (count($this->getOptions()) > 0)--}}
{{--                    <div id="{{ $this->getChartId() }}" x-data="{--}}
{{--                        chart: null,--}}
{{--                        init: function () {--}}
{{--                            let chart = this.initChart()--}}
{{--                            $wire.on('updateChartOptions', async ({ options }) => {--}}
{{--                                this.chart.updateOptions(options)--}}
{{--                            })--}}
{{--                            $wire.on('filterChartData', async ({ options }) => {--}}
{{--                                this.chart.updateOptions(options)--}}
{{--                            })--}}
{{--                        },--}}
{{--                        initChart: function (options = null) {--}}
{{--                            options = options ?? {{ json_encode($this->getCachedOptions()) }}--}}
{{--                            this.chart = new ApexCharts(--}}
{{--                                document.querySelector('#{{ $this->getChartId() }}'),--}}
{{--                                @js($this->getOptions())--}}
{{--                            )--}}
{{--                            return this.chart.render()--}}
{{--                        },--}}
{{--                    }" wire:ignore>--}}
{{--                    </div>--}}
{{--                @else--}}
{{--                    <p>No chart data available.</p>--}}
{{--                @endif--}}
{{--            </div>--}}
        </div>

        {{-- Stat Cards --}}
        <div class="filament-widget col-span-full">
            <ul class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-4 gap-6">
                @php
                    $cards = [
                        [
                            'title' => 'AIRWAYS',
                            'weight' => $this->airwaysWeight,
                            'emission' => $this->airwaysCo2Emission,
                        ],
                        [
                            'title' => 'SEAWAYS',
                            'weight' => $this->seawaysWeight,
                            'emission' => $this->seawaysCo2Emission,
                        ],
                        [
                            'title' => 'ROADWAYS',
                            'weight' => $this->roadwaysWeight,
                            'emission' => $this->roadwaysCo2Emission,
                        ],
                        [
                            'title' => 'TOTAL',
                            'weight' => $this->totalWeight,
                            'emission' => $this->totalCo2Emission,
                        ],
                    ];
                @endphp

                @foreach ($cards as $card)
                    <li class="rounded-xl border border-gray-200 dark:border-gray-800 relative bg-gradient-to-tr from-gray-100 via-white to-white dark:from-gray-900 dark:via-gray-800 dark:to-gray-800" style="height: 12rem">
                        <a href="{{ \App\Filament\Resources\VesselResource::getUrl() }}"
                           class="absolute inset-0 py-2 px-3 text-gray-600 font-medium rounded-xl ring-primary-500 dark:text-gray-400 group hover:ring-2 focus:ring-2 overflow-hidden">
                            {{-- Optional SVG background can be added here --}}

                            <span class="text-3xl font-bold">{{ $card['title'] }}</span>
                            <span class="text-gray-600 dark:text-gray-300 absolute bottom-4 right-4 text-xl font-bold text-right">
                                Weight (Tons)
                                <br>
                                <small class="font-semibold">{{ $card['weight'] }}</small>
                                <br>
                                CO2 Emission (Tons)
                                <br>
                                <small class="font-semibold">{{ number_format($card['emission'], 2) }}</small>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </x-filament::card>

    <br>

    <livewire:client.index :stage="'manifest'" />
    </x-filament-widgets::widget>
