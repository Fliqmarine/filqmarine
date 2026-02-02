<?php

namespace App\Filament\Pages;

use App\Enums\PaymentStatus;
use App\Helpers\Helper;
use App\Models\ContactList;
use App\Models\PreAlert;
use App\Models\PreAlertVendor;
use App\Models\VendorPayment;
use App\Models\VendorPaymentLog;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\View;
use Filament\Notifications\Notification;
use Filament\Pages\Actions\Action;
use Filament\Pages\Page;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class VendorPaymentView extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.vendor-payment-view';

    protected static bool $shouldRegisterNavigation = false;

    protected ?string $heading = 'Vendor Payment';

    public $vendorPayment, $bank_ref_no, $vendor_id, $vendor, $received_amount, $partially_amount, $currency, $invoice_amount, $balance_amount;

    public $invoice_amount_lc;

    public function mount(Request $request)
    {
        $bank_ref = $request->get('bank_ref');
        $this->vendorPayment = \App\Models\VendorPayment::where('bank_ref_no',$bank_ref)->first();
        $vendorInvoiceIds = \App\Models\VendorPayment::where('bank_ref_no',$bank_ref)->pluck('vendor_id')->toArray();
        $this->bank_ref_no = $bank_ref;
        $this->vendor_id = optional($this->vendorPayment->vendor)->vendor_name;
        $this->vendor = ContactList::whereId($this->vendor_id)->first();
        $this->received_amount = \App\Models\VendorPayment::where('bank_ref_no',$bank_ref)->where('status','Paid')->sum('amount');
        $this->partially_amount = \App\Models\VendorPayment::where('bank_ref_no',$bank_ref)->where('status','Partially Paid')->sum('amount');
        $this->currency = $this->vendorPayment->vendor->currency;
        $this->invoice_amount = PreAlertVendor::whereIn('id',$vendorInvoiceIds)->sum('final_amount');
        $this->invoice_amount_lc = PreAlertVendor::whereIn('id',$vendorInvoiceIds)->sum('purchase_amount');
        $this->balance_amount = $this->invoice_amount - $this->received_amount - $this->partially_amount;
    }

    protected function getTableQuery()
    {
        return \App\Models\VendorPayment::where('bank_ref_no',$this->bank_ref_no)->orderBy('id','desc');
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('vessel')->label('Vessel Name')->getStateUsing(function (VendorPayment $record){
                $vesselIds = PreAlert::where('temp_inv_no',$record->vendor->temp_inv_no)->pluck('vessel_id')->toArray();
                $vesselId = call_user_func_array('array_merge', $vesselIds);
                $vesselName = Helper::getVesselName(array_unique($vesselId));
                return $vesselName;
            }),
            TextColumn::make('manifest_id')->label('Manifest No')->getStateUsing(function (VendorPayment $record){
                $manifest_no = PreAlert::where('temp_inv_no',$record->vendor->temp_inv_no)->pluck('pre_alert_code')->toArray();
                return implode(',',$manifest_no);
            }),
            TextColumn::make('vendor_id')->label('Vendor Invoice No')->getStateUsing(function (VendorPayment $record){
                return optional($record->vendor)->vendor_invoice;
            })->url(function (VendorPayment $record) {
                $vendor = PreAlertVendor::find($record->vendor_id);
                $url = $vendor->getFirstMediaUrl('vendor_invoice');
                return $url;
            }, true),
            TextColumn::make('invoice')->label('Invoice Amt')->getStateUsing(function (VendorPayment $record){
                return number_format(optional($record->vendor)->final_amount,'2');
            })->suffix(function (VendorPayment $record){
                return ' USD';
            }),
            TextColumn::make('invoice_lc')->label('Invoice Amt LC')->getStateUsing(function (VendorPayment $record){
                return number_format(optional($record->vendor)->purchase_amount,'2');
            })->suffix(function (VendorPayment $record){
                return;
            }),
            TextColumn::make('amount')->label('Paid Amt')->getStateUsing(function (VendorPayment $record){
                $saleAmount = VendorPayment::whereVendorId($record->vendor_id)->sum('amount');
                return number_format($saleAmount,'2');
            })->suffix(function (VendorPayment $record){
                return ;
            }),
            TextColumn::make('bal_amount')->label('Outstanding Amt')->getStateUsing(function (VendorPayment $record){
                $saleAmount = VendorPayment::whereVendorId($record->vendor_id)->sum('amount');
                $outstanding = ($record->vendor->final_amount ?? 0) - $saleAmount;
                return number_format($outstanding,'2');
            })->suffix(function (VendorPayment $record){
                return '';
            }),
        ];
    }

    protected function getTableBulkActions(): array
    {
        return [
            BulkAction::make('bulk_payment')->label('Cancel Payment')
                ->action(function (Collection $records, array $data)  {
                    $isPayable = 0;
                    $alertMsg = '';
                    $vendor = '';
                    $selectedRow = $records;
                    $delete_id = 0;
                    foreach ($selectedRow as $key => $record) {
                        $vendorLog = new VendorPaymentLog();
                        $vendorLog->vendor_payment_id = $record->id;
                        $vendorLog->prealert_vendor_id = $record->vendor_id;
                        $vendorLog->vendor_model_id = $record->media_id;
                        $vendorLog->description = $data['description'];
                        $vendorLog->bank_ref = $record->bank_ref_no;
                        $vendorLog->vendor_bank_ref = $record->vendor_bank_ref;
                        $vendorLog->deleted_by = auth()->id();
                        $vendorLog->save();

                        if($key == 0) {
                            foreach ($data['deleted_file'] as $document) {
                                $vendorLog->addMedia(storage_path('app/public/' . $document))->toMediaCollection('deleted_file');
                                $delete_id = $vendorLog->id;
                            }
                        }

                        VendorPayment::whereId($record->id)->delete();
                        $vendorLog->update([
                            'model_id' => $delete_id,
                        ]);

                        $totalReceipt = VendorPayment::whereVendorId($record->vendor_id)->sum('amount');
                        $paymentStatus = ($totalReceipt > 0) ? PaymentStatus::PartiallyPaid : PaymentStatus::InvoiceGenerated;
                        PreAlertVendor::whereId($record->vendor_id)->update(['status' => $paymentStatus]);
                    }

                    $vendorPayment = VendorPayment::where('bank_ref_no',$this->bank_ref_no)->pluck('id')->toArray();
                    Notification::make()
                        ->title('Payment Cancelled')
                        ->success()
                        ->send();

                    if(count($vendorPayment) > 0){
                        return redirect(VendorPaymentView::getUrl(['bank_ref' => $this->bank_ref_no]));
                    }else{
                        return redirect(\App\Filament\Pages\VendorPayment::getUrl());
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
                    Select::make('vendor_id')->label('Vendor Invoice')
                        ->inlineLabel()
                        ->options(function() {
                           return PreAlertVendor::where('vendor_name', $this->vendor_id)
                               ->where(function ($query) {
                                   $query->where('status', '!=', PaymentStatus::Paid)
                                       ->orWhereNull('status');
                               })
                               ->pluck('vendor_invoice', 'id')
                               ->toArray();
                        })
                        ->searchable()
                        ->placeholder('Select')
                        ->reactive()
                        ->multiple()
                        ->afterStateUpdated(function (callable $get, callable $set){
                            $vendorId = $get('vendor_id');
                            if($vendorId){
                                $this->fetchData($get, $set);
                            }else{
                                $set('vendor_detail', []);
                            }
                        })
                        ->required(),
                    FileUpload::make('additional_bank_statement')->inlineLabel()->label('Upload Document')->multiple()
                        ->placeholder('Upload'),
                ])->columns(2)->columnSpan(2),
                View::make('vendor_detail')
                    ->label('')->view('filament.pages.vendor-payment-view-table-repeater')->visible(function ($get) {
                        $vendorId = $get('vendor_id');
                        if($vendorId){
                            return true;
                        }
                        return false;
                    }),

            ])
                ->button()
                ->action(function(array $data) use($bank_ref_no){
                    $vendorpayment = VendorPayment::whereBankRefNo($bank_ref_no)->orderByDesc('batch_no')->first();
                    $prefix = 'Batch';
                    $batch_code = $vendorpayment && $vendorpayment->batch_no ? substr($vendorpayment->batch_no,
                        strlen($prefix)) : "0";
                    $batch_no = $prefix . sprintf('%04d', intval($batch_code) + 1);
                    $vendorIds = (array)$data['vendor_id'];
                    $firstReceiptId = 0;
                    foreach ($vendorIds as $key => $vendorId) {
                        $vendorInvoice = PreAlertVendor::find($vendorId);
                        $final_amount = $vendorInvoice->final_amount;
                        $vendorInvoice->status = PaymentStatus::Paid;
                        $vendorInvoice->save();

                        $newVendorPayment = new VendorPayment();
                        $newVendorPayment->vendor_id = $vendorId;
                        $newVendorPayment->amount = $final_amount;
                        $newVendorPayment->bank_ref_no = $bank_ref_no;
                        $newVendorPayment->batch_no = $batch_no;
                        $newVendorPayment->vendor_bank_ref = $vendorpayment->vendor_bank_ref;
                        $newVendorPayment->received_date = $vendorpayment->received_date;
                        $newVendorPayment->status = PaymentStatus::Paid;
                        $newVendorPayment->media_id = $vendorpayment->media_id;
                        $newVendorPayment->save();

                        if ($key === 0 && isset($data['additional_bank_statement'])) {
                            foreach ($data['additional_bank_statement'] as $document) {
                                $newVendorPayment->addMedia(storage_path('app/public/' . $document))->toMediaCollection('additional_bank_statement');
                            }
                            $firstReceiptId = $newVendorPayment->id;
                        }

                        $newVendorPayment->update(['additional_media_id' => $firstReceiptId]);

                        $vendorReceiptLog = new VendorPaymentLog();
                        $vendorReceiptLog->vendor_payment_id = $newVendorPayment->id;
                        $vendorReceiptLog->prealert_vendor_id = $newVendorPayment->vendor_id;
                        $vendorReceiptLog->vendor_model_id = $firstReceiptId;
                        $vendorReceiptLog->description = 'Additional vendor payment received for invoice no ' . $newVendorPayment->vendor->vendor_invoice;
                        $vendorReceiptLog->bank_ref = $bank_ref_no;
                        $vendorReceiptLog->vendor_bank_ref = $vendorpayment->vendor_bank_ref;
                        $vendorReceiptLog->created_by = auth()->id();
                        $vendorReceiptLog->save();

                        PreAlertVendor::where('id', $newVendorPayment->vendor_id)->update(['status' => PaymentStatus::Paid]);
                    }

                    Notification::make()
                        ->title('Payment added successfully')
                        ->success()
                        ->send();
                    return redirect(VendorPaymentView::getUrl(['bank_ref' => $bank_ref_no]));
                })
                ->modalWidth('7xl')
                ->modalHeading('Add Payment'),
//            Action::make('Print Receipt')->button()
//                ->color('warning')
//                ->action(function() use($bank_ref_no){
//                    session()->flash('print_receipt', $bank_ref_no);
//                    return redirect()->route('client.receipt', ['bank_ref' => $bank_ref_no]);
//                }),
            Action::make('log')->action(function () {
                $this->dispatch('openModal', component: 'main-invoice.vendor-log', arguments: ["bankRef" => $this->bank_ref_no]);
            })->modalWidth('lg')
                ->button()
                ->color('warning'),

        ];
    }

    public function fetchData($get, $set){
        $vendorId = $get('vendor_id');
        if($vendorId) {
            $vendorInvoiceLists = PreAlertVendor::whereIn('id', $vendorId)->get();
            $this->selectedVendorInvoices = [];
            foreach ($vendorInvoiceLists as $vendorInvoiceList) {
                $vendorInvoice = PreAlertVendor::whereId($vendorInvoiceList->id)->first();
                $vesselIds = PreAlert::where('temp_inv_no',$vendorInvoiceList->temp_inv_no)->pluck('vessel_id')->toArray();
                $vesselId = call_user_func_array('array_merge', $vesselIds);
                $vesselName = Helper::getVesselName(array_unique($vesselId));
                $manifest_no = PreAlert::where('temp_inv_no',$vendorInvoiceList->temp_inv_no)->pluck('pre_alert_code')->toArray();
                $totalReceipt = VendorPayment::whereVendorId($vendorInvoiceList->id)->sum('amount');
                $balanceAmount = $vendorInvoiceList->final_amount - $totalReceipt;
                $this->selectedVendorInvoices[] = [
                    'vessel' => $vesselName,
                    'manifest' => implode(',', $manifest_no),
                    'invoice_no' => $vendorInvoice->vendor_invoice,
                    'amount' => number_format($vendorInvoice->final_amount, 2),
                    'received_amount' => number_format($totalReceipt, 2),
                    'balance_amount' => number_format($balanceAmount, 2),
                ];
            }
        }else{
            $this->selectedVendorInvoices = [];
        }
    }
}
