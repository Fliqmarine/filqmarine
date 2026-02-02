<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteTariff extends Model
{
    protected $fillable = [
        'hub_rate',
        'tariff_id',
        'quote_id',
        'client_amount',
        'client_rate',
        'hub_amount',
        'piece',
        'quantity',
        'quote_tariff_charge_id',
        'tariff_name',
    ];

    public function tariff(): BelongsTo
    {
        return $this->belongsTo(TariffMaster::class,'tariff_id','id');
    }
}
