<?php

namespace App\Http\Livewire\MainInvoice;

use App\Enums\PaymentStatus;
use App\Filament\Pages\PreAlertStage4;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\Currency;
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

class Create extends ModalComponent implements HasForms
{
    use InteractsWithForms;

    public $temp_inv_no, $manifest_vessels = [], $manifest_vessel = [], $sub_invoice_detail = [],
        $recipient, $payment_terms, $invoice_date, $due_date, $customer_ref_no, $notes, $invoice_currency,
        $manifest_vessel_count, $job_completion_date, $vendor_total_cost, $additional_description, $total_cost, $single_manifest_vessel_count;

    public $vendor_detail = [], $vendor_status, $vendor_invoice_details = [];

    public $preAlert, $packages, $total_weight, $total_cos, $vendor_id, $vendor_name, $vendor_invoice, $vendor_purchase_amount, $vendor_currency, $vendor_gst_amount, $vendor_final_amount, $clientCurrency, $billing_currency_total_amount, $shipment_ref, $is_tts;

    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    public function mount($tempInvNo)
    {
        $this->temp_inv_no = $tempInvNo;
        $this->manifest_vessels = ManifestVessel::whereTempInvoiceNo($this->temp_inv_no)
            ->whereStatus(0)->groupBy('manifest_id')->get();
        $this->manifest_vessel_count = ManifestVessel::whereTempInvoiceNo($this->temp_inv_no)
            ->whereStatus(0)->groupBy('manifest_id')->get()
            ->count();
        $this->single_manifest_vessel_count = ManifestVessel::whereTempInvoiceNo($this->temp_inv_no)
            ->groupBy('manifest_id')->get()
            ->count();
        $this->is_tts = 0;


        $this->vendor_detail = PreAlertVendor::whereTempInvNo($tempInvNo)->get();

        $this->vendor_total_cost = (float)$this->vendor_detail->sum((float)'final_amount');

//        $clientId = Invoice::whereTempInvoiceNo($this->temp_inv_no)->pluck('client_id');
        $clientId = PreAlert::whereTempInvNo($this->temp_inv_no)->first()->client_id;
        $clientDetails = ContactList::whereId($clientId)->first();
        if($clientDetails && $clientDetails->use_billing_currency == 1){
            $this->clientCurrency = Currency::find($clientDetails->currency_id)->name;
        }
        $this->payment_terms = $clientDetails->payment_terms ?? '';
        $this->recipient = $clientDetails->name ?  $clientDetails->name."\n".$clientDetails->billing_address : '';
        $this->invoice_currency = $clientDetails->currencyName->name ?? '';
        if($this->manifest_vessel_count == 1){
            $this->preAlert = PreAlert::whereTempInvNo($this->temp_inv_no)->first();
            $stockIds = Stock::whereManifestId(optional($this->preAlert)->manifest_id)->whereIn('vessel_id',optional($this->preAlert->manifest)->vessel_id)->pluck('stock_id')->toArray();
            $weight = StockEntryDetail::whereIn('stock_entry_id',$stockIds)->sum('weight') ?? 0;
            $package = StockEntryDetail::whereIn('stock_entry_id',$stockIds)->sum('pieces') ?? 0;
            $preAlert = PreAlert::whereManifestId(optional($this->preAlert)->manifest_id)->first();
            $preAlertVendors = PreAlertVendor::whereTempInvNo($preAlert->temp_inv_no)->get();
            $vendor_invoice_details = [];
            foreach($preAlertVendors as $preAlertVendor) {

                $vendor_invoice_details[] = [
                    'vendor_id' => optional($preAlertVendor)->vendor_name,
                    'vendor_name' => optional($preAlertVendor->vendor)->name,
                    'vendor_invoice' => optional($preAlertVendor)->vendor_invoice,
                    'vendor_purchase_amount' => optional($preAlertVendor)->purchase_amount,
                    'vendor_currency' => optional($preAlertVendor)->currency,
                    'vendor_gst' => optional($preAlertVendor)->gst,
                    'vendor_gst_amount' => optional($preAlertVendor)->gst_amount,
                    'vendor_final_amount' => optional($preAlertVendor)->final_amount,

                ];
            }
            $this->sub_invoice_detail[] =[
                'manifest' => optional($this->preAlert)->manifest_id,
                'vessel' => optional($this->preAlert->manifest)->vessel_id,
                'vendor_status' => 'Status : '.optional($this->preAlert)->payment_status,
                'shipment_ref'=> optional($this->preAlert->manifest)->manifest_code,
                'client_ref'=> optional($this->preAlert->manifest)->customer_po_ref,
                'services'=> optional($this->preAlert->manifest)->mode_of_arrival[0],
                'transport_doc_ref'=> optional($this->preAlert)->pre_alert_number,
//                'origin'=> optional($this->preAlert->manifest)->stationCode->country,
//                'destination'=> optional($this->preAlert->manifest->destinationAirport)->country_name,
                'origin'=> optional($this->preAlert->manifest->quote->originAirport)->city_name,
                'destination'=> optional($this->preAlert->manifest->quote->destinationAirport)->city_name,
                'eta'=> optional($this->preAlert)->pre_alert_eta,
                'etd'=> optional($this->preAlert)->pre_alert_etd,
                'packages'=> $package,
                'total_weight'=> $weight,
                'total_cost'=> $this->vendor_total_cost,
                'vendor_invoice_details' => $vendor_invoice_details
            ];
        }else{
            $this->sub_invoice_detail[] = [
                'manifest' => null,
                'vessel' => null
            ];
        }

    }

//    protected function getFormModel(): Model|string|null
//    {
//        return MainInvoice::class;
//    }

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
                                ->default('0')
                                ->options([
                                    '0' => 'Fliqmarine',
                                    '1' => 'TTS',
                                ])->columnSpan(1)->inline(false),
                        ])->columns(2)->columnSpan(2),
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
                        Placeholder::make('cost')->label('')
                            ->content('Total Cost : '.number_format($this->vendor_total_cost,2).' USD')
                            ->columnSpan(6),
                        Placeholder::make('vendor_status')->label('')
                            ->columnSpan(6)
                            ->content('Status : '.optional($this->preAlert)->payment_status),
                        Repeater::make('sub_invoice_detail')->disableLabel()->schema([
                            Group::make()->schema([
                                Select::make('manifest')->label('Manifest No')->options(function ($get) {
                                    $manifest_vessel = ManifestVessel::whereTempInvoiceNo($this->temp_inv_no)->whereStatus(0)->groupBy('manifest_id')->get()
                                        ->pluck('manifest.manifest_code', 'manifest_id')->toArray();
                                    return array_filter($manifest_vessel);
                                })->afterStateUpdated(function (callable $get, callable $set, $state) {
                                    if (!$state) {
                                        $set('vessel', null);
                                        $set('packages', '');
                                        $set('total_weight', '');
                                    } else {
                                        $manifest = Manifest::find($state);
                                        $vesselCount = count($manifest->vessel_id);
                                        $preAlert = PreAlert::whereManifestId($state)->first();
                                        $set('shipment_ref', $manifest->manifest_code);
                                        $set('client_ref', $manifest->customer_po_ref);
                                        $set('services', $manifest->mode_of_arrival[0]);
                                        $set('transport_doc_ref', $preAlert->pre_alert_number);
                                        $set('origin', $manifest->stationCode->country.'('.optional($manifest->stationCode)->station_code.')');
                                        $set('destination', $manifest->consignee_details->country.'('.optional($manifest->consigneeAirport)->airport_code.')');
                                        $set('eta', $preAlert->pre_alert_eta);
                                        $set('etd', $preAlert->pre_alert_etd);
                                        if($vesselCount == 1){
                                            $set('vessel', $manifest->vessel_id);
                                            $stockIds = Stock::whereManifestId($get('manifest'))->whereIn('vessel_id',$manifest->vessel_id)->pluck('stock_id')->toArray();
                                            $weight = StockEntryDetail::whereIn('stock_entry_id',$stockIds)->sum('weight') ?? 0;
                                            $package = StockEntryDetail::whereIn('stock_entry_id',$stockIds)->sum('pieces') ?? 0;
                                            $preAlert = PreAlert::whereManifestId($get('manifest'))->first();
                                            $preAlertVendors = PreAlertVendor::whereIn('pre_alert_id',$preAlert)->get();
                                            self::fetchVendor($get, $set,$preAlert);
                                            $set('packages', $package);
                                            $set('total_weight', $weight);
                                            $set('total_cost', $this->vendor_total_cost);

                                        }


                                    }
                                })->searchable()->reactive()->columnSpan(3),

                                Select::make('vessel')->label('Vessels')->options(function (callable $get) {
                                    if ($get('manifest')) {
                                        return ManifestVessel::whereTempInvoiceNo($this->temp_inv_no)->whereManifestId($get('manifest'))->whereStatus(0)->get()
                                            ->pluck('vessel.vessel_name', 'vessel_id');
                                    }
                                    return ManifestVessel::whereTempInvoiceNo($this->temp_inv_no)->get()
                                        ->pluck('vessel.vessel_name', 'vessel_id');
                                })
                                    ->afterStateUpdated(function (callable $get, callable $set){
                                        if($get('manifest') && $get('vessel')){
                                            $stockIds = Stock::whereManifestId($get('manifest'))->whereIn('vessel_id',$get('vessel'))->pluck('stock_id')->toArray();
                                            $weight = StockEntryDetail::whereIn('stock_entry_id',$stockIds)->sum('weight') ?? 0;
                                            $package = StockEntryDetail::whereIn('stock_entry_id',$stockIds)->sum('pieces') ?? 0;
                                            $preAlert = PreAlert::whereManifestId($get('manifest'))->first();
                                            $vessel = ContactVessel::find($get('vessel')[0]);
                                            $vessel_billing_address = optional($vessel->clientName)->name ?  optional($vessel->clientName)->name."\n".$vessel->billing_address : '';
                                            self::fetchVendor($get, $set,$preAlert);
                                            $set('packages', $package);
                                            $set('total_weight', $weight);
                                            $set('total_cost', $this->vendor_total_cost);
                                            $set('../../recipient', $vessel_billing_address);
                                        }else{
                                            $set('packages', '');
                                            $set('total_weight', '');
                                        }
                                    })
                                    ->searchable()->multiple()->reactive()->columnSpan(6)->visible(function (callable $get) {
                                        if ($get('manifest') != null) {
                                            return true;
                                        }
                                        return false;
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
                                    TextInput::make('vendor_name')->label('Vendor Name')->disabled()->reactive()->dehydrated()->columnSpan(2),
                                    TextInput::make('vendor_invoice')->label('Vendor Invoice')->disabled()->dehydrated()->columnSpan(1),
                                    TextInput::make('vendor_purchase_amount')->label('Purchase Amount')->reactive()->columnSpan(1)->reactive(),
                                    Select::make('vendor_currency')->options(Currency::pluck('name','name'))->reactive()->preload()->searchable()
                                        ->label('Currency')->columnSpan(1)
                                        ->reactive()->afterStateUpdated(function (callable $get, callable $set){
//                                self::calculate($get, $set);
                                        }),
                                    TextInput::make('vendor_gst')->label('Gst(%)')->reactive()->columnSpan(1),
                                    TextInput::make('vendor_gst_amount')->label(' GST Amount')->columnSpan(1)->reactive(),
                                    TextInput::make('vendor_final_amount')->label('Final Amount (USD)')->columnSpan(1)->reactive()
                                        ->columnSpan(1)
                                        ->afterStateUpdated(function (callable $get, callable $set){
                                            self::totalCostCalculate($get, $set);
                                        })
                                        ->required()->columnSpan(2)
                                        ->required()
                                ])->columnSpan(12)
                                ->disableItemDeletion()
                                ->disableItemCreation()
                                ->disableItemMovement()
                                ->reactive()
                                ->visible(function (callable $get) {
                                    if ($get('manifest') != null && $get('vessel') != null) {
                                        if(count($get('vessel')) > 0) {
                                            return true;
                                        }
                                        return false;
                                    }
                                    return false;
                                })->orderable(false),

                            TableRepeater::make('price_charges')->label('')
                                ->schema([
                                    Hidden::make('main_invoice_id'),
                                    Select::make('description')->searchable()->preload()->options(TariffMaster::pluck('name','id'))->label('Description'),
                                    TextInput::make('additional_description')->label('Additional Description'),
                                    Select::make('currency')->label('Currency')->required()
                                        ->options(Currency::pluck('name','name'))
                                        ->searchable(),
                                    TextInput::make('unit_price')->label('Unit Price')
                                        ->reactive()
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (Callable $get,Callable $set){
                                            $unit_price = preg_replace('/[^0-9.]/', '', $get('unit_price'));
//                                            $unit_price = $get('unit_price') ?? 0;
                                            $quantity = (float)$get('quantity') ?? 0;
                                            $gst = (float)$get('gst') ?? 0;
                                            if($unit_price) {
                                                $total_price = $quantity * $unit_price;
                                                $gst_amount = $total_price * ($gst / 100);
                                                $total_amount = $gst_amount + $total_price;
                                                $set('total_price',$total_price);
                                                $set('total_amount',$total_amount);
                                                self::finalProfitCalculate($get,$set);
                                            }
                                        }),
                                    TextInput::make('quantity')->label('Qty')
                                        ->reactive()
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (Callable $get,Callable $set){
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
                                        ->reactive()
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (Callable $get,Callable $set){
                                            $gst = 0;
                                            if (preg_match('/^[0-9.\-]*$/', $get('gst'))) {
                                                $gst = str_replace('-', '', $get('gst'));
                                                $set('gst', str_replace('-', '', $gst));

                                            } else {
                                                $gst = preg_replace('/[^0-9.]+/', '', $get('gst'));
                                                $set('gst', preg_replace('/[^0-9.]+/', '', $gst));
                                            }
                                            $quantity = $get('quantity') ?? 0;
                                            $unit_price = $get('unit_price') ?? 0;
                                            if($gst) {
                                                $total_price = $quantity * $unit_price;
                                                $gst_amount = $total_price * ($gst / 100);
                                                $total_amount = $gst_amount + $total_price;
                                                $set('total_price',$total_price);
                                                $set('total_amount',$total_amount);
                                            }
                                            self::finalProfitCalculate($get,$set);
                                        }),
                                    TextInput::make('total_amount')->label('Gross Value')->reactive()
                                        ->afterStateUpdated(function (callable $get, callable $set){

                                            self::finalProfitCalculate($get,$set);
                                        }),
                                ])->columnSpan(12)->orderable(false)
                                ->createItemButtonLabel('+ Add'),

                            Group::make()->schema([
                                Group::make()->columnSpan(10),
                                Placeholder::make('total_prices')->label('Total Price USD')
                                    ->content(function (callable $get, callable $set) {
                                        $total_price = (float)collect($get('price_charges'))
                                            ->pluck('total_amount')
                                            ->sum() ?? 0;

                                        $set('total_price', $total_price);
                                        return number_format(collect($get('price_charges'))
                                            ->pluck('total_amount')
                                            ->sum(),'2');
                                    })
                                    ->inlineLabel()->disabled()->columnSpan(2),

                                Hidden::make('total_price')->reactive()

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
                                        $total_price = collect($get('price_charges'))
                                            ->pluck('total_amount')
                                            ->sum() ?? 0;
                                        $total_cost = $get('total_cost') ?? 0;
                                        if($total_price > 0 ){
                                            $profit = $total_price - $total_cost;
                                            $profit_percentage = $total_cost > 0 ? (($total_price - $total_cost) / $total_cost) * 100 : 0;
                                            return number_format($profit,2) . '(' . number_format($profit_percentage, 2) . '%)';
                                        }
                                    })
                                    ->inlineLabel()->disabled()->columnSpan(2),

                                Hidden::make('total_profit')->reactive()

                            ])->columnSpan(12)->columns(12)

                        ])->columnSpan(12)->columns(12)->orderable(false)
                            ->maxItems($this->manifest_vessel_count)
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
            $set('../../total_cost', 0);
            $profit_per = '0(0%)';
            $set('../../total_profits',$profit_per);
        }

    }

    public static function finalProfitCalculate($get,$set)
    {
        if($get('unit_price') || $get('quantity') || $get('gst') || $get('total_amount')) {
            $priceCharges = $get('../../price_charges') ?? [];
            $vendorDetails = $get('../../vendor_invoice_details') ?? [];

            $total_price = collect($priceCharges)->pluck('total_amount')->sum();
            $total_cost = collect($vendorDetails)->pluck('vendor_final_amount')->sum();
//            $total_price = collect($get('../../price_charges'))
//                ->pluck('total_amount')
//                ->sum() ?? 0;
//            $total_cost = collect($get('../../vendor_invoice_details'))
//                ->pluck('vendor_final_amount')
//                ->sum() ?? 0;
            if ($total_price > 0 && $total_cost > 0) {
                $profit = $total_price - $total_cost;
                $profit_percentage = (($total_price - $total_cost) / $total_cost) * 100;
                $set('../../total_profit', $profit);
                $profit_per = number_format($profit, 2) . '(' . number_format($profit_percentage, 2) . '%)';
                $set('../../total_profits',$profit_per);
            }
            $set('../../total_cost', $total_cost);
        }else{
            $set('../../total_cost', 0);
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


    public function render()
    {
        return view('livewire.main-invoice.create');
    }

    public function submit()
    {
        $data = $this->form->getState();
        try {
            DB::beginTransaction();


            //Create Main Invoice
            $invoice = Invoice::whereTempInvoiceNo($this->temp_inv_no)->first();
            $invoiceAmount = (float)optional($invoice)->amount ?? 0;
            $mainInvoiceAmount = 0;
            $mainInvoiceCost = 0;
            $mainInvoicePrice = 0;
            $mainInvoiceProfit = 0;
            $subInvoiceTotal = [];
            $mainInvoiceCreate = new MainInvoice();
            $mainInvoiceCreate->recipient = $data['recipient'];
            $mainInvoiceCreate->invoice_id = $invoice->id;
            $mainInvoiceCreate->client_id = $invoice->client_id;
            $mainInvoiceCreate->invoice_no = $invoice->temp_invoice_no;
            $mainInvoiceCreate->invoice_date = $data['invoice_date'];
            $mainInvoiceCreate->due_date = $data['due_date'];
            $mainInvoiceCreate->payment_terms = $data['payment_terms'];
            $mainInvoiceCreate->invoice_currency = $data['invoice_currency'];
            $mainInvoiceCreate->customer_ref_no = $data['customer_ref_no'];
            $mainInvoiceCreate->billing_currency = $this->clientCurrency;
            $mainInvoiceCreate->billing_currency_total_amount = $data['billing_currency_total_amount'] ?? '';
            $mainInvoiceCreate->status = PaymentStatus::Draft;
            $mainInvoiceCreate->is_tts = array_key_exists('is_tts', $data) ? $data['is_tts'] : 0;
            $mainInvoiceCreate->notes = $data['notes'];
            $mainInvoiceCreate->created_by = auth()->id();
            $mainInvoiceCreate->save();

            //Create Sub Invoice
            foreach ($data['sub_invoice_detail'] as $subInvoice){
                $subInvoiceCreate = new SubInvoice();
                $subInvoiceCreate->main_invoice_id = $mainInvoiceCreate->id;
                $subInvoiceCreate->manifest_id = $subInvoice['manifest'];
                $subInvoiceCreate->vessel_id = $subInvoice['vessel'];
                $subInvoiceCreate->sub_invoice_no = $invoice->temp_invoice_no;
                $subInvoiceCreate->shipment_no = $subInvoice['shipment_ref'];
                $subInvoiceCreate->customer_ref_no = $subInvoice['client_ref'];
                $subInvoiceCreate->services = $subInvoice['services'];
                $subInvoiceCreate->invoice_date = $data['invoice_date'];
                $subInvoiceCreate->transport_doc_ref = $subInvoice['transport_doc_ref'];
                $subInvoiceCreate->origin_port = $subInvoice['origin'];
                $subInvoiceCreate->destination_port = $subInvoice['destination'];
                $subInvoiceCreate->eta = $subInvoice['eta'];
                $subInvoiceCreate->etd = $subInvoice['etd'];
                $subInvoiceCreate->total_profit = $subInvoice['total_profit'];
                $subInvoiceCreate->total_cost = $subInvoice['total_cost'];
                $subInvoiceCreate->total_price = $subInvoice['total_price'];
                $subInvoiceCreate->packages = $subInvoice['packages'];
                $subInvoiceCreate->total_weight = $subInvoice['total_weight'];
                $subInvoiceCreate->job_completion_date = $subInvoice['job_completion_date'];
                $subInvoiceCreate->save();

                //Create Sub Invoice Detail
                $invoiceAmount = 0;
                foreach($subInvoice['price_charges'] as $subInvoiceDetail){
                    $subInvoiceDetailCreate = new SubInvoiceDetail();
                    $subInvoiceDetailCreate->main_invoice_id = $mainInvoiceCreate->id;
                    $subInvoiceDetailCreate->sub_invoice_id = $subInvoiceCreate->id;
                    $subInvoiceDetailCreate->description = $subInvoiceDetail['description'];
                    $subInvoiceDetailCreate->additional_description = $subInvoiceDetail['additional_description'];
                    $subInvoiceDetailCreate->currency = $subInvoiceDetail['currency'];
                    $subInvoiceDetailCreate->unit_price = $subInvoiceDetail['unit_price'];
                    $subInvoiceDetailCreate->quantity = $subInvoiceDetail['quantity'];
                    $subInvoiceDetailCreate->total_price = $subInvoiceDetail['total_price'];
                    $subInvoiceDetailCreate->gst = $subInvoiceDetail['gst'];
                    $subInvoiceDetailCreate->total_amount = $subInvoiceDetail['total_amount'];
                    $subInvoiceDetailCreate->save();
                    $subInvoiceTotal[] = $subInvoiceDetailCreate->total_amount;

                    $invoiceAmount += (float)$subInvoiceDetail['total_amount'];

                }
//                $invoiceAmount = array_sum($subInvoiceTotal);

                //Create Sub Invoice Vendor Detail
                foreach($subInvoice['vendor_invoice_details'] as $vendorInvoiceDetail){
                    $subInvoiceVendorDetailCreate = new SubInvoiceVendor();
                    $subInvoiceVendorDetailCreate->sub_invoice_id = $subInvoiceCreate->id;
                    $subInvoiceVendorDetailCreate->vendor_id = $vendorInvoiceDetail['vendor_id'];
                    $subInvoiceVendorDetailCreate->vendor_invoice = $vendorInvoiceDetail['vendor_invoice'];
                    $subInvoiceVendorDetailCreate->vendor_purchase_amount = $vendorInvoiceDetail['vendor_purchase_amount'];
                    $subInvoiceVendorDetailCreate->vendor_currency = $vendorInvoiceDetail['vendor_currency'];
                    $subInvoiceVendorDetailCreate->vendor_gst = $vendorInvoiceDetail['vendor_gst'];
                    $subInvoiceVendorDetailCreate->vendor_gst_amount = $vendorInvoiceDetail['vendor_gst_amount'];
                    $subInvoiceVendorDetailCreate->vendor_final_amount = $vendorInvoiceDetail['vendor_final_amount'];
                    $subInvoiceVendorDetailCreate->save();

                }

                //Update Manifest Vessel status
                foreach($subInvoice['vessel'] as $vessel){
                    ManifestVessel::whereTempInvoiceNo($this->temp_inv_no)->whereManifestId($subInvoice['manifest'])->whereVesselId($vessel)->update(['status' => 1]);
                }
                $sub_no = 1000 + (int)$subInvoiceCreate->id;
                $subInvoiceCreate->update(['sub_invoice_no' => 'FM-FLIQ-SBINV-'.$sub_no,'invoice_amount' => $invoiceAmount , 'total_price' => $invoiceAmount]);
                $this->storeSubInvoicePdf($subInvoiceCreate->id);
            }
            $mainInvoiceCost = SubInvoice::whereMainInvoiceId($mainInvoiceCreate->id)->sum('total_cost');
            $mainInvoicePrice = SubInvoice::whereMainInvoiceId($mainInvoiceCreate->id)->sum('total_price');
            $mainInvoiceProfit = $mainInvoicePrice - $mainInvoiceCost;;
            $mainInvoiceAmount = SubInvoice::whereMainInvoiceId($mainInvoiceCreate->id)->sum('invoice_amount');
//                dd($mainInvoiceAmount,$mainInvoiceCost,$mainInvoicePrice,$mainInvoiceProfit);
            // $main_no = 1000 + (int)$mainInvoiceCreate->id;
            $main_no = $this->getNextSequenceInvoiceNo();
            $mainInvoiceCreate->update([
                'main_invoice_no' => $mainInvoiceCreate->is_tts ? 'FM-TTS-INV-'.$main_no : 'FM-FLIQ-INV-'.$main_no,
                'invoice_amount' => $mainInvoiceAmount,
                'total_cost' => $mainInvoiceCost,
                'total_price' => $mainInvoicePrice,
                'total_profit' => $mainInvoiceProfit
            ]);
            //Update Payment Status
            if($this->manifest_vessel_count == 1) {
                $preAlert = PreAlert::whereTempInvNo($this->temp_inv_no)->first();
                $preAlert->payment_status = PaymentStatus::Draft;
                $preAlert->save();
            }

            $invoiceTotalAmount = MainInvoice::whereInvoiceId($invoice->id)->sum('invoice_amount');
            $invoice->update(['amount' => $invoiceTotalAmount]);
            if($this->single_manifest_vessel_count == 1) {
                $this->storeMainSingleInvoicePdf($mainInvoiceCreate->id);
            }else{
                $this->storeMainInvoicePdf($mainInvoiceCreate->id);
            }

            DB::commit();

            Notification::make()
                ->title('Invoice created successfully')
                ->success()
                ->send();

            $this->closeModal();
            return redirect(PreAlertStage4::getUrl());

        } catch (\Exception $exception) {
            Log::emergency("Exception while completing pre alert " . $exception->getMessage() . " on line " . $exception->getLine());

            Notification::make()
                ->title($exception->getMessage())
                ->warning()
                ->send();
        }

    }

    function getNextSequenceInvoiceNo(){
//        $invoice = MainInvoice::orderBy('main_invoice_no','desc')->first();
        $invoice = MainInvoice::orderByRaw('CAST(SUBSTRING_INDEX(main_invoice_no, "-", -1) AS UNSIGNED) DESC')->first();
        if($invoice){
            $invoice_no = $invoice->main_invoice_no;
            $main_invoice_no = explode('-',$invoice_no);
            $main_invoice_increment_no = $main_invoice_no[3] + 1;
            return $main_invoice_increment_no;
        }
        return 1000;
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
//        view('pages.invoice.invoice');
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

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
