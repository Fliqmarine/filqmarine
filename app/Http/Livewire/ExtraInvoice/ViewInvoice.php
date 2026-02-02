<?php

namespace App\Http\Livewire\ExtraInvoice;

use App\Models\MainInvoice;
use App\Models\PreAlert;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;
use Filament\Support\Contracts\TranslatableContentDriver;

class ViewInvoice extends ModalComponent implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public PreAlert $preAlert;

    public static function modalMaxWidth(): string
    {
        return '4xl';
    }

    public function mount($preAlertId)
    {
        $this->preAlert = PreAlert::find($preAlertId);
    }

    protected function getTableQuery(): Builder|Relation
    {
        return MainInvoice::whereInvoiceNo($this->preAlert->temp_inv_no)->whereInvoiceType('extra');
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('created_at')->label('Date')->date('d-m-Y'),
            TextColumn::make('main_invoice_no')->label('Invoice No'),
            TextColumn::make('amount')->label('Amount')->getStateUsing(function (MainInvoice $record){
                return number_format($record->total_price,'2');
            }),
            TextColumn::make('total_cost')->getStateUsing(function (MainInvoice $record){
                return number_format($record->total_cost,'2');
            }),
            TextColumn::make('total_price')->getStateUsing(function (MainInvoice $record){
                return number_format($record->total_price,'2');
            }),
            TextColumn::make('total_profit')->getStateUsing(function (MainInvoice $record){
                return number_format($record->total_profit,'2');
            }),
            TextColumn::make('invoice_currency')->label('Currency'),
        ];
    }

    protected function getTableActions(): array
    {
        return [
            Action::make('download')->icon('heroicon-o-arrow-down')->label('Download')->button()
                ->url(function (MainInvoice $record) {
                    return route('invoice-pdf', [$record->id]);
                }, true)
                ->color('warning')->size('md')->recordTitle('Download Invoice'),
            Action::make('edit_invoice')->button()->icon('heroicon-o-pencil')->label('Edit Invoice')
                ->color('success')->size('sm')->recordTitle('Edit Invoice')
                ->action(function (MainInvoice $record) {
                    $this->dispatch('openModal', component: 'extra-invoice.edit-invoice', arguments: ['main_invoice_id' => $record->id]);
                }),
            Action::make('invoice')->button()->icon('heroicon-o-document')->label('View Invoice')
                ->color('primary')->size('sm')->recordTitle('View Invoice')
                ->action(function (MainInvoice $record) {
                    $this->dispatch('openModal', component: 'invoice.main-invoice-list', arguments: ['main_invoice_id' => $record->id]);
                }),

        ];
    }

    public function render()
    {
        return view('livewire.extra-invoice.view-invoice');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
