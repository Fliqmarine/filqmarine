<?php

namespace App\Http\Livewire\MainInvoice;

use App\Helpers\Helper;
use App\Models\PreAlert;
use App\Models\SalePayment;
use App\Models\VendorPayment;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class VendorTransactions extends ModalComponent implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public $vendor_invoice_id;

    public function mount($vendor_invoice_id){

        $this->vendor_invoice_id = $vendor_invoice_id;
    }

    protected function getTableQuery()
    {
        return VendorPayment::where('vendor_id',$this->vendor_invoice_id)->orderBy('id','desc');
    }


    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('vessel')->label('Vessel Name')->formatStateUsing(function (VendorPayment $record){
                $vesselIds = PreAlert::where('temp_inv_no',$record->vendor->temp_inv_no)->pluck('vessel_id')->toArray();
                $vesselId = call_user_func_array('array_merge', $vesselIds);
                $vesselName = Helper::getVesselName(array_unique($vesselId));
                return $vesselName;
            }),
            TextColumn::make('manifest_id')->label('Manifest No')->formatStateUsing(function (VendorPayment $record){
                $manifest_no = PreAlert::where('temp_inv_no',$record->vendor->temp_inv_no)->pluck('pre_alert_code')->toArray();
                return implode(',',$manifest_no);
            }),
            TextColumn::make('invoice_id')->label('Vendor Invoice No')->formatStateUsing(function (VendorPayment $record){
                return optional($record->vendor)->vendor_invoice;
            }),
            TextColumn::make('invoice')->label('Invoice Amt')->formatStateUsing(function (VendorPayment $record){
                return number_format(optional($record->vendor)->final_amount,'2');
            })->suffix(function (VendorPayment $record){
                return ' '.optional($record->vendor)->currency;
            }),
            TextColumn::make('amount')->label('Received Amt')->formatStateUsing(function (VendorPayment $record){
                return number_format($record->amount,'2');
            })->suffix(function (VendorPayment $record){
                return ' '.optional($record->vendor)->currency;
            }),
            TextColumn::make('bal_amount')->label('Outstanding Amt')->formatStateUsing(function (VendorPayment $record){
                $total_amount = VendorPayment::where('id','<=',$record->id)->whereVendorId($record->vendor_id)->sum('amount');
                $balance_amount = $record->vendor->final_amount - $total_amount;
                return number_format($balance_amount,'2');
            })->suffix(function (VendorPayment $record){
                return ' '.optional($record->vendor)->currency;
            }),
        ];
    }

    public function render()
    {
        return view('livewire.main-invoice.vendor-transactions');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
