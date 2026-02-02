<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class VendorPayment extends Model implements HasMedia
{
    use InteractsWithMedia;
    protected $fillable = [
        'payment_date',
        'amount',
        'vendor_id',
        'bank_ref_no',
        'received_date',
        'manifest_id',
        'balance_amount',
        'media_id',
        'additional_media_id',
        'vendor_bank_ref',
        'status',
        'batch_no',
        'bank_charges',
        'description',
    ];

    protected $casts = [
        'manifest_id' => 'array',
    ];

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(PreAlertVendor::class);
    }

    function registerMediaCollections(): void
    {
        $this->addMediaCollection('bank_statement');
    }


}
