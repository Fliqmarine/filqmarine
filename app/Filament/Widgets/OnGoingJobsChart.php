<?php

namespace App\Filament\Widgets;

use App\Enums\ManifestStatus;
use App\Enums\ModeArrival;
use App\Models\Manifest;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class OnGoingJobsChart extends ApexChartWidget
{
    /**
     * Chart Id
     *
     * @var string
     */
    protected static ?string $chartId = 'onGoingJobsChart';

    /**
     * Widget Title
     *
     * @var string|null
     */
    protected static ?string $heading = 'Jobs - By Transit';

    /**
     * Chart options (series, labels, types, size, animations...)
     * https://apexcharts.com/docs/options
     *
     * @return array
     */
    protected function getOptions(): array
    {
        $ongoingJobs = Manifest::whereNotIn('status', [ManifestStatus::Completed, ManifestStatus::PreAlertStage4])->count();
        $air = Manifest::whereNotIn('status', [ManifestStatus::Completed, ManifestStatus::PreAlertStage4])->whereJsonContains('mode_of_arrival', ModeArrival::Air)->count();
        $sea = Manifest::whereNotIn('status', [ManifestStatus::Completed, ManifestStatus::PreAlertStage4])->whereJsonContains('mode_of_arrival', ModeArrival::Sea)->count();
        $courier = Manifest::whereNotIn('status', [ManifestStatus::Completed, ManifestStatus::PreAlertStage4])->whereJsonContains('mode_of_arrival', ModeArrival::Courier)->count();
        $truck = Manifest::whereNotIn('status', [ManifestStatus::Completed, ManifestStatus::PreAlertStage4])->whereJsonContains('mode_of_arrival', ModeArrival::Truck)->count();
        $onboard = Manifest::whereNotIn('status', [ManifestStatus::Completed, ManifestStatus::PreAlertStage4])->whereJsonContains('mode_of_arrival', ModeArrival::OnboardDelivery)->count();

        return [
            'chart' => [
                'type' => 'radialBar',
//                'height' => 300,
            ],
            'series' => [$air, $sea, $courier, $truck, $onboard],
            'labels' => ['Air - '.$air, 'Sea - '.$sea, 'Courier - '.$courier, 'Truck - '.$truck, 'Onboard Delivery - '.$onboard],
            'dataLabels' => [
                'enabled' => true,
            ],
            'plotOptions' => [
                'radialBar' => [
                    'offsetY' => 0,
                    'startAngle' => 0,
                    'endAngle' => 270,
                    'hollow' => [
                        'margin' => 5,
                        'size' => '30%',
                        'background' => 'transparent',
                    ],
                    'dataLabels' => [
                        'name' => [
                            'show' => true
                        ],
                        'value' => [
                            'show' => true
                        ],
                    ]
                ]
            ],
            'fill' => [
                'type' => 'gradient'
            ],
            'legend' => [
                'show' => true,
                'floating' => true,
                'fontSize' => '16px',
                'position' => 'left',
                'offsetX' => 30,
//                'offsetY' => 15,
                'labels' => [
                    'colors' => '#9ca3af',
                    'fontWeight' => 600,
                    'useSeriesColors' => true,
                ],
                'markers' => [
                    'size' => 0
                ],
            ],
        ];
    }
}
