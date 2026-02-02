<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Invoice extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'temp_invoice_no',
        'vessel_id',
        'status',
        'client_id',
        'invoice_date',
        'amount'
    ];

    protected $casts = [
        'vessel_id' => 'array'
    ];

    function registerMediaCollections(): void
    {

        $this
            ->addMediaCollection('client_po')
            ->singleFile();

        $this
            ->addMediaCollection('email_confirmation');

        $this
            ->addMediaCollection('proof_of_delivery');

        $this
            ->addMediaCollection('invoice')
            ->singleFile();

        $this
            ->addMediaCollection('combined_docs')
            ->singleFile();
    }

    public function preAlertVendors(): HasMany
    {
        return $this->hasMany(PreAlertVendor::class, 'invoice_id');
    }

    public function invoiceDetails(): HasMany
    {
        return $this->hasMany(InvoiceDetail::class, 'invoice_id');
    }

    public function mainInvoices(): HasMany
    {
        return $this->hasMany(MainInvoice::class, 'invoice_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(ContactList::class,'client_id');
    }


}
