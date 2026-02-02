<?php

namespace App\Filament\Widgets;

use App\Models\Manifest;
use App\Models\QuoteRequest;
use App\Models\User;
use Carbon\Carbon;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class EnquiryFlowInCharge extends ApexChartWidget
{
    /**
     * Chart Id
     *
     * @var string
     */
    protected static ?string $chartId = 'EnquiryFlowInChargeChart';

    /**
     * Widget Title
     *
     * @var string|null
     */
    protected static ?string $heading = 'Enquiry flow - By InCharge';

    protected function getOptions(): array
    {
        $users = User::role(['super_admin', 'Key Account Manager'])->get();
        $userData = [];
        $orderedData = [];
        $allData = [];
        foreach ($users as $user) {
            $userData[] = $user->name;
            $quoteRequestCount = QuoteRequest::whereCreatedBy($user->id)->get()->count();
            $manifestCount = Manifest::whereCreatedBy($user->id)->get()->count();
            $orderedData[] = $manifestCount;
            $allData[] = $quoteRequestCount;
        }

        return [
            'series' => [
                [
                    'name' => 'All',
                    'data' => $allData
                ],
                [
                    'name' => 'Ordered',
                    'data' => $orderedData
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
                    'fontSize' => '12px',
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
                'labels' => [
                    'rotate' => -45,
                ],
            ],
        ];
    }
}
