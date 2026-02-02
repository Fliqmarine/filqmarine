<?php

namespace App\Http\Livewire\Invoice;

use App\Enums\PaymentStatus;
use App\Models\Invoice;
use App\Models\InvoiceSplitUp;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\Layout;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;
use phpDocumentor\Reflection\Types\Callable_;

class SalePayment extends ModalComponent implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public \App\Models\MainInvoice $main_invoice;

    public $invoiceId, $total_amount, $paid_amount, $balance_amount, $amount, $invoice_date, $salePayment, $main_invoice_id, $bank_ref_no, $bank_statement;

    protected $listeners = ['invRefresh' => '$refresh'];

    public static function modalMaxWidth(): string
    {
        return '4xl';
    }
    public function mount($main_invoice_id)
    {
//        $this->invoiceId = $invoice_id;
        $this->main_invoice = \App\Models\MainInvoice::find($main_invoice_id);
        $this->salePayment = \App\Models\SalePayment::whereMainInvoiceId($this->main_invoice->id)->get();
        $this->total_amount = $this->main_invoice->total_price;
        $this->paid_amount = $this->salePayment->sum('amount');
        $balance_amount = $this->total_amount - $this->paid_amount;
        $this->balance_amount = $balance_amount;
        $this->amount = '';
        $this->invoice_date = now();
    }

    protected function getFormModel(): string
    {
        return \App\Models\SalePayment::class;
    }

    protected function getFormSchema(): array
    {
        $balance_amount = $this->balance_amount;
        return [
            Group::make()->schema([
                Fieldset::make('invoice_details')->label('Invoice Details')->schema([
                    TextInput::make('total_amount')->disabled()->columnSpan(2),
                    TextInput::make('paid_amount')->label('Received Amount')->disabled()->columnSpan(2),
                    TextInput::make('balance_amount')->disabled()->columnSpan(2),
                    TextInput::make('bank_ref_no')->columnSpan(2),
                    TextInput::make('amount')->reactive()->afterStateUpdated(function (Callable $get, $set) use($balance_amount){
                        $amount = $get('amount');
                        if($amount){
                            if($amount > $balance_amount){
                                $set('amount',$balance_amount);
                                Notification::make()
                                    ->title('Paid amount should less than Balance amount')
                                    ->warning()
                                    ->send();
                            }
                        }

                    })->columnSpan(2)->required(),
                    DatePicker::make('invoice_date')->native(false)->label('Invoice Date')->closeOnDateSelection()->columnSpan(2)->required()->default(now()),
                    FileUpload::make('bank_statement')->label('Ref No')->columnSpan(2)
                        ->placeholder('Upload')
                ])->columnSpan(12)->columns(12),
            ])->columnSpan(12)->columns(12)
        ];
    }

    protected function getTableQuery(): Builder|Relation
    {
        return \App\Models\SalePayment::whereMainInvoiceId($this->main_invoice->id)->orderBy('id','desc');
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    protected function shouldPersistTableFiltersInSession(): bool
    {
        return true;
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('payment_date')->label('Received Date')->date('d-m-Y'),
            TextColumn::make('bank_ref_no')->label('Bank Ref No'),
            TextColumn::make('amount')->label('Received Amount')->formatStateUsing(function (\App\Models\SalePayment $record){
                return number_format($record->amount);
            })->suffix(' USD'),
            ViewColumn::make('id')->label('Uploaded Docs')->view('forms.sales-bank-docs')
        ];
    }

    public function render()
    {
        return view('livewire.invoice.sale-payment');
    }

    public function submit()
    {

        $data = $this->form->getState();
        try {
            DB::beginTransaction();

            $sale_payment = new \App\Models\SalePayment();
            $sale_payment->main_invoice_id = $this->main_invoice->id;
            $sale_payment->client_id = $this->main_invoice->client_id;
            $sale_payment->payment_date = $data['invoice_date'];
            $sale_payment->amount = $data['amount'];
            $sale_payment->bank_ref_no = $data['bank_ref_no'];
            $sale_payment->save();

            if (!empty($data['bank_statement'])) {
                $sale_payment->addMedia(storage_path('app/public/' . $data['bank_statement']))->toMediaCollection('bank_ref');
            }

            $this->salePayment = \App\Models\SalePayment::whereMainInvoiceId($this->main_invoice->id)->get();
            $this->total_amount = $this->main_invoice->total_price;
            $this->paid_amount = $this->salePayment->sum('amount');
            $balance_amount = $this->total_amount - $this->paid_amount;
            $this->balance_amount = $balance_amount;
            $this->amount = '';
            $this->invoice_date = now();
            $payment_status = PaymentStatus::PartiallyPaid;
            if($this->balance_amount == 0){
                $payment_status = PaymentStatus::Paid;

            }

            $this->main_invoice->update([
                'status' => $payment_status
            ]);

            DB::commit();

            Notification::make()
                ->title('Invoice Paid Successfully')
                ->success()
                ->send();


            $this->dispatch('invRefresh');
            $this->dispatch('invoiceRefresh');

        } catch (\Exception $exception) {
            Log::emergency("Exception while generating Invoice Sale Payment" . $exception->getMessage() . " on line " . $exception->getLine());

            Notification::make()
                ->title($exception->getMessage())
                ->warning()
                ->send();
        }
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
