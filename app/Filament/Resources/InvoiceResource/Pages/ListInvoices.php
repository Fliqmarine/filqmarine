<?php

namespace App\Filament\Resources\InvoiceResource\Pages;

use App\Filament\Resources\InvoiceResource;
use App\Models\Invoice;
use App\Models\MainInvoice;
use Filament\Pages\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListInvoices extends ListRecords
{
    protected static string $resource = InvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function emitEditInvoice(MainInvoice $record): void
    {
            $this->dispatch('openModal', component: 'main-invoice.edit', arguments: ['main_invoice_id' => $record->id]);

    }

    public function emitInvoiceList(MainInvoice $record): void
    {
            $this->dispatch('openModal', component: 'invoice.main-invoice-list', arguments: ['main_invoice_id' => $record->id]);

    }

    public function emitVendorList(MainInvoice $record): void
    {
            $this->dispatch('openModal', component: 'main-invoice.vendor-detail', arguments: ['main_invoice_no' => $record->main_invoice_no]);

    }

    public function emitCreditNote(MainInvoice $record): void
    {
            $this->dispatch('openModal', component: 'main-invoice.credit-note', arguments: ['main_invoice_id' => $record->id]);

    }

    public function emitViewCreditNote(MainInvoice $record): void
    {
            $this->dispatch('openModal', component: 'main-invoice.view-credit', arguments: ['main_invoice_no' => $record->main_invoice_no]);

    }

    public function emitGenerateInvoice(MainInvoice $record): void
    {
            $this->dispatch('openModal', component: 'invoice.generate-invoice', arguments: ['main_invoice_id' => $record->id]);

    }

    public function emitBulkPayment(MainInvoice $record): void
    {
            $this->dispatch("openModal", "main-invoice.client-bulk-payment", ['selectedClient' => $record->id]);

    }

    public function emitPayment(Invoice $record): void
    {
            $this->dispatch('openModal', component: 'invoice.sale-payment', arguments: ['invoice_id' => $record->id]);

    }

    public function emitInvoicePayment(MainInvoice $record): void
    {
            $this->dispatch('openModal', component: 'invoice.sale-payment', arguments: ['main_invoice_id' => $record->id]);

    }

    protected function shouldPersistTableFiltersInSession(): bool
    {
        return true;
    }
}
