<?php

namespace App\Http\Livewire\MainInvoice;

use App\Enums\PaymentStatus;
use App\Helpers\Helper;
use App\Models\ContactList;
use App\Models\MainInvoice;
use App\Models\Manifest;
use App\Models\SalePayment;
use App\Models\SubInvoice;
use App\Models\VendorPayment;
use Filament\Forms\ComponentContainer;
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
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\HtmlString;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class ClientBulkPayment extends ModalComponent implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public $preAlertClient = [];

    public $client_id, $total_amount, $paid_amount, $balance_amount, $amount, $payment_date, $clientPayment, $bank_ref_no, $bank_statement, $client, $currency, $uploadedFile, $manifest_id = [], $manifest_no = [], $received_date;

    public $main_invoice_id = [];

//    protected $listeners = ['invRefresh' => '$refresh'];

//    public static function modalMaxWidth(): string
//    {
//        return '4xl';
//    }

    public function mount($selectedClient, $mainInvoiceId)
    {
        $this->client_id = $selectedClient;
        $this->main_invoice_id = explode(',',$selectedClient);
        $this->manifest_no = SubInvoice::whereIn('main_invoice_id',$this->main_invoice_id)->pluck('shipment_no','manifest_id')->toArray();
        $this->currency = MainInvoice::find($this->main_invoice_id[0])->invoice_currency;
        $clientPayIds = MainInvoice::whereClientId($selectedClient)->whereIn('id',$this->main_invoice_id)->where(function ($query){
            return $query->whereNull('status')->orWhere('status','!=', PaymentStatus::Paid)->orWhere('status','!=', PaymentStatus::Draft);
        })->pluck('id')->toArray();
        if(empty($clientPayIds)) {
            $clientPayIds = MainInvoice::whereClientId($selectedClient)->whereIn('id', $this->main_invoice_id)->pluck('id')->toArray();
        }
        foreach($clientPayIds as $clientPayId){
            $this->preAlertClient[] = $clientPayId;
        }
        $this->client = ContactList::whereId($this->client_id)->first();
    }

    protected function getFormModel(): string
    {
        return MainInvoice::class;
    }

    protected function getFormSchema(): array
    {
        $balance_amount = $this->balance_amount;
        $balance = $this->balance_amount;
        return [
            Group::make()->schema([
                Fieldset::make('client_details')->label('Client Details')->schema([
                    Placeholder::make('client_name')->label('')->content(new HtmlString(
                        '<p class="font-normal text-gray-700 dark:text-gray-400">'.optional($this->client)->name.'<br>'
                        .optional($this->client)->email.'<br>'
                        .optional($this->client)->telephone_no.'<br>'
                        .optional($this->client)->address.'</p>')),
                ])->columnSpan(12)->columns(6),
                Fieldset::make('invoice_details')->label('Invoice Details')->schema([
                    TextInput::make('total_amount')->label('Total Amount')->disabled()->columnSpan(2),
                    TextInput::make('currency')->disabled()->columnSpan(2),
                    TextInput::make('paid_amount')->label('Received Amount')->disabled()->columnSpan(2),
                    TextInput::make('balance_amount')->label('Balance Due Amount')->disabled()->columnSpan(2),
                    TextInput::make('bank_ref_no')->columnSpan(2),
                    TextInput::make('amount')->label('Receiving Amount')->reactive()->afterStateUpdated(function (Callable $get, $set) use($balance_amount){
                        $amount = (int)$get('amount');
                        $balance = (int)$get('total_amount') - (int)$get('paid_amount');
                        if($amount && $balance){
                            if($amount > $balance_amount){
                                $set('amount',$balance_amount);
                                Notification::make()
                                    ->title('Paid amount should less than Balance amount')
                                    ->warning()
                                    ->send();
                            }else{
                                $remaining_amount = $balance - $amount;
                                $set('balance_amount',$remaining_amount);
                            }
                        }else{
                            $set('balance_amount',$balance_amount);
                        }

                    })->columnSpan(2)->required(),
//                    Select::make('manifest_id')->label('Manifest No')->options($this->manifest_no)->multiple()->searchable()->columnSpan(2)->required(),
//                    DatePicker::make('invoice_date')->label('Invoice Date')->closeOnDateSelection()->columnSpan(2)->required(),
                    DatePicker::make('received_date')->native(false)->label('Received Date')->closeOnDateSelection()->columnSpan(2)->required(),
                    FileUpload::make('bank_statement')->label('Client Receipt')->columnSpan(2)
                        ->placeholder('Upload')
                ])->columnSpan(12)->columns(12),
            ])->columnSpan(12)->columns(12)
        ];
    }

    protected function getTableQuery()
    {
        return MainInvoice::whereIn('id',$this->preAlertClient)->orderBy('id','desc');
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('vessel')->label('Vessel Name')->formatStateUsing(function (MainInvoice $record){
                $vesselIds = SubInvoice::whereMainInvoiceId($record->id)->pluck('vessel_id')->toArray();
                $vesselId = call_user_func_array('array_merge', $vesselIds);
                $vesselName = Helper::getVesselName(array_unique($vesselId));
                return $vesselName;
            }),
            TextColumn::make('client_id')->label('Client PO Ref No')->formatStateUsing(function (MainInvoice $record){
                $po_no = SubInvoice::whereMainInvoiceId($record->id)->pluck('customer_ref_no')->toArray();
                return implode(',',$po_no);
            }),
            TextColumn::make('manifest_id')->label('Manifest No')->formatStateUsing(function (MainInvoice $record){
                $manifest_no = SubInvoice::whereMainInvoiceId($record->id)->pluck('shipment_no')->toArray();
                return implode(',',$manifest_no);
            }),
            TextColumn::make('invoice_id')->label('Fliq Invoice No')->formatStateUsing(function (MainInvoice $record){
                return optional($record)->main_invoice_no;
            }),
            TextColumn::make('invoice')->label('Invoice Amt')->formatStateUsing(function (MainInvoice $record){
                return number_format(optional($record)->invoice_amount);
            })->suffix(function (MainInvoice $record){
                return ' '.optional($record)->invoice_currency;
            }),
//            TextColumn::make('received_date')->label('Received Date')->date('d-m-Y'),
//            TextColumn::make('bank_ref_no')->label('Bank Ref No'),
            TextColumn::make('amount')->label('Received Amt')->formatStateUsing(function (MainInvoice $record){
                $saleAmount = SalePayment::whereMainInvoiceId($record->id)->sum('amount');
                return number_format($saleAmount,'2');
            })->suffix(function (MainInvoice $record){
                return ' '.optional($record)->invoice_currency;
            }),
            TextColumn::make('bal_amount')->label('Balance Amt')->formatStateUsing(function (MainInvoice $record){
                $saleAmount = SalePayment::whereMainInvoiceId($record->id)->sum('amount');
                $outstanding = ($record->invoice_amount ?? 0) - $saleAmount;
                return number_format($outstanding,'2');
            })->suffix(function (MainInvoice $record){
                return ' '.optional($record)->invoice_currency;
            }),
        ];
    }

    protected function getTableActions(): array
    {
        return [
            Action::make('edit')->label('Update Receipt')->button()->visible(function (MainInvoice $record) {
                if($record->status == PaymentStatus::Paid) {
                    return false;
                }
                return true;
            })->size('sm')
                ->action(function (MainInvoice $record){
                    $this->dispatch('openModal', component: 'main-invoice.client-payment', arguments: ["mainInvoiceId" => $record->id]);
                })


        ];
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    public function submit()
    {

        $data = $this->form->getState();
        $preAlertClients = [];
        if( $this->balance_amount <  $data['amount']){
            Notification::make()
                ->title('Paid amount is incorrect')
                ->danger()
                ->send();
            return back();
        }

        try {
            DB::beginTransaction();
            $uploaded_file = '';

            foreach ($this->preAlertClient as $key => $prealert_client) {


                $prealertUpdate = MainInvoice::find($prealert_client);
//                $prealertUpdate->status = PaymentStatus::Paid;
//                $prealertUpdate->save();

                $balance_amount = SalePayment::where('main_invoice_id', $prealert_client)->sum('amount');
                $final_amount = $prealertUpdate->invoice_amount;
                $total_amount = $final_amount - $balance_amount;
                $paymentStatus = PaymentStatus::Paid;

                if(count($this->preAlertClient) === 1){
                    $total_amount = $data['amount'];
                }

                $client_payment = new SalePayment();
                $client_payment->client_id = $prealertUpdate->client_id;
//                $client_payment->payment_date = $data['invoice_date'];
//                $client_payment->manifest_id = $data['manifest_id'];
                $client_payment->main_invoice_id = $prealert_client;
                $client_payment->received_date = $data['received_date'];
                $client_payment->amount = $total_amount;
                $client_payment->bank_ref_no = $data['bank_ref_no'];
                $client_payment->save();

                if(count($this->preAlertClient) === 1) {
                    $saleTotalAmount = SalePayment::where('main_invoice_id', $prealert_client)->sum('amount');
                    if($saleTotalAmount < $final_amount){
                        $paymentStatus = PaymentStatus::PartiallyPaid;
                    }
                }

                // Update Pre alert vendor status

                $prealertUpdate->status = $paymentStatus;
                $prealertUpdate->save();

                $preAlertClients[] = $client_payment->id;


            }

            if (!empty($this->uploadedFile)) {
                if($key === 0){
                    $client_payment->addMedia($this->uploadedFile)->toMediaCollection('bank_statement');
                    $uploaded_file = $client_payment->getFirstMediaUrl('bank_statement');
                }else{
                    $client_payment->addMediaFromUrl($uploaded_file)->toMediaCollection('bank_statement');
                }
            }

//            foreach ($vendorPaymentIds as $vendorPaymentId){
//                $vendorAttach = VendorPayment::find($vendorPaymentId);
//                if (!empty($data['bank_statement'])) {
//                    $vendorAttach->addMedia(storage_path('app/public/' . $data['bank_statement']))->toMediaCollection('bank_statement');
//                }
//        }

            $this->clientPayment = SalePayment::whereIn('client_id',$this->preAlertClient)->get();
            $this->client = ContactList::whereId($this->client_id)->first();
            $this->total_amount = MainInvoice::whereClientId($this->client_id)->whereIn('id',$this->main_invoice_id)->where(function ($query){
                return $query->whereNull('status')->orWhere('status','!=', PaymentStatus::Paid)->orWhere('status','!=', PaymentStatus::Draft);
            })->sum('total_price');
            $this->paid_amount = $this->clientPayment->sum('amount');
            $balance_amount = $this->total_amount - $this->paid_amount;
            $this->balance_amount = $balance_amount;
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

    public function render()
    {
        return view('livewire.main-invoice.client-bulk-payment');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
