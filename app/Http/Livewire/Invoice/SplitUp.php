<?php

namespace App\Http\Livewire\Invoice;

use App\Filament\Resources\InvoiceResource;
use App\Models\InvoiceSplitUp;
use App\Models\SalePayment;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Livewire\Component;

class SplitUp extends Component implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public \App\Models\MainInvoice $mainInvoice;

    protected $listeners = ['splitUpRefresh' => '$refresh'];

    public function mount($mainInvoiceId)
    {
        $this->mainInvoice = \App\Models\MainInvoice::find($mainInvoiceId);
    }

    protected function getTableQuery(): Builder|Relation
    {
        $query = InvoiceSplitUp::whereMainInvoiceId($this->mainInvoice->id);

        return $query->orderByDesc('id');
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('vessel_name')->label('Vessel')->formatStateUsing(function (InvoiceSplitUp $record) {
                $vesselIds = \App\Models\SubInvoice::whereIn('id',$record->sub_invoice)->pluck('vessel_id')->toArray();
                $vesselIds = collect($vesselIds)->flatten()->toArray();
                $vesselName = \App\Models\ContactVessel::whereIn('id',$vesselIds)->pluck('vessel_name')->toArray();
                $vesselNames = implode(',',$vesselName);
                return $vesselNames;
            }),
            TextColumn::make('invoice_date')->date('d-m-Y'),
            TextColumn::make('sub_invoice')->label('Sub Invoice')->getStateUsing(function (InvoiceSplitUp $record) {
                $res = '';
                foreach ($record->sub_invoice as $value){
                    $InvoiceSplitUp = \App\Models\SubInvoice::find($value);
                    $res .= '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white bg-primary-500 whitespace-normal">
            '.$InvoiceSplitUp->shipment_no.'
        </span><br>';
                }

                return $res;
            })->html(),
            TextColumn::make('amount')->label('Amount'),
            TextColumn::make('paid_amount')->label('Received Amount')->formatStateUsing(function (InvoiceSplitUp $record){
                $paidAmount = SalePayment::whereInvoiceSplitId($record->id)->sum('amount');
                return number_format($paidAmount,'2');
            }),

        ];
    }

    protected function getTableActions(): array
    {
        return [
            Action::make('docs')->iconButton()->icon('heroicon-o-document-text')->tooltip(function (InvoiceSplitUp $record) {
                return $record->invoice_no;
            })->size('lg')
                ->url(function (InvoiceSplitUp $record) {
                    return $record->getFirstMediaUrl('invoice');
                }, true),
            Action::make('send_mail')->iconButton()->icon('heroicon-o-envelope')->label('Send Mail')
                ->color('primary')->size('lg')->recordTitle('Send Mail')->tooltip('Send Mail')
                ->action(function (InvoiceSplitUp $record) {
                    $this->dispatch('openModal', component: 'invoice.send-mail', arguments: ["invoiceId" => $record->id]);
                }),
            DeleteAction::make()->iconButton()->icon('heroicon-o-trash')
                ->color('danger')->size('lg')
                ->visible(function(InvoiceSplitUp $record){
                    $paidAmount = SalePayment::whereInvoiceId($record->invoice_id)->sum('amount');
                    if($paidAmount > 0){
                        return false;
                    }
                    if(auth()->user()->hasRole('Client')){
                        return false;
                    }
                    return true;
                })
                ->action(function(InvoiceSplitUp $record){
                    $record->delete();
                    Notification::make()
                        ->title('Invoice Splitup deleted successfully')
                        ->success()
                        ->send();
                    return redirect(InvoiceResource::getUrl());
                }),
            Action::make('payment')->button()->icon('heroicon-o-currency-dollar')->label('Payments Received')
                ->color('success')->size('sm')->recordTitle('Payment')
                ->action(function (InvoiceSplitUp $record) {
                    $this->dispatch('openModal', component: 'invoice.sale-payment', arguments: ["split_invoice_id" => $record->id]);
                }),
        ];
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    public function render()
    {
        return view('livewire.invoice.split-up');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
