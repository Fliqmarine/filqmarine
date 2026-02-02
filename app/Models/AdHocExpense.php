<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class AdHocExpense extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'amount',
        'currency_id',
        'vendor_name',
        'expense_date',
        'purchase'
    ];

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function vendor()
    {
        return $this->belongsTo(ContactList::class,'vendor_name');
    }
}
