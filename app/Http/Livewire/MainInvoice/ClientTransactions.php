<?php

namespace App\Http\Livewire\MainInvoice;

use App\Helpers\Helper;
use App\Models\MainInvoice;
use App\Models\SalePayment;
use App\Models\SubInvoice;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class ClientTransactions extends ModalComponent implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public $main_invoice_id, $main_invoice;

    public function mount($main_invoice_id){
        $this->main_invoice_id = $main_invoice_id;
        $this->main_invoice = MainInvoice::find($main_invoice_id);
    }

    public static function modalMaxWidth(): string
    {
        return '4xl';
    }

    protected function getTableQuery()
    {
        return SalePayment::where('main_invoice_id',$this->main_invoice_id)->orderBy('id','desc');
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('vessel')->label('Vessel Name')->formatStateUsing(function (SalePayment $record){
                $vesselIds = SubInvoice::whereMainInvoiceId($record->main_invoice_id)->pluck('vessel_id')->toArray();
                $vesselId = call_user_func_array('array_merge', $vesselIds);
                $vesselName = Helper::getVesselName(array_unique($vesselId));
                return $vesselName;
            }),
            TextColumn::make('client_id')->label('Client PO Ref No')->formatStateUsing(function (SalePayment $record){
                $po_no = SubInvoice::whereMainInvoiceId($record->main_invoice_id)->pluck('customer_ref_no')->toArray();
                return implode(',',$po_no);
            })->wrap(),
            TextColumn::make('manifest_id')->label('Manifest No')->formatStateUsing(function (SalePayment $record){
                $manifest_no = SubInvoice::whereMainInvoiceId($record->main_invoice_id)->pluck('shipment_no')->toArray();
                return implode(',',$manifest_no);
            }),
            TextColumn::make('invoice_id')->label('Fliq Invoice No')->formatStateUsing(function (SalePayment $record){
                return optional($record->mainInvoice)->main_invoice_no;
            }),
            TextColumn::make('invoice')->label('Invoice Amt')->formatStateUsing(function (SalePayment $record){
                return number_format(optional($record->mainInvoice)->invoice_amount);
            })->suffix(function (SalePayment $record){
                return ' '.optional($record->mainInvoice)->invoice_currency;
            }),
            TextColumn::make('received_date')->label('Received Date')->date('d-m-Y'),
            TextColumn::make('bank_ref_no')->label('Bank Ref No'),
            TextColumn::make('amount')->label('Received Amt')->formatStateUsing(function (SalePayment $record){
                return number_format($record->amount,'2');
            })->suffix(function (SalePayment $record){
                return ' '.optional($record->mainInvoice)->invoice_currency;
            }),
            TextColumn::make('balance_amount')->label('Outstanding Amt')->formatStateUsing(function (SalePayment $record){
                $total_amount = SalePayment::where('id','<=',$record->id)->whereMainInvoiceId($record->main_invoice_id)->sum('amount');
                $balance_amount = $record->mainInvoice->invoice_amount - $total_amount;
                return number_format($balance_amount,'2');
            })->suffix(function (SalePayment $record){
                return ' '.optional($record->mainInvoice)->invoice_currency;
            }),
//            TextColumn::make('bal_amount')->label('Balance Amt')->formatStateUsing(function (SalePayment $record){
//                $saleAmount = SalePayment::whereMainInvoiceId($record->main_invoice_id)->sum('amount');
//                $outstanding = ($record->invoice_amount ?? 0) - $saleAmount;
//                return number_format($outstanding,'2');
//            })->suffix(function (SalePayment $record){
//                return ' '.optional($record)->invoice_currency;
//            }),
            ViewColumn::make('media_id')->label('Uploaded Docs')->view('forms.receipt-bank-docs')
        ];
    }



    public function render()
    {
        return view('livewire.main-invoice.client-transactions');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
