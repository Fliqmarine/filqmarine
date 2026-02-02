<?php

namespace App\Filament\Widgets;

use App\Enums\StageStatus;
use App\Models\ContactList;
use App\Models\Manifest;
use App\Models\PreAlert;
use App\Models\QuoteRequest;
use App\Models\User;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class ClientJobsCompleted extends ApexChartWidget
{
    /**
     * Chart Id
     *
     * @var string
     */
    protected static ?string $chartId = 'ClientJobsCompletedChart';

    /**
     * Widget Title
     *
     * @var string|null
     */
    protected static ?string $heading = 'Job Completed - By Client';

    protected function getOptions(): array
    {
        $users = ContactList::whereGroupId(1)->get();
        $userData = [];
        $jobsData = [];
        foreach ($users as $user) {
            $userData[] = $user->name;
            $jobsCount = PreAlert::whereClientId($user->id)->whereStageStatus(StageStatus::Stage4)->get()->count();
            $jobsData[] = $jobsCount;
        }

        return [
            'series' => [
                [
                    'name' => 'Jobs Count',
                    'data' => $jobsData
                ]
            ],
            'chart' => [
                'type' => 'bar',
                'height' => 410,
            ],
            'plotOptions' => [
                'bar' => [
                    'horizontal' => false,
                    'dataLabels' => [
                        'position' => 'top'
                    ],
                ],
            ],
            'dataLabels' => [
                'enabled' => true,
                'offsetY' => 6,
                'style' => [
                    'fontSize' => '16px',
                    'colors' => ['#fff'],
                ],
            ],
            'stroke' => [
                'show' => true,
                'width' => 1,
                'colors' => ['#fff'],
            ],
            'tooltip' => [
                'shared' => true,
                'intersect' => false,
            ],
            'xaxis' => [
                'categories' => $userData,
            ],
        ];
    }
}
