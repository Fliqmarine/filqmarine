<?php

namespace App\Http\Livewire\PreAlert;

use App\Enums\ModeArrival;
use App\Models\AirportCode;
use App\Models\EmailAlert;
use App\Models\Manifest;
use App\Models\ManifestDetail;
use App\Models\PreAlert;
use App\Models\PreAlertDetail;
use App\Models\PreAlertRevision;
use App\Models\Stock;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Group;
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
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Icetalker\FilamentTableRepeater\Forms\Components\TableRepeater;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use LivewireUI\Modal\ModalComponent;

class Edit extends ModalComponent implements HasForms
{
    use InteractsWithForms;

    public Manifest $manifest;

    public PreAlert $preAlert;

    public $origin_country, $destination_country, $consignee, $pre_alert_number, $pre_alert_number_2, $pre_alert_name, $pre_alert_etd,
        $pre_alert_eta, $transit_information_detail = [], $media, $comment, $distance, $etd_time, $eta_time, $isOnBoardDelivery = false;

    public $revisionText;

    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    public function mount($preAlertId)
    {
        $this->preAlert = PreAlert::find($preAlertId);
        $this->manifest = Manifest::find($this->preAlert->manifest_id);
        $this->origin_country = $this->manifest->stationCode->country ?? null;
        $this->destination_country = $this->manifest->consignee_details->country ?? null;
        $address = $this->manifest->consignee_address ? $this->manifest->consignee_address : optional($this->manifest->consignee_details)->address;
        $this->consignee = str_replace(
            [
                'â€“', 'â€™', 'â€œ', 'â€˜', 'â€', 'â€¡', 'â„¢', 'â€œ', 'â€˜', 'â€Ÿ',
                '“', '”', '‘', '’', '–', '—', // Add more as necessary
            ],
            [
                '-', "'", '"', "'", '€', '©', '™', '"', "'", '"', // Correct versions
            ],
            $address
        );
        $this->distance = optional($this->preAlert)->distance;
        $this->isOnBoardDelivery = (in_array('Onboard Delivery', $this->manifest->mode_of_arrival) || in_array('Release', $this->manifest->mode_of_arrival)) ? true : false;

        $this->form->fill([
            'pre_alert_number' => $this->preAlert->pre_alert_number,
            'pre_alert_number_2' => $this->preAlert->pre_alert_number_2,
            'pre_alert_name' => $this->preAlert->pre_alert_name,
            'pre_alert_etd' => $this->preAlert->pre_alert_etd,
            'pre_alert_eta' => $this->preAlert->pre_alert_eta,
            'etd_time' => $this->preAlert->etd_time,
            'eta_time' => $this->preAlert->eta_time,
            'transit_information_detail' => $this->preAlert->preAlertDetails,
            'comment' => $this->preAlert->comment,
        ]);
    }

    public function render()
    {
        return view('livewire.pre-alert.edit');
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
                    Textarea::make('consignee')->disabled()->rows(3)->dehydrated()->columnSpan(4),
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
                    })->columnSpan(2),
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
                        ->visible(function () {
                            if ($this->manifest->mode_of_arrival[0] == ModeArrival::OnboardDelivery) {
                                return false;
                            }
                            return true;
                        })->columnSpan(2),
                    DatePicker::make('pre_alert_etd')->label('ETD')->native(false)->reactive()->closeOnDateSelection()->columnSpan(2),
                    TimePicker::make('etd_time')
                        ->label('ETD Time')
                        ->columnSpan(2)
                        ->visible($this->isOnBoardDelivery)
                        ->withoutSeconds() // Show only hours and minutes
                        ->format('H:i')    // 24-hour format (HH:mm)
                        ->closeOnDateSelection(),
                    DatePicker::make('pre_alert_eta')->label('ETA')->native(false)->reactive()->closeOnDateSelection()->columnSpan(2),
                    TimePicker::make('eta_time')
                        ->label('ETA Time')
                        ->columnSpan(2)
                        ->visible($this->isOnBoardDelivery)
                        ->withoutSeconds() // Show only hours and minutes
                        ->format('H:i')   // 24-hour format (HH:mm)
                        ->closeOnDateSelection(),
                    TextInput::make('distance')->columnSpan(2)->required()->numeric(),
                    SpatieMediaLibraryFileUpload::make('media')->label('Upload AWB Document')
                        ->collection('awb_bill')->model($this->preAlert)
                        ->multiple()
                        ->placeholder('Upload')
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
                            DatePicker::make('departure_date')->native(false)->label('Departure Date')->closeOnDateSelection(),
                            TimePicker::make('etd_time')
                                ->label('Departure Time')
                                ->columnSpan(2)
                                ->withoutSeconds() // Show only hours and minutes
                                ->format('H:i')   // 24-hour format (HH:mm)
                                ->closeOnDateSelection(),
                            DatePicker::make('transit_eta')->native(false)->label('Arrival Date')->closeOnDateSelection(),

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

    public function submit()
    {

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


            $this->revisionText = [];
            $revisedETD = Carbon::parse($this->preAlert->pre_alert_etd)->format('Y-m-d');
            $revisedETA = Carbon::parse($this->preAlert->pre_alert_eta)->format('Y-m-d');

            if ($this->preAlert->pre_alert_number != $data['pre_alert_number']) {
                $this->revisionText[] = 'AWB Number Changed from ' . $this->preAlert->pre_alert_number . ' to ' . $data['pre_alert_number'];
            }
            if ($this->preAlert->pre_alert_name && $this->preAlert->pre_alert_name != $data['pre_alert_name']) {
                $this->revisionText[] = 'Airline Name Changed from ' . $this->preAlert->pre_alert_name . ' to ' . $data['pre_alert_name'];
            }
            if ($revisedETD != $data['pre_alert_etd']) {
                $this->revisionText[] = 'ETD Date Changed from ' . $revisedETD . ' to ' . $data['pre_alert_etd'];
            }
            if ($revisedETA != $data['pre_alert_eta']) {
                $this->revisionText[] = 'ETA Date Changed from ' . $revisedETA . ' to ' . $data['pre_alert_eta'];
            }

            $data['weight'] = $weightInTon;
            $data['pieces'] = $pieces;
            $data['freight'] = $freight;
            $data['co2_emission'] = $co2_emission;
            $this->preAlert->update($data);
            $preAlert = $this->preAlert->find($this->preAlert->id);

            PreAlertDetail::wherePreAlertId($this->preAlert->id)->delete();

            $this->form->model($preAlert)->saveRelationships();

            if (count($this->revisionText) > 0){
                $revisionText = implode('<br>', $this->revisionText);

                $pre_alert_revision = PreAlertRevision::wherePreAlertId($this->preAlert->id)->orderByDesc('id')->first();
                $revision_count = $pre_alert_revision->revision+1;
                $revision_no = 'Revised ' . $revision_count;

                $pre_alert_revision = new PreAlertRevision();
                $pre_alert_revision->pre_alert_id = $this->preAlert->id;
                $pre_alert_revision->revision = $revision_count;
                $pre_alert_revision->comment = $revisionText;
                $pre_alert_revision->save();

            }
            EmailAlert::wherePreAlertId($this->preAlert->id)->delete();

            $this->storePreAlertPdf($this->preAlert->id);

            DB::commit();

            Notification::make()
                ->title('PreAlert Updated Successfully')
                ->success()
                ->send();

            $this->closeModal();
            $this->dispatch('preAlertRefresh');
//            return redirect(PreAlertList::getUrl());

        } catch (\Exception $exception) {
            Log::emergency("Exception while updating pre alert " . $exception->getMessage() . " on line " . $exception->getLine());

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

        $revision_table = PreAlertRevision::wherePreAlertId($id)->orderBy('id','desc')->first();
        if (!$revision_table){
            $revision_table = new PreAlertRevision();
            $revision_table->pre_alert_id = $id;
            $revision_table->revision = 0;
            $revision_table->comment = 'Initial';
            $revision_table->save();
        }
        $revised = $revision_table->revision;
        $pre_alert_revisions = PreAlertRevision::wherePreAlertId($id)->get();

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
            'revised' => $revised,
            'pre_alert_revisions' => $pre_alert_revisions,
        ];
        $fileNamePreAdvice = 'Pre Advice ' . $prealert->pre_alert_code . '.pdf';
        $path = public_path('uploads/');

        if (file_exists($path . $fileNamePreAdvice)) {
            unlink($path . $fileNamePreAdvice);
        }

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
            'revised' => $revised,
            'pre_alert_revisions' => $pre_alert_revisions,
        ];
        $fileNameShipping = 'Pre Alert Shipping ' . $prealert->pre_alert_code . '.pdf';
        $path = public_path('uploads/');

        if (file_exists($path . $fileNameShipping)) {
            unlink($path . $fileNameShipping);
        }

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
        $pre_alert_revision = PreAlertRevision::find($revision_table->id);
        $pre_alert_revision->addMedia($path . $fileNamePreAdvice)->toMediaCollection('pre_alert_advice');
        $pre_alert_revision->addMedia($path . $fileNameShipping)->toMediaCollection('pre_alert_shipping');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
