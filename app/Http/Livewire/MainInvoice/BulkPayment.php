<?php

namespace App\Http\Livewire\MainInvoice;

use App\Enums\PaymentStatus;
use App\Helpers\Helper;
use App\Models\ContactList;
use App\Models\PreAlert;
use App\Models\PreAlertVendor;
use App\Models\VendorPayment;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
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
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\HtmlString;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class BulkPayment extends ModalComponent implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public $preAlertVendor = [];

    public $vendor_id, $total_amount, $paid_amount, $balance_amount, $amount, $payment_date, $vendorPayment, $bank_ref_no, $bank_statement, $vendor, $currency, $manifest_id = [], $manifest_no = [], $received_date;

    public $uploadedFile, $vendor_invoice;

    protected $listeners = ['invRefresh' => '$refresh'];

    public static function modalMaxWidth(): string
    {
        return '4xl';
    }

    public function mount($selectedVendor, $vendor_invoice)
    {
        $this->vendor_id = $selectedVendor;
        $this->vendor_invoice = explode(',',$vendor_invoice);
        $vendorPayIds = PreAlertVendor::whereVendorName($selectedVendor)->whereIn('id',$this->vendor_invoice)->where(function ($query) {
            return $query->whereNull('status')->orWhere('status', '!=', PaymentStatus::Paid);
        })->pluck('id')->toArray();
        if(empty($vendorPayIds)) {
            $vendorPayIds = PreAlertVendor::whereVendorName($selectedVendor)->whereIn('vendor_invoice', $this->vendor_invoice)->pluck('id')->toArray();
        }
        foreach ($vendorPayIds as $vendorPayId) {
            $this->preAlertVendor[] = $vendorPayId;
        }
        $vendorTempInvoice = PreAlertVendor::whereIn('id', $this->preAlertVendor)->pluck('temp_inv_no')->toArray();
        $this->manifest_no = PreAlert::whereIn('temp_inv_no', $vendorTempInvoice)->pluck('pre_alert_code','manifest_id')->toArray();
//        $this->vendorPayment = VendorPayment::whereIn('vendor_id', $this->preAlertVendor)->get();
        $this->vendor = ContactList::whereId($this->vendor_id)->first();
//        $this->total_amount = PreAlertVendor::whereIn('id', $this->preAlertVendor)->sum('purchase_amount');
//        $this->currency = PreAlertVendor::whereIn('id', $this->preAlertVendor)->first()->currency;
//        $this->paid_amount = $this->vendorPayment->sum('amount');
//        $balance_amount = $this->total_amount - $this->paid_amount;
//        $this->balance_amount = number_format($balance_amount,'2', '.', '');
//        $this->amount = '';
//        $this->invoice_date = now();
    }

    protected function getFormModel(): string
    {
        return PreAlertVendor::class;
    }

    protected function getFormSchema(): array
    {
        $balance_amount = $this->balance_amount;
        return [
            Group::make()->schema([
                Fieldset::make('vendor_details')->label('Vendor Details')->schema([
                    Placeholder::make('vendor_name')->label('')->content(new HtmlString(
                        '<p class="font-normal text-gray-700 dark:text-gray-400">' . optional($this->vendor)->name . '<br>'
                        . optional($this->vendor)->email . '<br>'
                        . optional($this->vendor)->telephone_no . '<br>'
                        . optional($this->vendor)->address . '</p>')),
                ])->columnSpan(12)->columns(6),
                Fieldset::make('invoice_details')->label('Invoice Details')->schema([
                    TextInput::make('total_amount')->label('Total Amount')->disabled()->columnSpan(2),
                    TextInput::make('currency')->disabled()->columnSpan(2),
                    TextInput::make('paid_amount')->label('Received Amount')->disabled()->columnSpan(2),
                    TextInput::make('balance_amount')->label('Balance Due Amount')->disabled()->columnSpan(2),
                    TextInput::make('bank_ref_no')->columnSpan(2),
                    TextInput::make('amount')->label('Receiving Amount')->reactive()->afterStateUpdated(function (callable $get, $set) use ($balance_amount) {
                        $amount = $get('amount');
                        if ($amount) {
                            if ($amount > $balance_amount) {
                                $set('amount', $balance_amount);
                                Notification::make()
                                    ->title('Paid amount should less than Balance amount')
                                    ->warning()
                                    ->send();
                            }
                        }

                    })->columnSpan(2)->required(),
                    Select::make('manifest_id')->label('Manifest No')->options($this->manifest_no)->multiple()->searchable()->columnSpan(2)->required(),
//                    DatePicker::make('invoice_date')->label('Payment Date')->closeOnDateSelection()->columnSpan(2)->required(),
                    DatePicker::make('received_date')->native(false)->label('Date of Payment')->closeOnDateSelection()->columnSpan(2)->required(),
                    FileUpload::make('bank_statement')->label('Upload Statement')->columnSpan(2)
                        ->saveUploadedFileUsing(function ($component, $file) {

                            $this->uploadedFile = $file;
                        })
                        ->placeholder('Upload')
                ])->columnSpan(12)->columns(12),
            ])->columnSpan(12)->columns(12)
        ];
    }

    protected function getTableQuery(): Builder|Relation
    {
        return PreAlertVendor::whereIn('id', $this->preAlertVendor)->orderBy('id', 'desc');
    }

    protected function getTableColumns(): array
    {
        return [
//            TextColumn::make('vendor')->label('Vendor')->formatStateUsing(function (PreAlertVendor $record) {
//                return optional($record->vendor)->name;
//            }),
//            TextColumn::make('received_date')->label('Received Date')->date('d-m-Y'),
//            TextColumn::make('bank_ref_no')->label('Bank Ref No'),
//            TextColumn::make('amount')->label('Paid Amount')->formatStateUsing(function (PreAlertVendor $record) {
//                return number_format($record->amount, '2');
//            })->suffix(function (PreAlertVendor $record) {
//                return ' '.$record->vendor->currency; }),
//            ViewColumn::make('id')->label('Ref No Attachment')->view('forms.invoice-bank-docs')


            TextColumn::make('vessel')->label('Vessel Name')->formatStateUsing(function (PreAlertVendor $record){
                $vesselIds = PreAlert::where('temp_inv_no',$record->temp_inv_no)->pluck('vessel_id')->toArray();
                $vesselId = call_user_func_array('array_merge', $vesselIds);
                $vesselName = Helper::getVesselName($vesselId);
                return $vesselName;
            }),
            TextColumn::make('manifest_id')->label('Manifest No')->formatStateUsing(function (PreAlertVendor $record){
                $manifest_no = PreAlert::where('temp_inv_no',$record->temp_inv_no)->pluck('pre_alert_code')->toArray();
                return implode(',',$manifest_no);
            }),
            TextColumn::make('invoice_id')->label('Vendor Invoice No')->formatStateUsing(function (PreAlertVendor $record){
                return optional($record)->vendor_invoice;
            }),
            TextColumn::make('invoice')->label('Invoice Amt')->formatStateUsing(function (PreAlertVendor $record){
                return number_format(optional($record)->final_amount);
            })->suffix(function (PreAlertVendor $record){
                return ' '.optional($record)->currency;
            }),
//            TextColumn::make('received_date')->label('Received Date')->date('d-m-Y'),
//            TextColumn::make('bank_ref_no')->label('Bank Ref No'),
            TextColumn::make('amount')->label('Received Amt')->formatStateUsing(function (PreAlertVendor $record){
                $saleAmount = VendorPayment::whereVendorId($record->id)->sum('amount');
                return number_format($saleAmount,'2');
            })->suffix(function (PreAlertVendor $record){
                return ' '.optional($record)->currency;
            }),
            TextColumn::make('bal_amount')->label('Balance Amt')->formatStateUsing(function (PreAlertVendor $record){
                $saleAmount = VendorPayment::whereVendorId($record->id)->sum('amount');
                $outstanding = ($record->final_amount ?? 0) - $saleAmount;
                return number_format($outstanding,'2');
            })->suffix(function (PreAlertVendor $record){
                return ' '.optional($record)->currency;
            }),
        ];
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    public function render()
    {
        return view('livewire.main-invoice.bulk-payment');
    }



    protected function getTableActions(): array
    {
        return [
            Action::make('edit')->label('Update Payment')->button()->visible(function (PreAlertVendor $record) {
                if($record->status == PaymentStatus::Paid) {
                    return false;
                }
                return true;
            })->tooltip('Update Payment')->size('sm')->modalWidth('sm')
                ->action(function (PreAlertVendor $record){
                    $this->dispatch('openModal', component: 'main-invoice.vendor-payment-update', arguments: ["vendorId" => $record->id]);
                })->modalWidth('sm')


        ];
    }

    public function submit()
    {

        $data = $this->form->getState();
        $vendorPaymentIds = [];
        if(count($this->preAlertVendor) > 1){
            if ($this->balance_amount != $data['amount']) {
                Notification::make()
                    ->title('Paid amount is incorrect')
                    ->danger()
                    ->send();
                return back();
            }
        }

        try {
            DB::beginTransaction();
            $uploaded_file = '';
            foreach ($this->preAlertVendor as $key => $prealert_vendor) {
                $prealertUpdate = PreAlertVendor::find($prealert_vendor);

                $balance_amount = VendorPayment::where('vendor_id', $prealert_vendor)->sum('amount');
                $final_amount = $prealertUpdate->purchase_amount;
                $total_amount = $final_amount - $balance_amount;
                $paymentStatus = PaymentStatus::Paid;

                if(count($this->preAlertVendor) === 1){
                    $total_amount = $data['amount'];
                }

                $vendor_payment = new VendorPayment();
                $vendor_payment->vendor_id = $prealertUpdate->id;
                $vendor_payment->manifest_id = $data['manifest_id'];
//                $vendor_payment->payment_date = $data['invoice_date'];
                $vendor_payment->received_date = $data['received_date'];
                $vendor_payment->amount = $total_amount;
                $vendor_payment->bank_ref_no = $data['bank_ref_no'];
                $vendor_payment->save();

                if(count($this->preAlertVendor) === 1) {
                    $vendorTotalAmount = VendorPayment::where('vendor_id', $prealertUpdate->id)->sum('amount');
                    if($vendorTotalAmount < $final_amount){
                        $paymentStatus = PaymentStatus::PartiallyPaid;
                    }
                }

                // Update Pre alert vendor status

                $prealertUpdate->status = $paymentStatus;
                $prealertUpdate->save();

                if (!empty($this->uploadedFile)) {
                    if($key === 0){
                        $vendor_payment->addMedia($this->uploadedFile)->toMediaCollection('bank_statement');
                        $uploaded_file = $vendor_payment->getFirstMediaUrl('bank_statement');
                    }else{
                        $vendor_payment->addMediaFromUrl($uploaded_file)->toMediaCollection('bank_statement');
                    }
                }

//                $vendorPaymentIds[] = $vendor_payment->id;


            }

//            foreach ($vendorPaymentIds as $vendorPaymentId){
//                $vendorAttach = VendorPayment::find($vendorPaymentId);
//        }

            $this->vendorPayment = VendorPayment::whereIn('vendor_id', $this->preAlertVendor)->get();
            $this->vendor = ContactList::whereName($this->vendor_id)->first();
            $this->total_amount = PreAlertVendor::whereIn('id', $this->preAlertVendor)->sum('final_amount');
            $this->currency = PreAlertVendor::whereIn('id', $this->preAlertVendor)->first()->currency;
            $this->paid_amount = $this->vendorPayment->sum('amount');
            $balance_amount = $this->total_amount - $this->paid_amount;
            $this->balance_amount = number_format($balance_amount,'2', '.', '');
            $this->amount = '';
            $this->invoice_date = now();

            DB::commit();

            Notification::make()
                ->title('Invoice Paid Successfully')
                ->success()
                ->send();


            $this->dispatch('invRefresh');
            $this->dispatch('invoiceRefresh');

        } catch (\Exception $exception) {
            Log::emergency("Exception while generating Invoice Bulk Payment" . $exception->getMessage() . " on line " . $exception->getLine());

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
