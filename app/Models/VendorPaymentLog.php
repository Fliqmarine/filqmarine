<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class VendorPaymentLog extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'vendor_payment_id',
        'prealert_vendor_id',
        'description',
        'created_by',
        'updated_by',
        'deleted_by',
        'model_id',
        'vendor_model_id',
        'bank_ref',
        'vendor_bank_ref'
    ];

    public function vendorPayment()
    {
        return $this->belongsTo(VendorPayment::class);
    }

    public function prealertVendor()
    {
        return $this->belongsTo(PreAlertVendor::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('deleted_file');
    }
}
