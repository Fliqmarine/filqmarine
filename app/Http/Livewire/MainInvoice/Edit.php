<?php

namespace App\Http\Livewire\MainInvoice;

use App\Enums\PaymentStatus;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\Currency;
use App\Models\CurrencyRate;
use App\Models\Invoice;
use App\Models\MainInvoice;
use App\Models\Manifest;
use App\Models\ManifestVessel;
use App\Models\PreAlert;
use App\Models\PreAlertVendor;
use App\Models\Stock;
use App\Models\StockEntryDetail;
use App\Models\SubInvoice;
use App\Models\SubInvoiceDetail;
use App\Models\SubInvoiceVendor;
use App\Models\TariffMaster;
use Carbon\Carbon;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\View;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Icetalker\FilamentTableRepeater\Forms\Components\TableRepeater;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use LivewireUI\Modal\ModalComponent;

class Edit extends ModalComponent implements HasForms
{
    use InteractsWithForms;

    public \App\Models\MainInvoice $main_invoice;

    public $temp_inv_no, $manifest_vessels = [], $manifest_vessel = [], $vessel = [], $sub_invoice_detail = [],
        $recipient, $payment_terms, $invoice_date, $due_date, $customer_ref_no, $notes, $invoice_currency,
        $manifest_vessel_count, $job_completion_date, $sub_invoice_id, $sub_invoice_detail_id,
        $unit_price, $quantity, $gst, $total_price, $total_amount, $total_cost, $single_manifest_vessel_count;

    public $vendor_detail = [], $vendor_status, $vendor_invoice_details = [], $vendorInvoiceIds = [], $subInvoiceIds = [], $subInvoiceDetailIds = [];

    public $preAlert, $packages, $total_weight, $total_cos, $vendor_id, $vendor_name, $vendor_invoice, $vendor_purchase_amount, $vendor_currency, $vendor_gst_amount,
        $vendor_final_amount, $sub_invoice_vendor_id, $clientCurrency, $billing_currency_total_amount, $vendor_total_cost, $is_tts;


    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    public function mount($main_invoice_id)
    {
        $mainInvoiceId = $main_invoice_id;
        $this->main_invoice = \App\Models\MainInvoice::find($mainInvoiceId);
        $invoice = Invoice::find($this->main_invoice->invoice_id);
        $this->temp_inv_no = $this->main_invoice->invoice_no;
        $this->manifest_vessel_count = \App\Models\SubInvoice::whereMainInvoiceId($mainInvoiceId)->count();
        $this->single_manifest_vessel_count = ManifestVessel::whereTempInvoiceNo($this->main_invoice->invoice_no)
            ->groupBy('manifest_id')->get()
            ->count();
        $subInvoiceDetails = \App\Models\SubInvoice::whereMainInvoiceId($mainInvoiceId)->get();
        $this->recipient = $this->main_invoice->recipient ?? '';
        $this->is_tts = $this->main_invoice->is_tts;
        $this->payment_terms = $this->main_invoice->payment_terms ?? '';
        $this->invoice_date = $this->main_invoice->invoice_date ?? '';
        $this->due_date = $this->main_invoice->due_date ?? '';
        $this->customer_ref_no = $this->main_invoice->customer_ref_no ?? '';
        $this->notes = $this->main_invoice->notes ?? '';
        $this->invoice_currency = $this->main_invoice->invoice_currency ?? '';
        $this->billing_currency_total_amount = $this->main_invoice->billing_currency_total_amount ?? '';
        $this->vendor_detail = PreAlertVendor::whereTempInvNo($this->temp_inv_no)->get();
        $clientDetails = ContactList::whereId($this->main_invoice->client_id)->first();
        if($clientDetails && $clientDetails->use_billing_currency == 1){
            $this->clientCurrency = Currency::find($clientDetails->currency_id)->name;
        }

        $this->vendor_total_cost = $this->vendor_detail->sum('final_amount');
        $this->subInvoiceIds = \App\Models\SubInvoice::whereMainInvoiceId($mainInvoiceId)->pluck('id')->toArray();
        $this->subInvoiceDetailIds = \App\Models\SubInvoiceDetail::whereMainInvoiceId($mainInvoiceId)->whereIn('sub_invoice_id',$this->subInvoiceIds)->pluck('id')->toArray();
        $this->vendorInvoiceIds = \App\Models\SubInvoiceVendor::whereIn('sub_invoice_id',$this->subInvoiceIds)->pluck('id')->toArray();


        if($this->manifest_vessel_count > 1){

            foreach($subInvoiceDetails as $subInvoiceDetail){
                $subInvoiceDescriptions = SubInvoiceDetail::whereSubInvoiceId($subInvoiceDetail->id)->get();
                $preAlertVendors = SubInvoiceVendor::whereSubInvoiceId($subInvoiceDetail->id)->get();
                $this->price_charges = [];
                $this->vendor_invoice_details = [];
                foreach($preAlertVendors as $preAlertVendor) {

                    $this->vendor_invoice_details[] = [
                        'sub_invoice_vendor_id' => optional($preAlertVendor)->vendor_id,
                        'vendor_id' => optional($preAlertVendor)->vendor_id,
                        'vendor_name' => optional($preAlertVendor->vendor)->name,
                        'vendor_invoice' => optional($preAlertVendor)->vendor_invoice,
                        'vendor_purchase_amount' => optional($preAlertVendor)->vendor_purchase_amount,
                        'vendor_currency' => optional($preAlertVendor)->vendor_currency,
                        'vendor_gst' => optional($preAlertVendor)->vendor_gst,
                        'vendor_gst_amount' => optional($preAlertVendor)->vendor_gst_amount,
                        'vendor_final_amount' => optional($preAlertVendor)->vendor_final_amount,

                    ];
                }
                foreach ($subInvoiceDescriptions as $subInvoiceDescription){
                    $this->price_charges[] = [
                        'sub_invoice_detail_id' => $subInvoiceDescription->id,
                        'description' => $subInvoiceDescription->description,
                        'additional_description' => $subInvoiceDescription->additional_description,
                        'currency' => $subInvoiceDescription->currency,
                        'unit_price' => $subInvoiceDescription->unit_price,
                        'quantity' => $subInvoiceDescription->quantity,
                        'total_price' => $subInvoiceDescription->total_price,
                        'gst' => $subInvoiceDescription->gst,
                        'total_amount' => $subInvoiceDescription->total_amount,
                    ];
                }
                $this->sub_invoice_detail[] = [
                    'manifest' => $subInvoiceDetail->manifest_id,
                    'sub_invoice_id' => $subInvoiceDetail->id,
                    'main_invoice_id' => $subInvoiceDetail->main_invoice_id,
                    'vessel' => $subInvoiceDetail->vessel_id,
                    'temp_invoice_no' => $subInvoiceDetail->sub_invoice_no,
                    'shipment_ref' => $subInvoiceDetail->shipment_no,
                    'client_ref' => $subInvoiceDetail->customer_ref_no,
                    'services' => $subInvoiceDetail->services,
                    'transport_doc_ref' => $subInvoiceDetail->transport_doc_ref,
//                    'origin' => $subInvoiceDetail->origin_port,
//                    'destination' => $subInvoiceDetail->destination_port,
                    'origin' => $subInvoiceDetail->manifest->quote->originAirport->city_name ?? '',
                    'destination' => $subInvoiceDetail->manifest->quote->destinationAirport->city_name ?? '',
                    'eta' => $subInvoiceDetail->eta,
                    'etd' => $subInvoiceDetail->etd,
                    'job_completion_date' => $subInvoiceDetail->job_completion_date,
                    'packages'=> optional($subInvoiceDetail)->packages,
                    'total_weight'=> optional($subInvoiceDetail)->total_weight,
                    'total_cost'=> optional($subInvoiceDetail)->total_cost,
                    'total_price'=> optional($subInvoiceDetail)->total_price,
                    'total_profit'=> optional($subInvoiceDetail)->total_profit,
                    'price_charges' => $this->price_charges,
                    'vendor_invoice_details' => $this->vendor_invoice_details,
                ];
            }

        }else{
            $subInvoiceDescriptions = SubInvoiceDetail::whereSubInvoiceId($subInvoiceDetails[0]->id)->get();
            $preAlertVendors = SubInvoiceVendor::whereSubInvoiceId($subInvoiceDetails[0]->id)->get();
            $this->price_charges = [];
            $this->vendor_invoice_details = [];
            foreach($preAlertVendors as $preAlertVendor) {
                $this->vendor_invoice_details[] = [
                    'sub_invoice_vendor_id' => optional($preAlertVendor)->vendor_id,
                    'vendor_id' => optional($preAlertVendor)->vendor_id,
                    'vendor_name' => optional($preAlertVendor->vendor)->name,
                    'vendor_invoice' => optional($preAlertVendor)->vendor_invoice,
                    'vendor_purchase_amount' => optional($preAlertVendor)->vendor_purchase_amount,
                    'vendor_currency' => optional($preAlertVendor)->vendor_currency,
                    'vendor_gst' => optional($preAlertVendor)->vendor_gst,
                    'vendor_gst_amount' => optional($preAlertVendor)->vendor_gst_amount,
                    'vendor_final_amount' => optional($preAlertVendor)->vendor_final_amount,

                ];
            }
            foreach ($subInvoiceDescriptions as $subInvoiceDescription){
                $this->price_charges[] = [
                    'sub_invoice_detail_id' => $subInvoiceDescription->id,
                    'description' => $subInvoiceDescription->description,
                    'additional_description' => $subInvoiceDescription->additional_description,
                    'currency' => $subInvoiceDescription->currency,
                    'unit_price' => $subInvoiceDescription->unit_price,
                    'quantity' => $subInvoiceDescription->quantity,
                    'total_price' => $subInvoiceDescription->total_price,
                    'gst' => $subInvoiceDescription->gst,
                    'total_amount' => $subInvoiceDescription->total_amount,
                ];
            }
            $this->sub_invoice_detail[] = [
                'manifest' => $subInvoiceDetails[0]->manifest_id,
                'sub_invoice_id' => $subInvoiceDetails[0]->id,
                'main_invoice_id' => $subInvoiceDetails[0]->main_invoice_id,
                'vessel' => $subInvoiceDetails[0]->vessel_id,
                'temp_invoice_no' => $subInvoiceDetails[0]->sub_invoice_no,
                'shipment_ref' => $subInvoiceDetails[0]->shipment_no,
                'client_ref' => $subInvoiceDetails[0]->customer_ref_no,
                'services' => $subInvoiceDetails[0]->services,
                'transport_doc_ref' => $subInvoiceDetails[0]->transport_doc_ref,
//                'origin' => $subInvoiceDetails[0]->origin_port,
//                'destination' => $subInvoiceDetails[0]->destination_port,
                'origin' => $subInvoiceDetails[0]->manifest->quote->originAirport->city_name ?? '',
                'destination' => $subInvoiceDetails[0]->manifest->quote->destinationAirport->city_name ?? '',
                'eta' => $subInvoiceDetails[0]->eta,
                'etd' => $subInvoiceDetails[0]->etd,
                'packages'=> optional($subInvoiceDetails[0])->packages,
                'total_weight'=> optional($subInvoiceDetails[0])->total_weight,
                'total_cost'=> optional($subInvoiceDetails[0])->total_cost,
                'total_price'=> optional($subInvoiceDetails[0])->total_price,
                'total_profit'=> optional($subInvoiceDetails[0])->total_profit,
                'job_completion_date' => $subInvoiceDetails[0]->job_completion_date,
                'price_charges' => $this->price_charges,
                'vendor_invoice_details' => $this->vendor_invoice_details,
            ];
        }

    }

    protected function getFormSchema(): array
    {
        $clientCurrency = $this->clientCurrency;
        return [
            Card::make()->schema([
                Fieldset::make('main_invoice_details')->label('Main Invoice Details')
                    ->schema([
                        Group::make()->schema([
                            Textarea::make('recipient')->rows(5)->columnSpan(2)
                        ])->columns(2)->columnSpan(2),
                        Group::make()->schema([
                            DatePicker::make('invoice_date')->columnSpan(2)
                                ->reactive()->native(false)
                                ->closeOnDateSelection()
//                                ->live(onBlur: true)
                                ->afterStateUpdated(function (Callable $get, Callable $set){
                                    $invoice_date = $get('invoice_date');
                                    $payment_terms = $get('payment_terms') ? (int)str_replace('_','', $get('payment_terms')) : 0;
                                    $due_date = Carbon::parse($invoice_date)->addDays($payment_terms);
                                    $set('due_date',$due_date);
                                }),
                            DatePicker::make('due_date')->columnSpan(2)->native(false)
                                ->closeOnDateSelection(),
                        ])->columns(2)->columnSpan(2),
                        Group::make()->schema([
                            TextInput::make('payment_terms')->columnSpan(2)
                                ->reactive()
                                ->afterStateUpdated(function (Callable $get, Callable $set){
                                    $invoice_date = $get('invoice_date') ?? Carbon::now();
                                    $payment_terms = (int)($get('payment_terms')) ?? 0;
                                    $due_date = Carbon::parse($invoice_date)->addDays($payment_terms);
                                    $set('due_date',$due_date);
                                }),
                            Select::make('invoice_currency')->label('Invoice Currency')
                                ->options(Currency::pluck('name','name'))
                                ->searchable()->columnSpan(1),
                            Radio::make('is_tts')->hiddenLabel()
                                ->options([
                                    '0' => 'Fliqmarine',
                                    '1' => 'TTS',
                                ])->columnSpan(1)->inline(false),
                            // Toggle::make('is_tts')->label('Is TTS')->columnSpan(1)->inline(),
                        ])->columns(2)->columnSpan(4),
                        Group::make()->schema([
                            TextInput::make('customer_ref_no')->label('Client PO Number')->columnSpan(2),
                        ])->columns(2)->columnSpan(2),
                        Group::make()->schema([
                            Textarea::make('notes')->columnSpan(2),
                        ])->columns(2)->columnSpan(2),

                    ])
                    ->columns(12)->columnSpan(12),

                View::make('filament.pages.fetchVendor')
                    ->columns(12)->columnSpan(12),

                Fieldset::make('sub_invoice_details')->label('Sub Invoice Details')
                    ->schema([
                        Repeater::make('sub_invoice_detail')->disableLabel()->schema([
                            Group::make()->schema([
                                Placeholder::make('cost')->label('')
                                    ->content('Total Cost : '.number_format($this->vendor_total_cost,2).' USD')
                                    ->columnSpan(6),
                                Placeholder::make('vendor_status')->label('')
                                    ->columnSpan(6)
                                    ->content('Status : '.optional($this->preAlert)->payment_status),
                                Hidden::make('sub_invoice_id'),
                                Select::make('manifest')->label('Manifest No')->options(function () {
                                    return ManifestVessel::whereTempInvoiceNo($this->temp_inv_no)->groupBy('manifest_id')->get()
                                        ->pluck('manifest.manifest_code', 'manifest_id');
                                })->afterStateUpdated(function (callable $get, callable $set, $state) {
                                    if (!$state) {
                                        $set('vessel', null);
                                    } else {
                                        $manifest = Manifest::find($state);
                                        $vesselCount = count($manifest->vessel_id);
                                        $preAlert = PreAlert::whereManifestId($state)->first();
                                        $set('shipment_ref', $manifest->manifest_code);
                                        $set('client_ref', $manifest->customer_po_ref);
                                        $set('services', $manifest->mode_of_arrival[0]);
                                        $set('transport_doc_ref', $preAlert->pre_alert_number);
                                        $set('origin', $manifest->stationCode->country);
                                        $set('destination', $manifest->consignee_details->country);
                                        $set('eta', $preAlert->pre_alert_eta);
                                        $set('etd', $preAlert->pre_alert_etd);
                                        if($vesselCount == 1){
                                            $set('vessel', $manifest->vessel_id);
                                            $stockIds = Stock::whereManifestId($get('manifest'))->whereIn('vessel_id',$manifest->vessel_id)->pluck('stock_id')->toArray();
                                            $weight = StockEntryDetail::whereIn('stock_entry_id',$stockIds)->sum('weight') ?? 0;
                                            $package = StockEntryDetail::whereIn('stock_entry_id',$stockIds)->sum('pieces') ?? 0;
                                            $preAlert = PreAlert::whereManifestId($get('manifest'))->first();
                                            $preAlertVendors = PreAlertVendor::whereIn('pre_alert_id',$preAlert)->get();
                                            $vendor_detail = PreAlertVendor::wherePreAlertId($preAlert->id)->sum('final_amount') ?? 0;
                                            self::fetchVendor($get, $set,$preAlert);
                                            $set('packages', $package);
                                            $set('total_weight', $weight);
                                            $set('total_cost', $vendor_detail);

                                        }

                                    }
                                })->searchable()->reactive()->columnSpan(3),

                                Select::make('vessel')->label('Vessels')->options(function (callable $get) {
                                    if ($get('manifest')) {
                                        return ManifestVessel::whereTempInvoiceNo($this->temp_inv_no)->whereManifestId($get('manifest'))->get()
                                            ->pluck('vessel.vessel_name', 'vessel_id');
                                    }
                                    return ManifestVessel::whereTempInvoiceNo($this->temp_inv_no)->get()
                                        ->pluck('vessel.vessel_name', 'vessel_id');
                                })->searchable()->multiple()->reactive()->columnSpan(6)->visible(function (callable $get) {
                                    if ($get('manifest') != null) {
                                        return true;
                                    }
                                    return false;
                                })
                                    ->afterStateUpdated(function (callable $get, callable $set){
                                        if($get('manifest') && $get('vessel')){
                                            $stockIds = Stock::whereManifestId($get('manifest'))->whereIn('vessel_id',$get('vessel'))->pluck('stock_id')->toArray();
                                            $weight = StockEntryDetail::whereIn('stock_entry_id',$stockIds)->sum('weight') ?? 0;
                                            $package = StockEntryDetail::whereIn('stock_entry_id',$stockIds)->sum('pieces') ?? 0;
                                            $preAlert = PreAlert::whereManifestId($get('manifest'))->first();
                                            $vessel = ContactVessel::find($get('vessel')[0]);
                                            $vessel_billing_address = optional($vessel->clientName)->name ?  optional($vessel->clientName)->name."\n".$vessel->billing_address : '';
                                            $vendor_detail = PreAlertVendor::wherePreAlertId($preAlert->id)->sum('final_amount') ?? 0;
                                            self::fetchVendor($get, $set,$preAlert);
                                            $set('packages', $package);
                                            $set('total_weight', $weight);
                                            $set('total_cost', $vendor_detail);
                                            $set('../../recipient', $vessel_billing_address);
                                        }else{
                                            $set('packages', '');
                                            $set('total_weight', '');
                                        }
                                    })
                            ])->columns(12)->columnSpan(12),

                            Group::make()->schema([
                                TextInput::make('shipment_ref')->columnSpan(2)->disabled()->dehydrated(),
                                TextInput::make('client_ref')->columnSpan(2),
                                TextInput::make('services')->columnSpan(2)->disabled()->dehydrated(),
                                TextInput::make('transport_doc_ref')->columnSpan(2),
                                TextInput::make('origin')->columnSpan(2)->disabled()->dehydrated(),
                                TextInput::make('destination')->columnSpan(2)->disabled()->dehydrated(),
                                DatePicker::make('eta')->columnSpan(2)->disabled()->dehydrated(),
                                DatePicker::make('etd')->columnSpan(2)->disabled()->dehydrated(),
                                DatePicker::make('job_completion_date')->columnSpan(2)->native(false),
                                TextInput::make('packages')->required()->columnSpan(2),
                                TextInput::make('total_weight')->required()->columnSpan(2),
                            ])->columns(12)->columnSpan(12)->visible(function (callable $get) {
                                if ($get('manifest') != null) {
                                    return true;
                                }
                                return false;
                            }),

                            TableRepeater::make('vendor_invoice_details')->label('')
                                ->schema([
                                    Hidden::make('vendor_id'),
                                    Hidden::make('sub_invoice_vendor_id'),
                                    TextInput::make('vendor_name')->label('Vendor Name')->disabled()->reactive()->dehydrated()->columnSpan(2),
                                    TextInput::make('vendor_invoice')->label('Invoice No')->disabled()->dehydrated()->columnSpan(1),
                                    TextInput::make('vendor_purchase_amount')->label('Purchase Amount')->columnSpan(1)
                                        ->reactive()->afterStateUpdated(function (callable $get, callable $set){
                                            $purchaseAmount = $get('vendor_purchase_amount') ?? 0;
                                            $vendorCurrency = $get('vendor_currency') ?? 0;
                                            $rate = 1;
                                            if($vendorCurrency){
                                                $currency = Currency::whereName($vendorCurrency)->first();
                                                if ($currency){
                                                    $currency_rate = CurrencyRate::whereQuoteCurrency($currency->id)->first();
                                                    if ($currency_rate) {
                                                        $rate = $currency_rate->convertion_rate;
                                                    }
                                                }

                                            }
                                            if($purchaseAmount){
                                                $finalAmount = $purchaseAmount * $rate;
                                                $set('vendor_final_amount',$finalAmount);
                                            }else{
                                                $set('vendor_final_amount','');
                                            }
                                            self::totalCostCalculate($get, $set);
                                        }),
                                    Select::make('vendor_currency')->options(Currency::pluck('name','name'))->reactive()->preload()->searchable()
                                        ->label('Currency')->columnSpan(1)
                                        ->reactive()->afterStateUpdated(function (callable $get, callable $set){
                                            self::totalCostCalculate($get, $set);
                                        }),
                                    TextInput::make('vendor_gst')->label('Gst(%)')->columnSpan(1),
                                    TextInput::make('vendor_gst_amount')->label('GST Amount')->columnSpan(1),
                                    TextInput::make('vendor_final_amount')->label('Final Amount (USD)')->columnSpan(1)->reactive()
                                        ->columnSpan(1)
                                        ->afterStateUpdated(function (callable $get, callable $set){
                                            self::totalCostCalculate($get, $set);
                                        })
                                        ->required()->columnSpan(2)
                                        ->required()
                                ])->columnSpan(12)
                                ->deletable(false)
                                ->addable(false)
                                ->reorderable(false)
                                ->reactive()
                                ->visible(function (callable $get) {
                                    if ($get('manifest') != null && $get('vessel') != null) {
                                        if(count($get('vessel')) > 0) {
                                            return true;
                                        }
                                        return false;
                                    }
                                    return false;
                                })->orderColumn(false),

                            TableRepeater::make('price_charges')->label('')
                                ->schema([
                                    Hidden::make('main_invoice_id'),
                                    Select::make('description')
                                        ->searchable()->preload()
                                        ->options(TariffMaster::pluck('name','id'))->label('Description'),
                                    TextInput::make('additional_description')->label('Additional Description'),
                                    Select::make('currency')->label('Currency')->required()
                                        ->options(Currency::pluck('name','name'))
                                        ->searchable(),
                                    TextInput::make('unit_price')->label('Unit Price')
                                        ->reactive()->live(onBlur: true)
                                        ->afterStateUpdated(function (Callable $get,Callable $set){
                                            $unit_price = $get('unit_price') ?? 0;
                                            $quantity = $get('quantity') ?? 0;
                                            $gst = $get('gst') ?? 0;
                                            if($unit_price) {
                                                $total_price = $quantity * $unit_price;
                                                $gst_amount = $total_price * ($gst / 100);
                                                $total_amount = $gst_amount + $total_price;
                                                $set('total_price',$total_price);
                                                $set('total_amount',$total_amount);
                                            }
                                            self::finalProfitCalculate($get,$set);
                                        }),
                                    TextInput::make('quantity')->label('Qty')
                                        ->reactive()->live(onBlur: true)
                                        ->afterStateUpdated(function (Callable $get,Callable $set){
//                                            if (preg_match('/^[0-9.\-]*$/', $get('unit_price'))) {
//                                                $unit_price = str_replace('-', '', $get('unit_price'));
//                                                $set('unit_price', str_replace('-', '', $unit_price));
//
//                                            } else {
//                                                $unit_price = preg_replace('/[^0-9.]+/', '', $get('unit_price'));
//                                                $set('unit_price', preg_replace('/[^0-9.]+/', '', $unit_price));
//                                            }
                                            $unit_price = $get('unit_price') ?? 0;
                                            $quantity = $get('quantity') ?? 0;
                                            $gst = $get('gst') ?? 0;
                                            if($quantity) {
                                                $total_price = $quantity * $unit_price;
                                                $gst_amount = $total_price * ($gst / 100);
                                                $total_amount = $gst_amount + $total_price;
                                                $set('total_price',$total_price);
                                                $set('total_amount',$total_amount);
                                            }
                                            self::finalProfitCalculate($get,$set);
                                        }),
                                    TextInput::make('total_price')->label('Total Price'),
                                    TextInput::make('gst')->label('GST')
                                        ->reactive()->live(onBlur: true)
                                        ->afterStateUpdated(function (Callable $get,Callable $set){
                                            $gst = 0;
                                            if (preg_match('/^[0-9.\-]*$/', $get('gst'))) {
                                                $gst = str_replace('-', '', $get('gst'));
                                                $set('gst', str_replace('-', '', $gst));

                                            } else {
                                                $gst = preg_replace('/[^0-9.]+/', '', $get('gst'));
                                                $set('gst', preg_replace('/[^0-9.]+/', '', $gst));
                                            }
                                            $unit_price = $get('unit_price') ?? 0;
                                            $quantity = $get('quantity') ?? 0;
                                            if($gst) {
                                                $total_price = $quantity * $unit_price;
                                                $gst_amount = $total_price * ($gst / 100);
                                                $total_amount = $gst_amount + $total_price;
                                                $set('total_price',$total_price);
                                                $set('total_amount',$total_amount);
                                            }
                                            self::finalProfitCalculate($get,$set);
                                        }),
                                    TextInput::make('total_amount')->label('Gross Value')
                                        ->reactive()
                                        ->afterStateUpdated(function (callable $get, callable $set){

                                        self::finalProfitCalculate($get,$set);
                                    }),
                                ])->columnSpan(12)->addActionLabel('Add')->orderColumn(false),

                            Group::make()->schema([
                                Group::make()->columnSpan(10),
                                Placeholder::make('total_prices')->label('Total Price USD')
                                    ->content(function ($get) {
                                        return number_format(collect($get('price_charges'))
                                            ->pluck('total_amount')
                                            ->sum(),'2');
                                    })
                                    ->inlineLabel()->disabled()->columnSpan(2),

                                Hidden::make('total_price')->default(function ($get) {
                                    return collect($get('price_charges'))
                                        ->pluck('total_amount')
                                        ->sum();
                                })

                            ])->columnSpan(12)->columns(12),

                            Group::make()->schema([
                                Group::make()->columnSpan(10),
                                Placeholder::make('total_costs')->label('Total Cost USD')
                                    ->reactive()
                                    ->content(function ($get) {
                                        if($get('total_cost')) {
                                            return number_format($get('total_cost'), '2');
                                        }
                                        return 0.00;
                                    })
                                    ->inlineLabel()->disabled()->columnSpan(2),

                                Hidden::make('total_cost')->reactive()

                            ])->columnSpan(12)->columns(12),

                            Group::make()->schema([
                                Group::make()->columnSpan(10),
                                Placeholder::make('total_profits')->label('Total Profit USD')
                                    ->reactive()
                                    ->content(function ($get, $set) {
                                        $total_price = (int)collect($get('price_charges'))
                                            ->pluck('total_amount')
                                            ->sum() ?? 0;
                                        $total_cost = (float)$get('total_cost') ?? 0;
                                        if($total_price > 0){
                                            $profit = $total_price - $total_cost;
                                            $profit_percentage = $total_cost > 0 ? (($total_price - $total_cost) / $total_cost) * 100 : 0;
                                            $set('total_profit', $profit);
                                            return number_format($profit,2) . '(' . number_format($profit_percentage, 2) . '%)';
                                        }
                                    })
                                    ->inlineLabel()->disabled()->columnSpan(2),

                                Hidden::make('total_profit')->reactive()

                            ])->columnSpan(12)->columns(12)

                        ])->columnSpan(12)->columns(12)->orderable(false)
                            ->maxItems($this->single_manifest_vessel_count)
                    ])->columns(12)->columnSpan(12),
                Group::make()->schema([
                    Group::make()->columnSpan(10),
                    Placeholder::make('client_currency')->label('')->content(function() use($clientCurrency){
                        return 'Total Billing Currency('.$clientCurrency.')';
                    })->columnSpan(1)->visible(!empty($this->clientCurrency)),

                    TextInput::make('billing_currency_total_amount')->label('')->reactive()->columnSpan(1)->visible(!empty($this->clientCurrency))->required()

                ])->columnSpan(12)->columns(12),


            ])->columns(12)
        ];
    }

    public static function totalCostCalculate($get, $set)
    {
        $final_amount = $get('vendor_final_amount') ?? 0;
        if($get('vendor_final_amount')) {
            $total_price = collect($get('../../price_charges'))
                ->pluck('total_amount')
                ->sum() ?? 0;
            $total_cost = collect($get('../../vendor_invoice_details'))
                ->pluck('vendor_final_amount')
                ->sum() ?? 0;
            if ($total_price > 0 && $total_cost) {
                $profit = $total_price - $total_cost;
                $profit_percentage = (($total_price - $total_cost) / $total_cost) * 100;
                $set('../../total_profit', $profit);
                $profit_per = number_format($profit, 2) . '(' . number_format($profit_percentage, 2) . '%)';
                $set('../../total_profits',$profit_per);
            }
            $set('../../total_cost', $total_cost);
        }else{
            $set('../../total_cost', '');
            $profit_per = '0(0%)';
            $set('../../total_profits',$profit_per);
        }
    }

    public static function finalProfitCalculate($get,$set)
    {
        if($get('unit_price') || $get('quantity') || $get('gst') || $get('total_amount')) {
            $total_price = collect($get('../../price_charges'))
                ->pluck('total_amount')
                ->sum() ?? 0;
            $total_cost = collect($get('../../vendor_invoice_details'))
                ->pluck('vendor_final_amount')
                ->sum() ?? 0;
            if ($total_price > 0 && $total_cost) {
                $profit = $total_price - $total_cost;
                $profit_percentage = (($total_price - $total_cost) / $total_cost) * 100;
                $set('../../total_profit', $profit);
                $profit_per = number_format($profit, 2) . '(' . number_format($profit_percentage, 2) . '%)';
                $set('../../total_profits',$profit_per);
            }
            $set('../../total_cost', $total_cost);
        }else{
            $set('../../total_cost', '');
            $profit_per = '0(0%)';
            $set('../../total_profits',$profit_per);
        }
    }

    public static function fetchVendor($get, $set, $preAlert)
    {
        if($preAlert){
            $preAlertVendors = PreAlertVendor::wherePreAlertId($preAlert->id)->get();
            $key = 0;
            foreach($preAlertVendors as $preAlertVendor) {
                $set('vendor_invoice_details.item'.$key.'.vendor_id',optional($preAlertVendor)->vendor_name);
                $set('vendor_invoice_details.item'.$key.'.vendor_name',optional($preAlertVendor->vendor)->name);
                $set('vendor_invoice_details.item'.$key.'.vendor_invoice',optional($preAlertVendor)->vendor_invoice);
                $set('vendor_invoice_details.item'.$key.'.vendor_purchase_amount',optional($preAlertVendor)->purchase_amount);
                $set('vendor_invoice_details.item'.$key.'.vendor_currency',optional($preAlertVendor)->currency);
                $set('vendor_invoice_details.item'.$key.'.vendor_gst',optional($preAlertVendor)->gst);
                $set('vendor_invoice_details.item'.$key.'.vendor_gst_amount',optional($preAlertVendor)->gst_amount);
                $set('vendor_invoice_details.item'.$key.'.vendor_final_amount',optional($preAlertVendor)->final_amount);
                $key++;
            }

            $rows = $get('vendor_invoice_details');
            $rows = array_filter($rows, function($key) {
                return str_starts_with($key, 'item');
            }, ARRAY_FILTER_USE_KEY);
            $set('vendor_invoice_details', $rows);

        }
    }

    public function submit()
    {
        $data = $this->form->getState();
        try {
            DB::beginTransaction();

            foreach($this->subInvoiceIds as $sub_invoice_id){
                $subInvoiceCheck = SubInvoice::find($sub_invoice_id);
                if($subInvoiceCheck && $subInvoiceCheck->sub_invoice_no) {
                    ManifestVessel::whereTempInvoiceNo($subInvoiceCheck->sub_invoice_no)->whereManifestNo($subInvoiceCheck->shipment_no)
                        ->whereIn('vessel_id', $subInvoiceCheck->vessel_id)->update(['status' => 0]);
                }
            }
            $main_no = 1000 + (int)$this->main_invoice->id;
            $subInvoiceTotal = [];
            //Create Main Invoice
            $invoice = Invoice::whereTempInvoiceNo($this->temp_inv_no)->first();
            $invoiceAmount = (float)optional($invoice)->amount ?? 0;
            $mainInvoiceAmount = 0;
            $mainInvoiceUpdate = $this->main_invoice;
            $mainInvoiceUpdate->recipient = $data['recipient'];
            $mainInvoiceUpdate->invoice_id = $invoice->id;
            $mainInvoiceUpdate->client_id = $invoice->client_id;
            $mainInvoiceUpdate->invoice_no = $invoice->temp_invoice_no;
            $mainInvoiceUpdate->invoice_date = $data['invoice_date'];
            $mainInvoiceUpdate->due_date = $data['due_date'];
            $mainInvoiceUpdate->payment_terms = $data['payment_terms'];
            $mainInvoiceUpdate->invoice_currency = $data['invoice_currency'];
            $mainInvoiceUpdate->customer_ref_no = $data['customer_ref_no'];
            $mainInvoiceUpdate->billing_currency = $this->clientCurrency;
            $mainInvoiceUpdate->billing_currency_total_amount = $data['billing_currency_total_amount'] ?? '';
            $mainInvoiceUpdate->status = PaymentStatus::Draft;
            $mainInvoiceUpdate->is_tts = $data['is_tts'];
            $mainInvoiceUpdate->main_invoice_no = $mainInvoiceUpdate->main_invoice_no ?? 'FM-FLIQ-INV-'.$main_no;
            $mainInvoiceUpdate->notes = $data['notes'];
            $mainInvoiceUpdate->save();

            SubInvoice::whereIn('id',$this->subInvoiceIds)->delete();
            SubInvoiceDetail::whereIn('id',$this->subInvoiceDetailIds)->delete();
            SubInvoiceVendor::whereIn('id',$this->vendorInvoiceIds)->whereIn('sub_invoice_id',$this->subInvoiceIds)->delete();

            //Create Sub Invoice
            foreach ($data['sub_invoice_detail'] as $subInvoice){
                $subInvoiceUpdate = new SubInvoice();
                $subInvoiceUpdate->main_invoice_id = $mainInvoiceUpdate->id;
                $subInvoiceUpdate->manifest_id = $subInvoice['manifest'];
                $subInvoiceUpdate->vessel_id = $subInvoice['vessel'];
                $subInvoiceUpdate->sub_invoice_no = $invoice->temp_invoice_no;
                $subInvoiceUpdate->shipment_no = $subInvoice['shipment_ref'];
                $subInvoiceUpdate->customer_ref_no = $subInvoice['client_ref'];
                $subInvoiceUpdate->services = $subInvoice['services'];
                $subInvoiceUpdate->transport_doc_ref = $subInvoice['transport_doc_ref'];
                $subInvoiceUpdate->origin_port = $subInvoice['origin'];
                $subInvoiceUpdate->destination_port = $subInvoice['destination'];
                $subInvoiceUpdate->invoice_date = $data['invoice_date'];
                $subInvoiceUpdate->eta = $subInvoice['eta'];
                $subInvoiceUpdate->etd = $subInvoice['etd'];
                $subInvoiceUpdate->total_profit = $subInvoice['total_profit'];
                $subInvoiceUpdate->total_cost = $subInvoice['total_cost'];
                $subInvoiceUpdate->total_price = $subInvoice['total_price'];
                $subInvoiceUpdate->packages = $subInvoice['packages'];
                $subInvoiceUpdate->total_weight = $subInvoice['total_weight'];
                $subInvoiceUpdate->job_completion_date = $subInvoice['job_completion_date'];
                $subInvoiceUpdate->save();

                //Create Sub Invoice Detail
                $invoiceAmount = 0;
                foreach($subInvoice['price_charges'] as $subInvoiceDetail){
                    $subInvoiceDetailUpdate = new SubInvoiceDetail();
                    $subInvoiceDetailUpdate->main_invoice_id = $mainInvoiceUpdate->id;
                    $subInvoiceDetailUpdate->sub_invoice_id = $subInvoiceUpdate->id;
                    $subInvoiceDetailUpdate->description = $subInvoiceDetail['description'];
                    $subInvoiceDetailUpdate->additional_description = $subInvoiceDetail['additional_description'];
                    $subInvoiceDetailUpdate->currency = $subInvoiceDetail['currency'];
                    $subInvoiceDetailUpdate->unit_price = $subInvoiceDetail['unit_price'];
                    $subInvoiceDetailUpdate->quantity = $subInvoiceDetail['quantity'];
                    $subInvoiceDetailUpdate->total_price = $subInvoiceDetail['total_price'];
                    $subInvoiceDetailUpdate->gst = $subInvoiceDetail['gst'];
                    $subInvoiceDetailUpdate->total_amount = $subInvoiceDetail['total_amount'];
                    $subInvoiceDetailUpdate->save();
                    $subInvoiceTotal[] = $subInvoiceDetailUpdate->total_amount;
                    $invoiceAmount += (float)$subInvoiceDetail['total_amount'];
//                        $mainInvoiceAmount += (int)$subInvoiceDetail['total_amount'];

                }
//                $invoiceAmount = array_sum($subInvoiceTotal);



                //Create Sub Invoice Vendor Detail
                foreach($subInvoice['vendor_invoice_details'] as $vendorInvoiceDetail){
                    $subInvoiceVendorDetailUpdate = new SubInvoiceVendor();
                    $subInvoiceVendorDetailUpdate->sub_invoice_id = $subInvoiceUpdate->id;
                    $subInvoiceVendorDetailUpdate->vendor_id = $vendorInvoiceDetail['vendor_id'];
                    $subInvoiceVendorDetailUpdate->vendor_invoice = $vendorInvoiceDetail['vendor_invoice'];
                    $subInvoiceVendorDetailUpdate->vendor_purchase_amount = $vendorInvoiceDetail['vendor_purchase_amount'];
                    $subInvoiceVendorDetailUpdate->vendor_currency = $vendorInvoiceDetail['vendor_currency'];
                    $subInvoiceVendorDetailUpdate->vendor_gst = $vendorInvoiceDetail['vendor_gst'];
                    $subInvoiceVendorDetailUpdate->vendor_gst_amount = $vendorInvoiceDetail['vendor_gst_amount'];
                    $subInvoiceVendorDetailUpdate->vendor_final_amount = $vendorInvoiceDetail['vendor_final_amount'];
                    $subInvoiceVendorDetailUpdate->save();

                }

                //Update Manifest Vessel status
                foreach($subInvoice['vessel'] as $vessel){
                    ManifestVessel::whereTempInvoiceNo($this->temp_inv_no)->whereManifestId($subInvoice['manifest'])->whereVesselId($vessel)->update(['status' => 1]);
                }
                $sub_no = 1000 + (int)$subInvoiceUpdate->id;
                $subInvoiceUpdate->update(['sub_invoice_no' => 'FM-FLIQ-SBINV-'.$sub_no]);
                $subInvoiceUpdate->update(['invoice_amount' => $invoiceAmount , 'total_price' => $invoiceAmount]);
                $this->storeSubInvoicePdf($subInvoiceUpdate->id);
            }
            $mainInvoiceAmount = SubInvoice::whereMainInvoiceId($mainInvoiceUpdate->id)->sum('invoice_amount');
            $mainInvoiceCost = SubInvoice::whereMainInvoiceId($mainInvoiceUpdate->id)->sum('total_cost');
            $mainInvoicePrice = SubInvoice::whereMainInvoiceId($mainInvoiceUpdate->id)->sum('total_price');
            $mainInvoiceProfit = $mainInvoicePrice - $mainInvoiceCost;
            $mainInvoiceUpdate->update([
                'invoice_amount' => $mainInvoiceAmount,
                'total_cost' => $mainInvoiceCost,
                'total_price' => $mainInvoicePrice,
                'total_profit' => $mainInvoiceProfit
            ]);

            $invoiceTotalAmount = MainInvoice::whereInvoiceId($invoice->id)->sum('invoice_amount');
            $invoice->update(['amount' => $invoiceTotalAmount]);
            if($this->single_manifest_vessel_count == 1) {
                $this->storeMainSingleInvoicePdf($mainInvoiceUpdate->id);
            }else{
                $this->storeMainInvoicePdf($mainInvoiceUpdate->id);
            }

            DB::commit();

            Notification::make()
                ->title('Invoice updated successfully')
                ->success()
                ->send();

            $this->closeModal();
//            return redirect(InvoiceResource::getUrl());

        } catch (\Exception $exception) {
            Log::emergency("Exception while completing pre alert " . $exception->getMessage() . " on line " . $exception->getLine());

            Notification::make()
                ->title($exception->getMessage())
                ->warning()
                ->send();
        }

    }

    function storeSubInvoicePdf($id)
    {
        $sub_invoice = \App\Models\SubInvoice::find($id);
        $main_invoice = MainInvoice::find($sub_invoice->main_invoice_id);
        $data = [
            'page_title' => 'Sub Invoice ' . $main_invoice->invoice_no,
            'main_invoice' => $main_invoice,
            'sub_invoice' => $sub_invoice,
        ];
        $fileName = $main_invoice->invoice_no.'-'.time().'.pdf';
        $path = public_path('uploads/sub_invoice');

        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.sub-invoice.pdf-footer',$data);
        $header = view('pages.sub-invoice.pdf-header',$data);
        $pdf->loadView('pages.sub-invoice.sub-invoice',$data)
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '40mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->setOption('footer-html', $footer)
            ->save($path . $fileName);



        $sub_invoice->addMedia($path . $fileName)->toMediaCollection('subInvoice');
    }

    function storeMainInvoicePdf($id)
    {
        $main_invoice = \App\Models\MainInvoice::find($id);
        $data = [
            'page_title' => 'Main Invoice ' . $main_invoice->invoice_no,
            'main_invoice' => $main_invoice
        ];
        $fileName = $main_invoice->invoice_no.'-'.time().'.pdf';
        $path = public_path('uploads/main_invoice');


        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.invoice.pdf-footer',$data);
        $header = view('pages.invoice.pdf-header',$data);
        $pdf->loadView('pages.invoice.invoice',$data)
            ->setOption('margin-top', '30mm')
            ->setOption('margin-bottom', '35mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->setOption('footer-html', $footer)
            ->save($path . $fileName);


        $main_invoice->addMedia($path . $fileName)->toMediaCollection('mainInvoice');
    }

    function storeMainSingleInvoicePdf($id)
    {
        $main_invoice = \App\Models\MainInvoice::find($id);
        $sub_invoice = SubInvoice::whereMainInvoiceId($id)->first();
        $data = [
            'page_title' => 'Main Invoice ' . $main_invoice->invoice_no,
            'sub_invoice' => $sub_invoice,
            'main_invoice' => $main_invoice
        ];
        $fileName = $main_invoice->invoice_no.'-'.time().'.pdf';
        $path = public_path('uploads/main_invoice');


        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.invoice.pdf-footer',$data);
        $header = view('pages.invoice.pdf-header',$data);
        $pdf->loadView('pages.invoice.invoice_single',$data)
            ->setOption('margin-top', '30mm')
            ->setOption('margin-bottom', '35mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->setOption('footer-html', $footer)
            ->save($path . $fileName);



        $main_invoice->addMedia($path . $fileName)->toMediaCollection('mainInvoice');
    }


    public function render()
        {
            return view('livewire.main-invoice.edit');
        }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
