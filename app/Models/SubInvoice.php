<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class SubInvoice extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'invoice_currency',
        'invoice_amount',
        'vessel_id',
        'invoice_date',
        'main_invoice_id',
        'shipment_no',
        'sub_invoice_no',
        'payment_terms',
        'customer_ref_no',
        'due_date',
        'chargeable_weight',
        'notes',
        'recipient',
        'transport_doc_ref',
        'origin_port',
        'services',
        'destination_port',
        'eta',
        'etd',
        'manifest_id',
        'job_completion_date',
        'packages',
        'total_cost',
        'total_profit',
        'total_weight',
        'total_price',
        'credit_note'
    ];

    protected $casts = [
        'vessel_id' => 'array'
    ];

    public function subInvoiceDetails(): HasMany
    {
        return $this->hasMany(SubInvoiceDetail::class, 'sub_invoice_id');
    }

    public function vessel(): BelongsTo
    {
        return $this->belongsTo(ContactVessel::class);
    }

    public function mainInvoice(): BelongsTo
    {
        return $this->belongsTo(MainInvoice::class);
    }

    public function manifest(): BelongsTo
    {
        return $this->belongsTo(Manifest::class);
    }

    function registerMediaCollections(): void
    {
        $this->addMediaCollection('subInvoice')
            ->singleFile();
        $this->addMediaCollection('creditSubInvoice')
            ->singleFile();
    }

}
