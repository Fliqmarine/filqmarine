<?php

namespace App\Filament\Resources\VesselResource\Pages;

use App\Filament\Resources\VesselResource;
use App\Filament\Widgets\DashboardTable;
use App\Filament\Widgets\MapWidget;
use App\Filament\Widgets\StatsOverviewWidget;
use App\Models\ContactVessel;
use Filament\Pages\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Str;

class ListVessels extends ListRecords
{
    protected static string $resource = VesselResource::class;

//    protected function shouldPersistTableFiltersInSession(): bool
//    {
//        return true;
//    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Create Vessel')->modalWidth('full')->mutateFormDataUsing(function (array $data): array {

                $prefix = 'VC';
                $contact_last_id = ContactVessel::orderByDesc('id')->first('vessel_code');
                $contact_id_tmp = collect($contact_last_id)->count() > 0 && $contact_last_id->vessel_code != "" ? substr($contact_last_id->vessel_code,
                    strlen($prefix)) : "0000";
                $data['vessel_code'] = $prefix . sprintf('%05d', intval($contact_id_tmp) + 1);
                $data['slug'] = Str::slug($data['vessel_name']);

                return $data;

            }),
        ];
    }

//    protected function getHeaderWidgets(): array
//    {
//        $dashboardWidgets = [];
//
//        if(Auth::user()->hasRole('Client')){
//            $dashboardWidgets = [
//                AccountWidget::class,
//                StatsOverviewWidget::class,
////                MapWidget::class,
//                DashboardTable::class,
//            ];
//        }
//        if(Auth::user()->hasRole('Super Admin')){
//            $dashboardWidgets = [
//                AccountWidget::class,
////                StatsOverviewWidget::class,
////                MapWidget::class,
////                DashboardTable::class,
//            ];
//        }
//        return $dashboardWidgets;
//    }
}
