<?php

namespace App\Http\Livewire\PreAlert;

use App\Enums\ModeArrival;
use App\Models\AirportCode;
use App\Models\Manifest;
use App\Models\PreAlert;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\View;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Icetalker\FilamentTableRepeater\Forms\Components\TableRepeater;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class ViewPrealert extends ModalComponent implements HasForms
{
    use InteractsWithForms;

    public Manifest $manifest;

    public PreAlert $preAlert;

    public $origin_country, $destination_country, $consignee, $pre_alert_number, $pre_alert_number_2, $pre_alert_name, $pre_alert_etd,
        $pre_alert_eta, $transit_information_detail = [], $media, $comment, $distance;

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
        $this->consignee = $this->manifest->consignee_details->address ?? null;
        $this->distance = optional($this->preAlert)->distance;

        $this->form->fill([
            'pre_alert_number' => $this->preAlert->pre_alert_number,
            'pre_alert_number_2' => $this->preAlert->pre_alert_number_2,
            'pre_alert_name' => $this->preAlert->pre_alert_name,
            'pre_alert_etd' => $this->preAlert->pre_alert_etd,
            'pre_alert_eta' => $this->preAlert->pre_alert_eta,
            'transit_information_detail' => $this->preAlert->preAlertDetails,
        ]);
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
                    TextInput::make('origin_country')->disabled()->columnSpan(2),
                    TextInput::make('destination_country')->disabled()->columnSpan(2),
                    Textarea::make('consignee')->disabled()->rows(3)->columnSpan(4),
                    TextInput::make('pre_alert_number')->disabled()->label(function () {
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
                    TextInput::make('pre_alert_number_2')->disabled()->label(function () {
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
                    TextInput::make('pre_alert_name')->disabled()->label(function () {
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
                    DatePicker::make('pre_alert_etd')->label('ETD')->disabled()->reactive()->closeOnDateSelection()->columnSpan(2),
                    DatePicker::make('pre_alert_eta')->label('ETA')->disabled()->reactive()->closeOnDateSelection()->columnSpan(2),
                    TextInput::make('distance')->columnSpan(2)->required(),
                    SpatieMediaLibraryFileUpload::make('media')->label('Upload AWB Document')
                        ->collection('awb_bill')->model($this->preAlert)
                        ->placeholder('Upload')
                        ->multiple()
                        ->disabled()
                        ->columnSpan(4),
                    Textarea::make('comment')->disabled()->label('Comment / Remarks')->rows(3)->columnSpan(4),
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
                                ->disabled()
                                ->relationship('departureAirport', 'id', fn(Builder $query) => $query)
                                ->searchable()
                                ->getOptionLabelFromRecordUsing(fn(AirportCode $record) => $record->airport_code_name),
                            Select::make('destination')->preload()
                                ->label('Destination')
                                ->disabled()
                                ->relationship('destinationAirport', 'id', fn(Builder $query) => $query)
                                ->searchable()
                                ->getOptionLabelFromRecordUsing(fn(AirportCode $record) => $record->airport_code_name),
                            TextInput::make('reference_no')->disabled()->label(function () {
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
                            DatePicker::make('departure_date')->disabled()->label('Departure Date')->closeOnDateSelection(),
                            DatePicker::make('transit_eta')->disabled()->label('Arrival Date')->closeOnDateSelection(),
                            DatePicker::make('transit_ata')->disabled()->label('ATA Date')->closeOnDateSelection(),
                            DatePicker::make('revised_schedule')->disabled()->label('Revised Schedule')->closeOnDateSelection(),
                            TextInput::make('shipment_delay_remark')->disabled()->label('Shipment Delay Remark'),
                        ])->columnSpan(12)->disableItemCreation()->disableItemDeletion()->disableItemMovement()
                ])->columnSpan(12)->columns(12)->visible(function () {

                    if ($this->manifest->mode_of_arrival[0] == ModeArrival::OnboardDelivery) {

                        return false;
                    }
                    return true;
                })
            ])->columnSpan(12)->columns(12)
        ];
    }


    public function render()
    {
        return view('livewire.pre-alert.view-prealert');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
