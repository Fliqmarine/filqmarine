<?php

namespace App\Http\Livewire\MainInvoice;

use App\Models\MainInvoice;
use Carbon\Carbon;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class ViewCredit extends ModalComponent implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public $mainInvoice = [], $main_invoice_no;

    public static function modalMaxWidth(): string
    {
        return '4xl';
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    public function mount($main_invoice_no)
    {
        $this->main_invoice_no = $main_invoice_no;
    }


    protected function getTableQuery()
    {
        return MainInvoice::whereMainInvoiceNo($this->main_invoice_no)->whereNotNull('credit_invoice_no');
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('credit_invoice_no')->label('Invoice No'),
            TextColumn::make('total_cost')->formatStateUsing(function (MainInvoice $record){
                return number_format($record->total_cost ,'2').' USD';
            }),
            TextColumn::make('total_price')->formatStateUsing(function (MainInvoice $record){
                return number_format($record->total_price ,'2').' USD';
            }),
        ];
    }

    protected function getTableActions(): array
    {
        return [
            Action::make('download')->icon('heroicon-o-arrow-down')->label('Download')->button()
                ->url(function (MainInvoice $record) {
                    return route('credit-invoice-pdf', [$record->id]);
                }, true)
                ->color('warning')->size('md')->recordTitle('Download Invoice'),
            Action::make('edit_invoice')->button()->icon('heroicon-o-pencil')->label('Edit Credit Note')
                ->color('success')->size('sm')->recordTitle('Edit Credit Note')
                ->action(function (MainInvoice $record) {
                    $this->dispatch('openModal', component: 'main-invoice.edit-credit', arguments: ['main_invoice_id' => $record->id]);
                }),
//            Action::make('invoice')->button()->icon('heroicon-o-document')->label('View Invoice')
//                ->color('primary')->size('sm')->recordTitle('View Invoice')
//                ->action(function (MainInvoice $record) {
//                    return route('credit-invoice-pdf', [$record->id]);
////                    $this->dispatch('openModal', component: 'invoice.main-invoice-list', arguments: ['main_invoice_id' => $record->id]);
//                }),

        ];
    }

    public function render()
    {
        return view('livewire.main-invoice.view-credit');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
