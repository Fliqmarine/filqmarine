<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class SalePayment extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'invoice_id',
        'amount',
        'client_id',
        'payment_date',
        'invoice_split_id',
        'main_invoice_id',
        'bank_ref_no',
        'manifest_id',
        'received_date',
        'balance_amount',
        'media_id',
        'status',
        'batch_no',
        'additional_media_id',

    ];

    protected $casts = [
        'manifest_id' => 'array',
    ];

    function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('bank_statement');
        $this
            ->addMediaCollection('additional_bank_statement');
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(ContactList::class);
    }

    public function mainInvoice(): BelongsTo
    {
        return $this->belongsTo(MainInvoice::class);
    }
}
