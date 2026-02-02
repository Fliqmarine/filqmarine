<?php
$invoice_split_ups_count = \App\Models\InvoiceSplitUp::whereMainInvoiceId($getRecord()->id)->count();
?>
@if($invoice_split_ups_count > 0)
    <livewire:invoice.split-up :main-invoice-id="$getRecord()->id" />
@else
    No Split ups
@endif
