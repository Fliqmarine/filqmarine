<?php

namespace App\Filament\Widgets;

use App\Models\Manifest;
use App\Models\QuoteRequest;
use Carbon\Carbon;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class EnquiryFlowYear extends ApexChartWidget
{
    /**
     * Chart Id
     *
     * @var string
     */
    protected static ?string $chartId = 'EnquiryFlowYearChart';

    /**
     * Widget Title
     *
     * @var string|null
     */
    protected static ?string $heading = 'Enquiry flow (Last 1 Year)';

    protected function getOptions(): array
    {
        $monthData = [];
        $orderedData = [];
        $allData = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::today()->startOfMonth()->subMonth($i);
            $year = Carbon::today()->startOfMonth()->subMonth($i)->format('y');
            $startDate = $month->format('Y-m-d');
            $endDate = $month->endOfMonth()->format('Y-m-d');
            $quoteRequestCount = QuoteRequest::whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->count();
            $manifestCount = Manifest::whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->count();
            $monthData[] = $month->shortMonthName.' - '.$year;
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
                'type' => 'line',
                'height' => 410,
                'dropShadow' => [
                    'enabled' => true,
                    'color' => '#000',
                    'top' => 18,
                    'left' => 7,
                    'blur' => 10,
                    'opacity' => 0.2
                ],
                'toolbar' => [
                    'show' => false
                ],
            ],
            'colors' => ['#77B6EA', '#545454'],
            'dataLabels' => [
                'enabled' => true,
            ],
            'stroke' => [
                'curve' => 'smooth',
            ],
            'title' => [
                'text' => 'Last 1 Year',
            ],
            'grid' => [
                'borderColor' => '#e7e7e7',
                'row' => [
                    'colors' => ['#f3f3f3', 'transparent'],
                    'opacity' => 0.5,
                ],
            ],
            'markers' => [
                'size' => 1,
            ],
            'xaxis' => [
                'categories' => $monthData,
                'title' => [
                    'text' => 'Month',
                ],
                'labels' => [
                    'rotate' => -45,
                ],
            ],
            'yaxis' => [
                'title' => [
                    'text' => 'No of Enquiries',
                ],
            ],
            'legend' => [
                'floating' => true,
                'position' => 'top',
                'offsetX' => -5,
                'offsetY' => -25,
                'horizontalAlign' => 'right',
            ],
        ];
    }

//    protected static string $view = 'filament.widgets.enquiry-flow-year';
}
