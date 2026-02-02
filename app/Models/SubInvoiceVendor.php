<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubInvoiceVendor extends Model
{
    protected $fillable = [
        'status',
        'vendor_id',
        'sub_invoice_id',
        'vendor_final_amount',
        'vendor_invoice',
        'vendor_currency',
        'vendor_gst',
        'vendor_purchase_amount',
        'vendor_total_amount',
        'credit_note',
        'vendor_gst_amount'
    ];

    public function subInvoice(): BelongsTo
    {
        return $this->belongsTo(SubInvoice::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(ContactList::class,'vendor_id');
    }
}
