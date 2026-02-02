<?php

namespace App\Filament\Pages;

use App\Enums\PaymentStatus;
use App\Helpers\Helper;
use App\Models\ContactList;
use App\Models\PreAlert;
use App\Models\PreAlertVendor;
use App\Models\VendorPayment;
use App\Models\VendorPaymentLog;
use Awcodes\FilamentTableRepeater\Components\TableRepeater;
use Awcodes\TableRepeater\Header;
use Carbon\Carbon;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\HtmlString;

class VendorPayUpdate extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.vendor-pay-update';

    protected static ?string $navigationLabel = 'Vendor Payment';

    protected static bool $shouldRegisterNavigation = false;

    protected ?string $heading = 'Vendor Payment';

    public $preAlertVendor = [];

    public $vendor_id, $total_amount, $paid_amount, $balance_amount, $amount, $payment_date, $vendorPayment, $bank_ref_no, $bank_statement = [], $vendor, $currency, $manifest_id = [], $manifest_no = [], $received_date;

    public $uploadedFile, $vendor_invoice, $vendor_bank_ref, $bank_charges, $description, $total_amount_lc, $lc, $outstanding_lc, $pre_alert_vendor_id;

    public $balance_amount_lc;
    public $invoice_details = [];
    public bool $isSending = false;

    public function mount(Request $request)
    {
        $this->vendor_id = $request->get('selectedVendor');
        $this->vendor_invoice = explode(',',$request->get('vendor_invoice'));
        $vendorPayIds = PreAlertVendor::whereIn('id',$this->vendor_invoice)->where(function ($query) {
            return $query->whereNull('status')->orWhere('status', '!=', PaymentStatus::Paid);
        })->pluck('id')->toArray();
        if(empty($vendorPayIds)) {
            $vendorPayIds = PreAlertVendor::whereVendorName($this->vendor_id)->whereIn('vendor_invoice', $this->vendor_invoice)->pluck('id')->toArray();
        }
        foreach ($vendorPayIds as $vendorPayId) {
            $this->preAlertVendor[] = $vendorPayId;
        }
        $vendorTempInvoice = PreAlertVendor::whereIn('id', $this->preAlertVendor)->pluck('temp_inv_no')->toArray();
        $this->manifest_no = PreAlert::whereIn('temp_inv_no', $vendorTempInvoice)->pluck('pre_alert_code','manifest_id')->toArray();
        $this->vendor = ContactList::whereId($this->vendor_id)->first();
        $invoice_amount = PreAlertVendor::whereIn('id', $this->preAlertVendor)->sum('final_amount');
        $balance_amount = VendorPayment::whereIn('vendor_id', $this->preAlertVendor)->sum('amount');
        $this->balance_amount = $invoice_amount - $balance_amount;
        $this->total_amount_lc = PreAlertVendor::whereIn('id', $this->preAlertVendor)->sum('purchase_amount');
        $this->lc = optional(PreAlertVendor::whereIn('id', $this->preAlertVendor)->first())->currency;
        $this->total_amount = $invoice_amount;
        $currencyRate = $invoice_amount > 0 ? $this->total_amount_lc / $invoice_amount : 0;
        $this->outstanding_lc = $this->balance_amount * $currencyRate;
        $this->balance_amount_lc = 0;

        $preAlertVendor = PreAlertVendor::whereIn('id', $this->preAlertVendor)->get();
        foreach ($preAlertVendor as $preAlert) {
             $vesselIds = PreAlert::where('temp_inv_no',$preAlert->temp_inv_no)->pluck('vessel_id')->toArray();
            $vesselId = call_user_func_array('array_merge', $vesselIds);
            $vesselName = Helper::getVesselName(array_unique($vesselId));
        $manifest_no = PreAlert::where('temp_inv_no',$preAlert->temp_inv_no)->pluck('pre_alert_code')->toArray();
            $saleAmount = VendorPayment::whereVendorId($preAlert->id)->sum('amount');

            $outstanding = ($preAlert->purchase_amount ?? 0) - $saleAmount;
            $this->invoice_details[] = [
                'hidden_vessel' => $vesselName,
                'hidden_manifest_id' => implode(',',$manifest_no),
                'hidden_invoice_id' => $preAlert->vendor_invoice,
                'hidden_media_url' => $preAlert->getFirstMediaUrl('vendor_invoice'),
                'hidden_invoice_amount' => number_format($preAlert->final_amount,'2'),
                'hidden_invoice_lc_amount' => number_format($preAlert->purchase_amount,'2'),
                'hidden_paid_amount' => number_format($saleAmount,'2'),
                'hidden_outstanding' => number_format($outstanding,'2'),
                'pre_alert_vendor_id' => $preAlert->id,
                'vessel' => '',
                'manifest_id' => '',
                'invoice_id' => '',
                'invoice_amount' => '',
                'invoice_lc_amount' => '',
                'invoice_paid_amount' => '',
                'outstanding' => '',
                'status' => 'Paid',
                'paying_amount' => $outstanding,

            ];
        }

    }

    protected function getFormModel(): string
    {
        return PreAlertVendor::class;
    }
    protected function getFormSchema(): array
    {
        $balance_amount = $this->balance_amount;
        $balance = $this->balance_amount;
        $total_amount_lc = $this->total_amount_lc;

        return [
            Group::make()->schema([
                // Card for Invoice Details Table
                Card::make()->schema([
                    \Awcodes\TableRepeater\Components\TableRepeater::make('invoice_details')->label('')
                        ->headers([
//                            'Vessel Name',
//                            'Manifest No',
//                            'Vendor Invoice No',
//                            'Invoice Amount',
//                            'Invoice LC Amount',
//                            'Paid Amount',
//                            'Outstanding Amount',
//                            'Status',
//                            'Paying Amount',

                            Header::make('Vessel Name')->width('250px')->markAsRequired(),
                            Header::make('Manifest No')->width('70px')->markAsRequired(),
                            Header::make('Vendor Invoice No')->width('150px')->markAsRequired(),
                            Header::make('Invoice Amount')->width('90px')->markAsRequired(),
                            Header::make('Invoice LC Amount')->width('90px')->markAsRequired(),
                            Header::make('Paid Amount LC')->width('90px')->markAsRequired(),
                            Header::make('Outstanding Amount LC')->width('90px')->markAsRequired(),
                            Header::make('Status')->width('250px')->markAsRequired(),
                            Header::make('Paying Amount')->width('150px')->markAsRequired(),

                        ])
//                        ->columnWidths([
//                            'vessel' => '250px',
//                            'manifest_id' => '70px',
//                            'invoice_id' => '150px',
//                            'invoice_amount' => '90px',
//                            'invoice_lc_amount' => '90px',
//                            'invoice_paid_amount' => '90px',
//                            'outstanding' => '90px',
//                            'status' => '250px',
//                            'paying_amount' => '150px',
//                        ])
                        ->schema([
                            Placeholder::make('vessel')
                                ->label('Vessel Name')
                                ->disabled()
                                ->disableLabel()
                                ->content(function (callable $get){
                                    return $get('hidden_vessel');
                                })
                                ->columnSpan(1),

                            Placeholder::make('vendor_manifest_id')
                                ->label('Manifest No')
                                ->disabled()
                                ->disableLabel()
                                ->content(function (callable $get){
                                    return $get('hidden_manifest_id');
                                })
                                ->columnSpan(1),

                            Placeholder::make('invoice_id')
                                ->label('Vendor Invoice No')
                                ->disabled()
                                ->disableLabel()
                                ->content(function (callable $get) {
                                    $mediaUrl = $get('hidden_media_url') ?? '';
                                    $invoiceId = $get('hidden_invoice_id');

                                    if ($mediaUrl) {
                                        return new HtmlString('<a href="' . $mediaUrl . '" target="_blank" class="text-blue-500 hover:text-blue-700 hover:underline" style="color: #4271b5;">' . $invoiceId . '</a>');
                                    }

                                    return new HtmlString($invoiceId);
                                })
                                ->columnSpan(2),

                            Placeholder::make('invoice_amount')
                                ->label('Invoice Amount')
                                ->disabled()
                                ->disableLabel()
                                ->content(function (callable $get){
                                    return $get('hidden_invoice_amount') . ' USD';
                                })
                                ->columnSpan(2),

                            Placeholder::make('invoice_lc_amount')
                                ->label('Invoice LC Amount')
                                ->disabled()
                                ->disableLabel()
                                ->content(function (callable $get){
                                    return $get('hidden_invoice_lc_amount') . ' ' . $this->lc;
                                })
                                ->columnSpan(2),

                            Placeholder::make('invoice_paid_amount')
                                ->label('Paid Amount')
                                ->disabled()
                                ->disableLabel()
                                ->content(function (callable $get){
                                    return $get('hidden_paid_amount');
                                })
                                ->columnSpan(2),

                            Placeholder::make('outstanding')
                                ->label('Outstanding Amount')
                                ->disabled()
                                ->disableLabel()
                                ->content(function (callable $get){
                                    return $get('hidden_outstanding');
                                })
                                ->columnSpan(2),

                            Select::make('status')
                                ->preload()
                                ->required()
                                ->placeholder('Select') // Optional, can be removed if a default value is set
                                ->disableLabel()
                                ->searchable()
                                ->reactive()
                                ->options([
                                    'Paid' => 'Paid',
                                    'Partially Paid' => 'Partially Paid',
                                ])
                                ->default(fn ($get) => $get('status') ?? 'Paid') // Default to 'Paid' if no value is set
                                ->afterStateUpdated(function (callable $get, callable $set) {
                                    $outstanding = (float) str_replace(',', '', $get('hidden_outstanding')) ?? 0;
                                    $status = $get('status') ?? '';
                                    if ($status === 'Paid') {
                                        $set('paying_amount', $outstanding);
                                    } else {
                                        $set('paying_amount', '');
                                    }
                                })
                                ->columnSpan(2),

                            TextInput::make('paying_amount')
                                ->disableLabel()
                                ->numeric()
                                ->required()
                                ->afterStateUpdated(function(callable $get, callable $set){
                                    $outstanding = str_replace(',','', $get('hidden_outstanding')) ?? 0;
                                    $payingAmount = str_replace(',','', $get('paying_amount')) ?? 0;
                                    $status = $get('status') ?? '';
                                    if($status === 'Partially Paid' && $payingAmount > $outstanding) {
                                        $set('paying_amount', '');
                                    }
                                    self::calculateBalanceAmount($get, $set);
                                })
                                ->reactive()
                                ->columnSpan(2),

                            // Hidden fields
                            Hidden::make('hidden_vessel')->reactive(),
                            Hidden::make('hidden_manifest_id')->reactive(),
                            Hidden::make('hidden_invoice_id')->reactive(),
                            Hidden::make('hidden_media_url')->reactive(),
                            Hidden::make('hidden_invoice_amount')->reactive(),
                            Hidden::make('hidden_invoice_lc_amount')->reactive(),
                            Hidden::make('hidden_paid_amount')->reactive(),
                            Hidden::make('hidden_outstanding')->reactive(),
                            Hidden::make('pre_alert_vendor_id')->reactive(),
                        ])
                        ->disableItemMovement()
                        ->disableItemCreation()
                        ->disableItemDeletion(),

                ])
            ])->columnSpan(12)->columns(12),


                Group::make()->schema([
                // Card for Total Amount and Other Details
                Card::make()->schema([
                    Placeholder::make('total_amount')
                        ->label('Total Amount')
                        ->content(new HtmlString(
                            number_format($this->total_amount, 2) . ' USD <hr>' .
                            ($this->lc !== 'USD' ? number_format($this->total_amount_lc, 2) . ' ' . $this->lc : '')
                        ))
                        ->columnSpan(2),
//                    Placeholder::make('balance_amount')->label('Outstanding Amount')->content(number_format($balance_amount,2).' USD')->columnSpan(1),
//                    Placeholder::make('balance_amount')
//                        ->label('Outstanding Amount')
//                        ->content(new HtmlString(
//                            number_format($balance, 2) . ' USD <hr>' .
//                            ($this->lc !== 'USD' ? number_format($this->outstanding_lc, 2) . ' ' . $this->lc : '')
//                        ))
//                        ->columnSpan(2),
                    TextInput::make('balance_amount_lc')->label('Outstanding Amount')->disabled()->columnSpan(2)->reactive()->live(onBlur: true),
                    TextInput::make('bank_ref_no')->label('Our Bank Ref')->columnSpan(2)->required(),
                    TextInput::make('bank_charges')->label('Bank Charges')->columnSpan(2),
                    TextInput::make('description')->columnSpan(2),
                    DatePicker::make('received_date')->label('Paid Date')->closeOnDateSelection()->columnSpan(2)->required()->maxDate(Carbon::now()->addDay()),
                    FileUpload::make('bank_statement')->multiple()->label('Upload Document')->columnSpan(2)->required()
                        ->placeholder('Upload'),

                ])->columnSpan(12)->columns(12),
            ])->columnSpan(12)->columns(12)
        ];
    }


    public static function calculateBalanceAmount($get, $set)
    {

        $outstanding_total = collect($get('../../invoice_details'))
            ->pluck('hidden_outstanding')
            ->map(function ($value) {
                return (float) str_replace(',', '', $value);
            })
            ->sum();

        $paying_amount_total = collect($get('../../invoice_details'))
            ->pluck('paying_amount')
            ->map(function ($value) {
                return (float) str_replace(',', '', $value);
            })
            ->sum();

        $outstanding = (float)$outstanding_total - (float)$paying_amount_total;
        $set('../../balance_amount_lc', $outstanding);

    }

    public function submit()
    {
        if ($this->isSending) return;

        $this->isSending = true;

        $data = $this->form->getState();

        // Ensure $this->preAlertVendor is not empty
        if (empty($this->preAlertVendor)) {
            Notification::make()
                ->title('No vendors selected for payment.')
                ->warning()
                ->send();
            return;
        }

        // Retrieve the vendor invoices
        $invoiceDescription = PreAlertVendor::whereIn('id', $this->preAlertVendor)
            ->pluck('vendor_invoice')
            ->toArray();

        $firstPaymentId = 0;

        try {
            DB::beginTransaction();

            // Generate batch number
            $lastVendorPayment = VendorPayment::whereBankRefNo($data['bank_ref_no'])
                ->orderByDesc('batch_no')
                ->first();

            $prefix = 'Batch';
            $batchCode = $lastVendorPayment && $lastVendorPayment->batch_no
                ? substr($lastVendorPayment->batch_no, strlen($prefix))
                : "0";
            $batchNo = $prefix . sprintf('%04d', intval($batchCode) + 1);

            foreach ($data['invoice_details'] as $key => $invoiceDetail) {
                $preAlertVendor = PreAlertVendor::find($invoiceDetail['pre_alert_vendor_id']);

                if (!$preAlertVendor) {
                    throw new \Exception("PreAlertVendor with ID {$invoiceDetail['pre_alert_vendor_id']} not found.");
                }

                // Update PreAlertVendor status
                $preAlertVendor->update(['status' => $invoiceDetail['status']]);

                // Create VendorPayment
                $vendorPayment = new VendorPayment();
                $vendorPayment->vendor_id = $preAlertVendor->id;
                $vendorPayment->received_date = $data['received_date'];
                $vendorPayment->amount = $invoiceDetail['paying_amount'];
                $vendorPayment->status = $invoiceDetail['status'];
                $vendorPayment->bank_ref_no = $data['bank_ref_no'];
                $vendorPayment->batch_no = $batchNo;
                $vendorPayment->bank_charges = $data['bank_charges'];
                $vendorPayment->description = $data['description'];
                $vendorPayment->save();

                // Attach bank statement only for the first payment
                if ($key === 0) {
                    foreach ($data['bank_statement'] as $document) {
                        $filePath = storage_path('app/public/' . $document);

                        if (file_exists($filePath)) {
                            $vendorPayment->addMedia($filePath)
                                ->toMediaCollection('bank_statement');
                        }
                    }
                    $firstPaymentId = $vendorPayment->id;
                }

                // Update media_id for the current payment
                $vendorPayment->update(['media_id' => $firstPaymentId]);

                // Log payment details
                VendorPaymentLog::create([
                    'vendor_payment_id' => $vendorPayment->id,
                    'prealert_vendor_id' => $invoiceDetail['pre_alert_vendor_id'],
                    'vendor_model_id' => $firstPaymentId,
                    'description' => 'Vendor payment bulk paid for vendor invoice no ' . implode(',', $invoiceDescription),
                    'bank_ref' => $data['bank_ref_no'],
                    'created_by' => auth()->id(),
                ]);
            }

            DB::commit();

            Notification::make()
                ->title('Vendor payment updated successfully')
                ->success()
                ->send();

            return redirect(\App\Filament\Pages\VendorPayment::getUrl());
        } catch (\Exception $exception) {
            DB::rollBack();

            Log::error("Exception while generating Invoice Bulk Payment: {$exception->getMessage()} on line {$exception->getLine()}");

            Notification::make()
                ->title('An error occurred while processing the payment.')
                ->body($exception->getMessage())
                ->danger()
                ->send();
        }
    }


    protected function getHeaderActions(): array
    {
        $preAlertVendor = $this->preAlertVendor;
        $vendor = $this->vendor_id;
        return [
            \Filament\Pages\Actions\Action::make('Add')->form([
                Group::make()->schema([
                    Select::make('vendor_id')->label('Vendor Invoice')
                        ->inlineLabel()
                        ->options(
                            PreAlertVendor::where('vendor_name', $this->vendor_id)->whereNotIn('id', (array)$this->preAlertVendor)->pluck('vendor_invoice', 'id')->toArray())
                        ->searchable()
                        ->placeholder('Select')
                        ->reactive()
                        ->multiple()
                        ->required(),
                ])->columns(2)->columnSpan(2),
            ])
                ->button()
                ->action(function(array $data) use($preAlertVendor, $vendor){
                    //array values to integer
                    $data['vendor_id'] = array_map('intval', $data['vendor_id']);
                    $vendorIds = array_merge($preAlertVendor, $data['vendor_id']);
                    return redirect(VendorPayUpdate::getUrl([ 'selectedVendor' => $vendor, 'vendor_invoice' => implode(',',$vendorIds)]));
                })
                ->modalWidth('7xl')
                ->modalHeading('Add Payment'),
//            Action::make('Print Receipt')->button()
//                ->color('warning')
//                ->action(function() use($bank_ref_no){
//                    session()->flash('print_receipt', $bank_ref_no);
//                    return redirect()->route('client.receipt', ['bank_ref' => $bank_ref_no]);
//                }),
//            Action::make('log')->action(function () {
//                $this->dispatch('openModal', component: 'main-invoice.receipt-log', arguments: ["bankRef" => $this->bank_ref_no]);
//            })->modalWidth('lg')
//                ->button()
//                ->color('warning'),

        ];
    }


//    protected function getTableActions(): array
//    {
//        return [
//            Action::make('edit')->label('Update Payment')->button()->visible(function (PreAlertVendor $record) {
//                if($record->status == PaymentStatus::Paid) {
//                    return false;
//                }
//                return true;
//            })->tooltip('Update Payment')->size('sm')->modalWidth('sm')
//                ->action(function (PreAlertVendor $record){
//                    $this->dispatch('openModal', component: 'main-invoice.vendor-payment-update', arguments: ["vendorId" => $record->id]);
//                })->modalWidth('sm')
//
//
//        ];
//    }
}
