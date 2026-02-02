<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TariffHub extends Model
{
    protected $fillable = [
        'tariff_id',
        'tariff_template_id',
        'amount',
        'rate',
        'station_id',
    ];

    public function tariff(): BelongsTo
    {
        return $this->belongsTo(TariffMaster::class,'tariff_id', 'id');
    }
}
