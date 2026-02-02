<?php

namespace App\Filament\Widgets;

use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Helpers\Helper;
use App\Models\Manifest;
use App\Models\PreAlert;
use App\Models\Stock;
use App\Models\StockEntry;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class HubWidget extends BaseWidget
{
    protected function getCards(): array
    {
        return [
//            Card::make('Manifest', Manifest::count())
//                ->Icon('heroicon-o-users')
//                ->chart([17, 2, 10, 7, 15, 4, 17])
//                ->color('success'),
//
//            Card::make('Pre Alert', PreAlert::count())
//                ->Icon('heroicon-o-users')
//                ->chart([15, 2, 10, 3, 15, 4, 17])
//                ->color('warning'),
//
//            Card::make('stock', StockEntry::whereStationCode(Helper::ContactListid(auth()->id()))->count())
//                ->Icon('heroicon-o-users')
//                ->chart([15, 2, 10, 3, 15, 4, 17])
//                ->color('danger'),


            Card::make(
                'stock list',
                Stock::query()
                    ->when(auth()->user()->hasRole('Agent'), function ($q) {
                        $q->whereOriginStationId(Helper::contactListId(auth()->id()));
                    })
                    ->when(auth()->user()->hasRole('Client'), function ($q) {
                        $q->whereClientId(Helper::contactListId(auth()->id()))
                            ->whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished]);
                    })
                    ->when(auth()->user()->hasRole('Client User'), function ($q) {
                        $q->whereIn('vessel_id', auth()->user()->client_vessel_id)
                            ->whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished]);
                    })
                    ->whereNotIn('stock_id', [
                        '79','80','81','88','99','106','110','111','112','159','192','220','336','337','347','375',
                        '403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22',
                        '21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472',
                        '460','459','372','356','345','334','333','332','331','330','267','200','189','187','177',
                        '165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655',
                        '1398','254','381','516','1221'
                    ])
                    ->whereIn('stock_status', [
                        StockEntryStatus::ONSTOCK,
                        StockEntryStatus::NEW,
                        StockEntryStatus::HOLD,
                        StockEntryStatus::LANDEDGOODS,
                        StockEntryStatus::TRANSIT,
                        StockEntryStatus::PENDING,
                        StockEntryStatus::STORAGE,
                        StockEntryStatus::InProcess,
                    ])
                    ->count()
            )
                ->icon('heroicon-o-users')
                ->chart([15, 2, 10, 3, 15, 4, 17])
                ->color('primary'),

            Card::make(
                'stock followup',
                Stock::query()
                    ->whereActive(0)
                    ->when(auth()->user()->hasRole('Agent'), function ($q) {
                        $q->whereOriginStationId(Helper::contactListId(auth()->id()));
                    })
                    ->whereNotIn('stock_status', [
                        StockStatus::Completed,
                        StockStatus::Finished,
                        'Unknown JadyStock'
                    ])
                    ->whereNotIn('stock_id', [
                        '79','80','81','88','99','106','110','111','112','159','192','220','336','337','347','375',
                        '403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22',
                        '21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472',
                        '460','459','372','356','345','334','333','332','331','330','267','200','189','187','177',
                        '165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655',
                        '1398','254','381','516'
                    ])
                    ->count()
            )
                ->icon('heroicon-o-users')
                ->chart([15, 2, 10, 3, 15, 4, 17])
                ->color('warning'),

        ];
    }
}
