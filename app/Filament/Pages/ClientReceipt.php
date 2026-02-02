<?php

namespace App\Filament\Pages;

use App\Enums\PaymentStatus;
use App\Helpers\Helper;
use App\Models\ClientReceiptLog;
use App\Models\ContactList;
use App\Models\MainInvoice;
use App\Models\SalePayment;
use App\Models\SubInvoice;
use Awcodes\TableRepeater\Components\TableRepeater;
use Awcodes\TableRepeater\Header;
use Carbon\Carbon;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\HtmlString;

class ClientReceipt extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.client-receipt';

    protected static bool $shouldRegisterNavigation = false;
    public $preAlertClient = [];

    public $client_id, $total_amount, $paid_amount, $balance_amount, $amount, $payment_date, $clientPayment, $bank_ref_no, $bank_statement = [], $client, $currency, $uploadedFile, $manifest_id = [], $manifest_no = [], $received_date, $client_bank_ref, $other_charges, $invoice_details= [];

    public function mount(Request $request)
    {
        $selectedClient = $request->get('selectedClient');
        $this->main_invoice_id = explode(',',$selectedClient);
        $this->manifest_no = SubInvoice::whereIn('main_invoice_id',$this->main_invoice_id)->pluck('shipment_no','manifest_id')->toArray();
        $this->currency = MainInvoice::find($this->main_invoice_id[0])->invoice_currency;
        $this->client_id = MainInvoice::find($this->main_invoice_id[0])->client_id;
        $mainInvoiceIds = MainInvoice::whereIn('id',$this->main_invoice_id)->where(function ($query){
            return $query->whereNull('status')->orWhere('status','!=', PaymentStatus::Received)->orWhere('status','!=', PaymentStatus::Draft);
        })->pluck('id')->toArray();
        if(empty($mainInvoiceIds)) {
            $mainInvoiceIds = MainInvoice::whereIn('id', $this->main_invoice_id)->pluck('id')->toArray();
        }
        foreach($mainInvoiceIds as $mainInvoiceId){
            $this->preAlertClient[] = $mainInvoiceId;
        }
        $this->client = ContactList::whereId($this->client_id)->first();
        $this->total_amount = MainInvoice::whereIn('id',$this->preAlertClient)->sum('invoice_amount');

        $mainInvoices = MainInvoice::whereIn('id',$this->preAlertClient)->get();
        foreach ($mainInvoices as $mainInvoice){
            $vesselIds = SubInvoice::whereMainInvoiceId($mainInvoice->id)->pluck('vessel_id')->toArray();
            $vesselId = call_user_func_array('array_merge', $vesselIds);
            $vesselName = Helper::getVesselName(array_unique($vesselId));
            $po_no = SubInvoice::whereMainInvoiceId($mainInvoice->id)->pluck('customer_ref_no')->toArray();
            $manifest_no = SubInvoice::whereMainInvoiceId($mainInvoice->id)->pluck('shipment_no')->toArray();
            $totalAmount = (int)$mainInvoice->invoice_amount;
            $paid_amount = SalePayment::where('main_invoice_id',$mainInvoice->id)->sum('amount');
            $outstanding = $totalAmount - $paid_amount;
            $this->invoice_details[] = [
                'hidden_vessel' => $vesselName,
                'hidden_client_id' => '',
                'hidden_client_po' => implode(',',$po_no),
                'hidden_manifest_id' => implode(',',$manifest_no),
                'hidden_invoice_id' => $mainInvoice->main_invoice_no,
                'hidden_invoice_date' => $mainInvoice->invoice_date,
                'hidden_due_date' => $mainInvoice->due_date,
                'hidden_invoice_amount' => number_format($totalAmount,'2'),
                'hidden_paid_amount' => number_format($paid_amount,'2'),
                'hidden_outstanding' => number_format($outstanding,'2'),
                'main_invoice_id' => $mainInvoice->id,
                'vessel' => '',
                'client_id' => '',
                'client_po' => '',
                'manifest_id' => '',
                'invoice_id' => '',
                'invoice_date' => '',
                'due_date' => '',
                'invoice_amount' => '',
                'invoice_paid_amount' => '',
                'outstanding' => '',
                'status' => 'Received',
                'paying_amount' => $outstanding,

            ];
        }

    }

    protected function getFormModel(): string
    {
        return SalePayment::class;
    }
    protected function getFormSchema(): array
    {
        $balance_amount = $this->balance_amount;
        $balance = $this->balance_amount;
        return [
            Group::make()->schema([
                // Card for Invoice Details Table
                Card::make()->schema([
                    TableRepeater::make('invoice_details')->label('')
                            ->headers([
                            Header::make('Vessel Name')->width('100px')->markAsRequired(),
                            Header::make('Manifest No')->width('100px')->markAsRequired(),
                            Header::make('Invoice No')->width('150px')->markAsRequired(),
                            Header::make('Invoice Amount')->width('90px')->markAsRequired(),
                            Header::make('Paid Amount')->width('90px')->markAsRequired(),
                            Header::make('Outstanding Amount')->width('90px')->markAsRequired(),
                            Header::make('Status')->width('250px')->markAsRequired(),
                            Header::make('Paying Amount')->width('150px')->markAsRequired(),
                        ])
                        ->schema([
                            Placeholder::make('vessel')
                                ->label('Vessel Name')
                                ->disabled()
                                ->disableLabel()
                                ->content(function (callable $get){
                                    return $get('hidden_vessel');
                                })
                                ->columnSpan(1),

                            Placeholder::make('vendor_manifest_id')
                                ->label('Manifest No')
                                ->disabled()
                                ->disableLabel()
                                ->content(function (callable $get){
                                    return $get('hidden_manifest_id');
                                })
                                ->columnSpan(1),

                            Placeholder::make('invoice_id')
                                ->label('Invoice No')
                                ->disabled()
                                ->disableLabel()
                                ->content(function (callable $get) {
                                    $mediaUrl = $get('hidden_media_url') ?? '';
                                    $invoiceId = $get('hidden_invoice_id');

                                    if ($mediaUrl) {
                                        return new HtmlString('<a href="' . $mediaUrl . '" target="_blank" class="text-blue-500 hover:text-blue-700 hover:underline" style="color: #4271b5;">' . $invoiceId . '</a>');
                                    }

                                    return new HtmlString($invoiceId);
                                })
                                ->columnSpan(2),

                            Placeholder::make('invoice_amount')
                                ->label('Invoice Amount')
                                ->disabled()
                                ->disableLabel()
                                ->content(function (callable $get){
                                    return $get('hidden_invoice_amount') . ' USD';
                                })
                                ->columnSpan(2),

                            Placeholder::make('invoice_paid_amount')
                                ->label('Paid Amount')
                                ->disabled()
                                ->disableLabel()
                                ->content(function (callable $get){
                                    return $get('hidden_paid_amount') . ' USD';
                                })
                                ->columnSpan(2),

                            Placeholder::make('outstanding')
                                ->label('Outstanding Amount')
                                ->disabled()
                                ->disableLabel()
                                ->content(function (callable $get){
                                    return $get('hidden_outstanding') . ' USD';
                                })
                                ->columnSpan(2),

                            Select::make('status')
                                ->preload()
                                ->required()
                                ->placeholder('Select') // Optional, can be removed if a default value is set
                                ->disableLabel()
                                ->searchable()
                                ->reactive()
                                ->options([
                                    'Received' => 'Received',
                                    'Partially Received' => 'Partially Received',
                                ])
                                ->default(fn ($get) => $get('status') ?? 'Received')  // Default to 'Paid' if no value is set
                                ->afterStateUpdated(function (callable $get, callable $set) {
                                    $outstanding = (float) str_replace(',', '', $get('hidden_outstanding')) ?? 0;
                                    $status = $get('status') ?? '';
                                    if ($status === 'Received') {
                                        $set('paying_amount', $outstanding);
                                    } else {
                                        $set('paying_amount', '');
                                    }
                                })
                                ->columnSpan(2),

                            TextInput::make('paying_amount')
                                ->disableLabel()
                                ->numeric()
                                ->required()
                                ->afterStateUpdated(function(callable $get, callable $set){
                                    $outstanding = str_replace(',','', $get('hidden_outstanding')) ?? 0;
                                    $payingAmount = str_replace(',','', $get('paying_amount')) ?? 0;
                                    $status = $get('status') ?? '';
                                    if($status === 'Partially Received' && $payingAmount > $outstanding) {
                                        $set('paying_amount', '');
                                    }
                                })
                                ->reactive()
                                ->columnSpan(2),

                            // Hidden fields
                            Hidden::make('hidden_vessel')->reactive(),
                            Hidden::make('hidden_manifest_id')->reactive(),
                            Hidden::make('hidden_invoice_id')->reactive(),
                            Hidden::make('hidden_invoice_amount')->reactive(),
                            Hidden::make('hidden_paid_amount')->reactive(),
                            Hidden::make('hidden_outstanding')->reactive(),
                            Hidden::make('main_invoice_id')->reactive(),
                        ])
                        ->disableItemMovement()
                        ->disableItemCreation()
                        ->disableItemDeletion(),

                ])
            ])->columnSpan(12)->columns(12),
            Group::make()->schema([
                Card::make()->schema([
                    Placeholder::make('total_amount')->label('Total Amount')->content(number_format($this->total_amount,2).' '.$this->currency)->columnSpan(1),
                    Placeholder::make('balance_amount')->label('Outstanding Amount')->content(number_format($balance_amount,2).' '.$this->currency)->columnSpan(1),
                    TextInput::make('bank_ref_no')->label('Our Bank Ref')->columnSpan(2)->required(),
                    TextInput::make('client_bank_ref')->label('Client Bank Ref')->columnSpan(2),
                    TextInput::make('other_charges')->label('Other Charges')->columnSpan(1),
                    DatePicker::make('received_date')->label('Received Date')->closeOnDateSelection()->columnSpan(2)->required()->maxDate(Carbon::now()->addDay())->native(false),
                    FileUpload::make('bank_statement')->multiple()->label('Upload Document')->columnSpan(2)->required()
                        ->placeholder('Upload'),
//                    View::make('submit')->label('')->view('tables.columns.client-payment-submit')->columnSpan(2)
                ])->columnSpan(12)->columns(12)
            ])->columnSpan(12)->columns(12)
        ];
    }

    public function submit()
    {
        $data = $this->form->getState();
        $invoiceDescription = MainInvoice::whereIn('id', $this->preAlertClient)->pluck('main_invoice_no')->toArray();
        $firstReceiptId = 0;
        try {
            DB::beginTransaction();
            $salepayment = SalePayment::whereBankRefNo($data['bank_ref_no'])->orderByDesc('batch_no')->first();
            $prefix = 'Batch';
            $batch_code = $salepayment && $salepayment->batch_no ? substr($salepayment->batch_no,
                strlen($prefix)) : "0";
            $batch_no = $prefix . sprintf('%04d', intval($batch_code) + 1);
            foreach ($data['invoice_details'] as $key => $invoiceDetail) {
                $mainInvoiceUpdate = MainInvoice::find($invoiceDetail['main_invoice_id']);
//                $invoiceDescription[] = $mainInvoiceUpdate->main_invoice_no;

                $final_amount = $mainInvoiceUpdate->invoice_amount;
                $mainInvoiceUpdate->status = $invoiceDetail['status'];
                $mainInvoiceUpdate->save();

                $client_payment = new SalePayment();
                $client_payment->client_id = $mainInvoiceUpdate->client_id;
                $client_payment->main_invoice_id = $invoiceDetail['main_invoice_id'];
                $client_payment->received_date = $data['received_date'];
                $client_payment->amount = $invoiceDetail['paying_amount'];
                $client_payment->other_charges = $data['other_charges'];
                $client_payment->status = $invoiceDetail['status'];
                $client_payment->bank_ref_no = $data['bank_ref_no'];
                $client_payment->batch_no = $batch_no;
                $client_payment->client_bank_ref = $data['client_bank_ref'];
                $client_payment->save();

                if ($key === 0) {
                    foreach ($data['bank_statement'] as $document) {
                        $client_payment->addMedia(storage_path('app/public/' . $document))->toMediaCollection('bank_statement');
                    }
                    $firstReceiptId = $client_payment->id;
                }

                $client_payment->update(['media_id' => $firstReceiptId]);
                $clientReceiptLog = new ClientReceiptLog();
                $clientReceiptLog->sale_payment_id = $client_payment->id;
                $clientReceiptLog->main_invoice_id = $invoiceDetail['main_invoice_id'];
                $clientReceiptLog->sale_model_id = $firstReceiptId;
                $clientReceiptLog->description = 'Client Receipt bulk received for main invoice no ' . implode(',', $invoiceDescription);
                $clientReceiptLog->bank_ref = $data['bank_ref_no'];
                $clientReceiptLog->client_bank_ref = $data['client_bank_ref'];
                $clientReceiptLog->created_by = auth()->id();
                $clientReceiptLog->save();

            }

            DB::commit();

            Notification::make()
                ->title('Client receipt updated successfully')
                ->success()
                ->send();

            return redirect(SalePaymentInvoice::getUrl());

        } catch (\Exception $exception) {
            DB::rollBack();
            Log::emergency("Exception while generating Invoice Bulk Payment: " . $exception->getMessage() . " on line " . $exception->getLine());

//            Notification::make()
//                ->title($exception->getMessage())
//                ->warning()
//                ->send();
        }
    }


    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }


}
