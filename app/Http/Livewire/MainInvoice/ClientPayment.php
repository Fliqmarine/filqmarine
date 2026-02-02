<?php

namespace App\Http\Livewire\MainInvoice;

use App\Enums\PaymentStatus;
use App\Models\ClientReceiptLog;
use App\Models\MainInvoice;
use App\Models\SalePayment;
use Carbon\Carbon;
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
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class ClientPayment extends ModalComponent implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public $mainInvoice;

    public $mainInvoiceId, $balance_amount, $amount, $bank_ref_no, $bank_statement, $sale_payment_id, $client_bank_ref, $received_date;

    public $editSubmit = false;

    protected $listeners = ['invRefresh' => '$refresh'];

    public function mount($mainInvoiceId)
    {
        $this->mainInvoiceId = $mainInvoiceId;
        $this->mainInvoice = MainInvoice::find($mainInvoiceId);
        $invoice_amount = $this->mainInvoice->invoice_amount;
        $balance_amount = SalePayment::where('main_invoice_id', $mainInvoiceId)->sum('amount');
        $this->balance_amount = (int)$invoice_amount - (int)$balance_amount;
    }
//
    public static function modalMaxWidth(): string
    {
        return '4xl';
    }

    protected function getFormModel(): string
    {
        return MainInvoice::class;
    }

    protected function getFormSchema(): array
    {
        $balance = $this->balance_amount;
        return [
            Group::make()->schema([
                Group::make()->schema([
                    Placeholder::make('balance_amount')
                        ->label('Outstanding Amount')
                        ->content(number_format($this->balance_amount,2))
                        ->disabled()
                        ->inlineLabel()
                        ->columnSpan(2),
                    TextInput::make('amount')
                        ->label('Amount Received')
                        ->required()
                        ->reactive()
                        ->inlineLabel()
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
                    TextInput::make('bank_ref_no')
                        ->label('Our Bank Ref')
                        ->inlineLabel()->required()
                        ->columnSpan(2),
                    TextInput::make('client_bank_ref')
                        ->label('Client Bank Ref')
                        ->inlineLabel()
                        ->required()
                        ->columnSpan(2),
                    DatePicker::make('received_date')
                        ->label('Received Date')->native(false)
                        ->required()
                        ->inlineLabel()
                        ->maxDate(Carbon::now()->addDay())
                        ->closeOnDateSelection()
                        ->columnSpan(2),
                    FileUpload::make('bank_statement')->multiple()->label('Upload Document')
                        ->placeholder('Upload')
                        ->inlineLabel()->columnSpan(2)->required(),
                    Hidden::make('sale_payment_id')
                ])->columnSpan(2)->columns(2),
            ])->columnSpan(2)->columns(5),
        ];
    }

    protected function getTableQuery()
    {
        return SalePayment::where('main_invoice_id',$this->mainInvoiceId)->orderBy('id','desc');
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('received_date')->label('Received Date')->date('d-m-Y'),
            TextColumn::make('amount')->label('Amount Received')->formatStateUsing(function (SalePayment $record){
                return number_format($record->amount,'2');
            }),
            TextColumn::make('bank_ref_no')->label('Our Bank Ref'),
            TextColumn::make('client_bank_ref')->label('Client Bank Ref'),
            TextColumn::make('balance_amount')->label('Outstanding Amount')->formatStateUsing(function (SalePayment $record){
                $total_amount = SalePayment::where('id','<=',$record->id)->whereMainInvoiceId($record->main_invoice_id)->sum('amount');
                $balance_amount = $record->mainInvoice->invoice_amount - $total_amount;
                return number_format($balance_amount,'2');
            }),
//            ViewColumn::make('id')->label('Actions')->view('tables.columns.client-receipt')
        ];
    }


    public function editSalePayment($sale_id)
    {
        $saleTransaction = SalePayment::find($sale_id);
        $this->amount = $saleTransaction->amount;
        $this->bank_ref_no = $saleTransaction->bank_ref_no ?? '';
        $this->balance_amount = $saleTransaction->balance_amount ?? 0;
        $this->sale_payment_id = $sale_id;
        $this->editSubmit = true;

        $this->dispatch('invRefresh');
    }

    public function deletePayment($sale_id)
    {
        SalePayment::where('id', $sale_id)->delete();

        $mainInvoiceUpdate = MainInvoice::find($this->mainInvoiceId);
        $balance_amount = SalePayment::where('main_invoice_id', $this->mainInvoiceId)->sum('amount');
        $final_amount = $mainInvoiceUpdate->invoice_amount;
        $total_amount = $final_amount - $balance_amount;
        $this->balance_amount = $total_amount;

        Notification::make()
            ->title('Client receipt deleted successfully')
            ->success()
            ->send();

        $this->dispatch('invRefresh');
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    public function submit()
    {

        $data = $this->form->getState();
        try {
            DB::beginTransaction();
            $mainInvoiceUpdate = MainInvoice::find($this->mainInvoiceId);
            $salepayment = SalePayment::whereBankRefNo($data['bank_ref_no'])->orderByDesc('batch_no')->first();
            $prefix = 'Batch';
            $batch_code = $salepayment && $salepayment->batch_no ? substr($salepayment->batch_no,
                strlen($prefix)) : "0";
            $batch_no = $prefix . sprintf('%04d', intval($batch_code) + 1);

            // Create new Sale Payment
            $client_payment = new SalePayment();
            $client_payment->client_id = $mainInvoiceUpdate->client_id;
            $client_payment->main_invoice_id = $this->mainInvoiceId;
            $client_payment->received_date = $data['received_date'];
            $client_payment->amount = $data['amount'];
            $client_payment->status = PaymentStatus::PartiallyReceived;
            $client_payment->bank_ref_no = $data['bank_ref_no'];
            $client_payment->batch_no = $batch_no;
            $client_payment->client_bank_ref = $data['client_bank_ref'];
            $client_payment->save();

            foreach ($data['bank_statement'] as $document) {
                $client_payment->addMedia(storage_path('app/public/' . $document))->toMediaCollection('bank_statement');
            }

            // Recalculate balance amount
            $balance_amount = SalePayment::where('main_invoice_id', $this->mainInvoiceId)->sum('amount');
            $final_amount = $mainInvoiceUpdate->invoice_amount;
            $total_amount = $final_amount - $balance_amount;
            $paymentStatus = $final_amount == $balance_amount ? PaymentStatus::Received : PaymentStatus::PartiallyReceived;

            $mainInvoiceUpdate->status = $paymentStatus;
            $mainInvoiceUpdate->save();

            $client_payment->update([
                'media_id' => $client_payment->id
            ]);


            // Update Main Invoice status
//            $client_payment->update(['balance_amount' => $total_amount]);
            $this->balance_amount = $total_amount;
            $this->amount = '';
            $this->bank_ref_no = '';
            $this->client_bank_ref = '';
            $this->received_date = '';

            $clientLog = new ClientReceiptLog();
            $clientLog->sale_payment_id = $client_payment->id;
            $clientLog->main_invoice_id = $this->mainInvoiceId;
            $clientLog->description = 'Client Receipt partial received for invoice no ' . $mainInvoiceUpdate->main_invoice_no;
            $clientLog->sale_model_id = $client_payment->media_id;
            $clientLog->bank_ref = $data['bank_ref_no'];
            $clientLog->client_bank_ref = $data['client_bank_ref'];
            $clientLog->created_by = auth()->id();
            $clientLog->save();

            DB::commit();

            Notification::make()
                ->title('Client Receipt Updated Successfully')
                ->success()
                ->send();
            $this->dispatch('invRefresh');
            $this->dispatch('invoiceRefresh');
        } catch (\Exception $exception) {
            DB::rollBack();

            Log::emergency("Exception while generating Invoice Bulk Payment: " . $exception->getMessage() . " on line " . $exception->getLine());

            Notification::make()
                ->title($exception->getMessage())
                ->warning()
                ->send();
        }
    }

    public function submitEdit()
    {

        $data = $this->form->getState();
        try {
            $mainInvoiceUpdate = MainInvoice::find($this->mainInvoiceId);
            DB::beginTransaction();

            SalePayment::where('id', $data['sale_payment_id'])->delete();

            // Update Sale Payment
            $client_payment = new SalePayment();
            $client_payment->client_id = $mainInvoiceUpdate->client_id;
            $client_payment->main_invoice_id = $this->mainInvoiceId;
            $client_payment->received_date = now();
            $client_payment->amount = $data['amount'];
//            $client_payment->balance_amount = $data['amount'];
            $client_payment->bank_ref_no = $data['bank_ref_no'];
            $client_payment->save();

            // Recalculate balance amount
            $balance_amount = SalePayment::where('id','!=',$data['sale_payment_id'])->where('main_invoice_id', $this->mainInvoiceId)->sum('amount');
            $final_amount = $mainInvoiceUpdate->invoice_amount;
            $total_amount = $final_amount - $balance_amount;

            // Determine payment status
            $paymentStatus = ($total_amount == 0) ? PaymentStatus::Paid : PaymentStatus::PartiallyPaid;

            // Update Main Invoice status
            $mainInvoiceUpdate->status = $paymentStatus;
            $mainInvoiceUpdate->save();
//            $client_payment->update(['balance_amount' => $total_amount]);
            $this->balance_amount = $total_amount;
            $this->amount = '';
            $this->bank_ref_no = '';
            $this->sale_payment_id = '';
            $this->editSubmit = false;

            $this->dispatch('invRefresh');

            DB::commit();

            Notification::make()
                ->title('Client Receipt Updated Successfully')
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
        return view('livewire.main-invoice.client-payment');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
