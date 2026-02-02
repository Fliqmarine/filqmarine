<?php

namespace App\Http\Livewire\AdHocQuote;

use App\Enums\ModeArrival;
use App\Enums\PackageType;
use App\Filament\Resources\AdHocQuoteResource;
use App\Helpers\Helper;
use App\Models\AdHocQuote;
use App\Models\AdHocQuoteDetail;
use App\Models\AirportCode;
use App\Models\ContactVessel;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use LivewireUI\Modal\ModalComponent;

class Create extends ModalComponent implements HasTable
{
    use InteractsWithTable;

    public $client_id, $vessel_id, $station_id, $service_required, $origin_airport_code, $destination_airport_code,
        $vessel_eta, $vessel_etd, $comment, $linkRef;

    public $totalPcs, $totalWeight, $totalCBM, $totalValue, $cargo_details = [], $vesselList;


    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    public static function closeModalOnClickAway(): bool
    {
        return false;
    }

    protected function getFormModel(): string
    {
        return AdHocQuote::class;
    }

    public function mount($linkRef = null)
    {
        $this->cargo_details[] = [
            'vessel_id' => null,
            'length' => null,
            'width' => null,
            'height' => null,
            'weight' => null,
            'pieces' => null,
            'dg' => null,
            'medicine' => null,
            'package_type' => null,
            'repacking_status' => null,
            'cw_air' => null,
            'cw_courier' => null,
            'cbm' => null,
        ];


        if ($linkRef){
            $this->linkRef = $linkRef;
            $quoteExist = AdHocQuote::whereLinkRefNo($linkRef)->first();
            $this->client_id = $quoteExist->client_id;
        }

        $this->vesselList = [];
    }

    public static function calculate($get, $set)
    {
        $l = $get('length') > 0 ? $get('length') : 0;
        $w = $get('width') > 0 ? $get('width') : 0;
        $h = $get('height') > 0 ? $get('height') : 0;
        $p = $get('pieces') > 0 ? $get('pieces') : 0;
        $cbm = $l * $w * $h * $p / 1000000;
        $cw_air = $l * $w * $h * $p / 6000;
        $cw_courier = $l * $w * $h * $p / 5000;
        $set('cbm', $cbm);
        $set('cw_air', $cw_air);
        $set('cw_courier', $cw_courier);
    }

    public function updated($value)
    {
        if ($value === 'client_id') {
            $this->vesselList = ContactVessel::whereContactListId($this->client_id)->get()->pluck('vessel_detail','id');
        }
    }

    protected function getFormSchema(): array
    {
        return [
            Fieldset::make('ad_hoc_quote_details')->label('Ad Hoc Quote Details')->schema([
                Select::make('client_id')->reactive()
                    ->relationship('clientName', 'name', fn (Builder $query) => $query->where('group_id', 1))
                    ->searchable()
                    ->label('Client Name')
                    ->preload()
                    ->afterStateUpdated(fn (callable $set) => $set('vessel_id', null))
                    ->required()->columnSpan(2),
                Select::make('station_id')->label('Station')->required()->reactive()
                    ->relationship('stationName', 'station_code',
                        fn (Builder $query) => $query->whereIn('group_id', [2,3,4,5,6])->whereNotNull('station_code'))
                    ->preload()->placeholder('Select')
                    ->searchable()
                    ->columnSpan(2),
                Select::make('service_required')->multiple()->label('Mode of Transport')
                    ->options(ModeArrival::asSelectArray())->searchable()->columnSpan(2),
                DatePicker::make('vessel_eta')->label('Activation Date')->columnSpan(2)->closeOnDateSelection(),
                DatePicker::make('vessel_etd')->label('Deadline Date')->columnSpan(2)->closeOnDateSelection()->required(),
                Select::make('origin_airport_code')
                    ->preload()
                    ->relationship('originAirport', 'airport_code', fn (Builder $query) => $query)
                    ->searchable()
                    ->label('Origin Airportcode')
                    ->getOptionLabelFromRecordUsing(fn (AirportCode $record) => $record->airport_code_name)
                    ->columnSpan(2),
                Select::make('destination_airport_code')
                    ->preload()
                    ->relationship('destinationAirport', 'airport_code', fn (Builder $query) => $query)
                    ->searchable()
                    ->label('Destination Airportcode')
                    ->getOptionLabelFromRecordUsing(fn (AirportCode $record) => $record->airport_code_name)
                    ->required()->columnSpan(2),
                Textarea::make('comment')->label('Comments / Remarks')->columnSpan(6)->rows(2)
            ])->columns(12),

            Card::make()->schema([
                Repeater::make('cargo_details')->label('Cargo Details')
                    ->relationship('adHocQuoteDetails')
                    ->schema([

                        Group::make()->schema([
                            Select::make('vessel_id')->reactive()->placeholder('Search')
                                ->options(function () {
                                    $clientSelected = $this->client_id;
                                    if ($clientSelected) {
                                        return ContactVessel::whereContactListId($clientSelected)->get()->pluck('vessel_detail','id');
                                    }
                                    return ContactVessel::all()->pluck('vessel_detail','id');

                                })->label('Vessel')
                                ->searchable()->columnSpan(2)->required(),
                        ])->columnSpan(2)->columns(2),
                        Group::make()->schema([
                            TextInput::make('length')->label('Length')->required()
                                ->reactive()
                                ->hintIcon(function (callable $get){
                                    $l = $get('length') ?? 0;
                                    if ($l > 200){
                                        return 'heroicon-s-exclamation-circle';
                                    }
                                    return null;
                                })
                                ->afterStateUpdated(function (callable $get, callable $set){
                                    self::calculate($get, $set);
                                    $l = $get('length') ?? 0;
                                    if ($l > 200){
                                        Notification::make()
                                            ->title('Length exceeded 200cms')
                                            ->actions([
                                                Action::make('close')
                                                    ->button()
                                                    ->close(),
                                            ])
                                            ->warning()
                                            ->send();
                                    }
                                })
                                ->columnSpan(2),
                            TextInput::make('width')->label('Width')->required()
                                ->reactive()
                                ->hintIcon(function (callable $get){
                                    $w = $get('width') ?? 0;
                                    if ($w > 200){
                                        return 'heroicon-s-exclamation-circle';
                                    }
                                    return null;
                                })
                                ->afterStateUpdated(function (callable $get, callable $set){
                                    self::calculate($get, $set);
                                    $w = $get('width') ?? 0;
                                    if ($w > 200){
                                        Notification::make()
                                            ->title('Width exceeded 200cms')
                                            ->actions([
                                                Action::make('close')
                                                    ->button()
                                                    ->close(),
                                            ])
                                            ->warning()
                                            ->send();
                                    }
                                })
                                ->columnSpan(2),
                            TextInput::make('height')->label('Height')->required()
                                ->reactive()
                                ->hintIcon(function (callable $get){
                                    $h = $get('height') ?? 0;
                                    if ($h > 155){
                                        return 'heroicon-s-exclamation-circle';
                                    }
                                    return null;
                                })
                                ->afterStateUpdated(function (callable $get, callable $set){
                                    self::calculate($get, $set);
                                    $h = $get('height') ?? 0;
                                    if ($h > 155){
                                        Notification::make()
                                            ->title('Height exceeded 155cms')
                                            ->actions([
                                                Action::make('close')
                                                    ->button()
                                                    ->close(),
                                            ])
                                            ->warning()
                                            ->send();
                                    }
                                })
                                ->columnSpan(2),
                            TextInput::make('pieces')->label('Pieces')->required()
                                ->reactive()
                                ->afterStateUpdated(fn (callable $get, callable $set) => self::calculate($get, $set))
                                ->columnSpan(2),
                            TextInput::make('weight')->label('Weight')->required()
                                ->columnSpan(2),
                        ])->columnSpan(4)->columns(10),
                        Group::make()->schema([
                            Checkbox::make('dg')->label('DG')->columnSpan(1),
                            Checkbox::make('repacking_status')->label('Repacking Status')->columnSpan(1),
                            Checkbox::make('medicine')->label('Medicine')->columnSpan(2),
//                            TextInput::make('chargeable_weight')->label('Chargeable Weight')->columnSpan(1),
                        ])->columnSpan(2)->columns(2),
                        Group::make()->schema([
                            Select::make('package_type')->label('Package Type')
//                                    ->required(function () {
//                                    if (auth()->user()->hasRole('Agent')){
//                                        return true;
//                                    }
//                                    return false;
//                                })
                                ->options(PackageType::asSelectArray())->columnSpan(2),
                            TextInput::make('cbm')->label('CBM')->disabled()->columnSpan(1),
                            TextInput::make('cw_air')->label('CWT AIR')->disabled()->columnSpan(1),
                            TextInput::make('cw_courier')->label('CWT COURIER')->disabled()->columnSpan(1),
                        ])->columnSpan(4)->columns(6),

                    ])
                    ->createItemButtonLabel('+ Add Cargo Detail')
//                        ->dehydrated()
//                        ->disableLabel()
                    ->columnSpan(12)
                    ->columns(12),
            ])->columnSpan(12)->columns(12),
        ];
    }

    public function render()
    {
        return view('livewire.ad-hoc-quote.create');
    }

    public function submit()
    {
        $data = $this->form->getState();
        try {
            DB::beginTransaction();
            $client_id = $data['client_id'];

            $quote_no = Helper::getAdHocQuoteNumber();
            if ($this->linkRef){
                $link_ref = $this->linkRef;
            } else {
                $link_ref = Helper::getTemporaryInvAdHocQouteNumber();
            }

            $data['quote_ref'] = $quote_no;
            $data['link_ref_no'] = $link_ref;
            $data['request_date'] = now();
            $data['status'] = 0;
            $data['created_by'] = auth()->id();

            $adHocQuote = AdHocQuote::create($data);
            $this->form->model($adHocQuote)->saveRelationships();
            AdHocQuoteDetail::whereAdHocQuoteId($adHocQuote->id)->update([
                'client_id' => $client_id,
                'status' => 0,
            ]);

            $this->storeAdHocQuotePdf($adHocQuote->id);
            $this->storeAdHocQuotePdfSave($adHocQuote->id);
            $this->storeAdHocQuoteCargoPdf($adHocQuote->id);

            DB::commit();

            Notification::make()
                ->title('Ad Hoc Quote Created Successfully')
                ->success()
                ->send();

            $this->closeModal();

            return redirect(AdHocQuoteResource::getUrl());

        } catch (\Exception $exception) {
            Log::emergency("Exception while creating ad hoc quote " . $exception->getMessage() . " on line " . $exception->getLine());

            Notification::make()
                ->title($exception->getMessage())
                ->warning()
                ->send();
        }
    }

    function storeAdHocQuotePdf($id)
    {
        $adHocQuote = AdHocQuote::find($id);
        $data = [
            'page_title' => 'Ad Hoc Quote ' . $adHocQuote->quote_ref,
            'adHocQuote' => $adHocQuote
        ];
        $fileName = $adHocQuote->quote_ref.'-'.time().'.pdf';
        $path = public_path('uploads/ad_hoc_quote');


        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.ad-hoc-quote.pdf-footer');
        $header = view('pages.ad-hoc-quote.pdf-header');
        $pdf->loadView('pages.ad-hoc-quote.ad-hoc-pdf',$data)
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->save($path . $fileName);



        $adHocQuote->addMedia($path . $fileName)->toMediaCollection('adHocQuoteMedia');
    }

    public function storeAdHocQuotePdfSave($id)
    {
        $quoteRequest = AdHocQuote::find($id);
        $data = [
            'page_title' => 'Ad Hoc Quote ' . $quoteRequest->quote_ref,
            'quoteRequest' => $quoteRequest,
            'adhocQuoteId' => $id,
        ];
        $fileName = $quoteRequest->quote_ref.'-'.time().'.pdf';
        $path = public_path('uploads/adHocQuote');
        $html = view('pages.adHocQuote.quote-pdf',$data)->render();
//        return $html;


        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.adHocQuote.pdf-footer');
        $header = view('pages.adHocQuote.pdf-header',$data);
        $pdf->loadView('pages.adHocQuote.quote-pdf',$data)
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->save($path . $fileName);

        $quoteRequest->addMedia($path . $fileName)->toMediaCollection('adHocQuoteRequestMedia');
    }

    public function storeAdHocQuoteCargoPdf($id)
    {
        $quoteRequest = AdHocQuote::find($id);
        $stockEntry = AdHocQuoteDetail::whereAdHocQuoteId($id)->get();
        $data = [
            'page_title' => 'Ad Hoc Quote ' . $quoteRequest->quote_ref,
            'quoteRequest' => $quoteRequest,
            'adhocQuoteId' => $id,
            'stockEntry' => $stockEntry
        ];
        $fileName = $quoteRequest->quote_ref.'-'.time().'.pdf';
        $path = public_path('uploads/adHocQuote');
        $html = view('pages.adHocQuote.quote-cargo-pdf',$data)->render();
//        return $html;


        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.adHocQuote.pdf-footer');
        $header = view('pages.adHocQuote.pdf-header',$data);
        $pdf->loadView('pages.adHocQuote.quote-cargo-pdf',$data)
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->save($path . $fileName);

        $quoteRequest->addMedia($path . $fileName)->toMediaCollection('adHocQuoteDetailMedia');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        // TODO: Implement makeFilamentTranslatableContentDriver() method.
    }
}
