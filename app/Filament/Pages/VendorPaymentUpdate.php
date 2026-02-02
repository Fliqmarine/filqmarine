<?php

namespace App\Filament\Pages;

use App\Enums\PaymentStatus;
use App\Models\ContactList;
use App\Models\PreAlert;
use App\Models\PreAlertVendor;
use App\Models\VendorPayment;
use App\Models\VendorPaymentLog;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Carbon\Carbon;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class VendorPaymentUpdate extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.vendor-payment-update';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $title = 'AP Update';

    protected static ?string $slug = 'update-vendor-payment';

    public $preAlertVendor = [];

    public $vendor_id, $total_amount, $paid_amount, $balance_amount, $amount, $payment_date, $vendorPayment, $bank_ref_no, $bank_statement, $vendor, $currency, $manifest_id = [], $manifest_no = [], $received_date;

    public $uploadedFile, $vendor_invoice, $vendor_bank_ref, $bank_charges, $description;

    public $vendor_name, $credit_limit, $invoice_date, $purchase_amount, $gst_amount, $fliq_inv_no, $pre_alert_id;

    public function mount(Request $request)
    {
        $this->vendor_id = $request->get('selectedVendor');
        $this->vendor_invoice = $request->get('vendor_invoice_id');
        $preAlertVendor = PreAlertVendor::where('id', $this->vendor_invoice)->first();
        $this->vendor = ContactList::whereId($this->vendor_id)->first();
        $this->vendor_name = $this->vendor->name;
        $this->invoice_date = optional($preAlertVendor)->invoice_date;
        $this->purchase_amount = optional($preAlertVendor)->purchase_amount;
        $this->currency = optional($preAlertVendor)->currency;
        $this->gst_amount = optional($preAlertVendor)->gst_amount;
        $this->total_amount = optional($preAlertVendor)->final_amount;
        $this->paid_amount = VendorPayment::where('vendor_id', $this->vendor_id)->sum('amount');
        $this->fliq_inv_no = optional($preAlertVendor)->temp_inv_no;
        $this->pre_alert_id = optional($preAlertVendor)->pre_alert_id;
        $this->bank_charges = optional($preAlertVendor)->bank_charges;
        $this->bank_ref_no = optional($preAlertVendor)->bank_ref_no;
        $this->description = optional($preAlertVendor)->description;
        $this->received_date = optional($preAlertVendor)->received_date;
//        $vendorTempInvoice = PreAlertVendor::whereIn('id', $this->preAlertVendor)->pluck('temp_inv_no')->toArray();
        $this->manifest_no = PreAlert::where('temp_inv_no', $preAlertVendor->temp_inv_no)->pluck('pre_alert_code','id')->toArray();
//        $subInvoiceVendor = SubInvoiceVendor::where
//        $invoice_amount = PreAlertVendor::whereIn('id', $this->preAlertVendor)->sum('final_amount');
//        $balance_amount = VendorPayment::whereIn('vendor_id', $this->preAlertVendor)->sum('amount');
//        $this->balance_amount = $invoice_amount - $balance_amount;
//        $this->total_amount = $invoice_amount;
    }

    protected function getFormModel(): string
    {
        return PreAlertVendor::class;
    }
    protected function getFormSchema(): array
    {
        $balance_amount = $this->balance_amount;
        $balance = $this->balance_amount;
        return [
            Group::make()->schema([
                Card::make()->schema([
                    TextInput::make('vendor_name')->label('Vendor Name')->columnSpan(2)->disabled(),
                    TextInput::make('invoice_date')->label('Invoice Date')->columnSpan(2)->disabled(),
                    TextInput::make('purchase_amount')->label('Purchase Amount')->columnSpan(2)->disabled(),
                    TextInput::make('currency')->label('Currency')->columnSpan(2)->disabled(),
                    TextInput::make('gst_amount')->label('GST Amount')->columnSpan(2)->disabled(),
                    TextInput::make('total_amount')->label('Total Amount')->columnSpan(2)->disabled(),
                    TextInput::make('paid_amount')->label('Paid Amount')->columnSpan(2)->disabled(),
                    Select::make('pre_alert_id')->label('Manifest No')->searchable()->options($this->manifest_no)->columnSpan(2),
                    TextInput::make('bank_ref_no')->label('Our Bank Ref')->columnSpan(2)->required(),
                    TextInput::make('bank_charges')->label('Bank Charges')->columnSpan(2),
                    TextInput::make('description')->columnSpan(2),
                    DatePicker::make('received_date')->label('Paid Date')->closeOnDateSelection()->columnSpan(2)->required()->maxDate(Carbon::now()->addDay()),
                    FileUpload::make('bank_statement')->multiple()->label('Upload Document')->columnSpan(2)->required()
                        ->placeholder('Upload'),
//                    View::make('submit')->label('')->view('tables.columns.client-payment-submit')->columnSpan(2)
                ])->columnSpan(12)->columns(12)
            ])->columnSpan(12)->columns(12)
        ];
    }

    protected function getTableQuery()
    {
        return PreAlertVendor::whereIn('id', $this->preAlertVendor)->orderBy('id', 'desc');
    }

    public function submit()
    {
        $data = $this->form->getState();
        $invoiceDescription = PreAlertVendor::whereIn('id', $this->preAlertVendor)->pluck('vendor_invoice')->toArray();
        $firstPaymentId = 0;
        try {
            DB::beginTransaction();
            $vendorpayment = VendorPayment::whereBankRefNo($data['bank_ref_no'])->orderByDesc('batch_no')->first();
            $prefix = 'Batch';
            $batch_code = $vendorpayment && $vendorpayment->batch_no ? substr($vendorpayment->batch_no,
                strlen($prefix)) : "0";
            $batch_no = $prefix . sprintf('%04d', intval($batch_code) + 1);
                $prealertVendor = PreAlertVendor::find($this->vendor_invoice);
//                $invoiceDescription[] = $prealertUpdate->main_invoice_no;

                $final_amount = $prealertVendor->final_amount;
                $prealertVendor->status = PaymentStatus::Paid;
                $prealertVendor->pre_alert_id = $data['pre_alert_id'];
                $prealertVendor->save();

                $vendor_payment = new VendorPayment();
                $vendor_payment->vendor_id = $prealertVendor->id;
                $vendor_payment->received_date = $data['received_date'];
                $vendor_payment->amount = $final_amount;
                $vendor_payment->status = PaymentStatus::Paid;
                $vendor_payment->bank_ref_no = $data['bank_ref_no'];
                $vendor_payment->batch_no = $batch_no;
                $vendor_payment->bank_charges = $data['bank_charges'];
                $vendor_payment->description = $data['description'];
                $vendor_payment->save();

                foreach ($data['bank_statement'] as $document) {
                    $vendor_payment->addMedia(storage_path('app/public/' . $document))->toMediaCollection('bank_statement');
                }

                $vendor_payment->update(['media_id' => $firstPaymentId]);
                $vendorReceiptLog = new VendorPaymentLog();
                $vendorReceiptLog->vendor_payment_id = $vendor_payment->id;
                $vendorReceiptLog->prealert_vendor_id = $this->vendor_invoice;
                $vendorReceiptLog->vendor_model_id = $vendor_payment->id;
                $vendorReceiptLog->description = 'Vendor payment bulk paid for vendor invoice no ' . implode(',', $invoiceDescription);
                $vendorReceiptLog->bank_ref = $data['bank_ref_no'];
                $vendorReceiptLog->created_by = auth()->id();
                $vendorReceiptLog->save();

            DB::commit();

            Notification::make()
                ->title('Vendor payment updated successfully')
                ->success()
                ->send();

            return redirect(\App\Filament\Pages\VendorPayment::getUrl());

        } catch (\Exception $exception) {
            DB::rollBack();
            Log::emergency("Exception while generating Invoice Bulk Payment: " . $exception->getMessage() . " on line " . $exception->getLine());

//            Notification::make()
//                ->title($exception->getMessage())
//                ->warning()
//                ->send();
        }
    }
}
