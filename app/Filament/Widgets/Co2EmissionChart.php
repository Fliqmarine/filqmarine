<?php

namespace App\Filament\Widgets;

use App\Enums\StageStatus;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\Manifest;
use App\Models\PreAlert;
use App\Models\QuoteRequest;
use App\Models\User;
use Carbon\Carbon;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class Co2EmissionChart extends ApexChartWidget
{

    protected static string $view = 'filament.widgets.co2-emission-chart';

    protected int | string | array $columnSpan = 2;

    protected static ?string $chartId = 'Co2EmissionChart';

    public $airwaysWeight, $airwaysCo2Emission, $seawaysWeight, $seawaysCo2Emission, $roadwaysWeight,
        $roadwaysCo2Emission, $totalWeight, $totalCo2Emission, $vessel;

    public $client_id;

    public function mount(): void
    {
        $this->client_id = optional(ContactList::whereGroupId('1')->whereUserId(auth()->id())->first())->id;
//        $this->optionsChecksum = $this->generateOptionsChecksum();
        $date = Carbon::now()->subYear()->format('Y-m-d');
        $this->airwaysWeight = PreAlert::whereFreight('Air')->where('created_at', '>=', $date)->sum('weight');
        $this->airwaysCo2Emission = PreAlert::whereFreight('Air')->where('created_at', '>=', $date)->sum('co2_emission');
        $this->seawaysWeight = PreAlert::whereFreight('Sea')->where('created_at', '>=', $date)->sum('weight');
        $this->seawaysCo2Emission = PreAlert::whereFreight('Sea')->where('created_at', '>=', $date)->sum('co2_emission');
        $this->roadwaysWeight = PreAlert::whereFreight('Road')->where('created_at', '>=', $date)->sum('weight');
        $this->roadwaysCo2Emission = PreAlert::whereFreight('Road')->where('created_at', '>=', $date)->sum('co2_emission');
        if($this->client_id){
            $this->airwaysWeight = PreAlert::whereClientId($this->client_id)->whereFreight('Air')->where('created_at', '>=', $date)->sum('weight');
            $this->airwaysCo2Emission = PreAlert::whereClientId($this->client_id)->whereFreight('Air')->where('created_at', '>=', $date)->sum('co2_emission');
            $this->seawaysWeight = PreAlert::whereClientId($this->client_id)->whereFreight('Sea')->where('created_at', '>=', $date)->sum('weight');
            $this->seawaysCo2Emission = PreAlert::whereClientId($this->client_id)->whereFreight('Sea')->where('created_at', '>=', $date)->sum('co2_emission');
            $this->roadwaysWeight = PreAlert::whereClientId($this->client_id)->whereFreight('Road')->where('created_at', '>=', $date)->sum('weight');
            $this->roadwaysCo2Emission = PreAlert::whereClientId($this->client_id)->whereFreight('Road')->where('created_at', '>=', $date)->sum('co2_emission');
        }
        $this->totalWeight = $this->airwaysWeight + $this->seawaysWeight + $this->roadwaysWeight;
        $this->totalCo2Emission = $this->airwaysCo2Emission + $this->seawaysCo2Emission + $this->roadwaysCo2Emission;
    }

    public function updated()
    {
        $this->client_id = optional(ContactList::whereGroupId('1')->whereUserId(auth()->id())->first())->id;
        $date = Carbon::now()->subYear()->format('Y-m-d');
        if ($this->vessel) {
            $this->airwaysWeight = PreAlert::whereFreight('Air')->whereJsonContains('vessel_id', (string) $this->vessel)->where('created_at', '>=', $date)->sum('weight');
            $this->airwaysCo2Emission = PreAlert::whereFreight('Air')->whereJsonContains('vessel_id', (string) $this->vessel)->where('created_at', '>=', $date)->sum('co2_emission');
            $this->seawaysWeight = PreAlert::whereFreight('Sea')->whereJsonContains('vessel_id', (string) $this->vessel)->where('created_at', '>=', $date)->sum('weight');
            $this->seawaysCo2Emission = PreAlert::whereFreight('Sea')->whereJsonContains('vessel_id', (string) $this->vessel)->where('created_at', '>=', $date)->sum('co2_emission');
            $this->roadwaysWeight = PreAlert::whereFreight('Road')->whereJsonContains('vessel_id', (string) $this->vessel)->where('created_at', '>=', $date)->sum('weight');
            $this->roadwaysCo2Emission = PreAlert::whereFreight('Road')->whereJsonContains('vessel_id', (string) $this->vessel)->where('created_at', '>=', $date)->sum('co2_emission');

            if($this->client_id){

                $this->airwaysWeight = PreAlert::whereClientId($this->client_id)->whereFreight('Air')->whereJsonContains('vessel_id', (string) $this->vessel)->where('created_at', '>=', $date)->sum('weight');
                $this->airwaysCo2Emission = PreAlert::whereClientId($this->client_id)->whereFreight('Air')->whereJsonContains('vessel_id', (string) $this->vessel)->where('created_at', '>=', $date)->sum('co2_emission');
                $this->seawaysWeight = PreAlert::whereClientId($this->client_id)->whereFreight('Sea')->whereJsonContains('vessel_id', (string) $this->vessel)->where('created_at', '>=', $date)->sum('weight');
                $this->seawaysCo2Emission = PreAlert::whereClientId($this->client_id)->whereFreight('Sea')->whereJsonContains('vessel_id', (string) $this->vessel)->where('created_at', '>=', $date)->sum('co2_emission');
                $this->roadwaysWeight = PreAlert::whereClientId($this->client_id)->whereFreight('Road')->whereJsonContains('vessel_id', (string) $this->vessel)->where('created_at', '>=', $date)->sum('weight');
                $this->roadwaysCo2Emission = PreAlert::whereClientId($this->client_id)->whereFreight('Road')->whereJsonContains('vessel_id', (string) $this->vessel)->where('created_at', '>=', $date)->sum('co2_emission');
            }
            $this->totalWeight = $this->airwaysWeight + $this->seawaysWeight + $this->roadwaysWeight;
            $this->totalCo2Emission = $this->airwaysCo2Emission + $this->seawaysCo2Emission + $this->roadwaysCo2Emission;
        } else {
            $this->airwaysWeight = PreAlert::whereFreight('Air')->where('created_at', '>=', $date)->sum('weight');
            $this->airwaysCo2Emission = PreAlert::whereFreight('Air')->where('created_at', '>=', $date)->sum('co2_emission');
            $this->seawaysWeight = PreAlert::whereFreight('Sea')->where('created_at', '>=', $date)->sum('weight');
            $this->seawaysCo2Emission = PreAlert::whereFreight('Sea')->where('created_at', '>=', $date)->sum('co2_emission');
            $this->roadwaysWeight = PreAlert::whereFreight('Road')->where('created_at', '>=', $date)->sum('weight');
            $this->roadwaysCo2Emission = PreAlert::whereFreight('Road')->where('created_at', '>=', $date)->sum('co2_emission');

            if($this->client_id){
                $this->airwaysWeight = PreAlert::whereClientId($this->client_id)->whereFreight('Air')->where('created_at', '>=', $date)->sum('weight');
                $this->airwaysCo2Emission = PreAlert::whereClientId($this->client_id)->whereFreight('Air')->where('created_at', '>=', $date)->sum('co2_emission');
                $this->seawaysWeight = PreAlert::whereClientId($this->client_id)->whereFreight('Sea')->where('created_at', '>=', $date)->sum('weight');
                $this->seawaysCo2Emission = PreAlert::whereClientId($this->client_id)->whereFreight('Sea')->where('created_at', '>=', $date)->sum('co2_emission');
                $this->roadwaysWeight = PreAlert::whereClientId($this->client_id)->whereFreight('Road')->where('created_at', '>=', $date)->sum('weight');
                $this->roadwaysCo2Emission = PreAlert::whereClientId($this->client_id)->whereFreight('Road')->where('created_at', '>=', $date)->sum('co2_emission');
            }
            $this->totalWeight = $this->airwaysWeight + $this->seawaysWeight + $this->roadwaysWeight;
            $this->totalCo2Emission = $this->airwaysCo2Emission + $this->seawaysCo2Emission + $this->roadwaysCo2Emission;
        }
    }

    protected function getFormSchema(): array
    {
        return [
            Group::make()->schema([
                Select::make('vessel')->options(function(){
                    if($this->client_id){
                        return ContactVessel::whereContactListId($this->client_id)->orderBy('vessel_name')->pluck('vessel_name', 'id')->toArray();
                    }
                    return ContactVessel::orderBy('vessel_name')->pluck('vessel_name', 'id')->toArray();
                })
                    ->columnSpan(2)->searchable()->reactive()
            ])->columns(12)
        ];
    }

    protected function getFilters(): ?array
    {
        return [
            Select::make('vessel')
                ->label('Vessel')
                ->options(function () {
                    if ($this->client_id) {
                        return ContactVessel::whereContactListId($this->client_id)->orderBy('vessel_name')->pluck('vessel_name', 'id')->toArray();
                    }
                    return ContactVessel::orderBy('vessel_name')->pluck('vessel_name', 'id')->toArray();
                })
                ->searchable()
                ->reactive()
                ->afterStateUpdated(function ($state) {
                    $this->vessel = $state;
                }),
        ];
    }

    protected function getOptions(): array
    {

        $monthData = [];
        $airWeightData = [];
        $airCo2Data = [];
        $seaWeightData = [];
        $seaCo2Data = [];
        $roadWeightData = [];
        $roadCo2Data = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::today()->startOfMonth()->subMonth($i);
            $year = Carbon::today()->startOfMonth()->subMonth($i)->format('y');
            $startDate = $month->format('Y-m-d');
            $endDate = $month->endOfMonth()->format('Y-m-d');
            if ($this->vessel) {
                $airwaysWeightCount = PreAlert::whereFreight('Air')->whereJsonContains('vessel_id', (string) $this->vessel)->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->sum('weight');
                $airwaysCo2Emission = PreAlert::whereFreight('Air')->whereJsonContains('vessel_id', (string) $this->vessel)->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->sum('co2_emission');
                $seawaysWeightCount = PreAlert::whereFreight('Sea')->whereJsonContains('vessel_id', (string) $this->vessel)->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->sum('weight');
                $seawaysCo2Emission = PreAlert::whereFreight('Sea')->whereJsonContains('vessel_id', (string) $this->vessel)->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->sum('co2_emission');
                $roadwaysWeightCount = PreAlert::whereFreight('Road')->whereJsonContains('vessel_id', (string) $this->vessel)->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->sum('weight');
                $roadwaysCo2Emission = PreAlert::whereFreight('Road')->whereJsonContains('vessel_id', (string) $this->vessel)->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->sum('co2_emission');
                if($this->client_id){
                    $airwaysWeightCount = PreAlert::whereClientId($this->client_id)->whereFreight('Air')->whereJsonContains('vessel_id', (string) $this->vessel)->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->sum('weight');
                    $airwaysCo2Emission = PreAlert::whereClientId($this->client_id)->whereFreight('Air')->whereJsonContains('vessel_id', (string) $this->vessel)->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->sum('co2_emission');
                    $seawaysWeightCount = PreAlert::whereClientId($this->client_id)->whereFreight('Sea')->whereJsonContains('vessel_id', (string) $this->vessel)->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->sum('weight');
                    $seawaysCo2Emission = PreAlert::whereClientId($this->client_id)->whereFreight('Sea')->whereJsonContains('vessel_id', (string) $this->vessel)->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->sum('co2_emission');
                    $roadwaysWeightCount = PreAlert::whereClientId($this->client_id)->whereFreight('Road')->whereJsonContains('vessel_id', (string) $this->vessel)->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->sum('weight');
                    $roadwaysCo2Emission = PreAlert::whereClientId($this->client_id)->whereFreight('Road')->whereJsonContains('vessel_id', (string) $this->vessel)->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->sum('co2_emission');
                }
            } else {
                $airwaysWeightCount = PreAlert::whereFreight('Air')->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->sum('weight');
                $airwaysCo2Emission = PreAlert::whereFreight('Air')->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->sum('co2_emission');
                $seawaysWeightCount = PreAlert::whereFreight('Sea')->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->sum('weight');
                $seawaysCo2Emission = PreAlert::whereFreight('Sea')->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->sum('co2_emission');
                $roadwaysWeightCount = PreAlert::whereFreight('Road')->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->sum('weight');
                $roadwaysCo2Emission = PreAlert::whereFreight('Road')->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->sum('co2_emission');

                if($this->client_id){
                    $airwaysWeightCount = PreAlert::whereClientId($this->client_id)->whereFreight('Air')->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->sum('weight');
                    $airwaysCo2Emission = PreAlert::whereClientId($this->client_id)->whereFreight('Air')->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->sum('co2_emission');
                    $seawaysWeightCount = PreAlert::whereClientId($this->client_id)->whereFreight('Sea')->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->sum('weight');
                    $seawaysCo2Emission = PreAlert::whereClientId($this->client_id)->whereFreight('Sea')->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->sum('co2_emission');
                    $roadwaysWeightCount = PreAlert::whereClientId($this->client_id)->whereFreight('Road')->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->sum('weight');
                    $roadwaysCo2Emission = PreAlert::whereClientId($this->client_id)->whereFreight('Road')->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->get()->sum('co2_emission');
                }
            }
            $monthData[] = $month->shortMonthName.' - '.$year;
            $airWeightData[] = round($airwaysWeightCount/1000000, 2);
            $airCo2Data[] = round($airwaysCo2Emission/1000000, 2);
            $seaWeightData[] = round($seawaysWeightCount/1000000, 2);
            $seaCo2Data[] = round($seawaysCo2Emission/1000000, 2);
            $roadWeightData[] = round($roadwaysWeightCount/1000000, 2);
            $roadCo2Data[] = round($roadwaysCo2Emission/1000000, 2);
        }

        return [
            'series' => [
                [
                    'name' => 'Weight - Air',
                    'data' => $airWeightData
                ],
                [
                    'name' => 'CO2 - Air',
                    'data' => $airCo2Data
                ],
                [
                    'name' => 'Weight - Sea',
                    'data' => $seaWeightData
                ],
                [
                    'name' => 'CO2 - Sea',
                    'data' => $seaCo2Data
                ],
                [
                    'name' => 'Weight - Road',
                    'data' => $roadWeightData
                ],
                [
                    'name' => 'CO2 - Road',
                    'data' => $roadCo2Data
                ]
            ],
            'chart' => [
                'type' => 'bar',
                'height' => 410,
                'stacked' => true,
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

                'labels' => [
                    'formatter' => '(val, index) => {
                                        return val.toString();
                                        }',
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
                'categories' => $monthData,
                'labels' => [
                    'rotate' => -45,
                ],
            ],
        ];
    }

    public function getCachedOptions(): array
    {
        return $this->getOptions();
    }

}
