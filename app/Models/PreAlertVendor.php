<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class PreAlertVendor extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'usd_amount',
        'purchase_amount',
        'vendor_po',
        'vendor_name',
        'temp_inv_no',
        'pre_alert_id',
        'currency',
        'final_amount',
        'invoice_id',
        'status',
        'vendor_invoice',
        'vendor_invoice_date',
        'gst',
        'total_amount',
        'bank_ref_no',
        'accrual_date',
        'invoice_date',
        'overdue_date',
        'updated_by',
        'created_by',
        'gst_amount',
        'status',
    ];

    function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('vendor_invoice')
            ->singleFile();
    }

    public function preAlert(): BelongsTo
    {
        return $this->belongsTo(PreAlert::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(ContactList::class,'vendor_name');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class,'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class,'updated_by');
    }

    public function vendorPayments()
    {
        return $this->hasMany(\App\Models\VendorPayment::class, 'vendor_id', 'id');
    }

}
