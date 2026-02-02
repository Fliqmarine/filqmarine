<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\VesselResource;
use App\Filament\Pages\Client\OnGoingShipment;
use App\Filament\Pages\Client\PendingQuotes;
use App\Filament\Pages\Client\VesselList;
use App\Filament\Resources\InvoiceResource;
use App\Helpers\Helper;
use App\Models\ContactVessel;
use App\Models\MainInvoice;
use App\Models\Manifest;
use App\Models\QuoteRequest;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;
use Illuminate\Support\Facades\Auth;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 0;

    protected function getCards(): array
    {
        if(Auth::user()->hasRole('Client User')){
            $vesselsCount = ContactVessel::whereIn('id', Auth::user()->client_vessel_id)->count();
        } else {
            $vesselsCount = ContactVessel::whereContactListId(Helper::contactListId(auth()->id()))->count();
        }

        $invoicesCount = MainInvoice::whereClientId(Helper::contactListId(auth()->id()))->count();



            return [
                    Card::make('My Vessels', $vesselsCount)
                        ->Icon('heroicon-o-plus-circle')
                        ->url(VesselList::getUrl())
                        ->chart([17, 16, 14, 15, 14, 13, 12])
                        ->color('danger'),
                    Card::make('On Going Shipments', Manifest::whereClientId(Helper::contactListId(auth()->id()))->count())
                        ->Icon('heroicon-o-plus-circle')
                        ->url(OnGoingShipment::getUrl())
                        ->chart([17, 16, 14, 15, 14, 13, 12])
                        ->color('warning'),
                    Card::make('Pending Quotes', QuoteRequest::whereClientId(Helper::contactListId(auth()->id()))->count())
                        ->Icon('heroicon-o-building-library')
                        ->url(PendingQuotes::getUrl())
                        ->chart([15, 4, 10, 2, 12, 4, 12])
                        ->color('success'),
                    Card::make('Invoices', $invoicesCount)
                        ->Icon('heroicon-o-building-library')
                        ->url(InvoiceResource::getUrl())
                        ->chart([15, 4, 10, 2, 12, 4, 12])
                        ->color('info'),


//                Card::make('Clients', ContactList::where('group_id', '1')->count())
//                    ->Icon('heroicon-o-users')
//                    ->chart([7, 2, 10, 3, 15, 4, 17])
//                    ->color('danger'),
//
//                Card::make('Hub', ContactList::where('group_id', '2')->count())
//                    ->Icon('heroicon-o-users')
//                    ->chart([7, 2, 10, 3, 15, 4, 17])
//                    ->color('success'),
//
//                Card::make('Suppliers', ContactList::where('group_id', '8')->count())
//                    ->Icon('heroicon-o-users')
//                    ->chart([7, 2, 10, 3, 15, 4, 17])
//                    ->color('danger'),
//
//                Card::make('Key Account Manager', User::role('Key Account Manager')->count())
//                    ->Icon('heroicon-o-users')
//                    ->chart([7, 2, 10, 3, 15, 4, 17])
//                    ->color('danger'),
//
//                Card::make('Finance', User::role('Finance')->count())
//                    ->Icon('heroicon-o-users')
//                    ->chart([7, 2, 10, 3, 15, 4, 17])
//                    ->color('danger'),
//
//                Card::make('Vessels', ContactVessel::count())
//                    ->Icon('heroicon-o-users')
//                    ->chart([17, 2, 10, 7, 15, 4, 17])
//                    ->color('success'),
//
//                Card::make('Stocks', StockEntry::whereNot('status', 'Delivered')->count())
//                    ->Icon('heroicon-o-users')
//                    ->chart([15, 2, 10, 3, 15, 4, 17])
//                    ->color('warning'),
//
//
//                Card::make('Manifest', Manifest::count())
//                    ->Icon('heroicon-o-users')
//                    ->chart([17, 2, 10, 7, 15, 4, 17])
//                    ->color('success'),
//
//                Card::make('Pre Alert', PreAlert::count())
//                    ->Icon('heroicon-o-users')
//                    ->chart([15, 2, 10, 3, 15, 4, 17])
//                    ->color('warning'),

            ];
    }
}
