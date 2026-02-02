<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PreAlertDetail extends Model
{
    protected $fillable = [
        'pre_alert_id',
        'destination_country',
        'departure',
        'departure_country',
        'departure_date',
        'destination',
        'reference_no',
        'revised_schedule',
        'shipment_delay_remark',
        'transit_ata',
        'transit_eta',
        'etd_time',
        'eta_time'
    ];

    public function departureAirport(): BelongsTo
    {
        return $this->belongsTo(AirportCode::class, 'departure', 'id');
    }

    public function destinationAirport(): BelongsTo
    {
        return $this->belongsTo(AirportCode::class, 'destination', 'id');
    }
}
