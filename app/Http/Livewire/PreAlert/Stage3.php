<?php

namespace App\Http\Livewire\PreAlert;

use App\Enums\InvoiceStatus;
use App\Enums\ManifestStatus;
use App\Enums\PaymentStatus;
use App\Enums\StageStatus;
use App\Filament\Pages\PreAlertStage4;
use App\Models\ContactList;
use App\Models\Currency;
use App\Models\CurrencyRate;
use App\Models\GeStock;
use App\Models\Invoice;
use App\Models\Manifest;
use App\Models\ManifestDetail;
use App\Models\PreAlert;
use App\Models\PreAlertVendor;
use App\Models\Stock;
use App\Services\SAPSyncService;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Icetalker\FilamentTableRepeater\Forms\Components\TableRepeater;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use LivewireUI\Modal\ModalComponent;

class Stage3 extends ModalComponent implements HasForms
{
    use InteractsWithForms;

    public $temp_inv_no, $vendor_invoice_detail = [], $client_id, $gst, $currency, $invoice_date, $accrual_date, $overdue_date, $gst_amount;

    public $client_po_media = [], $email_confirmation_media = [], $quote_confirmation_media = [], $pod_media = [], $existing_invoices = [];

    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    public function mount($tempInvNo)
    {
        $this->temp_inv_no = $tempInvNo;
        $preAlerts = PreAlert::whereTempInvNo($this->temp_inv_no)->whereStageStatus('Stage 3')->get();
        foreach ($preAlerts as $preAlert){
            $this->vendor_invoice_detail[] = [
                'pre_alert_id' => $preAlert->id,
                'temp_inv_no' => $preAlert->temp_inv_no,
                'invoice_date' => null,
                'overdue_date' => null,
                'accrual_date' => Carbon::now()->format('Y-m-d'),
                'vendor_name' => $preAlert->quote->vendor_name,
                'currency' => $preAlert->quote->currencyName->currency_detail ?? '',
                'vendor_invoice' => $preAlert->quote->vendor_invoice,
                'purchase_amount' => $preAlert->quote->purchase_amount,
                'gst_amount' => null,
                'usd_amount' => $preAlert->quote->usd_amount,
                'final_amount' => $preAlert->quote->usd_amount,
            ];
            $this->client_id = $preAlert->client_id;
        }

    }

    public function render()
    {
        return view('livewire.pre-alert.stage3');
    }

    protected function getFormModel(): Model|string|null
    {
        return Invoice::class;
    }

    protected function getFormSchema(): array
    {
        return [
            Group::make()->schema([
                Fieldset::make('upload_details')->label('Upload Details')->schema([
                    SpatieMediaLibraryFileUpload::make('pod_media')->label('Proof of Delivery')
                        ->collection('proof_of_delivery')->multiple()
                        ->required()
                        ->placeholder('Upload')
                        ->acceptedFileTypes(['application/pdf'])
                        ->columnSpan(3),
                    SpatieMediaLibraryFileUpload::make('client_po_media')->label('Client PO')
                        ->collection('client_po')
                        ->acceptedFileTypes(['application/pdf'])
                        ->placeholder('Upload')
                        ->columnSpan(3),
                    SpatieMediaLibraryFileUpload::make('email_confirmation_media')->label('Email Confirmation')
                        ->collection('email_confirmation')->multiple()
                        ->required()
                        ->placeholder('Upload')
                        ->acceptedFileTypes(['application/pdf'])
                        ->columnSpan(3),
//                    SpatieMediaLibraryFileUpload::make('quote_confirmation_media')->label('Quote Confirmation')
//                        ->collection('quote_confirmation')->required()
//                        ->columnSpan(3),
                ])->columns(12)->columnSpan(12),
                Fieldset::make('vendor_details')->label('Vendor Details')->schema([
                    TableRepeater::make('vendor_invoice_detail')->label('')
                        ->relationship('preAlertVendors')
                        ->schema([
                        Hidden::make('temp_inv_no'),
//                        Hidden::make('pre_alert_id'),
//                        Select::make('vendor_name')
//                            ->placeholder('Select')->allowHtml()
////                            ->options(ContactList::where('group_id','!=',8)->pluck('name','id'))
//                            ->options(function () {
//                                $array = [];
//                                foreach (ContactList::where('group_id','!=',[8,1])->get() as $contactList) {
//                                    $array[$contactList->id] = $contactList->name . ' <span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white bg-primary-500 whitespace-pre">'.$contactList->groupName->name .'</span>';
//                                }
//                                return $array;
//                            })
//                            ->searchable()->label('Vendor Name')->columnSpan(4)->required(),

                            Select::make('vendor_name')
                                ->allowHtml()
                                ->options(function () {
                                    $lastUpdated = ContactList::max('updated_at');
                                    $cacheKey = 'vendor_options_html_' . $lastUpdated;
                                    return \Cache::remember($cacheKey, 3600, function () {
                                        $array = [];
                                        foreach (ContactList::whereNotIn('group_id', [8, 1])->where('active','=',1)->get() as $contactList) {
                                            $array[$contactList->id] =
                                                $contactList->name .
                                                ' <span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white bg-primary-500 whitespace-pre">' .
                                                $contactList->groupName->name .
                                                '</span>';
                                        }

                                        return $array;
                                    });
                                })
                                ->placeholder('Select')
                                ->searchable()
                                ->label('Vendor Name')
                                ->columnSpan(2)
                                ->required(),
                        Select::make('pre_alert_id')->label('Manifest No')
                            ->placeholder('Select')
                            ->searchable()
                            ->options(function(){
                                return PreAlert::whereTempInvNo($this->temp_inv_no)->whereStageStatus('Stage 3')->pluck('pre_alert_code','id');
                            })->columnSpan(3)->required(),
                        TextInput::make('vendor_invoice')->label('Invoice No')->columnSpan(1)
                            ->afterStateUpdated(function (callable $get, callable $set){
                            $vendorInvoice = $get('vendor_invoice') ?? '';
                            if($vendorInvoice){
                                $prealertVendor = PreAlertVendor::whereNull('temp_inv_no')->whereVendorInvoice($vendorInvoice)->first();
                                if ($prealertVendor) {
                                    $set('invoice_date', optional($prealertVendor)->invoice_date);
                                    $set('overdue_date', optional($prealertVendor)->overdue_date);
                                    $set('purchase_amount', optional($prealertVendor)->purchase_amount);
                                    $set('currency', optional($prealertVendor)->currency);
                                    $set('gst', optional($prealertVendor)->gst);
                                    $set('gst_amount', optional($prealertVendor)->gst_amount);
                                    $set('final_amount', optional($prealertVendor)->final_amount);
                                }
                            }
                        })->required(),
                        DatePicker::make('invoice_date')->columnSpan(1)->closeOnDateSelection()->required()
                            ->reactive()
                        ->afterStateUpdated(function ($state, callable $set) {
                            if ($state) {
                                $payment_terms = 30;
                                $set('overdue_date', Carbon::parse($state)->addDays($payment_terms)->format('Y-m-d'));
                            } else {
                                $set('overdue_date', null);
                            }
                        }),
                        DatePicker::make('overdue_date')->columnSpan(1)->closeOnDateSelection()->required(),
                        TextInput::make('purchase_amount')->label('Purchase Amount')->columnSpan(1)
//                            ->afterStateUpdated(function (callable $get, callable $set){
//                                $set('purchase_amount',str_replace(',','',$get('purchase_amount')));
//                            })

                            ->numeric()
//                            ->afterStateUpdated(function (callable $get, callable $set){
//                                if (preg_match('/^[0-9.\-]*$/', $get('purchase_amount'))) {
//                                    $purchase_amount = str_replace('-', '', $get('purchase_amount'));
//                                    $set('purchase_amount', str_replace('-', '', $purchase_amount));
//
//                                } else {
//                                    $purchase_amount = preg_replace('/[^0-9.]+/', '', $get('purchase_amount'));
//                                    $set('purchase_amount', preg_replace('/[^0-9.]+/', '', $purchase_amount));
//                                }
//                                $vendorCurrency = $get('currency') ?? 0;
//                                $rate = 1;
//                                if($vendorCurrency){
//                                    $currency = Currency::whereName($vendorCurrency)->first();
//                                    if ($currency){
//                                        $currency_rate = CurrencyRate::whereQuoteCurrency($currency->id)->first();
//                                        if ($currency_rate) {
//                                            $rate = $currency_rate->convertion_rate;
//                                        }
//                                    }
//
//                                }
//                                if($purchase_amount){
//                                    $finalAmount = $purchase_amount * $rate;
//                                    $set('final_amount',$finalAmount);
//                                }else{
//                                    $set('final_amount','');
//                                }
//
//                        })
                            ->required(),
                        Select::make('currency')->options(Currency::pluck('name','name'))->preload()->searchable()
                            ->label('Currency')
                            ->placeholder('Select')
//                            ->afterStateUpdated(function (callable $get, callable $set){
//                                $vendorCurrency = $get('currency') ?? 0;
//                                $purchase_amount = $get('purchase_amount') ?? 0;
//                                $rate = 1;
//                                if($vendorCurrency){
//                                    $currency = Currency::whereName($vendorCurrency)->first();
//                                    if ($currency){
//                                        $currency_rate = CurrencyRate::whereQuoteCurrency($currency->id)->first();
//                                        if ($currency_rate) {
//                                            $rate = $currency_rate->convertion_rate;
//                                        }
//                                    }
//
//                                }
//                                if($vendorCurrency){
//                                    $finalAmount = $purchase_amount * $rate;
//                                    $set('final_amount',$finalAmount);
//                                }else{
//                                    $set('final_amount','');
//                                }
//                            })
                            ->required(),
                        TextInput::make('gst')->label('Gst(%)')->columnSpan(1)->numeric()
//                            ->afterStateUpdated(function (callable $get, callable $set){
//                                if (preg_match('/^[0-9.\-]*$/', $get('gst'))) {
//                                $gst = str_replace('-', '', $get('gst'));
//                                $set('gst', str_replace('-', '', $gst));
//
//                                } else {
//                                    $gst = preg_replace('/[^0-9.]+/', '', $get('gst'));
//                                    $set('gst', preg_replace('/[^0-9.]+/', '', $gst));
//                                }
//                            })
                            ->required(),
                        TextInput::make('gst_amount')->label('GST Amount')->columnSpan(1)->numeric()
//                            ->afterStateUpdated(function (callable $get, callable $set){
//                                $set('gst_amount',str_replace(',','',$get('gst_amount')));
//                            })
//                            ->afterStateUpdated(function (callable $get, callable $set) {
//                                $value = $get('gst_amount');
//
//                                if ($value !== null && $value !== '') {
//                                    $set('gst_amount', str_replace(',', '', $value));
//                                }
//                            })
//                            ->afterStateUpdated(function (callable $get, callable $set){
//                                if (preg_match('/^[0-9.\-]*$/', $get('gst'))) {
//                                    $gst_amount = str_replace('-', '', $get('gst_amount'));
//                                    $set('gst_amount', str_replace('-', '', $gst_amount));
//
//                                } else {
//                                    $gst_amount = preg_replace('/[^0-9.]+/', '', $get('gst_amount'));
//                                    $set('gst_amount', preg_replace('/[^0-9.]+/', '', $gst_amount));
//                                }
//
//                            })
                            ,
                        TextInput::make('final_amount')->label('Final Amount (USD)')
                            ->required()
                            ->numeric()
//                            ->afterStateUpdated(function (callable $get, callable $set){
//                                $set('final_amount',str_replace(',','',$get('final_amount')));
//                            })
//                            ->afterStateUpdated(function (callable $get, callable $set) {
//                                $value = str_replace(',', '', $get('final_amount'));
//                                if ($value !== $get('final_amount')) {
//                                    $set('final_amount', $value);
//                                }
//                            })
                            ->columnSpan(1)
//                            ->afterStateUpdated(function (callable $get, callable $set){
////                                self::calculate($get, $set);
//                                if (preg_match('/^[0-9.\-]*$/', $get('final_amount'))) {
//                                    $final_amount = str_replace('-', '', $get('final_amount'));
//                                    $set('final_amount', str_replace('-', '', $final_amount));
//
//                                } else {
//                                    $final_amount = preg_replace('/[^0-9.]+/', '', $get('final_amount'));
//                                    $set('final_amount', preg_replace('/[^0-9.]+/', '', $final_amount));
//                                }
//                                if($get('final_amount')){
//                                    $set('usd_amount',$get('final_amount'));
//                                }else{
//                                    $set('usd_amount','');
//                                }
//                            })
                            ,
                            SpatieMediaLibraryFileUpload::make('vendor_invoice_media')->label('Invoice Upload')
                            ->collection('vendor_invoice')->columnSpan(1)
                                ->placeholder('Upload')
                                ->acceptedFileTypes(['application/pdf'])
                            ->required(),
                            Hidden::make('usd_amount')->label('Amount (USD)')->columnSpan(1),
                    ])->orderable(false)
                        ->createItemButtonLabel('+ Add')

                        ->mutateRelationshipDataBeforeCreateUsing(function (array $data): array {
                            $data['accrual_date'] = Carbon::now()->format('Y-m-d');
                            $data['temp_inv_no'] = $this->temp_inv_no;
                            $data['created_by'] = auth()->id();

                            return $data;
                        })
                        ->columnSpan(12)->columns(12)
                ])->columns(12)->columnSpan(12),
            ])->columns(12)
        ];
    }

    public static function calculate($get, $set)
    {
        $purchase_amount = (float)$get('purchase_amount') ?? 0;
        $currency = $get('currency') ?? '';
        $currencyValue = 0;
        if($currency){
            $currencyId = Currency::whereName($currency)->first();
            $currencyRate = CurrencyRate::whereQuoteCurrency($currencyId->id)->first();
            $currencyValue = $currencyRate->convertion_rate ?? 1;
        }
        $final_amount = $purchase_amount * $currencyValue;

        $set('usd_amount',$final_amount);
        $set('final_amount',$final_amount);
    }

    public function submit()
    {

        $data = $this->form->getState();
        try {
            DB::beginTransaction();

            $preAlertVessels = PreAlert::whereTempInvNo($this->temp_inv_no)->pluck('vessel_id')->toArray();
            $vesselArr = array_values(collect($preAlertVessels)->flatten(1)->unique()->toArray());
            $clientDetail = ContactList::find($this->client_id);
            $recipient = $clientDetail->name ?? ''.$clientDetail->address ?? '';

            $data['temp_invoice_no'] = $this->temp_inv_no;
            $data['client_id'] = $this->client_id;
//            $data['pre_alert_id'] = $this->pre_alert_id;
            $data['vessel_id'] = $vesselArr;
            $data['recipient'] = $recipient;
            $data['status'] = InvoiceStatus::Pending;
            $data['payment_status'] = PaymentStatus::Draft;
            $data['payment_terms'] = $clientDetail->payment_terms ?? '';

            $invoice = Invoice::create($data);
            $this->form->model($invoice)->saveRelationships();
            $preAlertVendorInv = PreAlertVendor::whereTempInvNo($this->temp_inv_no)->pluck('vendor_invoice')->toArray();
            $deleteExistingInv = count($preAlertVendorInv) > 0 ?  PreAlertVendor::whereNull('temp_inv_no')->whereIn('vendor_invoice',$preAlertVendorInv)->delete() : '';
//            $pdfMerger = PdfMerger::init();
//            $pod = $invoice->getMedia('proof_of_delivery');
//            $clientPo = $invoice->getFirstMedia('client_po');
//            $email_confirmation = $invoice->getMedia('email_confirmation');
//            foreach ($pod as $proofDoc) {
//                $pdfMerger->addPDF($proofDoc->getPath());
//            }
//            if ($clientPo && $clientPo->getPath()) {
//                $pdfMerger->addPDF($clientPo->getPath());
//            }
//            foreach ($email_confirmation as $emailDoc) {
//                $pdfMerger->addPDF($emailDoc->getPath());
//            }
//
//            $pdfMerger->merge();
//
//            $path = public_path('uploads/');
//            $fileName = $invoice->temp_invoice_no.'.pdf';
//            $pdfMerger->save($path.$fileName) ;
//
//            $invoice->addMedia($path.$fileName)->toMediaCollection('combined_docs');

            // For main invoice
//            foreach ($vesselArr as $vessel) {
//                $mainInvData = [];
//                $mainInvData['invoice_id'] = $invoice->id;
//                $mainInvData['client_id'] = $this->client_id;
//                $mainInvData['vessel_id'] = $vessel;
//                $mainInvData['invoice_no'] = $this->temp_inv_no;
//                $mainInvData['recipient'] = $recipient;
//                $mainInvData['payment_terms'] = $clientDetail->payment_terms ?? '';
//
//                $vesselStr = (string) $vessel;
//                $vesselInt = (int) $vessel;
//                $mainInvoice = MainInvoice::create($mainInvData);
//
//                $preAlerts = PreAlert::whereJsonContains('vessel_id', $vesselStr)->orWhereJsonContains('vessel_id', $vesselInt)->get();
//                foreach ($preAlerts as $preAlert){
//                    $subInvoice = new SubInvoice();
//                    $subInvoice->main_invoice_id = $mainInvoice->id;
//                    $subInvoice->sub_invoice_no = $mainInvoice->invoice_no;
//                    $subInvoice->vessel_id = $vesselInt;
//                    $subInvoice->shipment_no = $preAlert->manifest->manifest_code;
//                    $subInvoice->recipient = $recipient;
//                    $subInvoice->payment_terms = $clientDetail->payment_terms ?? '';
//                    $subInvoice->save();
//
//                    $quoteTariffs = QuoteTariff::whereQuoteId($preAlert->quote_id)->get();
//                    foreach ($quoteTariffs as $quoteTariff){
//                        $subInvoiceDetail = new SubInvoiceDetail();
//                        $subInvoiceDetail->main_invoice_id = $mainInvoice->id;
//                        $subInvoiceDetail->sub_invoice_id = $subInvoice->id;
//                        $subInvoiceDetail->description = $quoteTariff->tariff_name;
//                        $subInvoiceDetail->save();
//                    }
//                }
//            }

//            dd($invoice);

            $preAlerts = PreAlert::whereTempInvNo($this->temp_inv_no)->get();
            foreach ($preAlerts as $preAlert){
                $preAlert->payment_status = PaymentStatus::Draft;
                $preAlert->stage_status = StageStatus::Stage4;
                $preAlert->save();

                //update manifest status to preAlert stage 4
                $manifest = Manifest::find($preAlert->manifest_id);
                $manifest->status = ManifestStatus::PreAlertStage4;  // From Stage 3
                $manifest->save();

                $manifestDetails = ManifestDetail::where('manifest_id', $manifest->id)->get();
                $stockEntryIds = $manifestDetails->pluck('stock_entry_id')->filter();
                if ($stockEntryIds->isEmpty()) {
                    continue;
                }
                $stockRows = Stock::whereIn('stock_id', $stockEntryIds)->get();
                if ($stockRows->isEmpty()) {
                    continue;
                }
                $allDelivered = $stockRows->every(fn ($row) => $row->status === 'DELIVERED');
                $singleDelivered = ($stockRows->count() === 1 && $stockRows->first()->status === 'DELIVERED');
                if ($allDelivered || $singleDelivered) {
                    foreach ($stockRows as $stock) {
                        if ($stock->status !== 'DELIVERED') {
                            continue;
                        }
                        $geStock = GeStock::find($stock->ge_stock_id);
                        if ($geStock) {
                            $geStock->update([
                                'order_status' => 'DELIVERED',
                            ]);
                            (new SAPSyncService())->syncRecordsToSAP(collect([$geStock]));
                        }
                    }
                }

            }

            DB::commit();

            Notification::make()
                ->title('Moved to stage 4!')
                ->success()
                ->send();

            $this->closeModal();
            return redirect(PreAlertStage4::getUrl());

        } catch (\Exception $exception) {
            Log::emergency("Exception while completing pre alert " . $exception->getMessage() . " on line " . $exception->getLine());

            Notification::make()
                ->title($exception->getMessage() . " on line " . $exception->getLine())
                ->warning()
                ->send();
        }

    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
