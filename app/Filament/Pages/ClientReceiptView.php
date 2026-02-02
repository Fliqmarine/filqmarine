<?php

namespace App\Filament\Pages;

use App\Enums\PaymentStatus;
use App\Helpers\Helper;
use App\Models\ClientReceiptLog;
use App\Models\ContactList;
use App\Models\MainInvoice;
use App\Models\SalePayment;
use App\Models\SubInvoice;
use Carbon\Carbon;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\View;
use Filament\Notifications\Notification;
use Filament\Pages\Actions\Action;
use Filament\Pages\Page;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class ClientReceiptView extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.client-receipt-view';

    protected static bool $shouldRegisterNavigation = false;
    public $preAlertClient = [];

    public $salePayment, $otherReceipt;

    public $client_id, $total_amount, $paid_amount, $balance_amount, $amount, $payment_date, $clientPayment, $bank_ref_no, $bank_statement, $client, $currency, $uploadedFile, $manifest_id = [], $manifest_no = [], $received_date, $client_bank_ref, $received_amount, $invoice_amount, $partially_amount, $selectedMainInvoices = [];

    public function mount(Request $request)
    {
        $bank_ref = $request->get('bank_ref');
        $this->salePayment = SalePayment::where('bank_ref_no',$bank_ref)->first();
        $mainInvoiceIds = SalePayment::where('bank_ref_no',$bank_ref)->pluck('main_invoice_id')->toArray();
        $this->bank_ref_no = $bank_ref;
        $this->client_id = optional($this->salePayment->mainInvoice)->client_id;
        $this->client = ContactList::whereId($this->client_id)->first();
        $this->received_amount = SalePayment::where('bank_ref_no',$bank_ref)->where('status','Received')->sum('amount');
        $this->partially_amount = SalePayment::where('bank_ref_no',$bank_ref)->where('status','Partially Received')->sum('amount');
        $this->currency = $this->salePayment->mainInvoice->invoice_currency;
        $this->invoice_amount = MainInvoice::whereIn('id',$mainInvoiceIds)->sum('invoice_amount');
        $this->balance_amount = $this->invoice_amount - $this->received_amount - $this->partially_amount;
    }

    protected function getTableQuery()
    {
        return SalePayment::where('bank_ref_no',$this->bank_ref_no)->orderBy('id','desc');
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('vessel')->label('Vessel Name')->getStateUsing(function (SalePayment $record){
                $vesselIds = SubInvoice::whereMainInvoiceId($record->main_invoice_id)->pluck('vessel_id')->toArray();
                $vesselId = call_user_func_array('array_merge', $vesselIds);
                $vesselName = Helper::getVesselName(array_unique($vesselId));
                return $vesselName;
            }),
            TextColumn::make('client_id')->label('Client PO Ref No')->formatStateUsing(function (SalePayment $record){
                $po_no = SubInvoice::whereMainInvoiceId($record->main_invoice_id)->pluck('customer_ref_no')->toArray();
                return implode(',',$po_no);
            })->wrap(),
            BadgeColumn::make('status')->colors([
                'success' => 'Received',
                'warning' => 'Partially Received',
            ]),
            TextColumn::make('manifest_id')->label('Manifest No')->getStateUsing(function (SalePayment $record){
                $manifest_no = SubInvoice::whereMainInvoiceId($record->main_invoice_id)->pluck('shipment_no')->toArray();
                return implode(',',$manifest_no);
            }),
            TextColumn::make('invoice_id')->label('Fliq Invoice No')
                ->getStateUsing(function (SalePayment $record){
                return optional($record->mainInvoice)->main_invoice_no;
            })->url(function (SalePayment $record) {
                return route('view-receipt-pdf', [$record->main_invoice_id]);
            }, true),
            TextColumn::make('batch_no')->label('Batch No'),
            TextColumn::make('mainInvoice.invoice_date')->label('Invoice Date')->date('d-m-Y'),
            TextColumn::make('mainInvoice.due_date')->label('Due Date')->date('d-m-Y'),
            TextColumn::make('invoice')->label('Invoice Amt')->formatStateUsing(function (SalePayment $record){
                return number_format(optional($record->mainInvoice)->invoice_amount,'2');
            })->suffix(function (SalePayment $record){
                return ' '.optional($record->mainInvoice)->invoice_currency;
            }),
            TextColumn::make('received_date')->label('Received Date')->date('d-m-Y'),
//            TextColumn::make('bank_ref_no')->label('Bank Ref No'),
            TextColumn::make('amount')->label('Received Amt')->formatStateUsing(function (SalePayment $record){
                $saleAmount = SalePayment::whereMainInvoiceId($record->main_invoice_id)->sum('amount');
                return number_format($saleAmount,'2');
            })->suffix(function (SalePayment $record){
                return ' '.optional($record->mainInvoice)->invoice_currency;
            }),
            TextColumn::make('bal_amount')->label('Outstanding Amt')->formatStateUsing(function (SalePayment $record){
                $saleAmount = SalePayment::whereMainInvoiceId($record->main_invoice_id)->sum('amount');
                $outstanding = ($record->mainInvoice->invoice_amount ?? 0) - $saleAmount;
                return number_format($outstanding,'2');
            })->suffix(function (SalePayment $record){
                return ' '.optional($record->mainInvoice)->invoice_currency;
            }),
        ];
    }

    protected function getTableBulkActions(): array
    {
        return [
            BulkAction::make('bulk_payment')->label('Cancel Receipt')
                ->action(function (Collection $records, array $data)  {
                $isPayable = 0;
                $alertMsg = '';
                $vendor = '';
                $selectedRow = $records;
                $delete_id = 0;
                foreach ($selectedRow as $key => $record) {
                    $clientLog = new ClientReceiptLog();
                    $clientLog->main_invoice_id = $record->main_invoice_id;
                    $clientLog->sale_payment_id = $record->id;
                    $clientLog->sale_model_id = $record->media_id;
                    $clientLog->description = $data['description'];
                    $clientLog->bank_ref = $record->bank_ref_no;
                    $clientLog->client_bank_ref = $record->client_bank_ref;
                    $clientLog->deleted_by = auth()->id();
                    $clientLog->save();

                    if($key == 0) {
                        foreach ($data['deleted_file'] as $document) {
                            $clientLog->addMedia(storage_path('app/public/' . $document))->toMediaCollection('deleted_file');
                            $delete_id = $clientLog->id;
                        }
                    }

                    SalePayment::whereId($record->id)->delete();
                    $clientLog->update([
                        'model_id' => $delete_id,
                    ]);

                    $totalReceipt = SalePayment::whereMainInvoiceId($record->main_invoice_id)->sum('amount');
                    $paymentStatus = ($totalReceipt > 0) ? PaymentStatus::PartiallyReceived : PaymentStatus::InvoiceGenerated;
                    MainInvoice::whereId($record->main_invoice_id)->update(['status' => $paymentStatus]);
                }

                $saleReceipt = SalePayment::where('bank_ref_no',$this->bank_ref_no)->pluck('id')->toArray();
                Notification::make()
                    ->title('Receipt Cancelled')
                    ->success()
                    ->send();

                    if(count($saleReceipt) > 0){
                        return redirect(ClientReceiptView::getUrl(['bank_ref' => $this->bank_ref_no]));
                    }else{
                        return redirect(SalePaymentInvoice::getUrl());
                    }

            })->requiresConfirmation()
                ->color('danger')
            ->form([
                    Textarea::make('description')->label('Description')->required(),
                    FileUpload::make('deleted_file')->multiple()->label('Upload File')->required()
                        ->placeholder('Upload'),
            ])
        ];

    }

   protected function getHeaderActions(): array
    {
        $bank_ref_no = $this->bank_ref_no;
        return [
            Action::make('Add')->form([
                    Group::make()->schema([
                        Select::make('main_invoice_id')->label('Main Invoice')
                            ->inlineLabel()
                            ->options(MainInvoice::where('client_id',$this->client_id)->where('status',PaymentStatus::InvoiceGenerated)->pluck('main_invoice_no','id')->toArray())
                            ->searchable()
                            ->placeholder('Select')
                            ->reactive()
                            ->multiple()
                            ->afterStateUpdated(function (callable $get, callable $set){
                                $mainInvoiceId = $get('main_invoice_id');
                                if($mainInvoiceId){
                                    $this->fetchData($get, $set);
                                }else{
                                    $set('client_detail', []);
                                }
                            })
                            ->required(),
                        FileUpload::make('additional_bank_statement')->inlineLabel()->label('Upload Document')->multiple()
                            ->placeholder('Upload'),
                    ])->columns(2)->columnSpan(2),
                        View::make('client_detail')
                            ->label('')->view('filament.pages.client-receipt-view-table-repeater')->visible(function ($get) {
                                $mainInvoiceId = $get('main_invoice_id');
                                if($mainInvoiceId){
                                   return true;
                                }
                                return false;
                            }),

            ])
                ->button()
                ->action(function(array $data) use($bank_ref_no){
                    $salepayment = SalePayment::whereBankRefNo($bank_ref_no)->orderByDesc('batch_no')->first();
                    $prefix = 'Batch';
                    $batch_code = $salepayment && $salepayment->batch_no ? substr($salepayment->batch_no,
                        strlen($prefix)) : "0";
                    $batch_no = $prefix . sprintf('%04d', intval($batch_code) + 1);
                    $mainInvoiceIds = (array)$data['main_invoice_id'];
                    $firstReceiptId = 0;
                    foreach ($mainInvoiceIds as $key => $mainInvoiceId) {
                        $mainInvoice = MainInvoice::find($mainInvoiceId);
                        $final_amount = $mainInvoice->invoice_amount;
                        $mainInvoice->status = PaymentStatus::Received;
                        $mainInvoice->save();

                        $newSalePayment = new SalePayment();
                        $newSalePayment->main_invoice_id = $mainInvoiceId;
                        $newSalePayment->amount = $final_amount;
                        $newSalePayment->bank_ref_no = $bank_ref_no;
                        $newSalePayment->batch_no = $batch_no;
                        $newSalePayment->client_bank_ref = $salepayment->client_bank_ref;
                        $newSalePayment->received_date = $salepayment->received_date;
                        $newSalePayment->status = PaymentStatus::Received;
                        $newSalePayment->media_id = $salepayment->media_id;
                        $newSalePayment->save();

                        if ($key === 0) {
                            foreach ($data['additional_bank_statement'] as $document) {
                                $newSalePayment->addMedia(storage_path('app/public/' . $document))->toMediaCollection('additional_bank_statement');
                            }
                            $firstReceiptId = $newSalePayment->id;
                        }

                        $newSalePayment->update(['additional_media_id' => $firstReceiptId]);

                        $clientReceiptLog = new ClientReceiptLog();
                        $clientReceiptLog->sale_payment_id = $newSalePayment->id;
                        $clientReceiptLog->main_invoice_id = $newSalePayment->main_invoice_id;
                        $clientReceiptLog->sale_model_id = $newSalePayment->media_id;
                        $clientReceiptLog->description = 'Additional Client Receipt received for main invoice no ' . $newSalePayment->mainInvoice->main_invoice_no;
                        $clientReceiptLog->bank_ref = $bank_ref_no;
                        $clientReceiptLog->client_bank_ref = $salepayment->client_bank_ref;
                        $clientReceiptLog->created_by = auth()->id();
                        $clientReceiptLog->save();

                        MainInvoice::where('id', $newSalePayment->main_invoice_id)->update(['status' => PaymentStatus::Received]);
                    }

                    Notification::make()
                        ->title('Receipt added successfully')
                        ->success()
                        ->send();
                    return redirect(ClientReceiptView::getUrl(['bank_ref' => $bank_ref_no]));
                })
                ->modalWidth('7xl')
                ->modalHeading('Add Receipt'),
//            Action::make('Print Receipt')->button()
//                ->color('warning')
//                ->action(function() use($bank_ref_no){
//                    session()->flash('print_receipt', $bank_ref_no);
//                    return redirect()->route('client.receipt', ['bank_ref' => $bank_ref_no]);
//                }),
            Action::make('log')->action(function () {
                $this->dispatch('openModal', component: 'main-invoice.receipt-log', arguments: ["bankRef" => $this->bank_ref_no]);
            })->modalWidth('lg')
                ->button()
                ->color('warning'),

        ];
    }

    public function fetchData($get, $set){
        $mainInvoiceId = $get('main_invoice_id');
        if($mainInvoiceId) {
            $mainInvoiceLists = MainInvoice::whereIn('id', $mainInvoiceId)->get();
            $this->selectedMainInvoices = [];
            foreach ($mainInvoiceLists as $mainInvoiceList) {
                $mainInvoice = MainInvoice::whereId($mainInvoiceList->id)->first();
                $vesselIds = SubInvoice::whereMainInvoiceId($mainInvoiceList->id)->pluck('vessel_id')->toArray();
                $vesselId = call_user_func_array('array_merge', $vesselIds);
                $vesselName = Helper::getVesselName(array_unique($vesselId));
                $po_no = SubInvoice::whereMainInvoiceId($mainInvoiceList->id)->pluck('customer_ref_no')->toArray();
                $manifest_no = SubInvoice::whereMainInvoiceId($mainInvoiceList->id)->pluck('shipment_no')->toArray();
                $totalReceipt = SalePayment::whereMainInvoiceId($mainInvoiceList->id)->sum('amount');
                $balanceAmount = $mainInvoice->invoice_amount - $totalReceipt;
                $this->selectedMainInvoices[] = [
                    'vessel' => $vesselName,
                    'client_po' => implode(',', $po_no),
                    'manifest' => implode(',', $manifest_no),
                    'invoice_no' => $mainInvoice->main_invoice_no,
                    'invoice_date' => Carbon::parse($mainInvoice->invoice_date)->format('d-m-Y'),
                    'due_date' => Carbon::parse($mainInvoice->due_date)->format('d-m-Y'),
                    'amount' => number_format($mainInvoice->invoice_amount, 2),
                    'received_amount' => number_format($totalReceipt, 2),
                    'balance_amount' => number_format($balanceAmount, 2),
                ];
            }
        }else{
            $this->selectedMainInvoices = [];
        }
    }
}
