<?php

namespace App\Http\Livewire\MainInvoice;

use App\Enums\PaymentStatus;
use App\Models\PreAlertVendor;
use App\Models\VendorPayment;
use App\Models\VendorPaymentLog;
use Carbon\Carbon;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use LivewireUI\Modal\ModalComponent;

class VendorPaymentUpdate extends ModalComponent implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public $vendorInvoice;

    public $vendorInvoiceId, $balance_amount, $amount, $bank_ref_no, $vendor_transaction_id;

    public $bank_charges, $description, $received_date, $bank_statement;

    public $editSubmit = false;

    protected $listeners = ['invRefresh' => '$refresh'];

    public function mount($vendorId)
{
    $this->vendorInvoiceId = $vendorId;
    $this->vendorInvoice = PreAlertVendor::find($vendorId);
    $invoice_amount = $this->vendorInvoice->final_amount;
    $balance_amount = VendorPayment::where('vendor_id', $this->vendorInvoiceId)->sum('amount');
    $this->balance_amount = $invoice_amount - $balance_amount;
}

    public static function modalMaxWidth(): string
{
    return '4xl';
}

    protected function getFormModel(): string
{
    return PreAlertVendor::class;
}

    protected function getFormSchema(): array
{
    $balance = $this->balance_amount;
    return [
        Group::make()->schema([
            Card::make()->schema([
                Placeholder::make('balance_amount')
                    ->label('Outstanding Amount')
                    ->content(number_format($this->balance_amount,2))
                    ->disabled()
                    ->columnSpan(2),
                TextInput::make('amount')
                    ->label('Amount Received')
                    ->required()
                    ->reactive()
                    ->columnSpan(2)
                    ->afterStateUpdated(function (Callable $get, $set) use($balance) {
                        $amount = (int)$get('amount');
                        if ($amount && $balance && $amount > $balance) {
                            $set('amount', $balance);
                            Notification::make()
                                ->title('Paid amount should be less than or equal to Balance amount')
                                ->warning()
                                ->send();
                        }
                    }),
                TextInput::make('bank_ref_no')->label('Our Bank Ref')->columnSpan(2)->required(),
                TextInput::make('bank_charges')->label('Bank Charges')->columnSpan(2),
                TextInput::make('description')->columnSpan(2),
                DatePicker::make('received_date')->native(false)->label('Paid Date')->closeOnDateSelection()->columnSpan(2)->required()->maxDate(Carbon::now()->addDay()),
                FileUpload::make('bank_statement')->multiple()->label('Upload Document')->columnSpan(2)->required()
                    ->placeholder('Upload'),
                Hidden::make('vendor_transaction_id')
            ])->columnSpan(12)->columns(12)
        ])->columnSpan(12)->columns(12)
    ];
}


    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    protected function getTableQuery()
    {
        return VendorPayment::where('vendor_id',$this->vendorInvoiceId)->orderBy('id','desc');
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('received_date')->label('Received Date')->date('d-m-Y'),
            TextColumn::make('amount')->label('Amount Received')->formatStateUsing(function (VendorPayment $record){
                return number_format($record->amount,'2');
            }),
            TextColumn::make('bank_ref_no')->label('Bank Ref No'),
            TextColumn::make('balance_amount')->label('Outstanding Amount')->formatStateUsing(function (VendorPayment $record){
                $total_amount = VendorPayment::where('id','<=',$record->id)->whereVendorId($record->vendor_id)->sum('amount');
                $balance_amount = $record->vendor->final_amount - $total_amount;
                return number_format($balance_amount,'2');
            }),
            ViewColumn::make('id')->label('Action')->view('tables.columns.vendor-received')
        ];
    }

    public function editVendorPayment($transaction_id)
    {
        $vendorTransaction = VendorPayment::find($transaction_id);
        $this->amount = $vendorTransaction->amount;
        $this->bank_ref_no = $vendorTransaction->bank_ref_no ?? '';
        $this->balance_amount = $vendorTransaction->balance_amount ?? 0;
        $this->vendor_transaction_id = $transaction_id;
        $this->editSubmit = true;

        $this->dispatch('invRefresh');
    }

    public function deletePayment($transaction_id)
    {
        VendorPayment::where('id', $transaction_id)->delete();

        $vendorInvoiceUpdate = PreAlertVendor::find($this->vendorInvoiceId);
        $balance_amount = VendorPayment::where('main_invoice_id', $this->vendorInvoiceId)->sum('amount');
        $final_amount = $vendorInvoiceUpdate->final_amount;
        $total_amount = $final_amount - $balance_amount;
        $this->balance_amount = $total_amount;

        Notification::make()
            ->title('Invoice transaction deleted successfully')
            ->success()
            ->send();

        $this->dispatch('invRefresh');
    }

    public function submit()
    {
        $data = $this->form->getState();
        $invoiceDescription = PreAlertVendor::where('id', $this->vendorInvoiceId)->pluck('vendor_invoice')->toArray();
        $firstPaymentId = 0;
        try {
            DB::beginTransaction();
            $vendorpayment = VendorPayment::whereBankRefNo($data['bank_ref_no'])->orderByDesc('batch_no')->first();
            $prefix = 'Batch';
            $batch_code = $vendorpayment && $vendorpayment->batch_no ? substr($vendorpayment->batch_no,
                strlen($prefix)) : "0";
            $batch_no = $prefix . sprintf('%04d', intval($batch_code) + 1);

                $prealertVendor = PreAlertVendor::find($this->vendorInvoiceId);
//                $invoiceDescription[] = $prealertUpdate->main_invoice_no;

            // Recalculate balance amount
            $balance_amount = VendorPayment::where('vendor_id', $this->vendorInvoiceId)->sum('amount');
            $final_amount = $prealertVendor->final_amount;
            $total_amount = $final_amount - $balance_amount;
            // Determine payment status
            $paymentStatus = ($total_amount == 0) ? PaymentStatus::Paid : PaymentStatus::PartiallyPaid;

                $final_amount = $prealertVendor->final_amount;
                $prealertVendor->status = $paymentStatus;
                $prealertVendor->save();

                $vendor_payment = new VendorPayment();
                $vendor_payment->vendor_id = $prealertVendor->id;
                $vendor_payment->received_date = $data['received_date'];
                $vendor_payment->amount = $final_amount;
                $vendor_payment->status = $paymentStatus;
                $vendor_payment->bank_ref_no = $data['bank_ref_no'];
                $vendor_payment->batch_no = $batch_no;
                $vendor_payment->bank_charges = $data['bank_charges'];
                $vendor_payment->description = $data['description'];
                $vendor_payment->save();

                foreach ($data['bank_statement'] as $document) {
                    $vendor_payment->addMedia(storage_path('app/public/' . $document))->toMediaCollection('bank_statement');
                }

                $vendor_payment->update(['media_id' => $vendor_payment->id]);
                $vendorReceiptLog = new VendorPaymentLog();
                $vendorReceiptLog->vendor_payment_id = $vendor_payment->id;
                $vendorReceiptLog->prealert_vendor_id = $this->vendorInvoiceId;
                $vendorReceiptLog->vendor_model_id = $firstPaymentId;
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

    public function submitEdit()
{

    $data = $this->form->getState();
    try {
        $vendorInvoiceUpdate = PreAlertVendor::find($this->vendorInvoiceId);
        DB::beginTransaction();
        VendorPayment::where('id', $data['vendor_transaction_id'])->delete();

        // Create new Sale Payment
        $client_payment = new VendorPayment();
        $client_payment->vendor_id = $vendorInvoiceUpdate->id;
        $client_payment->received_date = now()->format('Y-m-d');
        $client_payment->amount = $data['amount'];
        $client_payment->bank_ref_no = $data['bank_ref_no'];
        $client_payment->save();

        // Recalculate balance amount
        $balance_amount = VendorPayment::where('vendor_id', $this->vendorInvoiceId)->sum('amount');
        $final_amount = $vendorInvoiceUpdate->final_amount;
        $total_amount = $final_amount - $balance_amount;

        $client_payment->update(['balance_amount' => $total_amount]);

        // Determine payment status
        $paymentStatus = ($total_amount == 0) ? PaymentStatus::Paid : PaymentStatus::PartiallyPaid;

        // Update Main Invoice status
        $vendorInvoiceUpdate->status = $paymentStatus;
        $vendorInvoiceUpdate->save();

        DB::commit();
        $this->balance_amount = $total_amount;
        $this->amount = '';
        $this->bank_ref_no = '';
        $this->dispatch('invRefresh');

        Notification::make()
            ->title('Invoice Paid Successfully')
            ->success()
            ->send();
    } catch (\Exception $exception) {
        DB::rollBack();

        Log::emergency("Exception while generating Invoice Bulk Payment: " . $exception->getMessage() . " on line " . $exception->getLine());

        Notification::make()
            ->title($exception->getMessage())
            ->warning()
            ->send();
    }
}

    public function render()
    {
        return view('livewire.main-invoice.vendor-payment-update');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
