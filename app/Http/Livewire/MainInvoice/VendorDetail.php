<?php

namespace App\Http\Livewire\MainInvoice;

use App\Models\Invoice;
use App\Models\MainInvoice;
use App\Models\PreAlertVendor;
use App\Models\SubInvoice;
use App\Models\SubInvoiceVendor;
use Carbon\Carbon;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Relations\Relation;
use libphonenumber\MatchType;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class VendorDetail extends ModalComponent implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public $mainInvoice = [], $main_invoice_no, $price, $cost, $profit, $creditAmount;

    public static function modalMaxWidth(): string
    {
        return '4xl';
    }

    public function mount($main_invoice_no)
    {
        $this->main_invoice_no = $main_invoice_no;
        $this->mainInvoice = MainInvoice::whereMainInvoiceNo($main_invoice_no)->pluck('id')->toArray();
        $mainInvoice = \App\Models\MainInvoice::whereIn('id',$this->mainInvoice)->get();
        $this->creditAmount = \App\Models\MainInvoice::whereIn('id',$this->mainInvoice)->whereNotNull('credit_invoice_no')->sum('total_cost');
        $this->price = collect($mainInvoice)->sum('total_price');
        $this->cost = collect($mainInvoice)->sum('total_cost');
        $this->profit = $this->price - $this->cost;
    }


    protected function getTableQuery()
    {
        $subinvoices = SubInvoice::whereIn('main_invoice_id',$this->mainInvoice)->pluck('id')->toArray();
        return SubInvoiceVendor::whereIn('sub_invoice_id',$subinvoices)->where('vendor_final_amount','!=',0)->groupBy('vendor_invoice');
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    protected function getTableColumns(): array
    {
        return [
//            TextColumn::make('subInvoice.sub_invoice_no')->label('Sub Invoice No'),
            TextColumn::make('vendor.name')->label('Vendor Name'),
            TextColumn::make('vendor_invoice')->label('Vendor Invoice No'),
            TextColumn::make('manifest')->label('Manifest No')->getStateUsing(function (SubInvoiceVendor $record){
                return optional($record->subInvoice)->shipment_no;
            }),
            TextColumn::make('invoice_date')->label('Invoice Date')->getStateUsing(function (SubInvoiceVendor $record){
                $invoice_date = PreAlertVendor::whereVendorInvoice($record->vendor_invoice)->first();
                if($invoice_date && $invoice_date->invoice_date){
                    return Carbon::parse($invoice_date->invoice_date)->format('d-m-Y');
                }
                return '';
            }),
            TextColumn::make('overdue_date')->label('Overdue Date')->getStateUsing(function (SubInvoiceVendor $record){
                $invoice = PreAlertVendor::whereVendorInvoice($record->vendor_invoice)->first();
                if($invoice && $invoice->overdue_date){
                    return Carbon::parse($invoice->overdue_date)->format('d-m-Y');
                }
                return '';
            }),
            TextColumn::make('accrual_date')->label('Accrual Date')->getStateUsing(function (SubInvoiceVendor $record){
                $invoice = PreAlertVendor::whereVendorInvoice($record->vendor_invoice)->first();
                if($invoice && $invoice->accrual_date){
                    return Carbon::parse($invoice->accrual_date)->format('d-m-Y');
                }
                return '';
            }),
//            TextColumn::make('final_amount')->label('Total Selling Amount')->getStateUsing(function (SubInvoiceVendor $record){
////                $amount = PreAlertVendor::whereVendorInvoice($record->vendor_invoice)->first();
//                return number_format($record->subInvoice->total_price,'2');
//            }),
            TextColumn::make('vendor_currency'),
            TextColumn::make('credit_amount')->label('Credit Amount')->getStateUsing(function (SubInvoiceVendor $record){
                $amount = SubInvoiceVendor::whereVendorInvoice($record->vendor_invoice)->where('credit_note',1)->sum('vendor_final_amount');
                return number_format($amount,'2').' USD';
            }),
            TextColumn::make('vendor_purchase_amount')->label('Accured Amount')->getStateUsing(function (SubInvoiceVendor $record){
//                $amount = SubInvoiceVendor::whereVendorInvoice($record->vendor_invoice)->sum('vendor_purchase_amount');
//                return number_format($amount,'2').' '.$record->vendor_currency;

                return number_format($record->vendor_purchase_amount,2);
            }),
            TextColumn::make('vendor_final_amount')->label('Total Amount (USD)')->getStateUsing(function (SubInvoiceVendor $record){
//                $amount = SubInvoiceVendor::whereVendorInvoice($record->vendor_invoice)->sum('vendor_final_amount');
//                return number_format($amount,'2');

                return number_format($record->vendor_final_amount,2);
            }),
        ];
    }

    protected function getTableActions(): array
    {
        return [
            Action::make('download')->icon('heroicon-o-arrow-down')->label('View')->button()
//                ->url(function (SubInvoiceVendor $record) {
//                    $invoice = PreAlertVendor::whereVendorInvoice($record->vendor_invoice)->first();
//                    return $invoice->getFirstMediaUrl('vendor_invoice');
//                }, true)
                ->url(function (SubInvoiceVendor $record) {
                    $subInvoice = SubInvoice::whereId($record->sub_invoice_id)->first();
                    $mainInvoice = MainInvoice::whereId($subInvoice->main_invoice_id)->first();
                    $invoice = Invoice::whereId($mainInvoice->invoice_id)->first();
                    $pdf = PreAlertVendor::whereInvoiceId($invoice->id)->whereVendorInvoice($record->vendor_invoice)->first();
                    return $pdf?->getMedia('vendor_invoice')->last()?->getUrl();
                }, true)
                ->openUrlInNewTab()
                ->color('success')->recordTitle('Download Invoice'),

        ];
    }

    public function render()
    {
        return view('livewire.main-invoice.vendor-detail');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
