<?php

namespace App\Http\Livewire\MainInvoice;

use App\Models\VendorPayment;
use App\Models\VendorPaymentLog;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class VendorLog extends ModalComponent implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public $vendor_payment_id, $paymentLogs, $bankRef;

    public function mount($bankRef)
    {
        $this->vendor_payment_id = VendorPayment::where('bank_ref_no', $bankRef)->pluck('vendor_id')->toArray();
        $this->paymentLogs = VendorPaymentLog::query()->where('bank_ref', $bankRef)->groupBy('description')->orderByDesc('id')->get();
    }

    public static function modalMaxWidth(): string
    {
        return '4xl';
    }

    protected function getTableQuery()
    {
        return VendorPaymentLog::query()->whereIn('vendor_payment_id', $this->vendor_payment_id)->orderByDesc('id');
    }

    public function render()
    {
        return view('livewire.main-invoice.vendor-log');
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
