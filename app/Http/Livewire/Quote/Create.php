<?php

namespace App\Http\Livewire\Quote;

use App\Enums\ModeArrival;
use App\Enums\QuoteRequestStatus;
use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Filament\Pages\QuoteFollowup;
use App\Helpers\Helper;
use App\Models\AirportCode;
use App\Models\ContactVessel;
use App\Models\QuoteRequest;
use App\Models\QuoteRequestDetail;
use App\Models\StockCharge;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\CheckboxColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use LivewireUI\Modal\ModalComponent;

class Create extends ModalComponent implements HasTable, HasForms
{
    use InteractsWithForms;
    use InteractsWithTable;

    public $client_id, $vessel_id, $station_id, $service_required, $origin_airport_code, $destination_airport_code,
        $vessel_eta, $vessel_etd, $comment, $linkRef;

    public $selectedStock = [], $stockEntry = [], $selectedStockIds = [];

    public $totalPcs, $totalWeight, $totalCBM, $totalValue;

    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    public static function closeModalOnClickAway(): bool
    {
        return false;
    }

    public function mount($selectedStock = null, $linkRef = null)
    {
        if ($selectedStock){
            $this->selectedStock = $selectedStock;
            $this->client_id = $this->selectedStock[0]['client_id'];
            $this->station_id = $this->selectedStock[0]['origin_station_id'];
            foreach ($this->selectedStock as $stockEntry){
                $this->vessel_id[] = $stockEntry['vessel_id'];
                $this->stockEntry[$stockEntry['stock_id']] = (string)$stockEntry['stock_id'];
            }
        }
        if ($linkRef){
            $this->linkRef = $linkRef;
            $quoteExist = QuoteRequest::whereLinkRefNo($linkRef)->first();
            $this->client_id = $quoteExist->client_id;
        }
        $stockIds = array_values($this->stockEntry);

        $this->totalPcs = StockEntry::whereIn('id', $stockIds)->sum('no_of_pieces');
        $this->totalWeight = StockEntry::whereIn('id', $stockIds)->sum('total_weight');
        $this->totalValue = StockEntry::whereIn('id', $stockIds)->get()->sum('usd_amount');
        $this->totalCBM = StockEntryDetail::whereIn('stock_entry_id', $stockIds)->sum('cbm');

        $entries = StockEntry::whereIn('id', $stockIds)->get();
        foreach ($entries as $entry){
            $this->totalValue += $entry->usdValue();
        }
    }

    public function render()
    {
        return view('livewire.quote.create');
    }

    protected function getFormModel(): string
    {
        return QuoteRequest::class;
    }

    protected function getFormSchema(): array
    {
        return [
            Fieldset::make('quote_request_details')->label('Quote Request Details')->schema([
                Select::make('client_id')->reactive()
                    ->relationship('clientName', 'name', fn (Builder $query) => $query->where('group_id', 1))
                    ->searchable()
                    ->preload()
                    ->required()->columnSpan(2),
                Select::make('vessel_id')->multiple()->reactive()->placeholder('Search')
                    ->options(ContactVessel::all()->pluck('vessel_detail','id'))->label('Vessel')
                    ->searchable()->columnSpan(2)->required(),
                Select::make('station_id')->label('Station')->required()->reactive()
                    ->relationship('stationName', 'station_code',
                        fn (Builder $query) => $query->whereIn('group_id', [2,3,4,5,6])->whereNotNull('station_code'))
                    ->preload()->placeholder('Select')
                    ->searchable()
                    ->columnSpan(2),
                Select::make('service_required')->multiple()->label('Mode of Transport')->required()
                    ->options(ModeArrival::asSelectArray())->searchable()->columnSpan(2),
                DatePicker::make('vessel_eta')->label('Activation Date')->columnSpan(2)->closeOnDateSelection(),
                DatePicker::make('vessel_etd')->label('Deadline Date')->columnSpan(2)->closeOnDateSelection()->required(),
                Select::make('origin_airport_code')
                    ->preload()
                    ->relationship('originAirport', 'airport_code', fn (Builder $query) => $query)
                    ->searchable()
                    ->getOptionLabelFromRecordUsing(fn (AirportCode $record) => $record->airport_code_name)
                    ->columnSpan(2),
                Select::make('destination_airport_code')
                    ->preload()
                    ->relationship('destinationAirport', 'airport_code', fn (Builder $query) => $query)
                    ->searchable()
                    ->getOptionLabelFromRecordUsing(fn (AirportCode $record) => $record->airport_code_name)
                    ->required()->columnSpan(2),
                Textarea::make('comment')->label('Comments / Remarks')->columnSpan(6)->rows(2)
            ])->columns(12)
        ];
    }

    protected function getTableQuery(): Builder|Relation
    {
        return StockEntry::query()->whereStatus(StockEntryStatus::ONSTOCK);
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    protected function applySearchToTableQuery(Builder $query): Builder
    {
        if ($this->client_id){
            $query->where('client', $this->client_id);
        }
        if ($this->vessel_id){
            $query->whereIn('vessel', $this->vessel_id);
        }
        if ($this->station_id){
            $query->where('station_code', $this->station_id);
        }
        return $query;
    }

    public function updated($value)
    {

        if ($value === 'client_id' or $value === 'vessel_id' or $value === 'station_id') {
            $this->stockEntry = [];
        }
        $stockIds = array_values($this->stockEntry);
        $this->selectedStockIds = $stockIds;

//        dd($this->client_id, $this->vessel_id, $this->station_id, $stockIds);
        $this->totalPcs = StockEntry::whereIn('id', $stockIds)->sum('no_of_pieces');
        $this->totalWeight = StockEntry::whereIn('id', $stockIds)->sum('total_weight');
        $this->totalValue = StockEntry::whereIn('id', $stockIds)->get()->sum('usd_amount');
        $this->totalCBM = StockEntryDetail::whereIn('stock_entry_id', $stockIds)->sum('cbm');

        $entries = StockEntry::whereIn('id', $stockIds)->get();
        foreach ($entries as $entry){
            $this->totalValue += $entry->usdValue();
        }

    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('vesselName.vessel_name')->label('Vessel'),

            TextColumn::make('stock_entry_no')->label('Stock ID'),

            TextColumn::make('stationName.station_code')->label('Station'),

            TextColumn::make('arrival_date')->label('Date')->date('d-m-Y'),

            TextColumn::make('supplierName.name')->label('Supplier'),

            TextColumn::make('vessel_po_no')->label('PO NO'),

            TextColumn::make('no_of_pieces')->label('PKGS'),

            TextColumn::make('total_weight')->label('Weight (KGS)'),

            TextColumn::make('cargo_value')->suffix(function (StockEntry $record){
                $code = $record->currencyName->code ?? ' ';
                return ' '.$code;
            })->label('Value')->default(0),

            BadgeColumn::make('status')->label('Stock Status')
                ->colors([
                    'success',
                    'danger' => fn ($state): bool => $state === StockEntryStatus::SHIPPED,
                    'warning' => fn ($state): bool => $state === [StockEntryStatus::TRANSIT, StockEntryStatus::InProcess, StockStatus::CustomClearance],
                    'primary' => fn ($state): bool => $state === StockEntryStatus::QuoteRequested,
                ]),

            CheckboxColumn::make('is_select')->label('')
        ];
    }

//    protected function getTableContentFooter(): ?View
//    {
//        $data = [
//            'selectedRec' => $this->getSelectedTableRecords()->sum('id')
//        ];
//        return view('tables.stock-list-footer', $data);
//    }

    public function submit()
    {
        $data = $this->form->getState();
        try {
            DB::beginTransaction();
        $data['vessel_id']= StockEntry::whereIn('id', $this->selectedStockIds)->groupBy('vessel')->pluck('vessel')->toArray();

        $quote_no = Helper::getQuoteNumber();
        if ($this->linkRef){
            $link_ref = $this->linkRef;
        } else {
            $link_ref = Helper::getTemporaryInvNumber();
        }

        $data['quote_ref'] = $quote_no;
        $data['link_ref_no'] = $link_ref;
        $data['request_date'] = now();
        $data['status'] = QuoteRequestStatus::HubPending;
        $data['created_by'] = auth()->id();

//        dd($data);
        $quote_request = QuoteRequest::create($data);
        $this->form->model($quote_request)->saveRelationships();


        foreach ($this->stockEntry as $key => $val) {
            if ($val != false) {

                // status update
//                $stock_entry = StockEntry::find($val);
//                $stock_entry->status = StockEntryStatus::QuoteRequested;
//                $stock_entry->save();

                $quote_request_details = new QuoteRequestDetail();
                $quote_request_details->quote_request_id = $quote_request->id;
                $quote_request_details->stock_entry_id = $val;
                $quote_request_details->save();

                // Stock History update
//                $stockExist = Stock::whereStockId($val)->whereStatus(StockStatus::StockCreated)->first();
//
//                if ($stockExist) {
//                    $stock = Stock::find($stockExist->id);
//                    $stock->quote_id = $quote_request->id;
//                    $stock->stock_status = $stock_entry->status;
//                    $stock->status = StockStatus::QuoteRequestCreated;
//                    $stock->save();
//                }
            }

        }

            $this->storeQuotePdf($quote_request->id);
            $this->storeQuoteDetailPdf($quote_request->id);

            DB::commit();


        Notification::make()
            ->title('Quote Requested Successfully')
            ->success()
            ->send();

        $this->closeModal();

        return redirect(QuoteFollowup::getUrl());

        } catch (\Exception $exception) {
            Log::emergency("Exception while creating quote " . $exception->getMessage() . " on line " . $exception->getLine());

            Notification::make()
                ->title($exception->getMessage())
                ->warning()
                ->send();
        }
    }

    function storeQuotePdf($id)
    {
        $quoteRequest = QuoteRequest::find($id);
        $quoteStock = QuoteRequestDetail::whereQuoteRequestId($id)->pluck('stock_entry_id')->toArray();
//        $quoteStock = Stock::whereIn('stock_id',$stock_entry_id)->pluck('stock_id')->toArray();
        $stockEntry = StockEntry::whereIn('id',$quoteStock)->get();
        $stockCharges = StockCharge::whereIn('stock_entry_id',$quoteStock)->get();
        $totalValue = 0;
        $entries = StockCharge::whereIn('stock_entry_id',$quoteStock)->get();
        foreach ($entries as $entry){
            $totalValue += $entry->usdValue();
        }
        $data = [
            'page_title' => 'Quote ' . $quoteRequest->quote_ref,
            'quoteRequest' => $quoteRequest,
            'quoteStock' => $quoteStock,
            'stockEntry' => $stockEntry,
            'stockCharges' => $stockCharges,
            'totalValue' => $totalValue
        ];
        $fileName = $quoteRequest->quote_ref.'-'.time().'.pdf';
        $path = public_path('uploads/quote');
        $html = view('pages.quote.quote-pdf',$data)->render();
//        return $html;


        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.quote.pdf-footer');
        $header = view('pages.quote.pdf-header',$data);
        $pdf->loadView('pages.quote.quote-pdf',$data)
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->save($path . $fileName);



        $quoteRequest->addMedia($path . $fileName)->toMediaCollection('quote_pdf');
    }



    function storeQuoteDetailPdf($id)
    {
        $quoteRequest = QuoteRequest::find($id);
//        $quoteStock = Stock::whereQuoteId($id)->pluck('stock_id')->toArray();

        $quoteStock = QuoteRequestDetail::whereQuoteRequestId($id)->pluck('stock_entry_id')->toArray();
        $stockEntry = StockEntry::whereIn('id',$quoteStock)->get();
        $data = [
            'page_title' => 'Quote ' . $quoteRequest->quote_ref,
            'quoteRequest' => $quoteRequest,
            'quoteStock' => $quoteStock,
            'stockEntry' => $stockEntry
        ];
        $fileName = $quoteRequest->quote_ref.'-'.time().'.pdf';
        $path = public_path('uploads/quote_cargo');
        $html = view('pages.quote.quote-cargo-pdf',$data)->render();
//        return $html;


        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.quote.pdf-footer');
        $header = view('pages.quote.pdf-header',$data);
        $pdf->loadView('pages.quote.quote-cargo-pdf',$data)
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->save($path . $fileName);



        $quoteRequest->addMedia($path . $fileName)->toMediaCollection('quote_detail_pdf');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
