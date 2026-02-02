<?php

namespace App\Http\Livewire\Invoice;

use App\Models\ContactList;
use App\Models\PreAlertVendor;
use App\Models\VendorPayment;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\View;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\HtmlString;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class VendorInvoice extends ModalComponent implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public PreAlertVendor $preAlertVendor;

    public $vendor_id, $total_amount, $paid_amount, $balance_amount, $amount, $payment_date, $vendorPayment, $bank_ref_no, $bank_statement, $vendor;

    protected $listeners = ['invRefresh' => '$refresh'];

    public static function modalMaxWidth(): string
    {
        return '4xl';
    }

    protected function shouldPersistTableFiltersInSession(): bool
    {
        return true;
    }

    public function mount($preAlertVendorId)
    {
        $this->vendor_id = $preAlertVendorId;
        $this->preAlertVendor = PreAlertVendor::find($preAlertVendorId);
        $this->vendorPayment = VendorPayment::whereVendorId($preAlertVendorId)->get();
        $this->vendor = ContactList::whereId($this->preAlertVendor->vendor_name)->first();
        $this->total_amount = $this->preAlertVendor->final_amount;
        $this->paid_amount = $this->vendorPayment->sum('amount');
        $balance_amount = $this->total_amount - $this->paid_amount;
        $this->balance_amount = $balance_amount;
        $this->amount = '';
        $this->invoice_date = now();
    }

    protected function getFormModel(): string
    {
        return VendorPayment::class;
    }

    protected function getFormSchema(): array
    {
        $balance_amount = $this->balance_amount;
        return [
            Group::make()->schema([
                Fieldset::make('vendor_details')->label('Vendor Details')->schema([
                    Placeholder::make('vendor_name')->label('')->content(new HtmlString(
                        '<p class="font-normal text-gray-700 dark:text-gray-400">'.optional($this->vendor)->name.'<br>'
                                .optional($this->vendor)->email.'<br>'
                                .optional($this->vendor)->telephone_no.'<br>'
                                .optional($this->vendor)->address.'</p>')),
                ])->columnSpan(12)->columns(6),
                Fieldset::make('invoice_details')->label('Invoice Details')->schema([
                    TextInput::make('total_amount')->disabled()->columnSpan(2),
                    TextInput::make('paid_amount')->disabled()->columnSpan(2),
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
                    DatePicker::make('invoice_date')->native(false)->label('Invoice Date')->closeOnDateSelection()->columnSpan(2)->required(),
                    FileUpload::make('bank_statement')->label('Ref No')->columnSpan(2)
                        ->placeholder('Upload')
                ])->columnSpan(12)->columns(12),
            ])->columnSpan(12)->columns(12)
        ];
    }

    protected function getTableQuery(): Builder|Relation
    {
        return VendorPayment::whereVendorId($this->vendor_id)->orderBy('id','desc');
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('vendor')->label('Vendor')->formatStateUsing(function (\App\Models\VendorPayment $record){
                return optional($record->vendor->vendor)->name;
            }),
            TextColumn::make('payment_date')->label('Paid Date')->date('d-m-Y'),
            TextColumn::make('bank_ref_no')->label('Bank Ref No'),
            TextColumn::make('amount')->label('Paid Amount')->formatStateUsing(function (VendorPayment $record){
                return number_format($record->amount,'2');
            })->suffix(' USD'),
            ViewColumn::make('id')->label('Uploaded Docs')->view('forms.invoice-bank-docs')
        ];
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    public function render()
    {
        return view('livewire.invoice.vendor-invoice');
    }

    public function submit()
    {

        $data = $this->form->getState();

        try {
            DB::beginTransaction();

            $vendor_payment = new VendorPayment();
            $vendor_payment->vendor_id = $this->vendor_id;
            $vendor_payment->payment_date = $data['invoice_date'];
            $vendor_payment->amount = $data['amount'];
            $vendor_payment->bank_ref_no = $data['bank_ref_no'];
            $vendor_payment->save();

            if (!empty($data['bank_statement'])) {
                $vendor_payment->addMedia(storage_path('app/public/' . $data['bank_statement']))->toMediaCollection('bank_statement');
            }

            DB::commit();

            Notification::make()
                ->title('Invoice Paid Successfully')
                ->success()
                ->send();



            $this->preAlertVendor = PreAlertVendor::find($this->vendor_id);
            $this->vendorPayment = VendorPayment::whereVendorId($this->vendor_id)->get();
            $this->total_amount = $this->preAlertVendor->final_amount;
            $this->paid_amount = $this->vendorPayment->sum('amount');
            $balance_amount = $this->total_amount - $this->paid_amount;
            $this->balance_amount = $balance_amount;
            $this->amount = '';
            $this->bank_statement = '';
            $this->invoice_date = now();

            $this->dispatch('invRefresh');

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
