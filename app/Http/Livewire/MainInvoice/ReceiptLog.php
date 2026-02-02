<?php

namespace App\Http\Livewire\MainInvoice;

use App\Enums\PaymentStatus;
use App\Helpers\Helper;
use App\Models\ClientReceiptLog;
use App\Models\MainInvoice;
use App\Models\SalePayment;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class ReceiptLog extends ModalComponent implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public $main_invoice_id, $main_invoice, $clientLogs, $bankRef;

    public function mount($bankRef)
    {
        $mainInvoiceId = SalePayment::where('bank_ref_no', $bankRef)->pluck('main_invoice_id')->toArray();
        $this->main_invoice_id = $mainInvoiceId;
        $this->main_invoice = MainInvoice::find($mainInvoiceId);
        $this->clientLogs = ClientReceiptLog::query()->where('bank_ref', $bankRef)->groupBy('description')->orderByDesc('id')->get();
    }

    public static function modalMaxWidth(): string
    {
        return '4xl';
    }

    protected function getTableQuery()
    {
        return ClientReceiptLog::query()->whereIn('main_invoice_id', $this->main_invoice_id)->orderByDesc('id');
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('mainInvoice.main_invoice_no')->label('Invoice No'),
            TextColumn::make('salePayment.amount')->label('Amount Received'),
            TextColumn::make('description')->label('Description')->wrap(),
            TextColumn::make('created_by')->label('Created By')->formatStateUsing(function (ClientReceiptLog $record) {
                return $record->createdBy->name;
            }),
            TextColumn::make('created_at')->label('Created At')->date('d-m-Y'),
            TextColumn::make('deleted_by')->label('Deleted By')->formatStateUsing(function (ClientReceiptLog $record) {
                return optional($record->deletedBy)->name;
            }),
            ViewColumn::make('id')->label('Uploaded Deleted Docs')->view('tables.columns.client-log-documents'),
        ];
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    public function render()
    {
        return view('livewire.main-invoice.receipt-log');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
