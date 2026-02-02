<?php

namespace App\Filament\Widgets;

use App\Enums\ManifestStatus;
use App\Enums\QuoteRequestStatus;
use App\Enums\StageStatus;
use App\Enums\StockStatus;
use App\Filament\Resources\VesselResource;
use App\Filament\Pages\PreAlertList;
use App\Filament\Pages\StockList;
use App\Filament\Resources\ContactListResource;
use App\Filament\Resources\QuoteResource;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\Manifest;
use App\Models\QuoteRequest;
use App\Models\StockEntry;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class AccountManagerWidget extends BaseWidget
{
    protected function getColumns(): int
    {
        return 4;
    }
    protected function getCards(): array
    {
        $contactArr = ContactList::whereJsonContains('opp_manager_id', (string)auth()->id())->pluck('id')->toArray();
        $clientId = ContactList::whereJsonContains('opp_manager_id', (string)auth()->id())->where('group_id', '1')->pluck('id')->toArray();
        return [
            Card::make('Clients', ContactList::whereIn('id',$clientId)->count())
                ->Icon('heroicon-o-users')
                ->url(ContactListResource::getUrl('index',['group_id' => 1]))
                ->chart([17, 2, 10, 3, 15, 4, 17])
                ->color('danger'),
            Card::make('Vessels', ContactVessel::whereIn('contact_list_id',$contactArr)->count())
                ->Icon('heroicon-o-users')
                ->url(VesselResource::getUrl())
                ->chart([17, 2, 10, 7, 15, 4, 17])
                ->color('success'),

            Card::make('Stocks', StockEntry::whereNot('status', [StockStatus::Finished])->whereIn('client',$clientId)->count())
                ->Icon('heroicon-o-building-library')
                ->url(StockList::getUrl())
                ->chart([15, 2, 10, 3, 15, 4, 17])
                ->color('danger'),
//
//            Card::make('Stocks Follow Up', Stock::whereIn('client_id',$clientId)->whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished])->whereActive(0)->count())
//                ->Icon('heroicon-o-library')
//                ->url(StockFollowUp::getUrl())
//                ->chart([15, 2, 10, 3, 15, 4, 17])
//                ->color('primary'),

            Card::make('Pending Quotes', QuoteRequest::whereIn('client_id',$clientId)->whereNotIn('status', [QuoteRequestStatus::ClientTariffApproved, QuoteRequestStatus::ManifestCreated])->count())
                ->Icon('heroicon-o-document-text')
                ->url(QuoteResource::getUrl())
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('success'),

            Card::make('Ongoing Jobs', Manifest::whereIn('client_id',$clientId)->whereNotIn('status', [ManifestStatus::Completed, ManifestStatus::PreAlertStage4])->count())
                ->Icon('heroicon-o-document-text')
                ->url(PreAlertList::getUrl(['stage'=>StageStatus::Stage3]))
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('danger'),

            Card::make('Pending Invoices', Manifest::whereIn('client_id',$clientId)->whereStatus(ManifestStatus::PreAlertStage4)->count())
                ->Icon('heroicon-o-document-text')
                ->url(PreAlertList::getUrl(['stage'=>StageStatus::Stage4]))
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('danger'),
        ];
    }
}
