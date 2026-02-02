<?php

namespace App\Http\Livewire\Invoice;

use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use phpDocumentor\Reflection\Types\Callable_;

class MainInvoice extends Component implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public \App\Models\MainInvoice $main_invoice;

    public $sub_invoices, $recipient, $payment_terms, $invoice_date, $due_date, $customer_ref_no, $notes, $invoice_currency;

    protected $listeners = ['mainInvRefresh' => '$refresh'];

    public function mount($mainInvoiceId)
    {
        $this->main_invoice = \App\Models\MainInvoice::find($mainInvoiceId);
        $this->sub_invoices = \App\Models\SubInvoice::whereMainInvoiceId($mainInvoiceId)->get();
        $this->recipient = $this->main_invoice->recipient ?? '';
        $this->payment_terms = ($this->main_invoice->payment_terms) ? str_replace('_','',$this->main_invoice->payment_terms):'';
        $this->invoice_date = $this->main_invoice->invoice_date ?? '';
        $this->due_date = $this->main_invoice->due_date ?? '';
        $this->customer_ref_no = $this->main_invoice->customer_ref_no ?? '';
        $this->notes = $this->main_invoice->notes ?? '';
        $this->invoice_currency = $this->main_invoice->invoice_currency ?? '';
    }

    protected function getFormModel(): Model|string|null
    {
        return \App\Models\MainInvoice::class;
    }

    protected function getFormSchema(): array
    {
        return [
            Fieldset::make('invoice_details')->label('Invoice Details')->schema([

                Group::make()->schema([
                    Textarea::make('recipient')->columnSpan(2)
                ])->columns(2)->columnSpan(2),
                Group::make()->schema([
                    DatePicker::make('invoice_date')->columnSpan(2)
                                ->reactive()->native(false)
                                ->closeOnDateSelection()
                                ->afterStateUpdated(function (Callable $get, Callable $set){
                                    $invoice_date = $get('invoice_date');
                                    $payment_terms = $get('payment_terms') ?? 0;
                                    $due_date = Carbon::parse($invoice_date)->addDays($payment_terms)   ;
                                    $set('due_date',$due_date);
                                }),
                    DatePicker::make('due_date')->columnSpan(2)->native(false)
                                ->closeOnDateSelection()
                                ->reactive(),
                ])->columns(2)->columnSpan(2),
                Group::make()->schema([
                    TextInput::make('payment_terms')->columnSpan(2)
                        ->reactive()
                        ->afterStateUpdated(function (Callable $get, Callable $set){
                            $invoice_date = $get('invoice_date') ?? Carbon::now();
                            $payment_terms = $get('payment_terms') ?? 0;
                            $due_date = Carbon::parse($invoice_date)->addDays($payment_terms);
                            $set('due_date',$due_date);
                        }),
                    TextInput::make('invoice_currency')->columnSpan(2),
                ])->columns(2)->columnSpan(2),
                Group::make()->schema([
                    TextInput::make('customer_ref_no')->label('Client PO Number')->columnSpan(2),
                ])->columns(2)->columnSpan(2),
                Group::make()->schema([
                    Textarea::make('notes')->columnSpan(2),
                ])->columns(2)->columnSpan(2),

            ])->columns(12)->columnSpan(12),
        ];
    }

    protected function getTableQuery(): Builder|Relation
    {
        return \App\Models\SubInvoice::whereMainInvoiceId($this->main_invoice->id);
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('sub_invoice_no')->label('Sub Invoice No')
                ->url(function (\App\Models\SubInvoice $record) {
                    return route('sub-invoice-pdf', [$record->id]);
                }, true),
            TextColumn::make('recipient')->label('Recipient'),
            TextColumn::make('vessel.vessel_name')->label('Vessel'),
            TextColumn::make('shipment_no')->label('Shipment No'),
            TextColumn::make('invoice_date')->label('Invoice Date'),
        ];
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    public function render()
    {
        return view('livewire.invoice.main-invoice');
    }

    public function submit()
    {

        try {
            DB::beginTransaction();

            $data = $this->form->getState();
            $mainInvoice = $this->main_invoice->update($data);

            $this->storeMainInvoicePdf($this->main_invoice->id);

            DB::commit();

            Notification::make()
                ->title('Invoice Updated Successfully')
                ->success()
                ->send();

            $this->dispatch('mainInvRefresh');
            $this->dispatch('invoiceEvent');

        } catch (\Exception $exception) {
            Log::emergency("Exception while updating Invoice " . $exception->getMessage() . " on line " . $exception->getLine());

            Notification::make()
                ->title($exception->getMessage() . " on line " . $exception->getLine())
                ->warning()
                ->send();
        }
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
        $footer = view('pages.invoice.pdf-footer');
        $header = view('pages.invoice.pdf-header');
        $pdf->loadView('pages.invoice.invoice',$data)
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->save($path . $fileName);



        $main_invoice->addMedia($path . $fileName)->toMediaCollection('mainInvoice');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
