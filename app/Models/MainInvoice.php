<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class MainInvoice extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'invoice_date',
        'client_id',
        'status',
        'invoice_no',
        'invoice_id',
        'vessel_id',
        'invoice_amount',
        'client_amount',
        'invoice_currency',
        'hub_amount',
        'due_date',
        'customer_ref_no',
        'payment_terms',
        'recipient',
        'notes',
        'special_commission',
        'total_cost',
        'total_price',
        'total_profit',
        'main_invoice_no',
        'invoice_type',
        'created_by',
        'updated_by',
        'main_invoice_id',
        'credit_invoice_no',
        'billing_currency_total_amount',
        'billing_currency',
        'is_tts'
    ];

    public function subInvoices(): HasMany
    {
        return $this->hasMany(SubInvoice::class, 'main_invoice_id');
    }

    public function vessel(): BelongsTo
    {
        return $this->belongsTo(ContactVessel::class);
    }

    public function clientList(): BelongsTo
    {
        return $this->belongsTo(ContactList::class,'client_id');
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    function registerMediaCollections(): void
    {
        $this->addMediaCollection('mainInvoice')
            ->singleFile();
        $this->addMediaCollection('mainSubInvoice')
            ->singleFile();
        $this->addMediaCollection('creditMainSubInvoice')
            ->singleFile();
        $this->addMediaCollection('creditMainInvoice')
            ->singleFile();
        $this
            ->addMediaCollection('credit_invoice_upload')
            ->singleFile();
        $this
            ->addMediaCollection('extra_invoice_upload');
    }
}
