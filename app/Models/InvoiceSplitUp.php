<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class InvoiceSplitUp extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'invoice_id',
        'invoice_no',
        'invoice_date',
        'main_invoice_id',
        'status',
        'sub_invoice',
        'amount',
    ];

    function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('mainInvoice')
            ->singleFile();

        $this
            ->addMediaCollection('invoice')
            ->singleFile();
    }

    protected $casts = [
        'sub_invoice' => 'array'
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function main_invoice(): BelongsTo
    {
        return $this->belongsTo(MainInvoice::class);
    }

}
