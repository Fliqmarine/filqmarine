<?php

namespace App\Http\Livewire\Invoice;

use App\Models\ContactList;
use App\Models\Currency;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Livewire\Component;

class MainInvoiceView extends Component implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public \App\Models\MainInvoice $main_invoice;

    public $sub_invoices, $recipient, $payment_terms, $invoice_date, $due_date, $customer_ref_no, $notes, $invoice_currency,$clientCurrency;

    protected $listeners = ['mainInvRefresh' => '$refresh'];

    public function mount($mainInvoiceId)
    {
        $this->main_invoice = \App\Models\MainInvoice::find($mainInvoiceId);
        $this->sub_invoices = \App\Models\SubInvoice::whereMainInvoiceId($mainInvoiceId)->get();
        $this->recipient = $this->main_invoice->recipient ?? '';
        $this->payment_terms = $this->main_invoice->payment_terms ?? '';
        $this->invoice_date = $this->main_invoice->invoice_date ?? '';
        $this->due_date = $this->main_invoice->due_date ?? '';
        $this->customer_ref_no = $this->main_invoice->customer_ref_no ?? '';
        $this->notes = $this->main_invoice->notes ?? '';
        $this->invoice_currency = $this->main_invoice->invoice_currency ?? '';
        $clientDetails = ContactList::whereId($this->main_invoice->client_id)->first();
        if($clientDetails && $clientDetails->use_billing_currency == 1){
            $this->clientCurrency = Currency::find($clientDetails->currency_id)->name;
        }
    }

    protected function getFormModel(): Model|string|null
    {
        return \App\Models\MainInvoice::class;
    }

    protected function getFormSchema(): array
    {
        $clientCurrency = $this->clientCurrency;
        return [
            Fieldset::make('invoice_details')->label('Invoice Details')->schema([

                Group::make()->schema([
                    Textarea::make('recipient')->columnSpan(2)->disabled()
                ])->columns(2)->columnSpan(2),
                Group::make()->schema([
                    DatePicker::make('invoice_date')->columnSpan(2)
                        ->disabled()
                        ->reactive()
                        ->closeOnDateSelection()
                        ->afterStateUpdated(function (Callable $get, Callable $set){
                            $invoice_date = $get('invoice_date');
                            $payment_terms = $get('payment_terms') ?? 0;
                            $due_date = Carbon::parse($invoice_date)->addDays($payment_terms)   ;
                            $set('due_date',$due_date);
                        }),
                    DatePicker::make('due_date')->columnSpan(2)
                        ->disabled()
                        ->closeOnDateSelection()
                        ->reactive(),
                ])->columns(2)->columnSpan(2),
                Group::make()->schema([
                    TextInput::make('payment_terms')->columnSpan(2)
                        ->disabled()
                        ->reactive()
                        ->afterStateUpdated(function (Callable $get, Callable $set){
                            $invoice_date = $get('invoice_date') ?? Carbon::now();
                            $payment_terms = $get('payment_terms') ?? 0;
                            $due_date = Carbon::parse($invoice_date)->addDays($payment_terms);
                            $set('due_date',$due_date);
                        }),
                    TextInput::make('invoice_currency')->columnSpan(2)->disabled(),
                ])->columns(2)->columnSpan(2),
                Group::make()->schema([
                    TextInput::make('customer_ref_no')->columnSpan(2)->disabled(),
                ])->columns(2)->columnSpan(2),
                Group::make()->schema([
                    Textarea::make('notes')->columnSpan(2)->disabled(),
                ])->columns(2)->columnSpan(2),
                Group::make()->schema([
                    Group::make()->columnSpan(10),
                    Placeholder::make('client_currency')->label('')->content(function() use($clientCurrency){
                        return 'Total Billing Currency('.$clientCurrency.')';
                    })->columnSpan(1)->visible(!empty($this->clientCurrency)),

                    TextInput::make('billing_currency_total_amount')->label('')->reactive()->columnSpan(1)->visible(!empty($this->clientCurrency))->required()

                ])->columnSpan(12)->columns(12),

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
        return view('livewire.invoice.main-invoice-view');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
