<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdHocQuoteDetail extends Model
{
    protected $fillable = [
        'status',
        'client_id',
        'vessel_id',
        'height',
        'cw_air',
        'ad_hoc_quote_id',
        'cargo_type',
        'cbm',
        'chargeable_weight',
        'cw_courier',
        'dg',
        'length',
        'medicine',
        'package_type',
        'pieces',
        'repacking_status',
        'weight',
        'width',
    ];

    public function ad_hoc_quote(): BelongsTo
    {
        return $this->belongsTo(AdHocQuote::class);
    }

    public function vesselName(): BelongsTo
    {
        return $this->belongsTo(ContactVessel::class, 'vessel_id', 'id');
    }

}
