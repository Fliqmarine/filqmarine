<?php

namespace App\Http\Livewire\Invoice;

use App\Filament\Pages\PreAlertList;
use App\Models\Invoice;
use App\Models\MainInvoice;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use LivewireUI\Modal\ModalComponent;

class Create extends ModalComponent implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public Invoice $invoice;

    public $temp_inv_no, $main_invoices;

    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    protected $listeners = ['invoiceEvent' => '$refresh'];

    public function mount($tempInvNo)
    {
        $this->temp_inv_no = $tempInvNo;
        $this->invoice = Invoice::whereTempInvoiceNo($this->temp_inv_no)->first();
        $this->main_invoices = MainInvoice::whereInvoiceId($this->invoice->id)->get();

    }

    public function render()
    {
        return view('livewire.invoice.create');
    }

    protected function getFormModel(): Model|string|null
    {
        return Invoice::class;
    }

    public function submit()
    {

        $data = $this->form->getState();
//        dd($data);
        try {
            DB::beginTransaction();

            $invoice = $this->invoice->find($this->invoice->id);

            $this->form->model($invoice)->saveRelationships();

            $data['invoice_date'] = now();
            $data['invoice_amount'] = $this->invoice->invoiceDetails()->sum('amount');
            $data['amount'] = $this->invoice->invoiceDetails()->sum('amount');

            $this->invoice->update($data);

            DB::commit();

            Notification::make()
                ->title('Invoice Generated Successfully')
                ->success()
                ->send();

            $this->closeModal();
            return redirect(PreAlertList::getUrl());

        } catch (\Exception $exception) {
            Log::emergency("Exception while generating Invoice " . $exception->getMessage() . " on line " . $exception->getLine());

            Notification::make()
                ->title($exception->getMessage() . " on line " . $exception->getLine())
                ->warning()
                ->send();
        }
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
