<?php

namespace App\Http\Livewire\AdHocQuote;

use App\Enums\ManifestStatus;
use App\Enums\ModeArrival;
use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Filament\Pages\ManifestList;
use App\Helpers\Helper;
use App\Models\AdHocQuote;
use App\Models\AdHocQuoteDetail;
use App\Models\AirportCode;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\Manifest;
use App\Models\ManifestDetail;
use App\Models\ManifestRevision;
use App\Models\QuoteRequest;
use App\Models\QuoteRequestDetail;
use App\Models\Stock;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use LivewireUI\Modal\ModalComponent;

class ManifestCreate extends ModalComponent implements HasTable
{
    use InteractsWithTable;

    public AdHocQuote $adHocQuote;

    public $client_id, $vessel_id, $station_id, $mode_of_arrival, $activation, $deadline, $notify_party, $linkRef;

    public $consignee_id, $address, $country, $telephone, $email, $consignee_airport_code;

    public $is_quote_request, $agent_instruction, $customer_po_ref;

    public $stockEntry = [], $stockEntryTransit, $manifest_details, $revisionText = [];

    public $totalPcs, $totalWeight, $totalCBM, $totalValue, $is_for_revision;

    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    protected function getFormModel(): string
    {
        return Manifest::class;
    }

    public function mount($adHocQouteId)
    {
        $this->adHocQuote = AdHocQuote::find($adHocQouteId);
        $this->client_id = $this->adHocQuote->client_id;
        $this->vessel_id = AdHocQuoteDetail::whereAdHocQuoteId($adHocQouteId)->groupBy('vessel_id')->pluck('vessel_id')->toArray();
        $this->station_code = $this->adHocQuote->station_id;
        $this->mode_of_arrival = $this->adHocQuote->service_required[0];
        $this->activation = $this->adHocQuote->vessel_eta;
        $this->deadline = $this->adHocQuote->vessel_etd;

        $this->stockEntry = StockEntry::whereStationCode($this->station_code)->whereClient($this->client_id)->whereIn('vessel',$this->vessel_id)
                                        ->whereStatus('Stock')->get();
        foreach ($this->stockEntry as  $stockEntryTransit){
            $this->stockEntryTransit[] = $stockEntryTransit->id;
        }

        $stockIds= $this->stockEntryTransit;
        $this->totalPcs = StockEntry::whereIn('id', $stockIds)->sum('no_of_pieces');
        $this->totalWeight = StockEntry::whereIn('id', $stockIds)->sum('total_weight');
        $this->totalValue = StockEntry::whereIn('id', $stockIds)->get()->sum('usd_amount');
        $this->totalCBM = StockEntryDetail::whereIn('stock_entry_id', $stockIds)->sum('cbm');

        $entries = StockEntry::whereIn('id', $stockIds)->get();
        foreach ($entries as $entry){
            $this->totalValue += $entry->usdValue();
        }

    }

    protected function getFormSchema(): array
    {
        return [
            Group::make()->schema([
                Select::make('linkRef')->label('Temp Invoice No')
                    ->reactive()
                    ->preload()
                    ->options(function(QuoteRequest $query){
                        return $query->groupBy('link_ref_no')->pluck('link_ref_no','link_ref_no')->toArray();
                    })
                    ->searchable()
                    ->placeholder('Select')
                    ->columnSpan(2),
            ])->columns(12),

            Fieldset::make('manifest_details')->label('Manifest Details')->schema([
                Select::make('client_id')->label('Client')
                    ->required()
                    ->relationship('client','name',fn(Builder $query) => $query->where('group_id','1'))
                    ->searchable()
                    ->disabled()
                    ->columnSpan(2),
                Select::make('vessel_id')
                    ->label('Vessel')
                    ->multiple()
                    ->required()
                    ->disabled()
                    ->searchable()
                    ->options(ContactVessel::all()->pluck('vessel_detail', 'id'))->searchable()->columnSpan(2)
                    ->columnSpan(2),
                Select::make('station_code')
                    ->required()
                    ->searchable()
                    ->disabled()
                    ->relationship('stationCode', 'station_code',
                        fn(Builder $query) => $query->whereIn('group_id', [2, 3, 4, 5, 6])->whereNotNull('station_code'))
                    ->columnSpan(2),
                Select::make('mode_of_arrival')
                    ->required()
                    ->options(ModeArrival::asSelectArray())
                    ->searchable()
                    ->columnSpan(2),
                DatePicker::make('activation')->required()->closeOnDateSelection()->columnSpan(2),
                DatePicker::make('deadline')->required()->closeOnDateSelection()->columnSpan(2),])->columns(12),
            Group::make()->schema([
                Fieldset::make('consignee_details')->label('Consignee Details')->schema([

                    Group::make()->schema([
                        Select::make('consignee_id')->label('Consignee')->required()->reactive()
                            ->relationship('consignee_details', 'name', fn(Builder $query) => $query)
                            ->preload()->placeholder('Select')
                            ->searchable()
                            ->afterStateUpdated(function (callable $get, callable $set) {
                                $consignee = $get('consignee_id');
                                if ($consignee) {
                                    $contactList = ContactList::find($consignee);
                                    $set('country', $contactList->country);
                                    $set('consignee_airport_code', $contactList->airport_code);
                                    $set('address', $contactList->address);
                                    $set('email', $contactList->email);
                                    $set('telephone', $contactList->telephone_no);
                                    $set('notify_party', $contactList->notify_party);
                                } else {
                                    $set('country', null);
                                    $set('consignee_airport_code', null);
                                    $set('address', null);
                                    $set('email', null);
                                    $set('telephone', null);
                                    $set('notify_party', null);
                                }
                            })
                            ->getOptionLabelFromRecordUsing(function (ContactList $record) {
                                $result = '<div class="border border-gray-300 shadow-sm rounded-xl p-2 filament-tables-container"><div>' . $record->name . ' - ' . $record->email . ' <span style="float: right">' . optional($record->airPortCodeList)->airport_code . '</span></div>';
                                $result .= '<small>' . $record->address . '</small></div>';
                                return $result;
                            })->allowHtml()
                            ->columnSpan(4),
                        TextInput::make('country')->disabled()->columnSpan(2),
                        Select::make('consignee_airport_code')->label('Airport Code')
                            ->relationship('destinationAirport', 'airport_code', function (Builder $query, callable $get) {
                                if ($get('country')) {
                                    return $query->whereCountryName($get('country'));
                                }
                                return $query;
                            })->preload()
                            ->searchable()
                            ->getOptionLabelFromRecordUsing(fn(AirportCode $record) => $record->airport_code_name)
                            ->required()->columnSpan(2),
                        TextInput::make('email')->columnSpan(2),
                        TextInput::make('telephone')->columnSpan(2),
                    ])->columnSpan(10)->columns(12),

                    Group::make()->schema([
                        Textarea::make('address')->rows(5)
                    ])->columnSpan(3),


                    Group::make()->schema([
                        Textarea::make('notify_party')->rows(5)
                    ])->columnSpan(3),


                ])->columnSpan(12)->columns(12),



            ])->columns(12),
        ];
    }

    protected function getTableQuery(): Builder|Relation
    {
        return StockEntry::query()->whereStatus(StockEntryStatus::ONSTOCK);
    }

    protected function applySearchToTableQuery(Builder $query): Builder
    {
        if ($this->client_id){
            $query->where('client', $this->client_id);
        }
        if ($this->vessel_id){
            $query->whereIn('vessel', $this->vessel_id);
        }
        if ($this->station_code){
            $query->where('station_code', $this->station_code);
        }
        return $query;
    }

    public function render()
    {
        return view('livewire.ad-hoc-quote.manifest-create');
    }

    public function submit()
    {
        $data = $this->form->getState();
        $data['mode_of_arrival'] = (array)$data['mode_of_arrival'];
        $quote_no = Helper::getQuoteNumber();
        if ($this->linkRef){
            $link_ref = $this->linkRef;
        } else {
            $link_ref = Helper::getTemporaryInvNumber();
        }

        try {
            DB::beginTransaction();

            //Create Quote Request

            $quoteRequestCreate = new QuoteRequest();
            $quoteRequestCreate->quote_ref = $quote_no;
            $quoteRequestCreate->link_ref_no = $link_ref;
            $quoteRequestCreate->client_id = $data['client_id'];
            $quoteRequestCreate->vessel_id = $data['vessel_id'];
            $quoteRequestCreate->station_id = $data['station_code'];
            $quoteRequestCreate->destination_airport_code = $data['consignee_airport_code'];
            $quoteRequestCreate->vessel_eta = $data['activation'];
            $quoteRequestCreate->vessel_etd = $data['deadline'];
            $quoteRequestCreate->request_date = now();
            $quoteRequestCreate->service_required = (array)$data['mode_of_arrival'];
            $quoteRequestCreate->created_by = auth()->id();
            $quoteRequestCreate->status = 10;
            $quoteRequestCreate->save();


            $unique_code = Helper::getManifestNumber();
            $mailToken = Str::random(60);

            $data['manifest_code'] = $unique_code;
            $data['is_quote_request'] = 1;
            $data['status'] = ManifestStatus::ManifestCreated;
            $data['created_by'] = auth()->id();
            $data['quote_id'] = $quoteRequestCreate->id;
            $data['mail_pdf_token'] = $mailToken;

            $manifest = Manifest::create($data);
            foreach ($this->stockEntryTransit as $key => $val) {
                if ($val != false) {
                    $vessel = StockEntry::find($val);

                    $manifest_details = new ManifestDetail();
                    $manifest_details->manifest_id = $manifest->id;
                    $manifest_details->contact_vessel_id = $vessel->vessel ?? null;
                    $manifest_details->contact_list_id = $this->client_id ?? null;
                    $manifest_details->stock_entry_id = $val;
                    $manifest_details->save();

                    // status update
                    $stock_entry = StockEntry::find($val);
                    $stock_entry->status = StockEntryStatus::InProcess;
                    $stock_entry->save();
                    // Stock History update

                    // Create Quote Request Detail
                    $quote_request_details = new QuoteRequestDetail();
                    $quote_request_details->quote_request_id = $quoteRequestCreate->id;
                    $quote_request_details->stock_entry_id = $val;
                    $quote_request_details->save();

                    $stockExist = Stock::whereStockId($val)->whereStatus(StockStatus::StockCreated)->first();

                    if ($stockExist) {
                        $stock = Stock::find($stockExist->id);
                        $stock->quote_id = $quoteRequestCreate->id;
                        $stock->manifest_id = $manifest->id;
                        $stock->stock_status = $stock_entry->status;
                        $stock->consignee_id = $manifest->consignee_id;
                        $stock->destination_station_id = $manifest->consignee_details->id;
                        $stock->status = StockStatus::ManifestCreated;
                        $stock->save();
                    }
                }

            }
            $this->adHocQuote->update([
               'link_ref_no' => $quote_no,
                'status' => 1
            ]);
            $this->storeManifestPdf($manifest->id);


            DB::commit();

            Notification::make()
                ->title('Manifest Created Successfully')
                ->success()
                ->send();


            return redirect(ManifestList::getUrl());

        } catch (\Exception $exception) {
            Log::emergency("Exception while updating Manifest " . $exception->getMessage() . " on line " . $exception->getLine());

            Notification::make()
                ->title($exception->getMessage())
                ->warning()
                ->send();
        }


    }

    function storeManifestPdf($id)
    {
        $manifest = Manifest::find($id);
        $manifest_details = ManifestDetail::whereManifestId($id)->get();
        $manifest_detail_stock = ManifestDetail::whereManifestId($id)->first();
        $stock = StockEntry::whereId($manifest_detail_stock->stock_entry_id)->first();
        $stock_details = StockEntryDetail::whereStockEntryId($stock->id)->get();
        $totalPcs = 0;
        $totalWeight = 0;
        $totalCargoValue = 0;
        foreach ($manifest_details as $manifest_detail) {
            $stocks = StockEntry::whereId($manifest_detail->stock_entry_id)->first();
            $totalPcs += $stocks->no_of_pieces;
            $totalWeight += $stocks->total_weight;
            $totalCargoValue += (int)$stocks->cargo_value;
        }
        $getStockId = ManifestDetail::whereManifestId($id)->pluck('stock_entry_id')->toArray();
        $sD = StockEntryDetail::whereIn('stock_entry_id', $getStockId)->get();
        if (count($sD) > 0 and count($sD) <= 10) {
            $pageSizePackage = 1 * 1200;
        } elseif (count($sD) > 10 and count($sD) <= 25) {
            $pageSizePackage = 2 * 1200;
        } elseif (count($sD) > 25 and count($sD) <= 40) {
            $pageSizePackage = 3 * 1200;
        } else {
            $pageSizePackage = 1 * 1200;
        }
        $manifest_revisions = ManifestRevision::whereManifestId($id)->get();

        $data = [
            'page_tile' => 'Manifest',
            'manifest' => $manifest,
            'manifest_details' => $manifest_details,
            'stock' => $stock,
            'stock_details' => $stock_details,
            'totalPcs' => $totalPcs,
            'totalWeight' => $totalWeight,
            'totalCargoValue' => $totalCargoValue,
            'sDs' => $sD,
            'pageSizePackage' => $pageSizePackage,
            'manifest_revisions' => $manifest_revisions,
            'revised' => null,
            'header_date' => $manifest->updated_at,
        ];
        $fileName = $manifest->manifest_code . '-' . time() . '.pdf';
        $path = public_path('uploads/manifest');


        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.manifest.pdf-footer', $data);
        $header = view('pages.manifest.pdf-header', $data);
        $pdf->loadView('pages.manifest.pdf-sample', $data)
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->setOption('footer-html', $footer)
            ->save($path . $fileName);


        $manifest_revision = new ManifestRevision();
        $manifest_revision->manifest_id = $id;
        $manifest_revision->revision = 0;
        $manifest_revision->comment = 'Manifest Created';
        $manifest_revision->save();
        $manifest_revision->addMedia($path . $fileName)->toMediaCollection('manifest_revision');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        // TODO: Implement makeFilamentTranslatableContentDriver() method.
    }
}
