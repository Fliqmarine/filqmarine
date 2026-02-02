<?php

namespace App\Http\Livewire\PreAlert;

use App\Filament\Pages\PreAlertStage4;
use App\Models\ContactList;
use App\Models\Currency;
use App\Models\CurrencyRate;
use App\Models\Invoice;
use App\Models\MainInvoice;
use App\Models\PreAlert;
use App\Models\PreAlertVendor;
use App\Models\SubInvoice;
use App\Models\SubInvoiceVendor;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ViewField;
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

class EditVendor extends ModalComponent implements HasForms
{
    use InteractsWithForms;

    public ?Invoice $invoice = null;
    public $vendor_details;

    public $temp_inv_no, $vendor_invoice_detail, $client_id, $gst, $currency, $invoice_date, $accrual_date, $overdue_date, $gst_amount;

    public $item_id, $invoice_id, $pre_alert_id, $vendor_invoice_media = [], $invoice_doc, $vendorIds = [], $subInvoiceIds = [];

    public static function modalMaxWidth(): string
    {
        return '7xl';
    }


    public function mount($tempInvNo, $client_id)
    {
        $this->temp_inv_no = $tempInvNo;
        $this->invoice = Invoice::whereTempInvoiceNo($tempInvNo)->whereClientId($client_id)->first();
        $preAlerts = PreAlert::whereTempInvNo($this->temp_inv_no)->whereClientId($client_id)->whereStageStatus('Stage 4')->pluck('id')->toArray();
        $this->vendor_details = PreAlertVendor::whereTempInvNo($this->temp_inv_no)->orWhereIn('pre_alert_id',$preAlerts)->get();
//dd($this->invoice->preAlertVendors);
//        $this->invoice->setRelation('preAlertVendors', $this->invoice->preAlertVendors);
//        $this->form->fill($this->invoice->toArray());

        foreach ($this->vendor_details as  $vendor_detail){
//            dd($vendor_detail->getFirstMediaUrl('vendor_invoice'));
            $this->vendor_invoice_detail[] = [
                'item_id' => $vendor_detail->id,
                'invoice_pdf' => $vendor_detail->id,
                'pre_alert_id' => $vendor_detail->pre_alert_id,
                'temp_inv_no' => $vendor_detail->temp_inv_no,
                'invoice_date' => $vendor_detail->invoice_date,
                'overdue_date' => $vendor_detail->overdue_date,
                'accrual_date' => $vendor_detail->accrual_date,
                'vendor_name' => $vendor_detail->vendor_name,
                'currency' => $vendor_detail->currency ?? '',
                'vendor_invoice' => $vendor_detail->vendor_invoice,
                'purchase_amount' => $vendor_detail->purchase_amount,
                'usd_amount' => $vendor_detail->usd_amount,
                'gst_amount' => $vendor_detail->gst_amount,
                'final_amount' => $vendor_detail->final_amount,
                'gst' => $vendor_detail->gst,
                'invoice_id' => $vendor_detail->invoice_id,
                'credit_note' => $vendor_detail->credit_note,
//                'vendor_invoice_media' => $vendor_detail->getMedia('vendor_invoice')
            ];
            $this->vendorIds[] = $vendor_detail->id;

//            $this->invoice->setRelation('vendor_invoice_detail', $this->vendor_invoice_detail);
            $this->invoice_id = $vendor_detail->invoice_id;
            $this->pre_alert_id = $vendor_detail->pre_alert_id;
        }
    }

    protected function getFormModel(): Model|string|null
    {
        return Invoice::class;
    }

    protected function getFormSchema(): array
    {
        return [
            Group::make()->schema([
                Hidden::make('invoice_id'),
                Fieldset::make('vendor_details')->label('Vendor Details')->schema([
                    TableRepeater::make('vendor_invoice_detail')->label('')
//                        ->relationship('preAlertVendors')
                        ->schema([
//                            Hidden::make('pre_alert_id'),
                            Hidden::make('item_id'),
                            Hidden::make('invoice_id'),
                            Hidden::make('accrual_date'),
                            Hidden::make('temp_inv_no'),
//                            Select::make('vendor_name')->allowHtml()
////                                ->options(ContactList::where('group_id','!=',8)->pluck('name','id'))
//                                ->options(function () {
//                                    $array = [];
//                                    foreach (ContactList::where('group_id','!=',[8,1])->get() as $contactList) {
//                                        $array[$contactList->id] = $contactList->name . ' <span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white bg-primary-500 whitespace-pre">'.$contactList->groupName->name .'</span>';
//                                    }
//                                    return $array;
//                                })
//                                ->placeholder('Select')
//                                ->searchable()->label('Vendor Name')->columnSpan(2)->required(),

                            Select::make('vendor_name')
                                ->allowHtml()
                                ->options(function () {
                                    return \Cache::rememberForever('vendor_options_html', function () {
                                        $array = [];
                                        foreach (ContactList::whereNotIn('group_id', [8,1])->where('active','=',1)->get() as $contactList) {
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
                                    return PreAlert::whereTempInvNo($this->temp_inv_no)->whereStageStatus('Stage 4')->pluck('pre_alert_code','id');
                                })->columnSpan(3)->required(),
                            TextInput::make('vendor_invoice')->label('Invoice No')->columnSpan(1)

                                ->live(onBlur: true)
//                ->required(),
                                ->reactive()->afterStateUpdated(function (callable $get, callable $set){
                                    $vendorInvoice = $get('vendor_invoice') ?? '';
                                    if($vendorInvoice){
                                        $prealertVendor = PreAlertVendor::whereNull('temp_inv_no')->whereVendorInvoice($vendorInvoice)->first();
                                        $set('invoice_date',optional($prealertVendor)->invoice_date);
                                        $set('overdue_date',optional($prealertVendor)->overdue_date);
                                        $set('purchase_amount',optional($prealertVendor)->purchase_amount);
                                        $set('currency',optional($prealertVendor)->currency);
                                        $set('gst',optional($prealertVendor)->gst);
                                        $set('gst_amount',optional($prealertVendor)->gst_amount);
                                        $set('final_amount',optional($prealertVendor)->final_amount);
                                    }
                                }),
                            DatePicker::make('invoice_date')->columnSpan(1)->closeOnDateSelection()->required()
                                ->reactive()
                                ->live(debounce: 0)
                                ->afterStateUpdated(function ($state, callable $set) {
                                    if ($state) {
                                        $payment_terms = 30;
                                        $set('overdue_date', Carbon::parse($state)->addDays($payment_terms)->format('Y-m-d'));
                                    } else {
                                        $set('overdue_date', null);
                                    }
                                }),
                            DatePicker::make('overdue_date')->columnSpan(1)->closeOnDateSelection()->required(),
                            TextInput::make('purchase_amount')->label('Purchase Amount')->columnSpan(1)->reactive()
                                ->numeric()
                                ->live(onBlur: true)
//                                ->afterStateUpdated(function (callable $get, callable $set){
//                                    if (preg_match('/^[0-9.\-]*$/', $get('purchase_amount'))) {
//                                        $purchase_amount = str_replace('-', '', $get('purchase_amount'));
//                                        $set('purchase_amount', str_replace('-', '', $purchase_amount));
//
//                                    } else {
//                                        $purchase_amount = preg_replace('/[^0-9.]+/', '', $get('purchase_amount'));
//                                        $set('purchase_amount', preg_replace('/[^0-9.]+/', '', $purchase_amount));
//                                    }
//                                    $vendorCurrency = $get('currency') ?? 0;
//                                    $rate = 1;
//                                    if($vendorCurrency){
//                                        $currency = Currency::whereName($vendorCurrency)->first();
//                                        if ($currency){
//                                            $currency_rate = CurrencyRate::whereQuoteCurrency($currency->id)->first();
//                                            if ($currency_rate) {
//                                                $rate = $currency_rate->convertion_rate;
//                                            }
//                                        }
//
//                                    }
//                                    if($purchase_amount){
//                                        $finalAmount = $purchase_amount * $rate;
//                                        $set('final_amount',$finalAmount);
//                                    }else{
//                                        $set('final_amount','');
//                                    }
//                                })
                                ->required(),
                            Select::make('currency')->options(Currency::pluck('name','name'))->preload()->searchable()
                                ->placeholder('Select')
                                ->label('Currency')->columnSpan(1)
                                ->reactive()
//                                ->afterStateUpdated(function (callable $get, callable $set){
//
//                                    $vendorCurrency = $get('currency') ?? 0;
//                                    $purchase_amount = $get('purchase_amount') ?? 0;
//                                    $rate = 1;
//                                    if($vendorCurrency){
//                                        $currency = Currency::whereName($vendorCurrency)->first();
//                                        if ($currency){
//                                            $currency_rate = CurrencyRate::whereQuoteCurrency($currency->id)->first();
//                                            if ($currency_rate) {
//                                                $rate = $currency_rate->convertion_rate;
//                                            }
//                                        }
//
//                                    }
//                                    if($vendorCurrency){
//                                        $finalAmount = $purchase_amount * $rate;
//                                        $set('final_amount',$finalAmount);
//                                    }else{
//                                        $set('final_amount','');
//                                    }
//                                })
                                ->required(),
                            TextInput::make('gst')->label('Gst(%)')->columnSpan(1)->reactive()->numeric()
//                                ->afterStateUpdated(function (callable $get, callable $set){
//                                    if (preg_match('/^[0-9.\-]*$/', $get('gst'))) {
//                                        $gst = str_replace('-', '', $get('gst'));
//                                        $set('gst', str_replace('-', '', $gst));
//
//                                    } else {
//                                        $gst = preg_replace('/[^0-9.]+/', '', $get('gst'));
//                                        $set('gst', preg_replace('/[^0-9.]+/', '', $gst));
//                                    }
//
//                                })
                                ->required(),
                            TextInput::make('gst_amount')->label('GST Amount')->columnSpan(1)->reactive()
                                ->numeric()
                                ->live(onBlur: true),
//                                ->afterStateUpdated(function (callable $get, callable $set){
//                                    if (preg_match('/^[0-9.\-]*$/', $get('gst_amount'))) {
//                                        $gst_amount = str_replace('-', '', $get('gst_amount'));
//                                        $set('gst_amount', str_replace('-', '', $gst_amount));
//
//                                    } else {
//                                        $gst_amount = preg_replace('/[^0-9.]+/', '', $get('gst_amount'));
//                                        $set('gst_amount', preg_replace('/[^0-9.]+/', '', $gst_amount));
//                                    }
//                                }),
                            TextInput::make('final_amount')->label('Final Amount (USD)')
                                ->required()
                                ->numeric()
                                ->live(onBlur: true)
                                ->afterStateUpdated(function (callable $get, callable $set){
                                    $set('final_amount',str_replace(',','',$get('final_amount')));
                                })
                                ->columnSpan(1)->reactive(),
//                                ->afterStateUpdated(function (callable $get, callable $set){
////                                self::calculate($get, $set);
//                                    if (preg_match('/^[0-9.\-]*$/', $get('final_amount'))) {
//                                        $final_amount = str_replace('-', '', $get('final_amount'));
//                                        $set('final_amount', str_replace('-', '', $final_amount));
//
//                                    } else {
//                                        $final_amount = preg_replace('/[^0-9.]+/', '', $get('final_amount'));
//                                        $set('final_amount', preg_replace('/[^0-9.]+/', '', $final_amount));
//                                    }
//                                    if($get('final_amount')){
//                                        $set('usd_amount',$get('final_amount'));
//                                    }else{
//                                        $set('usd_amount','');
//                                    }
//                                }),
                            FileUpload::make('vendor_invoice_media')
                                ->label('Invoice Upload')
                                ->columnSpan(1)
                                ->acceptedFileTypes(['application/pdf'])
                                ->placeholder('Upload')
                                ->required(function (callable $get){
                                    if(empty($get('item_id'))){
                                        return true;
                                    }
                                    return false;
                                }),
                            ViewField::make('invoice_pdf')->view('forms.invoice-pdf')->label('Uploaded Invoice')->visible(function (callable $get){
                                if(empty($get('item_id'))){
                                    return false;
                                }
                                return true;
                            })->id(function (callable $get){
                                if($get('item_id')){
                                    return $get('item_id');
                                }
                            })
                                ->columnSpan(1),
                            Hidden::make('usd_amount')->label('Amount (USD)')->columnSpan(1),
                        ])->orderable(false)
                        ->createItemButtonLabel('+ Add')->disableItemDeletion(function(callable $get, callable $set){
                            $get('vendor_invoice_detail');
                            if(count($get('vendor_invoice_detail')) > 0) {
                                return false;
                            }else{
                                $get('vendor_invoice_detail');
//                                self::vendorFetch($get, $set);
//                                return true;
                            }
                        })

//                        ->mutateRelationshipDataBeforeFillUsing(function (array $data): array {
//                            $data['accrual_date'] = Carbon::now()->format('Y-m-d');
//                            $data['temp_inv_no'] = $this->temp_inv_no;
//
//                            return $data;
//                        })
                        ->columnSpan(12)->columns(12)
                ])->columns(12)->columnSpan(12),
            ])->columns(12)
        ];
    }

    public function vendorFetch($get, $set)
    {

//        $set('vendor_invoice_detail.items.pre_alert_id',null);
//        $set('vendor_invoice_detail.items.item_id',null);
//        $set('vendor_invoice_detail.items.invoice_id',null);
//        $set('vendor_invoice_detail.items.accrual_date',null);
//        $set('vendor_invoice_detail.items.temp_inv_no',null);
//        $set('vendor_invoice_detail.items.vendor_name',null);
//        $set('vendor_invoice_detail.items.vendor_invoice',null);
//        $set('vendor_invoice_detail.items.invoice_date',null);
//        $set('vendor_invoice_detail.items.overdue_date',null);
//        $set('vendor_invoice_detail.items.purchase_amount',null);
//        $set('vendor_invoice_detail.items.currency',null);
//        $set('vendor_invoice_detail.items.gst',null);
//        $set('vendor_invoice_detail.items.gst_amount',null);
//        $set('vendor_invoice_detail.items.final_amount',null);
//        $set('vendor_invoice_detail.items.vendor_invoice_media',[]);
//        $set('vendor_invoice_detail.items.invoice_pdf',null);
//        $set('vendor_invoice_detail.items.usd_amount',null);
//        $rows = $get('vendor_invoice_detail');
//        $row = array_filter($rows, function($key) {
//            return str_starts_with($key, 'item');
//        }, ARRAY_FILTER_USE_KEY);
//
////        dd($rows,$row);
//        $set('vendor_invoice_detail', $row);
        $this->vendor_invoice_detail[] = [
            'pre_alert_id' => $this->pre_alert_id,
            'item_id' => null,
            'temp_inv_no' => $this->temp_inv_no,
            'invoice_id' => $this->invoice_id,
            'invoice_date' => null,
            'overdue_date' => null,
            'accrual_date' => Carbon::now()->format('Y-m-d'),
            'vendor_name' => null,
            'currency' => null,
            'vendor_invoice' => null,
            'purchase_amount' => null,
            'gst_amount' => null,
            'usd_amount' => null,
            'final_amount' => null,
            'invoice_pdf' => [],
        ];
        return $this->vendor_invoice_detail;
    }

    public static function calculate($get, $set)
    {
        $purchase_amount = (int)$get('purchase_amount') ?? 0;
        $gst = (int)$get('gst') ?? 0;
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
        $newVendors = array_filter(collect($data['vendor_invoice_detail'])->pluck('item_id')->toArray());
        $removedVendors = array_diff($this->vendorIds,$newVendors);
        if(count($removedVendors) > 0){
            foreach($removedVendors as $existingVendor){
                $prealert_vendor = PreAlertVendor::find($existingVendor);
                $mainInvoice = MainInvoice::where('invoice_no',$prealert_vendor->temp_inv_no)->first();
                if($mainInvoice){
                    $sub_invoice_ids = SubInvoice::whereMainInvoiceId($mainInvoice->id)->pluck('id')->toArray();
                    SubInvoiceVendor::whereIn('sub_invoice_id',$sub_invoice_ids)->whereVendorId($prealert_vendor->vendor_name)->whereVendorInvoice($prealert_vendor->vendor_invoice)->delete();
                    $prealert_vendor->delete();
                }else{
                    $prealert_vendor->delete();
                }
            }
        }else{

            $prealert_vendor = PreAlertVendor::find($newVendors[0]);
            $subInvoiceVendor = SubInvoiceVendor::whereVendorId($prealert_vendor->vendor_name)->whereVendorInvoice($prealert_vendor->vendor_invoice);
            $this->subInvoiceIds = $subInvoiceVendor->get()->pluck('sub_invoice_id')->toArray();
        }
        try {
            DB::beginTransaction();

            foreach($data['vendor_invoice_detail'] as $vendor_invoice_detail){
                    if($vendor_invoice_detail['item_id']){

                        $updateVendor = PreAlertVendor::find($vendor_invoice_detail['item_id']);
//                        $data['accrual_date'] = empty($updateVendor->accrual_date) ? Carbon::now()->format('Y-m-d') : $updateVendor->accrual_date;
//                        $updateVendor->update($data);

                        $updateVendor->accrual_date = empty($updateVendor->accrual_date) ? Carbon::now()->format('Y-m-d') : $updateVendor->accrual_date;
                        $updateVendor->invoice_date = $vendor_invoice_detail['invoice_date'];
                        $updateVendor->overdue_date = $vendor_invoice_detail['overdue_date'];
                        $updateVendor->vendor_name = $vendor_invoice_detail['vendor_name'];
                        $updateVendor->currency = $vendor_invoice_detail['currency'];
                        $updateVendor->vendor_invoice = $vendor_invoice_detail['vendor_invoice'];
                        $updateVendor->pre_alert_id = $vendor_invoice_detail['pre_alert_id'];
                        $updateVendor->purchase_amount = $vendor_invoice_detail['purchase_amount'];
                        $updateVendor->usd_amount = $vendor_invoice_detail['usd_amount'];
                        $updateVendor->gst_amount = $vendor_invoice_detail['gst_amount'];
                        $updateVendor->final_amount = $vendor_invoice_detail['final_amount'];
                        $updateVendor->gst = $vendor_invoice_detail['gst'];
                        $updateVendor->invoice_id = $vendor_invoice_detail['invoice_id'];
                        $updateVendor->updated_by = auth()->id();
                        $updateVendor->save();
                        if (!empty($vendor_invoice_detail['vendor_invoice_media'])) {
                            $updateVendor->addMedia(storage_path('app/public/' . $vendor_invoice_detail['vendor_invoice_media'] ))->toMediaCollection('vendor_invoice');
                        }
                    }else{
                        $createVendor = new PreAlertVendor();
                        $createVendor->accrual_date = Carbon::now()->format('Y-m-d');
                        $createVendor->invoice_date = $vendor_invoice_detail['invoice_date'];
                        $createVendor->temp_inv_no = $this->temp_inv_no;
                        $createVendor->overdue_date = $vendor_invoice_detail['overdue_date'];
                        $createVendor->vendor_name = $vendor_invoice_detail['vendor_name'];
                        $createVendor->currency = $vendor_invoice_detail['currency'];
                        $createVendor->vendor_invoice = $vendor_invoice_detail['vendor_invoice'];
                        $createVendor->purchase_amount = $vendor_invoice_detail['purchase_amount'];
                        $createVendor->usd_amount = $vendor_invoice_detail['usd_amount'];
                        $createVendor->gst_amount = $vendor_invoice_detail['gst_amount'];
                        $createVendor->final_amount = $vendor_invoice_detail['final_amount'];
                        $createVendor->gst = $vendor_invoice_detail['gst'];
                        $createVendor->invoice_id = $this->invoice_id;
                        $createVendor->created_by = auth()->id();
                        $createVendor->pre_alert_id = $vendor_invoice_detail['pre_alert_id'] ?? 0;
                        if($createVendor->invoice_date && $createVendor->temp_inv_no){
                            $createVendor->save();

                            foreach($this->subInvoiceIds as $subInvoiceId){
                                $subInvoiceVendorDetailUpdate = new SubInvoiceVendor();
                                $subInvoiceVendorDetailUpdate->sub_invoice_id = $subInvoiceId;
                                $subInvoiceVendorDetailUpdate->vendor_id = $createVendor->vendor_name;
                                $subInvoiceVendorDetailUpdate->vendor_invoice = $createVendor->vendor_invoice;
                                $subInvoiceVendorDetailUpdate->vendor_purchase_amount = 0;
                                $subInvoiceVendorDetailUpdate->vendor_currency = $createVendor->currency;
                                $subInvoiceVendorDetailUpdate->vendor_gst = 0;
                                $subInvoiceVendorDetailUpdate->vendor_gst_amount = 0;
                                $subInvoiceVendorDetailUpdate->vendor_final_amount = 0;
                                $subInvoiceVendorDetailUpdate->save();
                            }
                        }
                        if (!empty($vendor_invoice_detail['vendor_invoice_media'])) {
                            $createVendor->addMedia(storage_path('app/public/' . $vendor_invoice_detail['vendor_invoice_media'] ))->toMediaCollection('vendor_invoice');
                        }

                    }
            }
            $preAlertVendorInv = PreAlertVendor::whereTempInvNo($this->temp_inv_no)->pluck('vendor_invoice')->toArray();
            $deleteExistingInv = count($preAlertVendorInv) > 0 ?  PreAlertVendor::whereNull('temp_inv_no')->whereIn('vendor_invoice',$preAlertVendorInv)->delete() : '';

            DB::commit();

            Notification::make()
                ->title('Vendor details Updated')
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

    public function render()
    {
        return view('livewire.pre-alert.edit-vendor');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
