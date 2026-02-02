<?php

namespace App\Filament\Widgets;

use App\Enums\ManifestStatus;
use App\Enums\PreAlertStatus;
use App\Enums\QuoteRequestStatus;
use App\Enums\StageStatus;
use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Filament\Resources\VesselResource;
use App\Filament\Pages\PreAlertList;
use App\Filament\Pages\StockFollowUp;
use App\Filament\Pages\StockList;
use App\Filament\Resources\ContactListResource;
use App\Filament\Resources\FinanceResource;
use App\Filament\Resources\KeyAccountManagerResource;
use App\Filament\Resources\QuoteResource;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\MainInvoice;
use App\Models\Manifest;
use App\Models\PreAlert;
use App\Models\QuoteRequest;
use App\Models\Stock;
use App\Models\StockEntry;
use App\Models\User;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class AdminWidget extends BaseWidget
{
    protected static string $view = 'filament.widgets.admin-widget';
    public $dashboardCountArr = [];

    protected function getColumns(): int
    {
        return 4;
    }

    public function mount(): void
    {
        $totalVessels = ContactVessel::count();
        $activeVessels = Stock::whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished])->groupBy('vessel_id')->whereNotIn('stock_id',['79','80','81','88','99','106','110','111',
            '112','159','192','220','336','337','347','375',
            '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])->get()->count();
        $days90 = Carbon::now()->subDays(30)->format('Y-m-d H:i:s');
        $stocks90Ids = Stock::whereIn('stock_status', [StockEntryStatus::ONSTOCK])
            ->where('created_at', '<', $days90)->whereNotIn('stock_id',['79','80','81','88','99','106','110','111',
                '112','159','192','220','336','337','347','375',
                '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])->groupBy('stock_id')->get()->pluck('stock_id')->toArray();
        $stocks90Count = count(Stock::whereIn('stock_id', $stocks90Ids)->pluck('id')->toArray());
        $stocksMedia = Media::whereModelType('App\Models\StockEntry')->whereCollectionName('stock_documents')
            ->groupBy('model_id')->get()->pluck('model_id')->toArray();
        $stocksMediaCount = Stock::whereIn('stock_id', $stocksMedia)
            ->groupBy('stock_id')->whereNotIn('stock_id',['79','80','81','88','99','106','110','111',
                '112','159','192','220','336','337','347','375',
                '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])->whereNotIn('stock_status',[StockEntryStatus::QuoteRequested])->get()->count();
        $stocksCount = Stock::whereNotIn('stock_id',['79','80','81','88','99','106','110','111',
            '112','159','192','220','336','337','347','375',
            '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])->whereNotIn('stock_status',[StockEntryStatus::QuoteRequested])->groupBy('stock_id')->get()->count();

        $stocks = Stock::whereNotIn('stock_id',['79','80','81','88','99','106','110','111',
            '112','159','192','220','336','337','347','375',
            '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])->whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished])->whereIn('stock_status',[StockEntryStatus::ONSTOCK])->get()->count();
        $stocksWithoutMediaCount = $stocksCount - $stocksMediaCount;
        $stockFollowUpCount = Stock::whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished])->whereActive(0)
            ->groupBy('stock_id')->get()->count();
        $totalWeight = StockEntry::whereNotIn('id',['79','80','81','88','99','106','110','111',
            '112','159','192','220','336','337','347','375',
            '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])->sum('total_weight');
        $quotedStatusCount = QuoteRequest::whereNotIn('status', [QuoteRequestStatus::ClientTariffApproved, QuoteRequestStatus::ManifestCreated, QuoteRequestStatus::QuoteCancelled, QuoteRequestStatus::ClientTariffRejected])->get()->count();
        $manifestedCount = Manifest::all()->count();
        $preAlertCount = PreAlert::whereNotIn('status', [PreAlertStatus::InvoiceCreated])->whereNotIn('stage_status', [StageStatus::Stage4,StageStatus::Stage3])->whereNotIn('status', [PreAlertStatus::InvoiceCreated])->get()->count();
        $pendingInvoiceCount = PreAlert::whereIn('stage_status', [StageStatus::Stage1,StageStatus::Stage2, StageStatus::Stage3])->get()->count();
        $invoiceCount = MainInvoice::whereStatus('Invoice Generated')->where('invoice_type','!=','credit')->count();

        $this->dashboardCountArr['totalVessels'] = $totalVessels;
        $this->dashboardCountArr['activeVessels'] = $activeVessels;
        $this->dashboardCountArr['stocks90Days'] = $stocks90Count;
        $this->dashboardCountArr['stocksWithoutMediaCount'] = $stocksWithoutMediaCount;
        $this->dashboardCountArr['stocksCount'] = $stocksCount;
        $this->dashboardCountArr['stockFollowUpCount'] = $stockFollowUpCount;
        $this->dashboardCountArr['totalWeight'] = $totalWeight;
        $this->dashboardCountArr['quotedStatusCount'] = $quotedStatusCount;
        $this->dashboardCountArr['manifestedCount'] = $manifestedCount;
        $this->dashboardCountArr['preAlertCount'] = $preAlertCount;
        $this->dashboardCountArr['pendingInvoiceCount'] = $pendingInvoiceCount;
        $this->dashboardCountArr['invoiceCount'] = $invoiceCount;
        $this->dashboardCountArr['stocks'] = $stocks;
    }

    protected function getCards(): array
    {
        $currentDate = now()->format('Y-m-d');
        $previousDate = now()->subDays(45)->format('Y-m-d');
        $activeVesselsCount = Manifest::whereBetween('deadline',[$previousDate,$currentDate])->count();
        $contactListCount = ContactList::count();
        $clientsCount = ContactList::where('group_id', '1')->count();
        $hubsCount = ContactList::where('group_id', '2')->count();
        $suppliersCount = ContactList::where('group_id', '8')->count();
        $vesselsCount = ContactVessel::count();
        $activeVesselsCount = ContactVessel::count();
        return [

            Card::make('Clients', ContactList::where('group_id', '1')->count())
                ->Icon('heroicon-o-users')
                ->url(ContactListResource::getUrl('index',['group_id' => 1]))
                ->chart([17, 2, 10, 3, 15, 4, 17])
                ->color('danger'),

            Card::make('Vessels', ContactVessel::count())
                ->Icon('heroicon-o-users')
                ->url(VesselResource::getUrl())
                ->chart([17, 2, 10, 7, 15, 4, 17])
                ->color('success'),

            Card::make('Hub', ContactList::where('group_id', '2')->count())
                ->Icon('heroicon-o-users')
                ->url(ContactListResource::getUrl('index',['group_id' => 2]))
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('warning'),

            Card::make('Suppliers', ContactList::where('group_id', '8')->count())
                ->Icon('heroicon-o-users')
                ->url(ContactListResource::getUrl('index',['group_id' => 8]))
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('danger'),

            Card::make('Key Account Manager', User::role('Key Account Manager')->count())
                ->Icon('heroicon-o-users')
                ->url(KeyAccountManagerResource::getUrl())
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('success'),

            Card::make('Finance', User::role('Finance')->count())
                ->Icon('heroicon-o-users')
                ->url(FinanceResource::getUrl())
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('warning'),

            Card::make('Stocks', StockEntry::whereNot('status', [StockStatus::Finished])->count())
                ->Icon('heroicon-o-building-library')
                ->url(StockList::getUrl())
                ->chart([15, 2, 10, 3, 15, 4, 17])
                ->color('danger'),

            Card::make('Stocks Follow Up', Stock::whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished])->whereActive(0)->count())
                ->Icon('heroicon-o-building-library')
                ->url(StockFollowUp::getUrl())
                ->chart([15, 2, 10, 3, 15, 4, 17])
                ->color('primary'),

            Card::make('Pending Quotes', QuoteRequest::whereNotIn('status', [QuoteRequestStatus::ClientTariffApproved, QuoteRequestStatus::ManifestCreated])->count())
                ->Icon('heroicon-o-document-text')
                ->url(QuoteResource::getUrl())
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('success'),

            Card::make('Ongoing Jobs', Manifest::whereNotIn('status', [ManifestStatus::Completed, ManifestStatus::PreAlertStage4])->count())
                ->Icon('heroicon-o-document-text')
                ->url(PreAlertList::getUrl(['stage'=>StageStatus::Stage3]))
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('danger'),

            Card::make('Pending Invoices', Manifest::whereStatus(ManifestStatus::PreAlertStage4)->count())
                ->Icon('heroicon-o-document-text')
                ->url(PreAlertList::getUrl(['stage'=>StageStatus::Stage4]))
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('danger'),

        ];
    }
}
