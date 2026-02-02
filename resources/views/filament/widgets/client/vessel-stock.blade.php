<div wire:id="oXZxjRzootht1HpV8QM2" class="filament-widget  col-span-1  filament-stats-overview-widget" wire:initial-data="{&quot;fingerprint&quot;:{&quot;id&quot;:&quot;oXZxjRzootht1HpV8QM2&quot;,&quot;name&quot;:&quot;app.filament.widgets.stats-overview-widget&quot;,&quot;locale&quot;:&quot;en&quot;,&quot;path&quot;:&quot;admin&quot;,&quot;method&quot;:&quot;GET&quot;,&quot;v&quot;:&quot;acj&quot;},&quot;effects&quot;:{&quot;listeners&quot;:[]},&quot;serverMemo&quot;:{&quot;children&quot;:[],&quot;errors&quot;:[],&quot;htmlHash&quot;:&quot;696dc4d1&quot;,&quot;data&quot;:[],&quot;dataMeta&quot;:[],&quot;checksum&quot;:&quot;1872752f12caf21c00a81d336ba35bc8db791484d73a7b8b940b41dc65aff434&quot;}}">
    <div wire:poll.5s="">
            <div class="grid grid-cols-1 gap-4 col-span-2">
            @forelse($vessels as $vessel)
                @php
                    $stockCount = \App\Models\Stock::whereVesselId($vessel->id)->whereIn('stock_status',['Stock','In Process'])->count();
                @endphp
            <a class="filament-stats-card relative p-6 rounded-2xl bg-white shadow filament-stats-overview-widget-card " href="{{ route('client.vessel', $vessel->slug) }}">
                <div class="space-y-2">
                    <div class="flex items-center space-x-2 rtl:space-x-reverse text-sm font-medium text-gray-500">
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>{{ $vessel->vessel_name }}</span>
                    </div>

                    <div class="text-3xl">
                        No of Active Stocks : {{ $stockCount }}
                    </div>

                </div>

                <div x-title="filament-stats-card-chart" x-data="{
                chart: null,

                labels: [0,1,2,3,4,5,6],
                values: [17,16,14,15,14,13,12],

                init: function () {
                    this.chart ? this.updateChart() : this.initChart()
                },

                initChart: function () {
                    return this.chart = new Chart(this.$refs.canvas, {
                        type: 'line',
                        data: {
                            labels: this.labels,
                            datasets: [{
                                data: this.values,
                                backgroundColor: getComputedStyle($refs.backgroundColorElement).color,
                                borderColor: getComputedStyle($refs.borderColorElement).color,
                                borderWidth: 2,
                                fill: 'start',
                                tension: 0.5,
                            }],
                        },
                        options: {
                            elements: {
                                point: {
                                    radius: 0,
                                },
                            },
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false,
                                },
                            },
                            scales: {
                                x:  {
                                    display: false,
                                },
                                y:  {
                                    display: false,
                                },
                            },
                            tooltips: {
                                enabled: false,
                            },
                        },
                    })
                },

                updateChart: function () {
                    this.chart.data.labels = this.labels
                    this.chart.data.datasets[0].data = this.values
                    this.chart.update()
                },
            }" class="absolute bottom-0 inset-x-0 rounded-b-2xl overflow-hidden">
                    <canvas wire:ignore="" x-ref="canvas" class="h-6" style="display: block; box-sizing: border-box; height: 24px; width: 435px;" width="435" height="24">
                        <span x-ref="backgroundColorElement" class="text-danger-50"></span>

                        <span x-ref="borderColorElement" class="text-danger-400"></span>
                    </canvas>
                </div>
            </a>

                @empty
            @endforelse

        </div>
    </div>
</div>
