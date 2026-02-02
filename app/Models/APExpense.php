<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class APExpense extends Model implements HasMedia
{

    use InteractsWithMedia;

    protected $fillable = [
        'vendor_id',
        'vendor_inv_no',
        'vendor_inv_date',
        'vendor_due_date',
        'invoice_amount',
        'invoice_amount_usd',
        'currency_id',
        'gl_code_parent_id',
        'gl_code_child_id',
        'gl_code_sub_child_id',
        'outstanding_amount',
        'payment_date',
        'payment_ref_no',
        'payment_amount',
        'payment_bank_code',
        'description',
        'prepaid',
        'soa_match',
        'reopen_task',
        'payment_status',
        'status',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('ap_expense');
    }

    public function currencyName(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'currency_id');
    }

    public function vendorName(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    public function glParent(): BelongsTo
    {
        return $this->belongsTo(GLCodeParent::class, 'gl_code_parent_id');
    }
    public function glChild(): BelongsTo
    {
        return $this->belongsTo(GLCodeChild::class, 'gl_code_child_id');
    }
    public function glSubChild(): BelongsTo
    {
        return $this->belongsTo(GLCodeSubChild::class, 'gl_code_sub_child_id');
    }
}
