<?php

namespace App\Http\Livewire\PreAlert;

use App\Enums\ManifestStatus;
use App\Enums\ModeArrival;
use App\Enums\StageStatus;
use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Filament\Pages\PreAlertAllStage;
use App\Filament\Pages\PreAlertList;
use App\Models\AirportCode;
use App\Models\Manifest;
use App\Models\ManifestDetail;
use App\Models\PreAlert;
use App\Models\PreAlertDetail;
use App\Models\PreAlertRevision;
use App\Models\Stock;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\View;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Icetalker\FilamentTableRepeater\Forms\Components\TableRepeater;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use LivewireUI\Modal\ModalComponent;

class Create extends ModalComponent implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public Manifest $manifest;

    public bool $isSending = false;

    public $origin_country, $destination_country, $consignee, $pre_alert_number, $pre_alert_number_2, $pre_alert_name, $pre_alert_etd,
        $pre_alert_eta, $transit_information_detail = [], $media = [], $comment, $vessel_id = [], $distance, $etd_time, $eta_time, $isOnBoardDelivery = false;

    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    protected function rules(): array
    {
        return [
            'pre_alert_number' => 'required',
            'pre_alert_etd' => 'required|date',
            'pre_alert_eta' => 'required|date|after_or_equal:pre_alert_etd',
            'distance' => 'required|numeric|min:1',
            // Add other field rules as needed
        ];
    }

    public function mount($manifestId)
    {
        $this->manifest = Manifest::find($manifestId);
        $address = $this->manifest->consignee_address ? $this->manifest->consignee_address : optional($this->manifest->consignee_details)->address;
        $this->vessel_id = $this->manifest->vessel_id ?? null;
        $this->origin_country = $this->manifest->stationCode->station_country_detail ?? null;
        $this->destination_country = $this->manifest->consignee_details->station_country_detail ?? null;
        $this->consignee = optional($this->manifest->consignee_details)->name."\n".str_replace(
                [
                    'â€“', 'â€™', 'â€œ', 'â€˜', 'â€', 'â€¡', 'â„¢', 'â€œ', 'â€˜', 'â€Ÿ',
                    '“', '”', '‘', '’', '–', '—', // Add more as necessary
                ],
                [
                    '-', "'", '"', "'", '€', '©', '™', '"', "'", '"', // Correct versions
                ],
                $address
            );
        if ($this->manifest->mode_of_arrival[0] == ModeArrival::OnboardDelivery) {
            $this->pre_alert_number = $this->manifest->manifest_code;
        }
        $this->isOnBoardDelivery = (in_array('Onboard Delivery', $this->manifest->mode_of_arrival) || in_array('Release', $this->manifest->mode_of_arrival)) ? true : false;
        $this->transit_information_detail[] = [
            'departure' => null,
            'destination' => null,
            'reference_no' => null,
            'departure_date' => null,
            'transit_eta' => null,
            'transit_ata' => null,
            'revised_schedule' => null,
            'shipment_delay_remark' => null,
        ];
    }

    public function render()
    {
        return view('livewire.pre-alert.create');
    }

    protected function getFormModel(): string
    {
        return PreAlert::class;
    }

    protected function getFormSchema(): array
    {
        return [
            Group::make()->schema([
                Fieldset::make('pre_alert_details')->label('PreAlert Details')->schema([
                    TextInput::make('origin_country')->disabled()->dehydrated()->columnSpan(2),
                    TextInput::make('destination_country')->disabled()->dehydrated()->columnSpan(2),
                    RichEditor::make('consignee')->disabled()->dehydrated()->disableAllToolbarButtons()->columnSpan(4),
                    TextInput::make('pre_alert_number')->label(function () {
                        if ($this->manifest->mode_of_arrival[0] == ModeArrival::Air) {
                            return 'M AWB Number';
                        }
                        if ($this->manifest->mode_of_arrival[0] == ModeArrival::Sea) {
                            return 'M BL Number';
                        }
                        if ($this->manifest->mode_of_arrival[0] == ModeArrival::Courier) {
                            return 'AWB Number';
                        }
                        if ($this->manifest->mode_of_arrival[0] == ModeArrival::Truck) {
                            return 'Truck Details';
                        }
                        if ($this->manifest->mode_of_arrival[0] == ModeArrival::OnboardDelivery) {
                            return 'Manifest Number';
                        }
                        return 'AWB Number';
                    })
                        ->required()->columnSpan(2),
                    TextInput::make('pre_alert_number_2')->label(function () {
                        if ($this->manifest->mode_of_arrival[0] == ModeArrival::Air) {
                            return 'H AWB Number';
                        }
                        if ($this->manifest->mode_of_arrival[0] == ModeArrival::Sea) {
                            return 'H BL Number';
                        }
                        return 'AWB Number';
                    })
                        ->visible(function () {
                            if ($this->manifest->mode_of_arrival[0] == ModeArrival::Air or $this->manifest->mode_of_arrival[0] == ModeArrival::Sea) {
                                return true;
                            }
                            return false;
                        })
                        ->columnSpan(2),
                    TextInput::make('pre_alert_name')->label(function () {
                        if ($this->manifest->mode_of_arrival[0] == ModeArrival::Air) {
                            return 'Airline Name';
                        }
                        if ($this->manifest->mode_of_arrival[0] == ModeArrival::Sea) {
                            return 'Carriers';
                        }
                        if ($this->manifest->mode_of_arrival[0] == ModeArrival::Courier) {
                            return 'Courier Name';
                        }
                        if ($this->manifest->mode_of_arrival[0] == ModeArrival::Truck) {
                            return 'Transport Doc Number';
                        }
                        return 'Airline Name';
                    })
                        ->required()
                        ->visible(function () {
                            if ($this->manifest->mode_of_arrival[0] == ModeArrival::OnboardDelivery) {
                                return false;
                            }
                            return true;
                        })->columnSpan(2),
                    DatePicker::make('pre_alert_etd')->label('ETD')
                        ->native(false)
                        ->closeOnDateSelection()->columnSpan(2)
                        ->required(),
                    TimePicker::make('etd_time')
                        ->label('ETD Time')
                        ->visible($this->isOnBoardDelivery)
                        ->columnSpan(2)
                        ->withoutSeconds() // Show only hours and minutes
                        ->format('H:i')    // 24-hour format (HH:mm)
                        ->closeOnDateSelection(),
                    DatePicker::make('pre_alert_eta')->label('ETA')
                        ->native(false)
                        ->closeOnDateSelection()->columnSpan(2)
                        ->required(),
                    TimePicker::make('eta_time')
                        ->label('ETA Time')
                        ->visible($this->isOnBoardDelivery)
                        ->columnSpan(2)
                        ->withoutSeconds() // Show only hours and minutes
                        ->format('H:i')   // 24-hour format (HH:mm)
                        ->closeOnDateSelection(),
                    TextInput::make('distance')->columnSpan(2)->required()->numeric(),
                    SpatieMediaLibraryFileUpload::make('media')->label('Upload Document')->collection('awb_bill')
                        ->multiple()
                        ->required()
                        ->placeholder('Upload')
                    ->saveUploadedFileUsing(function (TemporaryUploadedFile $file, $record) {
                        $extension = $file->getClientOriginalExtension();
                        return $record
                            ->addMedia($file->getRealPath())
                            ->usingFileName('pre-alert-doc.' . $extension)   // 🔹 static filename
                            ->usingName('pre-alert-doc')                     // 🔹 media name
                            ->toMediaCollection('awb_bill');
                    })
                        ->columnSpan(4),
                    Textarea::make('comment')->label('Comment / Remarks')->rows(3)->columnSpan(4),
                ])->columnSpan(4)->columns(4),
                Fieldset::make('stock_details')->label('Stock Details')->schema([
                    View::make('forms.stock-table')->columnSpan(8)
                ])->columnSpan(8)->columns(8),
                Fieldset::make('transit_information')->label('Transit Information')->schema([
                    TableRepeater::make('transit_information_detail')->label('')
                        ->relationship('preAlertDetails')
                        ->schema([
                            Select::make('departure')->preload()
                            ->label('Origin')
                                ->relationship('departureAirport', 'id', fn(Builder $query) => $query)
                                ->searchable()
                                ->getOptionLabelFromRecordUsing(fn(AirportCode $record) => $record->airport_code_name),
                            Select::make('destination')->preload()
                                ->label('Destination')
                                ->relationship('destinationAirport', 'id', fn(Builder $query) => $query)
                                ->searchable()
                                ->getOptionLabelFromRecordUsing(fn(AirportCode $record) => $record->airport_code_name),
                            TextInput::make('reference_no')->label(function () {
                                if ($this->manifest->mode_of_arrival[0] == ModeArrival::Air) {
                                    return 'Flight Detail';
                                }
                                if ($this->manifest->mode_of_arrival[0] == ModeArrival::Sea) {
                                    return 'Ship Detail';
                                }
                                if ($this->manifest->mode_of_arrival[0] == ModeArrival::Truck) {
                                    return 'Truck Detail';
                                }
                                return 'Flight Detail';
                            }),
                            DatePicker::make('departure_date')
                                ->native(false)
                                ->label('Departure Date')->closeOnDateSelection(),
                            TimePicker::make('etd_time')
                                ->label('Departure Time')
                                ->columnSpan(2)
                                ->withoutSeconds() // Show only hours and minutes
                                ->format('H:i')   // 24-hour format (HH:mm)
                                ->closeOnDateSelection(),
                            DatePicker::make('transit_eta')
                                ->native(false)
                                ->label('Arrival Date')->closeOnDateSelection(),

                            TimePicker::make('eta_time')
                                ->label('ETA Time')
                                ->columnSpan(2)
                                ->withoutSeconds() // Show only hours and minutes
                                ->format('H:i')   // 24-hour format (HH:mm)
                                ->closeOnDateSelection(),
                            DatePicker::make('transit_ata')->native(false)->label('ATA Date')->closeOnDateSelection(),
                            DatePicker::make('revised_schedule')->native(false)->label('Revised Schedule')->closeOnDateSelection(),
                            TextInput::make('shipment_delay_remark')->label('Shipment Delay Remark'),
                        ])->createItemButtonLabel('+ Add to Transit Information')->columnSpan(12)
                ])->columnSpan(12)->columns(12)->visible(function () {

                    if ($this->manifest->mode_of_arrival[0] == ModeArrival::OnboardDelivery) {

                        return false;
                    }
                    return true;
                })
            ])->columnSpan(12)->columns(12)
        ];
    }

    protected function getTableQuery(): Builder|Relation
    {
        return ManifestDetail::whereManifestId($this->manifest->id);
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('stockEntry.supplierName.name')->label('Supplier'),

            TextColumn::make('stockEntry.vessel_po_no')->label('PO NO'),

            TextColumn::make('stockEntry.cargoDesc.description')->label('Description'),

            TextColumn::make('stockEntry.stock_entry_no')->label('Stock ID'),

            TextColumn::make('stockEntry.no_of_pieces')->label('PKGS'),

            TextColumn::make('stockEntry.total_weight')->label('Weight (KGS)'),

            TextColumn::make('stockEntry.cargo_value')->suffix(function (ManifestDetail $record){
                $code = $record->stockEntry->currencyName->code ?? ' ';
                return ' '.$code;
            })->formatStateUsing(function (ManifestDetail $record){
                $cargo_value = number_format($record->stockEntry->cargo_value,'2') ?? ' ';
                return $cargo_value;
            })->label('Value')->default(0),
        ];
    }

    public function submit()
    {
        $this->validate();
        if ($this->isSending) return;

        $this->isSending = true;

        $data = $this->form->getState();
        try {
            DB::beginTransaction();

            $stock = Stock::whereManifestId($this->manifest->id)->pluck('stock_id')->toArray();
            $pieces = StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('pieces');
            $weight = StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('weight');
            $freight = 'Air';
            $co2_emission = 0;
            $weightInTon = round($weight/1000,2);
            if($this->manifest->mode_of_arrival[0] == ModeArrival::Air || $this->manifest->mode_of_arrival[0] == ModeArrival::Courier){
                $freight = 'Air';
                $co2_emission = 602 * $data['distance'] * $weightInTon;
            }
            if(in_array(ModeArrival::Sea,$this->manifest->mode_of_arrival)){
                $freight = 'Sea';
                $co2_emission = 8 * $data['distance'] * $weightInTon;
            }
            if($this->manifest->mode_of_arrival[0] == ModeArrival::Truck || $this->manifest->mode_of_arrival[0] == ModeArrival::OnboardDelivery || $this->manifest->mode_of_arrival[0] == ModeArrival::InternalRelease){
                $freight = 'Road';
                $co2_emission = 62 * $data['distance'] * $weightInTon;
            }

//            $data['pre_alert_code'] = Helper::getPreAlertNumber();
            $data['pre_alert_code'] = $this->manifest->manifest_code;
            $data['manifest_id'] = $this->manifest->id;
            $data['client_id'] = $this->manifest->client_id;
            $data['vessel_id'] = $this->vessel_id;
            $data['quote_id'] = $this->manifest->quote_id ?? null;
            $data['temp_inv_no'] = $this->manifest->quote->link_ref_no ?? null;
            $data['status'] = ManifestStatus::PreAlertCreated;
            $data['stage_status'] = StageStatus::Stage1;
            $data['weight'] = $weightInTon;
            $data['pieces'] = $pieces;
            $data['freight'] = $freight;
            $data['co2_emission'] = $co2_emission;
            $data['created_by'] = auth()->id();
            $data['key_account_manager_id'] = optional($this->manifest)->created_by;

            $preAlert = PreAlert::create($data);
            $this->form->model($preAlert)->saveRelationships();
//        $data['vessel_id'] = $this->manifest->client_id;


            //update stock entry status to transit
            $manifestDetails = ManifestDetail::whereManifestId($this->manifest->id)->pluck('stock_entry_id')->toArray();
            foreach ($manifestDetails as $stockId) {
                // Stage 2 Logic
//                Helper::stage2Logic($stockId);

                $stock_entry = StockEntry::find($stockId);
                $stock_entry->status = StockEntryStatus::TRANSIT;
                $stock_entry->save();

                // Stock History update
//                $stockExist = Stock::whereStockId($stock_entry->id)->whereStatus(StockStatus::ManifestCreated)->first();
                $stockExist = Stock::whereStockId($stock_entry->id)->whereManifestId($this->manifest->id)->first();
                if ($stockExist) {
                    $stock = Stock::find($stockExist->id);
                    $stock->pre_alert_id = $preAlert->id;
                    $stock->stock_status = $stock_entry->status;
                    $stock->status = StockStatus::PreAlertCreated;
                    $stock->save();
                }
            }

            //update manifest status to prealert created
            $manifest = Manifest::find($this->manifest->id);
            $manifest->status = ManifestStatus::PreAlertCreated;
            $manifest->save();

            $this->storePreAlertPdf($preAlert->id);

            DB::commit();

            Notification::make()
                ->title('PreAlert Created Successfully')
                ->success()
                ->send();

            $this->closeModal();
            return redirect(PreAlertAllStage::getUrl());

        }
        catch (\Exception $exception) {
            Log::emergency("Exception while creating pre alert " . $exception->getMessage() . " on line " . $exception->getLine());

            Notification::make()
                ->title($exception->getMessage() . " on line " . $exception->getLine())
                ->warning()
                ->send();
        }

    }

    function storePreAlertPdf($id)
    {
        $prealert = PreAlert::find($id);
        $preAlertDetails = PreAlertDetail::wherePreAlertId($id)->get();
        $manifest = Manifest::find($prealert->manifest_id);
        $manifest_details = ManifestDetail::whereManifestId($prealert->manifest_id)->get();
        $manifest_detail_single = ManifestDetail::whereManifestId($prealert->manifest_id)->first();
        $stock = StockEntry::find($manifest_detail_single->stock_entry_id);

        $totalCargoCW= 0;
        $totalCargoPcs= 0;
        $totalWeight= 0;
        foreach ($manifest_details as $manifest_detail){
            $stocks = StockEntry::whereId($manifest_detail->stock_entry_id)->first();
            $getTotalCW = \App\Models\StockEntryDetail::whereStockEntryId($manifest_detail->stock_entry_id)->sum('cw_courier');
            $totalCargoPcs += $stocks->no_of_pieces;
            $totalWeight += $stocks->total_weight;
            $totalCargoCW += $getTotalCW;
        }


        $data = [
            'page_title' => 'PreAlert ' . $prealert->pre_alert_code,
            'prealert' => $prealert,
            'preAlertDetails' => $preAlertDetails,
            'manifest' => $manifest,
            'manifest_details' => $manifest_details,
            'stock' => $stock,
            'totalWeight' => $totalWeight,
            'totalCargoCW' => $totalCargoCW,
            'totalCargoPcs' => $totalCargoPcs,
            'header_date' => $prealert->updated_at,
            'revised' => null,
        ];
        $fileNamePreAdvice = 'Pre Advice ' . $prealert->pre_alert_code.$prealert->id . '.pdf';
        $path = public_path('uploads/');

        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.pre-alert.pdf-footer', $data);
        $header = view('pages.pre-alert.pdf-header-transit', $data);
        $pdf->loadView('pages.pre-alert.transit-info-test', $data)
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->setOption('footer-html', $footer)
            ->save($path . $fileNamePreAdvice);



        $getStockId = ManifestDetail::whereManifestId($prealert->manifest_id)->pluck('stock_entry_id')->toArray();
        $stock_packing_list = StockEntryDetail::whereIn('stock_entry_id',$getStockId)->get();
        $totalWeight= 0;
        foreach ($manifest_details as $manifest_detail){
            $stocks = StockEntry::whereId($manifest_detail->stock_entry_id)->first();
            $totalWeight += $stocks->total_weight;
        }

        $data = [
            'page_title' => 'PreAlert Shipping Invoice ' . $prealert->pre_alert_code,
            'prealert' => $prealert,
            'preAlertDetails' => $preAlertDetails,
            'manifest' => $manifest,
            'manifest_details' => $manifest_details,
            'stock' => $stock,
            'stock_packing_lists' => $stock_packing_list,
            'totalWeight' => $totalWeight,
            'header_date' => $prealert->updated_at,
            'revised' => null,
        ];
        $fileNameShipping = 'Pre Alert Shipping ' . $prealert->pre_alert_code . '.pdf';
        $path = public_path('uploads/');

        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.pre-alert.pdf-footer', $data);
        $header = view('pages.pre-alert.pdf-header', $data);
        $pdf->loadView('pages.pre-alert.shipping-invoice-test', $data)
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->setOption('footer-html', $footer)
            ->save($path . $fileNameShipping);

        $pre_alert_revision = new PreAlertRevision();
        $pre_alert_revision->pre_alert_id = $id;
        $pre_alert_revision->revision = 0;
        $pre_alert_revision->comment = 'Pre Alert Created';
        $pre_alert_revision->save();
        $pre_alert_revision->addMedia($path . $fileNamePreAdvice)->toMediaCollection('pre_alert_advice');
        $pre_alert_revision->addMedia($path . $fileNameShipping)->toMediaCollection('pre_alert_shipping');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
